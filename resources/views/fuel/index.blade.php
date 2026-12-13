@extends('layouts.app')
@section('title', __('fuel.fuel_info_list'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang( 'fuel.fuel_info_list' )
    </h1>
</section>

<!-- Main content -->
<section class="content">
    @component('components.widget', ['class' => 'box-primary'])
        @can('user.create')
            @slot('tool')
                <div class="box-tools">
                    <button type="button" class="btn btn-primary btn-modal pull-right"
                        data-href="{{action('FuelController@create')}}" data-container=".fuel_info_modal"><i class="fa fa-plus"></i> @lang( 'messages.add' )</button>
                </div>
            @endslot
        @endcan
        @can('user.view')
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="fuel_management_table">
                    <thead>
                        <tr>
                            <th>@lang( 'vehicle.name' )</th>
                            <th>@lang( 'fuel.fuel_name' )</th>
                            <th>@lang( 'fuel.litre_purchased' )</th>
                            <th>@lang( 'fuel.price_per_unit' )</th>
                            <th>@lang( 'fuel.total_price' )</th>
                            <th>@lang( 'fuel.date' )</th>
                            <th>@lang( 'messages.action' )</th>
                        </tr>
                    </thead>
                </table>
            </div>
        @endcan
    @endcomponent

    <div class="modal fade fuel_info_modal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
    </div>

</section>
<!-- /.content -->

@endsection
