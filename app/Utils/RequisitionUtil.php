<?php

namespace App\Utils;

use DB;
use App\Product;
use App\Transaction;
use App\PurchaseLine;
use App\BusinessLocation;
use App\Utils\ProductUtil;

class RequisitionUtil extends Util
{
    /**
     * Returns number of opened Cash Registers for the
     * current logged in user
     *
     * @return int
     */
    public function updateStockQty($request,$product_id)
    {
        $productUtil = new ProductUtil();
        
        $business_id = $request->session()->get('user.business_id');
        // dd($business_id);
        $user_id = $request->session()->get('user.id');

        $product = Product::where('business_id', $business_id)
                            ->where('id', $product_id)
                            ->with(['variations', 'product_tax'])
                            ->first();

        //Unset locations where product is not available
        $available_locations = $product->product_locations->pluck('id')->toArray();
        
        if (!empty($product) && $product->enable_stock == 1) {
            //Get product tax
            $tax_percent = !empty($product->product_tax->amount) ? $product->product_tax->amount : 0;
            $tax_id = !empty($product->product_tax->id) ? $product->product_tax->id : null;

            //Get start date for financial year.
            $transaction_date = request()->session()->get("financial_year.start");
            $transaction_date = \Carbon::createFromFormat('Y-m-d', $transaction_date)->toDateTimeString();

            //$key is the location_id
            // foreach ($opening_stocks as $key_os => $value) {
                $location_id = $available_locations[0];
                $purchase_total = 0;
                //Check if valid location
                // if (array_key_exists($location_id, $locations)) {

                    //create purchase_lines array
                    //$k is the variation id
                    // foreach ($value as $k => $rows) {
                    //     foreach ($rows as $key => $v) {
                            $variation = $product->variations->first();
                            $k = $variation->id;
                            $purchase_price = $productUtil->num_uf(trim($request['received_price']));
                            $item_tax = $productUtil->calc_percentage($purchase_price, $tax_percent);
                            $purchase_price_inc_tax = $purchase_price + $item_tax;
                            $qty_remaining = $productUtil->num_uf(trim($request['received_quantity']));

                            $purchase_line = null;

                            if ($qty_remaining != 0) {

                                //create newly added purchase lines
                                $purchase_line = new PurchaseLine();
                                $purchase_line->product_id = $product->id;
                                $purchase_line->variation_id = $k;

                                $productUtil->updateProductQuantity($location_id, $product->id, $k, $qty_remaining, 0, null, false);

                                //Calculate transaction total
                                $purchase_total += ($purchase_price_inc_tax * $qty_remaining);
                            }
                            
                            if (!is_null($purchase_line)) {
                                $purchase_line->item_tax = $item_tax;
                                $purchase_line->tax_id = $tax_id;
                                $purchase_line->quantity = $qty_remaining;
                                $purchase_line->pp_without_discount = $purchase_price;
                                $purchase_line->purchase_price = $purchase_price;
                                $purchase_line->purchase_price_inc_tax = $purchase_price_inc_tax;

                                $purchase_lines[] = $purchase_line;
                            }
                    //     }
                    // }
                    // dd($purchase_lines);
                    //create transaction & purchase lines
                    if (!empty($purchase_lines)) {
                        $is_new_transaction = false;

                        $transaction = Transaction::where('type', 'opening_stock')
                                ->where('business_id', $business_id)
                                ->where('opening_stock_product_id', $product->id)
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
                                    'opening_stock_product_id' => $product->id,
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
                        //unset deleted purchase lines
                        $transaction->purchase_lines()->saveMany($purchase_lines);

                        //Adjust stock over selling if found
                        $productUtil->adjustStockOverSelling($transaction);
                    } else {
                        //Delete transaction if all purchase line quantity is 0 (Only if transaction exists)
                    }
                // }
            // }
        }
    }

    public function updateRequisitionStockQty($request,$product_id,$index,$requisition_type)
    {
        // dd($request['quantity'][$index]);
        $productUtil = new ProductUtil();
        
        $business_id = $request->session()->get('user.business_id');
        // dd($business_id);
        $user_id = $request->session()->get('user.id');

        $product = Product::where('business_id', $business_id)
                            ->where('id', $product_id)
                            ->with(['variations', 'product_tax'])
                            ->first();

        //Unset locations where product is not available
        $available_locations = $product->product_locations->pluck('id')->toArray();
        
        if (!empty($product) && $product->enable_stock == 1) {
            //Get product tax
            $tax_percent = !empty($product->product_tax->amount) ? $product->product_tax->amount : 0;
            $tax_id = !empty($product->product_tax->id) ? $product->product_tax->id : null;

            //Get start date for financial year.
            $transaction_date = request()->session()->get("financial_year.start");
            $transaction_date = \Carbon::createFromFormat('Y-m-d', $transaction_date)->toDateTimeString();

            //$key is the location_id
            // foreach ($opening_stocks as $key_os => $value) {
                $location_id = $available_locations[0];
                $purchase_total = 0;
                //Check if valid location
                // if (array_key_exists($location_id, $locations)) {

                    //create purchase_lines array
                    //$k is the variation id
                    // foreach ($value as $k => $rows) {
                    //     foreach ($rows as $key => $v) {
                            $variation = $product->variations->first();
                            $k = $variation->id;
                            $purchase_price = $productUtil->num_uf(trim($request['purchase_price'][$index]));
                            $item_tax = $productUtil->calc_percentage($purchase_price, $tax_percent);
                            $purchase_price_inc_tax = $purchase_price + $item_tax;
                            if ($requisition_type == 'office-returnable') {
                                $qty_remaining = $productUtil->num_uf(trim(-$request['quantity'][$index]));
                            }else{
                                $qty_remaining = $productUtil->num_uf(trim($request['quantity'][$index]));
                            }

                            $purchase_line = null;

                            if ($qty_remaining != 0) {

                                //create newly added purchase lines
                                $purchase_line = new PurchaseLine();
                                $purchase_line->product_id = $product->id;
                                $purchase_line->variation_id = $k;

                                $productUtil->updateProductQuantity($location_id, $product->id, $k, $qty_remaining, 0, null, false);

                                //Calculate transaction total
                                $purchase_total += ($purchase_price_inc_tax * $qty_remaining);
                            }
                            
                            if (!is_null($purchase_line)) {
                                $purchase_line->item_tax = $item_tax;
                                $purchase_line->tax_id = $tax_id;
                                $purchase_line->quantity = $qty_remaining;
                                $purchase_line->pp_without_discount = $purchase_price;
                                $purchase_line->purchase_price = $purchase_price;
                                $purchase_line->purchase_price_inc_tax = $purchase_price_inc_tax;

                                $purchase_lines[] = $purchase_line;
                            }
                    //     }
                    // }
                    // dd($purchase_lines);
                    //create transaction & purchase lines
                    if (!empty($purchase_lines)) {
                        $is_new_transaction = false;

                        $transaction = Transaction::where('type', 'opening_stock')
                                ->where('business_id', $business_id)
                                ->where('opening_stock_product_id', $product->id)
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
                                    'opening_stock_product_id' => $product->id,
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
                        //unset deleted purchase lines
                        $transaction->purchase_lines()->saveMany($purchase_lines);

                        //Adjust stock over selling if found
                        $productUtil->adjustStockOverSelling($transaction);
                    } else {
                        //Delete transaction if all purchase line quantity is 0 (Only if transaction exists)
                    }
                // }
            // }
        }
    }
}
