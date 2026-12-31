@extends('layouts.app')

@php
	if (!empty($status) && $status == 'quotation') {
		$title = __('lang_v1.add_quotation');
	} else if (!empty($status) && $status == 'draft') {
		$title = __('lang_v1.add_draft');
	} else {
		$title = __('sale.add_sale');
	}

	if($sale_type == 'sales_order') {
		$title = __('lang_v1.sales_order');
	}
@endphp

@section('title', $title)

@section('content')
<style>
	#offer_tr { pointer-events:none;background-color:#DFDFDF }
	/* #transaction_date { pointer-events:none } */
	.top_search_section{display: flex; padding: 0px 15px;}
	.col-md {padding: 0px 2px;}
	.pos_product_div table tbody tr td .input-number .btn-default { padding: 0px 9px !important;line-height: 18px; }
	.pos_product_div table tbody tr td .form-control { padding: 0px 9px !important; height: 20px !important }
	.pos_product_div table tbody tr td { line-height: 3px;vertical-align: middle; }
	.form-control { height: 26px !important;padding: 2px 12px !important; }
	.input-group-addon { padding: 4px 12px !important;}
	.btn { padding: 2px 12px !important; }
	.select2-container--default .select2-selection--single, .select2-selection .select2-selection--single {
	  padding: 2px 12px;height: 26px;}
	.form-group { margin-bottom: 0; }
	.pos_product_div {margin-bottom: 0px}
	.error { line-height: 15px; }
</style>
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>{{$title}}</h1>
</section>
<!-- Main content -->
<section class="content no-print">
<input type="hidden" id="amount_rounding_method" value="{{$pos_settings['amount_rounding_method'] ?? ''}}">
@if(!empty($pos_settings['allow_overselling']))
	<input type="hidden" id="is_overselling_allowed">
@endif
@if(session('business.enable_rp') == 1)
    <input type="hidden" id="reward_point_enabled">
@endif
@if(count($business_locations) > 0)
<div class="row hide">
	<div class="col-sm-3">
		<div class="form-group">
			<div class="input-group">
				<span class="input-group-addon">
					<i class="fa fa-map-marker"></i>
				</span>
			{!! Form::select('select_location_id', $business_locations, $default_location->id ?? null, ['class' => 'form-control input-sm',
			'id' => 'select_location_id', 
			'required', 'autofocus'], $bl_attributes); !!}
			<span class="input-group-addon">
					@show_tooltip(__('tooltip.sale_location'))
				</span> 
			</div>
		</div>
	</div>
</div>
@endif

@php
	$custom_labels = json_decode(session('business.custom_labels'), true);
	$common_settings = session()->get('business.common_settings');
