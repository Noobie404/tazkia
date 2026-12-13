<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('VehiclePartsController@store'), 'method' => 'post', 'id' => 'parts_info_form']) !!}

    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">@lang( 'vehicle.add_parts' )</h4>
    </div>

    <div class="modal-body">
      <div class="row">
        
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('parts_name', __( 'vehicle.parts_name' ) . ':*') !!}
            {!! Form::text('parts_name', null, ['class' => 'form-control', 'required', 'placeholder' => __( 'vehicle.parts_name' ) ]); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('cost', __( 'vehicle.cost' ) . ':*') !!}
            {!! Form::number('cost',0, ['class' => 'form-control', 'placeholder' => __( 'vehicle.cost' ), 'min' => 0, 'step' => 1, 'required'  ]); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('purchase_date', __( 'vehicle.purchase_date' ) . ':*') !!}
              {!! Form::text('purchase_date', null, ['class' => 'form-control date-picker','placeholder' => __('vehicle.purchase_date'), 'readonly', 'required']); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('vehicle', __( 'vehicle.number_plate' ) . ':*') !!}
            {!! Form::select('vehicle_id', $vehicles, '', ['id' => 'vehicle_id' , 'class' => 'form-control select2']); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('receipt_image', __( 'fuel.receipt_image' ) . ':') !!}
            {!! Form::file('receipt_image', ['id' => 'upload_receipt_image', 'accept' => 'image/*']); !!}
            <small><p class="help-block">@lang('purchase.max_file_size', ['size' => (config('constants.document_size_limit') / 1000000)]) <br> @lang('lang_v1.aspect_ratio_should_be_1_1')</p></small>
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

{{-- @section('javascript')
<script type="text/javascript">

  $('form#parts_info_form').validate({
      messages: {
          name: {
              minlength: 'Password should be minimum 5 characters',
          },
          number_plate: {
              remote: 'Invalid number plate or parts already exist'
          }
      }
  });
</script>
@endsection --}}