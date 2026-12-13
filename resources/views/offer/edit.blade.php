<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('OfferController@update', [$offer->id]), 'method' => 'PUT', 'id' => 'offer_edit_form' ]) !!}

    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">@lang( 'offer.edit_offer' )</h4>
    </div>

    <div class="modal-body">
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            {!! Form::label('option_one', __( 'offer.option_one' ) . ':*') !!}
            {!! Form::number('option_one', $offer->option_one, ['class' => 'form-control', 'required', 'placeholder' => __( 'offer.option_one' ) ]); !!}
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            {!! Form::label('option_two', __( 'offer.option_two' ) . ':*') !!}
            {!! Form::number('option_two', $offer->option_two, ['class' => 'form-control', 'required', 'placeholder' => __( 'offer.option_two' ) ]); !!}
          </div>
        </div>
      </div>

      <div class="form-group">
        {!! Form::label('description', __( 'offer.short_description' ) . ':') !!}
          {!! Form::text('description', $offer->description, ['class' => 'form-control','placeholder' => __( 'offer.short_description' )]); !!}
      </div>

        @if($is_repair_installed)
          <div class="form-group">
             <label>
                {!!Form::checkbox('use_for_repair', 1, $offer->use_for_repair, ['class' => 'input-icheck']) !!}
                {{ __( 'repair::lang.use_for_repair' )}}
            </label>
            @show_tooltip(__('repair::lang.use_for_repair_help_text'))
          </div>
        @endif

    </div>

    <div class="modal-footer">
      <button type="submit" class="btn btn-primary">@lang( 'messages.update' )</button>
      <button type="button" class="btn btn-default" data-dismiss="modal">@lang( 'messages.close' )</button>
    </div>

    {!! Form::close() !!}

  </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->