@endphp
<input type="hidden" id="item_addition_method" value="{{$business_details->item_addition_method}}">
	{!! Form::open(['url' => action('SellPosController@store'), 'method' => 'post', 'id' => 'add_sell_form', 'files' => true ]) !!}
	 @if(!empty($sale_type))
	 	<input type="hidden" id="sale_type" name="type" value="{{$sale_type}}">
	 @endif
	<div class="row">
		<div class="col-md-12 col-sm-12">
			@component('components.widget', ['class' => 'box-solid'])
			<div class="row">
				{!! Form::hidden('location_id', !empty($default_location) ? $default_location->id : null , ['id' => 'location_id', 'data-receipt_printer_type' => !empty($default_location->receipt_printer_type) ? $default_location->receipt_printer_type : 'browser', 'data-default_payment_accounts' => !empty($default_location) ? $default_location->default_payment_accounts : '']); !!}

				@if(!empty($price_groups))
					@if(count($price_groups) > 1)
						<div class="col-sm-4">
							<div class="form-group">
								<div class="input-group">
									<span class="input-group-addon">
										<i class="fas fa-money-bill-alt"></i>
									</span>
									@php
										reset($price_groups);
									@endphp
									{!! Form::hidden('hidden_price_group', key($price_groups), ['id' => 'hidden_price_group']) !!}
									{!! Form::select('price_group', $price_groups, null, ['class' => 'form-control select2', 'id' => 'price_group']); !!}
									<span class="input-group-addon">
										@show_tooltip(__('lang_v1.price_group_help_text'))
									</span> 
								</div>
							</div>
						</div>
						
					@else
						@php
							reset($price_groups);
						@endphp
						{!! Form::hidden('price_group', key($price_groups), ['id' => 'price_group']) !!}
					@endif
				@endif

				{!! Form::hidden('default_price_group', null, ['id' => 'default_price_group']) !!}

				@if(in_array('types_of_service', $enabled_modules) && !empty($types_of_service))
					<div class="col-md-4 col-sm-6">
						<div class="form-group">
							<div class="input-group">
								<span class="input-group-addon">
									<i class="fa fa-external-link-square-alt text-primary service_modal_btn"></i>
								</span>
								{!! Form::select('types_of_service_id', $types_of_service, null, ['class' => 'form-control', 'id' => 'types_of_service_id', 'style' => 'width: 100%;', 'placeholder' => __('lang_v1.select_types_of_service')]); !!}

								{!! Form::hidden('types_of_service_price_group', null, ['id' => 'types_of_service_price_group']) !!}

								<span class="input-group-addon">
									@show_tooltip(__('lang_v1.types_of_service_help'))
								</span> 
							</div>
							<small><p class="help-block hide" id="price_group_text">@lang('lang_v1.price_group'): <span></span></p></small>
						</div>
					</div>
					<div class="modal fade types_of_service_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
				@endif
				
				@if(in_array('subscription', $enabled_modules))
					<div class="col-md-4 pull-right col-sm-6">
						<div class="checkbox">
							<label>
				              {!! Form::checkbox('is_recurring', 1, false, ['class' => 'input-icheck', 'id' => 'is_recurring']); !!} @lang('lang_v1.subscribe')?
				            </label><button type="button" data-toggle="modal" data-target="#recurringInvoiceModal" class="btn btn-link"><i class="fa fa-external-link"></i></button>@show_tooltip(__('lang_v1.recurring_invoice_help'))
						</div>
					</div>
				@endif
				<div class="clearfix"></div>
				<div class="@if(!empty($commission_agent)) col-sm-3 @else col-sm-4 @endif">
					<div class="form-group">
						{!! Form::label('contact_id', __('contact.customer') . ':*') !!}
						<div class="input-group">
							<span class="input-group-addon">
								<i class="fa fa-user"></i>
							</span>
							<input type="hidden" id="default_customer_id" 
							value="{{ $walk_in_customer['id'] ?? null}}" >
							<input type="hidden" id="default_customer_name" 
							value="{{ $walk_in_customer['name'] ?? null}}" >
							<input type="hidden" id="default_customer_balance" value="{{ $walk_in_customer['balance'] ?? ''}}" >
							<input type="hidden" id="default_customer_address" value="{{ $walk_in_customer['shipping_address'] ?? ''}}" >
							@if(!empty($walk_in_customer['price_calculation_type']) && $walk_in_customer['price_calculation_type'] == 'selling_price_group')
								<input type="hidden" id="default_selling_price_group" 
							value="{{ $walk_in_customer['selling_price_group_id'] ?? ''}}" >
							@endif
							{!! Form::select('contact_id', 
								[], null, ['class' => 'form-control mousetrap', 'id' => 'customer_id', 'placeholder' => 'Enter Customer name / phone', 'required']); !!}
							<span class="input-group-btn">
								<button type="button" class="btn btn-default bg-white btn-flat add_new_customer" data-name=""><i class="fa fa-plus-circle text-primary fa-lg"></i></button>
							</span>
						</div>
						<small class="text-danger hide contact_due_text"><strong>@lang('account.customer_due'):</strong> <span></span></small>
					</div>					
				</div>				
				<div class="col-sm-2">
					<div class="form-group">
							<label for="">@lang('sale.invoice_type'):*</label>
							{!! Form::select('invoice_type', array('cash' => 'Cash', 'credit' => 'Credit', 'condition' => 'Condition'), null, ['class'=>'form-control']) !!}
					</div>
				</div>

				<div class="col-md-4 hide">
		          <div class="form-group">
		            <div class="multi-input">
		              {!! Form::label('pay_term_number', __('contact.pay_term') . ':') !!} @show_tooltip(__('tooltip.pay_term'))
		              <br/>
		              {!! Form::number('pay_term_number', $walk_in_customer['pay_term_number'] ?? null, ['class' => 'form-control width-40 pull-left', 'placeholder' => __('contact.pay_term')]); !!}

		              {!! Form::select('pay_term_type', 
		              	['months' => __('lang_v1.months'), 
		              		'days' => __('lang_v1.days')], 
		              		$walk_in_customer['pay_term_type'] ?? null, 
		              	['class' => 'form-control width-60 pull-left','placeholder' => __('messages.please_select')]); !!}
		            </div>
		          </div>
		        </div>

				@if(!empty($commission_agent))
				<div class="col-sm-3">
					<div class="form-group">
					{!! Form::label('commission_agent', __('lang_v1.commission_agent') . ':') !!}
					{!! Form::select('commission_agent', 
								$commission_agent, null, ['class' => 'form-control select2']); !!}
					</div>
				</div>
				@endif
				<div class="@if(!empty($commission_agent)) col-sm-3 @else col-sm-2 @endif">
					<div class="form-group">
						{!! Form::label('transaction_date', __('sale.sale_date') . ':*') !!}
						<div class="input-group">
							<span class="input-group-addon">
								<i class="fa fa-calendar"></i>
							</span>
							{!! Form::text('transaction_date', $default_datetime, ['class' => 'form-control','required']); !!}
						</div>
					</div>
				</div>
				@if(!empty($status))
					<input type="hidden" name="status" id="status" value="{{$status}}">
				@else
					<div class="@if(!empty($commission_agent)) col-sm-3 @else col-sm-2 @endif">
						<div class="form-group">
							{!! Form::label('status', __('sale.status') . ':*') !!}
							{!! Form::select('status', $statuses, 'final', ['class' => 'form-control', 'placeholder' => __('messages.please_select'), 'required']); !!}
						</div>
					</div>
				@endif
				@if($sale_type != 'sales_order')
					{{-- <div class="col-sm-4">
						<div class="form-group">
							{!! Form::label('invoice_scheme_id', __('invoice.invoice_scheme') . ':') !!}
							{!! Form::select('invoice_scheme_id', $invoice_schemes, $default_invoice_schemes->id, ['class' => 'form-control select2', 'placeholder' => __('messages.please_select')]); !!}
						</div>
					</div> --}}
				@endif
				{{-- <div class="col-sm-4">
					<div class="form-group">
						{!! Form::label('invoice_offer_id', __('invoice.invoice_scheme') . ':') !!}
						{!! Form::select('invoice_offer_id', $offers, null, ['class' => 'form-control select2', 'placeholder' => __('messages.please_select')]); !!}
					</div>
				</div> --}}
					@can('edit_invoice_number')
					<div class="col-sm-2">
						<div class="form-group">
							{!! Form::label('invoice_no', $sale_type == 'sales_order' ? __('restaurant.order_no') : __('sale.invoice_no') . ':') !!}
							{!! Form::text('invoice_no', $invoice_no ?? null, ['class' => 'form-control', 'placeholder' => $sale_type == 'sales_order' ? __('restaurant.order_no') : __('sale.invoice_no')]); !!}
							<small style="font-size: 10px;">@lang('lang_v1.keep_blank_to_autogenerate')</small>
						</div>
					</div>
					@endcan
				
				@php
			        $custom_field_1_label = !empty($custom_labels['sell']['custom_field_1']) ? $custom_labels['sell']['custom_field_1'] : '';

			        $is_custom_field_1_required = !empty($custom_labels['sell']['is_custom_field_1_required']) && $custom_labels['sell']['is_custom_field_1_required'] == 1 ? true : false;

			        $custom_field_2_label = !empty($custom_labels['sell']['custom_field_2']) ? $custom_labels['sell']['custom_field_2'] : '';

			        $is_custom_field_2_required = !empty($custom_labels['sell']['is_custom_field_2_required']) && $custom_labels['sell']['is_custom_field_2_required'] == 1 ? true : false;

			        $custom_field_3_label = !empty($custom_labels['sell']['custom_field_3']) ? $custom_labels['sell']['custom_field_3'] : '';

			        $is_custom_field_3_required = !empty($custom_labels['sell']['is_custom_field_3_required']) && $custom_labels['sell']['is_custom_field_3_required'] == 1 ? true : false;

			        $custom_field_4_label = !empty($custom_labels['sell']['custom_field_4']) ? $custom_labels['sell']['custom_field_4'] : '';

			        $is_custom_field_4_required = !empty($custom_labels['sell']['is_custom_field_4_required']) && $custom_labels['sell']['is_custom_field_4_required'] == 1 ? true : false;
		        @endphp
		        @if(!empty($custom_field_1_label))
		        	@php
		        		$label_1 = $custom_field_1_label . ':';
		        		if($is_custom_field_1_required) {
		        			$label_1 .= '*';
		        		}
		        	@endphp

		        	<div class="col-md-4">
				        <div class="form-group">
				            {!! Form::label('custom_field_1', $label_1 ) !!}
				            {!! Form::text('custom_field_1', null, ['class' => 'form-control','placeholder' => $custom_field_1_label, 'required' => $is_custom_field_1_required]); !!}
				        </div>
				    </div>
		        @endif
		        @if(!empty($custom_field_2_label))
		        	@php
		        		$label_2 = $custom_field_2_label . ':';
		        		if($is_custom_field_2_required) {
		        			$label_2 .= '*';
		        		}
		        	@endphp

		        	<div class="col-md-4">
				        <div class="form-group">
				            {!! Form::label('custom_field_2', $label_2 ) !!}
				            {!! Form::text('custom_field_2', null, ['class' => 'form-control','placeholder' => $custom_field_2_label, 'required' => $is_custom_field_2_required]); !!}
				        </div>
				    </div>
		        @endif
		        @if(!empty($custom_field_3_label))
		        	@php
		        		$label_3 = $custom_field_3_label . ':';
		        		if($is_custom_field_3_required) {
		        			$label_3 .= '*';
		        		}
		        	@endphp

		        	<div class="col-md-4">
				        <div class="form-group">
				            {!! Form::label('custom_field_3', $label_3 ) !!}
				            {!! Form::text('custom_field_3', null, ['class' => 'form-control','placeholder' => $custom_field_3_label, 'required' => $is_custom_field_3_required]); !!}
				        </div>
				    </div>
		        @endif
		        @if(!empty($custom_field_4_label))
		        	@php
		        		$label_4 = $custom_field_4_label . ':';
		        		if($is_custom_field_4_required) {
		        			$label_4 .= '*';
		        		}
		        	@endphp

		        	<div class="col-md-4">
				        <div class="form-group">
				            {!! Form::label('custom_field_4', $label_4 ) !!}
				            {!! Form::text('custom_field_4', null, ['class' => 'form-control','placeholder' => $custom_field_4_label, 'required' => $is_custom_field_4_required]); !!}
				        </div>
				    </div>
		        @endif
		        {{-- <div class="col-sm-4">
	                <div class="form-group">
	                    {!! Form::label('upload_document', __('purchase.attach_document') . ':') !!}
	                    {!! Form::file('sell_document', ['id' => 'upload_document', 'accept' => implode(',', array_keys(config('constants.document_upload_mimes_types')))]); !!}
	                    <p class="help-block">
	                    	@lang('purchase.max_file_size', ['size' => (config('constants.document_size_limit') / 1000000)])
	                    	@includeIf('components.document_help_text')
	                    </p>
	                </div>
	            </div> --}}
		        <div class="clearfix"></div>
				<div class="col-md-6">
					<small>
						<strong>
							@lang('lang_v1.billing_address'):
						</strong>
						<div id="billing_address_div">
							{{-- {!! $walk_in_customer['billing_address'] ?? '' !!} --}}
						</div>										
						</small>
				</div>
				<div class="col-md-6">
					<small>
						<strong>
							@lang('lang_v1.shipping_address'):
						</strong>
						<div id="shipping_address_div">
							{{-- {{$walk_in_customer['supplier_business_name'] ?? ''}},<br>
							{{$walk_in_customer['name'] ?? ''}},<br> --}}
							{{-- {{$walk_in_customer['shipping_address'] ?? ''}} --}}
						</div>					
						</small>
				</div>
		        @if((!empty($pos_settings['enable_sales_order']) && $sale_type != 'sales_order') || $is_order_request_enabled)
					<div class="col-sm-3">
						<div class="form-group">
							{!! Form::label('sales_order_ids', __('lang_v1.sales_order').':') !!}
							{!! Form::select('sales_order_ids[]', [], null, ['class' => 'form-control select2', 'multiple', 'id' => 'sales_order_ids']); !!}
						</div>
					</div>
					<div class="clearfix"></div>
				@endif
				<!-- Call restaurant module if defined -->
		        @if(in_array('tables' ,$enabled_modules) || in_array('service_staff' ,$enabled_modules))
		        	<span id="restaurant_module_span">
		        	</span>
		        @endif
			</div>

				<div class="row top_search_section">
					<div class="col-md col1  @if($sale_type == 'sales_order') hide @endif">
						<div class="form-group mb-0">
							{!! Form::label('discount_type', __('sale.discount_type') . ':*' ) !!}
							<div class="input-group">
								<span class="input-group-addon">
									<i class="fa fa-info"></i>
								</span>
								{!! Form::select('discount_type', ['fixed' => __('lang_v1.fixed'), 'percentage' => __('lang_v1.percentage')], 'fixed' , ['class' => 'form-control','placeholder' => __('messages.please_select'), 'data-default' => 'percentage']); !!}
							</div>
						</div>
					</div>
					@php
						$max_discount = !is_null(auth()->user()->max_sales_discount_percent) ? auth()->user()->max_sales_discount_percent : '';
	
						//if sale discount is more than user max discount change it to max discount
						$sales_discount = $business_details->default_sales_discount;
						if($max_discount != '' && $sales_discount > $max_discount) $sales_discount = $max_discount;
	
						$default_sales_tax = $business_details->default_sales_tax;
	
						if($sale_type == 'sales_order') {
							$sales_discount = 0;
							$default_sales_tax = null;
						}
					@endphp
					<div class="col-md col1 @if($sale_type == 'sales_order') hide @endif">
						<div class="form-group mb-0">
							{!! Form::label('discount_amount', __('sale.discount_amount') . ':*' ) !!}
							<div class="input-group">
								<span class="input-group-addon">
									<i class="fa fa-info"></i>
								</span>
								{!! Form::text('discount_amount', @num_format($sales_discount), ['class' => 'form-control input_number', 'data-default' => $sales_discount, 'data-max-discount' => $max_discount, 'data-max-discount-error_msg' => __('lang_v1.max_discount_error_msg', ['discount' => $max_discount != '' ? @num_format($max_discount) : '']) ]); !!}
							</div>
						</div>
					</div>
					<div class="col-md col1  @if($sale_type == 'sales_order') hide @endif">
						<div class="form-group mb-0">
							{!! Form::label('tax_rate_id', __('sale.order_tax') . ':*' ) !!}
							<div class="input-group">
								<span class="input-group-addon">
									<i class="fa fa-info"></i>
								</span>
								{!! Form::select('tax_rate_id', $taxes['tax_rates'], $default_sales_tax, ['placeholder' => __('messages.please_select'), 'class' => 'form-control', 'data-default'=> $default_sales_tax], $taxes['attributes']); !!}
	
								<input type="hidden" name="tax_calculation_amount" id="tax_calculation_amount" 
								value="@if(empty($edit)) {{@num_format($business_details->tax_calculation_amount)}} @else {{@num_format(optional($transaction->tax)->amount)}} @endif" data-default="{{$business_details->tax_calculation_amount}}">
							</div>
						</div>
					</div>
					<div class="col-md col1">
						<div class="form-group mb-0">
							{!! Form::label('po_no', __('lang_v1.po_no') . ':' ) !!}
							{!! Form::text('po_no', null , ['class' => 'form-control','placeholder' => __('messages.enter_po_no')]); !!}
						</div>
					</div>
					<div class="col-md col1">
						<div class="form-group mb-0">
							{!! Form::label('po_date', __('lang_v1.po_date') . ':') !!}
							<div class="input-group">
								<span class="input-group-addon">
									<i class="fa fa-calendar"></i>
								</span>
								{!! Form::text('po_date', null, ['class' => 'form-control','placeholder' => __('messages.enter_po_date')]); !!}
							</div>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-3 @if($sale_type == 'sales_order') hide @endif">
						<b>@lang( 'sale.discount_amount' ):</b>(-) 
						<span class="display_currency" id="total_discount">0</span>
					</div>
						
					<div class="col-md-3 mt-5 col-md-offset-2  @if($sale_type == 'sales_order') hide @endif">
						<b>@lang( 'sale.order_tax' ):</b>(+) 
						<span class="display_currency" id="order_tax">0</span>
						{!! Form::hidden('order_tax_total_amount', 0, ['id' => 'order_tax_total_amount']) !!}
					</div>
				</div>
			@endcomponent

			@component('components.widget', ['class' => 'box-solid'])				
				
				<div class="col-sm-10 mb-10 col-sm-offset-1">
					<div class="form-group">
						<div class="input-group">
							<div class="input-group-btn">
								<button type="button" class="btn btn-default bg-white btn-flat" data-toggle="modal" data-target="#configure_search_modal" title="{{__('lang_v1.configure_product_search')}}"><i class="fas fa-search-plus"></i></button>
							</div>
							{!! Form::text('search_product', null, ['class' => 'form-control mousetrap', 'id' => 'search_product', 'placeholder' => __('lang_v1.search_product_placeholder'),
							'disabled' => is_null($default_location)? true : false,
							'autofocus' => is_null($default_location)? false : true,
							]); !!}
							<span class="input-group-btn">
								<button type="button" class="btn btn-default bg-white btn-flat pos_add_quick_product" data-href="{{action('ProductController@quickAdd')}}" data-container=".quick_add_product_modal"><i class="fa fa-plus-circle text-primary fa-lg"></i></button>
							</span>
						</div>
					</div>
				</div>

				<div class="row col-sm-12 pos_product_div" style="min-height: 0;max-height: fit-content;">

					<input type="hidden" name="sell_price_tax" id="sell_price_tax" value="{{$business_details->sell_price_tax}}">

					<!-- Keeps count of product rows -->
					<input type="hidden" id="product_row_count" 
						value="0">
					@php
						$hide_tax = '';
						if( session()->get('business.enable_inline_tax') == 0){
							$hide_tax = 'hide';
						}
					@endphp
					<div class="table-responsive">
					<table class="table table-condensed table-bordered table-striped table-responsive" id="pos_table">
						<thead>
							<tr>
								<th class="text-center" style="width: 270px;">	
									@lang('sale.product')
								</th>
								<th class="text-center" style="width: 100px;">	
									@lang('product.size')
								</th>
								<th class="text-center">
									@lang('sale.qty')
								</th>
								@if(!empty($pos_settings['inline_service_staff']))
									<th class="text-center">
										@lang('restaurant.service_staff')
									</th>
								@endif
								<th class="@if(!auth()->user()->can('edit_product_price_from_sale_screen')) hide @endif">
									@lang('sale.unit_price')
								</th>
								{{-- <th class="">
									@lang('tax_rate.tp')
								</th> --}}
								<th class="pb- hide">
									@lang('tax_rate.vat_price')
								</th>
								<th class="text-center">
									@lang('sale.vat')
								</th>
								<th class="@if(!auth()->user()->can('edit_product_discount_from_sale_screen')) hide @endif">
									@lang('receipt.discount')
								</th>
								<th class="text-center {{$hide_tax}}">
									@lang('sale.tax')
								</th>
								<th class="text-center {{$hide_tax}}">
									@lang('sale.price_inc_tax')
								</th>
								@if(!empty($common_settings['enable_product_warranty']))
									<th>@lang('lang_v1.warranty')</th>
								@endif
								<th class="text-center">
									@lang('sale.subtotal')
								</th>
								<th class="text-center"><i class="fas fa-times" aria-hidden="true"></i></th>
							</tr>
						</thead>
						<tbody></tbody>
					</table>
					</div>
					<div class="table-responsive">
					<table class="table table-condensed table-bordered table-striped">
						<tr>
							<td>
								<div class="pull-right">
								<b>@lang('sale.item'):</b> 
								<span id="total_quantity" class="total_quantity">0</span>
								&nbsp;&nbsp;&nbsp;&nbsp;
								<b>@lang('sale.total'): </b>
									<span class="price_total">0</span>
								</div>
							</td>
						</tr>
						<tr @if(!empty($sale_type) && $sale_type == 'sales_order') class="hide" @endif>
							<td>
								<div class="pull-right mt-10">
									<b>@lang('receipt.discount') (-): </b>
									<span class="pos_total_discount">0</span>
								</div>
							</td>
						</tr>
						<tr>
							<td>
								<div class="pull-right mt-10">
									<b>@lang('sale.total_vat') (+): </b>
									<span class="order_tax_total_amount">0</span>
								</div>
							</td>
						</tr>
						<tr>
							<td>
								<div class="pull-right mt-10">
									<b>@lang('sale.total_payable'): </b>
									<span id="total_payable">0</span>
								</div>
							</td>
						</tr>
					</table>
					</div>
				</div>
			@endcomponent
			{{-- @component('components.widget', ['class' => 'box-solid']) --}}
				<input type="hidden" name="is_direct_sale" value="1">
			{{-- @endcomponent --}}
			@component('components.widget', ['class' => 'box-solid hide'])
			<div class="col-md-3">
				<div class="form-group">
		            {!! Form::label('billing_address', __('lang_v1.billing_address').':*') !!}
		            {!! Form::textarea('billing_address',null, ['class' => 'form-control','placeholder' => __('lang_v1.billing_address') ,'rows' => '3', 'cols'=>'30','required']); !!}
		        </div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
		            {!! Form::label('shipping_address', __('lang_v1.shipping_address').':*') !!}
		            {!! Form::textarea('shipping_address',null, ['class' => 'form-control','placeholder' => __('lang_v1.shipping_address') ,'rows' => '3', 'cols'=>'30','required']); !!}
		        </div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
		            {!! Form::label('shipping_details', __('sale.shipping_details')) !!}
		            {!! Form::textarea('shipping_details',null, ['class' => 'form-control','placeholder' => __('sale.shipping_details') ,'rows' => '3', 'cols'=>'30']); !!}
		        </div>
			</div>
			{{-- <div class="col-md-4">
				<div class="form-group">
		            {!! Form::label('shipping_address_from', __('sale.shipping_address_from')) !!}
		            {!! Form::textarea('shipping_address_from',null, ['class' => 'form-control','placeholder' => __('sale.shipping_address_from') ,'rows' => '3', 'cols'=>'30']); !!}
		        </div>
			</div> --}}			
			{{-- <div class="col-md-4">	
				<div class="form-group">
					{!! Form::label('vehicle_type', __( 'vehicle.select_truck_type' ) . ':*') !!}
					{!! Form::select('vehicle_type', $truck_type, '', ['id' => 'vehicle_type' , 'class' => 'form-control select2','required','placeholder' => __('vehicle.select_truck_type')]); !!}
				</div>
			</div>
			<div class="col-md-4">	
				<div class="form-group">
					{!! Form::label('vehicle_id', __( 'vehicle.vehicle' ) . ':*') !!}
					{!! Form::select('vehicle_id', array(), '', ['id' => 'vehicle_id' , 'class' => 'form-control select2 vehicles','required','placeholder' => __('vehicle.select_truck')]); !!}
				</div>
			</div> --}}
			<div class="col-md-3 hide">
				<div class="form-group">
					{!! Form::label('shipping_status', __('lang_v1.shipping_status')) !!}
					{!! Form::select('shipping_status',$shipping_statuses, 'ordered', ['class' => 'form-control','required','placeholder' => __('messages.please_select')]); !!}
				</div>
			</div>
			{{-- {!! Form::select('', $vehicles, '', ['id' => 'vehicle_list_none' , 'class' => 'form-control none']); !!} --}}
			{{-- <div class="clearfix"></div> --}}

			<div class="col-md-3">
				<div class="form-group">
					{!!Form::label('distance_km', __('sale.distance_km') . ':*')!!}
					{!!Form::text('distance_km',0,['class'=>'form-control distance_km','placeholder'=> __('sale.distance_km'),'required']);!!}
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					{!!Form::label('shipping_charges', __('sale.shipping_charges'))!!}
					<div class="input-group">
					<span class="input-group-addon">
					<i class="fa fa-info"></i>
					</span>
					{!!Form::text('shipping_charges',@num_format(0.00),['class'=>'form-control input_number','placeholder'=> __('sale.shipping_charges')]);!!}
					</div>
				</div>
			</div>
			
			{{-- <div class="col-md-3">
		        <div class="form-group">
		            {!! Form::label('delivered_to', __('lang_v1.delivered_to') . ':' ) !!}
		            {!! Form::text('delivered_to', null, ['class' => 'form-control','placeholder' => __('lang_v1.delivered_to')]); !!}
		        </div>
		    </div> --}}
		    @php
		        $shipping_custom_label_1 = !empty($custom_labels['shipping']['custom_field_1']) ? $custom_labels['shipping']['custom_field_1'] : '';

		        $is_shipping_custom_field_1_required = !empty($custom_labels['shipping']['is_custom_field_1_required']) && $custom_labels['shipping']['is_custom_field_1_required'] == 1 ? true : false;

		        $shipping_custom_label_2 = !empty($custom_labels['shipping']['custom_field_2']) ? $custom_labels['shipping']['custom_field_2'] : '';

		        $is_shipping_custom_field_2_required = !empty($custom_labels['shipping']['is_custom_field_2_required']) && $custom_labels['shipping']['is_custom_field_2_required'] == 1 ? true : false;

		        $shipping_custom_label_3 = !empty($custom_labels['shipping']['custom_field_3']) ? $custom_labels['shipping']['custom_field_3'] : '';
		        
		        $is_shipping_custom_field_3_required = !empty($custom_labels['shipping']['is_custom_field_3_required']) && $custom_labels['shipping']['is_custom_field_3_required'] == 1 ? true : false;

		        $shipping_custom_label_4 = !empty($custom_labels['shipping']['custom_field_4']) ? $custom_labels['shipping']['custom_field_4'] : '';
		        
		        $is_shipping_custom_field_4_required = !empty($custom_labels['shipping']['is_custom_field_4_required']) && $custom_labels['shipping']['is_custom_field_4_required'] == 1 ? true : false;

		        $shipping_custom_label_5 = !empty($custom_labels['shipping']['custom_field_5']) ? $custom_labels['shipping']['custom_field_5'] : '';
		        
		        $is_shipping_custom_field_5_required = !empty($custom_labels['shipping']['is_custom_field_5_required']) && $custom_labels['shipping']['is_custom_field_5_required'] == 1 ? true : false;
	        @endphp

	        @if(!empty($shipping_custom_label_1))
	        	@php
	        		$label_1 = $shipping_custom_label_1 . ':';
	        		if($is_shipping_custom_field_1_required) {
	        			$label_1 .= '*';
	        		}
	        	@endphp

	        	<div class="col-md-3">
			        <div class="form-group">
			            {!! Form::label('shipping_custom_field_1', $label_1 ) !!}
			            {!! Form::text('shipping_custom_field_1', !empty($walk_in_customer['shipping_custom_field_details']['shipping_custom_field_1']) ? $walk_in_customer['shipping_custom_field_details']['shipping_custom_field_1'] : null, ['class' => 'form-control','placeholder' => $shipping_custom_label_1, 'required' => $is_shipping_custom_field_1_required]); !!}
			        </div>
			    </div>
	        @endif
	        @if(!empty($shipping_custom_label_2))
	        	@php
	        		$label_2 = $shipping_custom_label_2 . ':';
	        		if($is_shipping_custom_field_2_required) {
	        			$label_2 .= '*';
	        		}
	        	@endphp

	        	<div class="col-md-3">
			        <div class="form-group">
			            {!! Form::label('shipping_custom_field_2', $label_2 ) !!}
			            {!! Form::text('shipping_custom_field_2', !empty($walk_in_customer['shipping_custom_field_details']['shipping_custom_field_2']) ? $walk_in_customer['shipping_custom_field_details']['shipping_custom_field_2'] : null, ['class' => 'form-control','placeholder' => $shipping_custom_label_2, 'required' => $is_shipping_custom_field_2_required]); !!}
			        </div>
			    </div>
	        @endif
	        @if(!empty($shipping_custom_label_3))
	        	@php
	        		$label_3 = $shipping_custom_label_3 . ':';
	        		if($is_shipping_custom_field_3_required) {
	        			$label_3 .= '*';
	        		}
	        	@endphp

	        	<div class="col-md-3">
			        <div class="form-group">
			            {!! Form::label('shipping_custom_field_3', $label_3 ) !!}
			            {!! Form::text('shipping_custom_field_3', !empty($walk_in_customer['shipping_custom_field_details']['shipping_custom_field_3']) ? $walk_in_customer['shipping_custom_field_details']['shipping_custom_field_3'] : null, ['class' => 'form-control','placeholder' => $shipping_custom_label_3, 'required' => $is_shipping_custom_field_3_required]); !!}
			        </div>
			    </div>
	        @endif
	        @if(!empty($shipping_custom_label_4))
	        	@php
	        		$label_4 = $shipping_custom_label_4 . ':';
	        		if($is_shipping_custom_field_4_required) {
	        			$label_4 .= '*';
	        		}
	        	@endphp

	        	<div class="col-md-3">
			        <div class="form-group">
			            {!! Form::label('shipping_custom_field_4', $label_4 ) !!}
			            {!! Form::text('shipping_custom_field_4', !empty($walk_in_customer['shipping_custom_field_details']['shipping_custom_field_4']) ? $walk_in_customer['shipping_custom_field_details']['shipping_custom_field_4'] : null, ['class' => 'form-control','placeholder' => $shipping_custom_label_4, 'required' => $is_shipping_custom_field_4_required]); !!}
			        </div>
			    </div>
	        @endif
	        @if(!empty($shipping_custom_label_5))
	        	@php
	        		$label_5 = $shipping_custom_label_5 . ':';
	        		if($is_shipping_custom_field_5_required) {
	        			$label_5 .= '*';
	        		}
	        	@endphp

	        	<div class="col-md-3">
			        <div class="form-group">
			            {!! Form::label('shipping_custom_field_5', $label_5 ) !!}
			            {!! Form::text('shipping_custom_field_5', !empty($walk_in_customer['shipping_custom_field_details']['shipping_custom_field_5']) ? $walk_in_customer['shipping_custom_field_details']['shipping_custom_field_5'] : null, ['class' => 'form-control','placeholder' => $shipping_custom_label_5, 'required' => $is_shipping_custom_field_5_required]); !!}
			        </div>
			    </div>
	        @endif
	        {{-- <div class="col-md-4">
                <div class="form-group">
                    {!! Form::label('shipping_documents', __('lang_v1.shipping_documents') . ':') !!}
                    {!! Form::file('shipping_documents[]', ['id' => 'shipping_documents', 'multiple', 'accept' => implode(',', array_keys(config('constants.document_upload_mimes_types')))]); !!}
                    <small><p class="help-block">
                    	@lang('purchase.max_file_size', ['size' => (config('constants.document_size_limit') / 1000000)])
                    	@includeIf('components.document_help_text')
                    </p></small>
                </div>
            </div> --}}
			<div class="col-md-12">
				<div class="form-group">
					{!! Form::label('sell_note',__('sale.sell_note')) !!}
					{!! Form::text('sale_note', null, ['class' => 'form-control']); !!}
				</div>
			</div>
			<div class="clearfix"></div>
			<hr>
			{{-- <div class="col-md-2">
				<div class="form-group">
					{!! Form::label('labour_cost', __('sale.labour_cost') . ':*' ) !!}
					{!! Form::number('labour_cost', 0, ['class' => 'form-control cost_per_brick_calc','placeholder' => __('sale.labour_cost'),'required', 'min'=>'0','id'=>'labour_cost']); !!}
				</div>
			</div>
			<div class="col-md-2">
				<div class="form-group">
					{!! Form::label('fuel_cost', __('sale.fuel_cost') ) !!}
					{!! Form::number('fuel_cost', 0, ['class' => 'form-control cost_per_brick_calc','placeholder' => __('sale.fuel_cost'), 'min'=>'0','id'=>'fuel_cost']); !!}
				</div>
			</div>
			<div class="col-md-2">
				<div class="form-group">
					{!! Form::label('driver_cost', __('sale.driver_cost') ) !!}
					{!! Form::number('driver_cost', 0, ['class' => 'form-control cost_per_brick_calc','placeholder' => __('sale.driver_cost'), 'min'=>'0','id'=>'driver_cost']); !!}
				</div>
			</div>
			<div class="col-md-2">
				<div class="form-group">
					{!! Form::label('road_cost', __('sale.road_cost') ) !!}
					{!! Form::number('road_cost', 0, ['class' => 'form-control cost_per_brick_calc','placeholder' => __('sale.road_cost'), 'min'=>'0','id'=>'road_cost']); !!}
				</div>
			</div>
			<div class="col-md-2">
				<div class="form-group">
					{!! Form::label('miscellaneous_cost', __('sale.miscellaneous_cost') ) !!}
					{!! Form::number('miscellaneous_cost', 0, ['class' => 'form-control cost_per_brick_calc','placeholder' => __('sale.miscellaneous_cost'), 'min'=>'0','id'=>'miscellaneous_cost']); !!}
				</div>
			</div>
			<div class="col-md-2">
				<div class="form-group">
					{!! Form::label('cost_per_brick', __('sale.cost_per_brick') ) !!}<br>
					<b><span class="cost_per_brick">0.00</span></b>
				</div>
			</div>
			<div class="clearfix"></div>
			<div class="col-md-4">
		        <div class="form-group">
		            {!! Form::label('shipment_number', __('sale.shipment_number') . ':*' ) !!}
		            {!! Form::number('shipment_number', 0, ['class' => 'form-control','placeholder' => __('sale.shipment_number'),'required', 'min'=>'1','id'=>'shipment_number']); !!}
					<button type="button" class="btn btn-block btn-primary mt-5 reschedule" style="width: 120px"><i class="fa fa-undo"></i> Reschedule</button>
		        </div>
		    </div>
			<div class="col-md-3">
				<button type="button" class="btn btn-block btn-primary show-vehicle-schedule" style="margin-top: 25px;" data-toggle="modal" data-target="#all_shipment_view_modal"><i class="fa fa-eye"></i> view vehicle schedule</button>
		    </div>
			<div class="col-md-12" id="shipment_div">
				<table class="table table-condensed" id="shipment_table">
					<thead>
						<tr>
							<th width="30%">@lang('sale.product')</th>
							<th width="20%">@lang('sale.qty')</th>
							<th width="30%">@lang('lang_v1.vehicle')</th>
							<th width="20%">@lang('lang_v1.date')</th>
						</tr>
					</thead>
					<tbody>
					</tbody>
				</table>
			</div> --}}
			<div id="tool-placeholder"></div>
	        <div class="clearfix"></div>
	        <div class="col-md-12 text-center hide">
				<button type="button" class="btn btn-primary btn-sm" id="toggle_additional_expense"> <i class="fas fa-plus"></i> @lang('lang_v1.add_additional_expenses') <i class="fas fa-chevron-down"></i></button>
			</div>
			<div class="col-md-8 col-md-offset-2 hide" id="additional_expenses_div" style="display: none;">
				<table class="table table-condensed">
					<thead>
						<tr>
							<th>@lang('lang_v1.additional_expense_name')</th>
							<th>@lang('sale.amount')</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>
								{!! Form::text('additional_expense_key_1', null, ['class' => 'form-control', 'id' => 'additional_expense_key_1']); !!}
							</td>
							<td>
								{!! Form::text('additional_expense_value_1', 0, ['class' => 'form-control input_number', 'id' => 'additional_expense_value_1']); !!}
							</td>
						</tr>
						<tr>
							<td>
								{!! Form::text('additional_expense_key_2', null, ['class' => 'form-control', 'id' => 'additional_expense_key_2']); !!}
							</td>
							<td>
								{!! Form::text('additional_expense_value_2', 0, ['class' => 'form-control input_number', 'id' => 'additional_expense_value_2']); !!}
							</td>
						</tr>
						<tr>
							<td>
								{!! Form::text('additional_expense_key_3', null, ['class' => 'form-control', 'id' => 'additional_expense_key_3']); !!}
							</td>
							<td>
								{!! Form::text('additional_expense_value_3', 0, ['class' => 'form-control input_number', 'id' => 'additional_expense_value_3']); !!}
							</td>
						</tr>
						<tr>
							<td>
								{!! Form::text('additional_expense_key_4', null, ['class' => 'form-control', 'id' => 'additional_expense_key_4']); !!}
							</td>
							<td>
								{!! Form::text('additional_expense_value_4', 0, ['class' => 'form-control input_number', 'id' => 'additional_expense_value_4']); !!}
							</td>
						</tr>
					</tbody>
				</table>
			</div>
		    <div class="col-md-4 col-md-offset-8">
		    	@if(!empty($pos_settings['amount_rounding_method']) && $pos_settings['amount_rounding_method'] > 0)
		    	<small id="round_off"><br>(@lang('lang_v1.round_off'): <span id="round_off_text">0</span>)</small>
				<br/>
				<input type="hidden" name="round_off_amount" 
					id="round_off_amount" value=0>
				@endif
		    	<div><b>@lang('sale.total_payable'): </b>
					<input type="hidden" name="final_total" id="final_total_input">
					<span id="total_payable">0</span>
				</div>
		    </div>			
			@endcomponent
		</div>
	</div>
	@if(!empty($common_settings['is_enabled_export']) && $sale_type != 'sales_order')
		@component('components.widget', ['class' => 'box-solid', 'title' => __('lang_v1.export')])
			<div class="col-md-12 mb-12">
                <div class="form-check">
                    <input type="checkbox" name="is_export" class="form-check-input" id="is_export" @if(!empty($walk_in_customer['is_export'])) checked @endif>
                    <label class="form-check-label" for="is_export">@lang('lang_v1.is_export')</label>
                </div>
            </div>
	        @php
	            $i = 1;
	        @endphp
	        @for($i; $i <= 6 ; $i++)
	            <div class="col-md-4 export_div" @if(empty($walk_in_customer['is_export'])) style="display: none;" @endif>
	                <div class="form-group">
	                    {!! Form::label('export_custom_field_'.$i, __('lang_v1.export_custom_field'.$i).':') !!}
	                    {!! Form::text('export_custom_fields_info['.'export_custom_field_'.$i.']', !empty($walk_in_customer['export_custom_field_'.$i]) ? $walk_in_customer['export_custom_field_'.$i] : null, ['class' => 'form-control','placeholder' => __('lang_v1.export_custom_field'.$i), 'id' => 'export_custom_field_'.$i]); !!}
	                </div>
	            </div>
	        @endfor
		@endcomponent
	@endif

	{{-- <section id="due_invoice_section">
		<div class="box box-solid">
			<div class="box-header">
				<h3 class="box-title">Due Invoices</h3>
			</div>
			<div class="box-body">
				<div class="table-responsive">
					<table class="table table-condensed table-bordered table-striped ajax_view table-responsive" id="due_invoice_table">
						<thead>
							<th>@lang('sale.sl')</th>
							<th>@lang('sale.invoice_no')</th>
							<th>@lang('sale.sale_date')</th>
							<th>@lang('sale.qty')</th>
							<th>@lang('sale.total_amount')</th>
							<th>@lang('sale.total_paid')</th>
							<th>@lang('lang_v1.sell_due')</th>
							<th>@lang('lang_v1.pay_due')</th>
						</thead>
						<tbody></tbody>
					</table>
				</div>
			</div>
		</div>
	</section> --}}
	@php
		$is_enabled_download_pdf = config('constants.enable_download_pdf');
		$payment_body_id = 'payment_rows_div';
		if ($is_enabled_download_pdf) {
			$payment_body_id = '';
		}
	@endphp
	@if((empty($status) || (!in_array($status, ['quotation', 'draft'])) || $is_enabled_download_pdf) && $sale_type != 'sales_order')
		@can('sell.payments')
			@component('components.widget', ['class' => 'box-solid hide', 'id' => $payment_body_id, 'title' => ''])
			@if($is_enabled_download_pdf)
				<div class="well row">
					<div class="col-md-6">
						<div class="form-group">
							{!! Form::label("prefer_payment_method" , __('lang_v1.prefer_payment_method') . ':') !!}
							@show_tooltip(__('lang_v1.this_will_be_shown_in_pdf'))
							<div class="input-group">
								<span class="input-group-addon">
									<i class="fas fa-money-bill-alt"></i>
								</span>
								{!! Form::select("prefer_payment_method", $payment_types, 'cash', ['class' => 'form-control','style' => 'width:100%;']); !!}
							</div>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							{!! Form::label("prefer_payment_account" , __('lang_v1.prefer_payment_account') . ':') !!}
							@show_tooltip(__('lang_v1.this_will_be_shown_in_pdf'))
							<div class="input-group">
								<span class="input-group-addon">
									<i class="fas fa-money-bill-alt"></i>
								</span>
								{!! Form::select("prefer_payment_account", $accounts, null, ['class' => 'form-control','style' => 'width:100%;']); !!}
							</div>
						</div>
					</div>
				</div>
			@endif
			@if(empty($status) || !in_array($status, ['quotation', 'draft']))
				<div class="payment_row" @if($is_enabled_download_pdf) id="payment_rows_div" @endif>
					<div class="row">
						<div class="col-md-12 mb-12">
							<strong>@lang('lang_v1.advance_balance'):</strong> <span id="advance_balance_text"></span>
							{!! Form::hidden('advance_balance', null, ['id' => 'advance_balance', 'data-error-msg' => __('lang_v1.required_advance_balance_not_available')]); !!}
						</div>
					</div>
					{{-- @include('sale_pos.partials.payment_row_form', ['row_index' => 0, 'show_date' => true]) --}}
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
								{!! Form::label("payment_type_for_sell" ,__('sale.payment_type') . ':*') !!}
								<div class="input-group">
									<span class="input-group-addon">
										<i class="fas fa-money-bill-alt"></i>
									</span>
									{!! Form::select("payment_type_for_sell", $payment_type, 'credit', ['class' => 'form-control select2', 'required', 'id' => "payment_type_for_sell"]); !!}
								</div>
							</div>
						</div>
					</div>
					<hr>
					<div class="row">
						<div class="col-sm-12">
							<div class="pull-right"><strong>@lang('lang_v1.balance'):</strong> <span class="balance_due">0.00</span></div>
						</div>
					</div>
				</div>
			@endif
			@endcomponent
		@endcan
	@endif
	
	<div class="row">
		{!! Form::hidden('is_save_and_print', 0, ['id' => 'is_save_and_print']); !!}
		<div class="col-sm-12 text-center">
			<button type="button" id="submit-sell" class="btn btn-primary btn-big">@lang('messages.save')</button>
			<button type="button" id="save-and-print" class="btn btn-success btn-big">@lang('lang_v1.save_and_print')</button>
		</div>
	</div>
	
	@if(empty($pos_settings['disable_recurring_invoice']))
		@include('sale_pos.partials.recurring_invoice_modal')
	@endif
	
	{!! Form::close() !!}
