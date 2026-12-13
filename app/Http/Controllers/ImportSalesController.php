<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Excel;
use App\BusinessLocation;
use DB;
use App\Utils\BusinessUtil;
use App\Utils\ProductUtil;
use App\Utils\TransactionUtil;
use App\Variation;
use App\Product;
use App\TaxRate;
use App\Transaction;
use App\Contact;
use App\Utils\ModuleUtil;
use App\TypesOfService;
use App\Unit;

class ImportSalesController extends Controller
{
	/**
     * All Utils instance.
     *
     */
    protected $productUtil;
    protected $businessUtil;
    protected $transactionUtil;
    protected $moduleUtil;

    /**
     * Constructor
     *
     * @param ProductUtils $product
     * @return void
     */
    public function __construct(
        ProductUtil $productUtil,
        BusinessUtil $businessUtil,
        TransactionUtil $transactionUtil,
        ModuleUtil $moduleUtil
    ) {
        $this->productUtil = $productUtil;
        $this->businessUtil = $businessUtil;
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
    	if (!auth()->user()->can('sell.create')) {
            abort(403, 'Unauthorized action.');
        }

    	$business_id = request()->session()->get('user.business_id');

    	$imported_sales = Transaction::where('business_id', $business_id)
    						->where('type', 'sell')
    						->whereNotNull('import_batch')
    						->with(['sales_person'])
    						->select('id', 'import_batch', 'import_time', 'invoice_no', 'created_by')
    						->orderBy('import_batch', 'desc')
    						->get();

    	$imported_sales_array = [];
    	foreach ($imported_sales as $sale) {
    		$imported_sales_array[$sale->import_batch]['import_time'] = $sale->import_time;
    		$imported_sales_array[$sale->import_batch]['created_by'] = $sale->sales_person->user_full_name;
    		$imported_sales_array[$sale->import_batch]['invoices'][] = $sale->invoice_no;
    	}

    	$import_fields = $this->__importFields();

    	return view('import_sales.index')->with(compact('imported_sales_array', 'import_fields'));
    }

    /**
     * Preview imported data and map columns with sale fields
     *
     * @return \Illuminate\Http\Response
     */
    public function preview(Request $request)
    {
		try {
			if (!auth()->user()->can('sell.create')) {
				abort(403, 'Unauthorized action.');
			}
	
			$notAllowed = $this->businessUtil->notAllowedInDemo();
			if (!empty($notAllowed)) {
				return $notAllowed;
			}
			
			$business_id = request()->session()->get('user.business_id');
	
			if ($request->hasFile('sales')) {
	
				$file_name = time() . '_' . $request->sales->getClientOriginalName();
				$request->sales->storeAs('temp', $file_name);
	
				$parsed_array = $this->__parseData($file_name);
	
				$import_fields = $this->__importFields();
				foreach ($import_fields as $key => $value) {
					$import_fields[$key] = $value['label'];
				}
	
				//Evaluate highest matching field with the header to pre select from dropdown
				$headers = $parsed_array[0];
				$match_array = [];
				foreach ($headers as $key => $value) {
					$match_percentage = [];
					foreach ($import_fields as $k => $v) {
						similar_text($value, $v, $percentage);
						$match_percentage[$k] = $percentage;
					}
					$max_key = array_keys($match_percentage, max($match_percentage))[0];
	
					//If match percentage is greater than 50% then pre select the value
					$match_array[$key] = $match_percentage[$max_key] >= 50 ? $max_key : null;
				}
	
				$business_locations = BusinessLocation::forDropdown($business_id);
	
				return view('import_sales.preview')->with(compact('parsed_array', 'import_fields', 'file_name', 'business_locations', 'match_array'));
			}
		} catch (\Exception $e) {
			dd($e);
		}
    }

    public function __parseData($file_name)
    {
    	$array = Excel::toArray([], public_path('uploads/temp/' . $file_name))[0];

    	//remove blank columns from headers
    	$headers = array_filter($array[0]); 

    	//Remove header row
 		unset($array[0]);
    	$parsed_array[] = $headers;
    	foreach ($array as $row) {
    		$temp = [];
    		foreach ($row as $k => $v) {
    			if (array_key_exists($k, $headers)) {
    				$temp[] = $v;
    			}
    		}
    		$parsed_array[] = $temp;
    	}

    	return $parsed_array;

    }

