<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('ProductionRateController@update', [$ppd->id]), 'method' => 'PUT', 'id' => 'ppd_form' ]) !!}

    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">@lang( 'vehicle.vehicle_info' )</h4>
    </div>

    <div class="modal-body">
      <div class="row">
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('ppd', __( 'sale.product' ) . ':') !!}
            {!! Form::text('ppd', $ppd->ppd, ['class' => 'form-control', 'required', 'placeholder' => __( 'vehicle.name_placeholder' ), 'disabled' => true ]); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('sr_date_filter', __('report.date_range') . ':') !!}
            {!! Form::text('date_range', $ppd->from_date  , ['placeholder' => __('lang_v1.select_a_date_range'), 'class' => 'form-control', 'id' => 'date_range']); !!}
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