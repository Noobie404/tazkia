<?php

namespace App\Http\Controllers;

use DB;
use Datatables;
use App\Contact;
use App\Employee;
use App\Transaction;
use App\DepositeBank;
use App\CustomerGroup;
use App\BusinessLocation;
use App\Utils\ModuleUtil;
use App\TransactionPayment;
use App\TransactionRecoverd;
use Illuminate\Http\Request;
use App\Utils\TransactionUtil;
use App\Events\TransactionPaymentAdded;
use App\Events\TransactionPaymentUpdated;
use App\Exceptions\AdvanceBalanceNotAvailable;
use App\Product;
use App\Brands;
use App\ProductPayment;
use App\Region;
use App\TransactionEmployeePayment;
use App\TransactionSellLine;

class TransactionPaymentController extends Controller
{
    protected $transactionUtil;
    protected $moduleUtil;

    /**
     * Constructor
     *
     * @param TransactionUtil $transactionUtil
     * @return void
     */
    public function __construct(TransactionUtil $transactionUtil, ModuleUtil $moduleUtil)
    {
        $this->transactionUtil = $transactionUtil;
        $this->moduleUtil = $moduleUtil;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request->all());
        try {
            if(($request->input('transaction_id')) === null){
                $output = ['success' => false,
                    'msg' => 'Select invoice !'
                ];
                return redirect()->back()->with(['status' => $output]);
            }
            $business_id = $request->session()->get('user.business_id');
            $transaction_id = $request->input('transaction_id');
            $transaction = Transaction::where('business_id', $business_id)->with(['contact'])->findOrFail($transaction_id);

            $transaction_before = $transaction->replicate();

            if (!(auth()->user()->can('purchase.payments') || auth()->user()->can('sell.payments') || auth()->user()->can('all_expense.access') || auth()->user()->can('view_own_expense'))) {
                abort(403, 'Unauthorized action.');
            }
            if($transaction->type == 'expense'){

                // check balance
                $account = app('App\Http\Controllers\AccountController')->getAccountBalance($request->account_id);
                // dd($request->all());
                if($account->balance < $this->transactionUtil->num_uf($request->amount)){
                    $output = ['success' => 0,
                                'msg' => __('messages.can_not_expense_more_than_balance')
                            ];
                    return redirect('expenses')->with('status', $output);
                }
            }

            if ($transaction->payment_status != 'paid') {
                $inputs = $request->only(['amount', 'method', 'note', 'card_number', 'card_holder_name',
                'card_transaction_number', 'card_type', 'card_month', 'card_year', 'card_security',
                'cheque_number','cheque_date','issue_bank','deposit_bank', 'bank_account_number']);
                $inputs['paid_on'] = $this->transactionUtil->uf_date($request->input('paid_on'));

                $inputs['transaction_id'] = $transaction->id;
                $inputs['amount'] = $this->transactionUtil->num_uf($inputs['amount']);
                $inputs['created_by'] = auth()->user()->id;
                $inputs['payment_for'] = $transaction->contact_id;

                if ($inputs['method'] == 'cheque' || $inputs['method'] == 'bank_transfer' || $inputs['method'] == 'tds' || $inputs['method'] == 'vds') {
                    $inputs['cheque_date'] = $this->transactionUtil->uf_date($request->input('cheque_date'));
                }else{
                    $inputs['cheque_date'] = null;
                }
                if ($inputs['method'] == 'custom_pay_1') {
                    $inputs['transaction_no'] = $request->input('transaction_no_1');
                } elseif ($inputs['method'] == 'custom_pay_2') {
                    $inputs['transaction_no'] = $request->input('transaction_no_2');
                } elseif ($inputs['method'] == 'custom_pay_3') {
                    $inputs['transaction_no'] = $request->input('transaction_no_3');
                }
                // dd($inputs);
                if (!empty($request->input('account_id')) && $inputs['method'] != 'advance') {
                    $inputs['account_id'] = $request->input('account_id');
                }

                $prefix_type = 'purchase_payment';
                if (in_array($transaction->type, ['sell', 'sell_return'])) {
                    $prefix_type = 'sell_payment';
                } elseif (in_array($transaction->type, ['expense', 'expense_refund'])) {
                    $prefix_type = 'expense_payment';
                }

                DB::beginTransaction();

                $ref_count = $this->transactionUtil->setAndGetReferenceCount($prefix_type);
                //Generate reference number
                $inputs['payment_ref_no'] = $this->transactionUtil->generateReferenceNumberFormatted($prefix_type, $ref_count,$business_id,$inputs['paid_on']);

                $inputs['business_id'] = $request->session()->get('business.id');
                $inputs['document'] = $this->transactionUtil->uploadFile($request, 'document', 'documents');

                //Pay from advance balance
                $payment_amount = $inputs['amount'];
                $contact_balance = !empty($transaction->contact) ? $transaction->contact->balance : 0;
                if ($inputs['method'] == 'advance' && $inputs['amount'] > $contact_balance) {
                    throw new AdvanceBalanceNotAvailable(__('lang_v1.required_advance_balance_not_available'));
                }
                
                if (!empty($inputs['amount'])) {
                    if(!$inputs['method']){
                        return redirect()->back()->with(['status' => ['success' => false,
                            'msg' => 'Select payment method'
                        ]]);
                    }
                    $tp = TransactionPayment::create($inputs);

                    // Handle product-wise payments or distribute proportionally
                    if (in_array($transaction->type, ['sell', 'sell_return']) && !empty($inputs['amount'])) {
                        $sale_line_extended = $request->input('sale_line_extended', []);
                        $product_extended = $request->input('product_extended', []);
                        $quantity_extended = $request->input('quantity_extended', []);
                        $amount_extended = $request->input('amount_extended', []);
                        if(count($quantity_extended) != count($product_extended)){
                            array_shift($quantity_extended);
                            array_shift($amount_extended);
                        }
                        // If product_extended is provided, use product-wise payment
                        if (!empty($product_extended) && count($product_extended) > 0) {
                            $product_payment = [];
                            $total_product_amount = 0;
                            
                            // Remove first empty element if exists
                            if (isset($product_extended[0]) && empty($product_extended[0])) {
                                array_shift($sale_line_extended);
                                array_shift($product_extended);
                                array_shift($quantity_extended);
                                array_shift($amount_extended);
                            }
                            for ($i = 0; $i < count($product_extended); $i++) {
                                if (!empty($product_extended[$i]) && !empty($amount_extended[$i]) && $amount_extended[$i] > 0) {
                                    $product_payment[] = [
                                        'transaction_id' => $transaction->id,
                                        'payment_id' => $tp->id,
                                        'product_id' => $product_extended[$i],
                                        'quantity' => !empty($quantity_extended[$i]) ? $quantity_extended[$i] : 0,
                                        'amount' => $amount_extended[$i],
                                        // 'created_by' => auth()->user()->id,
                                        'created_at' => date('Y-m-d H:i:s'),
                                        // 'updated_at' => date('Y-m-d H:i:s')
                                    ];
                                    $total_product_amount += $amount_extended[$i];                                    
                                    TransactionSellLine::where('id', $sale_line_extended[$i])->increment('paid_amount', $amount_extended[$i]);
                                }
                            }
                            if (count($product_payment) > 0) {
                                // Validate total amount matches payment amount
                                if (abs($total_product_amount - $inputs['amount']) > 0.01) {
                                    DB::rollBack();
                                    $output = ['success' => false,
                                        'msg' => 'Total product payment amount (' . $total_product_amount . ') does not match payment amount (' . $inputs['amount'] . ')'
                                    ];
                                    return redirect()->back()->with(['status' => $output]);
                                }

                                ProductPayment::insert($product_payment);
                            }
                        } else {
                            // Distribute payment across sell lines proportionally
                            $sell_lines = TransactionSellLine::where('transaction_id', $transaction_id)
                                ->whereNull('parent_sell_line_id')
                                ->get();
                            
                            if ($sell_lines->count() > 0) {
                                // Calculate total line amount for each sell line
                                $line_totals = [];
                                $grand_total = 0;
                                
                                foreach ($sell_lines as $line) {
                                    $line_total = ($line->quantity * $line->unit_price_before_discount) - $line->get_discount_amount() + $line->item_tax;
                                    $line_totals[$line->id] = $line_total;
                                    $grand_total += $line_total;
                                }
                                
                                // Distribute payment proportionally
                                if ($grand_total > 0) {
                                    $payment_amount = $inputs['amount'];
                                    $distributed_total = 0;
                                    
                                    foreach ($sell_lines as $index => $line) {
                                        if ($index == $sell_lines->count() - 1) {
                                            // Last line gets remaining amount to avoid rounding issues
                                            $line_payment = $payment_amount - $distributed_total;
                                        } else {
                                            $line_payment = ($line_totals[$line->id] / $grand_total) * $payment_amount;
                                            $distributed_total += $line_payment;
                                        }
                                        
                                        $line->paid_amount = ($line->paid_amount ?? 0) + $line_payment;
                                        $line->save();
                                    }
                                }
                            }
                        }
                    }
                    $inputs['transaction_type'] = $transaction->type;
                    event(new TransactionPaymentAdded($tp, $inputs));
                }

                //update payment status
                $payment_status = $this->transactionUtil->updatePaymentStatus($transaction_id, $transaction->final_total);
                $transaction->payment_status = $payment_status;

                $transaction->save();

                $this->transactionUtil->activityLog($transaction, 'payment_edited', $transaction_before);
                
                DB::commit();
            }

            $output = ['success' => true,
                            'msg' => __('purchase.payment_added_success')
                        ];
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            $msg = __('messages.something_went_wrong');

            if (get_class($e) == \App\Exceptions\AdvanceBalanceNotAvailable::class) {
                $msg = $e->getMessage();
            } else {
                \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            }

            $output = ['success' => false,
                          'msg' => $msg
                      ];
        }