    /**
     * Import sales to database
     *
     * @return \Illuminate\Http\Response
     */
    public function import(Request $request)
    {
    	if (!auth()->user()->can('sell.create')) {
            abort(403, 'Unauthorized action.');
        }


    	try {
    		DB::beginTransaction();

	    	$file_name = $request->input('file_name');
	    	$import_fields = $request->input('import_fields');
	    	$group_by = $request->input('group_by');
	    	$location_id = $request->input('location_id');	
	    	$business_id = $request->session()->get('user.business_id');

	    	$file_path = public_path('uploads/temp/' . $file_name);
	    	$parsed_array = $this->__parseData($file_name);
	    	//Remove header row
	        unset($parsed_array[0]);
	        $formatted_sales_data = $this->__formatSaleData($parsed_array, $import_fields, $group_by);
	        //Set maximum php execution time
            ini_set('max_execution_time', 0);
            ini_set('memory_limit', -1);

	        $this->__importSales($formatted_sales_data, $business_id, $location_id);
			// dd($formatted_sales_data);
	    	DB::commit();

	    	$output = ['success' => 1,
                        'msg' => __('lang_v1.sales_imported_successfully')
                    ];
        } catch (\Exception $e) {
            DB::rollBack();
			dd($e);
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());

            $output = ['success' => 0,
                            'msg' => $e->getMessage()
                        ];

            @unlink($file_path);
            return redirect('import-sales')->with('notification', $output);
        }

        @unlink($file_path);

