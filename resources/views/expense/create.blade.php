@extends('layouts.app')
@section('title', __('expense.add_expense'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang('expense.add_expense')</h1>
</section>

<!-- Main content -->
<section class="content">
	{!! Form::open(['url' => action('ExpenseController@store'), 'method' => 'post', 'id' => 'add_expense_form', 'files' => true ]) !!}
	<div class="box box-solid">
		<div class="box-body">
			@php
				$row_index = 0;
				$col_class = 'col-md-6';
				if(!empty($accounts)){
					$col_class = 'col-md-3';
				}
				$readonly = $payment_line['method'] == 'advance' ? true : false;
			@endphp
			<input type="hidden" class="payment_row_index" value="{{ $row_index }}">
			<div class="row">





				<div class="payment_row">



				@if(count($business_locations) == 1)
					@php 
						$default_location = current(array_keys($business_locations->toArray())) 
					@endphp
				@else
					@php $default_location = 1; @endphp
				@endif
				<div class="col-sm-4 hide">
					<div class="form-group">
						{!! Form::label('location_id', __('purchase.business_location').':*') !!}
						{!! Form::select('location_id', $business_locations, $default_location, ['class' => 'form-control select2', 'placeholder' => __('messages.please_select'), 'required'], $bl_attributes); !!}
					</div>
				</div>
				@if(!empty($accounts))
					<div class="{{$col_class}}">
						<div class="form-group @if($readonly) hide @endif">
							{!! Form::label("account_$row_index" , __('lang_v1.payment_account') . ':*') !!}
							{!! Form::select("payment[$row_index][account_id]", $accounts, !empty($payment_line['account_id']) ? $payment_line['account_id'] : 3 , ['class' => 'form-control select2 account-dropdown', 'id' => !$readonly ? "account_$row_index" : "account_advance_$row_index", 'style' => 'width:100%;', 'disabled' => $readonly,'required']); !!}
						</div>
					</div>
				@endif
				<div class="col-sm-3">
					<div class="form-group">
						{!! Form::label('expense_type', __('expense.expense_type').':*') !!}
						{!! Form::select('expense_type', $expense_type, null, ['class' => 'form-control select2 expense_type', 'placeholder' => __('messages.please_select'),'required']); !!}
					</div>
				</div>					
				<div class="col-sm-3 hide">
					<div class="form-group">
						{!! Form::label('expense_title', __('expense.expense_title').':') !!}
						{!! Form::text('expense_title', null, ['class' => 'form-control expense_title', 'placeholder' => __('expense.insert_title')]); !!}
					</div>
				</div>
				<div class="col-sm-3">
					<div class="form-group">
						{!! Form::label('expense_category_id', __('expense.expense_category').':*') !!}
						{!! Form::select('expense_category_id', $expense_categories, null, ['class' => 'form-control select2 expense_category_id', 'placeholder' => __('messages.please_select'), 'required']); !!}
					</div>
				</div>
				<div class="col-sm-3">
					<div class="form-group">
						{!! Form::label('expense_sub_category_id', __('expense.expense_sub_category').':*') !!}
						{!! Form::select('expense_sub_category_id', array(), null, ['class' => 'form-control select2 expense_sub_category_id', 'placeholder' => __('messages.please_select'), 'required']); !!}
					</div>
				</div>
							
				{{-- <div class="clearfix"></div> --}}
				<div class="col-sm-3 hide">
					<div class="form-group">
						{!! Form::label('expense_for_type', __('expense.expense_for').':') !!} @show_tooltip(__('tooltip.expense_for'))
						{!! Form::select('expense_for_type', $all_users_types, null, ['class' => 'form-control select2','id' => 'expense_for_type', 'placeholder' => __('messages.please_select')]); !!}
					</div>
				</div>
				{{-- <div class="col-sm-4">
					<div class="form-group">
						{!! Form::label('expense_for', __('expense.expense_for').':') !!} @show_tooltip(__('tooltip.expense_for'))
						{!! Form::select('expense_for', $users, null, ['class' => 'form-control select2', 'placeholder' => __('messages.please_select')]); !!}
					</div>
				</div> --}}
				<div class="col-sm-3 hide">
					<div class="form-group">
						{!! Form::label('contact_id', __('lang_v1.expense_for_contact').':') !!} 
						{!! Form::select('contact_id', array(), null, ['class' => 'form-control select2', 'id' => 'contact_id', 'placeholder' => __('messages.please_select')]); !!}
					</div>
				</div>
				<div class="col-sm-3">
					<div class="form-group">
						{!! Form::label('expense_payment_to', __('lang_v1.payment_to').':') !!}
						{!! Form::text('expense_payment_to', null, ['class' => 'form-control','placeholder' => __('lang_v1.payment_to')]); !!}
					</div>
				</div>
				<div class="col-md-3">
					<div class="form-group">
						{!! Form::label('employee', __('contact.employees') . ':*') !!}
						{!! Form::select('employee', $employees ?? [], null, ['class' => 'form-control select2', 'placeholder' => __('messages.please_select'), 'required']); !!}
					</div>
				</div>
				<div class="col-sm-3 hide">
					<div class="form-group">
						{!! Form::label('ref_no', __('purchase.ref_no').':') !!}
						{!! Form::text('ref_no', null, ['class' => 'form-control']); !!}
						<small class="">
							@lang('lang_v1.leave_empty_to_autogenerate')
						</small>
					</div>
				</div>
				<div class="col-sm-3 hide">
					<div class="form-group">
						{!! Form::label('final_total', __('sale.total_amount') . ':*') !!}
						{!! Form::text('final_total', null, ['class' => 'form-control input_number', 'placeholder' => __('sale.total_amount'), 'required']); !!}
					</div>
				</div>
				<div class="{{$col_class}}">
					<div class="form-group">
						{!! Form::label("amount_$row_index" ,__('sale.amount') . ':*') !!}
						<div class="input-group">
							<span class="input-group-addon">
								<i class="fas fa-money-bill-alt"></i>
							</span>
							{!! Form::text("payment[$row_index][amount]", @num_format($payment_line['amount']), ['class' => 'form-control input_number', 'required', 'id' => "amount_$row_index", 'placeholder' => __('sale.amount'), 'readonly' => $readonly]); !!}
						</div>
					</div>
				</div>
				<div class="col-sm-3 hide">
					<div class="form-group">
						{!! Form::label('transaction_date', __('expense.expense_date') . ':*') !!}
						<div class="input-group">
							<span class="input-group-addon">
								<i class="fa fa-calendar"></i>
							</span>
							{!! Form::text('transaction_date', @format_date('now'), ['class' => 'form-control', 'required', 'id' => 'expense_transaction_date']); !!}
						</div>
					</div>
				</div>
				<div class="{{$col_class}}">
					<div class="form-group">
						{!! Form::label("paid_on_$row_index" , __('expense.expense_date') . ':*') !!}
						<div class="input-group">
						  <span class="input-group-addon">
							<i class="fa fa-calendar"></i>
						  </span>
						  {!! Form::text("payment[$row_index][paid_on]", isset($payment_line['paid_on']) ? @format_date($payment_line['paid_on']) : @format_date('now'), ['class' => 'form-control paid_on', 'required']); !!}
						</div>
					</div>
				</div>
				<div class="{{$col_class}}">
					<div class="form-group">
						{!! Form::label("method_$row_index" , __('lang_v1.payment_method') . ':*') !!}
						<div class="input-group">
							<span class="input-group-addon">
								<i class="fas fa-money-bill-alt"></i>
							</span>
							@php
								$_payment_method = empty($payment_line['method']) && array_key_exists('cash', $payment_types) ? 'cash' : $payment_line['method'];
							@endphp
							{!! Form::select("payment[$row_index][method]", array('cash' => 'Cash','cheque' => 'Cheque', 'bank_transfer' => 'Bank Transfer'), $_payment_method, ['class' => 'form-control col-md-12 payment_types_dropdown', 'required', 'id' => !$readonly ? "method_$row_index" : "method_advance_$row_index", 'style' => 'width:100%;', 'disabled' => $readonly]); !!}

							@if($readonly)
								{!! Form::hidden("payment[$row_index][method]", $payment_line['method'], ['class' => 'payment_types_dropdown', 'required', 'id' => "method_$row_index"]); !!}
							@endif
						</div>
			
					</div>
				</div>
				<div class="clearfix"></div>
					@include('sale_pos.partials.expense_payment_type_details')
				</div>
				
				{{-- <div class="col-md-4">
			    	<div class="form-group">
			            {!! Form::label('tax_id', __('product.applicable_tax') . ':' ) !!}
			            <div class="input-group">
			                <span class="input-group-addon">
			                    <i class="fa fa-info"></i>
			                </span>
			                {!! Form::select('tax_id', $taxes['tax_rates'], null, ['class' => 'form-control'], $taxes['attributes']); !!}

							<input type="hidden" name="tax_calculation_amount" id="tax_calculation_amount" 
							value="0">
			            </div>
			        </div>
			    </div> --}}			    
				<div class="clearfix"></div>
				<div class="col-sm-4">
					<div class="form-group">
						{!! Form::label('additional_notes', __('expense.expense_note') . ':') !!}
								{!! Form::textarea('additional_notes', null, ['class' => 'form-control', 'rows' => 1]); !!}
					</div>
				</div>
				<div class="col-sm-4 hide">
					<div class="form-group">
						{!! Form::label('document', __('purchase.attach_document') . ':') !!}
						{!! Form::file('document', ['id' => 'upload_document', 'accept' => implode(',', array_keys(config('constants.document_upload_mimes_types')))]); !!}
						<small><p class="help-block">@lang('purchase.max_file_size', ['size' => (config('constants.document_size_limit') / 1000000)])
						@includeIf('components.document_help_text')</p></small>
					</div>
				</div>
				
				{{-- <div class="col-md-4 col-sm-6">
					<br>
					<label>
		              {!! Form::checkbox('is_refund', 1, false, ['class' => 'input-icheck', 'id' => 'is_refund']); !!} @lang('lang_v1.is_refund')?
		            </label>@show_tooltip(__('lang_v1.is_refund_help'))
				</div> --}}
			</div>
		</div>
	</div> <!--box end-->
	{{-- @include('expense.recur_expense_form_part') --}}
	@component('components.widget', ['class' => 'box-solid hide', 'id' => "", 'title' => __('purchase.add_payment')])
	<div class="payment_row">
		{{-- @include('sale_pos.partials.payment_row_form', ['row_index' => 0, 'show_date' => true,'payment_account' => 'required']) --}}
		<hr>
		<div class="row">
			<div class="col-sm-12">
				<div class="pull-right">
					<strong>@lang('purchase.payment_due'):</strong>
					<span id="payment_due">{{@num_format(0)}}</span>
				</div>
			</div>
		</div>
	</div>
	@endcomponent
	<div class="col-sm-12 text-center">
		<button type="submit" class="btn btn-primary btn-big">@lang('messages.save')</button>
	</div>
{!! Form::close() !!}
</section>
@endsection
@section('javascript')
<script type="text/javascript">
	$(document).ready( function(){
		$('.paid_on').datepicker();
		$('.cheque_date').datepicker();
	});
	
	__page_leave_confirmation('#add_expense_form');
	$(document).on('change', 'input#final_total, input.payment-amount', function() {
		calculateExpensePaymentDue();
	});

	function calculateExpensePaymentDue() {
		var final_total = __read_number($('input#final_total'));
		var payment_amount = __read_number($('input.payment-amount'));
		var payment_due = final_total - payment_amount;
		$('#payment_due').text(__currency_trans_from_en(payment_due, true, false));
	}

	$(document).on('change', '#recur_interval_type', function() {
	    if ($(this).val() == 'months') {
	        $('.recur_repeat_on_div').removeClass('hide');
	    } else {
	        $('.recur_repeat_on_div').addClass('hide');
	    }
	});

	$('#is_refund').on('ifChecked', function(event){
		$('#recur_expense_div').addClass('hide');
	});
	$('#is_refund').on('ifUnchecked', function(event){
		$('#recur_expense_div').removeClass('hide');
	});

	$(document).on('change', '.payment_types_dropdown, #location_id', function(e) {
	    // var default_accounts = $('select#location_id').length ? 
	    //             $('select#location_id')
	    //             .find(':selected')
	    //             .data('default_payment_accounts') : [];
	    // var payment_types_dropdown = $('.payment_types_dropdown');
	    // var payment_type = payment_types_dropdown.val();
	    // if (payment_type) {
	    //     var default_account = default_accounts && default_accounts[payment_type]['account'] ? 
	    //         default_accounts[payment_type]['account'] : '';
	    //     var payment_row = payment_types_dropdown.closest('.payment_row');
	    //     var row_index = payment_row.find('.payment_row_index').val();

	    //     var account_dropdown = payment_row.find('select#account_' + row_index);
	    //     if (account_dropdown.length && default_accounts) {
	    //         account_dropdown.val(default_account);
	    //         account_dropdown.change();
	    //     }
	    // }
	});
	$(document).on('change','#expense_for_type',function(){
		var type = $(this).find(":selected").val();
		if (type == '') {
			type = 'none';
		}
		$.ajax({
			method: 'GET',
			url: '/get-user-list-with-type/'+type,
			dataType: 'json',
			success: function(result) {
				var options = [];
				if (result.success == true) {
					$.each(result.users,function(key,value){
						console.log(key);
						console.log(value);
						options.push({
							text: value,
							id: key
						});
					})
					$("#contact_id").empty().select2({
						data: options
					});
				} else {
					toastr.error(result.msg);
				}
			},
		});
	})
	$(document).on('input','#final_total',function(){
		$('#amount_0').val($(this).val());
	})
	$(document).on('input','#amount_0',function(){
		$('#final_total').val($(this).val());
	})
	$(document).on('change','.expense_category_id',function(){
		var text = $(this).find(":selected").text();
		$('.expense_title').val(text);
	})
	$(document).on('change','.expense_type',function(){
		var val = $(this).find(":selected").val();
		$("#method_0").empty();
		if (val == 'pettycash-expense') {
			$('#account_0').val(1).change();
			$('#method_0').append('<option value="cash">Cash</option>');
		}else{
			$('#account_0').val(2).change();
			$('#method_0').append('<option value="cash">Cash</option>');
			$('#method_0').append('<option value="cheque">Cheque</option>');
			$('#method_0').append('<option value="bank_transfer">Bank Transfer</option>');
		}
		$('#method_0').trigger('change');
	})
</script>
@endsection