        return redirect()->back()->with(['status' => $output]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        if (!auth()->user()->can('purchase.create') && !auth()->user()->can('sell.create')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $transaction = Transaction::where('id', $id)
                                        ->with(['contact', 'business', 'transaction_for'])
                                        ->first();
            $payments_query = TransactionPayment::where('transaction_id', $id);

            $accounts_enabled = false;
            if ($this->moduleUtil->isModuleEnabled('account')) {
                $accounts_enabled = true;
                $payments_query->with(['payment_account']);
            }

            $payments = $payments_query->get();
            $location_id = !empty($transaction->location_id) ? $transaction->location_id : null;
            $payment_types = $this->transactionUtil->payment_types($location_id, true);
            $deposit_bank = DepositeBank::forDropdown();

            return view('transaction_payment.show_payments')
                    ->with(compact('transaction', 'payments', 'payment_types', 'accounts_enabled','deposit_bank'));
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (!auth()->user()->can('edit_purchase_payment') && !auth()->user()->can('edit_sell_payment')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $business_id = request()->session()->get('user.business_id');

            $payment_line = TransactionPayment::where('method', '!=', 'advance')->findOrFail($id);
            
            $transaction = Transaction::where('id', $payment_line->transaction_id)
                                        ->where('business_id', $business_id)
                                        ->with(['contact', 'location'])
                                        ->first();
            $product_payments = ProductPayment::where('payment_id', $id)->get()->keyBy('product_id');

            $sell_lines = TransactionSellLine::where('transaction_id', $transaction->id)
                            ->with('product')
                            ->get();
            // dd($payment_line, $product_payments);
            foreach ($sell_lines as $line) {
                $line->line_total = ($line->quantity * $line->unit_price_before_discount) - $line->get_discount_amount() + $line->item_tax;
                $line->current_payment = isset($product_payments[$line->product_id]) ? $product_payments[$line->product_id]->amount : 0;
                $line->due = $line->line_total - ($line->paid_amount - $line->current_payment);
            }

            $payment_types = $this->transactionUtil->payment_types($transaction->location);
            $deposit_bank = DepositeBank::forDropdownAll();

            $due = $transaction->final_total - $this->transactionUtil->getTotalPaid($transaction->id);
            //Accounts
            $accounts = $this->moduleUtil->accountsDropdown($business_id, true, false, true);
            $accounts = filter_accessible_accounts($accounts);

            return view('transaction_payment.edit_payment_row')
                        ->with(compact('transaction', 'payment_types', 'payment_line', 'accounts','deposit_bank', 'product_payments', 'sell_lines', 'due'));
        }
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
        if (!auth()->user()->can('edit_purchase_payment') && !auth()->user()->can('edit_sell_payment') && !auth()->user()->can('all_expense.access') && !auth()->user()->can('view_own_expense')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $inputs = $request->only(['amount', 'method', 'note', 'card_number', 'card_holder_name',
            'card_transaction_number', 'card_type', 'card_month', 'card_year', 'card_security',
            'cheque_number','cheque_date','issue_bank','deposit_bank', 'bank_account_number']);
            $inputs['paid_on'] = $this->transactionUtil->uf_date($request->input('paid_on'), false);
            $inputs['amount'] = $this->transactionUtil->num_uf($inputs['amount']);

            if ($inputs['method'] == 'cheque' || $inputs['method'] == 'bank_transfer' || $inputs['method'] == 'tds' || $inputs['method'] == 'vds') {
                $inputs['cheque_date'] = $this->transactionUtil->uf_date($request->input('cheque_date'));
            }else{
                $inputs['cheque_date'] = null;
            }
            if ($inputs['method'] == 'custom_pay_1') {
                $inputs['transaction_no'] = $request->input('transaction_no_1');
            } elseif ($inputs['method'] == 'custom_pay_2') {
                $inputs['transaction_no'] = $request->input('transaction_no_2');
            } elseif ($inputs['method'] == 'custom_pay_3') {
                $inputs['transaction_no'] = $request->input('transaction_no_3');
            }

            if (!empty($request->input('account_id'))) {
                $inputs['account_id'] = $request->input('account_id');
            }

            $payment = TransactionPayment::where('method', '!=', 'advance')->findOrFail($id);
            //Update parent payment if exists
            if (!empty($payment->parent_id)) {
                $parent_payment = TransactionPayment::find($payment->parent_id);
                $parent_payment->amount = $parent_payment->amount - ($payment->amount - $inputs['amount']);

                $parent_payment->save();
            }

            $business_id = $request->session()->get('user.business_id');

            $transaction = Transaction::where('business_id', $business_id)
                                ->find($payment->transaction_id);
            if($transaction->type == 'expense'){

                // check balance
                $account = app('App\Http\Controllers\AccountController')->getAccountBalance($request->account_id);
                // dd($request->all());
                if($account->balance < $this->transactionUtil->num_uf($request->amount - $payment->amount)){
                    $output = ['success' => 0,
                                'msg' => __('messages.can_not_expense_more_than_balance')
                            ];
                    return redirect('expenses')->with('status', $output);
                }
            }

            $transaction_before = $transaction->replicate();
            $document_name = $this->transactionUtil->uploadFile($request, 'document', 'documents');
            if (!empty($document_name)) {
                $inputs['document'] = $document_name;
            }

            DB::beginTransaction();

            $old_payment_amount = $payment->amount;
            $payment->update($inputs);
            
            // Handle product-wise payments update
            if (in_array($transaction->type, ['sell', 'sell_return'])) {
                // Delete old product payments for this payment (handles removed products)
                ProductPayment::where('payment_id', $id)->delete();
                
                // Process new product payments (handles added/updated products)
                $product_extended = $request->input('product_extended', []);
                $quantity_extended = $request->input('quantity_extended', []);
                $amount_extended = $request->input('amount_extended', []);

                // Only process if product_extended array is provided and not empty
                if (!empty($product_extended) && is_array($product_extended) && count($product_extended) > 0) {
                    $product_payment = [];
                    $total_product_amount = 0;
                    
                    // Process each product payment
                    for ($i = 0; $i < count($product_extended); $i++) {
                        if (!empty($product_extended[$i]) && isset($amount_extended[$i]) && $amount_extended[$i] !== '' && $amount_extended[$i] !== null) {
                            // Convert formatted amount to numeric
                            $amount = $this->transactionUtil->num_uf($amount_extended[$i]);
                            
                            // Only add if amount is greater than 0
                            if ($amount > 0) {
                                $product_payment[] = [
                                    'transaction_id' => $transaction->id,
                                    'payment_id' => $id,
                                    'product_id' => $product_extended[$i],
                                    'quantity' => !empty($quantity_extended[$i]) ? $quantity_extended[$i] : 0,
                                    'amount' => $amount,
                                    'created_at' => date('Y-m-d H:i:s'),
                                ];
                                $total_product_amount += $amount;
                            }
                        }
                    }
                    
                    // Insert new product payments if any
                    if (count($product_payment) > 0) {
                        // Validate total amount matches payment amount
                        if (abs($total_product_amount - $inputs['amount']) > 0.01) {
                            DB::rollBack();
                            $output = ['success' => false,
                                'msg' => 'Total product payment amount (' . $total_product_amount . ') does not match payment amount (' . $inputs['amount'] . ')'
                            ];
                            return redirect()->back()->with(['status' => $output]);
                        }
                        
                        ProductPayment::insert($product_payment);
                        
                        // Recalculate paid_amount for all sell lines based on all product payments
                        $sell_lines = TransactionSellLine::where('transaction_id', $transaction->id)
                            ->whereNull('parent_sell_line_id')
                            ->get();
                        
                        // Get all product payments for this transaction grouped by product_id
                        $all_product_payments = ProductPayment::where('transaction_id', $transaction->id)
                            ->get()
                            ->groupBy('product_id');
                        
                        foreach ($sell_lines as $line) {
                            // Calculate line total
                            $line_total = ($line->quantity * $line->unit_price_before_discount) - $line->get_discount_amount() + $line->item_tax;
                            
                            // Get total of all product payments for this product across all payments
                            $total_product_payments = isset($all_product_payments[$line->product_id]) 
                                ? $all_product_payments[$line->product_id]->sum('amount') 
                                : 0;
                            
                            // Set paid_amount to the total product payments, but don't exceed line total
                            $line->paid_amount = min($total_product_payments, $line_total);
                            $line->save();
                        }
                    } else {
                        // No product payments provided, distribute proportionally
                        $sell_lines = TransactionSellLine::where('transaction_id', $transaction->id)
                            ->whereNull('parent_sell_line_id')
                            ->get();
                        
                        if ($sell_lines->count() > 0) {
                            // Calculate line totals for proportional distribution
                            $line_totals = [];
                            $grand_total = 0;
                            
                            foreach ($sell_lines as $line) {
                                $line_total = ($line->quantity * $line->unit_price_before_discount) - $line->get_discount_amount() + $line->item_tax;
                                $line_totals[$line->id] = $line_total;
                                $grand_total += $line_total;
                            }
                            
                            if ($grand_total > 0) {
                                $payment_amount = $inputs['amount'];
                                $distributed_total = 0;
                                
                                // Create product payments for proportional distribution
                                $proportional_product_payments = [];
                                
                                foreach ($sell_lines as $index => $line) {
                                    if ($index == $sell_lines->count() - 1) {
                                        // Last line gets remaining amount to avoid rounding issues
                                        $line_payment = $payment_amount - $distributed_total;
                                    } else {
                                        $line_payment = ($line_totals[$line->id] / $grand_total) * $payment_amount;
                                        $distributed_total += $line_payment;
                                    }
                                    
                                    if ($line_payment > 0) {
                                        $proportional_product_payments[] = [
                                            'transaction_id' => $transaction->id,
                                            'payment_id' => $id,
                                            'product_id' => $line->product_id,
                                            'quantity' => $line->quantity,
                                            'amount' => $line_payment,
                                            'created_at' => date('Y-m-d H:i:s'),
                                        ];
                                    }
                                }
                                
                                // Insert proportional product payments
                                if (count($proportional_product_payments) > 0) {
                                    ProductPayment::insert($proportional_product_payments);
                                }
                                
                                // Recalculate paid_amount for all sell lines
                                $all_product_payments = ProductPayment::where('transaction_id', $transaction->id)
                                    ->get()
                                    ->groupBy('product_id');
                                
                                foreach ($sell_lines as $line) {
                                    $line_total = ($line->quantity * $line->unit_price_before_discount) - $line->get_discount_amount() + $line->item_tax;
                                    
                                    $total_product_payments = isset($all_product_payments[$line->product_id]) 
                                        ? $all_product_payments[$line->product_id]->sum('amount') 
                                        : 0;
                                    
                                    $line->paid_amount = min($total_product_payments, $line_total);
                                    $line->save();
                                }
                            }
                        }
                    }
                } else {
                    // No product_extended array provided, distribute proportionally
                    $sell_lines = TransactionSellLine::where('transaction_id', $transaction->id)
                        ->whereNull('parent_sell_line_id')
                        ->get();
                    
                    if ($sell_lines->count() > 0) {
                        // Calculate line totals for proportional distribution
                        $line_totals = [];
                        $grand_total = 0;
                        
                        foreach ($sell_lines as $line) {
                            $line_total = ($line->quantity * $line->unit_price_before_discount) - $line->get_discount_amount() + $line->item_tax;
                            $line_totals[$line->id] = $line_total;
                            $grand_total += $line_total;
                        }
                        
                        if ($grand_total > 0) {
                            $payment_amount = $inputs['amount'];
                            $distributed_total = 0;
                            
                            // Create product payments for proportional distribution
                            $proportional_product_payments = [];
                            
                            foreach ($sell_lines as $index => $line) {
                                if ($index == $sell_lines->count() - 1) {
                                    // Last line gets remaining amount to avoid rounding issues
                                    $line_payment = $payment_amount - $distributed_total;
                                } else {
                                    $line_payment = ($line_totals[$line->id] / $grand_total) * $payment_amount;
                                    $distributed_total += $line_payment;
                                }
                                
                                if ($line_payment > 0) {
                                    $proportional_product_payments[] = [
                                        'transaction_id' => $transaction->id,
                                        'payment_id' => $id,
                                        'product_id' => $line->product_id,
                                        'quantity' => $line->quantity,
                                        'amount' => $line_payment,
                                        'created_at' => date('Y-m-d H:i:s'),
                                    ];
                                }
                            }
                            
                            // Insert proportional product payments
                            if (count($proportional_product_payments) > 0) {
                                ProductPayment::insert($proportional_product_payments);
                            }
                            
                            // Recalculate paid_amount for all sell lines
                            $all_product_payments = ProductPayment::where('transaction_id', $transaction->id)
                                ->get()
                                ->groupBy('product_id');
                            
                            foreach ($sell_lines as $line) {
                                $line_total = ($line->quantity * $line->unit_price_before_discount) - $line->get_discount_amount() + $line->item_tax;
                                
                                $total_product_payments = isset($all_product_payments[$line->product_id]) 
                                    ? $all_product_payments[$line->product_id]->sum('amount') 
                                    : 0;
                                
                                $line->paid_amount = min($total_product_payments, $line_total);
                                $line->save();
                            }
                        }
                    }
                }
            }

            //update payment status
            $payment_status = $this->transactionUtil->updatePaymentStatus($payment->transaction_id);
            $transaction->payment_status = $payment_status;

            $this->transactionUtil->activityLog($transaction, 'payment_edited', $transaction_before);

            DB::commit();

            //event
            event(new TransactionPaymentUpdated($payment, $transaction->type));

            $output = ['success' => true,
                            'msg' => __('purchase.payment_updated_success')
                        ];
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => false,
                          'msg' => __('messages.something_went_wrong')
                      ];
        }

        return redirect()->back()->with(['status' => $output]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!auth()->user()->can('delete_purchase_payment') && !auth()->user()->can('delete_sell_payment') && !auth()->user()->can('all_expense.access') && !auth()->user()->can('view_own_expense')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {

                $payment = TransactionPayment::findOrFail($id);

                DB::beginTransaction();

                if (!empty($payment->transaction_id)) {
                    // Deduct payment from sell lines
                    $payment_transaction = Transaction::find($payment->transaction_id);
                    if ($payment_transaction && in_array($payment_transaction->type, ['sell', 'sell_return']) && !empty($payment->amount)) {
                        // Check if product payments exist
                        $product_payments = ProductPayment::where('payment_id', $id)->get();
                        
                        if ($product_payments->count() > 0) {
                            // Deduct based on product payments
                            $sell_lines = TransactionSellLine::where('transaction_id', $payment->transaction_id)
                                ->whereNull('parent_sell_line_id')
                                ->get();
                            
                            foreach ($sell_lines as $line) {
                                $product_payment_total = $product_payments->where('product_id', $line->product_id)->sum('amount');
                                if ($product_payment_total > 0) {
                                    $line->paid_amount = max(0, ($line->paid_amount ?? 0) - $product_payment_total);
                                    $line->save();
                                }
                            }
                        } else {
                            // Deduct proportionally if no product payments
                            $sell_lines = TransactionSellLine::where('transaction_id', $payment->transaction_id)
                                ->whereNull('parent_sell_line_id')
                                ->get();
                            
                            if ($sell_lines->count() > 0) {
                                // Calculate total line amount for each sell line
                                $line_totals = [];
                                $grand_total = 0;
                                
                                foreach ($sell_lines as $line) {
                                    $line_total = ($line->quantity * $line->unit_price_before_discount) - $line->get_discount_amount() + $line->item_tax;
                                    $line_totals[$line->id] = $line_total;
                                    $grand_total += $line_total;
                                }
                                
                                // Deduct payment proportionally
                                if ($grand_total > 0) {
                                    $payment_amount = $payment->amount;
                                    $deducted_total = 0;
                                    
                                    foreach ($sell_lines as $index => $line) {
                                        if ($index == $sell_lines->count() - 1) {
                                            // Last line gets remaining deduction to avoid rounding issues
                                            $line_deduction = $payment_amount - $deducted_total;
                                        } else {
                                            $line_deduction = ($line_totals[$line->id] / $grand_total) * $payment_amount;
                                            $deducted_total += $line_deduction;
                                        }
                                        
                                        $line->paid_amount = max(0, ($line->paid_amount ?? 0) - $line_deduction);
                                        $line->save();
                                    }
                                }
                            }
                        }
                    }
                    
                    ProductPayment::where('payment_id',$id)->delete();
                    TransactionPayment::deletePayment($payment);
                    
                    //Delete from recovered section
                    TransactionRecoverd::where('payment_id',$id)->delete();
                } else { //advance payment
                    $adjusted_payments = TransactionPayment::where('parent_id', 
                                                $payment->id)
                                                ->get();

                    $total_adjusted_amount = $adjusted_payments->sum('amount');

                    //Get customer advance share from payment and deduct from advance balance
                    $total_customer_advance = $payment->amount - $total_adjusted_amount;
                    if ($total_customer_advance > 0) {
                        $this->transactionUtil->updateContactBalance($payment->payment_for, $total_customer_advance , 'deduct');
                    }

                    //Delete all child payments
                    foreach ($adjusted_payments as $adjusted_payment) {
                        //Make parent payment null as it will get deleted
                        $adjusted_payment->parent_id = null;
                        TransactionPayment::deletePayment($adjusted_payment);
                    }

                    //Delete advance payment
                    TransactionPayment::deletePayment($payment);

                }
                
                
                DB::commit();

                $output = ['success' => true,
                                'msg' => __('purchase.payment_deleted_success')
                            ];
            } catch (\Exception $e) {
                DB::rollBack();
                dd($e);
                \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
                
                $output = ['success' => false,
                                'msg' => __('messages.something_went_wrong')
                            ];
            }

            return $output;
        }
    }

