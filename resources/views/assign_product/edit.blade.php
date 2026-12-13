<div class="modal-dialog" role="document">
  <div class="modal-content">

    
    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">@lang( 'product.assign_product' )</h4>
    </div>
    {!! Form::open(array('url' => action('AssignProductController@update', [$productAssigned->id]), 'method' => 'POST' , 'id' => 'driver_info_form' )) !!}
    

    <div class="modal-body">
      <div class="row">
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('product', __( 'product.product_name' ) . ':') !!}
            {!! Form::select('product_id', $products, $productAssigned->product_id, ['id' => 'product_id' , 'class' => 'form-control select2', 'disabled' => true]); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('employee', __( 'office.employee' ) . ':') !!}
            {!! Form::select('employee_id', $employees, $productAssigned->employee_id, ['id' => 'employee_id' , 'class' => 'form-control select2', 'disabled' => true]); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('quantity', __( 'receipt.qty' ) . ':') !!}
            {!! Form::text('quantity', $productAssigned->quantity , ['class' => 'form-control input_number',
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