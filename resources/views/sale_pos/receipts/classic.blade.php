<!-- business information here -->
<style>
	.table-classic { margin-bottom: 0px; }
	.table-classic th{ background-color: #C0C0C0;color: #000000;font-weight: 600;font-style: italic;padding-top: 3px !important;padding-bottom: 3px !important; }
	.table-classic tbody tr{ border: 1px solid #cacaca !important; }
	.table-classic thead{ border: 1px solid #000000 !important; }
	.table-classic tbody{ border: 1px solid #000000 !important; }
	.table-classic > tfoot > tr > td { font-size: 10px !important;padding-top: 0px }
	.table-classic thead tr th { font-size: 12px !important;padding: 2px 5px !important;border: none }
	.table-classic tbody tr td { font-size: 12px !important;padding: 2px 5px !important;border: none }
	.table-classic tfoot tr td { font-size: 12px !important;padding: 2px 5px !important;border: none }
	.table-classic td { border: 1px solid #cacaca !important}
	.table-classic-subtotal { font-size: 12px !important; }
	/* .footer { position: absolute;bottom: 0px;right: 0;width: 100%; } */
	.section_print_section{height:250mm;}
	.dashed_line {margin:5px 0;height:1px;background:repeating-linear-gradient(to right,#000 0,#000 20px,transparent 20px,transparent 24px) !important/*10px red then 2px transparent -> repeat this!*/;width: 140px;margin: auto;margin-bottom: 3px;}
	.section_height {height: 220mm;}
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
		/* .table-classic th{ background-color: #C0C0C0 !important;color: #000000;font-weight: 600;font-style: italic; } */
		.table-classic th{ background-color: #C0C0C0 !important;color: #000000;font-weight: 600;font-style: italic; }
		.table-classic td {  border-width: 1px;border-color: #cacaca !important}
		.table-classic thead th { font-size: 12px !important; }
		.table-classic tbody td { font-size: 12px !important; }
	}
</style>
<div class="section_print_section">
	<div class="section_height">
		<div class="row" style="margin-top: 0px">
			<!-- Logo -->
			@if(!empty($receipt_details->logo))
			<div class="col-xs-6">
				<img style="height: 75%; width: 75%;float: left;" src="{{$receipt_details->logo}}" class="img img-responsive center-block">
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
				<p class="text-left" style="padding-top: 20px;font-size: 12px;">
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
		{{-- @if (isset($receipt_details->pay_term_type) && isset($receipt_details->pay_term_number) && isset($receipt_details->pay_term_type))
			<div class="row">
				<div class="col-xs-4">
					<p style="width: 100% !important;font-size: 10px;" class="word-wrap">
						<span class="text-left word-wrap">	
							<b>Terms : {{ $payment_type[$receipt_details->payment_type] ?? '' }} for {{ $receipt_details->pay_term_number }} {{ $receipt_details->pay_term_type }} </b>
						</span>
					</p>
				</div>
			</div>
		@endif --}}
		<div class="row">
			{{-- <div class="col-xs-1"></div> --}}
			<div class="col-xs-5">
				<h4 class="text-left">
					<strong><i>BILL TO</i></strong>
				</h4>
				<p style="width: 100% !important;font-size: 12px;margin-top: 15px;" class="word-wrap">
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
			<div class="col-xs-4" style="line-height: 1.2;">
				<h4 class="text-left">
					<strong>INVOICE</strong>
				</h4>
				<span style="font-size: 12px">
					<i>
						@if(!empty($receipt_details->invoice_no_prefix))
							<b>{!! $receipt_details->invoice_no_prefix !!} : </b>
						@endif
					</i>
					{{$receipt_details->invoice_no}}
				</span>
				<br>
				<span style="font-size: 12px">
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
				@if (isset($receipt_details->pay_term_type) && isset($receipt_details->pay_term_number) && $receipt_details->payment_type == 'credit')
					<p style="width: 100% !important;font-size: 12px;" class="word-wrap">
						<span class="text-left word-wrap">	
							<b>Terms : {{ $payment_type[$receipt_details->payment_type] ?? '' }} for {{ $receipt_details->pay_term_number }} {{ $receipt_details->pay_term_type }} </b>
						</span>
					</p>
				@elseif(isset($receipt_details->payment_type) && $receipt_details->payment_type == 'cash-on-delivery')
				<p style="width: 100% !important;font-size: 12px;" class="word-wrap">
					<span class="text-left word-wrap">	
						<b>Terms : Cash on delivery </b>
					</span>
				</p>
				@endif
			</div>
			{{-- <div class="col-xs-1"></div> --}}
			<div class="col-xs-3 float-right">
				<h4 class="text-left">
					<strong><i>SHIP TO</i></strong>
				</h4>
				<p style="font-size: 12px;">
					{{ $receipt_details->shipping_address }}
				</p>
			</div>
		</div>
	
		<div class="row">
			@includeIf('sale_pos.receipts.partial.common_repair_invoice')
		</div>
		<div class="row">
			<div class="col-xs-5">
				<p style="width: 100% !important;font-size: 12px;" class="word-wrap">
					<span class="text-left word-wrap">	
						<b>PO No </b> : {{ $receipt_details->po_no }}
					</span>
				</p>
			</div>
			<div class="col-xs-4">
				<p style="width: 100% !important;font-size: 12px;" class="word-wrap">
					<span class="text-left word-wrap">	
						<b>PO Date </b> : {{ $receipt_details->po_date ? $receipt_details->po_date : $receipt_details->po_date }}
					</span>
				</p>
			</div>
		</div>
		<div class="row">
			<div class="col-xs-12">
				@php
					$p_width = 44;
				@endphp
				@if($receipt_details->total_line_discount > 0)
					@php
						// $p_width -= 5;
					@endphp
				@endif
				@if(isset($is_show_vat) && $is_show_vat == 1)
					@php
						$p_width -= 7;
					@endphp
				@endif
				<table class="table table-responsive table-classic">
					<thead style="">
						<tr>
							<th class="text-left" style="width: 1%">{{ $receipt_details->table_sn_no_label }}</th>
							<th class="text-left" style="width: 1%">{{ $receipt_details->table_code }}</th>
							<th class="text-left" style="width: {{$p_width}}%">{{$receipt_details->table_product_label }}</th>
							<th class="text-left" style="width: 15%">{{$receipt_details->table_lot_umber }}</th>
							<th class="text-left" style="width: 10%">{{ $receipt_details->table_item_size }}</th>
							<th class="text-left" style="width: 10%">{{ $receipt_details->table_pack }}</th>
							<th class="text-center" style="width: 8%">{{$receipt_details->table_qty_label}}</th>
							<th class="text-right" style="width: 10%">{{$receipt_details->table_unit_price_label}}</th>
							@if(isset($is_show_vat) && $is_show_vat == 1)
							<th class="text-right" style="width: 7%">VAT</th>
							@endif
							@if(!empty($receipt_details->item_discount_label) && $receipt_details->total_line_discount > 0)
								{{-- <th class="text-right hide" width="5%">{{$receipt_details->item_discount_label}}</th> --}}
							@endif
							<th class="text-right" width="15%">{{$receipt_details->table_subtotal_label}}</th>
						</tr>	
					</thead>
					<tbody>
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
								<td class="text-left">
									@if ($line['lot_array_list'] && $line['lot_array_list']['lot_number'])
											
									<?php $qty = 0; ?>
									@foreach ($line['lot_array_list']['lot_number'] as $key => $lot_no)
									@if ($qty < $line['lot_array_list']['quantity'][$key])
									{{ $lot_no }} ({{ $line['lot_array_list']['quantity'][$key] }})<br>
									<?php $qty += $line['lot_array_list']['quantity'][$key]; ?>
									@endif
									{{-- @if ($line['lot_array_list']['purchase_line_id'] > 0) --}}
									{{-- @endif --}}
									@endforeach
									@endif
								</td>
								<td class="text-left">{{ $line['item_size'] }}</td>
								<td class="text-left">{{ $line['pack'] }}</td>
								<td class="text-center">
									{{$line['quantity']}} 
									{{-- @foreach ($line['lot_array_list']['quantity'] as $lot_no)
										{{ $lot_no }}<br>
									@endforeach --}}
								</td>
								<td class="text-right">{{ $line['unit_price_before_discount'] }}</td>
								@if(isset($is_show_vat) && $is_show_vat == 1)
								<td class="text-right">{{ $line['tax'] }}</td>
								@endif
								@if(!empty($receipt_details->item_discount_label) && $receipt_details->total_line_discount > 0)
									{{-- <td class="text-right">
										{{$line['line_discount'] ?? '0.00'}}
									</td> --}}
								@endif
								<td class="text-right">{{$line['line_total']}}</td>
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
								<td colspan="3">&nbsp;</td>
								@else
								<td colspan="2">&nbsp;</td>
								@endif
							</tr>
						@endforelse
					</tbody>
					<tfoot class="">
						<tr>
							<?php $colspan = 6; ?>
							@if(isset($is_show_vat) && $is_show_vat == 1)
								<?php $colspan ?>
							@else
								<?php $colspan-- ?>
							@endif					
							<td colspan="{{ $colspan }}">&nbsp;</td>
							<td class="text-left" style="padding: 2px 0px !important;"><b>Total :</b></td>
							<td></td>
							@if(isset($is_show_vat) && $is_show_vat == 1)
								<td class="text-right"><b>{{ $receipt_details->tax_tfoot }}</b></td>
							@else
								<td></td>
							@endif
							@if( $receipt_details->total_line_discount > 0 )
								{{-- <td class="text-right">
									<b>{{$receipt_details->total_line_discount_tfoot}}</b></td>
								</td> --}}
							@else
							@endif
							<td class="text-right"><b>{{ $receipt_details->subtotal_tfoot }}</b></td>
						</tr>
					</tfoot>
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
					$p_width = 44;
				@endphp
				@if($receipt_details->total_line_discount > 0)
					@php
						// $p_width -= 5;
					@endphp
				@endif
				@if(isset($is_show_vat) && $is_show_vat == 1)
					@php
						$p_width -= 7;
					@endphp
				@endif
				<table class="table table-responsive table-classic">
					<thead style="">
						<tr>
							<th class="text-left" style="width: 1%">{{ $receipt_details->table_sn_no_label }}</th>
							{{-- <th class="text-left" style="width: 1%">{{ $receipt_details->table_code }}</th> --}}
							<th class="text-left" style="width: {{$p_width}}%">{{$receipt_details->table_product_label }}</th>
							<th class="text-left" style="width: 12%">{{ $receipt_details->table_item_size }}</th>
							<th class="text-left" style="width: 10%">{{ $receipt_details->table_pack }}</th>
							{{-- <th class="text-left" style="width: 15%">{{$receipt_details->table_lot_umber }}</th> --}}
							<th class="text-center" style="width: 8%">{{$receipt_details->table_qty_label}}</th>
							<th class="text-right" style="width: 10%">{{$receipt_details->table_unit_price_label}}</th>
							@if(isset($is_show_vat) && $is_show_vat == 1)
							<th class="text-right" style="width: 7%">VAT</th>
							@endif
							@if(!empty($receipt_details->item_discount_label) && $receipt_details->total_line_discount > 0)
								{{-- <th class="text-right" width="5%">{{$receipt_details->item_discount_label}}</th> --}}
							@endif
							<th class="text-right" width="15%">{{$receipt_details->table_subtotal_label}}</th>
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
								{{-- <td class="text-left">{{ $line['sku'] }}</td>						 --}}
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
								{{-- <td class="text-left">
									@foreach ($line['lot_array_list']['lot_number'] as $lot_no)
										{{ $lot_no }}<br>
									@endforeach
								</td> --}}
								<td class="text-center">
									{{$line['quantity']}} 
									{{-- @foreach ($line['lot_array_list']['quantity'] as $lot_no)
										{{ $lot_no }}<br>
									@endforeach --}}
								</td>
								<td class="text-right">{{ $line['unit_price_before_discount'] }}</td>
								@if(isset($is_show_vat) && $is_show_vat == 1)
								<td class="text-right">{{ $line['tax'] }}</td>
								@endif
								@if(!empty($receipt_details->item_discount_label) && $receipt_details->total_line_discount > 0)
									{{-- <td class="text-right">
										{{$line['line_discount'] ?? '0.00'}}
									</td> --}}
								@endif
								<td class="text-right">{{$line['line_total']}}</td>
							</tr>
							@endif
						@empty
							<tr>
								@if(isset($is_show_vat) && $is_show_vat == 1)
								<td colspan="3">&nbsp;</td>
								@else
								<td colspan="2">&nbsp;</td>
								@endif
							</tr>
						@endforelse
					</tbody>
				</table>
			</div>
		</div>
		@endif
		@if (isset($return_invoice))
		<div class="row">
			<div class="col-xs-12">
				<h5 class="text-left">
					<strong>Return Products</strong>
				</h5>
			</div>
		</div>
		<div class="row">
			<div class="col-xs-12">
				@php
					$p_width = 44;
					// dd($receipt_details->final_total_before_return);
				@endphp
				@if($receipt_details->total_return_discount > 0)
					@php
						// $p_width -= 5;
					@endphp
				@endif
				@if(isset($is_show_vat) && $is_show_vat == 1)
					@php
						$p_width -= 7;
					@endphp
				@endif
				<table class="table table-responsive table-classic">
					<thead style="">
						<tr>
							<th class="text-left" style="width: 1%">{{ $receipt_details->table_sn_no_label }}</th>
							{{-- <th class="text-left" style="width: 1%">{{ $receipt_details->table_code }}</th> --}}
							<th class="text-left" style="width: {{$p_width}}%">{{$receipt_details->table_product_label }}</th>
							<th class="text-left" style="width: 12%">{{ $receipt_details->table_item_size }}</th>
							<th class="text-left" style="width: 10%">{{ $receipt_details->table_pack }}</th>
							{{-- <th class="text-left" style="width: 15%">{{$receipt_details->table_lot_umber }}</th> --}}
							<th class="text-center" style="width: 8%">{{$receipt_details->table_qty_label}}</th>
							<th class="text-right" style="width: 10%">{{$receipt_details->table_unit_price_label}}</th>
							@if(isset($is_show_vat) && $is_show_vat == 1)
							<th class="text-right" style="width: 7%">VAT</th>
							@endif
							@if(!empty($receipt_details->item_discount_label) && $receipt_details->total_return_discount > 0)
								{{-- <th class="text-right" width="5%">{{$receipt_details->item_discount_label}}</th> --}}
							@endif
							<th class="text-right" width="15%">{{$receipt_details->table_subtotal_label}}</th>
						</tr>	
					</thead>
					<tbody>
						@forelse($receipt_details->lines as $line)
							@if ($line['quantity_returned'] > 0)
							<tr>
								<td class="text-left">{{ $loop->index+1 }}</td>
								{{-- <td class="text-left">{{ $line['sku'] }}</td> --}}
								<td class="text-left">
									{{$line['name']}} {{$line['product_variation']}} {{$line['variation']}} 
								
									@if(!empty($line['product_custom_fields'])), {{$line['product_custom_fields']}} @endif
									@if(!empty($line['sell_line_note']))
									<br>
									<small>
										{{ $line['sell_line_note'] }}
									</small>
									@endif 
									{{-- @if(!empty($line['lot_number']))<br> {{$line['lot_number_label']}}:  {{$line['lot_number']}} @endif 
									@if(!empty($line['product_expiry'])), {{$line['product_expiry_label']}}:  {{$line['product_expiry']}} @endif --}}
	
									@if(!empty($line['warranty_name'])) <br><small>{{$line['warranty_name']}} </small>@endif @if(!empty($line['warranty_exp_date'])) <small>- {{@format_date($line['warranty_exp_date'])}} </small>@endif
									@if(!empty($line['warranty_description'])) <small> {{$line['warranty_description'] ?? ''}}</small>@endif
								</td>
								<td class="text-left">{{ $line['item_size'] }}</td>
								<td class="text-left">{{ $line['pack'] }}</td>
								{{-- <td class="text-left">
									@foreach ($line['lot_array_list']['lot_number'] as $lot_no)
										{{ $lot_no }}<br>
									@endforeach
								</td> --}}
								<td class="text-center">
									{{$line['quantity_returned']}} 
									{{-- @foreach ($line['lot_array_list']['quantity'] as $lot_no)
										{{ $lot_no }}<br>
									@endforeach --}}
								</td>
								<td class="text-right">{{ $line['unit_price_before_discount'] }}</td>
								@if(isset($is_show_vat) && $is_show_vat == 1)
								<td class="text-right">{{$line['return_vat_amount'] ?? '0.00'}}</td>
								@endif
								@if(!empty($receipt_details->item_discount_label) && $receipt_details->total_return_discount > 0)
									{{-- <td class="text-right">
										{{$line['return_discount_amount'] ?? '0.00'}}
									</td> --}}
								@endif
								<td class="text-right">{{$line['return_line_total']}}</td>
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
											{{-- <td class="text-right">0.00</td> --}}
										@endif
										<td class="text-right">{{$modifier['line_total']}}</td>
									</tr>
								@endforeach
							@endif
						@empty
							<tr>
								@if(isset($is_show_vat) && $is_show_vat == 1)
								<td colspan="3">&nbsp;</td>
								@else
								<td colspan="2">&nbsp;</td>
								@endif
							</tr>
						@endforelse
					</tbody>
					<tfoot class="">
						<tr>
							<?php $colspan = 5; ?>
							@if(isset($is_show_vat) && $is_show_vat == 1)
								<?php $colspan ?>
							@else
								<?php $colspan-- ?>
							@endif					
							<td colspan="{{ $colspan }}">&nbsp;</td>
							<td class="text-left" style="padding: 2px 0px !important;"><b>Total :</b></td>
							@if(isset($is_show_vat) && $is_show_vat == 1)
								<td class="text-right"><b>{{$receipt_details->total_vat_discount}}</b></td>
							@else
								<td></td>
							@endif
							@if( $receipt_details->total_return_discount > 0 )
								{{-- <td class="text-right">
									<b>{{$receipt_details->total_return_discount}}</b></td>
								</td> --}}
							@else
							@endif
							<td class="text-right"><b>{{ $receipt_details->return_subtotal_tfoot }}</b></td>
						</tr>
					</tfoot>
				</table>
			</div>
		</div>
		@endif
		<div class="row">
			<div class="col-md-12"><hr/></div>
			<div class="col-xs-8">
	
				<table class="table table-slim">
	
					{{-- @if(!empty($receipt_details->payments))
						@foreach($receipt_details->payments as $payment)
							<tr>
								<td>{{$payment['method']}}</td>
								<td class="text-right" >{{$payment['amount']}}</td>
								<td class="text-right">{{$payment['date']}}</td>
							</tr>
						@endforeach
					@endif
	
					<!-- Total Paid-->
					@if(!empty($receipt_details->total_paid))
						<tr>
							<th>
								{!! $receipt_details->total_paid_label !!}
							</th>
							<td class="text-right">
								{{$receipt_details->total_paid}}
							</td>
						</tr>
					@endif
	
					<!-- Total Due-->
					@if(!empty($receipt_details->total_due) && !empty($receipt_details->total_due_label))
					<tr>
						<th>
							{!! $receipt_details->total_due_label !!}
						</th>
						<td class="text-right">
							{{$receipt_details->total_due}}
						</td>
					</tr>
					@endif --}}
	
					@if(!empty($receipt_details->all_due))
					<tr>
						<th>
							{!! $receipt_details->all_bal_label !!}
						</th>
						<td class="text-left">
							{{$receipt_details->all_due}}
						</td>
					</tr>
					@endif
				</table>
			</div>
	
			<div class="col-xs-4">
				<div class="table-responsive">
					<table class="table table-slim table-classic-subtotal">
						<tbody>
							@if(!empty($receipt_details->total_quantity_label) && $receipt_details->total_quantity > 0)
								<tr class="color-555">
									<td style="width:70%">
										{!! $receipt_details->total_quantity_label !!}
									</td>
									<td class="text-right">
										{{$receipt_details->total_quantity}}
									</td>
								</tr>
							@endif
							<tr>
								<td style="width:70%">
									{!! $receipt_details->subtotal_label !!}
								</td>
								<td class="text-right">
									{{$receipt_details->subtotal}}
								</td>
							</tr>
							@if(!empty($receipt_details->total_exempt_uf) && $receipt_details->total_exempt > 0)
							<tr>
								<td style="width:70%">
									@lang('lang_v1.exempt')
								</td>
								<td class="text-right">
									{{$receipt_details->total_exempt}}
								</td>
							</tr>
							@endif
							<!-- Shipping Charges -->
							@if(!empty($receipt_details->shipping_charges) && $receipt_details->shipping_charges > 0)
								<tr>
									<td style="width:70%">
										{!! $receipt_details->shipping_charges_label !!}
									</td>
									<td class="text-right">
										(+) {{$receipt_details->shipping_charges}}
									</td>
								</tr>
							@endif
	
							@if(!empty($receipt_details->packing_charge) && $receipt_details->packing_charge > 0)
								<tr>
									<td style="width:70%">
										{!! $receipt_details->packing_charge_label !!}
									</td>
									<td class="text-right">
										{{$receipt_details->packing_charge}}
									</td>
								</tr>
							@endif
	
							<!-- Discount -->
							{{-- @if( !empty($receipt_details->total_line_discount) && $receipt_details->total_line_discount > 0 )
								<tr>
									<td>
										{!! $receipt_details->line_discount_label !!}
									</td>
	
									<td class="text-right">
										 {{$receipt_details->total_line_discount}}
									</td>
								</tr>
							@endif --}}
							@if( !empty($receipt_details->discount) && $receipt_details->discount > 0 )
								<tr>
									<td>
										{!! $receipt_details->discount_label !!}
									</td>
	
									<td class="text-right">
										{{$receipt_details->discount}}
									</td>
								</tr>
							@endif					
	
							@if( !empty($receipt_details->additional_expenses) )
								@foreach($receipt_details->additional_expenses as $key => $val)
									<tr>
										<td>
											{{$key}}:
										</td>
	
										<td class="text-right">
											(+) {{$val}}
										</td>
									</tr>
								@endforeach
							@endif
	
							@if( !empty($receipt_details->reward_point_label) && $receipt_details->reward_point_amount > 0 )
								<tr>
									<td>
										{!! $receipt_details->reward_point_label !!}
									</td>
	
									<td class="text-right">
										(-) {{$receipt_details->reward_point_amount}}
									</td>
								</tr>
							@endif
	
							<!-- Tax -->
							@if( !empty($receipt_details->tax) && (isset($is_show_vat) && $is_show_vat == 1))
								<tr>
									<td>
										{!! $receipt_details->tax_label !!}
									</td>
									<td class="text-right">
										 {{$receipt_details->tax}}
									</td>
								</tr>
							@endif
	
							@if( $receipt_details->round_off_amount != 0)
								<tr>
									<td>
										{!! $receipt_details->round_off_label !!}
									</td>
									<td class="text-right">
										{{$receipt_details->round_off}}
									</td>
								</tr>
							@endif
								@if (isset($return_invoice))
									<tr>
										<td>
											@lang('sale.total')
										</td>
										<td class="text-right">
											{{ $receipt_details->final_total_before_return }}						
										</td>
									</tr>
									<tr>
										<td>
											@lang('lang_v1.sell_return')
										</td>
										<td class="text-right">
											{{ $receipt_details->sale_return }}						
										</td>
									</tr>
								@endif
							<!-- Total -->
							<tr>
								<td>
									{{-- {!! $receipt_details->total_label !!} --}}
									Net Amount Tk.
								</td>
								<td class="text-right">
									{{ $receipt_details->total }}						
								</td>
							</tr>
							<tr>
								<td>
									{!! $receipt_details->total_paid_label !!}
								</td>
								<td class="text-right">
									{{$receipt_details->total_paid}}
								</td>
							</tr>
							<tr>
								<td>
									{!! $receipt_details->total_due_label !!}
								</td>
								<td class="text-right">
									{{$receipt_details->total_due}}
								</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
			<div class="col-xs-12 text-left">
				@if(!empty($receipt_details->total_in_words))
				<small>
						<i>Amount in Word : </i> Taka {{$receipt_details->total_in_words}} Only</small>
				@endif
			</div>
			<div class="border-bottom col-md-12">
				@if(empty($receipt_details->hide_price) && !empty($receipt_details->tax_summary_label) )
					<!-- tax -->
					@if(!empty($receipt_details->taxes))
						<table class="table table-slim table-bordered">
							<tr>
								<th colspan="2" class="text-center">{{$receipt_details->tax_summary_label}}</th>
							</tr>
							@foreach($receipt_details->taxes as $key => $val)
								<tr>
									<td class="text-center"><b>{{$key}}</b></td>
									<td class="text-center">{{$val}}</td>
								</tr>
							@endforeach
						</table>
					@endif
				@endif
			</div>
	
			@if(!empty($receipt_details->additional_notes))
				<div class="col-xs-12">
					<p>{!! nl2br($receipt_details->additional_notes) !!}</p>
				</div>
			@endif
			
		</div>
		<div class="row">
			@if(!empty($receipt_details->footer_text))
			<div class="@if($receipt_details->show_barcode || $receipt_details->show_qr_code) col-xs-8 @else col-xs-12 @endif">
				{!! $receipt_details->footer_text !!}
			</div>
			@endif
			@if($receipt_details->show_barcode || $receipt_details->show_qr_code)
				<div class="@if(!empty($receipt_details->footer_text)) col-xs-4 @else col-xs-12 @endif text-center">
					@if($receipt_details->show_barcode)
						{{-- Barcode --}}
						<img class="center-block" src="data:image/png;base64,{{DNS1D::getBarcodePNG($receipt_details->invoice_no, 'C128', 2,30,array(39, 48, 54), true)}}">
					@endif
					
					@if($receipt_details->show_qr_code && !empty($receipt_details->qr_code_text))
						<img class="center-block mt-5" src="data:image/png;base64,{{DNS2D::getBarcodePNG($receipt_details->qr_code_text, 'QRCODE', 3, 3, [39, 48, 54])}}">
					@endif
				</div>
			@endif
		</div>
	</div>


	<div class="footer">
		<div class="row">
			<div class="col-xs-4 text-center">
				<p>
					<div class="dashed_line">
					</div>
					<i style="font-size: 12px">Customer's Signature</i>
				</p>
			</div>
			<div class="col-xs-4 text-center">
				<p>
					<div class="dashed_line">
					</div>
					<i style="font-size: 12px">Prepared By</i>
				</p>
			</div>
			{{-- <div class="col-xs-4 text-center" style="margin-top: 15px;">
				<p>
					<b><i style="font-size: 12px;">Thank you</i></b>
				</p>
			</div> --}}
			<div class="col-xs-4 text-center">
				<p>
					<div class="dashed_line">
					</div>
					<i style="font-size: 12px">Authorized Signature</i>
				</p>
			</div>
		</div>
		<div class="row mt-10">
			<div class="offset-md-1 col-md-12">
				<p class="text-center"><i><b>Note: Goods once sold can not be returned</i></b></p>
			</div>
		</div>
	</div>
</div>
