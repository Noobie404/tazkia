<?php

namespace App\Http\Controllers;

use App\Product;
use App\Utils\Util;
use App\Transaction;
use App\Notification;
use App\PurchaseLine;
use App\Requisitions;
use App\BusinessLocation;
use App\RequisitionGroup;
use App\Utils\ProductUtil;
use Illuminate\Http\Request;
use App\Utils\RequisitionUtil;
use App\Utils\TransactionUtil;
use App\Utils\CashRegisterUtil;
use Illuminate\Support\Facades\DB;
use App\Events\AdminNotificationCreated;
use App\ProductRequisitionReturnableMap;
use Yajra\DataTables\Facades\DataTables;
use App\Events\PurchaseManagerNotificationCreated;

class RequisitionController extends Controller
{
    /**
     * All Utils instance.
     *
     */
    protected $cashRegisterUtil;
    protected $requisitionUtil;
    protected $transactionUtil;
    protected $productUtil;
    protected $utils;

    /**
     * Constructor
     *
     * @param ProductUtils $product
     * @return void
     */
    public function __construct(Util $utils, CashRegisterUtil $cashRegisterUtil, RequisitionUtil $requisitionUtil, ProductUtil $productUtil, TransactionUtil $transactionUtil) {
        
        $this->cashRegisterUtil = $cashRegisterUtil;
        $this->requisitionUtil = $requisitionUtil;
        $this->transactionUtil = $transactionUtil;
        $this->productUtil = $productUtil;
        $this->utils = $utils;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (!auth()->user()->can('requisition.view') && !auth()->user()->can('requisition.create')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {

            $requisitions = Requisitions::with(['product','user'])->orderBy('status','ASC')->get();
            // dd($requisitions->get());
            return Datatables::of($requisitions)
                ->addColumn(
                    'action',
                    '@can("requisition.update")
                        <button type="button" data-href="{{action(\'RequisitionController@edit\', [$id])}}" data-container=".requisition_info_modal" class="btn btn-xs btn-modal btn-primary"><i class="glyphicon glyphicon-edit"></i> @lang("messages.edit")</button>
                        &nbsp;
                        <button type="button" data-href="{{action(\'RequisitionController@activateDeactivateRequisition\', [$id])}}" class="btn btn-xs activate-deactivate-requisition @if($status) btn-danger @else btn-success @endif"><i class="fa fa-power-off"></i> @if(!$status) @lang("vehicle.activate") @else @lang("vehicle.deactivate") @endif </button>
                        @endcan
                        @can("requisition.delete")
                        <button data-href="{{action(\'RequisitionController@destroy\', [$id])}}" class="btn btn-xs btn-danger delete_requisition_button"><i class="glyphicon glyphicon-trash"></i> @lang("messages.delete")</button>
                        @endcan
                        '
                )
                ->addColumn('added_by', function ($row) {

                    $added_by = $row->user->first_name;
                    
                    return $added_by;
                })
                ->editColumn('created_at', '{{@format_datetime($created_at)}}')
                ->removeColumn('id')
                ->removeColumn('status')
                ->removeColumn('product_id')
                ->removeColumn('created_by')
                ->removeColumn('user')
                ->removeColumn('updated_at')
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('requisition_form.index');
    }

    public function myRequisitions()
    {
        $is_admin = $this->utils->is_admin(auth()->user());
        if (!auth()->user()->can('requisition.own_requisition')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {

            $requisitions = Requisitions::with(['product','user']);
            if(!$is_admin){
                $requisitions->where('created_by',auth()->user()->id);
            }
            $requisitions->orderBy('created_at','DESC')->get();
            return Datatables::of($requisitions)
                ->addColumn(
                    'action',
                    '@can("requisition.update")
                    @if($status == 0)
                        <button type="button" data-href="{{action(\'RequisitionController@edit\', [$id])}}" data-container=".requisition_info_modal" class="btn btn-xs btn-modal btn-primary"><i class="glyphicon glyphicon-edit"></i> @lang("messages.edit")</button>
                        &nbsp;
                    @endif
                    @endcan
                    @can("requisition.delete")
                    @if($status == 0)
                        <button data-href="{{action(\'RequisitionController@destroy\', [$id])}}" class="btn btn-xs btn-danger delete_my_requisition_button"><i class="glyphicon glyphicon-trash"></i> @lang("messages.delete")</button>
                    @endif
                    @endcan
                        '
                )
                ->editColumn('created_at', '{{@format_datetime($created_at)}}')
                ->addColumn('added_by', function ($row) {

                    $added_by = $row->user->first_name;
                    
                    return $added_by;
                })
                ->removeColumn('id')
                ->removeColumn('status')
                ->removeColumn('product_id')
                ->removeColumn('created_by')
                ->removeColumn('user')
                ->removeColumn('updated_at')
                ->rawColumns(['action','image'])
                ->make(true);
        }

        return view('requisition_form.my_requisitions');
    }

    public function approvedRequisitions()
    {
        if (!auth()->user()->can('requisition.approved_view')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {

            $requisitions = Requisitions::with(['product','user'])->where('status','=','1')->orderBy('is_complete','ASC')->get();
            return Datatables::of($requisitions)
                ->addColumn(
                    'action',
                    '@can("requisition.receieve_requisition")
                        @if($is_complete == 0)
                            <button type="button" data-href="{{action(\'RequisitionController@getReceiveRequisition\', [$id])}}" data-container=".requisition_received_modal" class="btn btn-xs btn-modal btn-danger"><i class="glyphicon glyphicon-alert"> </i>  @lang("messages.receive_requisition")</button>
                            &nbsp;
                        @else
                            <button type="button" data-href="{{action(\'RequisitionController@getReceiveRequisition\', [$id])}}" data-container=".requisition_received_modal" class="btn btn-xs btn-modal btn-primary"><i class="glyphicon glyphicon-ok"> </i> @lang("messages.requisition_received") </button>
                            &nbsp;
                        @endif
                        @endcan
                        '
                )
                ->editColumn('created_at', '{{@format_datetime($created_at)}}')
                ->addColumn('added_by', function ($row) {

                    $added_by = $row->user->first_name;
                    
                    return $added_by;
                })
                ->removeColumn('id')
                ->removeColumn('status')
                ->removeColumn('product_id')
                ->removeColumn('created_by')
                ->removeColumn('user')
                ->removeColumn('updated_at')
                ->rawColumns(['action','image'])
                ->make(true);
        }

        return view('requisition_form.approved_requisitions');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (!auth()->user()->can('requisition.create')) {
            abort(403, 'Unauthorized action.');
        }
        $register_details = $this->cashRegisterUtil->getCurrentCashRegister(auth()->user()->id);
        $default_location = !empty($register_details->location_id) ? BusinessLocation::findOrFail($register_details->location_id) : null;

        return view('requisition_form.create')
        ->with(compact('default_location'));
    }

    public function createStoreStockReduce()
    {
        if (!auth()->user()->can('requisition.create') || !request()->get('type')) {
            abort(403, 'Unauthorized action.');
        }
        $register_details = $this->cashRegisterUtil->getCurrentCashRegister(auth()->user()->id);
        $default_location = !empty($register_details->location_id) ? BusinessLocation::findOrFail($register_details->location_id) : null;

        return view('requisition_form.stock_reduce')
        ->with(compact('default_location'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (!auth()->user()->can('requisition.create')) {
            abort(403, 'Unauthorized action.');
        }
        DB::beginTransaction();
        try {
            $price_updated = 0;
            if (!empty($request->product)) {
                $total_qty      = 0;
                $total_price    = 0;
                foreach ($request->product as $key => $product) {
                    $total_qty += $product['quantity'];
                    $total_price += $product['quantity']*$product['purchase_price'];
                }
                $requisition = Requisitions::create([
                    'title'         => $request->title,
                    'quantity'      => $total_qty,
                    'purchase_price'=> $total_price,
                    'type'          => $request->invent_type,
                    'created_by'    => auth()->user()->id,
                ]);
                foreach ($request->product as $key => $product) {
                    
                    if($request->invent_type == 'office-returnable'){
                        $acquired_from_time = $this->utils->uf_date($product['from_time'] ?? date('m/d/Y H:i'),true);
                        // $acquired_to_time  = $this->utils->uf_date($product['to_time'],true);

                        //check if product is available for requisition
                        // $check = Requisitions::where('is_complete',0)->where('type','office-returnable')->whereRaw('((acquired_from_time > "'.$acquired_from_time.'" AND acquired_from_time > "'.$acquired_to_time.'") OR (acquired_to_time < "'.$acquired_from_time.'" AND acquired_to_time < "'.$acquired_to_time.'"))')->count();
                        // if ($check > 0) {
                        //     DB::rollBack();
                        //     $product_name = Product::find($product['id']);

                        //     $msg =  __(
                        //         'messages.product_not_available_at_this_time',
                        //         ['product_name' => $product_name->name]
                        //     );
                        //     $output = ['success' => false,
                        //                 'msg' => $msg
                        //             ];
                        //     return redirect()
                        //             ->action('RequisitionController@myRequisitions')
                        //             ->with('status', $output);
                        // }
                        //check if product is available for requisition

                    }else{
                        $acquired_from_time = null;
                        // $acquired_to_time = null;
                    }

                    //check if product price is updated or not
                    $product_info = Product::find($product['id']);
                    if($product_info->variation->default_sell_price != $product['purchase_price']){
                        $price_updated = 1;
                    }
                    // dd($product_info->variation->default_sell_price);
                    $insert_data[] = [
                        'requisition_id'=> $requisition->id,
                        'product_id'    => $product['id'],
                        'quantity'      => $product['quantity'],
                        'purchase_price'=> $product['purchase_price'],
                        'type'          => $request->invent_type,
                        'acquired_from_time' => $acquired_from_time,
                        // 'acquired_to_time'  => $acquired_to_time,
                        'created_at'    => date('Y-m-d H:i:s'),
                        'updated_at'    => date('Y-m-d H:i:s'),
                    ];
                }
                RequisitionGroup::insert($insert_data);
                $notify[] = [
                    'subject'       => 'New Recuisition',
                    'title'         => $requisition->title,
                    'id'            => $requisition->id,
                    'quantity'      => number_format($total_qty),
                    'purchase_price'=> number_format($total_price,2),
                    'created_by'    => auth()->user()->username,
                ];
                event(new AdminNotificationCreated($notify));

                // if price updated then send notification to admin
                if($price_updated == 1){
                    $notify_admin[] = [
                        'subject'       => 'Recuisition Price Updated',
                        'title'         => $requisition->title,
                        'id'            => $requisition->id,
                        'quantity'      => number_format($total_qty),
                        'purchase_price'=> number_format($total_price,2),
                        'created_by'    => auth()->user()->username,
                    ];
                    event(new AdminNotificationCreated($notify_admin));
                }
            }
            $output = [
                        'success' => true,
                        'msg' => __("office.requisition_added")
                    ];

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
        
            $output = ['success' => false,
                        'msg' => __("messages.something_went_wrong")
                    ];
        }
        return redirect()
            ->action('RequisitionController@myRequisitions')
            ->with('status', $output);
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
        if (!auth()->user()->can('requisition.update')) {
            abort(403, 'Unauthorized action.');
        }
        $requisitions = Requisitions::with('requisition_groups.product')->findOrFail($id);
        return view('requisition_form.edit')
                    ->with(compact('requisitions'));
    }
    
    public function getReceiveRequisition($id)
    {
        if (!auth()->user()->can('requisition.receieve_requisition')) {
            abort(403, 'Unauthorized action.');
        }

        $requisitions = Requisitions::with('requisition_groups.product')->findOrFail($id);
        return view('requisition_form.requisition_receive_form')
                    ->with(compact('requisitions'));
        
    }

    public function updateNotiViewRequisition($id,$requisition_id)
    {
        if (!auth()->user()->can('requisition.receieve_requisition')) {
            abort(403, 'Unauthorized action.');
        }
        DB::beginTransaction();
        try {
            $requisitions = Requisitions::with('requisition_groups.product')->findOrFail($requisition_id);

            // Notification::where('id',$id)->update(['read_at' => date('Y-m-d H:i:s')]);
            auth()->user()->unreadNotifications->where('id', $id)->markAsRead();
            $html = view('requisition_form.edit')->with(compact('requisitions'))->render();
            
            $output = [
                'success' => true,
                'html'    => $html,
                'msg' => __("office.requisition_added")
            ];
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
        
            $output = ['success' => false,
                        'msg' => __("messages.something_went_wrong")
                    ];
        }
        return $output;
        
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
        if (!auth()->user()->can('requisition.update')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            DB::beginTransaction();
            try {
                $total_qty      = 0;
                $total_price    = 0;
                foreach ($request->requisition_id as $key => $reqiosition) {
                    $total_qty += $request->quantity[$key];
                    $total_price += $request->quantity[$key]*$request->purchase_price[$key];
                }
                $requisition = Requisitions::findOrFail($id);
                foreach($request->requisition_id as $key => $value){
                    $requisition_child = RequisitionGroup::find($value);
                    $requisition_child->quantity = $request->quantity[$key];
                    $requisition_child->purchase_price = $request->purchase_price[$key];
                    if($requisition->type == 'office-returnable'){
                        $requisition_child->acquired_from_time = $this->utils->uf_date($request->from_time[$key],true);
                    }
                    $requisition_child->update();
                }
                $requisition->title = $request->title;
                $requisition->quantity = $total_qty;
                $requisition->purchase_price = $total_price;
                $requisition->update();

                $output = ['success' => true,
                    'msg' => __("office.requisition_updated")
                ];
                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                dd($e);
                \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
        
                $output = ['success' => false,
                            'msg' => __("messages.something_went_wrong")
                        ];
            }
            return $output;
        }
    }

    public function postReceiveRequisition(Request $request, $id)
    {
        // dd($request->all());
        if (request()->ajax()) {
            DB::beginTransaction();
            try {
                $requisition = Requisitions::findOrFail($id);
                if ($requisition->is_complete == 1) {
                    $output = ['success' => false,
                        'msg' => __("message.already_received")
                    ];
                    // return $output;
                }
                $total_received     = 0;
                $pend_subject       = '';
                $rec_subject        = '';
                $req_pend_body      = '';
                $req_rec_body       = '';
                $is_pending         = 0;
                $is_received        = 0;
                $business_id        = $request->session()->get('user.business_id');
                $user_id            = $request->session()->get('user.id');

                foreach($request->requisition_id as $key => $value){
                    
                    $sent_noty = 0;
                    $requisition_child = RequisitionGroup::find($value);
                    $qty = $request->quantity[$key] + ($requisition_child->received_quantity ?? 0);

                    $requisition_child->received_quantity = $qty;
                    $requisition_child->received_price = $request->purchase_price[$key];
                    $requisition_child->is_complete = $requisition_child->quantity > $qty ? 0 : 1;
                    if($requisition->type == 'office-returnable'){
                        $requisition_child->received_at = $this->utils->uf_date($request->to_time[$key],true);
                    }
                    if($requisition_child->is_complete == 1){
                        $total_received++;
                        $sent_noty = 1;

                    }
                    if ($request->quantity[$key] > 0) {

                        // $this->requisitionUtil->updateRequisitionStockQty($request,$requisition_child->product_id,$key,$requisition->type);

                        //treat as purchase
                        //Reverse exchange rate and save it.
                        //$transaction_data['exchange_rate'] = $transaction_data['exchange_rate'];

                        //TODO: Check for "Undefined index: total_before_tax" issue
                        //Adding temporary fix by validating
                        // $request->validate([
                        //     'status' => 'required',
                        //     'contact_id' => 'required',
                        //     'transaction_date' => 'required',
                        //     'total_before_tax' => 'required',
                        //     'location_id' => 'required',
                        //     'final_total' => 'required',
                        //     'document' => 'file|max:'. (config('constants.document_size_limit') / 1000)
                        // ]);

                        $currency_details = $this->transactionUtil->purchaseCurrencyDetails($business_id);

                        //unformat input values
                        $product = Product::find($requisition_child->product_id);
                        $variation = $product->variations->first();

                        $exchange_rate = !empty($product->product_tax->amount) ? $product->product_tax->amount : 0;
                        $tax_id = !empty($product->product_tax->id) ? $product->product_tax->id : null;

                        $purchase_price = $this->productUtil->num_uf(trim($request['purchase_price'][$key]));
                        $item_tax = $this->productUtil->calc_percentage($purchase_price, $exchange_rate);
                        $purchase_price_inc_tax = $purchase_price + $item_tax;
                        $qty_remaining = $this->transactionUtil->num_uf(trim($request['quantity'][$key]));
                        $purchase_total = ($purchase_price_inc_tax * $qty_remaining);

                        $transaction_data['total_before_tax'] = $purchase_total;

                        $transaction_data['final_total'] = $purchase_total;

                        $transaction_data['business_id'] = $business_id;
                        $transaction_data['location_id'] = 2;
                        $transaction_data['created_by'] = $user_id;
                        // $transaction_data['contact_id'] = $user_id;
                        $transaction_data['type'] = 'purchase';
                        $transaction_data['status'] = 'received';
                        $transaction_data['payment_status'] = 'paid';
                        $transaction_data['transaction_date'] = date('Y-m-d H:i:s');
                        
            

                        //Update reference count
                        $ref_count = $this->productUtil->setAndGetReferenceCount($transaction_data['type']);
                        //Generate reference number
                        if (empty($transaction_data['ref_no'])) {
                            $transaction_data['ref_no'] = $this->productUtil->generateReferenceNumberFormatted($transaction_data['type'], $ref_count,$business_id,$transaction_data['transaction_date']);
                        }

                        $transaction = Transaction::create($transaction_data);
            
                        $purchase_lines = [];
                        $purchases = $request->input('purchases');

                        // $this->productUtil->createOrUpdatePurchaseLines($transaction, $purchases, $currency_details, 0);
                        //create newly added purchase lines
                        $purchase_line = new PurchaseLine();
                        $purchase_line->product_id = $product->id;
                        $purchase_line->variation_id = $variation->id;

                        //Increase quantity only if status is received
                        if ($transaction->status == 'received' && $qty_remaining != 0) {

                            $this->productUtil->updateProductQuantity(2, $product->id, $variation->id, $qty_remaining, 0, null, false);

                            $purchase_line->item_tax = $item_tax;
                            $purchase_line->tax_id = $tax_id;
                            $purchase_line->quantity = $qty_remaining;
                            $purchase_line->pp_without_discount = $purchase_price;
                            $purchase_line->purchase_price = $purchase_price;
                            $purchase_line->purchase_price_inc_tax = $purchase_price_inc_tax;

                            $purchase_lines[] = $purchase_line;
                        }
                        //update purchase lines
                        if (!empty($purchase_lines)) {
                            $transaction->purchase_lines()->saveMany($purchase_lines);
                        }

                        //Add Purchase payments
                        $payment_array = [
                            'amount' => $purchase_total,
                            'method' => 'cash'
                        ];

                        $this->transactionUtil->createOrUpdatePaymentLines($transaction, array($payment_array));

                        //update payment status
                        $this->transactionUtil->updatePaymentStatus($transaction->id, $transaction->final_total);

            
                        //Adjust stock over selling if found
                        // $this->productUtil->adjustStockOverSelling($transaction);

                        $this->transactionUtil->activityLog($transaction, 'added');
            




                        // dd($requisition->is_complete);
                    }
                    if($request->quantity[$key] > 0 && $requisition_child->notification_sent == 0){
                        // requisition received
                        $product_info = Product::find($requisition_child->product_id);
                        $req_rec_body .= 'product : '.$product_info->name.', qty : '.$request->quantity[$key].'; ';
                        $rec_subject = 'Requisition Received';
                        $is_received = 1;

                    }
                    if($requisition_child->is_complete == 0 && $requisition_child->notification_sent == 0){
                        // requisition pending
                        $product_info = Product::find($requisition_child->product_id);
                        $pend_subject = 'Requisition Pending';
                        $req_pend_body .= 'product : '.$product_info->name.', qty : '.($requisition_child->quantity-($requisition_child->received_quantity ?? 0)).'; ';
                        $is_pending = 1;

                    }
                    $requisition_child->notification_sent = $sent_noty;
                    $requisition_child->update();

                }
                if ($is_pending == 1) {
                    $notify1[] = [
                        'subject'       => $pend_subject,
                        'id'            => $requisition->id,
                        'title'         => $requisition->title,
                        'msg'           => $req_pend_body
                    ];
                    event(new AdminNotificationCreated($notify1));
                }
                if ($is_received == 1) {
                    $notify2[] = [
                        'subject'       => $rec_subject,
                        'id'            => $requisition->id,
                        'title'         => $requisition->title,
                        'msg'           => $req_rec_body
                    ];
                    event(new AdminNotificationCreated($notify2));
                }
                // echo '<pre>'; 
                // echo '======================<br>';
                // print_r($notify1);
                // echo '<br>======================<br>';
                // print_r($notify2);
                // echo '<br>======================<br>';
                // exit();
                // dd(1);
                if(count($request->requisition_id) == $total_received && $total_received > 0){
                    $requisition->is_complete = 1;
                    
                }else{
                    $requisition->is_complete = 0;
                }
                $requisition->update();

                $output = ['success' => true,
                    'msg' => __("office.requisition_updated")
                ];
                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                dd($e);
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
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!auth()->user()->can('roles.delete')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {

                $requisition = Requisitions::find($id);

                if ($requisition) {
                    $requisition->delete();
                    $output = ['success' => true,
                            'msg' => __("office.requisition_del")
                            ];
                } else {
                    $output = ['success' => 0,
                            'msg' => __("vehicle.parts_not_found")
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
    
    public function activateDeactivateRequisition($id)
    {
        if (!auth()->user()->can('business_settings.access')) {
            abort(403, 'Unauthorized action.');
        }
        try {
            DB::beginTransaction();
            $requisition = Requisitions::findOrFail($id);

            $requisition->status = !$requisition->status;
            $requisition->save();
            if($requisition->status){
                // dd($requisition->status);
                $notify[] = [
                    'subject'       => 'Requisition Approved',
                    'id'            => $requisition->id,
                    'title'         => $requisition->title,
                ];
                event(new PurchaseManagerNotificationCreated($notify));
            }
            $msg = $requisition->status ? __('office.requisition_activated_successfully') : __('office.requisition_deactivated_successfully');

            $output = [
                'success' => true,
                'msg' => $msg
                        ];
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = [
                'success' => false,
                'msg' => __("messages.something_went_wrong")
                        ];
        }
        return $output;
    }
    
    public function postStoreStockReduce(Request $request)
    {
        if (!auth()->user()->can('business_settings.access')) {
            abort(403, 'Unauthorized action.');
        }
        try {
            // echo '<pre>'; 
            // echo '======================<br>';
            // print_r($request->all());
            // echo '<br>======================<br>';
            // exit();
            DB::beginTransaction();

            $input_data = $request->only([ 'location_id', 'transaction_date', 'adjustment_type', 'additional_notes', 'total_amount_recovered', 'final_total', 'ref_no']);
            $business_id = $request->session()->get('user.business_id');
            $user_id = $request->session()->get('user.id');
            if (isset($request->action_type) && $request->action_type == 'lend') {
                $input_data['type'] = 'stock_adjustment_lend';
            }elseif (isset($request->action_type) && $request->action_type == 'receive') {
                $input_data['type'] = 'stock_adjustment_receive';
            }else{
                $input_data['type'] = 'stock_adjustment';
            }
            $input_data['business_id'] = $business_id;
            $input_data['created_by'] = $user_id;
            $input_data['transaction_date'] = date('Y-m-d H:i:s');
            $input_data['total_amount_recovered'] = 0;
            $input_data['adjustment_type'] = 'normal';

            //Update reference count
            $ref_count = $this->productUtil->setAndGetReferenceCount('stock_adjustment');
            //Generate reference number
            if (empty($input_data['ref_no'])) {
                $input_data['ref_no'] = $this->productUtil->generateReferenceNumberFormatted('stock_adjustment', $ref_count,$business_id,$input_data['transaction_date']);
            }

            $products = $request->input('product');
            $opening_stocks = $request->input('stocks');
            $locations = BusinessLocation::forDropdown($business_id)->toArray();
            $purchase_total = 0;


            foreach ($products as $key => $product_info) {
                $product = Product::where('business_id', $business_id)
                                    ->where('id', $product_info['id'])
                                    ->with(['variations', 'product_tax'])
                                    ->first();
                                    
                if (!empty($product) && $product->enable_stock == 1) {
                    //Get product tax
                    $tax_percent = !empty($product->product_tax->amount) ? $product->product_tax->amount : 0;
                    $tax_id = !empty($product->product_tax->id) ? $product->product_tax->id : null;
    
                    //Get start date for financial year.
                    $transaction_date = request()->session()->get("financial_year.start");
                    $transaction_date = \Carbon::createFromFormat('Y-m-d', $transaction_date)->toDateTimeString();
    
                    //$key is the location_id
                    foreach ($opening_stocks as $key_os => $value) {
                        $location_id = $key_os;
                        //Check if valid location
                        // dd($location_id);
                        $input_data['location_id'] = $location_id;
                        if (array_key_exists($location_id, $locations)) {
                            $purchase_lines = [];
    
                            //create purchase_lines array
                            //$k is the variation id
                            foreach ($value as $k => $rows) {
                                foreach ($rows as $key => $v) {

                                    if ($product_info['id'] == $v['product_id']) {
                                        $purchase_price = $this->productUtil->num_uf(trim($v['purchase_price']));
                                        $item_tax = $this->productUtil->calc_percentage($purchase_price, $tax_percent);
                                        $purchase_price_inc_tax = $purchase_price + $item_tax;
                                        
                                        $qty_remaining = $this->productUtil->num_uf(trim($v['quantity']));
                                        // if ($request->invent_type == 'office-returnable') {
                                        //     $qty_remaining = $this->productUtil->num_uf(trim($v['quantity']));
                                        // }else{
                                        //     $qty_remaining = $this->productUtil->num_uf(trim(-$v['quantity']));
                                        // }


                                        // $qty_remaining = $this->productUtil->num_uf(trim(-$v['quantity']));
                                        $exp_date = null;
                                        if (!empty($v['exp_date'])) {
                                            $exp_date = $this->productUtil->uf_date($v['exp_date']);
                                        }
        
                                        $lot_number = null;
                                        if (!empty($v['lot_number'])) {
                                            $lot_number = $v['lot_number'];
                                        }
        
                                        $purchase_line = null;
                                        if ($qty_remaining != 0) {

                                            $adjustment_line = [
                                                'product_id' => $product->id,
                                                'variation_id' => $k,
                                                'quantity' => $qty_remaining,
                                                'unit_price' => $this->productUtil->num_uf($v['purchase_price'])
                                            ];
                                            if (!empty($product['lot_no_line_id'])) {
                                                //Add lot_no_line_id to stock adjustment line
                                                $adjustment_line['lot_no_line_id'] = $product['lot_no_line_id'];
                                            }
                                            $product_data[] = $adjustment_line;

                                            if (isset($request->action_type) && $request->action_type == 'lend') {
                                                //Decrease available quantity
                                                $this->productUtil->decreaseProductQuantityLend(
                                                    $product->id,
                                                    $k,
                                                    $location_id,
                                                    $qty_remaining
                                                );
                                            }elseif (isset($request->action_type) && $request->action_type == 'receive') {
                                                //Increase available quantity
                                                $this->productUtil->updateProductQuantityReceive(
                                                    $location_id,
                                                    $product->id,
                                                    $k,
                                                    $qty_remaining
                                                );
                                            }else{
                                                //Decrease available quantity
                                                $this->productUtil->decreaseProductQuantity(
                                                    $product->id,
                                                    $k,
                                                    $location_id,
                                                    $qty_remaining
                                                );
                                            }                                            

                                            //Calculate transaction total
                                            $purchase_total += ($purchase_price_inc_tax * $qty_remaining);
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
            $input_data['final_total'] = $purchase_total;
            $stock_adjustment = Transaction::create($input_data);
            $stock_adjustment->stock_adjustment_lines()->createMany($product_data);

            //Map Stock adjustment & Purchase.
            $business = ['id' => $business_id,
                            'accounting_method' => $request->session()->get('business.accounting_method'),
                            'location_id' => $input_data['location_id']
                        ];
            $this->transactionUtil->mapPurchaseSell($business, $stock_adjustment->stock_adjustment_lines, 'stock_adjustment');

            $this->transactionUtil->activityLog($stock_adjustment, 'added', null, [], false);


            $output = ['success' => 1,
                             'msg' => __('office.stock_reduced')
                        ];
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = [
                'success' => false,
                'msg' => __("messages.something_went_wrong")
                        ];
        }
        return redirect()
        ->action('RequisitionController@createStoreStockReduce',['type' => 'non-returnable'])
        ->with('status', $output);
    }
    
    // public function postStoreStockReduce(Request $request)
    // {
    //     if (!auth()->user()->can('business_settings.access')) {
    //         abort(403, 'Unauthorized action.');
    //     }
    //     try {
    //         DB::beginTransaction();
    //         $opening_stocks = $request->input('stocks');
    //         $products = $request->input('product');

    //         $business_id = $request->session()->get('user.business_id');
    //         $locations = BusinessLocation::forDropdown($business_id)->toArray();

    //         $user_id = $request->session()->get('user.id');

    //         foreach ($products as $key => $product_info) {
    //             $product = Product::where('business_id', $business_id)
    //                                 ->where('id', $product_info['id'])
    //                                 ->with(['variations', 'product_tax'])
    //                                 ->first();
                                    
    //             if (!empty($product) && $product->enable_stock == 1) {
    //                 //Get product tax
    //                 $tax_percent = !empty($product->product_tax->amount) ? $product->product_tax->amount : 0;
    //                 $tax_id = !empty($product->product_tax->id) ? $product->product_tax->id : null;
    
    //                 //Get start date for financial year.
    //                 $transaction_date = request()->session()->get("financial_year.start");
    //                 $transaction_date = \Carbon::createFromFormat('Y-m-d', $transaction_date)->toDateTimeString();
    
    //                 //$key is the location_id
    //                 foreach ($opening_stocks as $key_os => $value) {
    //                     $location_id = $key_os;
    //                     $purchase_total = 0;
    //                     //Check if valid location
    //                     // dd($location_id);

    //                     if (array_key_exists($location_id, $locations)) {
    //                         $purchase_lines = [];
    //                         $updated_purchase_line_ids = [];
    
    //                         //create purchase_lines array
    //                         //$k is the variation id
    //                         foreach ($value as $k => $rows) {
    //                             foreach ($rows as $key => $v) {

    //                                 if ($product_info['id'] == $v['product_id']) {
    //                                     $purchase_price = $this->productUtil->num_uf(trim($v['purchase_price']));
    //                                     $item_tax = $this->productUtil->calc_percentage($purchase_price, $tax_percent);
    //                                     $purchase_price_inc_tax = $purchase_price + $item_tax;
                                        
    //                                     if ($request->invent_type == 'office-returnable') {
    //                                         $qty_remaining = $this->productUtil->num_uf(trim($v['quantity']));
    //                                     }else{
    //                                         $qty_remaining = $this->productUtil->num_uf(trim(-$v['quantity']));
    //                                     }


    //                                     // $qty_remaining = $this->productUtil->num_uf(trim(-$v['quantity']));
    //                                     $exp_date = null;
    //                                     if (!empty($v['exp_date'])) {
    //                                         $exp_date = $this->productUtil->uf_date($v['exp_date']);
    //                                     }
        
    //                                     $lot_number = null;
    //                                     if (!empty($v['lot_number'])) {
    //                                         $lot_number = $v['lot_number'];
    //                                     }
        
    //                                     $purchase_line = null;
    //                                     if ($qty_remaining != 0) {

    //                                         //create newly added purchase lines
    //                                         $purchase_line = new PurchaseLine();
    //                                         $purchase_line->product_id = $product->id;
    //                                         $purchase_line->variation_id = $k;

    //                                         $this->productUtil->updateProductQuantity($location_id, $product->id, $k, $qty_remaining, 0, null, false);

    //                                         //Calculate transaction total
    //                                         $purchase_total += ($purchase_price_inc_tax * $qty_remaining);
    //                                     }                                    
    //                                     if (!is_null($purchase_line)) {
    //                                         $purchase_line->item_tax = $item_tax;
    //                                         $purchase_line->tax_id = $tax_id;
    //                                         $purchase_line->quantity = $qty_remaining;
    //                                         $purchase_line->pp_without_discount = $purchase_price;
    //                                         $purchase_line->purchase_price = $purchase_price;
    //                                         $purchase_line->purchase_price_inc_tax = $purchase_price_inc_tax;
    //                                         $purchase_line->exp_date = $exp_date;
    //                                         $purchase_line->lot_number = $lot_number;
        
    //                                         $purchase_lines[] = $purchase_line;
    //                                     }
    //                                 }
    //                             }
    //                         }

    //                         //create transaction & purchase lines
    //                         if (!empty($purchase_lines)) {
                                
    //                             $transaction = Transaction::where('type', 'opening_stock')
    //                                     ->where('business_id', $business_id)
    //                                     ->where('opening_stock_product_id', $product->id)
    //                                     ->where('location_id', $location_id)
    //                                     ->first();
    //                             if (!empty($transaction)) {
    //                                 $transaction->total_before_tax = $purchase_total;
    //                                 $transaction->final_total = $purchase_total;
    //                                 $transaction->update();

    //                             } else {    
    //                                 $transaction = Transaction::create(
    //                                     [
    //                                         'type' => 'opening_stock',
    //                                         'opening_stock_product_id' => $product->id,
    //                                         'status' => 'received',
    //                                         'business_id' => $business_id,
    //                                         'transaction_date' => $transaction_date,
    //                                         'total_before_tax' => $purchase_total,
    //                                         'location_id' => $location_id,
    //                                         'final_total' => $purchase_total,
    //                                         'payment_status' => 'paid',
    //                                         'created_by' => $user_id
    //                                     ]
    //                                 );
    //                             }

    //                             $transaction->purchase_lines()->saveMany($purchase_lines);
    
    //                             //Adjust stock over selling if found
    //                             $this->productUtil->adjustStockOverSelling($transaction);
    //                         } else {
    //                             //Delete transaction if all purchase line quantity is 0 (Only if transaction exists)
    //                         }
    //                     }
    //                 }
    //             }
    //         }

    //         $output = ['success' => 1,
    //                          'msg' => __('office.stock_reduced')
    //                     ];
    //         DB::commit();
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         dd($e);
    //         \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
    //         $output = [
    //             'success' => false,
    //             'msg' => __("messages.something_went_wrong")
    //                     ];
    //     }
    //     return redirect()
    //     ->action('RequisitionController@createStoreStockReduce')
    //     ->with('status', $output);
    // }
}
