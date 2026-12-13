<?php

namespace App\Http\Controllers;

use DB;

use App\User;
use App\Driver;
use App\Account;
use App\Contact;
use App\TaxRate;
use App\Employee;
use App\Transaction;
use App\DepositeBank;
use App\ExpenseCategory;
use App\BusinessLocation;
use App\Utils\ModuleUtil;
use App\AccountTransaction;
use App\ExpenseSubCategory;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Utils\TransactionUtil;
use App\Utils\CashRegisterUtil;
use Yajra\DataTables\Facades\DataTables;

class ExpenseController extends Controller
{
    /**
    * Constructor
    *
    * @param TransactionUtil $transactionUtil
    * @return void
    */
    protected $transactionUtil;
    protected $moduleUtil;
    protected $cashRegisterUtil;

    public function __construct(TransactionUtil $transactionUtil, ModuleUtil $moduleUtil, CashRegisterUtil $cashRegisterUtil)
    {
        $this->transactionUtil = $transactionUtil;
        $this->moduleUtil = $moduleUtil;
        $this->dummyPaymentLine = ['method' => 'cash', 'amount' => 0, 'note' => '', 'card_transaction_number' => '', 'card_number' => '','cheque_date' => date('d-m-Y'),'issue_bank' => '','deposit_bank' => '', 'card_type' => '', 'card_holder_name' => '', 'card_month' => '', 'card_year' => '', 'card_security' => '', 'cheque_number' => '', 'bank_account_number' => '',
        'is_return' => 0, 'transaction_no' => ''];
        $this->cashRegisterUtil = $cashRegisterUtil;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (!auth()->user()->can('all_expense.access') && !auth()->user()->can('view_own_expense')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $business_id = request()->session()->get('user.business_id');

            $expenses = Transaction::select(
                'transactions.id',
                'transactions.expense_sub_category_id as subCatId',
                'transactions.expense_for_type',
                'transactions.expense_type',
                'transactions.expense_payment_to',
                'transactions.document',
                'transaction_date',
                'ref_no',
                'ec.name as category',
                'esc.name as subcategory',
                'payment_status',
                'additional_notes as note',
                'final_total',
                'transactions.is_recurring',
                'transactions.recur_interval',
                'transactions.recur_interval_type',
                'transactions.recur_repetitions',
                'transactions.subscription_repeat_on',
                'bl.name as location_name',
                DB::raw("CONCAT(COALESCE(e.first_name, ''), ' ', COALESCE(e.last_name, '')) AS employee_name"),
                DB::raw("(CASE WHEN expense_for_type = 'user' THEN CONCAT(COALESCE(U.surname, ''),' ',COALESCE(U.first_name, ''),' ',COALESCE(U.last_name,'')) WHEN expense_for_type = 'driver' THEN CONCAT(COALESCE(d.first_name, ''),' ',COALESCE(d.last_name, '')) WHEN expense_for_type = 'employee' THEN CONCAT(COALESCE(e.first_name, ''),' ',COALESCE(e.last_name, '')) WHEN expense_for_type = 'customer' OR expense_for_type = 'supplier' THEN CONCAT(COALESCE(c.first_name, ''),' ',COALESCE(c.last_name, '')) END) as expense_for_user"),
                DB::raw("CONCAT(tr.name ,' (', tr.amount ,' )') as tax"),
                DB::raw('SUM(TP.amount) as amount_paid'),
                DB::raw("CONCAT(COALESCE(usr.surname, ''),' ',COALESCE(usr.first_name, ''),' ',COALESCE(usr.last_name,'')) as added_by"),
                'transactions.recur_parent_id',
                'c.name as contact_name',
                'transactions.type',
                'cheque_number',
                'cheque_date',
                'issue_banks.name as issue_bank',
                'deposite_banks.name as deposit_bank',
                'card_transaction_number',
                'bank_account_number',
                'method',
            )->leftJoin('expense_categories AS ec', 'transactions.expense_category_id', '=', 'ec.id')
            ->leftjoin('expense_sub_categories AS esc', function ($join){
                $join->on('esc.id', '=', 'transactions.expense_sub_category_id');
            })
            ->join(
                'business_locations AS bl',
                'transactions.location_id',
                '=',
                'bl.id'
            )
            ->leftJoin('tax_rates as tr', 'transactions.tax_id', '=', 'tr.id')
            ->leftJoin('users AS usr', 'transactions.created_by', '=', 'usr.id')
            ->leftJoin('contacts AS c', 'transactions.contact_id', '=', 'c.id')
            ->leftJoin('users AS U', 'transactions.expense_for', '=', 'U.id')
            ->leftJoin('drivers AS d', 'transactions.expense_for', '=', 'd.id')
            ->leftJoin('employees AS e', 'transactions.employee_id', '=', 'e.id')
            ->leftJoin(
                'transaction_payments AS TP',
                'transactions.id',
                '=',
                'TP.transaction_id'
            )
            ->leftjoin('deposite_banks', 'TP.deposit_bank', '=', 'deposite_banks.id')
            ->leftjoin('deposite_banks as issue_banks', 'TP.issue_bank', '=', 'issue_banks.id')
            ->where('transactions.business_id', $business_id)
            ->whereIn('transactions.type', ['expense', 'expense_refund'])            
            ->with(['recurring_parent'])
            ->groupBy('transactions.id');

            //Add condition for expense for,used in sales representative expense report & list of expense
            if (request()->has('expense_for')) {
                $expense_for = request()->get('expense_for');
                if (!empty($expense_for)) {
                    $expenses->where('transactions.expense_for', $expense_for);
                }
            }
            if (request()->has('expense_type')) {
                $expense_type = request()->get('expense_type');
                if (!empty($expense_type)) {
                    $expenses->where('transactions.expense_type', $expense_type);
                }
            }

            if (request()->has('contact_id')) {
                $contact_id = request()->get('contact_id');
                if (!empty($contact_id)) {
                    $expenses->where('transactions.contact_id', $contact_id);
                }
            }

            if (request()->has('employee_id')) {
                $employee_id = request()->get('employee_id');
                if (!empty($employee_id)) {
                    $expenses->where('transactions.employee_id', $employee_id);
                }
            }

            //Add condition for location,used in sales representative expense report & list of expense
            if (request()->has('location_id')) {
                $location_id = request()->get('location_id');
                if (!empty($location_id)) {
                    $expenses->where('transactions.location_id', $location_id);
                }
            }

            //Add condition for expense category, used in list of expense,
            if (request()->has('expense_category_id')) {
                $expense_category_id = request()->get('expense_category_id');
                if (!empty($expense_category_id)) {
                    $expenses->where('transactions.expense_category_id', $expense_category_id);
                }
            }

            //Add condition for start and end date filter, uses in sales representative expense report & list of expense
            if (!empty(request()->start_date) && !empty(request()->end_date)) {
                $start = request()->start_date;
                $end =  request()->end_date;
                $expenses->whereDate('transaction_date', '>=', $start)
                        ->whereDate('transaction_date', '<=', $end);
            }

            //Add condition for expense category, used in list of expense,
            if (request()->has('expense_category_id')) {
                $expense_category_id = request()->get('expense_category_id');
                if (!empty($expense_category_id)) {
                    $expenses->where('transactions.expense_category_id', $expense_category_id);
                }
            }

            $permitted_locations = auth()->user()->permitted_locations();
            if ($permitted_locations != 'all') {
                $expenses->whereIn('transactions.location_id', $permitted_locations);
            }

            //Add condition for payment status for the list of expense
            if (request()->has('payment_status')) {
                $payment_status = request()->get('payment_status');
                if (!empty($payment_status)) {
                    $expenses->where('transactions.payment_status', $payment_status);
                }
            }

            $is_admin = $this->moduleUtil->is_admin(auth()->user(), $business_id);
            if (!$is_admin && !auth()->user()->can('all_expense.access')) {
                $user_id = auth()->user()->id;
                $expenses->where(function ($query) use ($user_id) {
                        $query->where('transactions.created_by', $user_id)
                        ->orWhere('transactions.expense_for', $user_id);
                    });
            }
            
            return Datatables::of($expenses)
                ->addColumn(
                    'action',
                    '<div class="btn-group">
                        <button type="button" class="btn btn-info dropdown-toggle btn-xs" 
                            data-toggle="dropdown" aria-expanded="false"> @lang("messages.actions")<span class="caret"></span><span class="sr-only">Toggle Dropdown
                                </span>
                        </button>
                    <ul class="dropdown-menu dropdown-menu-left" role="menu">
                    @if(auth()->user()->can("expense.edit"))
                        <li><a href="{{action(\'ExpenseController@edit\', [$id])}}"><i class="glyphicon glyphicon-edit"></i> @lang("messages.edit")</a></li>
                    @endif
                    @if($document)
                        <li><a href="{{ url(\'uploads/documents/\' . $document)}}" 
                        download=""><i class="fa fa-download" aria-hidden="true"></i> @lang("purchase.download_document")</a></li>
                        @if(isFileImage($document))
                            <li><a href="#" data-href="{{ url(\'uploads/documents/\' . $document)}}" class="view_uploaded_document"><i class="fas fa-file-image" aria-hidden="true"></i>@lang("lang_v1.view_document")</a></li>
                        @endif
                    @endif
                    @if(auth()->user()->can("expense.delete"))
                        <li>
                        <a href="#" data-href="{{action(\'ExpenseController@destroy\', [$id])}}" class="delete_expense"><i class="glyphicon glyphicon-trash"></i> @lang("messages.delete")</a></li>
                    @endif
                    <li class="divider"></li> 
                    @if($payment_status != "paid")
                        <li><a href="{{action("TransactionPaymentController@addPayment", [$id])}}" class="add_payment_modal"><i class="fas fa-money-bill-alt" aria-hidden="true"></i> @lang("purchase.add_payment")</a></li>
                    @endif
                    <li><a href="{{action("TransactionPaymentController@show", [$id])}}" class="view_payment_modal"><i class="fas fa-money-bill-alt" aria-hidden="true" ></i> @lang("purchase.view_payments")</a></li>
                    </ul></div>'
                )
                ->removeColumn('id')
                ->editColumn(
                    'final_total',
                    '<span class="display_currency final-total" data-currency_symbol="false" data-orig-value="@if($type=="expense_refund"){{-1 * $final_total}}@else{{$final_total}}@endif">@if($type=="expense_refund") - @endif {{ number_format($final_total,2) }}</span>'
                )
                ->editColumn('transaction_date', '{{@format_date($transaction_date)}}')
                ->editColumn(
                    'payment_status',
                    '<a href="{{ action("TransactionPaymentController@show", [$id])}}" class="view_payment_modal payment-status" data-orig-value="{{$payment_status}}" data-status-name="{{__(\'lang_v1.\' . $payment_status)}}"><span class="label @payment_status($payment_status)">{{__(\'lang_v1.\' . $payment_status)}}
                        </span></a>'
                )
                ->addColumn('payment_due', function ($row) {
                    $due = $row->final_total - $row->amount_paid;

                    if ($row->type == 'expense_refund') {
                        $due = -1 * $due;
                    }
                    return '<span class="display_currency payment_due" data-currency_symbol="false" data-orig-value="' . $due . '">' . $this->transactionUtil->num_f($due,false) . '</span>';
                })
                ->addColumn('recur_details', function($row){
                    $details = '<small>';
                    if ($row->is_recurring == 1) {
                        $type = $row->recur_interval == 1 ? Str::singular(__('lang_v1.' . $row->recur_interval_type)) : __('lang_v1.' . $row->recur_interval_type);
                        $recur_interval = $row->recur_interval . $type;
                        
                        $details .= __('lang_v1.recur_interval') . ': ' . $recur_interval; 
                        if (!empty($row->recur_repetitions)) {
                            $details .= ', ' .__('lang_v1.no_of_repetitions') . ': ' . $row->recur_repetitions; 
                        }
                        if ($row->recur_interval_type == 'months' && !empty($row->subscription_repeat_on)) {
                            $details .= '<br><small class="text-muted">' . 
                            __('lang_v1.repeat_on') . ': ' . str_ordinal($row->subscription_repeat_on) ;
                        }
                    } elseif (!empty($row->recur_parent_id)) {
                        $details .= __('lang_v1.recurred_from') . ': ' . $row->recurring_parent->ref_no;
                    }
                    $details .= '</small>';
                    return $details;
                })
                ->editColumn('ref_no', function($row){
                    $ref_no = $row->ref_no;
                    if (!empty($row->is_recurring)) {
                        $ref_no .= ' &nbsp;<small class="label bg-red label-round no-print" title="' . __('lang_v1.recurring_expense') .'"><i class="fas fa-recycle"></i></small>';
                    }

                    if (!empty($row->recur_parent_id)) {
                        $ref_no .= ' &nbsp;<small class="label bg-info label-round no-print" title="' . __('lang_v1.generated_recurring_expense') .'"><i class="fas fa-recycle"></i></small>';
                    }

                    if ($row->type == 'expense_refund') {
                        $ref_no .= ' &nbsp;<small class="label bg-gray">' . __('lang_v1.refund') . '</small>';
                    }

                    return $ref_no;
                })
                ->editColumn('expense_type', function($row){
                    return config('constants.expense_type')[$row->expense_type] ?? '';
                })
                ->editColumn('cheque_date', '{{ isset($cheque_date) ? @format_date($cheque_date) : ""}}')
                ->rawColumns(['final_total', 'action', 'payment_status', 'payment_due', 'ref_no', 'recur_details'])
                ->make(true);
        }
        $business_id = request()->session()->get('user.business_id');
        $categories = ExpenseCategory::where('business_id', $business_id)->pluck('name', 'id');

        $users = User::forDropdown($business_id, false, true, true);
        $business_locations = BusinessLocation::forDropdown($business_id, true);
        $contacts = Contact::contactDropdown($business_id, false, false);
        $employees = Employee::forDropdown();

        return view('expense.index')
            ->with(compact('categories', 'employees', 'business_locations', 'users', 'contacts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (!auth()->user()->can('expense.add')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');
        
        //Check if subscribed or not
        if (!$this->moduleUtil->isSubscribed($business_id)) {
            return $this->moduleUtil->expiredResponse(action('ExpenseController@index'));
        }

        $business_locations = BusinessLocation::forDropdown($business_id, false, true);

        $bl_attributes = $business_locations['attributes'];
        $business_locations = $business_locations['locations'];

        $expense_categories = ExpenseCategory::where('business_id', $business_id)
                                ->pluck('name', 'id');
        // $users = User::forDropdown($business_id, true, true);

        $taxes = TaxRate::forBusinessDropdown($business_id, true, true);
        
        $payment_line = $this->dummyPaymentLine;
            
        $payment_types = $this->transactionUtil->payment_types(null, false, $business_id);

        // $contacts = Contact::contactDropdown($business_id, false, false);
        $employees = Employee::forDropdown();

        //Accounts
        $accounts = [];
        if ($this->moduleUtil->isModuleEnabled('account')) {
            // $accounts = Account::forDropdown($business_id, true, false, true);
            $accounts = Account::forDropdownModifiedExpense($business_id, true, false, true);
            $accounts = filter_accessible_accounts($accounts);
        }
        $deposit_bank = DepositeBank::forDropdownAll();

        if (request()->ajax()) {
            return view('expense.add_expense_modal')
                ->with(compact('expense_categories', 'employees', 'business_locations', 'users', 'taxes', 'payment_line', 'payment_types', 'accounts', 'bl_attributes', 'contacts'));
        }

        return view('expense.create')
            ->with(compact('expense_categories', 'employees', 'business_locations', 'taxes', 'payment_line', 'payment_types', 'accounts', 'bl_attributes','deposit_bank'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (!auth()->user()->can('expense.add')) {
            abort(403, 'Unauthorized action.');
        }
        try {
            $business_id = $request->session()->get('user.business_id');

            //Check if subscribed or not
            if (!$this->moduleUtil->isSubscribed($business_id)) {
                return $this->moduleUtil->expiredResponse(action('ExpenseController@index'));
            }

            //Validate document size
            $request->validate([
                'document' => 'file|max:'. (config('constants.document_size_limit') / 1000)
            ]);

            $user_id = $request->session()->get('user.id');

            DB::beginTransaction();
            
            if($request->expense_type == 'pettycash-expense'){
                // check balance
                $account = app('App\Http\Controllers\AccountController')->getAccountBalance($request->payment[0]['account_id']);
                if($account->balance < $request->final_total){
                    $output = ['success' => 0,
                                'msg' => __('messages.can_not_expense_more_than_balance')
                            ];
                    return redirect('expenses')->with('status', $output);
                }
            }
            // dd($request);
            $expense = $this->transactionUtil->createExpense($request, $business_id, $user_id);

            if (request()->ajax()) {
                $payments = !empty($request->input('payment')) ? $request->input('payment') : [];
                $this->cashRegisterUtil->addSellPayments($expense, $payments);
            }

            $this->transactionUtil->activityLog($expense, 'added');

            DB::commit();

            $output = ['success' => 1,
                            'msg' => __('expense.expense_add_success')
                        ];
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => 0,
                            'msg' => __('messages.something_went_wrong')
                        ];
        }

        if (request()->ajax()) {
            return $output;
        }

        return redirect('expenses')->with('status', $output);
    }

    public function get_user_list_with_type(Request $request, $type)
    {
        if (!auth()->user()->can('expense.add')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $business_id = $request->session()->get('user.business_id');
            if($type == 'user'){
                $users = User::forDropdown($business_id, false, false);
            }elseif($type == 'supplier'){
                $users = Contact::select(DB::raw("IF(contact_id IS NULL OR contact_id='', name, CONCAT(name, ' - ', COALESCE(supplier_business_name, ''), ' (', contact_id, ')')) AS supplier"),'id')->where('business_id', $business_id)->where('type','supplier')->where('is_default',0)->pluck('supplier','id');
                
            }elseif($type == 'driver'){
                $users = Driver::select('id',DB::raw("(CONCAT(COALESCE(first_name, ''), ' ', COALESCE(last_name, ''), '')) as driver"))->pluck('driver','id');
                
            }elseif($type == 'employee'){
                $users = Employee::select('id',DB::raw("(CONCAT(COALESCE(first_name, ''), ' ', COALESCE(last_name, ''), '')) as employee"))->pluck('employee','id');
                
            }elseif($type == 'customer'){
                $users = Contact::select(DB::raw("IF(contact_id IS NULL OR contact_id='', name, CONCAT(name, ' - ', COALESCE(supplier_business_name, ''), ' (', contact_id, ')')) AS customer"),'id')->where('business_id', $business_id)->where('type','customer')->where('is_default',0)->pluck('customer','id');
                
            }else{
                $users = (object)array('""' => 'Please select');
            }
            $output = ['success' => true,
                        'users' => $users,
                    ];
        } catch (\Exception $e) {
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            $output = ['success' => false,
                            'msg' => __('messages.something_went_wrong')
                        ];
        }
        return $output;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (!auth()->user()->can('expense.edit')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');

        //Check if subscribed or not
        if (!$this->moduleUtil->isSubscribed($business_id)) {
            return $this->moduleUtil->expiredResponse(action('ExpenseController@index'));
        }

        $business_locations = BusinessLocation::forDropdown($business_id);

        $expense_categories = ExpenseCategory::where('business_id', $business_id)
                                ->pluck('name', 'id');

                                
        $expense = Transaction::where('business_id', $business_id)
                                ->where('id', $id)
                                ->first();

        $expense_sub_categories = ExpenseSubCategory::where('business_id', $business_id)->where('category_id',$expense->expense_category_id)->pluck('name', 'id');

        // $users = User::forDropdown($business_id, true, true);

        $taxes = TaxRate::forBusinessDropdown($business_id, true, true);

        // $contacts = Contact::contactDropdown($business_id, false, false);
        $employees = Employee::forDropdown();

        if($expense->expense_for_type == 'user'){
            $users = User::forDropdown($business_id, false, false);

        }elseif($expense->expense_for_type == 'supplier'){
            $users = Contact::select('id',DB::raw("IF (supplier_business_name IS not null, CONCAT(name, ' ', supplier_business_name, ''), name) as supplier"))->where('business_id', $business_id)->where('type','supplier')->where('is_default',0)->pluck('supplier','id');
                
        }elseif($expense->expense_for_type == 'driver'){
            $users = Driver::select('id',DB::raw("(CONCAT(COALESCE(first_name, ''), ' ', COALESCE(last_name, ''), '')) as driver"))->pluck('driver','id');
                
        }elseif($expense->expense_for_type == 'employee'){
            $users = Employee::select('id',DB::raw("(CONCAT(COALESCE(first_name, ''), ' ', COALESCE(last_name, ''), '')) as employee"))->pluck('employee','id');
                
        }else{
            $users = (object)array('""' => 'Please select');
        }
        $payment_types = $this->transactionUtil->payment_types(null, false, $business_id);

        $payment_line = $this->transactionUtil->getPaymentDetails($id); 
        //If no payment lines found then add dummy payment line.
        if (empty($payment_line)) {
            $payment_line[] = $this->dummyPaymentLine;
        }else{
            $payment_line = $payment_line[0];
        }
        //Accounts
        $accounts = [];
        if ($this->moduleUtil->isModuleEnabled('account')) {
            // $accounts = Account::forDropdown($business_id, true, false, true);
            $accounts = Account::forDropdownModifiedExpense($business_id, true, false, true);
        }
        $deposit_bank = DepositeBank::forDropdownAll();
        return view('expense.edit')
            ->with(compact('expense', 'expense_categories', 'employees', 'expense_sub_categories', 'business_locations', 'users', 'taxes','payment_types','payment_line','accounts','deposit_bank'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('expense.edit')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            DB::beginTransaction();
            //Validate document size
            $request->validate([
                'document' => 'file|max:'. (config('constants.document_size_limit') / 1000)
            ]);
            
            $business_id = $request->session()->get('user.business_id');
            
            //Check if subscribed or not
            if (!$this->moduleUtil->isSubscribed($business_id)) {
                return $this->moduleUtil->expiredResponse(action('ExpenseController@index'));
            }

            $transaction = Transaction::where('business_id', $business_id)
            ->findOrFail($id);
            // dd($request->all());
            if (!$transaction->is_suspend) {
                $this->transactionUtil->createOrUpdatePaymentLines($transaction, $request['payment']);
            }
            $expense = $this->transactionUtil->updateExpense($request, $id, $business_id);

            $this->transactionUtil->activityLog($expense, 'edited');

            $output = ['success' => 1,
                            'msg' => __('expense.expense_update_success')
                        ];
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();

            dd($e);
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => 0,
                            'msg' => __('messages.something_went_wrong')
                        ];
        }

        return redirect('expenses')->with('status', $output);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!auth()->user()->can('expense.delete')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {
                $business_id = request()->session()->get('user.business_id');

                $expense = Transaction::where('business_id', $business_id)
                                        ->where(function($q) {
                                            $q->where('type', 'expense')
                                                ->orWhere('type', 'expense_refund');
                                        })
                                        ->where('id', $id)
                                        ->first();
                $expense->delete();

                //Delete account transactions
                AccountTransaction::where('transaction_id', $expense->id)->delete();

                $output = ['success' => true,
                            'msg' => __("expense.expense_delete_success")
                            ];
            } catch (\Exception $e) {
                \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
                $output = ['success' => false,
                            'msg' => __("messages.something_went_wrong")
                        ];
            }

            return $output;
        }
    }

    public function getSubcategories(Request $request)
    {
        if (!empty($request->input('expense_category_id'))) {
            $category_id = $request->input('expense_category_id');
            $business_id = $request->session()->get('user.business_id');
            $sub_cats = ExpenseSubCategory::select('id','name')->where('business_id',$business_id)->where('category_id',$category_id)->get();

            $html = '';
            $html .= '<option value="">Please Select</option>';

            if ($sub_cats->count() > 0) {
                foreach ($sub_cats as $key => $sub_cat) {
                    $html .= '<option value="' . $sub_cat->id .'">' .$sub_cat->name . '</option>';
                }
            }else{
                $html = '<option value="">' . __('lang_v1.please_select') . '</option>';
            }

            return $html;
        }
        return '<option value="">' . __('lang_v1.please_select') . '</option>';
    }
}
