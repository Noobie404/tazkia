@extends('layouts.app')
@section('title', __('vehicle.parts_info'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang( 'vehicle.parts_info' )
    </h1>
</section>

<!-- Main content -->
<section class="content">
    @component('components.widget', ['class' => 'box-primary'])
        @can('user.create')
            @slot('tool')
                <div class="box-tools">
                    <button type="button" class="btn btn-primary btn-modal pull-right"
                        data-href="{{action('VehiclePartsController@create')}}" data-container=".parts_info_modal"><i class="fa fa-plus"></i> @lang( 'messages.add' )</button>
                </div>
            @endslot
        @endcan
        @can('user.view')
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="parts_management_table">
                    <thead>
                        <tr>
                            <th>@lang( 'vehicle.name' )</th>
                            <th>@lang( 'vehicle.parts_name' )</th>
                            <th>@lang( 'vehicle.cost' )</th>
                            <th>@lang( 'vehicle.purchase_date' )</th>
                            <th>@lang( 'messages.action' )</th>
                        </tr>
                    </thead>
                </table>
            </div>
        @endcan
    @endcomponent

    <div class="modal fade parts_info_modal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
    </div>

</section>
<!-- /.content -->

@endsection
