@extends('layouts.app')
@section('title', __( 'lang_v1.shipment_vehicle'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header no-print">
    <h1>@lang( 'lang_v1.shipment_vehicle')
    </h1>
</section>
@include('sell.partials.all_shipment_vehicles_part')
@section('javascript')
    @include('sell.partials.all_shipment_schedule_script')
@endsection
@endsection