@extends('layouts.app')
@section('title', __('sale.ppd'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang( 'sale.ppd' )
    </h1>
</section>

<!-- Main content -->
<section class="content">
    @component('components.widget', ['class' => 'box-primary'])
        @can('user.create')
            @slot('tool')
                <div class="box-tools">
                    @if ($pro_rates->isEmpty())
                    <button type="button" class="btn btn-primary btn-modal pull-right"
                        data-href="{{action('ProductionPerDayController@create')}}" data-container=".ppd_modal"><i class="fa fa-plus"></i> @lang( 'messages.add' )</button>
                    @endif
                </div>
            @endslot
        @endcan
        @can('user.view')
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="ppd_table">
                    <thead>
                        <tr>
                            <th>@lang('sale.ppd')</th>
                            <th>@lang('sale.start_date')</th>
                            <th>@lang('sale.end_date')</th>
                            <th>@lang( 'messages.action' )</th>
                        </tr>
                    </thead>
                </table>
            </div>
        @endcan
    @endcomponent

    <div class="modal fade ppd_modal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
    </div>

</section>
<!-- /.content -->

@endsection
