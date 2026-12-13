@extends('layouts.app')
@section('title', __('attendance.attendance_management'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang('attendance.attendance_management')
    </h1>
</section>

<!-- Main content -->
<section class="content">
    @component('components.widget', ['class' => 'box-primary'])
    @can('user.create')
    @slot('tool')
    {{-- <div class="production_rate_entry">
        <div class="row">
            <div class="col-md-3">
                <label for="">{{ __('sale.production_rate') }}</label>
                {!! Form::number('production_rate', request()->get('type') == 'daily' ?
                $production_rate->production_rate_daily : $production_rate->production_rate_weekly, ['class' =>
                'form-control production_rate']) !!}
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
    </div> --}}
    @endslot
    @endcan
    @can('attendnace.view')
    <div class="row">
        <div class="offset-md-4 col-md-4">
            <div class="form-group">
                {!! Form::label('dateRange', __('lang_v1.select_a_date_range').':' ) !!}
                {!! Form::text('dateRange', @format_date(date('Y-m-d')) ?? null, ['class' => 'form-control dob-date-picker','placeholder' => __('messages.please_enter')]); !!}
            </div>
        </div>
    </div>
    <hr>
    <div class="table-responsive p-1">
        <table class="table table-bordered table-striped" id="attendance_management_table">
            <thead>
                <tr>
                    <th>@lang('lang_v1.sl')</th>
                    <th>@lang('office.full_name' )</th>
                    <th>@lang('lang_v1.email')</th>
                    <th>@lang('lang_v1.Employee_type')</th>
                    <th>@lang('attendance.leave_category')</th>
                    <th>@lang('attendance.check_in')</th>
                    <th>@lang('attendance.check_out')</th>
                    <th width="150px">@lang( 'messages.action' )</th>
                </tr>
            </thead>
        </table>
    </div>
    @endcan
    @endcomponent

    <div class="modal fade production_info_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
    </div>

</section>
<!-- /.content -->
<div class="modal fade" id="modal-sm">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header settime">
                <h4 class="modal-title">{{ __('Set Time') }} </h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            {!! Form::open(['url' => action('AttendanceController@postTimeSet'), 'method' => 'post', 'id' => 'punch_in_out_form' ]) !!}
            <div class="modal-body">
                
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" id="modal-close-btn" class="btn btn-default" data-dismiss="modal">{{ __('Close') }}</button>
                <button type="submit" id="modal-submit-btn" class="btn btn-primary">{{ __('Save changes') }}</button>
            </div>
            {!! Form::close() !!}
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- ================================/.modal =============================-->
@endsection

@section('javascript')
<script>
    $(document).ready(function () {
        var leave_category_array = <?php echo json_encode($leave_category_array) ?>;// don't use quotes
        
        // Production rate Management
        var attendance_management_table = $('#attendance_management_table').DataTable({
            processing: true,
            serverSide: true,
            lengthMenu: [
                [-1],
                ['All'],
            ],
            "ajax": {
                "url": "/attendance-management",
                "data": function (d) {
                    d.date = $('#dateRange').val();
                    d = __datatable_ajax_callback(d);
                }
            },
            columnDefs: [{
                targets: 3,
                orderable: false,
                searchable: false,
            }],
            columns: [
                { data: 'id',searchable: false,sortable:false,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {data: 'full_name'},
                {data: 'email'},
                {data: 'type'},
                // {data: 'leave_category'},
                { data: 'leave_category',name:'leave_category_id',searchable: false,sortable:false,
                    render: function(data, type, row) {
                        // console.log(data);
                        // if (!data) {
                        //     return '-----';
                        // }else{
                        //     return data;
                        // }
                        // return data;
                        return buildDropdown(row.leave_category_id);
                    }
                },
                { data: 'check_in',searchable: false,sortable:false,
                    render: function(data, type, row) {
                        if (!data) {
                            return '-----';
                        }else{
                            return data;
                        }
                    }
                },
                { data: 'check_out',searchable: false,sortable:false,
                    render: function(data, type, row) {
                        if (!data) {
                            return '-----';
                        }else{
                            return data;
                        }
                    }
                },
                {data: 'action'}
            ],
            "footerCallback": function ( row, data, start, end, display ) {
                if (attendance_management_table.ajax.json().is_holiday == 1) {
                    toastr.error('you chose a holiday !');
                }
            },
        });
        $(document).on('click', '.punch_in_out_btn', function () {
            var value = $(this).val();
            var type = $(this).data('type');
            var employee_id = $(this).data('employee_id');
            var attendance_id = $(this).data('attendance_id');
            var date = $('#dateRange').val();
            $('#modal-sm .modal-body').html('');
            $.ajax({
                type: 'post',
                url: '{{ url("get-punch-data") }}',
                data:{
                    type:type,
                    employee_id:employee_id,
                    attendance_id:attendance_id,
                    date:date,
                },
                async: true,
                beforeSend: function () {
                    $("body").css("cursor", "progress");
                },
                success: function (result) {
                    if (result.success) {
                        $('#modal-sm .modal-body').html(result.html);
                        // attendance_management_table.ajax.reload();
                    } else {
                        toastr.error(result.msg);
                    }
                },
                complete: function (data) {
                    $("body").css("cursor", "default");
                }
            });
        })
        $(document).on('change','#dateRange',function(){
            attendance_management_table.ajax.reload();
        })

        //rate form submit
        req_form = $('form#stock_entry_form');

        $('button#submit-production-rate').click(function (e) {
            if (req_form.valid()) {
                window.onbeforeunload = null;
                $(this).attr('disabled', true);
                req_form.submit();
            }
        });
        $('.dob-date-picker').datepicker({
            autoclose: true,
        });
        $('.punch_in_out').datetimepicker({
            format: moment_date_format + ' ' + moment_time_format,
            ignoreReadonly: true,
        });
        $("#punch_in_out_form").submit(function(e) {
            e.preventDefault();
            var form = $(this);
            var actionUrl = form.attr('action');
            $.ajax({
                type: "POST",
                url: actionUrl,
                data: form.serialize(),
                success: function(result){
                    if (result.success == true) {
                        toastr.success(result.msg);
                        attendance_management_table.ajax.reload();
                    } else {
                        toastr.error(result.msg);
                    }
                },
                complete(){
                    $("#modal-submit-btn").attr('disabled',false);
                    $("#modal-close-btn").click();
                }
            });
        });
        function buildDropdown(id) {
            var dropdown = "<select class='form-control sick_leave'>"+"<option value=''>Please Select</option>";
            $.each(leave_category_array, function(key, value) {
                if (id == key) {
                    var option = "<option value=\"" + key + "\" selected>" + value + "</option>";
                }else{
                    var option = "<option value=\"" + key + "\">" + value + "</option>";
                }
                dropdown += option;
            });
            dropdown += "</select>";
            return dropdown;
        }
        $(document).on('change','.sick_leave',function(){
            var id = $(this).closest('tr').find('.punch_in_out_btn').data('attendance_id');
            var value = $(this).find(':selected').val();
            $.ajax({
                type: "POST",
                url: '/update-leave',
                data: {
                    id:id,
                    value:value
                },
                success: function(result){
                    if (result.success == true) {
                        toastr.success(result.msg);
                        attendance_management_table.ajax.reload();
                    } else {
                        toastr.error(result.msg);
                    }
                }
            })
        })
    });
</script>
@endsection