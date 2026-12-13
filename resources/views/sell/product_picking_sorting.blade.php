@extends('layouts.app')
@section('title', __('lang_v1.picking_sorting'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>{{ __('lang_v1.picking_sorting')}}</h1>
</section>

<!-- Main content -->
<section class="content">
    @component('components.filters', ['title' => __('report.filters')])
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
                {!! Form::label('category_id', __('product.category') . ':') !!}
                {!! Form::select('category_id', $categories, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'id' => 'psr_filter_category_id', 'placeholder' => __('lang_v1.all')]); !!}
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                {!! Form::label('brand_id', __('product.brand') . ':') !!}
                {!! Form::select('brand_id', $brands, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'id' => 'psr_filter_brand_id', 'placeholder' => __('lang_v1.all')]); !!}
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                {!! Form::label('product_sr_date_filter', __('report.date_range') . ':') !!}
                {!! Form::text('date_range', null, ['placeholder' => __('lang_v1.select_a_date_range'), 'class' => 'form-control', 'id' => 'product_sr_date_filter']); !!}
            </div>
        </div>
        <div class="col-md-3 hide">
            {!! Form::label('product_sr_start_time', __('lang_v1.time_range') . ':') !!}
            @php
                $startDay = Carbon::now()->startOfDay();
                $endDay   = $startDay->copy()->endOfDay();
                // Must match moment_time_format, which the JS uses to parse these fields
                $sr_time_format = session('business.time_format') == 12 ? 'h:i A' : 'H:i';
            @endphp
            <div class="form-group">
                {!! Form::text('start_time', $startDay->format($sr_time_format), ['style' => __('lang_v1.select_a_date_range'), 'class' => 'form-control width-50 f-left', 'id' => 'product_sr_start_time']); !!}
                {!! Form::text('end_time', $endDay->format($sr_time_format), ['class' => 'form-control width-50 f-left', 'id' => 'product_sr_end_time']); !!}
            </div>
        </div>
    @endcomponent
    @component('components.widget', ['class' => 'box-primary', 'title' => __( 'lang_v1.picking_sorting')])
    <table class="table table-bordered table-striped" id="picking_sorting_table">
        <thead>
            <tr>                                        
                <th>@lang('product.sku')</th>
                <th>@lang('sale.product')</th>
                <th>@lang('product.size')</th>
                <th>@lang('product.unit')</th>
                <th>@lang('product.brand')</th>
                <th>@lang('product.category')</th>
                <th>@lang('sale.qty')</th>
            </tr>
        </thead>
        <tbody></tbody>
        <tfoot>
            <tr class="bg-gray font-17 footer-total text-center">
                <td colspan="6"><strong>@lang('sale.total'):</strong></td>
                <td><span class="display_currency" id="footer_subtotal" data-currency_symbol ="true"></span></td>
            </tr>
        </tfoot>
    </table>
    @endcomponent
</section>
@endsection

@section('javascript')
    <script type="text/javascript">
    $(document).ready( function(){

        $('#product_sr_date_filter').daterangepicker(
            dateRangeSettings, 
            function(start, end) {
                $('#product_sr_date_filter').val(
                    start.format(moment_date_format) + ' ~ ' + end.format(moment_date_format)
                );
                picking_sorting.ajax.reload();
            }
        );
        $('#product_sr_date_filter').on('cancel.daterangepicker', function(ev, picker) {
            $('#product_sr_date_filter').val('');
            picking_sorting.ajax.reload();
        });
        $(
            '#psr_customer_group_id, #psr_filter_category_id, #psr_filter_brand_id, #picking_sorting_form #variation_id, #picking_sorting_form #location_id, #picking_sorting_form #customer_id, #picking_sorting_form #employee_id, #picking_sorting_form #region_id'
        ).change(function() {
            picking_sorting.ajax.reload();
        });
        picking_sorting = $('#picking_sorting_table').DataTable({
            processing: true,
            serverSide: true,
            // aaSorting: [[1, 'asc']],
            ajax: {
                url: '/sells/picking-sorting',
                data: function(d) {
                    var start = '';
                    var end = '';
                    var start_time = $('#product_sr_start_time').val();
                    var end_time = $('#product_sr_end_time').val();

                    if ($('#product_sr_date_filter').val()) {
                        start = $('input#product_sr_date_filter')
                            .data('daterangepicker')
                            .startDate.format('YYYY-MM-DD');

                        start = moment(start + " " + start_time, "YYYY-MM-DD" + " " + moment_time_format).format('YYYY-MM-DD HH:mm');
                        end = $('input#product_sr_date_filter')
                            .data('daterangepicker')
                            .endDate.format('YYYY-MM-DD');
                        end = moment(end + " " + end_time, "YYYY-MM-DD" + " " + moment_time_format).format('YYYY-MM-DD HH:mm');
                    }
                    d.start_date = start;
                    d.end_date = end;

                    d.variation_id = $('#variation_id').val();
                    d.category_id = $('select#psr_filter_category_id').val();
                    d.brand_id = $('select#psr_filter_brand_id').val();
                },
            },
            columns: [            
                { data: 'sub_sku', name: 'v.sub_sku' },
                { data: 'product_name', name: 'p.name' },
                { data: 'size_name', name: 'sizes.name' },
                { data: 'unit', name: 'u.short_name' },
                { data: 'brand_name', name: 'b.name' },
                { data: 'category_name', name: 'c.name' },
                { data: 'sell_qty', name: 'transaction_sell_lines.quantity' },
            ],
            fnDrawCallback: function(oSettings) {
                $('#footer_subtotal').text(
                    sum_table_col($('#picking_sorting_table'), 'row_subtotal')
                );
                // $('#footer_total_sold').html(__sum_stock($('#picking_sorting_table'), 'sell_qty'));
                // __currency_convert_recursively($('#picking_sorting_table'));
            },
        });

        $('#picking_sorting_form #search_product').keyup(function() {
            if (
                $(this)
                    .val()
                    .trim() == ''
            ) {
                $('#picking_sorting_form #variation_id')
                    .val('')
                    .change();
            }
        });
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
    });
    </script>
@endsection