        return redirect('import-sales')->with('status', $output);
    }
    
    private function __importSales($formated_data, $business_id, $location_id)
    {
    	$import_batch = Transaction::where('business_id', $business_id)->max('import_batch');

    	if (empty($import_batch)) {
    		$import_batch = 1;
    	} else {
    		$import_batch = $import_batch + 1;
    	}

    	$now = \Carbon::now()->toDateTimeString();
    	$row_index = 2;
		// dd($formated_data);

    	foreach ($formated_data as $data) {

            $order_total = 0;
            $total_before_tax = 0;
			$order_tax_amount = 0;
			$total_discount = 0;
            $sell_lines = [];
			// calculate total value of each invoice

            foreach ($data as $key => $line_data) {
				$data[$key]['tax_id'] = null;
				$data[$key]['item_tax'] = 0;
				$data[$key]['tax_amount'] = 0;
				$data[$key]['line_total'] = 0;
				$price_before_tax = $line_data['unit_price'];
				
				if (!empty($line_data['vat']) && trim($line_data['vat']) > 0) {
					$tax = TaxRate::where('business_id', $business_id)
								->where('name', $line_data['vat'])
								->first();

					if (empty($tax)) {
						throw new \Exception(__('lang_v1.import_sale_tax_not_found', ['row' => $row_index, 'tax_name' => $line_data['vat']]));
					} 
					$data[$key]['tax_id'] = $tax->id;

					$data[$key]['item_tax'] = ($price_before_tax*($line_data['vat']/100));
					$data[$key]['tax_amount'] = ($price_before_tax*($line_data['vat']/100))*$line_data['quantity'];
					$data[$key]['line_total'] = (($price_before_tax*$line_data['quantity'])+$data[$key]['tax_amount']);
					// $tax_amount = $line_data['unit_price'] - $price_before_tax;
				}
				// echo '<pre>'; 
				// echo '======================<br>';
				// print_r((($price_before_tax*$line_data['quantity'])+$line_data['tax_amount']));
				// echo '<br>======================<br>';
				// print_r($line_data['tax_amount']);
				// echo '<br>======================<br>';
				$order_total += (($price_before_tax*$line_data['quantity'])+$data[$key]['tax_amount']);
				// dd($line_data['discount']);
			}
			// dd($data);
            foreach ($data as $key => $line_data) {
				$variation = null;
				$product = null;
                if (!empty($line_data['sku'])) {
                    $variation = Variation::where('sub_sku', $line_data['sku'])->with(['product'])->first();

                    $product = !empty($variation) ? $variation->product : null;
                }

                if (!isset($variation)) {
                    throw new \Exception(__('lang_v1.import_sale_product_not_found', ['row' => $row_index, 'sku' => $line_data['sku']]));
                }

                // $tax_id = null;
                // $item_tax = 0;
				// $tax_amount = 0;
                // $price_before_tax = $line_data['unit_price'];
                // if (!empty($line_data['vat']) && trim($line_data['vat']) > 0) {
                //     $tax = TaxRate::where('business_id', $business_id)
                //                 ->where('name', $line_data['vat'])
                //                 ->first();

                //     if (empty($tax)) {
                //         throw new \Exception(__('lang_v1.import_sale_tax_not_found', ['row' => $row_index, 'tax_name' => $line_data['vat']]));
                //     } 
                //     $tax_id = $tax->id;
                //     // $price_before_tax = $this->transactionUtil->calc_percentage_base($line_data['unit_price'], $tax->amount);

				// 	$item_tax = ($price_before_tax*($line_data['vat']/100));
				// 	$tax_amount = ($price_before_tax*($line_data['vat']/100))*$line_data['quantity'];
					// $tax_amount = $line_data['unit_price'] - $price_before_tax;
                // }

				if(isset($line_data['discount']) && !empty($line_data['discount'])){
					$line_discount = $this->calculate_discount($line_data['discount_type'],$line_data['discount'],$line_data['line_total'],$order_total);
				}else{
					$line_discount = 0;
				}
				// dd($line_discount);
				$total_discount += $line_discount;
                $unit_price = $price_before_tax + $line_discount;

				$order_tax_amount += $line_data['tax_amount'];
                $temp = [
                    'product_id' => $variation->product_id,
                    'variation_id' => $variation->id,
                    'quantity' => $line_data['quantity'],
                    'unit_price' => $line_data['unit_price'],
                    'unit_tp' => $line_data['unit_price'],
                    'unit_price_before_discount' => $line_data['unit_price'],
                    'unit_price_inc_tax' => $line_data['unit_price']+$line_data['item_tax'],
                    'line_discount_type' => $line_data['discount_type'],
                    'line_discount_amount' => $line_discount,
                    'line_vat_amount' => $line_data['tax_amount'],
                    'item_tax' => $line_data['tax_amount'],
                    'tax_id' => $line_data['tax_id'],
                    'custom_tax_id' => $line_data['tax_id'],
                    'product_unit_id' => $product->unit_id,
                    'enable_stock' => $product->enable_stock,
                    'type' => $product->type,
                    'combo_variations' => $product->type == 'combo' ? $variation->combo_variations : [],
                ];
				$data[$key]['custom_tax_id'] = $line_data['tax_id'];
				$data[$key]['line_discount_type'] = $line_data['discount_type'];
                $line_quantity = $line_data['quantity'];
                if (!empty($line_data['unit'])) {
                    $unit_name = trim($line_data['unit']);
                    $unit = Unit::where('actual_name', $unit_name)
                                ->orWhere('short_name', $unit_name)
                                ->first();

                    if (empty($unit)) {
                        throw new \Exception(__('lang_v1.import_sale_unit_not_found', ['row' => $row_index, 'unit_name' => $unit_name]));
                    } 

                    //Check if sub unit
                    if ($unit->id != $product->unit_id) {
                        $temp['sub_unit_id'] = $unit->id;
                        $temp['base_unit_multiplier'] = $unit->base_unit_multiplier;
                        $line_quantity = ($line_quantity * $unit->base_unit_multiplier);
                    }
                }
                
				// $total_before_tax += ;
                $sell_lines[] = $temp;
								$date = explode('/',$line_data['date']);
								$day = $date[0];
								$month = $date[1];
								$year = $date[2];
								$data[$key]['date'] = $year.'-'.$month.'-'.$day;
				// $data[$key]['date'] = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($line_data['date'])->format('Y-m-d');
				// $data[$key]['date'] = date('Y-m-d',strtotime($line_data['date']));
				if(trim($line_data['po_date'])){
					$date = explode('/',$line_data['po_date']);
					$day = $date[0];
					$month = $date[1];
					$year = $date[2];
					// $data[$key]['po_date'] = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($line_data['po_date'])->format('d-m-Y');
					// $data[$key]['po_date'] = date('Y-m-d',strtotime($line_data['po_date']));
					$data[$key]['po_date'] = date('Y-m-d',strtotime($line_data['po_date']));
				}
				$data[$key]['po_no'] = $line_data['po_no'];
				
                $row_index++;
            }

    		$first_sell_line = $data[0];
    		//get contact
			$contact = Contact::where('business_id', $business_id)
								->where('contact_id', $first_sell_line['customer_id'])
								->first();
    		// if(!empty($first_sell_line['customer_phone_number'])) {
    		// 	$contact = Contact::where('business_id', $business_id)
    		// 					->where('mobile', $first_sell_line['customer_phone_number'])
    		// 					->first();
    		// } elseif (!empty($first_sell_line['customer_email'])) {
    		// 	$contact = Contact::where('business_id', $business_id)
    		// 					->where('email', $first_sell_line['customer_email'])
    		// 					->first();
    		// } 
    		// if (empty($contact)) {
    		// 	$customer_name = !empty($first_sell_line['customer_name']) ? $first_sell_line['customer_name'] : $first_sell_line['customer_phone_number'];
    		// 	$contact = Contact::create([
    		// 		'business_id' => $business_id,
    		// 		'type' => 'customer',
    		// 		'name' => $customer_name,
    		// 		'email' => $first_sell_line['customer_email'],
    		// 		'mobile' => $first_sell_line['customer_phone_number'],
    		// 		'created_by' => auth()->user()->id
    		// 	]);
    		// }
			// dd(session('business.date_format'));
			$invoice_no = $this->transactionUtil->getInvoiceNumberForSell($business_id,'final',1,null,null,$first_sell_line['date'] );

    		$sale_data = [
    			'invoice_no' => $invoice_no,
    			'location_id' => $location_id,
    			'status' => 'final',
    			'contact_id' => $contact->id,
    			'final_total' => $order_total - $total_discount,
    			'transaction_date' => !empty($first_sell_line['date']) ? $first_sell_line['date'] : $now,
    			'order_tax_total_amount' => $order_tax_amount,
    			'import_batch' => $import_batch,
    			'import_time' => $now,
    			'commission_agent' => null,
    			'payment_type' => 'due',
				'order_total' => $order_total,
				'po_no' => $first_sell_line['po_no'],
				'po_date' => $first_sell_line['po_date'],
				'tax_rate_id' => $first_sell_line['custom_tax_id'],
				'discount_type' => $first_sell_line['line_discount_type'],
				'discount_amount' => $total_discount,
				'created_by' => auth()->user()->id,
				'is_direct_sale' => 1,
				'shipping_address' => $contact->shipping_address,
				'billing_address' => $contact->billing_address,
				'pay_term_number' => $contact->pay_term_number,
				'pay_term_type' => $contact->pay_term_type,
    		];
			// dd($sale_data);
    		$is_types_service_enabled = $this->moduleUtil->isModuleEnabled('types_of_service');
    		if ($is_types_service_enabled && !empty($first_sell_line['types_of_service'])) {
    			$types_of_service =TypesOfService::where('business_id', $business_id)
    											->where('name', $first_sell_line['types_of_service'])
    											->first();

    			if (empty($types_of_service)) {
    				throw new \Exception(__('lang_v1.types_of_servicet_not_found', ['row' => $row_index, 'types_of_service_name' => $first_sell_line['types_of_service']]));
    			}

    			$sale_data['types_of_service_id'] = $types_of_service->id;
    			$sale_data['service_custom_field_1'] = !empty($first_sell_line['service_custom_field1']) ? $first_sell_line['service_custom_field1'] : null;
    			$sale_data['service_custom_field_2'] = !empty($first_sell_line['service_custom_field2']) ? $first_sell_line['service_custom_field2'] : null;
    			$sale_data['service_custom_field_3'] = !empty($first_sell_line['service_custom_field3']) ? $first_sell_line['service_custom_field3'] : null;
    			$sale_data['service_custom_field_4'] = !empty($first_sell_line['service_custom_field4']) ? $first_sell_line['service_custom_field4'] : null;
    		}

    		$invoice_total = [
    			'total_before_tax' => $order_total
    		];

    		$transaction = $this->transactionUtil->createSellTransaction($business_id, $sale_data, $invoice_total, auth()->user()->id, false);

    		$this->transactionUtil->createOrUpdateSellLines($transaction, $sell_lines, $location_id, false, null,null, [], false);

    		foreach ($sell_lines as $line) {
    			if ($line['enable_stock']) {
	                $this->productUtil->decreaseProductQuantity(
	                    $line['product_id'],
	                    $line['variation_id'],
	                    $location_id,
	                    $line['quantity']
	                );
	            } 

                if ($line['type'] == 'combo') {
                    $line_total_quantity = $line['quantity'];
                    if (!empty($line['base_unit_multiplier'])) {
                        $line_total_quantity = $line_total_quantity * $line['base_unit_multiplier'];
                    }

                    //Decrease quantity of combo as well.
                    $combo_details = [];
                    foreach ($line['combo_variations'] as $combo_variation) {
                        $combo_variation_obj = Variation::find($combo_variation['variation_id']);

                        //Multiply both subunit multiplier of child product and parent product to the quantity
                        $combo_variation_quantity = $combo_variation['quantity'];
                        if (!empty($combo_variation['unit_id'])) {
                            $combo_variation_unit = Unit::find($combo_variation['unit_id']);
                            if (!empty($combo_variation_unit->base_unit_multiplier)) {
                                $combo_variation_quantity = $combo_variation_quantity * $combo_variation_unit->base_unit_multiplier;
                            }
                        }

                        $combo_details[] = [
                            'product_id' => $combo_variation_obj->product_id,
                            'variation_id' => $combo_variation['variation_id'],
                            'quantity' => $combo_variation_quantity * $line_total_quantity
                        ];
                    }

                    $this->productUtil
                        ->decreaseProductQuantityCombo(
                            $combo_details,
                            $location_id
                        );
                }
    		}

            //Update payment status
            $this->transactionUtil->updatePaymentStatus($transaction->id, $transaction->final_total);

            $business_details = $this->businessUtil->getDetails($business_id);
            $pos_settings = empty($business_details->pos_settings) ? $this->businessUtil->defaultPosSettings() : json_decode($business_details->pos_settings, true);

            $business = ['id' => $business_id,
                            'accounting_method' => request()->session()->get('business.accounting_method'),
                            'location_id' => $location_id,
                            'pos_settings' => $pos_settings
                        ];
            $this->transactionUtil->mapPurchaseSell($business, $transaction->sell_lines, 'purchase');
    	}
    }

    private function __formatSaleData($imported_data, $import_fields, $group_by)
    {
	    $formatted_array = [];
		$invoice_number_key = array_search("invoice_no",$import_fields);
		$customer_id_key = array_search("customer_id",$import_fields);
		// $customer_phone_key = array_search("customer_phone_number",$import_fields);
		// $customer_email_key = array_search("customer_email",$import_fields);
		$date_key = array_search("date",$import_fields);
		// $product_key = array_search("product",$import_fields);
		$sku_key = array_search("sku",$import_fields);
		$quantity_key = array_search("quantity",$import_fields);
		$unit_price_key = array_search("unit_price",$import_fields);
		$discount_type_key = array_search("discount_type",$import_fields);
		$discount_key = array_search("discount",$import_fields);
		$vat_key = array_search("vat",$import_fields);
		$po_date_key = array_search("po_date",$import_fields);
		$po_no_key = array_search("po_no",$import_fields);
		// $item_tax_key = array_search("item_tax",$import_fields);
		// $item_discount_key = array_search("item_discount",$import_fields);
		// $item_description_key = array_search("item_description",$import_fields);
		// $order_total_key = array_search("order_total",$import_fields);
		// $unit_key = array_search("unit",$import_fields);
		// $tos_key = array_search("types_of_service", $import_fields);
		// $service_custom_field1_key = array_search("service_custom_field1", $import_fields);
		// $service_custom_field2_key = array_search("service_custom_field2", $import_fields);
		// $service_custom_field3_key = array_search("service_custom_field3", $import_fields);
		// $service_custom_field4_key = array_search("service_custom_field4", $import_fields);

		$row_index = 2;
	    foreach ($imported_data as $key => $value) {

	    	$formatted_array[$key]['invoice_no'] = $invoice_number_key !== false ? $value[$invoice_number_key] : null;
	    	$formatted_array[$key]['customer_id'] = $customer_id_key !== false ? $value[$customer_id_key] : null;
	    	// $formatted_array[$key]['customer_phone_number'] = $customer_phone_key !== false ? $value[$customer_phone_key] : null;
	    	// $formatted_array[$key]['customer_email'] = $customer_email_key !== false ? $value[$customer_email_key] : null;
	    	$formatted_array[$key]['date'] = $date_key !== false ? $value[$date_key] : date('Y-m-d');
	    	// $formatted_array[$key]['product'] = $product_key !== false ? $value[$product_key] : null;
	    	$formatted_array[$key]['sku'] = $sku_key !== false ? $value[$sku_key] : null;
	    	$formatted_array[$key]['quantity'] = $quantity_key !== false ? $value[$quantity_key] : null;
	    	$formatted_array[$key]['unit_price'] = $unit_price_key !== false ? $value[$unit_price_key] : null;
	    	$formatted_array[$key]['discount_type'] = $discount_type_key !== false ? $value[$discount_type_key] : null;
	    	$formatted_array[$key]['discount'] = $discount_key !== false ? $value[$discount_key] : null;
	    	$formatted_array[$key]['vat'] = $vat_key !== false ? $value[$vat_key] : null;
	    	$formatted_array[$key]['po_date'] = $po_date_key !== false ? $value[$po_date_key] : null;
	    	$formatted_array[$key]['po_no'] = $po_no_key !== false ? $value[$po_date_key] : null;
	    	// $formatted_array[$key]['item_tax'] = $item_tax_key !== false ? $value[$item_tax_key] : null;
	    	// $formatted_array[$key]['item_discount'] = $item_discount_key !== false ? $value[$item_discount_key] : null;
	    	// $formatted_array[$key]['item_description'] = $item_description_key !== false ? $value[$item_description_key] : null;
	    	// $formatted_array[$key]['order_total'] = $order_total_key !== false ? $value[$order_total_key] : null;
	    	// $formatted_array[$key]['unit'] = $unit_key !== false ? $value[$unit_key] : null;
	    	// $formatted_array[$key]['types_of_service'] = $tos_key !== false ? $value[$tos_key] : null;
	    	// $formatted_array[$key]['service_custom_field1'] = $service_custom_field1_key !== false ? $value[$service_custom_field1_key] : null;
	    	// $formatted_array[$key]['service_custom_field2'] = $service_custom_field2_key !== false ? $value[$service_custom_field2_key] : null;
	    	// $formatted_array[$key]['service_custom_field3'] = $service_custom_field3_key !== false ? $value[$service_custom_field3_key] : null;
	    	// $formatted_array[$key]['service_custom_field4'] = $service_custom_field4_key !== false ? $value[$service_custom_field4_key] : null;
	    	$formatted_array[$key]['group_by'] = $value[$group_by];

	    	//check empty
	    	// if (empty($formatted_array[$key]['customer_phone_number']) && empty($formatted_array[$key]['customer_email'])) {
	    	// 	throw new \Exception(__('lang_v1.email_or_phone_cannot_be_empty_in_row', ['row' => $row_index]));
	    		
	    	// }
	    	if (!isset($formatted_array[$key]['sku'])) {
	    		throw new \Exception(__('lang_v1.product_cannot_be_empty_in_row', ['row' => $row_index]));
	    	}
	    	if (!isset($formatted_array[$key]['quantity'])) {
	    		throw new \Exception(__('lang_v1.quantity_cannot_be_empty_in_row', ['row' => $row_index]));
	    	}
	    	if (!isset($formatted_array[$key]['unit_price'])) {
	    		throw new \Exception(__('lang_v1.unit_price_cannot_be_empty_in_row', ['row' => $row_index]));
	    	}

	    	$row_index++;

	    }
	    $group_by_key = $import_fields[$group_by];
	    $formatted_data = [];
	    foreach ($formatted_array as $array) {
	    	$formatted_data[$array['group_by']][] = $array;
	    }

	    return $formatted_data;
    }

    private function __importFields()
    {
    	$fields =  [
    		'invoice_no' => ['label' => __('sale.invoice_no')],
    		'customer_id' => ['label' => __('contact.customer_id')],
    		// 'customer_phone_number' => ['label' => __('lang_v1.customer_phone_number'), 'instruction' => __('lang_v1.either_cust_email_or_phone_required')],
    		// 'customer_email' => ['label' => __('lang_v1.customer_email'), 'instruction' => __('lang_v1.either_cust_email_or_phone_required')],
    		'date' => ['label' => __('sale.sale_date')],
    		// 'date' => ['label' => __('sale.sale_date'), 'instruction' => __('lang_v1.date_format_instruction')],
    		// 'product' => ['label' => __('product.product_name'), 'instruction' => __('lang_v1.either_product_name_or_sku_required')],
    		'sku' => ['label' => __('lang_v1.product_sku'), 'instruction' => __('lang_v1.either_product_name_or_sku_required')],
    		'quantity' => ['label' => __('lang_v1.quantity'), 'instruction' => __('lang_v1.required')],
    		// 'unit' => ['label' => __('lang_v1.product_unit')],
    		'unit_price' => ['label' => __('sale.unit_price')],
    		// 'item_tax' => ['label' => __('lang_v1.item_tax')],
    		// 'item_discount' => ['label' => __('lang_v1.item_discount')],
    		// 'item_description' => ['label' => __('lang_v1.item_description')],
    		// 'order_total' => ['label' => __('lang_v1.order_total')],
    		'discount_type' => ['label' => __('sale.discount_type'), 'instruction' => __('lang_v1.fixed').' / '.__('lang_v1.percentage')],
			'discount' => ['label' => __('sale.discount')],
			'vat' => ['label' => __('sale.vat')],
    		'po_date' => ['label' => __('lang_v1.po_date')],
    		'po_no' => ['label' => __('lang_v1.po_no')],
    	];

    	$is_types_service_enabled = $this->moduleUtil->isModuleEnabled('types_of_service');

    	if ($is_types_service_enabled) {
    		$fields['types_of_service'] = ['label' => __('lang_v1.types_of_service')];
    		$fields['service_custom_field1'] = ['label' => __('lang_v1.service_custom_field_1')];
    		$fields['service_custom_field2'] = ['label' => __('lang_v1.service_custom_field_2')];
    		$fields['service_custom_field3'] = ['label' => __('lang_v1.service_custom_field_3')];
    		$fields['service_custom_field4'] = ['label' => __('lang_v1.service_custom_field_4')];
    	}

    	return $fields;
    }

    /**
     * Deletes all sales from a batch
     *
     * @return \Illuminate\Http\Response
     */
    public function revertSaleImport($batch)
    {
    	if (!auth()->user()->can('sell.delete')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $business_id = request()->session()->get('user.business_id');

            $sales = Transaction::where('business_id', $business_id)
            					->where('type', 'sell')
            					->where('import_batch', $batch)
            					->get();
            //Begin transaction
            DB::beginTransaction();
            foreach ($sales as $sale) {
            	$this->transactionUtil->deleteSale($business_id, $sale->id);
            }
            
            DB::commit();
            
            $output = ['success' => 1, 'msg' => __('lang_v1.import_reverted_successfully') ];
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());

            $output = ['success' => 0,
                            'msg' => trans("messages.something_went_wrong")
                        ];
        }

        return redirect('import-sales')->with('status', $output);
    }

	public function calculate_discount($type,$discount,$line_total,$order_total){
		// dd($type);
		if($type == 'Fixed'){
			return ($discount / $order_total) * $line_total;
		}else{
			return ($discount / 100) * $line_total;
		}
	}
}
