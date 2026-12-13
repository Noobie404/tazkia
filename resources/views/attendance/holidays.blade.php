@extends('layouts.app')
@section('title', __('attendance.holiday_management'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang('attendance.holiday_management')
    </h1>
</section>

<!-- Main content -->
<section class="content">
    @component('components.widget', ['class' => 'box-primary'])
        @can('direct_sell.access')
            @slot('tool')
                <div class="box-tools">
                    <button type="button" class="btn btn-primary btn-modal pull-right"
                    data-href="{{action('AttendanceController@createHoliday')}}" data-container=".holiday_info_modal"><i class="fa fa-plus"></i> @lang( 'messages.add' )</button>
                </div>
            @endslot
        @endcan
    @can('attendnace.view')
    <div class="table-responsive p-1">
        <table class="table table-bordered table-striped" id="holiday_management_table">
            <thead>
                <tr>
                    <th>@lang('lang_v1.sl')</th>
                    <th>@lang('attendance.event_name')</th>
                    <th>@lang('lang_v1.date' )</th>
                    <th>@lang('lang_v1.details')</th>
                    <th>@lang('lang_v1.status')</th>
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
<div class="modal fade holiday_info_modal" tabindex="-1" role="dialog" 
    aria-labelledby="gridSystemModalLabel">
</div>
<!-- ================================/.modal =============================-->
@endsection
@section('javascript')
<script>
    $(document).ready(function () {
        // Production rate Management
        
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
                        // holiday_management_table.ajax.reload();
                    } else {
                        toastr.error(result.msg);
                    }
                },
                complete: function (data) {
                    $("body").css("cursor", "default");
                }
            });
        })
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
                        holiday_management_table.ajax.reload();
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
    });
</script>
@endsection