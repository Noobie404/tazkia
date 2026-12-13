@extends('layouts.app')
@section('title', 'Offers')

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang( 'offer.offers' )
        <small>@lang( 'offer.manage_your_offers' )</small>
    </h1>
    <!-- <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Level</a></li>
        <li class="active">Here</li>
    </ol> -->
</section>

<!-- Main content -->
<section class="content">
    @component('components.widget', ['class' => 'box-primary', 'title' => __( 'offer.all_your_offers' )])
        @can('offer.create')
            @slot('tool')
                <div class="box-tools">
                    <button type="button" class="btn btn-block btn-primary btn-modal" 
                        data-href="{{action('OfferController@create')}}" 
                        data-container=".offers_modal">
                        <i class="fa fa-plus"></i> @lang( 'messages.add' )</button>
                </div>
            @endslot
        @endcan
        @can('offer.view')
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="offers_table">
                    <thead>
                        <tr>
                            <th>@lang( 'offer.offers' )</th>
                            <th>@lang( 'offer.note' )</th>
                            <th>@lang( 'messages.action' )</th>
                        </tr>
                    </thead>
                </table>
            </div>
        @endcan
    @endcomponent

    <div class="modal fade offers_modal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
    </div>

</section>
<!-- /.content -->

@endsection
