<div class="modal-dialog" role="document">
  <div class="modal-content">

    
    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">@lang( 'fuel.fuel_info' )</h4>
    </div>
    {!! Form::open(array('url' => action('FuelController@update', [$fuel_info->id]), 'method' => 'POST' , 'id' => 'fuel_info_form', 'files' => true )) !!}
    
    <div class="modal-body">
      <div class="row">
        
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('fuel_name', __( 'fuel.fuel_name' ) . ':*') !!}
            {!! Form::text('fuel_name', $fuel_info->fuel_name, ['class' => 'form-control', 'required', 'placeholder' => __( 'fuel.fuel_name' ) ]); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('litre_purchased', __( 'fuel.litre_purchased' ) . ':*') !!}
            {!! Form::number('litre_purchased',$fuel_info->litre_purchased, ['class' => 'form-control', 'placeholder' => __( 'fuel.litre_purchased' ), 'min' => 0, 'step' => 1, 'required'  ]); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('price_per_unit', __( 'fuel.price_per_unit' ) . ':*') !!}
            {!! Form::number('price_per_unit',$fuel_info->price_per_unit, ['class' => 'form-control', 'placeholder' => __( 'fuel.price_per_unit' ), 'min' => 0, 'step' => 1, 'required' ]); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('date', __( 'fuel.date' ) . ':*') !!}
              {!! Form::date('date', $fuel_info->date, ['class' => 'form-control dob-date-picker','placeholder' => __('fuel.date'), 'readonly', 'required']); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('receipt_image', __( 'fuel.receipt_image' ) . ':') !!}
            {!! Form::file('receipt_image', ['id' => 'upload_receipt_image', 'accept' => 'image/*']); !!}
            <small><p class="help-block">@lang('purchase.max_file_size', ['size' => (config('constants.document_size_limit') / 1000000)]) <br> @lang('lang_v1.aspect_ratio_should_be_1_1')</p></small>
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('vehicle', __( 'vehicle.number_plate' ) . ':*') !!}
            {!! Form::select('vehicle_id', $vehicles, $fuel_info->vehicle_id, ['id' => 'vehicle_id' , 'class' => 'form-control select2']); !!}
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