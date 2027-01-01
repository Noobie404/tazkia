<?php

namespace App\Http\Controllers;

use DB;
use App\User;
use App\Region;
use App\Contact;
use App\Currency;
use App\Employee;
use App\Utils\Util;
use App\Designation;
use App\EmployeeTarget;
use App\BusinessLocation;
use App\Charts\CommonChart;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Utils\TransactionUtil;
use App\TransactionEmployeePayment;
use Yajra\DataTables\Facades\DataTables;


class EmployeeController extends Controller
{
    protected $commonUtil;
    protected $transactionUtil;

    /**
     * Constructor
     *
     * @param Util $commonUtil
     * @return void
     */
    public function __construct(TransactionUtil $transactionUtil, Util $commonUtil) {
        $this->commonUtil = $commonUtil;
        $this->transactionUtil = $transactionUtil;

    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (!auth()->user()->can('user.view') && !auth()->user()->can('user.create')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            $employee = Employee::query();
            $location_id = request()->get('location_id', null);
            $permitted_locations = auth()->user()->permitted_locations();

            if (!empty($location_id) && $location_id != 'none') {
                if ($permitted_locations == 'all' || in_array($location_id, $permitted_locations)) {
                    $employee->where('business_location_id', '=', $location_id);
                }
            } else {
                if ($permitted_locations != 'all') {
                    $employee->whereIn('business_location_id', $permitted_locations);
                }
            }
            return DataTables::of($employee)
            ->addColumn(
                'action',
                function ($row) {
                    $html = '<div class="btn-group">
                    <button type="button" class="btn btn-info dropdown-toggle btn-xs" 
                        data-toggle="dropdown" aria-expanded="false">' .
                        __("messages.actions") .
                        '<span class="caret"></span><span class="sr-only">Toggle Dropdown
                        </span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-right" role="menu">';
                    $html .= '<li><a href="' . action('TransactionPaymentController@getPayEmployeePay', [$row->id]) . '" class="pay_sale_due"><i class="fas fa-money-bill-alt" aria-hidden="true"></i>' . __("lang_v1.pay") . '</a></li>';
                    if (auth()->user()->can('user.update')) {
                        $html .= '<li><a data-href="' . action('EmployeeController@edit', [$row->id]) . '" class="edit_employee_button btn-modal" data-container=".employee_info_modal"><i class="glyphicon glyphicon-edit"></i>' .  __("messages.edit") . '</a></li>';
                    }
                    if (auth()->user()->can('user.delete')) {
                        $html .= '<li><a data-href="' . action('EmployeeController@destroy', [$row->id]) . '" class="delete_employee_button"><i class="glyphicon glyphicon-trash"></i>' . __("messages.delete") . '</a></li>';
                    }
                    $html .= '</ul></div>';

                    return $html;
                })
                // '@can("user.update")
                // <button type="button" data-href="{{action(\'EmployeeController@edit\', [$id])}}" data-container=".employee_info_modal" class="btn btn-xs btn-modal btn-primary"><i class="glyphicon glyphicon-edit"></i> @lang("messages.edit")</button>
                //     &nbsp;
                //     @endcan
                //     @can("user.delete")
                //     <button data-href="{{action(\'EmployeeController@destroy\', [$id])}}" class="btn btn-xs btn-danger delete_employee_button"><i class="glyphicon glyphicon-trash"></i> @lang("messages.delete")</button>
                //     @endcan';
                ->editColumn('image', function ($row) {
                    return '<div style="display: flex;"><img src="' . $row->image_url . '" alt="Driver image" class="product-thumbnail-small"></div>';
                })
                ->addColumn('full_name', function ($row) {
                    if ($row->parent_id != 0) {
                        $full_name = ($row->sub_category->first_name ?? '').' '.($row->sub_category->last_name ?? '').' --> ' . ($row->first_name ?? '').' '.($row->last_name ?? '');
                        if (isset($row->sub_category->parent_id) && $row->sub_category->parent_id != 0) {
                            return ($row->sub_category->sub_category->first_name ?? '').' '.($row->sub_category->sub_category->last_name ?? '').' --> ' . $full_name;
                        }
                    } else {
                        $full_name = ($row->first_name ?? '').' '.($row->last_name ?? '');
                    }
                    return $full_name;
                })
                ->addColumn('designation', function ($row) {
                    return $row->designation->name ?? '';
                })
                ->removeColumn(['id','first_name','last_name'])
                ->rawColumns(['action','image','designation'])
                ->make(true);
        }
        $business_id = request()->session()->get('user.business_id');
        $business_locations = BusinessLocation::forDropdown($business_id);

        return view('employee_info.index', compact('business_locations'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (!auth()->user()->can('user.create')) {
            abort(403, 'Unauthorized action.');
        }
        $business_id = request()->session()->get('user.business_id');

        $employees = Employee::where('parent_id', 0)
                        ->select(['first_name', 'last_name', 'id'])
                        ->get();

        $parent_employees = [];
        if (!empty($employees)) {
            foreach ($employees as $employee) {
                $parent_employees[$employee->id] = $employee->first_name.' '.$employee->last_name;
            }
        }
        $designations = Designation::forDropdown();
        $regions = Region::forDropdown(true);
        $business_locations = BusinessLocation::forDropdown($business_id);

        return view('employee_info.create',compact('designations','regions','parent_employees', 'business_locations'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $business_id = $request->session()->get('user.business_id');

        //Update reference count
        $ref_count = $this->commonUtil->setAndGetReferenceCount('employees', $business_id);

        //Generate reference number
        $employee_id = $this->commonUtil->generateReferenceNumber('employees', $ref_count, $business_id);
        
        if (!empty($request->input('add_as_sub_cat')) &&  $request->input('add_as_sub_cat') == 1 && !empty($request->input('parent_id'))) {
            $parent_id = $request->input('parent_id');
        } else {
            $parent_id = 0;
        }
        Employee::Create([
            'image'         =>$this->commonUtil->uploadFile($request, 'image', config('constants.product_img_path'), 'image'),
            'first_name'    => $request->first_name,
            'last_name'     => $request->last_name,
            'email'         => $request->email,
            'base_town'     => $request->base_town,
            'joining_date'  => $request->joining_date ? $this->commonUtil->uf_date($request->joining_date) : null,
            'dob'           => $request->dob ? $this->commonUtil->uf_date($request->dob) : null,
            'employee_id'   => $employee_id,
            'type'          => $request->type,
            'mobile'        => $request->mobile,
            'certificate'   => $request->certificate,
            'designation_id' => $request->designation,
            'present_address' => $request->present_address,
            'permanent_address' => $request->permanent_address,
            'in_service'    => $request->in_service,
            'resignation_date' => $request->resignation_date,
            'region_id'     => $request->region,
            'parent_id'     => $parent_id,
            'business_location_id'     => $request->business_location_id,
        ]);
        $output = [
            'success' => true,
            'msg' => __("office.employee_created")
        ];

        return $output;
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Employee  $employee
     * @return \Illuminate\Http\Response
     */
    public function show(Employee $employee)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Employee  $employee
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (!auth()->user()->can('user.update')) {
            abort(403, 'Unauthorized action.');
        }
        $business_id = request()->session()->get('user.business_id');
        $employee_info = Employee::findOrFail($id);
        $designations = Designation::forDropdown();
        $regions = Region::forDropdown(true);
        $employees = Employee::where('id', '!=', $id)
                                    ->select(['first_name', 'last_name', 'id'])
                                    ->get();
        $business_locations = BusinessLocation::forDropdown($business_id);

        $parent_employees = [];
        if (!empty($employees)) {
            foreach ($employees as $employee) {
                $parent_employees[$employee->id] = $employee->first_name.' '.$employee->last_name;
            }
        }
        $is_parent = false;
            
        if ($employee_info->parent_id == 0) {
            $is_parent = true;
            $selected_parent = null;
        } else {
            $selected_parent = $employee_info->parent_id ;
        }
        return view('employee_info.edit')
                    ->with(compact('employee_info','designations','regions', 'parent_employees', 'is_parent', 'selected_parent', 'business_locations'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Employee  $employee
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if (request()->ajax()) {
            try {
                $employee = Employee::findOrFail($id);
                
                $employee->first_name   = $request->first_name;
                $employee->last_name    = $request->last_name;
                $employee->email        = $request->email;
                $employee->base_town    = $request->base_town;
                $employee->joining_date = $request->joining_date ? $this->commonUtil->uf_date($request->joining_date) : null;
                $employee->dob          = $request->dob ? $this->commonUtil->uf_date($request->dob) : null;
                $employee->type         = $request->type;
                $employee->mobile       = $request->mobile;
                $employee->certificate  = $request->certificate;
                $employee->designation_id = $request->designation;
                $employee->present_address = $request->present_address;
                $employee->permanent_address = $request->permanent_address;
                $employee->in_service   = $request->in_service;
                $employee->resignation_date = $request->resignation_date ? $this->commonUtil->uf_date($request->resignation_date) : null;
                $employee->region_id    = $request->region;
                $employee->business_location_id    = $request->business_location_id;

                if (!empty($request->add_as_sub_cat) &&  $request->add_as_sub_cat == 1 && !empty($request->parent_id)) {
                    $employee->parent_id = $request->parent_id;
                } else {
                    $employee->parent_id = 0;
                }

                if ($request->hasFile('image')) {
                    $employee->image = $this->commonUtil->uploadFile($request, 'image', config('constants.product_img_path'), 'image');
                }
                $employee->save();
                
                Contact::where('employee_id', $id)->update(['employee_name' => $employee->first_name.' '.$employee->last_name]);
                $output = ['success' => true,
                    'msg' => __("office.employee_updated")
                ];
            } catch (\Throwable $e) {
                \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
                $output = ['success' => false,
                            'msg' => __("messages.something_went_wrong")
                        ];
            }
            return $output;
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Employee  $employee
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!auth()->user()->can('roles.delete')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {

                $employee = Employee::find($id);

                if ($employee) {
                    $employee->delete();
                    $output = ['success' => true,
                            'msg' => __("office.employee_deleted")
                            ];
                } else {
                    $output = ['success' => 0,
                            'msg' => __("office.employee_not_found")
                        ];
                }
            } catch (\Exception $e) {
                \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
                $output = ['success' => false,
                            'msg' => __("messages.something_went_wrong")
                        ];
            }

            return $output;
        }
    }

    /**
     * Shows sell payment report
     *
     * @return \Illuminate\Http\Response
     */
    public function getPaymentList(Request $request)
    {
        if (!auth()->user()->can('employee_payments.view')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = $request->session()->get('user.business_id');

        $payment_types = $this->transactionUtil->payment_types(null, true, $business_id);
        if ($request->ajax()) {
            $location_id = $request->get('location_id', null);
            $parent_payment_query_part = empty($location_id) ? "AND transaction_employee_payments.parent_id IS NULL" : "";

            $query = TransactionEmployeePayment::leftjoin('deposite_banks', 'transaction_employee_payments.deposit_bank', '=', 'deposite_banks.id')
                ->join('employees as e', 'transaction_employee_payments.payment_for', '=', 'e.id')
                ->where('transaction_employee_payments.business_id', $business_id)
                ->select(
                    'e.first_name',
                    'e.last_name',
                    'transaction_employee_payments.amount',
                    'method',
                    'paid_on',
                    'transaction_employee_payments.payment_ref_no',
                    'transaction_employee_payments.document',
                    'transaction_employee_payments.transaction_no',
                    'cheque_number',
                    'cheque_date',
                    'issue_bank',
                    'deposite_banks.name as deposit_bank',
                    'note',
                    'card_transaction_number',
                    'bank_account_number',
                    'transaction_employee_payments.id as DT_RowId',
                )
                ->groupBy('transaction_employee_payments.id');

            $start_date = $request->get('start_date');
            $end_date = $request->get('end_date');
            if (!empty($start_date) && !empty($end_date)) {
                $query->whereBetween(DB::raw('date(paid_on)'), [$start_date, $end_date]);
            }

            // $permitted_locations = auth()->user()->permitted_locations();
            // if ($permitted_locations != 'all') {
            //     $query->whereIn('t.location_id', $permitted_locations);
            // }
            // if (!empty($location_id)) {
            //     $query->where('t.location_id', $location_id);
            // }

            if (!empty($request->get('payment_types'))) {
                $query->where('transaction_employee_payments.method', $request->get('payment_types'));
            }
            if (!empty($request->get('employee_id'))) {
                $query->where('e.id', $request->get('employee_id'));
            }
            return Datatables::of($query)
            
                ->editColumn('paid_on', '{{@format_date($paid_on)}}')
                ->editColumn('cheque_date', '{{ isset($cheque_date) ? @format_date($cheque_date) : ""}}')
                ->editColumn('first_name', '{{ $first_name }} {{ $last_name}}')
                ->editColumn('method', function ($row) use ($payment_types) {
                    $method = !empty($payment_types[$row->method]) ? $payment_types[$row->method] : '';
                    // if ($row->method == 'cheque') {
                    //     $method .= '<br>(' . __('lang_v1.cheque_no') . ': ' . $row->cheque_number . ')';
                    // } elseif ($row->method == 'card') {
                    //     $method .= '<br>(' . __('lang_v1.card_transaction_no') . ': ' . $row->card_transaction_number . ')';
                    // } elseif ($row->method == 'bank_transfer') {
                    //     $method .= '<br>(' . __('lang_v1.bank_account_no') . ': ' . $row->bank_account_number . ')';
                    // } elseif ($row->method == 'custom_pay_1') {
                    //     $method .= '<br>(' . __('lang_v1.transaction_no') . ': ' . $row->transaction_no . ')';
                    // } elseif ($row->method == 'custom_pay_2') {
                    //     $method .= '<br>(' . __('lang_v1.transaction_no') . ': ' . $row->transaction_no . ')';
                    // } elseif ($row->method == 'custom_pay_3') {
                    //     $method .= '<br>(' . __('lang_v1.transaction_no') . ': ' . $row->transaction_no . ')';
                    // }
                    return $method;
                })
                ->editColumn('amount', function ($row) {
                    $amount = $row->amount;
                    return '<span class="display_currency paid-amount" data-orig-value="' . $amount . '" data-currency_symbol = false>' . $amount . '</span>';
                })
                ->addColumn('action', function ($row) {
                    return '<button type="button" class="btn btn-info btn-xs edit_payment" style="padding: 0px 2px;"
                    data-href="'.action("TransactionPaymentController@employeePaymentView", [$row->DT_RowId]).'"><i class="glyphicon glyphicon-edit"></i></button>&nbsp; <button type="button" class="btn btn-danger btn-xs delete_payment" style="padding: 0px 2px;" 
                    data-href="'.action("TransactionPaymentController@employeePaymentDestroy", [$row->DT_RowId]).'"
                    ><i class="fa fa-trash" aria-hidden="true"></i></button>';
                })
                ->rawColumns(['amount', 'method', 'action', 'first_name'])
                ->make(true);
        }
        $business_locations = BusinessLocation::forDropdown($business_id);
        $employees = Employee::forDropdown();

        return view('employee_info.payment_report')
            ->with(compact('business_locations', 'payment_types','employees'));
    }

    public function addTarget()
    {
        if (!(auth()->user()->can('target.add') || auth()->user()->can('target.edit'))) {
            abort(403, 'Unauthorized action.');
        }

        return view('employee_info.partial.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storeTarget(Request $request)
    {
        if (!(auth()->user()->can('target.add') || auth()->user()->can('target.edit'))) {
            abort(403, 'Unauthorized action.');
        }
        try {
            DB::beginTransaction();
            $input = $request->only(['employee_id', 'month', 'target']);
            $input['month'] = $input['month'].'-01';
            $input['month'] = $this->commonUtil->uf_date($this->commonUtil->format_date($input['month'], false));
            EmployeeTarget::create($input);
            $output = ['success' => true,
                            'msg' => 'Added Successfully !'
                        ];
        } catch (\Exception $e) {
            DB::rollback();
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => false,
                            'msg' => $e->getMessage()
                        ];
        }
        DB::commit();
        return $output;
    }

    public function getTarget() {
        $employee = Employee::forDropdown(true);
        return view('employee_info.report',compact('employee'));
    }

    public function editTarget($id)
    {
        if (!auth()->user()->can('target.update')) {
            abort(403, 'Unauthorized action.');
        }
        $employee_target = EmployeeTarget::findOrFail($id);
        return view('employee_info.partial.edit')
                    ->with(compact('employee_target'));
    }

    public function updateTarget(Request $request, $id)
    {
        if (!(auth()->user()->can('target.update'))) {
            abort(403, 'Unauthorized action.');
        }
        try {
            DB::beginTransaction();
            $input = $request->only(['employee_id', 'month', 'target']);
            $employee_target = EmployeeTarget::findOrFail($id);

            $employee_target->month = $input['month'].'-01';
            $employee_target->month = $this->commonUtil->uf_date($this->commonUtil->format_date($employee_target->month, false));
            $employee_target->target = $input['target'];
            $employee_target->update();
            $output = ['success' => true,
                            'msg' => 'Updated Successfully !'
                        ];
        } catch (\Exception $e) {
            DB::rollback();
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => false,
                            'msg' => $e->getMessage()
                        ];
        }
        DB::commit();
        return $output;
    }

    public function postReport(Request $request)
    {
        $date = $request->date;
        $month = date("m", strtotime($date));
        $year = date("Y", strtotime($date));
        $number_of_days = cal_days_in_month(CAL_GREGORIAN, $month, $year);

        $report = EmployeeTarget::query()
            ->whereYear('month', '=', $year)
            ->whereMonth('month', '=', $month)
            ->where('employee_id',$request->employee)
            ->first();
        // dd($report);


        $currency = Currency::where('id', request()->session()->get('business.currency_id'))->first();
        $business_id = request()->session()->get('user.business_id');
        if (empty($request->employee) || !Employee::where('id', $request->employee)->exists()) {
            return ['success' => false,
                'msg' => 'Please select an employee',
                'html' => ''
            ];
        }
        //Chart for sells selected month
        $number_of_days = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        $start_date = $date.'-01';
        $end_date = $date.'-'.$number_of_days;
        //Sales are credited to the customer's employee, not to the user who entered them
        $sells_selected_month = $this->transactionUtil->getSellsCurrentMonth($business_id, $request->employee, $start_date, $end_date);
        $sell_exists = 0;
        $total_amount = 0;
        $labels = [];
        $all_sell_values = [];
        $target_values = [];
        $dates = [];
        $values = [];

        for ($i = 0; $i < $number_of_days; $i++) {
            $date = \Carbon::parse($start_date)->addDays($i)->format('Y-m-d');
            $dates[] = $date;

            $labels[] = date('j M Y', strtotime($date));

            if (!empty($sells_selected_month[$date])) {
                $sell_exists = 1;
                $all_sell_values[] = (float) $sells_selected_month[$date];
                $total_amount += $sells_selected_month[$date];
            } else {
                $all_sell_values[] = 0;
            }
            $target_values[] = $report->target ?? 0;
        }
        $min = min($all_sell_values);
        $max = max($all_sell_values);
        if ($report) {
            $max = $report->target > $max ? $report->target : $max;
        }
        // $sells_chart = new CommonChart;

        // $sells_chart->labels($labels)
        // ->title(__('report.expense_report'));
        //                 // ->options($this->__chartOptions(__(
        //                 //     'home.total_sells',
        //                 //     ['currency' => $currency->code]
        //                 //     )));

        // $sells_chart->dataset(__('report.all_locations'), 'line', $all_sell_values);
        // // dd($sells_chart);

        $html = view('employee_info.report_body', compact('date', 'number_of_days', 'report', 'labels', 'all_sell_values', 'min', 'max', 'sell_exists', 'target_values', 'total_amount'))->render();
        return ['success' => true,
            'msg' => '',
            'html' => $html
        ];
    }

    private function __chartOptions($title)
    {
        return [
            'yAxis' => [
                    'title' => [
                        'text' => $title
                    ]
                ],
            'legend' => [
                'align' => 'right',
                'verticalAlign' => 'top',
                'floating' => true,
                'layout' => 'vertical'
            ],
        ];
    }
}