    /**
     * Adds new payment to the given transaction.
     *
     * @param  int  $transaction_id
     * @return \Illuminate\Http\Response
     */
    public function addPayment($transaction_id)
    {
        if (!auth()->user()->can('purchase.payments') && !auth()->user()->can('sell.payments') && !auth()->user()->can('all_expense.access') && !auth()->user()->can('view_own_expense')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $business_id = request()->session()->get('user.business_id');

            $transaction = Transaction::where('business_id', $business_id)
                                        ->with(['contact', 'location'])
                                        ->findOrFail($transaction_id);
            if ($transaction->payment_status != 'paid') {
                $show_advance = in_array($transaction->type, ['sell', 'purchase']) ? true : false;
                $payment_types = $this->transactionUtil->payment_types($transaction->location, $show_advance);
                $deposit_bank = DepositeBank::forDropdownAll();

                $paid_amount = $this->transactionUtil->getTotalPaid($transaction_id);
                $amount = $transaction->final_total - $paid_amount;
                if ($amount < 0) {
                    $amount = 0;
                }

                $amount_formated = $this->transactionUtil->num_f($amount);

                $payment_line = new TransactionPayment();
                $payment_line->amount = $amount;
                $payment_line->method = '';
                $payment_line->paid_on = \Carbon::now()->toDateString();
                
                // Load sell lines for sell/sell_return transactions
                $sell_lines = null;
                if (in_array($transaction->type, ['sell', 'sell_return'])) {
                    $sell_lines = TransactionSellLine::where('transaction_id', $transaction->id)
                        ->whereNull('parent_sell_line_id')
                        ->with('product')
                        ->get();
                    
                    foreach ($sell_lines as $line) {
                        // Calculate line total: (quantity * unit_price_before_discount) - discount + tax
                        $line->line_total = ($line->quantity * $line->unit_price_before_discount) - $line->get_discount_amount() + $line->item_tax;
                        // Calculate due: line_total - paid_amount
                        $line->due = $line->line_total - ($line->paid_amount ?? 0);
                    }
                }
                
                //Accounts
                $accounts = $this->moduleUtil->accountsDropdown($business_id, true, false, true);
                $accounts = filter_accessible_accounts($accounts);

                $view = view('transaction_payment.payment_row')
                ->with(compact('transaction', 'payment_types', 'payment_line', 'amount_formated', 'accounts','deposit_bank', 'sell_lines'))->render();

                $output = [ 'status' => 'due',
                                    'view' => $view];
            } else {
                $output = [ 'status' => 'paid',
                                'view' => '',
                                'msg' => __('purchase.amount_already_paid')  ];
            }

            return json_encode($output);
        }
    }

