@extends('layouts.app')
@section('title', __('attendance.leave_category_management'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang('attendance.leave_category_management')
    </h1>
</section>

<!-- Main content -->
<section class="content">
    @component('components.widget', ['class' => 'box-primary'])
        @can('direct_sell.access')
            @slot('tool')
                <div class="box-tools">
                    <button type="button" class="btn btn-primary btn-modal pull-right"
                    data-href="{{action('AttendanceController@createLeaveCategory')}}" data-container=".leave_cat_info_modal"><i class="fa fa-plus"></i> @lang( 'messages.add' )</button>
                </div>
            @endslot
        @endcan
    @can('attendnace.view')
    <div class="table-responsive p-1">
        <table class="table table-bordered table-striped" id="leave_category_management_table">
            <thead>
                <tr>
                    <th>@lang('lang_v1.sl')</th>
                    <th>@lang('attendance.leave_name')</th>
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
<div class="modal fade leave_cat_info_modal" tabindex="-1" role="dialog" 
    aria-labelledby="gridSystemModalLabel">
</div>
<!-- ================================/.modal =============================-->
@endsection
@section('javascript')
<script>
    $(document).ready(function () {
    $('.dob-date-picker').datepicker({
		autoclose: true,
	});
    $('.punch_in_out').datetimepicker({
		format: moment_date_format + ' ' + moment_time_format,
		ignoreReadonly: true,
	});
    });
</script>
@endsection