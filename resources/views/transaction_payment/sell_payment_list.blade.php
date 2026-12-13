@extends('layouts.app')
@section('title', __('lang_v1.sell_payment_list'))

@section('content')
<style>
    .form-group {margin-bottom: 5px;}
    .extended_product_add_section{display: inline-block;width: 70%;padding: 6px 6px;}
    .nested_col{position: relative;display: flex;padding-left: 5px;}
    .extended_shipment_section .col-md {padding: 0px 2px;}
    .append_section{border: 1px solid #ccc}
</style>
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>{{ __('lang_v1.sell_payment_list')}}</h1>
</section>

<!-- Main content -->
<section class="content no-print">
    <div class="row">
        <div class="col-md-12">
            @component('components.filters', ['title' => __('lang_v1.money_receive')])
                <div id="customer_info" class="col-md-12" style="display: none">
                    <small><b>Customer : </b><span class="cus_name"></span></small><br>
                    <small><b>Address : </b><span class="cus_address"></span></small>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        {!! Form::label('transaction_id_', __('lang_v1.select_invoice') . ':') !!}
                        {!! Form::select('transaction_id_', $invoice_list, null, ['class' => 'form-control select2', 'placeholder' => __('messages.please_select'), 'required']); !!}
                    </div>
                </div>   
                <div class="payment_form">
                    @include('transaction_payment.payment_row_html')
                </div>
            @endcomponent
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
           @component('components.filters', ['title' => __('report.filters')])
              {!! Form::open(['url' => '#', 'method' => 'get', 'id' => 'sell_payment_list_form' ]) !!}
              <div class="col-md-3">
                <div class="form-group">
                {!! Form::label('search_product', __('lang_v1.search_product') . ':') !!}
                    <div class="input-group">
                        <span class="input-group-addon">
                            <i class="fa fa-search"></i>
                        </span>
                        <input type="hidden" value="" id="variation_id">
                        {!! Form::text('search_product', null, ['class' => 'form-control', 'id' => 'search_product', 'placeholder' => __('lang_v1.search_product_placeholder'), 'autofocus']); !!}
                    </div>
                </div>
            </div>  
                <div class="col-md-3">
                    <div class="form-group">
                        {!! Form::label('customer_id', __('contact.customer') . ':') !!}
                        <div class="input-group">
                            <span class="input-group-addon">
                                <i class="fa fa-user"></i>
                            </span>
                            {!! Form::select('customer_id', $customers, null, ['class' => 'form-control select2', 'placeholder' => __('messages.all'), 'required']); !!}
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        {!! Form::label('employee_id', __('contact.employees') . ':') !!}
                        <div class="input-group">
                            <span class="input-group-addon">
                                <i class="fa fa-user"></i>
                            </span>
                            {!! Form::select('employee_id', $employees ?? [], null, ['class' => 'form-control select2', 'placeholder' => __('messages.please_select'), 'required']); !!}
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        {!! Form::label('region_id', __('contact.region') . ':') !!}
                        <div class="input-group">
                            <span class="input-group-addon">
                                <i class="fa fa-user"></i>
                            </span>
                            {!! Form::select('region_id', $region, null, ['class' => 'form-control select2', 'placeholder' => __('messages.please_select'), 'required']); !!}
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        {!! Form::label('payment_brand_id', __('product.brand') . ':') !!}
                        <div class="input-group">
                            <span class="input-group-addon">
                                <i class="fa fa-tag"></i>
                            </span>
                            {!! Form::select('payment_brand_id', $brands, null, ['class' => 'form-control select2', 'placeholder' => __('messages.all'), 'id' => 'payment_brand_id']); !!}
                        </div>
                    </div>
                </div>
                <div class="col-md-3 hide">
                    <div class="form-group">
                        {!! Form::label('location_id', __('purchase.business_location').':') !!}
                        <div class="input-group">
                            <span class="input-group-addon">
                                <i class="fa fa-map-marker"></i>
                            </span>
                            {!! Form::select('location_id', $business_locations, null, ['class' => 'form-control select2', 'placeholder' => __('messages.all'), 'required']); !!}
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        {!! Form::label('payment_types', __('lang_v1.payment_method').':') !!}
                        <div class="input-group">
                            <span class="input-group-addon">
                                <i class="fas fa-money-bill-alt"></i>
                            </span>
                            {!! Form::select('payment_types', $payment_types, null, ['class' => 'form-control select2', 'placeholder' => __('messages.all'), 'required']); !!}
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">

                        {!! Form::label('spr_date_filter', __('report.date_range') . ':') !!}
                        {!! Form::text('date_range', null, ['placeholder' => __('lang_v1.select_a_date_range'), 'class' => 'form-control', 'id' => 'spr_date_filter']); !!}
                    </div>
                </div>
                {!! Form::close() !!}
            @endcomponent
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            @component('components.widget', ['class' => 'box-primary'])
                <div class="table-responsive">
                    <table class="table table-bordered table-striped ajax_view" id="sell_payment_list_table">
                        <thead>
                            <tr>
                                <th>@lang('sale.sl')</th>
                                <th style="width:150px !important">@lang('messages.action')  </th>
                                <th>@lang('contact.customer_id')</th>
                                <th>@lang('contact.customer')</th>
                                <th>@lang('contact.employee_name')</th>
                                <th>@lang('sale.invoice_no')</th>
                                <th>@lang('sale.paid_amount')</th>
                                <th>Qty</th>
                                <th>Product</th>
                                <th>@lang('product.brand')</th>
                                <th>@lang('lang_v1.paid_on')</th>
                                {{-- <th>@lang('purchase.ref_no')</th> --}}
                                {{-- <th>@lang('lang_v1.customer_group')</th> --}}
                                <th>@lang('lang_v1.payment_method')</th>
                                <th>@lang('lang_v1.cheque_no')</th>
                                <th>@lang('lang_v1.cheque_date')</th>
                                <th>@lang('lang_v1.issue_bank')</th>
                                <th>@lang('lang_v1.deposit_bank')</th>
                                <th>@lang('lang_v1.payment_note')</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr class="bg-gray font-17 footer-total text-center">
                                <td colspan="6"><strong>@lang('sale.total'):</strong></td>
                                <td><span class="display_currency" id="footer_total_amount" data-currency_symbol ="true"></span></td>
                                <td><span class="" id="footer_total_qty" data-currency_symbol ="false"></span></td>
                                <td colspan="9"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endcomponent
        </div>
    </div>
</section>
<!-- /.content -->
<div class="modal fade view_register" tabindex="-1" role="dialog" 
    aria-labelledby="gridSystemModalLabel">
</div>
<div class="modal fade payment_modal" tabindex="-1" role="dialog" 
    aria-labelledby="gridSystemModalLabel">
</div>

<div class="modal fade edit_payment_modal" tabindex="-1" role="dialog" 
    aria-labelledby="gridSystemModalLabel">
</div>
@stop

@section('javascript')
    <script src="{{ asset('js/payment.js?v=' . $asset_v) }}"></script>
    <script>
        function countTotal() {
            let sum = 0;
            $('.amount_extended').each(function () {
                sum += Number($(this).val());
            })
            $('#receive_amount').val(sum);
            $('.edit_payment_modal ').find('#amount').val(sum);
            $('.total_due').val(Number($('.total_due').data('due')) - sum);
        }
        $(document).on('click', '.collection_submit', function (e) {
            e.preventDefault();
            var val = $('.payment_types_dropdown').val();
            if (val == 'cheque' || val == 'bank_transfer' || val == 'tds' || val == 'vds') {
                var check = $('#deposit_bank').val();
                if(check == ''){
                    toastr.error('Please select deposite bank !');
                    return false;
                }
            }
            $('#transaction_payment_add_form').submit();
        })
        $(document).ready(function(){
            $('[id*=paid_on]').datepicker();
            $('[id*=cheque_date]').datepicker();
            $(document).on('change','#transaction_id_',function(){
                var transaction_id = $('#transaction_id_').val();
                if (transaction_id) {
                    $.ajax({
                        method: 'GET',
                        url: '/payment-list',
                        data: {
                            transaction_id: transaction_id,
                        },
                        dataType: 'json',
                        success: function(data) {
                            console.log(data.status);
                            if (data.status == 'paid') {
                                toastr.error(data.msg);
                                $('#customer_info').fadeOut();
                            }else if(data.status == 'due'){
                                $('.payment_form').html(data.html_content);
                                $('#transaction_id').val($('#transaction_id_').val());
                                $('[id*=method]').select2();
                                $('[id*=deposit_bank]').select2({'width':'100%'});
                                $('.cus_name').text(data.transaction.contact.name);
                                $('.cus_address').text(data.transaction.shipping_address);
                                $('#customer_info').fadeIn();
                            }else{
                                $('#transaction_id').val('');
                                $('#amount').val(0);
                                $('#customer_info').fadeOut();
                            }
                            $('[id*=paid_on]').datepicker();
                            $('[id*=cheque_date]').datepicker();
                        },
                    });
                }else{
                    $('#transaction_id').val('');
                    $('#amount').val(0);
                    $('#customer_info').fadeOut();
                }
            })
            $(document).on('input','#amount',function(){
                var due = $('#due_hidden').val();
                var amount = __read_number($(this));
                __write_number($('#due'), (due - amount), false, 2);
            })
            $(document).on('change','#deposit_bank',function(){
                var val = $(this).find(':selected').val();
                if (val > 0) {
                    var account_id = $(this).find(':selected').data('account_id');
                    $('#account_id').val(account_id).trigger('change')
                }
            })
        })
        $(document).on('click','.add_product_button', function () {
            $(this).closest('.nested_col').after($(this).closest('.append_section').find('.append_product_section').html());
        })
        $(document).on('input','.amount_extended', function () {
            countTotal();
        })
        $(document).on('click','.delete_product_button', function () {
            if ($(this).closest('.append_section').find('.delete_product_button').length > 2) {
                $(this).closest('.nested_col').remove();
            }
            countTotal();
        })
        if ($('#search_product').length > 0) {
            $('#search_product').autocomplete({
                source: function(request, response) {
                    $.ajax({
                        url: '/purchases/get_products?check_enable_stock=false',
                        dataType: 'json',
                        data: {
                            term: request.term,
                        },
                        success: function(data) {
                            response(
                                $.map(data, function(v, i) {
                                    if (v.variation_id) {
                                        return { label: v.text, value: v.variation_id };
                                    }
                                    return false;
                                })
                            );
                        },
                    });
                },
                minLength: 2,
                select: function(event, ui) {
                    $('#variation_id')
                        .val(ui.item.value)
                        .change();
                    event.preventDefault();
                    $(this).val(ui.item.label);
                },
                focus: function(event, ui) {
                    event.preventDefault();
                    $(this).val(ui.item.label);
                },
            });
        }
        $('#sell_payment_list_form #search_product').keyup(function() {
            if (
                $(this)
                    .val()
                    .trim() == ''
            ) {
                $('#sell_payment_list_form #variation_id')
                    .val('')
                    .change();
            }
        });
        $(document).on('input', '#receive_amount', function(e) {
            var receive_amount = parseFloat($(this).val()) || 0;
            var total_due = parseFloat($('#due_hidden').val()) || 0;
            
            // Calculate total_due from sum of all line dues if due_hidden is not available
            if (total_due === 0) {
                $('.due_extended').each(function() {
                    var line_due = parseFloat($(this).data('due')) || 0;
                    total_due += line_due;
                });
            }
            
            $('.total_due').val(parseFloat($('.total_due').data('due')) - receive_amount);
            
            var allocated = 0;
            var $rows = $('.amount_extended');
            
            // Calculate total of all line dues for proportional distribution
            var total_line_due = 0;
            var line_dues = [];
            
            $rows.each(function (i, r) {
                var row = $(r);
                var line_due = parseFloat(row.closest('.nested_col').find('.due_extended').data('due')) || 0;
                line_dues.push(line_due);
                total_line_due += line_due;
            });

            if (total_line_due > 0) {
                $rows.each(function (i, r) {
                    var row = $(r);
                    var amount = 0;

                    if (i === $rows.length - 1) {
                        amount = receive_amount - allocated;
                    } else {
                        amount = (receive_amount / total_line_due) * line_dues[i];
                        amount = parseFloat(amount.toFixed(2));
                    }
                    
                    row.val(parseFloat(amount).toFixed(2));
                    allocated += parseFloat(amount);
                });
            }
        });
        $(document).on('input', '.amount_extended', function(e) {
            var the = $(this);
            var max = the.attr('max');
            var due = max - Number(the.val())
            // the.closest('.nested_col').find('.due_extended').val(due);
            countTotal();
        });

    </script>
@endsection