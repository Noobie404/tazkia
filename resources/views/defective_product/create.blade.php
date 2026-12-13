@extends('layouts.app')
@section('title', __('product.add_defective_product'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang( 'product.add_defective_product' )
    </h1>
</section>

<!-- Main content -->
<section class="content">
    @component('components.widget', ['class' => 'box-primary'])
        @can('defective.create')
        {!! Form::open(['url' => action('DefectiveController@store'), 'method' => 'post',
        'id' => 'defect_add_form','class' => '', 'files' => true ]) !!}
        <section class="container">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                {!! Form::label('product_id', __( 'product.product_name' ) . ':*') !!}
                {!! Form::select('product_id', $products, null, ['id' => 'product_id','class' => 'form-control select2', 'required']) !!}
  
              </div>
            </div> 
            <div class="col-md-12">
              <div class="form-group">
                {!! Form::label('barcode', __( 'product.barcode' ) . ':*') !!}
                {!! Form::text('barcode', null, ['id'=>'barcode','class' => 'form-control', 'required', 'placeholder' => __( 'product.barcode' ) ]); !!}
              </div>
            </div>  
            <div class="col-md-12">
              <div class="form-group">
                {!! Form::label('barcode', __( 'messages.comment' ) . ':') !!}
                {!! Form::text('comment', null, ['id'=>'comment','class' => 'form-control', 'placeholder' => __( 'messages.comment' ) ]); !!}
              </div>
            </div>   
        </div>
        <div class="row">
          <div class="col-sm-12">
            <input type="hidden" name="submit_type" id="submit_type">
            <div class="text-center">
              <div class="btn-group">
                <button type="submit" value="submit"
                  class="btn btn-primary submit_product_form">@lang('messages.save')</button>
              </div>
            </div>
          </div>
        </div>
        </section>
      {!! Form::close() !!}
      @endcan
    @endcomponent

    <div class="modal fade defective_info_modal" tabindex="-1" role="dialog" 
      aria-labelledby="gridSystemModalLabel">
    </div>

</section>
<!-- /.content -->

@endsection
@section('javascript')
@endsection