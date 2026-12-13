<?php

namespace App\Http\Controllers;

use DB;

use Excel;
use App\Product;
use App\Business;
use App\Variation;
use App\Transaction;
use App\DepositeBank;
use App\BusinessLocation;
use App\Utils\ProductUtil;
use App\TransactionPayment;
use Illuminate\Http\Request;
use App\Utils\TransactionUtil;
use App\Events\TransactionPaymentAdded;

class ImportCollectionController extends Controller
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
     * @param ProductUtil $product
     * @param TransactionUtil $product
     * @return void
     */
    public function __construct(ProductUtil $productUtil,TransactionUtil $transactionUtil)
    {
        $this->productUtil = $productUtil;
        $this->transactionUtil = $transactionUtil;
    }

    /**
     * Display import product screen.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (!auth()->user()->can('view_cash_register')) {
            abort(403, 'Unauthorized action.');
        }

        $zip_loaded = extension_loaded('zip') ? true : false;

        $date_formats = Business::date_formats();
        $date_format = session('business.date_format');
        $date_format = isset($date_formats[$date_format]) ? $date_formats[$date_format] : $date_format;

        //Check if zip extension it loaded or not.
        if ($zip_loaded === false) {
            $notification = ['success' => 0,
                            'msg' => 'Please install/enable PHP Zip archive for import'
                        ];

            return view('import_collection.index')
                ->with(compact('notification', 'date_format'));
        } else {
            return view('import_collection.index')
                ->with(compact('date_format'));
        }
    }

    /**
     * Imports the uploaded file to database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (!auth()->user()->can('view_cash_register')) {
            abort(403, 'Unauthorized action.');
        }
        
        try {
            $notAllowed = $this->productUtil->notAllowedInDemo();
            if (!empty($notAllowed)) {
                return $notAllowed;
            }
            
            //Set maximum php execution time
            ini_set('max_execution_time', 0);
            ini_set('memory_limit', -1);

            if ($request->hasFile('products_csv')) {
                $file = $request->file('products_csv');
                
                $parsed_array = Excel::toArray([], $file);
                //Remove header row
                $imported_data = array_splice($parsed_array[0], 1);

                $business_id = $request->session()->get('user.business_id');
                $user_id = $request->session()->get('user.id');
                

                $is_valid = true;
                $error_msg = '';
                
                DB::beginTransaction();

                $business_id = $request->session()->get('user.business_id');
                $location = BusinessLocation::where('business_id', $business_id)->first();
                $payment_types = $this->transactionUtil->payment_types(null, true, $business_id);
                $payment_types = array_map('strtolower', $payment_types);
                
                foreach ($imported_data as $key => $value) {
                    $inputs = [];
                    $row_no = $key + 1;

                    //Check for invoice.
                    if (!empty($value[0])) {
                        $invoice = trim($value[0]);
                        $invoice_info = Transaction::where('business_id', $business_id)->with(['contact'])->where('invoice_no',$invoice)->first();

                        if (!isset($invoice_info) || empty($invoice_info)) {
                            $is_valid =  false;
                            $error_msg = "$invoice not found in row no. $row_no";
                            break;
                        }
                    } else {
                        $is_valid =  false;
                        $error_msg = "Invoice is required in row no. $row_no";
                        break;
                    }

                    $inputs['transaction_id'] = $invoice_info->id;
                    $inputs['created_by'] = auth()->user()->id;
                    $inputs['payment_for'] = $invoice_info->contact_id;
                    $inputs['account_id'] = 3;
                    $inputs['business_id'] = $business_id;


                    if (!empty(trim($value[1]))) {
                        $inputs['amount'] = trim($value[1]);
                    }

                    if (!empty(trim($value[2]))) {
                        $inputs['paid_on'] = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value[2])->format('Y-m-d');
                        // $inputs['paid_on'] = date('Y-m-d',strtotime($value[2]));
                    }else {
                        $is_valid =  false;
                        $error_msg = "Paid date is required in row no. $row_no";
                        break;
                    }

                    $prefix_type = 'sell_payment';


                    $ref_count = $this->transactionUtil->setAndGetReferenceCount($prefix_type);
                    //Generate reference number
                    $inputs['payment_ref_no'] = $this->transactionUtil->generateReferenceNumberFormatted($prefix_type, $ref_count,$business_id,$inputs['paid_on']);

                    if (!empty(trim($value[3]))) {
                        $method = array_search(strtolower(trim($value[3])), $payment_types);
                        $inputs['method'] = $method;
                    }
                    if (!empty(trim($value[4]))) {
                        $inputs['cheque_number'] = trim($value[4]);
                    }

                    if (!empty(trim($value[5]))) {
                        $inputs['cheque_date'] = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value[5])->format('Y-m-d');
                        // $inputs['cheque_date'] = date('Y-m-d',strtotime($value[5]));
                    }

                    if (!empty(trim($value[6]))) {
                        $inputs['issue_bank'] = trim($value[6]);
                    }

                    if (!empty(trim($value[7]))) {
                        $deposit_bank = DepositeBank::where('name', 'like', strtolower(trim($value[7])))->value('id');
                        if(isset($deposit_bank)){
                            $inputs['deposit_bank'] = $deposit_bank;
                        }else{
                            $is_valid =  false;
                            $error_msg = "Deposite bank not found in row no. $row_no";
                            break;
                        }
                    }

                    if (!empty(trim($value[8]))) {
                        $inputs['note'] = trim($value[8]);
                    }
                    
                    $tp = TransactionPayment::create($inputs);
                    $inputs['transaction_type'] = 'sell';
                    event(new TransactionPaymentAdded($tp, $inputs));

                    //update payment status
                    $payment_status = $this->transactionUtil->updatePaymentStatus($invoice_info->id, $invoice_info->final_total);
                    $invoice_info->payment_status = $payment_status;
                    $invoice_info->save();
                }
            }

            if (!$is_valid) {
                throw new \Exception($error_msg);
            }

            $output = ['success' => 1,
                            'msg' => __('product.file_imported_successfully')
                        ];

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => 0,
                            'msg' => "File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage()
                        ];
            return redirect('import-collection')->with('notification', $output);
        }

        return redirect('import-collection')->with('status', $output);
    }

    /**
     * Adds opening stock of a single product
     *
     * @param array $opening_stock
     * @param obj $product
     * @param int $business_id
     * @return void
     */
    private function addOpeningStock($opening_stock, $product, $business_id, $unit_cost_before_tax, $transaction = null)
    {
        $user_id = request()->session()->get('user.id');

        $transaction_date = request()->session()->get("financial_year.start");
        $transaction_date = \Carbon::createFromFormat('Y-m-d', $transaction_date)->toDateTimeString();

        //Get product tax
        $tax_percent = !empty($product->tax_percent) ? $product->tax_percent : 0;
        $tax_id = !empty($product->tax_id) ? $product->tax_id : null;

        $item_tax = $this->productUtil->calc_percentage($unit_cost_before_tax, $tax_percent);

        //total before transaction tax
        $total_before_trans_tax = $opening_stock['quantity'] * ($unit_cost_before_tax + $item_tax);

        //Add opening stock transaction
        if (empty($transaction)) {
            $transaction = new Transaction();
            $transaction->type = 'opening_stock';
            $transaction->status = 'received';
            $transaction->opening_stock_product_id = $product->id;
            $transaction->business_id = $business_id;
            $transaction->transaction_date = $transaction_date;
            $transaction->location_id = $opening_stock['location_id'];
            $transaction->payment_status = 'paid';
            $transaction->created_by = $user_id;
            $transaction->total_before_tax = 0;
            $transaction->final_total = 0;
        }
        $transaction->total_before_tax += $total_before_trans_tax;
        $transaction->final_total += $total_before_trans_tax;
        $transaction->save();

        //Create purchase line
        $transaction->purchase_lines()->create([
                        'product_id' => $product->id,
                        'variation_id' => $product->variation_id,
                        'quantity' => $opening_stock['quantity'],
                        'pp_without_discount' => $unit_cost_before_tax,
                        'item_tax' => $item_tax,
                        'tax_id' => $tax_id,
                        'pp_without_discount' => $unit_cost_before_tax,
                        'purchase_price' => $unit_cost_before_tax,
                        'purchase_price_inc_tax' => $unit_cost_before_tax + $item_tax,
                        'exp_date' => !empty($opening_stock['exp_date']) ? $opening_stock['exp_date'] : null,
                        'lot_number' => !empty($opening_stock['lot_number']) ? $opening_stock['lot_number'] : null,
                    ]);
        //Update variation location details
        $this->productUtil->updateProductQuantity($opening_stock['location_id'], $product->id, $product->variation_id, $opening_stock['quantity']);
    }
}
