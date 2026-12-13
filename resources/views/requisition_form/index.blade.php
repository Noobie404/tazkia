@extends('layouts.app')
@section('title', __('office.requisition_manage'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang( 'office.requisition_manage' )
    </h1>
</section>

<!-- Main content -->
<section class="content">
    @component('components.widget', ['class' => 'box-primary'])
        @can('requisition.create')
            @slot('tool')
                <div class="box-tools">
                    <a class="btn btn-block btn-primary" href="{{action('RequisitionController@create')}}">
                    <i class="fa fa-plus"></i> @lang('messages.add')</a>
                </div>
            @endslot
        @endcan
        @can('user.view')
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="requisition_management_table">
                    <thead>
                        <tr>
                            <th>@lang('lang_v1.sl')</th>
                            <th>@lang('product.title')</th>
                            <th>@lang('sale.qty')</th>
                            <th>@lang('lang_v1.price')</th>
                            <th>@lang('business.created_by')</th>
                            <th>@lang('business.created_at')</th>
                            <th>@lang( 'messages.action' )</th>
                        </tr>
                    </thead>
                </table>
            </div>
        @endcan
    @endcomponent

</section>
<!-- /.content -->

@endsection
