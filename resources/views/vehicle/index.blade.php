@extends('layouts.app')
@section('title', __('vehicle.vehicle_management'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang( 'vehicle.vehicle_management' )
    </h1>
</section>

<!-- Main content -->
<section class="content">
    @component('components.widget', ['class' => 'box-primary'])
        @can('user.create')
            @slot('tool')
                <div class="box-tools">
                    <button type="button" class="btn btn-primary btn-modal pull-right"
                        data-href="{{action('VehicleController@create')}}" data-container=".vehicle_info_modal"><i class="fa fa-plus"></i> @lang( 'messages.add' )</button>
                </div>
            @endslot
        @endcan
        @can('user.view')
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="vehicle_management_table">
                    <thead>
                        <tr>
                            <th>@lang( 'vehicle.name' )</th>
                            <th>@lang( 'vehicle.truck_type' )</th>
                            <th>@lang( 'vehicle.number_plate' )</th>
                            <th>@lang( 'vehicle.capacity_ton' )</th>
                            <th>@lang( 'driver.driver_name' )</th>
                            <th>@lang( 'messages.action' )</th>
                        </tr>
                    </thead>
                </table>
            </div>
        @endcan
    @endcomponent

    <div class="modal fade vehicle_info_modal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
    </div>

</section>
<!-- /.content -->

@endsection