    /**
     * Shows contact's payment due modal
     *
     * @param  int  $contact_id
     * @return \Illuminate\Http\Response
     */
    public function getPayContactDue($contact_id)
    {
        if (!auth()->user()->can('purchase.create')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $business_id = request()->session()->get('user.business_id');

            $due_payment_type = request()->input('type');
            $query = Contact::where('contacts.id', $contact_id)
                            ->leftjoin('transactions AS t', function ($join) {
                        //Skip deleted transactions so they don't count in the due
                        $join->on('contacts.id', '=', 't.contact_id')->whereNull('t.deleted_at');
                    });
            if ($due_payment_type == 'purchase') {
                $query->select(
                    DB::raw("SUM(IF(t.type = 'purchase', final_total, 0)) as total_purchase"),
                    DB::raw("SUM(IF(t.type = 'purchase', (SELECT SUM(amount) FROM transaction_payments WHERE transaction_payments.transaction_id=t.id), 0)) as total_paid"),
                    'contacts.name',
                    'contacts.supplier_business_name',
                    'contacts.id as contact_id'
                    );
            } elseif ($due_payment_type == 'purchase_return') {
                $query->select(
                    DB::raw("SUM(IF(t.type = 'purchase_return', final_total, 0)) as total_purchase_return"),
                    DB::raw("SUM(IF(t.type = 'purchase_return', (SELECT SUM(amount) FROM transaction_payments WHERE transaction_payments.transaction_id=t.id), 0)) as total_return_paid"),
                    'contacts.name',
                    'contacts.supplier_business_name',
                    'contacts.id as contact_id'
                    );
            } elseif ($due_payment_type == 'sell') {
                $query->select(
                    DB::raw("SUM(IF(t.type = 'sell' AND t.status = 'final', final_total, 0)) as total_invoice"),
                    DB::raw("SUM(IF(t.type = 'sell' AND t.status = 'final', (SELECT SUM(IF(is_return = 1,-1*amount,amount)) FROM transaction_payments WHERE transaction_payments.transaction_id=t.id), 0)) as total_paid"),
                    'contacts.name',
                    'contacts.supplier_business_name',
                    'contacts.id as contact_id'
                );
            } elseif ($due_payment_type == 'sell_return') {
                $query->select(
                    DB::raw("SUM(IF(t.type = 'sell_return', final_total, 0)) as total_sell_return"),
                    DB::raw("SUM(IF(t.type = 'sell_return', (SELECT SUM(amount) FROM transaction_payments WHERE transaction_payments.transaction_id=t.id), 0)) as total_return_paid"),
                    'contacts.name',
                    'contacts.supplier_business_name',
                    'contacts.id as contact_id'
                    );
            }

            //Query for opening balance details
            $query->addSelect(
                DB::raw("SUM(IF(t.type = 'opening_balance', final_total, 0)) as opening_balance"),
                DB::raw("SUM(IF(t.type = 'opening_balance', (SELECT SUM(amount) FROM transaction_payments WHERE transaction_payments.transaction_id=t.id), 0)) as opening_balance_paid")
            );
            $contact_details = $query->first();
            
            $payment_line = new TransactionPayment();
            if ($due_payment_type == 'purchase') {
                $contact_details->total_purchase = empty($contact_details->total_purchase) ? 0 : $contact_details->total_purchase;
                $payment_line->amount = $contact_details->total_purchase -
                                    $contact_details->total_paid;
            } elseif ($due_payment_type == 'purchase_return') {
                $payment_line->amount = $contact_details->total_purchase_return -
                                    $contact_details->total_return_paid;
            } elseif ($due_payment_type == 'sell') {
                $contact_details->total_invoice = empty($contact_details->total_invoice) ? 0 : $contact_details->total_invoice;

                $payment_line->amount = $contact_details->total_invoice -
                                    $contact_details->total_paid;
            } elseif ($due_payment_type == 'sell_return') {
                $payment_line->amount = $contact_details->total_sell_return -
                                    $contact_details->total_return_paid;
            }

            //If opening balance due exists add to payment amount
            $contact_details->opening_balance = !empty($contact_details->opening_balance) ? $contact_details->opening_balance : 0;
            $contact_details->opening_balance_paid = !empty($contact_details->opening_balance_paid) ? $contact_details->opening_balance_paid : 0;
            $ob_due = $contact_details->opening_balance - $contact_details->opening_balance_paid;
            if ($ob_due > 0) {
                $payment_line->amount += $ob_due;
            }

            $amount_formated = $this->transactionUtil->num_f($payment_line->amount);

            $contact_details->total_paid = empty($contact_details->total_paid) ? 0 : $contact_details->total_paid;
            
            $payment_line->method = 'cash';
            $payment_line->paid_on = \Carbon::now()->toDateTimeString();
                   
            $payment_types = $this->transactionUtil->payment_types(null, false, $business_id);

            //Accounts
            $accounts = $this->moduleUtil->accountsDropdown($business_id, true);
            $deposit_bank = DepositeBank::forDropdownAll();

            return view('transaction_payment.pay_supplier_due_modal')
                        ->with(compact('contact_details', 'payment_types', 'payment_line', 'due_payment_type', 'ob_due', 'amount_formated', 'accounts', 'deposit_bank'));
        }
    }

