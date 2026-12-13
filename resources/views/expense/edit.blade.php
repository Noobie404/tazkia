@extends('layouts.app')
@section('title', __('expense.edit_expense'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
  <h1>@lang('expense.edit_expense')</h1>
</section>

<!-- Main content -->
<section class="content">
  {!! Form::open(['url' => action('ExpenseController@update', [$expense->id]), 'method' => 'PUT', 'id' =>
  'add_expense_form', 'files' => true ]) !!}
  <div class="box box-solid">
    <div class="box-body">
      @php
        $row_index = 0;
        $col_class = 'col-sm-6';
        if(!empty($accounts)){
          $col_class = 'col-sm-3';
        }
        $readonly = $payment_line['method'] == 'advance' ? true : false;
      @endphp
      <input type="hidden" class="payment_row_index" value="{{ $row_index }}">
      <div class="row">
        <div class="payment_row">
          <div class="col-sm-3 hide">
            <div class="form-group">
              {!! Form::label('location_id', __('purchase.business_location').':*') !!}
              {!! Form::select('location_id', $business_locations, $expense->location_id, ['class' => 'form-control
              select2', 'placeholder' => __('messages.please_select'), 'required']); !!}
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
              {!! Form::select('expense_type', $expense_type, $expense->expense_type, ['class' =>
              'form-control select2', 'placeholder' => __('messages.please_select'),'required']); !!}
            </div>
          </div>
          <div class="col-sm-3 hide">
            <div class="form-group">
              {!! Form::label('expense_title', __('expense.expense_title').':') !!}
              {!! Form::text('expense_title', $expense->expense_title ?? null, ['class' => 'form-control expense_title', 'placeholder' => __('expense.insert_title')]); !!}
            </div>
          </div>
          <div class="col-sm-3">
            <div class="form-group">
              {!! Form::label('expense_category_id', __('expense.expense_category').':') !!}
              {!! Form::select('expense_category_id', $expense_categories, $expense->expense_category_id, ['class' =>
              'form-control select2', 'placeholder' => __('messages.please_select')]); !!}
            </div>
          </div>
          <div class="col-sm-3">
            <div class="form-group">
              {!! Form::label('expense_sub_category_id', __('expense.expense_sub_category').':') !!}
              {!! Form::select('expense_sub_category_id', $expense_sub_categories ?? array(), $expense->expense_sub_category_id ?? null, ['class' => 'form-control select2 expense_sub_category_id', 'placeholder' => __('messages.please_select')]); !!}
            </div>
          </div>        
          <div class="col-sm-3 hide">
            <div class="form-group">
              {!! Form::label('ref_no', __('purchase.ref_no').':*') !!}
              {!! Form::text('ref_no', $expense->ref_no, ['class' => 'form-control', 'required']); !!}
              <p class="help-block">
                @lang('lang_v1.leave_empty_to_autogenerate')
              </p>
            </div>
          </div>
                      
          <div class="col-sm-3 hide">
            <div class="form-group">
              {!! Form::label('expense_for_type', __('expense.expense_for').':') !!}
              @show_tooltip(__('tooltip.expense_for'))
              {!! Form::select('expense_for_type', $all_users_types, $expense->expense_for_type, ['class' => 'form-control
              select2', 'placeholder' => __('messages.please_select')]); !!}
            </div>
          </div>
          <div class="col-sm-3 hide">
            <div class="form-group">
              {!! Form::label('contact_id', __('lang_v1.expense_for_contact').':') !!}
              {!! Form::select('contact_id', $users, $expense->expense_for, ['class' => 'form-control select2',
              'placeholder' => __('messages.please_select')]); !!}
            </div>
          </div>
          <div class="col-sm-3">
            <div class="form-group">
              {!! Form::label('expense_payment_to', __('lang_v1.payment_to').':') !!}
              {!! Form::text('expense_payment_to', $expense->expense_payment_to ?? null, ['class' => 'form-control','placeholder' => __('lang_v1.payment_to')]); !!}
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              {!! Form::label('employee', __('contact.employees') . ':*') !!}
              {!! Form::select('employee', $employees ?? [], $expense->employee_id ?? null, ['class' => 'form-control select2', 'placeholder' => __('messages.please_select'), 'required']); !!}
            </div>
          </div>
          <div class="col-sm-3 hide">
            <div class="form-group">
              {!! Form::label('final_total', __('sale.total_amount') . ':*') !!}
              <div class="input-group">
                <span class="input-group-addon">
                  <i class="fas fa-money-bill-alt"></i>
                </span>
                {!! Form::text('final_total', @num_format($expense->final_total), ['class' => 'form-control input_number',
                'placeholder' => __('sale.total_amount'), 'required']); !!}
              </div>            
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
          <div class="col-sm-3">
            <div class="form-group">
              {!! Form::label('transaction_date', __('messages.date') . ':*') !!}
              <div class="input-group">
                <span class="input-group-addon">
                  <i class="fa fa-calendar"></i>
                </span>
                {!! Form::text('transaction_date', @format_date($expense->transaction_date), ['class' =>
                'form-control', 'required', 'id' => 'expense_transaction_date']); !!}
              </div>
            </div>
          </div> 
          <div class="{{ $col_class }}">
            <div class="form-group">
              {!! Form::label("method_$row_index" , __('lang_v1.payment_method') . ':*') !!}
              <div class="input-group">
                <span class="input-group-addon">
                  <i class="fas fa-money-bill-alt"></i>
                </span>
                @php
                  $_payment_method = empty($payment_line['method']) && array_key_exists('cash', $payment_types) ? 'cash' : $payment_line['method'];
                @endphp
                {!! Form::select("payment[$row_index][method]", $payment_types, $_payment_method, ['class' => 'form-control col-md-12 payment_types_dropdown', 'required', 'id' => !$readonly ? "method_$row_index" : "method_advance_$row_index", 'style' => 'width:100%;', 'disabled' => $readonly]); !!}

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
              {!! Form::select('tax_id', $taxes['tax_rates'], $expense->tax_id, ['class' => 'form-control'],
              $taxes['attributes']); !!}

              <input type="hidden" name="tax_calculation_amount" id="tax_calculation_amount" value="0">
            </div>
          </div>
        </div> --}}
        
        <div class="clearfix"></div>
        <div class="col-sm-3">
          <div class="form-group">
            {!! Form::label('additional_notes', __('expense.expense_note') . ':') !!}
            {!! Form::textarea('additional_notes', $expense->additional_notes, ['class' => 'form-control', 'rows' => 1]); !!}
          </div>
        </div>
        <div class="col-sm-3 hide">
          <div class="form-group">
            {!! Form::label('document', __('purchase.attach_document') . ':') !!}
            {!! Form::file('document', ['id' => 'upload_document', 'accept' => implode(',',
            array_keys(config('constants.document_upload_mimes_types')))]); !!}
            <small><p class="help-block">@lang('purchase.max_file_size', ['size' => (config('constants.document_size_limit') /
              1000000)])
              @includeIf('components.document_help_text')</p></small>
          </div>
        </div>         
      </div>
    </div>
  </div>
  <!--box end-->
  {{-- @include('expense.recur_expense_form_part') --}}
  <div class="col-sm-12 text-center">
    <button type="submit" class="btn btn-primary btn-big">@lang('messages.update')</button>
  </div>

  {!! Form::close() !!}
</section>
@stop
@section('javascript')
<script type="text/javascript">
  __page_leave_confirmation('#add_expense_form');

  $(document).on('change', '#expense_for_type', function () {
    var type = $(this).find(":selected").val();
    if (type == '') {
      type = 'none';
    }
    $.ajax({
      method: 'GET',
      url: '/get-user-list-with-type/' + type,
      dataType: 'json',
      success: function (result) {
        var options = [];
        if (result.success == true) {
          $.each(result.users, function (key, value) {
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
  $(document).on('change', 'input#final_total, input.payment-amount', function() {
    calculateExpensePaymentDue();
  });
  function calculateExpensePaymentDue() {
    var final_total = __read_number($('input#final_total'));
    var payment_amount = __read_number($('input.payment-amount'));
    var payment_due = final_total - payment_amount;
    $('#payment_due').text(__currency_trans_from_en(payment_due, true, false));
  }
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
    if (val == 'pettycash-expense') {
      $('#account_0').val(1).change();
    }else{
      $('#account_0').val(2).change();
    }
  })
</script>
@endsection