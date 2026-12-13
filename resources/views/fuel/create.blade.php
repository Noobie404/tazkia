<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('FuelController@store'), 'method' => 'post', 'id' => 'fuel_info_form']) !!}

    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">@lang( 'fuel.add_fuel' )</h4>
    </div>

    <div class="modal-body">
      <div class="row">
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('fuel_name', __( 'fuel.fuel_name' ) . ':*') !!}
            {!! Form::select('fuel_name', ['' => __('fuel.select'),'octane' => __('fuel.octane'), 'diesel' => __('fuel.diesel')], '', ['id' => 'fuel_name' , 'class' => 'form-control select2', 'required']); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('litre_purchased', __( 'fuel.litre_purchased' ) . ':*') !!}
            {!! Form::number('litre_purchased', 0, ['class' => 'form-control', 'placeholder' => __( 'fuel.litre_purchased' ), 'min' => 1, 'step' => 1, 'required'  ]); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('price_per_unit', __( 'fuel.price_per_unit' ) . ':*') !!}
            {!! Form::number('price_per_unit', 0, ['class' => 'form-control', 'placeholder' => __( 'fuel.price_per_unit' ), 'min' => 10, 'step' => 1, 'required' ]); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('date', __( 'fuel.date' ) . ':*') !!}
            {!! Form::text('date', null, ['class' => 'form-control dob-date-picker','placeholder' => __('fuel.date'), 'readonly', 'required']); !!}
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
            {!! Form::select('vehicle_id', $vehicles, '', ['id' => 'vehicle_id' , 'class' => 'form-control select2', 'required']); !!}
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

  $('form#fuel_info_form').validate({
      messages: {
          name: {
              minlength: 'Password should be minimum 5 characters',
          },
          number_plate: {
              remote: 'Invalid number plate or fuel already exist'
          }
      }
  });
</script>
@endsection --}}