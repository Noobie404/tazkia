<div class="modal-dialog" role="document">
    <div class="modal-content">
  
      {!! Form::open(['url' => action('AssignProductController@store'), 'method' => 'post', 'id' => 'assign_product_form', 'files' => true ]) !!}
  
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">@lang( 'product.assign_product' )</h4>
      </div>
  
      <div class="modal-body">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              {!! Form::label('product', __( 'product.product_name' ) . ':') !!}
              {!! Form::select('product_id', $products, '', ['id' => 'product_id' , 'class' => 'form-control select2']); !!}
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              {!! Form::label('employee', __( 'office.employee' ) . ':') !!}
              {!! Form::select('employee_id', $employees, '', ['id' => 'employee_id' , 'class' => 'form-control select2']); !!}
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              {!! Form::label('quantity', __( 'lang.product_name' ) . ':') !!}
              {!! Form::text('quantity', null , ['class' => 'form-control input_number',
              'placeholder' => __('product.alert_quantity'), 'min' => '0']); !!}
            </div>
          </div>
      </div>
  
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">@lang( 'messages.save' )</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">@lang( 'messages.close' )</button>
      </div>
  
      {!! Form::close() !!}
  
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->