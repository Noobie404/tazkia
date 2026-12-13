@extends('layouts.app')
@section('title', __('lang_v1.target_report'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang('lang_v1.target_report')
    </h1>
</section>

<!-- Main content -->
<section class="content">
    @component('components.widget', ['class' => 'box-primary'])
    @can('target.create')
    @slot('tool')
    @endslot
    @endcan
    @can('target.view')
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
        {{-- <div class="col-sm-offset-4 col-sm-10">
            <button type="button" class="btn btn-primary btn-flat get_report mt-5"><i class="fa fa-arrow-right"></i>
                GO</button>
        </div> --}}
    </div>
    <hr>
    @endcan
    <div id="report_body">

    </div>
    @endcomponent
    <div class="modal fade addEditTargetModal" tabindex="-1" role="dialog" 
        aria-labelledby="gridSystemModalLabel">
    </div>
</section>
@endsection
@section('javascript')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
<script>
    $(document).ready(function () {
        // get_report();

        function get_report() {
            $('#report_body').html('');
            var date = $('#dateRange').val();
            var employee = $('#employee_list').val();
            $.ajax({
                type: "POST",
                url: '{{ url("post-target-report") }}',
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
            if ($('#employee_list').val()) {
                get_report();
            }
        })
        $(document).on('shown.bs.modal', '.addEditTargetModal', function(e){
            $('#employee_id').val($('#employee_list').val());
            $('#month').val($('.dob-date-picker').val());
            $('#modal_header').text($("#employee_list :selected").text());
        })

        $(document).on('click','.get_report',function(){
            var employee = $('#employee_list').val();

            if (!employee) {
                toastr.error('Select Employee first!');
            }else{
                get_report();
            }
        })
        $('#dateRange').datepicker({
            format: "yyyy-mm",
            startView: "months",
            viewMode: "months", 
            minViewMode: "months"
        });
        $(document).on('submit', 'form#target_add_edit_form', function(e) {
            e.preventDefault();
            var data = $(this).serialize();

            $.ajax({
                method: 'POST',
                url: $(this).attr('action'),
                dataType: 'json',
                data: data,
                success: function(result) {
                    if (result.success === true) {
                        $('div.addEditTargetModal').modal('hide');
                        toastr.success(result.msg);
                        get_report();
                    } else {
                        toastr.error(result.msg);
                    }
                },
            });
        });
    });
</script>
@endsection