<?php

namespace App\Http\Controllers;


use App\Product;
use App\Transaction;
use App\PurchaseLine;
use App\ProductionRate;
use App\BusinessLocation;
use App\Utils\ProductUtil;
use Illuminate\Http\Request;
use App\ProductionRateSetting;
use App\Utils\TransactionUtil;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class ProductionRateController extends Controller
{
    /**
     * All Utils instance.
     *
     */
    protected $productUtil;
    protected $transactionUtil;

    /**
     * Constructor
     *
     * @param ProductUtils $product
     * @return void
     */
    public function __construct(ProductUtil $productUtil, TransactionUtil $transactionUtil)
    {
        $this->productUtil = $productUtil;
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
        $production_rate = ProductionRateSetting::first();
        if (request()->ajax()) {
            $pro_rates = ProductionRate::with('product');
            $type = request()->get('type', null);
            if (!empty($type)) {
                $pro_rates->where('production_rate.type','=', $type);
            }
            $pro_rates->get();
            return Datatables::of($pro_rates)
                ->addColumn(
                    'action',
                    '@can("user.update")
                        <button type="button" data-href="{{action(\'ProductionRateController@edit\', [$id])}}" data-container=".production_info_modal" class="btn btn-xs btn-modal btn-primary"><i class="glyphicon glyphicon-edit"></i> @lang("messages.edit")</button>
                        &nbsp;
                        @endcan
                        @can("user.delete")
                        <button type="button" data-href="{{action(\'ProductionRateController@destroy\', [$id])}}" class="btn btn-xs btn-danger delete_production_button"><i class="glyphicon glyphicon-trash"></i> @lang("messages.delete")</button>
                        @endcan
                        '
                )
                ->addColumn('image', function ($row) {
                    return '<div style="display: flex;"><img src="' . $row->product->image_url . '" alt="Product image" class="product-thumbnail-small"></div>';
                })
                ->addColumn('est_production', function ($row) use ($production_rate) {
                    if($row->type == 'daily'){
                        return ($production_rate->production_rate_daily*$row->production_rate)/100;
                    }else{
                        return ($production_rate->production_rate_weekly*$row->production_rate)/100;
                    }
                })
                ->addColumn('production', function ($row) {
                    $product_id = '<input type="hidden" name="product[]" value="' . $row->product->id . '" />';
                    return $product_id.' <input type="number" name="quantity[]" step="1" value="' . $row->actual_production_rate . '" class="form-control actual_production_rate" data-id="'.$row->id.'" />';
                })
                ->addColumn('unit_price', function ($row) {
                    return ' <input type="number" name="unit_price[]" step=".01" value="' . $this->productUtil->num_uf($row->product->variation->default_sell_price) . '" class="form-control actual_production_rate" />';
                })
                ->addColumn('status', function ($row) use ($production_rate) {
                    if($row->type == 'daily'){
                        $est_pro = ($production_rate->production_rate_daily*$row->production_rate)/100;
                        if($est_pro > $row->actual_production_rate){
                            $status = '<span class="label bg-yellow ">Below expectation</span>';
                        }elseif($est_pro == $row->actual_production_rate){
                            $status = '<span class="label bg-light-green ">Expectation Met</span>';
                        }else{
                            $status = '<span class="label bg-green ">Above expectation</span>';
                        }
                        return $status;
                    }else{
                        return ($production_rate->production_rate_weekly*$row->production_rate)/100;
                    }
                })
                ->editColumn('product', function ($row) {

                    $product_name = $row->product->name;
                    
                    return $product_name;
                })
                ->removeColumn('id')
                ->removeColumn('product_id')
                ->removeColumn('updated_at')
                ->removeColumn('created_at')
                ->rawColumns(['action','est_production','production','unit_price','status','image'])
                ->make(true);
        }

        return view('production_rate.index',compact('production_rate'));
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

        return view('production_rate.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            if (!empty($request->rates)) {
                foreach ($request->rates as $rate) {
                    ProductionRate::Create([
                        'product_id'=>$rate['product_id'],
                        'production_rate'=>$rate['production_rate'],
                        'type'=> $request->type,
                    ]);
                }
            }
            $output = [
                        'success' => true,
                        'msg' => __("office.rate_added")
                    ];
        } catch (\Exception $e) {
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
        
            $output = ['success' => false,
                        'msg' => __("messages.something_went_wrong")
                    ];
        }
        return redirect()
            ->action('ProductionRateController@index',['type' => 'daily'])
            ->with('status', $output);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\ProductionRate  $productionRate
     * @return \Illuminate\Http\Response
     */
    public function show(ProductionRate $productionRate)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\ProductionRate  $productionRate
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (!auth()->user()->can('user.update')) {
            abort(403, 'Unauthorized action.');
        }

        $production_rate = ProductionRate::with('product')->findOrFail($id);
        
        return view('production_rate.edit')
                    ->with(compact('production_rate'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\ProductionRate  $productionRate
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,$id)
    {
        if (request()->ajax()) {
            try {
                $rate = ProductionRate::findOrFail($id);
                $rate->production_rate  = $request->production_rate;
                $rate->save();
    
                $output = ['success' => true,
                    'msg' => __("office.rate_updated")
                ];
            } catch (\Throwable $th) {
                \Log::emergency("File:" . $th->getFile(). "Line:" . $th->getLine(). "Message:" . $th->getMessage());
            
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
     * @param  \App\ProductionRate  $productionRate
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!auth()->user()->can('roles.delete')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {

                $rate = ProductionRate::find($id);

                if ($rate) {
                    $rate->delete();
                    $output = ['success' => true,
                            'msg' => __("office.rate_deleted")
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

    public function updateRate($value,$type)
    {
        if (!auth()->user()->can('roles.delete')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            DB::beginTransaction();

            try {
                $rate = ProductionRateSetting::first();
                if ($rate) {
                    if($type == 'daily'){
                        $rate->production_rate_daily = $value;
                        $rate->daily_updated_at = date('Y-m-d H:i:s');
                    }else{
                        $rate->production_rate_weekly = $value;
                        $rate->weekly_updated_at = date('Y-m-d H:i:s');
                    }
                    $rate->update();
                    $output = ['success' => true,
                            'msg' => __("office.rate_updated")
                            ];
                }
                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
                $output = ['success' => false,
                            'msg' => __("messages.something_went_wrong")
                        ];
            }

            return $output;
        }
    }

    public function updateActualProduction($id,$value)
    {
        if (!auth()->user()->can('roles.delete')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            DB::beginTransaction();

            try {
                $rate = ProductionRate::find($id);
                if ($rate) {
                    $rate->actual_production_rate = $value;
                    $rate->update();
                    $output = ['success' => true,
                            'msg' => __("office.rate_updated")
                            ];
                }
                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
                $output = ['success' => false,
                            'msg' => __("messages.something_went_wrong")
                        ];
            }
            return $output;
        }
    }

    public function storeStock(Request $request)
    {
        // if (!auth()->user()->can('roles.delete')) {
        //     abort(403, 'Unauthorized action.');
        // }
        // dd($request->all());
        DB::beginTransaction();

        try {

            $business_id = request()->session()->get('user.business_id');
            $user_id = $request->session()->get('user.id');

            $purchases = [];
            foreach ($request->product as $key => $value) {
                //Get the product
                $product = Product::where('business_id', $business_id)
                                    ->where('id', $value)
                                    ->with(['variations',
                                            'variations.product_variation',
                                            'unit',
                                            'product_locations'
                                        ])
                                    ->first();
                if (!empty($product) && $product->enable_stock == 1) {
                    //Get Opening Stock Transactions for the product if exists
                    $transaction = Transaction::where('business_id', $business_id)
                        ->where('opening_stock_product_id', $value)
                        ->where('type', 'opening_stock')
                        ->with(['purchase_lines'])
                        ->first();
                        $variation_id = $product->variations[0]->id;
                        $purchase_lines = [];
                        
                        $purchase_lines[$variation_id][count($transaction->purchase_lines_desc ?? [])]['quantity'] = $request->quantity[$key];
                        $purchase_lines[$variation_id][count($transaction->purchase_lines_desc ?? [])]['purchase_price'] = $request->unit_price[$key];
                        $purchases[][$transaction->location_id ?? 1] = $purchase_lines;
                    }
                }
            // dd($purchases);
            $locations = BusinessLocation::forDropdown($business_id)->toArray();
            //Get product tax
            $tax_percent = !empty($product->product_tax->amount) ? $product->product_tax->amount : 0;
            $tax_id = !empty($product->product_tax->id) ? $product->product_tax->id : null;

            //Get start date for financial year.
            $transaction_date = request()->session()->get("financial_year.start");
            $transaction_date = \Carbon::createFromFormat('Y-m-d', $transaction_date)->toDateTimeString();
            foreach ($purchases as $key_start => $opening_stocks) {
                // dd($opening_stocks);
                foreach ($opening_stocks as $key_os => $value) {
                    $location_id = $key_os;
                    $purchase_total = 0;
                    //Check if valid location
                    if (array_key_exists($location_id, $locations)) {
                        $purchase_lines = [];

                        //create purchase_lines array
                        //$k is the variation id
                        foreach ($value as $k => $rows) {
                            foreach ($rows as $key => $v) {
                                // dd($request->product[$key_start]);

                                $purchase_price = $this->productUtil->num_uf(trim($v['purchase_price']));
                                $item_tax = $this->productUtil->calc_percentage($purchase_price, $tax_percent);
                                $purchase_price_inc_tax = $purchase_price + $item_tax;
                                $qty_remaining = $this->productUtil->num_uf(trim($v['quantity']));

                                $purchase_line = null;

                                if ($qty_remaining != 0) {

                                    //create newly added purchase lines
                                    $purchase_line = new PurchaseLine();
                                    $purchase_line->product_id = $request->product[$key_start];
                                    $purchase_line->variation_id = $k;

                                    $this->productUtil->updateProductQuantity($location_id, $request->product[$key_start], $k, $qty_remaining, 0, null, false);

                                    //Calculate transaction total
                                    $purchase_total += ($purchase_price_inc_tax * $qty_remaining);
                                }
                                $exp_date = null;
                                $lot_number = null;

                                if (!is_null($purchase_line)) {
                                    $purchase_line->item_tax = $item_tax;
                                    $purchase_line->tax_id = $tax_id;
                                    $purchase_line->quantity = $qty_remaining;
                                    $purchase_line->pp_without_discount = $purchase_price;
                                    $purchase_line->purchase_price = $purchase_price;
                                    $purchase_line->purchase_price_inc_tax = $purchase_price_inc_tax;
                                    $purchase_line->exp_date = $exp_date;
                                    $purchase_line->lot_number = $lot_number;

                                    $purchase_lines[] = $purchase_line;
                                }
                            }
                        }

                        //create transaction & purchase lines
                        if (!empty($purchase_lines)) {
                            $is_new_transaction = false;

                            $transaction = Transaction::where('type', 'opening_stock')
                                    ->where('business_id', $business_id)
                                    ->where('opening_stock_product_id', $request->product[$key_start])
                                    ->where('location_id', $location_id)
                                    ->first();
                            if (!empty($transaction)) {
                                $transaction->total_before_tax = $purchase_total;
                                $transaction->final_total = $purchase_total;
                                $transaction->update();
                            } else {
                                $is_new_transaction = true;

                                $transaction = Transaction::create(
                                    [
                                        'type' => 'opening_stock',
                                        'opening_stock_product_id' => $request->product[$key_start],
                                        'status' => 'received',
                                        'business_id' => $business_id,
                                        'transaction_date' => $transaction_date,
                                        'total_before_tax' => $purchase_total,
                                        'location_id' => $location_id,
                                        'final_total' => $purchase_total,
                                        'payment_status' => 'paid',
                                        'created_by' => $user_id
                                    ]
                                );
                            }

                            $transaction->purchase_lines()->saveMany($purchase_lines);

                            //Adjust stock over selling if found
                            $this->productUtil->adjustStockOverSelling($transaction);
                        }
                    }
                }
            }
            ProductionRateSetting::where('id',1)->update(['stock_entry_at' => date('Y-m-d H:i:s')]);
            $output = [
                'success' => true,
                'msg' => __("lang_v1.stock_added_successfully")
            ];
            DB::commit();
        } catch (\Exception $e) {
            dd($e);
            DB::rollBack();
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            $output = ['success' => false,
                        'msg' => __("messages.something_went_wrong")
                    ];
        }
        return redirect()
        ->action('ProductionRateController@index',['type' => 'daily'])
        ->with('status', $output);
    }
}
