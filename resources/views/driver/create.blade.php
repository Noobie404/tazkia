<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('DriverController@store'), 'method' => 'post', 'id' => 'driver_info_form', 'files' => true ]) !!}

    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">@lang( 'driver.add_driver' )</h4>
    </div>

    <div class="modal-body">
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            {!! Form::label('first_name', __( 'driver.first_name' ) . ':*') !!}
            {!! Form::text('first_name', null, ['class' => 'form-control', 'required', 'placeholder' => __( 'driver.first_name' ) ]); !!}
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            {!! Form::label('last_name', __( 'driver.last_name' ) . ':') !!}
              {!! Form::text('last_name', null, ['class' => 'form-control', 'placeholder' => __( 'driver.last_name' ) ]); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('email', __( 'driver.email' ) . ':') !!}
            {!! Form::text('email', null, ['class' => 'form-control', 'placeholder' => __( 'driver.email' ) ]); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('mobile_no', __( 'driver.mobile_no' ) . ':*') !!}
              {!! Form::text('mobile_no', null, ['class' => 'form-control input_number', 'required', 'placeholder' => __( 'driver.mobile_no' ) ]); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('address', __( 'driver.address' ) . ':*') !!}
            {!! Form::text('address', null, ['class' => 'form-control', 'required', 'placeholder' => __( 'driver.address' ) ]); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
              {!! Form::label('image', __( 'driver.image' ) . ':*') !!}
              {!! Form::file('image', ['id' => 'upload_image', 'accept' => 'image/*', 'required']); !!}
              <small><p class="help-block">@lang('purchase.max_file_size', ['size' => (config('constants.document_size_limit') / 1000000)]) <br> @lang('lang_v1.aspect_ratio_should_be_1_1')</p></small>
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('driving_license', __( 'driver.driving_license' ) . ':') !!}
            {!! Form::file('driving_license', ['id' => 'upload_license', 'accept' => 'image/*']); !!}
            <small><p class="help-block">@lang('purchase.max_file_size', ['size' => (config('constants.document_size_limit') / 1000000)]) <br> @lang('lang_v1.aspect_ratio_should_be_1_1')</p></small>
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('national_id_card', __( 'driver.national_id_card' ) . ':*') !!}
            {!! Form::file('national_id_card', ['id' => 'upload_id', 'accept' => 'image/*', 'required']); !!}
            <small><p class="help-block">@lang('purchase.max_file_size', ['size' => (config('constants.document_size_limit') / 1000000)]) <br> @lang('lang_v1.aspect_ratio_should_be_1_1')</p></small>
          </div>
        </div>
        {{-- <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('vehicle', __( 'vehicle.number_plate' ) . ':') !!}
            {!! Form::select('vehicle_id', $vehicles, '', ['id' => 'vehicle_id' , 'class' => 'form-control select2']); !!}
          </div>
        </div> --}}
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

  $('form#driver_info_form').validate({
      messages: {
          name: {
              minlength: 'Password should be minimum 5 characters',
          },
          number_plate: {
              remote: 'Invalid number plate or driver already exist'
          }
      }
  });
</script>
@endsection --}}