@extends('layouts.app')
@section('title', __('office.employee_list'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang( 'office.employee_list' )
    </h1>
</section>

<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-md-12">
        @component('components.filters', ['title' => __('report.filters')])
            <div class="col-md-3" id="location_filter">
                <div class="form-group">
                    {!! Form::label('location_id',  __('purchase.business_location') . ':') !!}
                    {!! Form::select('location_id', $business_locations, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all')]); !!}
                </div>
            </div>
        @endcomponent
        </div>
    </div>
    @component('components.widget', ['class' => 'box-primary'])
        @can('user.create')
            @slot('tool')
                <div class="box-tools">
                    <button type="button" class="btn btn-primary btn-modal pull-right"
                        data-href="{{action('EmployeeController@create')}}" data-container=".employee_info_modal"><i class="fa fa-plus"></i> @lang( 'messages.add' )</button>
                </div>
            @endslot
        @endcan
        @can('user.view')
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="employee_management_table">
                    <thead>
                        <tr>
                            <th>@lang( 'lang_v1.image' )</th>
                            <th>@lang( 'office.full_name' )</th>
                            <th>@lang( 'contact.employee_id' )</th>
                            <th>@lang( 'contact.base_town' )</th>
                            <th>@lang( 'driver.mobile_no' )</th>
                            <th>@lang( 'contact.designation' )</th>
                            <th>@lang( 'lang_v1.type' )</th>
                            <th>@lang( 'messages.action' )</th>
                        </tr>
                    </thead>
                </table>
            </div>
        @endcan
    @endcomponent

    <div class="modal fade employee_info_modal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
    </div>
    <div class="modal fade pay_contact_due_modal" tabindex="-1" role="dialog" 
        aria-labelledby="gridSystemModalLabel">
    </div>
</section>
<!-- /.content -->

@endsection
