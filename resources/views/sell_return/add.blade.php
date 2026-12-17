@extends('layouts.app')
@section('title', __('lang_v1.sell_return'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header no-print">
    <h1>@lang('lang_v1.sell_return')</h1>
</section>

<!-- Main content -->
<section class="content no-print">

{!! Form::hidden('location_id', $sell->location->id, ['id' => 'location_id', 'data-receipt_printer_type' => $sell->location->receipt_printer_type ]); !!}

	{!! Form::open(['url' => action('SellReturnController@store'), 'method' => 'post', 'id' => 'sell_return_form' ]) !!}
	{!! Form::hidden('transaction_id', $sell->id); !!}
	<div class="box box-solid">
		<div class="box-header">
			<h3 class="box-title">@lang('lang_v1.parent_sale')</h3>
		</div>
		<div class="box-body">
			<div class="row">
				<div class="col-sm-4">
					<strong>@lang('sale.invoice_no'):</strong> {{ $sell->invoice_no }} <br>
					<strong>@lang('messages.date'):</strong> {{@format_date($sell->transaction_date)}}
				</div>
				<div class="col-sm-4">
					<strong>@lang('contact.customer'):</strong> {{ $sell->contact->name }} <br>
					<strong>@lang('purchase.business_location'):</strong> {{ $sell->location->name }}
				</div>
			</div>
		</div>
	</div>
	<div class="box box-solid">
		<div class="box-body">
			<div class="row">
				<div class="col-sm-4">
					<div class="form-group">
						{!! Form::label('invoice_no', __('sale.invoice_no').':') !!}
						{!! Form::text('invoice_no', !empty($sell->return_parent->invoice_no) ? $sell->return_parent->invoice_no : null, ['class' => 'form-control','placeholder' => __('sale.invoice_no')]); !!}
						<small style="font-size: 10px;">@lang('lang_v1.keep_blank_to_autogenerate')</small>
					</div>
				</div>
				<div class="col-sm-3">
					<div class="form-group">
						{!! Form::label('transaction_date', __('messages.date') . ':*') !!}
						<div class="input-group">
							<span class="input-group-addon">
								<i class="fa fa-calendar"></i>
							</span>
							@php
								$transaction_date = !empty($sell->return_parent->transaction_date) ? $sell->return_parent->transaction_date : 'now';
							@endphp
							{!! Form::text('transaction_date', @format_date($transaction_date), ['class' => 'form-control', 'required']); !!}
						</div>
					</div>
				</div>
				<div class="col-sm-12">
					<table class="table bg-gray" id="sell_return_table">
			          	<thead>
				            <tr class="bg-green">
				              	<th>#</th>
				              	<th>@lang('product.product_name')</th>
								<th>@lang('product.size')</th>
								<th>@lang('product.pack')</th>
				              	<th>@lang('sale.unit_price')</th>
				              	<th>@lang('lang_v1.sell_quantity')</th>
								<th>@lang('sale.discount')</th>
								<th>@lang('sale.tax')</th>
								<th>@lang('lang_v1.previously_returned')</th>
				              	<th>@lang('lang_v1.return_quantity')</th>
				              	<th>@lang('lang_v1.return_subtotal')</th>
				            </tr>
				        </thead>
				        <tbody>
				          	@foreach($sell->sell_lines as $sell_line)
				          		@php
					                $check_decimal = 'false';
					                if($sell_line->product->unit->allow_decimal == 0){
					                    $check_decimal = 'true';
					                }

					                $unit_name = $sell_line->product->unit->short_name;

					                if(!empty($sell_line->sub_unit)) {
					                	$unit_name = $sell_line->sub_unit->short_name;

					                	if($sell_line->sub_unit->allow_decimal == 0){
					                    	$check_decimal = 'true';
					                	} else {
					                		$check_decimal = 'false';
					                	}
					                }

					            @endphp
				            <tr>
				              	<td>{{ $loop->iteration }}</td>
				              	<td>
				                	{{ $sell_line->product->name }}
				                 	@if( $sell_line->product->type == 'variable')
				                  	- {{ $sell_line->variations->product_variation->name}}
				                  	- {{ $sell_line->variations->name}}
				                 	@endif
								</td>
								<td>{{ $sell_line->product->size->name ?? '' }}</td>
								<td>{{ $sell_line->product->pack->name ?? '' }}</td>
				              	<td><span class="display_currency" data-currency_symbol="false">{{ $sell_line->unit_price_before_discount }}</span></td>
				              	<td>{{ $sell_line->formatted_qty }}</td>
				              	<td>{{ @num_format($sell_line->line_discount_amount) }}</td>				    
				              	<td>{{ @num_format($sell_line->item_tax) }}</td>
								<td>{{ (int)$sell_line->quantity_returned }}</td>
				              	<td>
						            <input type="text" name="products[{{$loop->index}}][quantity]" value="0"
						            class="form-control input-sm input_number return_qty input_quantity"
						            data-rule-abs_digit="{{$check_decimal}}" 
						            data-msg-abs_digit="@lang('lang_v1.decimal_value_not_allowed')"
			              			data-rule-max-value="{{ (int)$sell_line->quantity - (int)$sell_line->quantity_returned }}"
			              			data-msg-max-value="@lang('validation.custom-messages.quantity_not_available', ['qty' => $sell_line->formatted_qty, 'unit' => $unit_name ])" 
						            >
						            <input name="products[{{$loop->index}}][line_discount_amount]" type="hidden" class="line_discount_amount" value="{{$sell_line->line_discount_amount}}">
						            <input name="products[{{$loop->index}}][line_item_tax]" type="hidden" class="line_item_tax" value="{{$sell_line->item_tax}}">
						            <input name="products[{{$loop->index}}][formatted_qty]" type="hidden" class="formatted_qty" value="{{($sell_line->formatted_qty)}}">
						            <input name="products[{{$loop->index}}][unit_price_inc_tax]" type="hidden" class="unit_price" value="{{($sell_line->unit_price_before_discount)}}">
						            <input name="products[{{$loop->index}}][sell_line_id]" type="hidden" value="{{$sell_line->id}}">
				              	</td>
				              	<td>
				              		<div class="return_subtotal"></div>
				              	</td>
				            </tr>
				          	@endforeach
			          	</tbody>
			        </table>
				</div>
			</div>
			<div class="row">
				@php
					$discount_type = !empty($sell->return_parent->discount_type) ? $sell->return_parent->discount_type : $sell->discount_type;
					// $discount_amount = !empty($sell->return_parent->discount_amount) ? $sell->return_parent->discount_amount : $sell->discount_amount;
					$discount_amount = 0;
				@endphp
				<div class="col-sm-4 hide">
					<div class="form-group">
						{!! Form::label('discount_type', __( 'purchase.discount_type' ) . ':') !!}
						{!! Form::select('discount_type', [ '' => __('lang_v1.none'), 'fixed' => __( 'lang_v1.fixed' ), 'percentage' => __( 'lang_v1.percentage' )], $discount_type, ['class' => 'form-control']); !!}
					</div>
				</div>
				<div class="col-sm-4 hide">
					<div class="form-group">
						{!! Form::label('discount_amount', __( 'purchase.discount_amount' ) . ':') !!}
						{!! Form::text('discount_amount', @num_format($discount_amount), ['class' => 'form-control input_number']); !!}
					</div>
				</div>
			</div>
			@php
				$tax_percent = 0;
				if(!empty($sell->tax)){
					// $tax_percent = $sell->tax->amount;
				}
			@endphp
			{!! Form::hidden('tax_id', $sell->tax_id); !!}
			{!! Form::hidden('tax_amount', 0, ['id' => 'tax_amount']); !!}
			{!! Form::hidden('tax_percent', $tax_percent, ['id' => 'tax_percent']); !!}
			<div class="row">
				<div class="col-sm-12 text-right">
					<strong>@lang('sale.total'):</strong> 
					&nbsp; <span id="total_amount"></span>
				</div>
				<div class="col-sm-12 text-right hide">
					<strong>@lang('lang_v1.total_return_discount'):</strong> 
					&nbsp;(-) <span id="total_return_discount"></span>
				</div>
				<div class="col-sm-12 text-right">
					<strong>@lang('lang_v1.total_return_discount'):</strong> 
					&nbsp;(-) <span id="total_return_discount_formated"></span>
				</div>
				<div class="col-sm-12 text-right">
					<strong>@lang('lang_v1.total_return_tax'): </strong> 
					&nbsp;(+) <span id="total_return_tax"></span>
				</div>
				<div class="col-sm-12 text-right">
					<strong>@lang('lang_v1.return_total'): </strong>&nbsp;
					<span id="net_return">0</span> 
				</div>
			</div>
			<br>
			<div class="row">
				<div class="col-sm-12">
					<button type="submit" class="btn btn-primary pull-right">@lang('messages.save')</button>
				</div>
			</div>
		</div>
	</div>
	@if(!empty($has_returns))
	<div class="box box-solid">
		<div class="box-header">
			<h3 class="box-title">@lang('lang_v1.sell_return_history')</h3>
		</div>
		<div class="box-body">
			@foreach($return_invoices as $return)
			<div class="panel panel-default">
				<div class="panel-heading">
					<strong>#{{ $loop->iteration }}</strong>
					@lang('sale.invoice_no'): {{ $return->invoice_no }} |
					@lang('messages.date'): {{ @format_date($return->transaction_date) }} |
					@lang('sale.total_amount'): <span class="display_currency" data-currency_symbol="false">{{ $return->final_total }}</span>
					<span class="pull-right">
						<a href="#" class="print-invoice" data-href="{{ action('SellReturnController@printInvoice', [$return->id]) }}">
							<i class="fa fa-print"></i> @lang('messages.print')
						</a>
					</span>
				</div>
				<div class="panel-body">
					@include('sell_return.partials.return_invoice_lines', ['return' => $return])
				</div>
			</div>
			@endforeach
		</div>
	</div>
	@endif
	{{-- @component('components.widget', ['class' => 'box-primary', 'title' => __('purchase.add_payment')])
	<div class="box-body payment_row">
		<div class="row">
			<div class="col-md-12">
				<strong>@lang('lang_v1.advance_balance'):</strong> <span id="advance_balance_text">0</span>
				{!! Form::hidden('advance_balance', null, ['id' => 'advance_balance', 'data-error-msg' => __('lang_v1.required_advance_balance_not_available')]); !!}
			</div>
		</div>
		@include('sale_pos.partials.payment_row_form', ['row_index' => 0, 'show_date' => true])
		<hr>
		<div class="row">
			<div class="col-sm-12">
				<div class="pull-right"><strong>@lang('purchase.payment_due'):</strong> <span id="payment_due">0.00</span></div>
			</div>
		</div>
		<br>
	</div>
	@endcomponent --}}


	{!! Form::close() !!}

</section>
@stop
@section('javascript')
<script src="{{ asset('js/printer.js?v=' . $asset_v) }}"></script>
<script src="{{ asset('js/sell_return.js?v=' . $asset_v) }}"></script>
<script type="text/javascript">
	$(document).ready( function(){
		$('form#sell_return_form').validate();
		update_sell_return_total();
		//Date picker
	    // $('#transaction_date').datepicker({
	    //     autoclose: true,
	    //     format: datepicker_date_format
	    // });
	});
	$(document).on('change', 'input.return_qty, #discount_amount, #discount_type', function(){
		update_sell_return_total()
	});

	function update_sell_return_total(){
		var net_return = 0;
		var net_return_discount = 0;
		var net_return_vat = 0;
		$('table#sell_return_table tbody tr').each( function(){
			var quantity = __read_number($(this).find('input.return_qty'));
			var formatted_qty = __read_number($(this).find('input.formatted_qty'));
			var unit_price = __read_number($(this).find('input.unit_price'));
			var line_discount_amount = __read_number($(this).find('input.line_discount_amount'));
			line_discount_amount = line_discount_amount / formatted_qty;
			line_discount_amount = line_discount_amount * quantity;
			net_return_discount += line_discount_amount;
			var item_tax = __read_number($(this).find('input.line_item_tax'));
			item_tax = item_tax / formatted_qty;
			item_tax = item_tax * quantity;
			net_return_vat += item_tax;
			var subtotal = quantity * unit_price;
			$(this).find('.return_subtotal').text(__currency_trans_from_en(subtotal, false));
			net_return += subtotal;
		});
		var discount = 0;
		if($('#discount_type').val() == 'fixed'){
			discount = __read_number($("#discount_amount"));
		} else if($('#discount_type').val() == 'percentage'){
			var discount_percent = __read_number($("#discount_amount"));
			discount = __calculate_amount('percentage', discount_percent, net_return);
		}
		discounted_net_return = net_return - discount;

		var tax_percent = $('input#tax_percent').val();
		// var total_tax = 0;
		var total_tax = __calculate_amount('percentage', tax_percent, discounted_net_return);
		// var net_return_inc_tax = total_tax + discounted_net_return;
		var net_return_inc_tax = discounted_net_return;

		$('input#tax_amount').val(total_tax);
		$('span#total_return_discount').text(__currency_trans_from_en(discount+net_return_discount, false));
		$('span#total_return_tax').text(__currency_trans_from_en(net_return_vat, false));
		$('span#total_return_discount_formated').text(__currency_trans_from_en(net_return_discount, false));
		$('span#net_return').text(__currency_trans_from_en(net_return_inc_tax-net_return_discount+net_return_vat, false));
		$('span#total_amount').text(__currency_trans_from_en(net_return_inc_tax+discount, false));

		// __write_number($('input#amount_0'), net_return_inc_tax+discount, false);
	}
</script>
@endsection
