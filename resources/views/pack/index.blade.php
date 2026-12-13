@extends('layouts.app')
@section('title', 'Packs')

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang( 'pack.packs' )
        <small>@lang( 'pack.manage_your_packs' )</small>
    </h1>
    <!-- <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Level</a></li>
        <li class="active">Here</li>
    </ol> -->
</section>

<!-- Main content -->
<section class="content">
    @component('components.widget', ['class' => 'box-primary', 'title' => __( 'pack.all_your_packs' )])
        @can('pack.create')
            @slot('tool')
                <div class="box-tools">
                    <button type="button" class="btn btn-block btn-primary btn-modal" 
                        data-href="{{action('PackController@create')}}" 
                        data-container=".packs_modal">
                        <i class="fa fa-plus"></i> @lang( 'messages.add' )</button>
                </div>
            @endslot
        @endcan
        @can('pack.view')
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="packs_table">
                    <thead>
                        <tr>
                            <th>@lang( 'pack.packs' )</th>
                            <th>@lang( 'pack.note' )</th>
                            <th>@lang( 'messages.action' )</th>
                        </tr>
                    </thead>
                </table>
            </div>
        @endcan
    @endcomponent

    <div class="modal fade packs_modal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
    </div>

</section>
<!-- /.content -->

@endsection
