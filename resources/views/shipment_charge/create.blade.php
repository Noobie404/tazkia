<div class="modal-dialog modal-md" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('ShipmentChargeController@store'), 'method' => 'post', 'id' =>
    'shipment_charge_info_form' ]) !!}

    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
          aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">@lang( 'shipment_charge.add_charge' )</h4>
    </div>
    <div class="modal-body">
      {{-- {!! Form::label('first_seg', __( 'shipment_charge.first_seg' ) . ':*') !!} --}}
      <div class="row">
        <div class="col-md-4">
          <div class="form-group">
            {!! Form::label('from_distance', __( 'shipment_charge.from_distance' ) . ':*') !!}
            {!! Form::number('from_distance', 0, ['class' => 'form-control distance_input','min' => 0, 'required', 'placeholder' => __('shipment_charge.from_distance_placeholder' ) ]); !!}
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            {!! Form::label('to_distance', __( 'shipment_charge.to_distance' ) . ':*') !!}
            {!! Form::number('to_distance', 0, ['class' => 'form-control distance_input','min' => 0, 'required', 'placeholder' => __('shipment_charge.to_distance_placeholder' ) ]); !!}
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            {!! Form::label('shipment_charge', __( 'shipment_charge.cost' ) . ':*') !!}
            {!! Form::number('shipment_charge', 0, ['class' => 'form-control cost_input','min' => 0, 'required', 'placeholder' => __('shipment_charge.cost' ) ]); !!}
          </div>
        </div>
        {{-- <div class="col-md-3">
          <div class="form-group">
            {!! Form::label('vehicle_id', __( 'vehicle.vehicles_list' ) . ':*') !!}
            {!! Form::select('vehicle_id', $truck_list,null, ['class' => 'form-control select2', 'required', 'placeholder' => __('vehicle.select_truck' ) ]); !!}
          </div>
        </div> --}}
      </div>
      <hr>
      {{-- <div class="row">
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('from_distance', __( 'shipment_charge.from_distance' ) . ':*') !!}
            {!! Form::text('from_distance', null, ['class' => 'form-control', 'required', 'placeholder' => __(
            'shipment_charge.from_distance_placeholder' ) ]); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('to_distance', __( 'shipment_charge.to_distance' ) . ':*') !!}
            {!! Form::text('to_distance', null, ['class' => 'form-control', 'required', 'placeholder' => __(
            'shipment_charge.to_distance_placeholder' ) ]); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('cost', __( 'shipment_charge.cost' ) . ':*') !!}
            {!! Form::number('shipment_charge', null, ['class' => 'form-control input_number','step' => '0.01',
            'required', 'placeholder' => __( 'shipment_charge.cost' ) ]); !!}
          </div>
        </div>
      </div> --}}
      {{-- <div class="row">
        <div class="col-md-12">
          <h5>Total Distance : <span id="total_distance">0</span> (KM)</h5>
          <h5>Total Cost : <span id="total_cost">0</span> (Tk)</h5>
        </div>
      </div> --}}
      <div class="row">
        <div class="col-sm-6">
          <div class="form-group">
            <br>
            <label>
              {!! Form::checkbox('is_active', 1, 1, ['class' => 'input-icheck']); !!}
              <strong>@lang('shipment_charge.is_active')</strong>
            </label>
          </div>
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

  $('form#vehicle_info_form').validate({
      messages: {
          name: {
              minlength: 'Password should be minimum 5 characters',
          },
          number_plate: {
              remote: 'Invalid number plate or vehicle already exist'
          }
      }
  });
</script>
@endsection --}}