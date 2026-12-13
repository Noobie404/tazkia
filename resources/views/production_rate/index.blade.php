@extends('layouts.app')
@section('title', __('office.production_rates'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang( 'office.production_rates' ) ({{ strtoupper(request()->get('type')) }})
    </h1>
</section>

<!-- Main content -->
<section class="content">
    @component('components.widget', ['class' => 'box-primary'])
        @can('user.create')
            @slot('tool')
                <div class="production_rate_entry">
                    <div class="row">
                        <div class="col-md-3">
                            <label for="">{{ __('sale.production_rate') }}</label>
                            {!! Form::number('production_rate', request()->get('type') == 'daily' ? $production_rate->production_rate_daily : $production_rate->production_rate_weekly, ['class' => 'form-control production_rate']) !!}
                        </div>
                        <div class="col-md-3">
                            <label for="">{{ __('sale.last_updated_at') }}</label>
                            <p>{{ @format_datetime($production_rate->stock_entry_at) }}</p>
                            
                        </div>
                        <div class="offset-md-7 col-md-2">
                            <div class="box-tools">
                                <a class="btn btn-block btn-primary" href="{{action('ProductionRateController@create')}}">
                                <i class="fa fa-plus"></i> @lang('messages.add')</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endslot
        @endcan
        @can('user.view')
        {!! Form::open(['url' => route('storeStock'), 'method' => 'post', 'id' => 'stock_entry_form']) !!}

            <div class="table-responsive p-1">
                <table class="table table-bordered table-striped" id="production_rate_table">
                    <thead>
                        <tr>
                            <th>@lang('lang_v1.image')</th>
                            <th>@lang('sale.product')</th>
                            <th>@lang('sale.production_rate')</th>
                            <th>@lang('sale.est_production')</th>
                            <th>@lang('sale.production_qty')</th>
                            <th>@lang('sale.unit_price')</th>
                            <th>@lang('sale.status')</th>
                            <th>@lang('messages.action' )</th>
                        </tr>
                    </thead>
                </table>
            </div>
            <div class="row">
                <div class="col-sm-12 text-center mt-5">
                    <button type="submit" id="submit-production-rate" class="btn btn-primary btn-big">@lang('messages.save')</button>
                </div>
            </div>
        {!! Form::close() !!}
        @endcan
    @endcomponent

    <div class="modal fade production_info_modal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
    </div>

</section>
<!-- /.content -->

@endsection
@section('javascript')
    <script>
        $(document).ready( function(){
            // Production rate Management
            var production_rate_table = $('#production_rate_table').DataTable({
                processing: true,
                serverSide: true,
                lengthMenu: [
                    [-1],
                    ['All'],
                ],
                "ajax": {
                    "url": "/production-rate-management",
                    "data": function ( d ) {
                        d.type = `{{ request()->get('type') }}`;
                        d = __datatable_ajax_callback(d);
                    }
                },
                columnDefs: [
                    {
                        targets: 3,
                        orderable: false,
                        searchable: false,
                    }
                ],
                columns: [
                    { data: 'image' },
                    { data: 'product' },
                    { data: 'production_rate' },
                    { data: 'est_production' },
                    { data: 'production' },
                    { data: 'unit_price' },
                    { data: 'status' },
                    { data: 'action' }
                ]
            });
            $('div.production_info_modal').on('shown.bs.modal', function(e) {
                $('form#production_info_form').validate({
                        submitHandler: function(form) {
                            e.preventDefault();
                            var data = $(form).serialize();
                            $.ajax({
                                method: $(form).attr('method'),
                                url: $(form).attr('action'),
                                dataType: 'json',
                                data: data,
                                success: function(result) {
                                    if (result.success == true) {
                                        $('div.production_info_modal').modal('hide');
                                        toastr.success(result.msg);
                                        production_rate_table.ajax.reload();
                                    } else {
                                        toastr.error(result.msg);
                                    }
                                },
                            });
                        }
                    })
                    .submit(function(e) {
                        e.preventDefault();
                    })
            });
            $(document).on('click', 'button.delete_production_button', function() {
                swal({
                    title: LANG.sure,
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then(willDelete => {
                    if (willDelete) {
                        var href = $(this).data('href');
                        var data = $(this).serialize();
                        $.ajax({
                            method: 'DELETE',
                            url: href,
                            dataType: 'json',
                            data: data,
                            success: function(result) {
                                if (result.success == true) {
                                    toastr.success(result.msg);
                                    production_rate_table.ajax.reload();
                                } else {
                                    toastr.error(result.msg);
                                }
                            },
                        });
                    }
                });
            });
            $(document).on('input','.production_rate',function () {
                var value = $(this).val();
                var type = `{{ request()->get('type') }}`;
                $.ajax({
                    type:'get',
                    url:'{{ url("production-rate-management/update-rate") }}'+'/'+value+'/'+type,
                    async :true,
                    beforeSend: function () {
                        $("body").css("cursor", "progress");
                    },
                    success: function (result) {
                        if(result.success){
                            // $('#shipping_charges').val(result.cost).trigger("change");
                            production_rate_table.ajax.reload();
                        } else {
                            toastr.error(result.msg);
                        }
                    },
                    complete: function (data) {
                        $("body").css("cursor", "default");
                    }
                });
            })
            $(document).on('input','.actual_production_rate',function () {
                var value = $(this).val();
                var id = $(this).data('id');
                var the = $(this);
                $.ajax({
                    type:'get',
                    url:'{{ url("production-rate-management/update-actual-production") }}'+'/'+id+'/'+value,
                    async :true,
                    beforeSend: function () {
                        $("body").css("cursor", "progress");
                    },
                    success: function (result) {
                        if(result.success){
                            // production_rate_table.ajax.reload();

                            var est_val = parseFloat(the.closest('tr').find('td:eq(3)').text());
                            var curr_val = the.val();
                            var status = '';
                            if(est_val > curr_val){
                                status = '<span class="label bg-yellow ">Below expectation</span>';
                            }else if(est_val == curr_val){
                                status = '<span class="label bg-light-green ">Expectation Met</span>';
                            }else{
                                status = '<span class="label bg-green ">Above expectation</span>';
                            }
                            the.closest('tr').find('td:eq(6)').html(status);
                        } else {
                            toastr.error(result.msg);
                        }
                    },
                    complete: function (data) {
                        $("body").css("cursor", "default");
                    }
                });
            })
        });

        //rate form submit
        req_form = $('form#stock_entry_form');
	
        $('button#submit-production-rate').click(function(e) {
            if (req_form.valid()) {
                window.onbeforeunload = null;
                $(this).attr('disabled', true);
                req_form.submit();
            }
        });
    </script>
@endsection