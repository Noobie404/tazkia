<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('ProductionRateController@update', [$production_rate->id]), 'method' => 'PUT', 'id' => 'production_info_form' ]) !!}

    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">@lang( 'vehicle.vehicle_info' )</h4>
    </div>

    <div class="modal-body">
      <div class="row">
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('name', __( 'sale.product' ) . ':') !!}
            {!! Form::text('name', $production_rate->product->name, ['class' => 'form-control', 'required', 'placeholder' => __( 'vehicle.name_placeholder' ), 'disabled' => true ]); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('production_rate', __( 'sale.production_rate' ) . ':') !!}
            {!! Form::number('production_rate', $production_rate->production_rate, ['class' => 'form-control', 'placeholder' => __( 'vehicle.quantity' ) ]); !!}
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