</section>

<div class="modal fade contact_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
	@include('contact.create', ['quick_add' => true, 'customer_form' => true])
</div>
<!-- /.content -->
<div class="modal fade register_details_modal" tabindex="-1" role="dialog" 
	aria-labelledby="gridSystemModalLabel">
</div>
<div class="modal fade close_register_modal" tabindex="-1" role="dialog" 
	aria-labelledby="gridSystemModalLabel">
</div>

<!-- quick product modal -->
<div class="modal fade quick_add_product_modal" tabindex="-1" role="dialog" aria-labelledby="modalTitle"></div>

@include('sale_pos.partials.configure_search_modal')
@include('sale_pos.partials.sale_partial_product_modal')
@include('sell.partials.all_shipment_view_modal')
@stop

@section('javascript')
@include('sell.partials.all_shipment_schedule_script')

	<script src="{{ asset('js/pos.js?v=' . $asset_v) }}"></script>
	<script src="{{ asset('js/product.js?v=' . $asset_v) }}"></script>
	<script src="{{ asset('js/opening_stock.js?v=' . $asset_v) }}"></script>

	<!-- Call restaurant module if defined -->
    @if(in_array('tables' ,$enabled_modules) || in_array('modifiers' ,$enabled_modules) || in_array('service_staff' ,$enabled_modules))
    	<script src="{{ asset('js/restaurant.js?v=' . $asset_v) }}"></script>
    @endif
    <script type="text/javascript">
		function sale_partial_product_modal_show() {
			$('#sale_partial_product_modal').modal('show');
		}
		function set_schedule_data() {
			var val = $('#shipment_number').val();
			var product_name = document.getElementsByClassName('product_row');
			var product_ids = document.getElementsByClassName('product_id');
			for (var i = 0; i < val; i++) {
			// 	var month = today.getMonth()+1;
			// 	today.setDate(today.getDate()+1);
			// 	qty = rounded(tot,val,i);
			// 	tot_rounded_qty += qty;
			// 	if (val == i+1) {
			// 		if (tot > tot_rounded_qty) {
			// 			qty += tot-tot_rounded_qty;
			// 		}else if(tot < tot_rounded_qty){
			// 			qty = 0;
			// 		}
			// 	}

			// 	var clonedDiv = $('#vehicle_list_none').clone();
			// 	// clonedDiv.insertBefore("#tool-placeholder");
			// 	// console.log(clonedDiv);



				
			// 	var myClone = $("#vehicle_list_none").clone();

			// 	// myClone.find("span").remove();

			// 	// $("div").append(myClone);

			// 	var newRowContent = "<tr class=\"product_shipment\">"+
			// 			"<td>"+ "<select class=\"form-control mousetrap valid select2  multiple_shipments\" name=\"shipment[" + i + "][product_id][]\" id=\"product-"+ i +"\" multiple>" + "</select>"+"</td>"+
			// 			"<td><input type=\"number\" class=\"form-control mousetrap input_quantity valid\" name=\"shipment[" + i + "][quantity]\" id=\"quantity" + i + "\" value=\""+ qty +"\" min=\"0\"></td>"+
			// 			// "<td>"+clonedDiv+"</td>"+
			// 			// "<td>"+myClone+"</td>"+
			// 			"<td><input type=\"text\" class=\"form-control dob-date-picker\" name=\"shipment[" + i + "][shipment_date]\" id=\"purchase_price" + i + "\" value=\""+ month+"/"+ today.getDate() +"/"+today.getFullYear()+"\"></td>"+
			// 			"</tr>";
			// 	$(newRowContent).appendTo($("#shipment_table"));

			// 	// myClone.find("select").select2();

			// 	// clonedDiv.addClass('vehicle_dropdown');
			// 	// clonedDiv.attr('name', 'vehicle[' + i + '][vehicle_id]');
				$('.vehicle_dropdown').select2({'width' : '100%'});

					
				var data = [];
				for (var j = 0; j < product_name.length; j++) {
					var firstCol = product_name[j].innerText.split('\n');
					data.push({
						name: firstCol[0],
						sku: product_ids[j].value
					})
				}
				$('.dob-date-picker').datepicker({
					autoclose: true,
					startDate: 'today',
				});
				var dropdown = document.getElementById("product-"+i+"");
				for (let k = 0; k < data.length; k++) {
					var opt = document.createElement("option");
					opt.text = data[k].name;
					opt.value = data[k].sku;
					if (k == 0) {
						opt.selected = true;
					}
					dropdown.options.add(opt);
				}
				$("#product-"+ i).select2({
					width : "100%"
				});
			} 
		}
    	$(document).ready( function() {

    		$('#status').change(function(){
    			if ($(this).val() == 'final') {
    				$('#payment_rows_div').removeClass('hide');
    			} else {
    				$('#payment_rows_div').addClass('hide');
    			}
    		});
    		$('.paid_on').datetimepicker({
                format: moment_date_format + ' ' + moment_time_format,
                ignoreReadonly: true,
            });

            $('#shipping_documents').fileinput({
		        showUpload: false,
		        showPreview: false,
		        browseLabel: LANG.file_browse_label,
		        removeLabel: LANG.remove,
		    });

		    $(document).on('change', '#prefer_payment_method', function(e) {
			    var default_accounts = $('select#select_location_id').length ? 
			                $('select#select_location_id')
			                .find(':selected')
			                .data('default_payment_accounts') : $('#location_id').data('default_payment_accounts');
			    var payment_type = $(this).val();
			    if (payment_type) {
			        var default_account = default_accounts && default_accounts[payment_type]['account'] ? 
			            default_accounts[payment_type]['account'] : '';
			        var account_dropdown = $('select#prefer_payment_account');
			        if (account_dropdown.length && default_accounts) {
			            account_dropdown.val(default_account);
			            account_dropdown.change();
			        }
			    }
			});

		    function setPreferredPaymentMethodDropdown() {
			    var payment_settings = $('#location_id').data('default_payment_accounts');
			    payment_settings = payment_settings ? payment_settings : [];
			    enabled_payment_types = [];
			    for (var key in payment_settings) {
			        if (payment_settings[key] && payment_settings[key]['is_enabled']) {
			            enabled_payment_types.push(key);
			        }
			    }
			    if (enabled_payment_types.length) {
			        $("#prefer_payment_method > option").each(function() {
		                if (enabled_payment_types.indexOf($(this).val()) != -1) {
		                    $(this).removeClass('hide');
		                } else {
		                    $(this).addClass('hide');
		                }
			        });
			    }
			}
			
			setPreferredPaymentMethodDropdown();

			$('#is_export').on('change', function () {
	            if ($(this).is(':checked')) {
	                $('div.export_div').show();
	            } else {
	                $('div.export_div').hide();
	            }
	        });
			$('.dob-date-picker').datepicker({
				autoclose: true,
				startDate: 'today',
			});
			
    		// $(document).on('input change','#shipment_number',function(){
				
			// 	var today = new Date();
			// 	var tot_rounded_qty = 0;
			// 	var qty = 0;
			// 	var val = $(this).val();
			// 	var tot  = parseFloat(document.getElementById('total_quantity').innerText.replace(/,/g, ''));
				
			// 	var vehicle_id = document.getElementById('vehicle_id').value;
			// 	if (!vehicle_id) {
			// 		return false;
			// 	}
			// 	$("#shipment_table tbody").html('');
			// 	$.ajax({
			// 		type:'get',
			// 		url:'{{ url("get-shipment-schedule") }}'+'/'+tot+'/'+val+'/'+vehicle_id,
			// 		async :false,
			// 		beforeSend: function () {
			// 			$("body").css("cursor", "wait");
			// 		},
			// 		success: function (result) {
			// 			if(result.success){
			// 				$("#shipment_table").append(result.html);
			// 				if (result.is_new_qty == 1) {
			// 					$('#shipment_number').val(result.new_qty);
			// 					val = result.new_qty;
			// 				}
			// 			} else {
			// 				toastr.error(result.msg);
			// 			}
			// 		},
			// 		complete: function (data) {
			// 			$("body").css("cursor", "default");
			// 		}
			// 	});
			// 	set_schedule_data();
    		// });
			function rounded(tot,num,i) {
				if(tot%num == 0){
					return tot/num;
				}else{
					if (i%2 == 1) {
						return Math.ceil(tot/num);
					}else{
						return Math.floor(tot/num);
					}
				}
			}
			$('#shipment_number').trigger("change");

    	});
		// $(document).on('input','#distance_km',function () {
		// 	var distance = $(this).val();
		// 	$.ajax({
		// 		type:'get',
		// 		url:'{{ url("shipment-charge/get-charge-for-distance") }}'+'/'+distance,
		// 		async :true,
		// 		beforeSend: function () {
		// 			$("body").css("cursor", "progress");
		// 		},
		// 		success: function (result) {
		// 			if(result.success){
		// 				$('#shipping_charges').val(result.cost).trigger("change");
		// 			} else {
		// 				toastr.error(result.msg);
		// 			}
		// 		},
		// 		complete: function (data) {
		// 			$("body").css("cursor", "default");
		// 		}
		// 	});
		// 	$('#shipping_charges').trigger("change");
		// })

		$(document).on('click','.reschedule',function () {
			var the = $(this);
			var vehicle_id = $('#vehicle_id').find(':selected').val();
			var tot  = parseFloat(document.getElementById('total_quantity').innerText.replace(/,/g, ''));
			var shipment_qty  = $('#shipment_number').val();

			if (!vehicle_id) {
				toastr.error('Select vehicle');
				return false;
			}
			$.ajax({
				type:'get',
				url:'{{ url("get-schedule-by-vehicle") }}'+'/'+tot+'/'+shipment_qty+'/'+vehicle_id,
				dataType: 'json',
				async :false,
				beforeSend: function () {
					$("body").css("cursor", "wait");
				},
				success: function (result) {
					if(result.success){
						$("#shipment_table > tbody").html(result.html);
						if (result.is_new_qty == 1) {
							$('#shipment_number').val(result.new_qty);
						}
						if (result.is_fraction_qty == 1) {
							sale_partial_product_modal_show();
						}
						set_schedule_data();
					} else {
						if (result.msg) {
							toastr.error(result.msg);
						}
					}
				},
				complete: function (data) {
					$("body").css("cursor", "default");
				}
			});
		})
		$(document).on('change','.vehicle_dropdown, .dob-date-picker, .per-shipment-qty',function () {
			var the = $(this);
			var qty = the.closest('tr').find('.per-shipment-qty').val();
			var date = the.closest('tr').find('.dob-date-picker').val();
			var vehicle_id = the.closest('tr').find('.vehicle_dropdown').find(':selected').val();
			date = moment(date).format('YYYY-MM-DD');
			$.ajax({
				type:'get',
				url:'{{ url("get-partial-shipment-schedule") }}'+'/'+qty+'/'+date+'/'+vehicle_id,
				async :false,
				beforeSend: function () {
					$("body").css("cursor", "wait");
				},
				success: function (result) {
					if(result.success){
						$("#shipment_table").append(result.html);
						if (result.is_new_qty == 1) {
							$('#shipment_number').val(result.new_qty);
							val = result.new_qty;
						}
					} else {
						if (result.msg) {
							toastr.error(result.msg);
						}
					}
				},
				complete: function (data) {
					$("body").css("cursor", "default");
				}
			});
		})
		$(document).on('change','#vehicle_type',function () {
			var the = $(this);

			var tot  = parseFloat(document.getElementById('total_quantity').innerText.replace(/,/g, ''));
			var shipment_qty  = $('#shipment_number').val();

			var vehicle_type = the.find(':selected').val();
			if (!vehicle_type) {
				toastr.error('Select vehicle type');
				return false;
			}
			$.ajax({
				type:'get',
				url:'{{ url("get-schedule-by-type") }}'+'/'+vehicle_type+'/'+tot+'/'+shipment_qty,
				dataType: 'json',
				async :false,
				beforeSend: function () {
					$("body").css("cursor", "wait");
				},
				success: function (result) {
					if(result.success){
						$("#vehicle_id").html(result.vehicle_list);
						$("#distance_km").html(result.distances.html);
						$("#shipping_charges").val(0);
						$("#shipment_table > tbody").html(result.html);
						if (result.is_new_qty == 1) {
							$('#shipment_number').val(result.new_qty);
						}
						if (result.is_fraction_qty == 1) {
							sale_partial_product_modal_show();
						}
						set_schedule_data();
					} else {
						if (result.msg) {
							toastr.error(result.msg);
						}
					}
				},
				complete: function (data) {
					$("body").css("cursor", "default");
				}
			});
		})
		$(document).on('change','#vehicle_id',function () {
			var the = $(this);
			var vehicle_id = the.find(':selected').val();
			var tot  = parseFloat(document.getElementById('total_quantity').innerText.replace(/,/g, ''));
			var shipment_qty  = $('#shipment_number').val();

			if (!vehicle_id) {
				toastr.error('Select vehicle');
				return false;
			}
			$.ajax({
				type:'get',
				url:'{{ url("get-schedule-by-vehicle") }}'+'/'+tot+'/'+shipment_qty+'/'+vehicle_id,
				dataType: 'json',
				async :false,
				beforeSend: function () {
					$("body").css("cursor", "wait");
				},
				success: function (result) {
					if(result.success){
						$("#distance_km").html(result.distances.html);
						$("#shipping_charges").val(0);
						$("#shipment_table > tbody").html(result.html);
						if (result.is_new_qty == 1) {
							$('#shipment_number').val(result.new_qty);
						}
						if (result.is_fraction_qty == 1) {
							sale_partial_product_modal_show();
						}
						set_schedule_data();
					} else {
						if (result.msg) {
							toastr.error(result.msg);
						}
					}
				},
				complete: function (data) {
					$("body").css("cursor", "default");
				}
			});
		})
		$(document).on('change','#distance_km',function () {
			var distance = $(this).val();
			$.ajax({
				type:'get',
				url:'{{ url("shipment-charge/get-charge-for-distance") }}'+'/'+distance,
				dataType: 'json',
				async :false,
				beforeSend: function () {
					$("body").css("cursor", "wait");
				},
				success: function (result) {
					if(result.success){
						$("#shipping_charges").val(result.cost);
					} else {
						if (result.msg) {
							$('#shipping_charges').val(0.00);
							toastr.error(result.msg);
						}
					}
					$('#shipping_charges').trigger('change');
				},
				complete: function (data) {
					$("body").css("cursor", "default");
				}
			});
		})
		// $(document).on('change','#distance_km',function () {
		// 	var the = $(this);
		// 	var charge = the.find(':selected').data('charge');
		// 	if (!charge) {
		// 		toastr.error('Select distance');
		// 		$('#shipping_charges').val(0.00);
		// 		return false;
		// 	}
		// 	$('#shipping_charges').val(charge);
		// })
		$(document).on('input','.cost_per_brick_calc, .pos_quantity',function () {

			var tot  = parseFloat(document.getElementById('total_quantity').innerText.replace(/,/g, ''));
			var subtotal = 0;
			$('.cost_per_brick_calc').each(function(i,row) {
				var quantity = parseFloat($(row).val());
				subtotal += quantity;
			});
			$(".cost_per_brick").text((subtotal/tot).toFixed(2));
		})
		$(document).on('click','.show-vehicle-schedule',function(){
			// $.ajax({
			// 	type:'get',
			// 	url:'{{ url("show-vehicle-schedule") }}',
			// 	dataType: 'json',
			// 	async :false,
			// 	beforeSend: function () {
			// 		$("body").css("cursor", "wait");
			// 	},
			// 	success: function (result) {
			// 		if(result.success){
			// 			$("#all_shipment_view_modal .modal-body").html(result.html);
			// 			$("#all_shipment_view_modal .modal-body").append(result.script);
			// 		} else {
			// 			if (result.msg) {
			// 				toastr.error(result.msg);
			// 			}
			// 		}
			// 	},
			// 	complete: function (data) {
			// 		$("body").css("cursor", "default");
			// 	}
			// });
		})
    </script>
@endsection
