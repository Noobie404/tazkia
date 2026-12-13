@extends('layouts.app')
@section('title', __('attendance.attendance_statement'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang('attendance.attendance_statement')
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
                {!! Form::label('statement_filter_date_range', __('report.date_range') . ':') !!}
                {{-- {!! Form::text('statement_filter_date_range', null, ['placeholder' => __('lang_v1.select_a_date_range'), 'class' => 'form-control', 'readonly']); !!} --}}
                {!! Form::text('statement_filter_date_range', date('Y-m'), ['class' => 'form-control','id' => 'statement_filter_date_range','placeholder' => __('lang_v1.select_a_date_range')]); !!}
            </div>
        </div>
        <div class="offset-md-4 col-md-4">
            <div class="form-group">
                {!! Form::label('employee_list', __('lang_v1.select_employee').':' ) !!}
                {!! Form::select('employee_list', $employee,null, ['class' => 'form-control select2']) !!}
            </div>
        </div>
    </div>
    <hr>
    @endcan
    <div id="statement_body">

    </div>
    @endcomponent

</section>
@endsection
@section('javascript')
<script src="{{ asset('js/report.js?v=' . $asset_v) }}"></script>

<script>
    $(document).ready(function () {
        // get_report();
        $('#statement_filter_date_range').datepicker({
            format: "yyyy-mm",
            startView: "months",
            viewMode: "months", 
            minViewMode: "months"
        });
        function get_report() {
            var date = $('#statement_filter_date_range').val();
            var employee = $('#employee_list').val();
            $.ajax({
                type: "POST",
                url: '{{ url("post-attendance-statement") }}',
                data: {
                    date:date,
                    employee:employee,
                },
                success: function(result){
                    if (result.success == true) {
                        // toastr.success(result.msg);
                        $('#statement_body').html('');
                        $('#statement_body').html(result.html);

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
        $(document).on('input change','#statement_filter_date_range, #employee_list',function(){
            get_report();
        })
    });
</script>
@endsection