    /**
     * Adds Payments for Contact due
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function postPayContactDue(Request  $request)
    {
        if (!auth()->user()->can('purchase.create') && !auth()->user()->can('sell.create')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            DB::beginTransaction();
            
            $this->transactionUtil->payContact($request);

            DB::commit();
            $output = ['success' => true,
                            'msg' => __('purchase.payment_added_success')
                        ];
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => false,
                          'msg' => "File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage()
                      ];
        }

        return redirect()->back()->with(['status' => $output]);
    }

    /**
     * Shows contact's payment due modal
     *
     * @param  int  $contact_id
     * @return \Illuminate\Http\Response
     */
    public function getPayEmployeePay($employee_id)
    {
        if (!auth()->user()->can('purchase.create')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $business_id = request()->session()->get('user.business_id');

            $due_payment_type = request()->input('type');
            $query = Employee::where('employees.id', $employee_id)
                            ->select('employees.first_name', 'employees.last_name', 'employees.id',
                                DB::raw("SUM(amount) as total_paid"),
                            )
                            ->leftjoin('transaction_employee_payments AS t', 'employees.id', '=', 't.payment_for');
            $contact_details = $query->first();
            
            $payment_line = new TransactionEmployeePayment();
            $amount_formated = $this->transactionUtil->num_f($payment_line->amount);

            $payment_line->amount = $contact_details->total_paid ?? 0;
            $payment_line->method = 'cash';
            $payment_line->paid_on = \Carbon::now()->toDateTimeString();
                   
            $payment_types = $this->transactionUtil->payment_types(null, false, $business_id);

            //Accounts
            $accounts = $this->moduleUtil->accountsDropdown($business_id, true);
            $deposit_bank = DepositeBank::forDropdownAll();

            return view('transaction_payment.pay_employee_due_modal')
                        ->with(compact('contact_details', 'payment_types', 'payment_line', 'due_payment_type', 'amount_formated', 'accounts', 'deposit_bank'));
        }
    }

    /**
     * Adds Payments for Contact due
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function postPayEmployeePay(Request $request)
    {
        if (!auth()->user()->can('purchase.create') && !auth()->user()->can('sell.create')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            DB::beginTransaction();
            
            $this->transactionUtil->payEmployee($request);

            DB::commit();
            $output = ['success' => true,
                            'msg' => __('purchase.payment_added_success')
                        ];
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => false,
                          'msg' => "File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage()
                      ];
        }

        return redirect()->back()->with(['status' => $output]);
    }

    /**
     * view details of single..,
     * payment.
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function viewPayment($payment_id)
    {
        if (!auth()->user()->can('purchase.create') && !auth()->user()->can('sell.create')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $business_id = request()->session()->get('business.id');
            $single_payment_line = TransactionPayment::with(['deposit_bank_details'])->findOrFail($payment_id);
            // dd($single_payment_line->deposit_bank_details);
            $transaction = null;
            if (!empty($single_payment_line->transaction_id)) {
                $transaction = Transaction::where('id', $single_payment_line->transaction_id)
                                ->with(['contact', 'location', 'transaction_for'])
                                ->first();
            } else {
                $child_payment = TransactionPayment::where('business_id', $business_id)
                        ->where('parent_id', $payment_id)
                        ->with(['transaction', 'transaction.contact', 'transaction.location', 'transaction.transaction_for'])
                        ->first();
                $transaction = !empty($child_payment) ? $child_payment->transaction : null;
            }

            $payment_types = $this->transactionUtil->payment_types(null, false, $business_id);
            $deposit_bank = DepositeBank::forDropdown();

            return view('transaction_payment.single_payment_view')
                    ->with(compact('single_payment_line', 'transaction', 'payment_types','deposit_bank'));
        }
    }

    /**
     * Retrieves all the child payments of a parent payments
     * payment.
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function showChildPayments($payment_id)
    {
        if (!auth()->user()->can('purchase.payments') && !auth()->user()->can('sell.payments')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $business_id = request()->session()->get('business.id');

            $child_payments = TransactionPayment::where('business_id', $business_id)
                                                    ->where('parent_id', $payment_id)
                                                    ->with(['transaction', 'transaction.contact'])
                                                    ->get();

            $payment_types = $this->transactionUtil->payment_types(null, false, $business_id);
            $deposit_bank = DepositeBank::forDropdown();

            return view('transaction_payment.show_child_payments')
                    ->with(compact('child_payments', 'payment_types','deposit_bank'));
        }
    }

    /**
    * Retrieves list of all opening balance payments.
    *
    * @param  int  $contact_id
    * @return \Illuminate\Http\Response
    */

