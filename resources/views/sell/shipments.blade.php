@extends('layouts.app')
@section('title', __( 'lang_v1.shipments'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header no-print">
    <h1>@lang( 'lang_v1.shipments')
    </h1>
</section>

<!-- Main content -->
<section class="content no-print">
    @component('components.filters', ['title' => __('report.filters')])
        {{-- <div class="col-md-3">
            <div class="form-group">
                {!! Form::label('sell_list_filter_location_id',  __('purchase.business_location') . ':') !!}

                {!! Form::select('sell_list_filter_location_id', $business_locations, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all') ]); !!}
            </div>
        </div> --}}
        <div class="col-md-3">
            <div class="form-group">
                {!! Form::label('sell_list_filter_customer_id',  __('contact.customer') . ':') !!}
                {!! Form::select('sell_list_filter_customer_id', $customers, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all')]); !!}
            </div>
        </div>

        <div class="col-md-3">
            <div class="form-group">
                {!! Form::label('shipment_list_filter_date_range', __('report.date_range') . ':') !!}
                {!! Form::text('shipment_list_filter_date_range', null, ['placeholder' => __('lang_v1.select_a_date_range'), 'class' => 'form-control', 'readonly']); !!}
            </div>
        </div>
        {{-- <div class="col-md-3">
            <div class="form-group">
                {!! Form::label('created_by',  __('report.user') . ':') !!}
                {!! Form::select('created_by', $sales_representative, null, ['class' => 'form-control select2', 'style' => 'width:100%']); !!}
            </div>
        </div> --}}
        {{-- <div class="col-md-3">
            <div class="form-group">
                {!! Form::label('sell_list_filter_payment_status',  __('purchase.payment_status') . ':') !!}
                {!! Form::select('sell_list_filter_payment_status', ['paid' => __('lang_v1.paid'), 'due' => __('lang_v1.due'), 'partial' => __('lang_v1.partial'), 'overdue' => __('lang_v1.overdue')], null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all')]); !!}
            </div>
        </div> --}}
        <div class="col-md-3">
            <div class="form-group">
                {!! Form::label('shipping_status',  __('lang_v1.shipping_status') . ':') !!}

                {!! Form::select('shipping_status', $shipping_statuses, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all') ]); !!}
            </div>
        </div>
        {{-- @if(!empty($service_staffs))
            <div class="col-md-3">
                <div class="form-group">
                    {!! Form::label('service_staffs', __('restaurant.service_staff') . ':') !!}
                    {!! Form::select('service_staffs', $service_staffs, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all')]); !!}
                </div>
            </div>
        @endif --}}
    @endcomponent
    @php
        $custom_labels = json_decode(session('business.custom_labels'), true);
    @endphp
    @component('components.widget', ['class' => 'box-primary'])
        @if(auth()->user()->can('access_shipping') ||
         auth()->user()->can('access_own_shipping') ||
          auth()->user()->can('access_commission_agent_shipping') )
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="shipments_table">
                    <thead>
                        <tr>
                            <th>@lang('messages.action')</th>
                            <th>@lang('messages.date')</th>
                            <th>@lang('sale.invoice_no')</th>
                            <th>@lang('sale.customer_name')</th>
                            <th>@lang('shipment_charge.vehicle_name')</th>
                            <th>@lang('lang_v1.quantity')</th>
                            <th>@lang('sale.distance_km')</th>
                            <th>@lang('sale.product_name')</th>
                            <th>@lang('lang_v1.shipping_status')</th>                           
                            {{-- <th>@lang('restaurant.service_staff')</th> --}}
                        </tr>
                    </thead>
                </table>
            </div>
        @endif
    @endcomponent
</section>
<!-- /.content -->
<div class="modal fade payment_modal" tabindex="-1" role="dialog" 
    aria-labelledby="gridSystemModalLabel">
</div>

<div class="modal fade edit_payment_modal" tabindex="-1" role="dialog" 
    aria-labelledby="gridSystemModalLabel">
</div>

<!-- This will be printed -->
<!-- <section class="invoice print_section" id="receipt_section">
</section> -->

@stop

@section('javascript')
<script type="text/javascript">
$(document).ready( function(){
    $('#shipment_list_filter_date_range').daterangepicker({
        ranges: ranges,
        startDate: moment().startOf('month'),
        endDate: moment().endOf('month'),
        autoUpdateInput: true,
        locale: {
            format: moment_date_format,
            cancelLabel: LANG.clear,
            applyLabel: LANG.apply,
            customRangeLabel: LANG.custom_range,
        },
        function(start, end,label) {
            console.log(121);
            $('#shipment_list_filter_date_range').val(
                start.format(moment_date_format) + ' ~ ' + end.format(moment_date_format)
            );
            expense_table.ajax.reload();
        }
    });
    $('#shipment_list_filter_date_range').on('apply.daterangepicker', function(ev, picker) {
        $(this).val(
            picker.startDate.format(moment_date_format) +
                ' ~ ' +
                picker.endDate.format(moment_date_format)
        );
    });

    $('#shipment_list_filter_date_range').on('cancel.daterangepicker', function(ev, picker) {
        $(this).val('');
    });
    //Date range as a button
    // $('#shipment_list_filter_date_range').daterangepicker(
    //     dateRangeSettings,
    //     function (start, end) {
    //         $('#shipment_list_filter_date_range').val(start.format(moment_date_format) + ' ~ ' + end.format(moment_date_format));
    //         sell_table.ajax.reload();
    //     }
    // );
    $('#shipment_list_filter_date_range').on('cancel.daterangepicker', function(ev, picker) {
        $('#shipment_list_filter_date_range').val('');
        sell_table.ajax.reload();
    });

    var shipments_table = $('#shipments_table').DataTable({
        processing: true,
        serverSide: true,
        aaSorting: [[1, 'desc']],
        scrollY:        "75vh",
        scrollX:        true,
        scrollCollapse: true,
        "ajax": {
            "url": "/shipments",
            "data": function ( d ) {
                if($('#shipment_list_filter_date_range').val()) {
                    var start = $('#shipment_list_filter_date_range').data('daterangepicker').startDate.format('YYYY-MM-DD');
                    var end = $('#shipment_list_filter_date_range').data('daterangepicker').endDate.format('YYYY-MM-DD');
                    d.start_date = start;
                    d.end_date = end;
                }
                d.customer_id = $('#sell_list_filter_customer_id').val();
                d.shipping_status = $('#shipping_status').val();
            }
        },
        columns: [
            { data: 'action',name:'action' },
            { data: 'shipment_date',name:'shipment_date' },
            { data: 'invoice_no',name:'invoice_no' },
            { data: 'conatact_name',name:'conatact_name' },
            { data: 'vehicle_name',name:'vehicle_name' },
            { data: 'quantity',name:'quantity' },
            { data: 'distance',name:'distance' },
            { data: 'product',name:'product' },
            { 
                data: 'shipping_status',
                name:'shipping_status',
                color:'shipping_status_color',
                render: function(data, type, row) {
                    
                    return '<span class="label '+ row.shipping_status_color +'">' + data + '</span>';
                    
                }
            },
        ],
        "fnDrawCallback": function (oSettings) {
            __currency_convert_recursively($('#shipments_table'));
        },
    });


    $(document).on('change', '#sell_list_filter_location_id, #sell_list_filter_customer_id, #sell_list_filter_payment_status, #created_by, #shipping_status, #service_staffs',  function() {
        shipments_table.ajax.reload();
    });
});
</script>
<script src="{{ asset('js/payment.js?v=' . $asset_v) }}"></script>
@endsection