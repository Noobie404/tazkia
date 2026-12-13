@extends('layouts.app')
@section('title', __('attendance.attendance_report'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang('attendance.attendance_report')
    </h1>
</section>

<!-- Main content -->
<section class="content">
    @component('components.widget', ['class' => 'box-primary'])
    @can('user.create')
    @slot('tool')
    @endslot
    @endcan
    @can('attendnace.view')
    <div class="row">
        <div class="offset-md-4 col-md-4">
            <div class="form-group">
                {!! Form::label('dateRange', __('lang_v1.select_a_date_range').':' ) !!}
                {!! Form::text('dateRange', date('Y-m'), ['class' => 'form-control dob-date-picker','placeholder' => __('messages.please_enter')]); !!}
            </div>
        </div>
    </div>
    <div class="row">
        <div class="offset-md-4 col-md-4">
            <div class="form-group">
                {!! Form::label('employee_list', __('lang_v1.select_employee').':' ) !!}
                {!! Form::select('employee_list', $employee,null, ['class' => 'form-control select2']) !!}
            </div>
        </div>
    </div>
    <hr>
    @endcan
    <div id="report_body">

    </div>
    @endcomponent

</section>
@endsection
@section('javascript')
<script>
    $(document).ready(function () {
        get_report();

        function get_report() {
            var date = $('#dateRange').val();
            var employee = $('#employee_list').val();
            $.ajax({
                type: "POST",
                url: '{{ url("post-attendance-report") }}',
                data: {
                    date:date,
                    employee:employee,
                },
                success: function(result){
                    if (result.success == true) {
                        // toastr.success(result.msg);
                        $('#report_body').html('');
                        $('#report_body').html(result.html);

                    } else {
                        toastr.error(result.msg);
                    }
                },
                complete(){
                    $("#modal-submit-btn").attr('disabled',false);
                    $("#modal-close-btn").click();
                }
            });
        }
        $(document).on('input change','#dateRange, #employee_list',function(){
            get_report();
        })
        $('#dateRange').datepicker({
            format: "yyyy-mm",
            startView: "months",
            viewMode: "months", 
            minViewMode: "months"
        });
    });
</script>
@endsection