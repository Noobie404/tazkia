@extends('layouts.app')
@section('title', __('driver.driver_list'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang( 'driver.driver_list' )
    </h1>
</section>

<!-- Main content -->
<section class="content">
    @component('components.widget', ['class' => 'box-primary'])
        @can('user.create')
            @slot('tool')
                <div class="box-tools">
                    <button type="button" class="btn btn-primary btn-modal pull-right"
                        data-href="{{action('DriverController@create')}}" data-container=".driver_info_modal"><i class="fa fa-plus"></i> @lang( 'messages.add' )</button>
                </div>
            @endslot
        @endcan
        @can('user.view')
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="driver_management_table">
                    <thead>
                        <tr>
                            <th>@lang( 'driver.image' )</th>
                            <th>@lang( 'driver.name' )</th>
                            <th>@lang( 'driver.email' )</th>
                            <th>@lang( 'driver.mobile_no' )</th>
                            <th>@lang( 'driver.driving_license' )</th>
                            <th>@lang( 'driver.national_id_card' )</th>
                            <th>@lang( 'driver.address' )</th>
                            <th>@lang( 'messages.action' )</th>
                        </tr>
                    </thead>
                </table>
            </div>
        @endcan
    @endcomponent

    <div class="modal fade driver_info_modal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
    </div>

</section>
<!-- /.content -->

@endsection
