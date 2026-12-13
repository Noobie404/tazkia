@extends('layouts.app')
@section('title', 'Collection Report Detailed')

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
    <h1>{{ __('lang_v1.sell_payment_list')}} Detailed</h1>
</section>

<!-- Main content -->
<section class="content no-print">
    <div class="row">
        <div class="col-md-12">
           @component('components.filters', ['title' => __('report.filters')])
              {!! Form::open(['url' => '#', 'method' => 'get', 'id' => 'sell_payment_list_detailed_form' ]) !!}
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
                    <table class="table table-bordered table-striped ajax_view" id="sell_payment_list_detailed_table">
                        <thead>
                            <tr>
                                <th>@lang('sale.sl')</th>
                                <th>@lang('contact.customer_id')</th>
                                <th>@lang('contact.customer')</th>
                                <th>@lang('contact.employee_name')</th>
                                <th>@lang('sale.invoice_no')</th>
                                <th>@lang('sale.paid_amount')</th>
                                <th>Qty</th>
                                <th>Product</th>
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
                                <td colspan="5"><strong>@lang('sale.total'):</strong></td>
                                <td><span class="display_currency" id="footer_total_amount" data-currency_symbol ="true"></span></td>
                                <td><span class="" id="footer_total_qty" data-currency_symbol ="false"></span></td>
                                <td colspan="8"></td>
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
        $('#sell_payment_list_detailed_form #search_product').keyup(function() {
            if (
                $(this)
                    .val()
                    .trim() == ''
            ) {
                $('#sell_payment_list_detailed_form #variation_id')
                    .val('')
                    .change();
            }
        });
    </script>
@endsection