<!-- business information here -->
{{-- Sale invoice, "A1 Light" design: compact header with an angled pale panel, navy #1b2f5b + gold #b98a2e accents,
     light fills only (low ink). Prints on A4. --}}
<style>
	.section_print_section { min-height: 276mm; display: flex; flex-direction: column; color: #1c2333 !important; font-family: "Segoe UI", Roboto, Arial, sans-serif; font-size: 11.5px; line-height: 1.35; }
	.section_print_section .section_height { flex: 1 0 auto; }
	.section_print_section .row { margin-left: 0; margin-right: 0; }
	.section_print_section [class*="col-xs-"] { padding-left: 0; padding-right: 0; }

	/* header: logo left, angled panel with INVOICE + number right */
	.inv-head { position: relative; height: 21mm; margin-bottom: 4mm; }
	.inv-head .inv-logo { position: absolute; left: 0; top: 1.5mm; height: 13mm; width: auto; max-width: 85mm; }
	.inv-head .inv-shop { position: absolute; left: 0; top: 3mm; font-size: 18px; font-weight: 700; color: #1b2f5b !important; }
	.inv-head svg { position: absolute; right: 0; top: 0; width: 92mm; height: 21mm; }
	.inv-head .inv-ttl { position: absolute; right: 4mm; top: 2mm; text-align: right; color: #1b2f5b !important; }
	.inv-head .inv-ttl b { color: #1b2f5b !important; display: block; font-size: 25px; font-weight: 800; letter-spacing: .04em; line-height: 1.1; }
	.inv-head .inv-ttl span { font-size: 12px; font-weight: 700; color: #8f6717 !important; }

	/* bill to / ship to / invoice details */
	.inv-parties { display: flex; gap: 6mm; margin-bottom: 4mm; }
	.inv-parties > div { flex: 1.15 1 0; min-width: 0; }
	.inv-parties > div.inv-ship { flex: 1 1 0; }
	.inv-parties > div.inv-meta { flex: 1.1 1 0; }
	.inv-lab { font-size: 11px; font-weight: 700; color: #b98a2e !important; margin-bottom: 1px; }
	.inv-name { font-weight: 700; font-size: 14px; color: #1b2f5b !important; }
	.inv-kv { width: 100%; }
	.inv-kv td { padding: 0 0 1px 0; vertical-align: top; }
	.inv-kv td:first-child { color: #5d6679 !important; white-space: nowrap; padding-right: 4mm; width: 1%; }
	.inv-kv td:last-child { font-weight: 600; }

	/* items table */
	.table-classic { margin-bottom: 0 !important; }
	.table-classic > thead > tr > th { background: #e9eef7 !important; color: #1b2f5b !important; font-size: 10.5px !important; font-weight: 700 !important; font-style: normal; padding: 5px 6px !important; border: none !important; }
	.table-classic > tbody > tr > td { font-size: 11.5px !important; line-height: 1.3; padding: 3.5px 6px !important; border: none !important; }
	.table-classic > tbody > tr:nth-child(even) > td { background: #f1f4f9 !important; }
	.table-classic > tfoot > tr > td { font-size: 11.5px !important; padding: 4px 6px !important; border: none !important; border-top: 2px solid #b98a2e !important; }

	/* totals */
	.inv-sum { margin-top: 3mm; display: flex; flex-wrap: wrap; align-items: flex-start; }
	.inv-sum:before, .inv-sum:after { display: none !important; }
	.inv-sum > .col-xs-8 { float: none; flex: 1 1 0; width: auto; padding-right: 8mm; }
	.inv-sum > .col-xs-4 { float: none; flex: 0 0 82mm; width: 82mm; }
	.inv-sum > .col-xs-12, .inv-sum > .col-md-12 { float: none; flex: 0 0 100%; }
	.inv-words { font-size: 11.5px; }
	.inv-all-due { font-size: 15px; font-weight: 700; }
	.table-classic-subtotal { font-size: 11.5px !important; margin-bottom: 0 !important; }
	.table-classic-subtotal > tbody > tr > td { border: none !important; padding: 2px 8px !important; }
	.table-classic-subtotal > tbody > tr > td.text-right { font-weight: 600; }
	.table-classic-subtotal > tbody > tr.inv-due > td { background: #e9eef7 !important; color: #1b2f5b !important; font-weight: 700; padding: 7px 8px !important; vertical-align: middle; }
	.table-classic-subtotal > tbody > tr.inv-due > td:first-child { border-left: 4px solid #b98a2e !important; font-size: 12px; }
	.table-classic-subtotal > tbody > tr.inv-due > td.text-right { font-size: 18px; font-weight: 800; }

	/* signatures, note, contact strip */
	.inv-foot { margin-top: 10mm; }
	.inv-signs { display: flex; justify-content: space-between; padding: 0 4mm; }
	.inv-signs div { width: 52mm; border-top: 1px solid #8993a8; padding-top: 4px; text-align: center; color: #5d6679 !important; font-size: 11px; }
	.inv-note { text-align: center; color: #5d6679 !important; font-size: 11px; margin: 4mm 0 3mm; }
	.inv-strip { position: relative; background: #e9eef7 !important; border-top: 3px solid #b98a2e; color: #1b2f5b !important; font-size: 10.5px; display: flex; justify-content: space-between; gap: 4mm; padding: 2.4mm 10mm 2.4mm 4mm; }
	.inv-strip > span { white-space: nowrap; }
	.inv-strip > span:first-child { white-space: normal; flex: 1 1 auto; }
	.inv-strip:after { content: ""; position: absolute; right: 0; top: -3px; bottom: 0; width: 5mm; background: #b98a2e; clip-path: polygon(0 0, 100% 0, 100% 100%, 60% 100%); }
</style>
<style type="text/css" media="print">
	@media print {
		/* Always print the invoice on A4 (overrides the 3.1in receipt size set on the POS screen) */
		@page {
			size: A4 portrait;
			margin: 8mm 10mm;
		}
		* { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
	}
</style>
<div class="section_print_section">
	<div class="section_height">
		<div class="inv-head">
			@if(!empty($receipt_details->logo))
				<img src="{{$receipt_details->logo}}" class="inv-logo" alt="">
			@elseif(!empty($receipt_details->display_name))
				<div class="inv-shop">{{$receipt_details->display_name}}</div>
			@endif
			<svg viewBox="0 0 92 21" preserveAspectRatio="none"><path d="M0 0H5.5L18 21H12.5Z" fill="#b98a2e"/><path d="M8 0H92V21H20.5Z" fill="#e9eef7"/></svg>
			<div class="inv-ttl">
				<b>INVOICE</b>
				<span>{!! !empty($receipt_details->invoice_no_prefix) ? $receipt_details->invoice_no_prefix : 'No.' !!} {{$receipt_details->invoice_no}}</span>
			</div>
		</div>
		<div class="inv-parties">
			<div>
				<div class="inv-lab">Bill to</div>
				<p style="width: 100% !important;margin: 0;" class="word-wrap">
					{{-- <span class="text-left word-wrap">				 --}}
						@if(!empty($receipt_details->customer_name))
							<span class="inv-name">{!! $receipt_details->customer_name !!}</span><br/>
						@endif
						@if(!empty($receipt_details->client_id_label))
							{{ $receipt_details->client_id_label }} : {{ $receipt_details->client_id }}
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
			<div class="inv-ship">
				<div class="inv-lab">Ship to</div>
				{{ $receipt_details->shipping_address }}
			</div>
			<div class="inv-meta">
				<table class="inv-kv">
						<tr>
							<td>{{$receipt_details->date_label}}</td>
							<td>{{ $receipt_details->invoice_date }}</td>
						</tr>
						<tr>
							<td>Sold By</td>
							<td>{{ $receipt_details->employee_name }}</td>
						</tr>
						<tr>
							<td>Type</td>
							<td>{{ $receipt_details->invoice_type }}</td>
						</tr>
						@if (isset($receipt_details->pay_term_type) && isset($receipt_details->pay_term_number) && $receipt_details->payment_type == 'credit')
						<tr>
							<td>Terms</td>
							<td>{{ $payment_type[$receipt_details->payment_type] ?? '' }} for {{ $receipt_details->pay_term_number }} {{ $receipt_details->pay_term_type }}</td>
						</tr>
						@elseif(isset($receipt_details->payment_type) && $receipt_details->payment_type == 'cash-on-delivery')
						<tr>
							<td>Terms</td>
							<td>Cash on delivery</td>
						</tr>
						@endif
						@if(!empty($receipt_details->po_no))
						<tr>
							<td>PO No.</td>
							<td>{{ $receipt_details->po_no }}</td>
						</tr>
						@endif
						@if(!empty($receipt_details->po_date))
						<tr>
							<td>PO Date</td>
							<td>{{ $receipt_details->po_date }}</td>
						</tr>
						@endif
				</table>
			</div>
		</div>
	
		<div class="row">
			@includeIf('sale_pos.receipts.partial.common_repair_invoice')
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
											
									<?php $qty = 0; $lot_printed = 0; ?>
									@foreach ($line['lot_array_list']['lot_number'] as $key => $lot_no)
									@if ($qty < $line['lot_array_list']['quantity'][$key])
									@if($lot_printed++)<br>@endif<span style="white-space: nowrap;">{{ $lot_no }} ({{ $line['lot_array_list']['quantity'][$key] }})</span>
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
							<td class="text-left"><b>Total :</b></td>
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
							<td class="text-left"><b>Total :</b></td>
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
		<div class="row inv-sum">
			<div class="col-xs-8">
				@if(!empty($receipt_details->total_in_words))
					<div class="inv-lab">Amount in words</div>
					<div class="inv-words">Taka {{$receipt_details->total_in_words}} only</div>
				@endif
				@if(!empty($receipt_details->all_due))
					<div class="inv-lab" style="margin-top: 3mm;">{!! $receipt_details->all_bal_label !!}</div>
					<div class="inv-all-due">{{$receipt_details->all_due}}</div>
				@endif
				<table class="table table-slim hide">
	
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
							<tr class="inv-due">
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

	<div class="inv-foot">
		<div class="inv-signs">
			<div>Customer's signature</div>
			<div>Prepared by</div>
			<div>Authorized signature</div>
		</div>
		<p class="inv-note">Goods once sold cannot be returned</p>
		<div class="inv-strip">
			@php
				$inv_address = collect([$receipt_details->landmark ?? '', $receipt_details->state ?? '',
					trim(($receipt_details->city ?? '') . ' ' . ($receipt_details->zip_code ?? '')), $receipt_details->country ?? ''])
					->map(function ($v) { return trim(strip_tags($v)); })->filter()->implode(', ');
			@endphp
			<span>{{ $inv_address }}</span>
			@if(!empty($receipt_details->contact))<span>{!! preg_replace('/<br\s*\/?>/i', ', ', $receipt_details->contact) !!}</span>@endif
			@if(!empty($receipt_details->website))<span>{{ $receipt_details->website }}</span>@endif
		</div>
		@if(!empty($receipt_details->location_custom_fields) || !empty($receipt_details->sub_heading_line1) || !empty($receipt_details->tax_info1) || !empty($receipt_details->tax_info2))
		<div class="inv-note" style="margin: 1.5mm 0 0;">
			{{ $receipt_details->location_custom_fields ?? '' }}
			@foreach([1,2,3,4,5] as $n)
				@if(!empty($receipt_details->{'sub_heading_line'.$n})) &middot; {{ $receipt_details->{'sub_heading_line'.$n} }} @endif
			@endforeach
			@if(!empty($receipt_details->tax_info1)) &middot; <b>{{ $receipt_details->tax_label1 }}</b> {{ $receipt_details->tax_info1 }} @endif
			@if(!empty($receipt_details->tax_info2)) &middot; <b>{{ $receipt_details->tax_label2 }}</b> {{ $receipt_details->tax_info2 }} @endif
		</div>
		@endif
	</div>
</div>