    public function getOpeningBalancePayments($contact_id)
    {
        if (!auth()->user()->can('purchase.payments') && !auth()->user()->can('sell.payments')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('business.id');
        if (request()->ajax()) {
            $query = TransactionPayment::leftjoin('transactions as t', 'transaction_payments.transaction_id', '=', 't.id')
                ->where('t.business_id', $business_id)
                ->where('t.type', 'opening_balance')
                ->where('t.contact_id', $contact_id)
                ->where('transaction_payments.business_id', $business_id)
                ->select(
                    'transaction_payments.amount',
                    'method',
                    'paid_on',
                    'transaction_payments.payment_ref_no',
                    'transaction_payments.document',
                    'transaction_payments.id',
                    'cheque_number',
                    'card_transaction_number',
                    'bank_account_number'
                )
                ->groupBy('transaction_payments.id');


            $permitted_locations = auth()->user()->permitted_locations();
            if ($permitted_locations != 'all') {
                $query->whereIn('t.location_id', $permitted_locations);
            }
            
            return Datatables::of($query)
                ->editColumn('paid_on', '{{@format_datetime($paid_on)}}')
                ->editColumn('method', function ($row) {
                    $method = __('lang_v1.' . $row->method);
                    // if ($row->method == 'cheque') {
                    //     $method .= '<br>(' . __('lang_v1.cheque_no') . ': ' . $row->cheque_number . ')';
                    // } elseif ($row->method == 'card') {
                    //     $method .= '<br>(' . __('lang_v1.card_transaction_no') . ': ' . $row->card_transaction_number . ')';
                    // } elseif ($row->method == 'bank_transfer') {
                    //     $method .= '<br>(' . __('lang_v1.bank_account_no') . ': ' . $row->bank_account_number . ')';
                    // } elseif ($row->method == 'custom_pay_1') {
                    //     $method = __('lang_v1.custom_payment_1') . '<br>(' . __('lang_v1.transaction_no') . ': ' . $row->transaction_no . ')';
                    // } elseif ($row->method == 'custom_pay_2') {
                    //     $method = __('lang_v1.custom_payment_2') . '<br>(' . __('lang_v1.transaction_no') . ': ' . $row->transaction_no . ')';
                    // } elseif ($row->method == 'custom_pay_3') {
                    //     $method = __('lang_v1.custom_payment_3') . '<br>(' . __('lang_v1.transaction_no') . ': ' . $row->transaction_no . ')';
                    // }
                    return $method;
                })
                ->editColumn('amount', function ($row) {
                    return '<span class="display_currency paid-amount" data-orig-value="' . $row->amount . '" data-currency_symbol = true>' . $row->amount . '</span>';
                })
                ->addColumn('action', '<button type="button" class="btn btn-primary btn-xs view_payment" data-href="{{ action("TransactionPaymentController@viewPayment", [$id]) }}"><i class="fas fa-eye"></i> @lang("messages.view")
                    </button> <button type="button" class="btn btn-info btn-xs edit_payment" 
                    data-href="{{action("TransactionPaymentController@edit", [$id]) }}"><i class="glyphicon glyphicon-edit"></i> @lang("messages.edit")</button>
                    &nbsp; <button type="button" class="btn btn-danger btn-xs delete_payment" 
                    data-href="{{ action("TransactionPaymentController@destroy", [$id]) }}"
                    ><i class="fa fa-trash" aria-hidden="true"></i> @lang("messages.delete")</button> @if(!empty($document))<a href="{{asset("/uploads/documents/" . $document)}}" class="btn btn-success btn-xs" download=""><i class="fa fa-download"></i> @lang("purchase.download_document")</a>@endif')
                ->rawColumns(['amount', 'method', 'action'])
                ->make(true);
        }
    }

    /**
     * Shows payment list
     *
     * @return \Illuminate\Http\Response
     */
    public function sellPaymentList(Request $request)
    {
        if (!auth()->user()->can('account.access')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = $request->session()->get('user.business_id');
        $deposit_bank = DepositeBank::forDropdownAll();

        $payment_types = $this->transactionUtil->payment_types(null, true, $business_id);
        $accounts = $this->moduleUtil->accountsDropdown($business_id, true, false, true);
        $accounts = filter_accessible_accounts($accounts);

        if ($request->ajax()) {
            if ($request->get('transaction_id')) {
                $transaction = Transaction::where('business_id', $business_id)
                                            ->with(['contact', 'location'])
                                            ->findOrFail($request->get('transaction_id'));
                if ($transaction->payment_status != 'paid') {
                    $show_advance = in_array($transaction->type, ['sell', 'purchase']) ? true : false;
                    $payment_types = $this->transactionUtil->payment_types($transaction->location, $show_advance);

                    $paid_amount = $this->transactionUtil->getTotalPaid($request->get('transaction_id'));
                    $amount = $transaction->final_total - $paid_amount;
                    if ($amount < 0) {
                        $amount = 0;
                    }

                    $amount_formated = $this->transactionUtil->num_f($amount);

                    $payment_line = new TransactionPayment();
                    $payment_line->amount = $amount;
                    $payment_line->method = '';
                    $payment_line->deposit_bank = '';
                    $payment_line->paid_on = \Carbon::now()->toDateString();
                    //Accounts
                    // $sell_line_arr = [];
                    // $sell_lines_price_arr = [];
                    // $paid_lines_arr = [];
                    // $paid_lines_qty_arr = [];
                    // $paid_lines = ProductPayment::where('transaction_id', $transaction->id)->select('product_id', DB::raw('SUM(amount) as amount'), DB::raw('SUM(quantity) as quantity'))->groupBy('product_id')->get();
                    // foreach($paid_lines as $key => $value){
                    //     $paid_lines_arr[$value->product_id] = $value->amount;
                    //     $paid_lines_qty_arr[$value->product_id] = $value->quantity;
                    // }
                    $sell_lines = TransactionSellLine::with(['product.brand'])->where('transaction_id', $transaction->id)->select('id', 'unit_price_inc_tax', 'quantity', 'product_id', 'paid_amount')->get();
                    // foreach($sell_lines as $key => $value){
                    //     // $paid_line_val = isset($paid_lines_arr[$value->product_id]) ? $paid_lines_arr[$value->product_id] : [];
                    //     $sell_line_arr[$value->product_id] = $value->quantity;
                    //     $sell_lines_price_arr[$value->product_id] = $value->unit_price_inc_tax;


                    //     $value->line_price = $value->quantity * $value->unit_price_inc_tax;
                    //     // $value->due_quantity = $value->quantity - (isset($paid_lines_qty_arr[$value->product_id]) ? $paid_lines_qty_arr[$value->product_id] : 0);
                    //     $value->due_quantity = $value->quantity;
                    //     $value->due = ($value->line_price - (isset($paid_lines_arr[$value->product_id]) ? $paid_lines_arr[$value->product_id] : 0));
                    // }
                    // dd($sell_lines);

                    // $sell_lines = TransactionSellLine::where('transaction_id', $transaction->id)->pluck('quantity', 'product_id')->toArray();
                    // $sell_lines_price = TransactionSellLine::where('transaction_id', $transaction->id)->pluck('unit_price_inc_tax', 'product_id')->toArray();
                    
                    // $products = Product::whereIn('id', array_keys($sell_line_arr))->pluck('name', 'id');
                    $view = view('transaction_payment.payment_row_html')
                    ->with(compact('transaction', 'payment_types', 'payment_line', 'amount_formated', 'accounts','deposit_bank', 'sell_lines'))->render();

                    $output = [ 'status' => 'due',
                                'html_content' => $view,
                                'transaction' => $transaction,
                                'sell_lines' => $sell_lines
                            ];
                } else {
                    $output = [ 'status' => 'paid',
                                    'html_content' => '',
                                    'msg' => __('purchase.amount_already_paid')  ];
                }

                return json_encode($output);
            }

            $customer_id = $request->get('supplier_id', null);
            $contact_filter1 = !empty($customer_id) ? "AND t.contact_id=$customer_id" : '';
            $contact_filter2 = !empty($customer_id) ? "AND transactions.contact_id=$customer_id" : '';

            $location_id = $request->get('location_id', null);
            $parent_payment_query_part = empty($location_id) ? "AND transaction_payments.parent_id IS NULL" : "";

            $query = TransactionPayment::leftjoin('transactions as t', function ($join) use ($business_id) {
                $join->on('transaction_payments.transaction_id', '=', 't.id')
                    ->where('t.business_id', $business_id)
                    ->whereNull('t.deleted_at')
                    ->whereIn('t.type', ['sell', 'opening_balance']);
            })
                ->leftjoin('contacts as c', 't.contact_id', '=', 'c.id')
                ->leftjoin('customer_groups AS CG', 'c.customer_group_id', '=', 'CG.id')
                ->leftjoin('deposite_banks', 'transaction_payments.deposit_bank', '=', 'deposite_banks.id')
                ->leftjoin('product_payments', 'transaction_payments.id', '=', 'product_payments.payment_id')
                ->leftjoin('products', 'products.id', '=', 'product_payments.product_id')
                ->leftjoin('brands', 'brands.id', '=', 'products.brand_id')
                ->where('transaction_payments.business_id', $business_id)
                ->where(function ($q) use ($business_id, $contact_filter1, $contact_filter2, $parent_payment_query_part) {
                    $q->whereRaw("(transaction_payments.transaction_id IS NOT NULL AND t.type IN ('sell', 'opening_balance') $parent_payment_query_part $contact_filter1)")
                        ->orWhereRaw("EXISTS(SELECT * FROM transaction_payments as tp JOIN transactions ON tp.transaction_id = transactions.id WHERE transactions.type IN ('sell', 'opening_balance') AND transactions.business_id = $business_id AND tp.parent_id=transaction_payments.id $contact_filter2)");
                })
                ->select(
                    // DB::raw("IF(transaction_payments.transaction_id IS NULL, 
                    //             (SELECT c.name FROM transactions as ts
                    //             JOIN contacts as c ON ts.contact_id=c.id 
                    //             WHERE ts.id=(
                    //                     SELECT tps.transaction_id FROM transaction_payments as tps
                    //                     WHERE tps.parent_id=transaction_payments.id LIMIT 1
                    //                 )
                    //             ),
                    //             (SELECT CONCAT(COALESCE(CONCAT(c.supplier_business_name, '<br>'), ''), c.name) FROM transactions as ts JOIN
                    //                 contacts as c ON ts.contact_id=c.id
                    //                 WHERE ts.id=t.id 
                    //             )
                    //         ) as customer"),
                    'product_payments.amount as product_payment',
                    'product_payments.quantity',
                    'products.name as product_name',
                    'brands.name as brand_name',
                    'c.contact_id',
                    'c.name as customer',
                    'c.employee_name',
                    'transaction_payments.amount',
                    'transaction_payments.is_return',
                    'method',
                    'paid_on',
                    'transaction_payments.payment_ref_no',
                    'transaction_payments.document',
                    'transaction_payments.transaction_no',
                    't.invoice_no',
                    't.id as transaction_id',
                    'cheque_number',
                    'cheque_date',
                    'issue_bank',
                    'deposite_banks.name as deposit_bank',
                    'note',
                    'card_transaction_number',
                    'bank_account_number',
                    'transaction_payments.id as DT_RowId',
                    'CG.name as customer_group',
                    't.type'
                )
                // ->groupBy('transaction_payments.id')
                ;

            $start_date = $request->get('start_date');
            $end_date = $request->get('end_date');
            if (!empty($start_date) && !empty($end_date)) {
                $query->whereBetween(DB::raw('date(paid_on)'), [$start_date, $end_date]);
            }

            $permitted_locations = auth()->user()->permitted_locations();
            if ($permitted_locations != 'all') {
                // $query->whereIn('t.location_id', $permitted_locations);
            }
            
            if (!empty($request->get('customer_group_id'))) {
                $query->where('CG.id', $request->get('customer_group_id'));
            }

            if (!empty($location_id)) {
                $query->where('t.location_id', $location_id);
            }
            if (!empty($request->has('commission_agent'))) {
                $query->where('t.commission_agent', $request->get('commission_agent'));
            }

            if (!empty($request->get('employee_id'))) {
                $query->where('c.employee_id', $request->get('employee_id'));
            }
            if (!empty($request->get('region_id'))) {
                $query->where('c.region_id', $request->get('region_id'));
            }
            if (!empty($request->get('variation_id'))) {
                $query->where('products.id', $request->get('variation_id'));
            }
            if (!empty($request->get('brand_id'))) {
                $query->where('products.brand_id', $request->get('brand_id'));
            }
            if (!empty($request->get('payment_types'))) {
                $query->where('transaction_payments.method', $request->get('payment_types'));
            }

            // select `c`.`contact_id`, `c`.`name` as `customer`, `transaction_payments`.`amount`, `method`, `paid_on`, `transaction_payments`.`payment_ref_no`, `transaction_payments`.`document`, `transaction_payments`.`transaction_no`, `t`.`invoice_no`, `t`.`id` as `transaction_id`, `t`.`type` 
            // from `transaction_payments` left join `transactions` as `t` on `transaction_payments`.`transaction_id` = `t`.`id` 
            // left join `contacts` as `c` on `t`.`contact_id` = `c`.`id` 
            // where `transaction_payments`.`business_id` = 1 and ((transaction_payments.transaction_id IS NOT NULL AND t.type IN ('sell', 'opening_balance') AND transaction_payments.parent_id IS NULL ) or EXISTS(SELECT * FROM transaction_payments as tp JOIN transactions ON tp.transaction_id = transactions.id WHERE transactions.type IN ('sell') AND transactions.business_id = 1 AND tp.parent_id=transaction_payments.id )) and paid_on between '2022-08-02' and '2022-08-02'
            return Datatables::of($query)
                ->editColumn('invoice_no', function ($row) {
                    if (!empty($row->transaction_id)) {
                        return '<a data-href="' . action('SellController@show', [$row->transaction_id])
                        . '" href="#" data-container=".view_modal" class="btn-modal">' . $row->invoice_no . '</a>';
                    } else {
                        return '';
                    }
                })
                ->editColumn('paid_on', '{{@format_date($paid_on)}}')
                ->editColumn('cheque_date', '{{ isset($cheque_date) ? @format_date($cheque_date) : ""}}')
                ->editColumn('method', function ($row) use ($payment_types) {
                    $method = !empty($payment_types[$row->method]) ? $payment_types[$row->method] : '';
                    // if ($row->method == 'cheque') {
                    //     // $method .= '<br>(' . __('lang_v1.cheque_no') . ': ' . $row->cheque_number . ')';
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
                    if ($row->is_return == 1) {
                        $method .= '<br><small>(' . __('lang_v1.change_return') . ')</small>';
                    }
                    return $method;
                })
                ->editColumn('amount', function ($row) {
                    $amount = $row->product_payment ?? $row->amount;
                    $amount = $row->is_return == 1 ? -1 * $amount : $amount;
                    return '<span class="display_currency paid-amount" data-orig-value="' . $amount . '" data-currency_symbol = false>' . $amount . '</span>';
                })               
                ->addColumn('quantity', function ($row) {
                    return '<span class="quantity" data-orig-value="' . $row->quantity . '"" data-currency_symbol = false>' . $row->quantity . '</span>';

                })
                ->addColumn('action', function ($row) {
                    $action = '';
                    // $action = '
                    if((auth()->user()->can("edit_purchase_payment") && (in_array($row->type, ["purchase", "purchase_return"]))) || (auth()->user()->can("edit_sell_payment") && (in_array($row->type, ["sell", "sell_return"]))) || ((auth()->user()->can("all_expense.access") || auth()->user()->can("view_own_expense")) && $row->type == "expense") ){
                            if($row->method != "advance"){
                                $action .= '<button type="button" class="btn btn-info btn-xs edit_payment" style="padding: 0px 2px;"
                            data-href="'.action("TransactionPaymentController@edit", [$row->DT_RowId]).'"><i class="glyphicon glyphicon-edit"></i></button>';
                    }
                    }

                    if((auth()->user()->can("delete_purchase_payment") && (in_array($row->type, ["purchase", "purchase_return"]))) || (auth()->user()->can("delete_sell_payment") && (in_array($row->type, ["sell", "sell_return"]))) || ((auth()->user()->can("all_expense.access") || auth()->user()->can("view_own_expense")) && $row->type == "expense") ){

                            $action .= '&nbsp; <button type="button" class="btn btn-danger btn-xs delete_payment" style="padding: 0px 2px;" 
                            data-href="'.action("TransactionPaymentController@destroy", [$row->DT_RowId]).'"
                            ><i class="fa fa-trash" aria-hidden="true"></i></button>';
                    }
                    // $action .= '&nbsp;
                    //     <button type="button" class="btn btn-primary btn-xs view_payment" data-href="'.action("TransactionPaymentController@viewPayment", [$row->DT_RowId]).'">
                    //       <i class="fa fa-eye" aria-hidden="true"></i>
                    //     </button>';
                    if(!empty($row->document_path)){
                        $action .= '&nbsp;
                        <a href="{{$row->document_path}}" class="btn btn-success btn-xs" download="{{$row->document_name}}"><i class="fa fa-download" data-toggle="tooltip" title="{{__("purchase.download_document")}}"></i></a>';
                    }
                    if(isFileImage($row->document_name)){
                        $action .= '&nbsp;
                          <button data-href="{{$row->document_path}}" class="btn btn-info btn-xs view_uploaded_document" data-toggle="tooltip" title="{{__("lang_v1.view_document")}}"><i class="fa fa-picture-o"></i></button>';
                    }
                    return $action;
                })
                ->setRowAttr([
                'data-href' => function ($row) {
                    return  action('TransactionPaymentController@viewPayment', [$row->DT_RowId]) ;
                }])
                ->rawColumns(['invoice_no', 'amount', 'method', 'action', 'customer', 'quantity'])
                ->make(true);
        }
        $business_locations = BusinessLocation::forDropdown($business_id);
        $customers = Contact::customersDropdown($business_id, false);
        $amount = 0;
        $amount_formated = $this->transactionUtil->num_f($amount);

        $payment_line = new TransactionPayment();
        $payment_line->amount = $amount;
        $payment_line->method = '';
        $payment_line->deposit_bank = '';
        $payment_line->paid_on = \Carbon::now()->toDateString();
        $invoice_list = Transaction::where('type','sell')->where('payment_status','!=','paid')->where('status','!=','draft')->orderBy('id','DESC')->pluck('invoice_no','id');;
        $employees = Employee::forDropdown();
        $region = Region::forDropdown();
        $brands = Brands::forDropdown($business_id);

        return view('transaction_payment.sell_payment_list')
            ->with(compact('business_locations', 'customers', 'payment_types','payment_line','amount_formated','accounts', 'invoice_list','deposit_bank','employees', 'region', 'brands'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function employeePaymentDestroy($id)
    {
        if (!auth()->user()->can('employee_payments.view')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {
                $payment = TransactionEmployeePayment::find($id);
                DB::beginTransaction();

                if (!$payment) {
                    return ['success' => false,
                        'msg' => __('messages.payment_not_found')
                    ];
                }
                TransactionEmployeePayment::where('id',$id)->delete();                
                DB::commit();

                $output = ['success' => true,
                                'msg' => __('purchase.payment_deleted_success')
                            ];
            } catch (\Exception $e) {
                DB::rollBack();
                dd($e);
                \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
                
                $output = ['success' => false,
                                'msg' => __('messages.something_went_wrong')
                            ];
            }

            return $output;
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function employeePaymentUpdate(Request $request, $id)
    {
        if (!auth()->user()->can('employee_payments.view')) {
            abort(403, 'Unauthorized action.');
        }
        try {
            $inputs = $request->only(['amount', 'method', 'note', 'card_number', 'card_holder_name',
            'card_transaction_number', 'card_type', 'card_month', 'card_year', 'card_security',
            'cheque_number','cheque_date','issue_bank','deposit_bank', 'bank_account_number']);
            $inputs['paid_on'] = $this->transactionUtil->uf_date($request->input('paid_on'), false);
            $inputs['amount'] = $this->transactionUtil->num_uf($inputs['amount']);

            if ($inputs['method'] == 'cheque' || $inputs['method'] == 'bank_transfer' || $inputs['method'] == 'tds' || $inputs['method'] == 'vds') {
                $inputs['cheque_date'] = $this->transactionUtil->uf_date($request->input('cheque_date'));
            }else{
                $inputs['cheque_date'] = null;
            }
            if ($inputs['method'] == 'custom_pay_1') {
                $inputs['transaction_no'] = $request->input('transaction_no_1');
            } elseif ($inputs['method'] == 'custom_pay_2') {
                $inputs['transaction_no'] = $request->input('transaction_no_2');
            } elseif ($inputs['method'] == 'custom_pay_3') {
                $inputs['transaction_no'] = $request->input('transaction_no_3');
            }

            if (!empty($request->input('account_id'))) {
                $inputs['account_id'] = $request->input('account_id');
            }

            $payment = TransactionEmployeePayment::where('method', '!=', 'advance')->findOrFail($id);

            $document_name = $this->transactionUtil->uploadFile($request, 'document', 'documents');
            if (!empty($document_name)) {
                $inputs['document'] = $document_name;
            }
                               
            DB::beginTransaction();
            $payment->update($inputs);
            DB::commit();

            $output = ['success' => true,
                            'msg' => __('purchase.payment_updated_success')
                        ];
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => false,
                          'msg' => __('messages.something_went_wrong')
                      ];
        }

        return redirect()->back()->with(['status' => $output]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function employeePaymentView($id)
    {
        if (!auth()->user()->can('employee_payments.view')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            $business_id = request()->session()->get('user.business_id');

            $payment_line = TransactionEmployeePayment::where('method', '!=', 'advance')->findOrFail($id);

            $payment_types = $this->transactionUtil->payment_types(1);
            $deposit_bank = DepositeBank::forDropdownAll();

            //Accounts
            $accounts = $this->moduleUtil->accountsDropdown($business_id, true, false, true);
            $accounts = filter_accessible_accounts($accounts);

            return view('transaction_payment.edit_employee_payment_row')
                        ->with(compact('payment_types', 'payment_line', 'accounts','deposit_bank'));
        }
    }
}
