<!-- business information here -->
<style>
	.table-classic { margin-bottom: 0px; }
	.table-classic th{ background-color: #C0C0C0;color: #000000;font-weight: 600;font-style: italic;padding-top: 3px !important;padding-bottom: 3px !important; }
	.table-classic thead{ border: 1px solid #000000 !important; }
	.table-classic tbody{ border: 1px solid #000000 !important; }
	.table-classic > tfoot > tr > td { font-size: 10px !important; }
	.table-classic thead tr th { font-size: 11px !important;padding: 2px 5px !important;border: none }
	.table-classic tbody tr td { font-size: 9px !important;padding: 2px 5px !important;border: none }
	.table-classic td { border: none !important}
	.table-classic-subtotal { font-size: 10px !important; }
	.footer { position: fixed;bottom: 30px;right: 0;width: 100%; }
	.section_print_section{height:250mm;}
	.dashed_line {margin:5px 0;height:1px;background:repeating-linear-gradient(to right,#000 0,#000 20px,transparent 20px,transparent 24px) !important/*10px red then 2px transparent -> repeat this!*/;width: 140px;margin: auto;margin-bottom: 3px;}
</style>
<style type="text/css" media="print">
	@media print {
		@page {
			/* height: 720pt; */
			/* size: 7in 9.25in; */
			/* margin-left: 0.5in;
			margin-right: 0.5in;
			margin-top: 0;
			margin-bottom: 0; */
		}
	}
	@media print {
		.table-classic th{ background-color: #C0C0C0 !important;color: #000000;font-weight: 600;font-style: italic; }
		.table-classic thead th { font-size: 9px !important; }
		.table-classic tbody td { font-size: 9px !important; }
	}
</style>
<div class="section_print_section">
	<div class="row" style="margin-top: 0px">

		<!-- Logo -->
		@if(!empty($receipt_details->logo))
		<div class="col-xs-6">
			<img style="height: auto; width: 75%;float: left;" src="{{$receipt_details->logo}}" class="img img-responsive center-block">
		</div>
		@endif

		<!-- Header text -->
		{{-- @if(!empty($receipt_details->header_text))
			<div class="col-xs-12">
				{!! $receipt_details->header_text !!}
			</div>
		@endif --}}
		<div class="col-xs-3 text-center">
		</div>
		<!-- business information here -->
		<div class="col-xs-3 float-right">
			{{-- <h2 class="text-center">
				<!-- Shop & Location Name  -->
				@if(!empty($receipt_details->display_name))
					{{$receipt_details->display_name}}
				@endif
			</h2> --}}

			<!-- Address -->
			<p class="text-left" style="padding-top: 20px;font-size: 10px;">
			@if(!empty($receipt_details->landmark))
				{!! $receipt_details->landmark !!}
			@endif
			@if(!empty($receipt_details->state))
				<br>{!! $receipt_details->state !!}
			@endif
			@if(!empty($receipt_details->city))
				<br>{!! $receipt_details->city !!}
			@endif
			@if(!empty($receipt_details->zip_code))
				{!! $receipt_details->zip_code !!}
			@endif
			@if(!empty($receipt_details->country))
				<br>{!! $receipt_details->country !!}
			@endif
			@if(!empty($receipt_details->contact))
				<br/>{!! $receipt_details->contact !!}
			@endif	
			@if(!empty($receipt_details->contact) && !empty($receipt_details->website))
				, 
			@endif
			@if(!empty($receipt_details->website))
				{{ $receipt_details->website }}
			@endif
			@if(!empty($receipt_details->location_custom_fields))
				<br>{{ $receipt_details->location_custom_fields }}
			@endif
			</p>
			<p>
			@if(!empty($receipt_details->sub_heading_line1))
				{{ $receipt_details->sub_heading_line1 }}
			@endif
			@if(!empty($receipt_details->sub_heading_line2))
				<br>{{ $receipt_details->sub_heading_line2 }}
			@endif
			@if(!empty($receipt_details->sub_heading_line3))
				<br>{{ $receipt_details->sub_heading_line3 }}
			@endif
			@if(!empty($receipt_details->sub_heading_line4))
				<br>{{ $receipt_details->sub_heading_line4 }}
			@endif		
			@if(!empty($receipt_details->sub_heading_line5))
				<br>{{ $receipt_details->sub_heading_line5 }}
			@endif
			</p>
			<p>
			@if(!empty($receipt_details->tax_info1))
				<b>{{ $receipt_details->tax_label1 }}</b> {{ $receipt_details->tax_info1 }}
			@endif

			@if(!empty($receipt_details->tax_info2))
				<b>{{ $receipt_details->tax_label2 }}</b> {{ $receipt_details->tax_info2 }}
			@endif
			</p>

			

			<!-- Invoice  number, Date  -->
		</div>
	</div>
	<div class="row">
		{{-- <div class="col-xs-1"></div> --}}
		<div class="col-xs-5">
			<h5 class="text-left">
				<strong><i>CHALLAN TO</i></strong>
			</h5>
			<p style="width: 100% !important;font-size: 10px;;margin-top: 15px;" class="word-wrap">
				{{-- <span class="text-left word-wrap">				 --}}
					@if(!empty($receipt_details->client_id_label))
						
						<b>{{ $receipt_details->client_id_label }}</b> : {{ $receipt_details->client_id }}
					@endif
					@if(!empty($receipt_details->types_of_service))
						<br/>
						<span class="text-left">
							<strong>{!! $receipt_details->types_of_service_label !!}:</strong>
							{{$receipt_details->types_of_service}}
							<!-- Waiter info -->
							@if(!empty($receipt_details->types_of_service_custom_fields))
								@foreach($receipt_details->types_of_service_custom_fields as $key => $value)
									<br><strong>{{$key}}: </strong> {{$value}}
								@endforeach
							@endif
						</span>
					@endif
		
					<!-- Table information-->
					@if(!empty($receipt_details->table_label) || !empty($receipt_details->table))
						<br/>
						<span class="text-left">
							@if(!empty($receipt_details->table_label))
								<b>{!! $receipt_details->table_label !!}</b>
							@endif
							{{$receipt_details->table}}
		
							<!-- Waiter info -->
						</span>
					@endif
		
					<!-- customer info -->
					@if(!empty($receipt_details->customer_name))
						<br/>
						{!! $receipt_details->customer_name !!}
					@endif				
					@if(!empty($receipt_details->customer_mobile))
						<br/>
						{!! $receipt_details->customer_mobile !!}
					@endif				
					@if(!empty($receipt_details->shipping_address))
						<br/>
						{!! $receipt_details->shipping_address !!} <br>
					@endif				
					{{-- @if(!empty($receipt_details->customer_tax_label))
						<br/>
						<b>{{ $receipt_details->customer_tax_label }}</b> {{ $receipt_details->customer_tax_number }}
					@endif --}}
					@if(!empty($receipt_details->customer_custom_fields))
						<br/>{!! $receipt_details->customer_custom_fields !!}
					@endif
					@if(!empty($receipt_details->sales_person_label))
						<br/>
						<b>{{ $receipt_details->sales_person_label }}</b> {{ $receipt_details->sales_person }}
					@endif
					@if(!empty($receipt_details->commission_agent_label))
						<br/>
						<strong>{{ $receipt_details->commission_agent_label }}</strong> {{ $receipt_details->commission_agent }}
					@endif
					@if(!empty($receipt_details->customer_rp_label))
						<br/>
						<strong>{{ $receipt_details->customer_rp_label }}</strong> {{ $receipt_details->customer_total_rp }}
					@endif
				{{-- </span> --}}
		
				<span class="pull-right text-left">
		
					@if(!empty($receipt_details->due_date_label))
					<br><b>{{$receipt_details->due_date_label}}</b> {{$receipt_details->due_date ?? ''}}
					@endif
		
					@if(!empty($receipt_details->brand_label) || !empty($receipt_details->repair_brand))
						<br>
						@if(!empty($receipt_details->brand_label))
							<b>{!! $receipt_details->brand_label !!}</b>
						@endif
						{{$receipt_details->repair_brand}}
					@endif
		
		
					@if(!empty($receipt_details->device_label) || !empty($receipt_details->repair_device))
						<br>
						@if(!empty($receipt_details->device_label))
							<b>{!! $receipt_details->device_label !!}</b>
						@endif
						{{$receipt_details->repair_device}}
					@endif
		
					@if(!empty($receipt_details->model_no_label) || !empty($receipt_details->repair_model_no))
						<br>
						@if(!empty($receipt_details->model_no_label))
							<b>{!! $receipt_details->model_no_label !!}</b>
						@endif
						{{$receipt_details->repair_model_no}}
					@endif
		
					@if(!empty($receipt_details->serial_no_label) || !empty($receipt_details->repair_serial_no))
						<br>
						@if(!empty($receipt_details->serial_no_label))
							<b>{!! $receipt_details->serial_no_label !!}</b>
						@endif
						{{$receipt_details->repair_serial_no}}<br>
					@endif
					@if(!empty($receipt_details->repair_status_label) || !empty($receipt_details->repair_status))
						@if(!empty($receipt_details->repair_status_label))
							<b>{!! $receipt_details->repair_status_label !!}</b>
						@endif
						{{$receipt_details->repair_status}}<br>
					@endif
					
					@if(!empty($receipt_details->repair_warranty_label) || !empty($receipt_details->repair_warranty))
						@if(!empty($receipt_details->repair_warranty_label))
							<b>{!! $receipt_details->repair_warranty_label !!}</b>
						@endif
						{{$receipt_details->repair_warranty}}
						<br>
					@endif
					
					<!-- Waiter info -->
					@if(!empty($receipt_details->service_staff_label) || !empty($receipt_details->service_staff))
						<br/>
						@if(!empty($receipt_details->service_staff_label))
							<b>{!! $receipt_details->service_staff_label !!}</b>
						@endif
						{{$receipt_details->service_staff}}
					@endif
					@if(!empty($receipt_details->shipping_custom_field_1_label))
						<br><strong>{!!$receipt_details->shipping_custom_field_1_label!!} :</strong> {!!$receipt_details->shipping_custom_field_1_value ?? ''!!}
					@endif
		
					@if(!empty($receipt_details->shipping_custom_field_2_label))
						<br><strong>{!!$receipt_details->shipping_custom_field_2_label!!}:</strong> {!!$receipt_details->shipping_custom_field_2_value ?? ''!!}
					@endif
		
					@if(!empty($receipt_details->shipping_custom_field_3_label))
						<br><strong>{!!$receipt_details->shipping_custom_field_3_label!!}:</strong> {!!$receipt_details->shipping_custom_field_3_value ?? ''!!}
					@endif
		
					@if(!empty($receipt_details->shipping_custom_field_4_label))
						<br><strong>{!!$receipt_details->shipping_custom_field_4_label!!}:</strong> {!!$receipt_details->shipping_custom_field_4_value ?? ''!!}
					@endif
		
					@if(!empty($receipt_details->shipping_custom_field_5_label))
						<br><strong>{!!$receipt_details->shipping_custom_field_2_label!!}:</strong> {!!$receipt_details->shipping_custom_field_5_value ?? ''!!}
					@endif
					{{-- sale order --}}
					@if(!empty($receipt_details->sale_orders_invoice_no))
						<br>
						<strong>@lang('restaurant.order_no'):</strong> {!!$receipt_details->sale_orders_invoice_no ?? ''!!}
					@endif
		
					@if(!empty($receipt_details->sale_orders_invoice_date))
						<br>
						<strong>@lang('lang_v1.order_dates'):</strong> {!!$receipt_details->sale_orders_invoice_date ?? ''!!}
					@endif
				</span>
			</p>
		</div>
		<div class="col-xs-4" style="line-height: 1.1;">
			<h5 class="text-left">
				<strong>CHALLAN</strong>
			</h5>
			<span style="font-size: 10px">
				<i>
					<b>CHALLAN NO : </b>
				</i>
				{{$receipt_details->invoice_no}}
			</span>
			<br>
			<span style="font-size: 10px">
				<i>
					<b>{{$receipt_details->date_label}} : </b> 
				</i>
				{{ $receipt_details->invoice_date }}
			</span>
			<br>
			<span style="font-size: 12px">
				<i>
					<b>Sold By : </b> 
				</i>
				{{ $receipt_details->employee_name }}
			</span>
			<br>
			<span style="font-size: 12px">
				<i>
					<b>Invoice Type : </b> 
				</i>
				{{ $receipt_details->invoice_type }}
			</span>
		</div>
		{{-- <div class="col-xs-1"></div> --}}
		<div class="col-xs-3 float-right">
			<h5 class="text-left">
				<strong><i>SHIP TO</i></strong>
			</h5>
			<p style="font-size: 10px;">
				{{ $receipt_details->shipping_address }}
			</p>
		</div>
	</div>

	<div class="row">
		@includeIf('sale_pos.receipts.partial.common_repair_invoice')
	</div>
	<br/>

	<div class="row">
		<div class="col-xs-5">
			<p style="width: 100% !important;font-size: 10px;" class="word-wrap">
				<span class="text-left word-wrap">	
					<b>PO No </b> : {{ $receipt_details->po_no }}
				</span>
			</p>
		</div>
		<div class="col-xs-4">
			<p style="width: 100% !important;font-size: 10px;" class="word-wrap">
				<span class="text-left word-wrap">	
					<b>PO Date </b> : {{ $receipt_details->po_date ? $receipt_details->po_date : $receipt_details->po_date }}
				</span>
			</p>
		</div>
	</div>
	<div class="row">
		<div class="col-xs-12">
			@php
				$p_width = 45;
			@endphp
			<table class="table table-responsive table-classic">
				<thead style="">
					<tr>
						<th class="text-left" style="width: 1%">{{ $receipt_details->table_sn_no_label }}</th>
						<th class="text-left" style="width: 1%">{{ $receipt_details->table_code }}</th>
						<th class="text-left" style="width: {{$p_width}}%">{{$receipt_details->table_product_label }}</th>
						<th class="text-left" style="width: 15%">{{ $receipt_details->table_item_size }}</th>
						<th class="text-left" style="width: 5%">{{ $receipt_details->table_pack }}</th>
						<th class="text-center" style="width: 5%">{{$receipt_details->table_qty_label}}</th>
						<th class="text-left" style="width: 15%">{{$receipt_details->table_lot_umber }}</th>
						<th class="text-left" style="width: 15%">Expiry Date</th>
					</tr>
				</thead>
				<tbody>
					<?php 
					// dd($receipt_details);	
					?>
					@forelse($receipt_details->lines as $line)
						@if (!isset($line['offer_id']))
						<tr>
							<td class="text-left">{{ $loop->index+1 }}</td>
							<td class="text-left">{{ $line['sku'] }}</td>						
							<td class="text-left">
								{{$line['name']}} {{$line['product_variation']}} {{$line['variation']}} 
							
								@if(!empty($line['product_custom_fields'])), {{$line['product_custom_fields']}} @endif
								@if(!empty($line['sell_line_note']))
								<br>
								<small>
									{{$line['sell_line_note']}}
								</small>
								@endif 
								{{-- @if(!empty($line['lot_number']))<br> {{$line['lot_number_label']}}:  {{$line['lot_number']}} @endif 
								@if(!empty($line['product_expiry'])), {{$line['product_expiry_label']}}:  {{$line['product_expiry']}} @endif --}}

								@if(!empty($line['warranty_name'])) <br><small>{{$line['warranty_name']}} </small>@endif @if(!empty($line['warranty_exp_date'])) <small>- {{@format_date($line['warranty_exp_date'])}} </small>@endif
								@if(!empty($line['warranty_description'])) <small> {{$line['warranty_description'] ?? ''}}</small>@endif
							</td>
							<td class="text-left">{{ $line['item_size'] }}</td>
							<td class="text-left">{{ $line['pack'] }}</td>
							<td class="text-center">
								{{-- {{$line['quantity']}}  --}}
								@foreach ($line['lot_array_list']['quantity'] ?? [] as $lot_no)
									{{ $lot_no }}<br>
								@endforeach
							</td>
							<td class="text-left">
								@foreach ($line['lot_array_list']['lot_number'] ?? [] as $lot_no)
									{{ $lot_no }}<br>
								@endforeach
							</td>
							<td class="text-left">
								@foreach ($line['lot_array_list']['exp_date'] ?? [] as $exp_date)
									{{ $exp_date }}<br>
								@endforeach
							</td>
						</tr>
						@endif
						@if(!empty($line['modifiers']))
							@foreach($line['modifiers'] as $modifier)
								<tr>
									<td>
										{{$modifier['name']}} {{$modifier['variation']}} 
										@if(!empty($modifier['sub_sku'])), {{$modifier['sub_sku']}} @endif @if(!empty($modifier['cat_code'])), {{$modifier['cat_code']}}@endif
										@if(!empty($modifier['sell_line_note']))({{$modifier['sell_line_note']}}) @endif 
									</td>
									<td class="text-right">{{$modifier['quantity']}} {{$modifier['units']}} </td>
									<td class="text-right">{{$modifier['unit_price_inc_tax']}}</td>
									@if(!empty($receipt_details->item_discount_label))
										<td class="text-right">0.00</td>
									@endif
									<td class="text-right">{{$modifier['line_total']}}</td>
								</tr>
							@endforeach
						@endif
					@empty
						<tr>
							@if(isset($is_show_vat) && $is_show_vat == 1)
							<td colspan="4">&nbsp;</td>
							@else
							<td colspan="3">&nbsp;</td>
							@endif
						</tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</div>
	@if (isset($receipt_details->offer_id))

	<div class="row">
		<div class="col-xs-12">
			<h5 class="text-left">
				<strong>Offer Products</strong>
			</h5>
		</div>
	</div>
	<div class="row">
		<div class="col-xs-12">
			@php
				$p_width = 45;
			@endphp
			<table class="table table-responsive table-classic">
				<thead style="">
					<tr>
						<th class="text-left" style="width: 1%">{{ $receipt_details->table_sn_no_label }}</th>
						<th class="text-left" style="width: 1%">{{ $receipt_details->table_code }}</th>
						<th class="text-left" style="width: {{$p_width}}%">{{$receipt_details->table_product_label }}</th>
						<th class="text-left" style="width: 15%">{{ $receipt_details->table_item_size }}</th>
						<th class="text-left" style="width: 5%">{{ $receipt_details->table_pack }}</th>
						<th class="text-center" style="width: 5%">{{$receipt_details->table_qty_label}}</th>
						<th class="text-left" style="width: 15%">{{$receipt_details->table_lot_umber }}</th>
						<th class="text-left" style="width: 15%">Expiry Date</th>
					</tr>
				</thead>
				<tbody>
					<?php 
					// dd($receipt_details);	
					?>
					@forelse($receipt_details->lines as $line)
						<?php $i = 0; ?>
						@if (isset($line['offer_id']))
						<tr>
							<td class="text-left">{{ ++$i }}</td>
							<td class="text-left">{{ $line['sku'] }}</td>						
							<td class="text-left">
								{{$line['name']}} {{$line['product_variation']}} {{$line['variation']}} 
							
								@if(!empty($line['product_custom_fields'])), {{$line['product_custom_fields']}} @endif
								@if(!empty($line['sell_line_note']))
								<br>
								<small>
									{{$line['sell_line_note']}}
								</small>
								@endif 
								{{-- @if(!empty($line['lot_number']))<br> {{$line['lot_number_label']}}:  {{$line['lot_number']}} @endif 
								@if(!empty($line['product_expiry'])), {{$line['product_expiry_label']}}:  {{$line['product_expiry']}} @endif --}}

								@if(!empty($line['warranty_name'])) <br><small>{{$line['warranty_name']}} </small>@endif @if(!empty($line['warranty_exp_date'])) <small>- {{@format_date($line['warranty_exp_date'])}} </small>@endif
								@if(!empty($line['warranty_description'])) <small> {{$line['warranty_description'] ?? ''}}</small>@endif
							</td>
							<td class="text-left">{{ $line['item_size'] }}</td>
							<td class="text-left">{{ $line['pack'] }}</td>
							<td class="text-center">
								{{-- {{$line['quantity']}}  --}}
								@foreach ($line['lot_array_list']['quantity'] ?? [] as $lot_no)
									{{ $lot_no }}<br>
								@endforeach
							</td>
							<td class="text-left">
								@foreach ($line['lot_array_list']['lot_number'] ?? [] as $lot_no)
									{{ $lot_no }}<br>
								@endforeach
							</td>
							<td class="text-left">
								@foreach ($line['lot_array_list']['exp_date'] ?? [] as $exp_date)
									{{ $exp_date }}<br>
								@endforeach
							</td>
						</tr>
						@endif
						@if(!empty($line['modifiers']))
							@foreach($line['modifiers'] as $modifier)
								<tr>
									<td>
										{{$modifier['name']}} {{$modifier['variation']}} 
										@if(!empty($modifier['sub_sku'])), {{$modifier['sub_sku']}} @endif @if(!empty($modifier['cat_code'])), {{$modifier['cat_code']}}@endif
										@if(!empty($modifier['sell_line_note']))({{$modifier['sell_line_note']}}) @endif 
									</td>
									<td class="text-right">{{$modifier['quantity']}} {{$modifier['units']}} </td>
									<td class="text-right">{{$modifier['unit_price_inc_tax']}}</td>
									@if(!empty($receipt_details->item_discount_label))
										<td class="text-right">0.00</td>
									@endif
									<td class="text-right">{{$modifier['line_total']}}</td>
								</tr>
							@endforeach
						@endif
					@empty
						<tr>
							@if(isset($is_show_vat) && $is_show_vat == 1)
							<td colspan="4">&nbsp;</td>
							@else
							<td colspan="3">&nbsp;</td>
							@endif
						</tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</div>
	@endif
	<div class="row">
		<div class="col-xs-12"><hr/></div>
	</div>
	<div class="footer">
		<div class="row">
			<div class="col-xs-4 text-center">
				<p>
					<div class="dashed_line">
					</div>
					<i style="font-size: 11px">Prepared By</i>
				</p>
			</div>
			<div class="col-xs-4 text-center" style="margin-top: 15px;">
				<p>
					<b><i style="font-size: 11px;">Thank you</i></b>
				</p>
			</div>
			<div class="col-xs-4 text-center">
				<p>
					<div class="dashed_line">
					</div>
					<i style="font-size: 11px">Received By</i>
				</p>
			</div>
		</div>
	</div>
</div>
