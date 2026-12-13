@extends('layouts.app')
@section('title', __('shipment_charge.shipment_charge_management'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang( 'shipment_charge.shipment_charge_management')
    </h1>
</section>

<!-- Main content -->
<section class="content">
    @component('components.widget', ['class' => 'box-primary'])
        @can('user.create')
            @slot('tool')
                <div class="box-tools">
                    <button type="button" class="btn btn-primary btn-modal pull-right"
                        data-href="{{action('ShipmentChargeController@create')}}" data-container=".shipment_charge_info_modal"><i class="fa fa-plus"></i> @lang( 'messages.add' )</button>
                </div>
            @endslot
        @endcan
        @can('user.view')
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="shipment_charge_management_table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>@lang( 'shipment_charge.from_distance' )</th>
                            <th>@lang( 'shipment_charge.to_distance' )</th>
                            <th>@lang( 'shipment_charge.shipment_cost' )</th>
                            {{-- <th>@lang( 'shipment_charge.vehicle_name' )</th> --}}
                            <th width="190px">@lang( 'messages.action' )</th>
                        </tr>
                    </thead>
                </table>
            </div>
        @endcan
    @endcomponent

    <div class="modal fade shipment_charge_info_modal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
    </div>

</section>
<!-- /.content -->

@endsection
@section('javascript')
    <script>
        $(document).on('input','.cost_input',function() {
            var sum = 0;
            //iterate through each textboxes and add the values
            $(".cost_input").each(function() {

                //add only if the value is number
                if(!isNaN(this.value) && this.value.length!=0) {
                    sum += parseFloat(this.value);
                }
    
            });
            $("#total_cost").html(sum.toFixed(2));
        })
        $(document).on('input','.distance_input, .final_distance_input',function() {
            var total_dis = $('.final_distance_input').val();
            $("#total_distance").html(parseFloat(total_dis).toFixed(2));
        })
    </script>
@endsection