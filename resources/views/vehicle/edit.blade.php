<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('VehicleController@update', [$vehicle->id]), 'method' => 'PUT', 'id' => 'vehicle_info_form' ]) !!}

    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">@lang( 'vehicle.vehicle_info' )</h4>
    </div>

    <div class="modal-body">
      <div class="row">
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('driver_id', __( 'driver.driver_list' ) . ':*') !!}
            {!! Form::select('driver_id', $drivers ?? array(), $vehicle->driver_id, ['class' => 'form-control select2', 'required', 'placeholder' => __('driver.select_driver' ) ]); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('truck_type', __( 'vehicle.truck_type' ) . ':*') !!}
            {!! Form::select('truck_type', $truck_type ?? array(), $vehicle->truck_type, ['class' => 'form-control select2', 'required', 'placeholder' => __('vehicle.select_truck_type' ) ]); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('name', __( 'vehicle.name' ) . ':') !!}
              {!! Form::text('name', $vehicle->name, ['class' => 'form-control', 'required', 'placeholder' => __( 'vehicle.name_placeholder' ) ]); !!}
          </div>
        </div>
        {{-- <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('number_plate', __( 'vehicle.number_plate' ) . ':') !!}
              {!! Form::text('number_plate', $vehicle->number_plate, ['class' => 'form-control', 'placeholder' => __( 'vehicle.number_plate' ) ]); !!}
          </div>
        </div> --}}
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('capacity_ton', __( 'vehicle.capacity_ton' ) . ':*') !!}
              {!! Form::text('capacity_ton', $vehicle->capacity_ton, ['class' => 'form-control', 'required', 'placeholder' => __( 'vehicle.capacity_ton' ) ]); !!}
          </div>
        </div>
        <div class="col-sm-6">
          <div class="form-group">
            <br>
            <label>
              {!! Form::checkbox('in_service', 1, !empty($vehicle->in_service), ['class' => 'input-icheck']); !!} <strong>@lang('vehicle.in_service')</strong>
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