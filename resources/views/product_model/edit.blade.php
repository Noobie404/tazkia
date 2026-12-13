<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('ProductModelController@update', [$model->id]), 'method' => 'PUT', 'id' => 'product_model_edit_form' ]) !!}

    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">@lang( 'product_model.edit_model' )</h4>
    </div>

    <div class="modal-body">
      <div class="form-group">
        {!! Form::label('name', __( 'product_model.model_name' ) . ':*') !!}
          {!! Form::text('name', $model->name, ['class' => 'form-control', 'required', 'placeholder' => __( 'product_model.model_name' )]); !!}
      </div>

      <div class="form-group">
        {!! Form::label('description', __( 'product_model.short_description' ) . ':') !!}
          {!! Form::text('description', $model->description, ['class' => 'form-control','placeholder' => __( 'product_model.short_description' )]); !!}
      </div>

    </div>

    <div class="modal-footer">
      <button type="submit" class="btn btn-primary">@lang( 'messages.update' )</button>
      <button type="button" class="btn btn-default" data-dismiss="modal">@lang( 'messages.close' )</button>
    </div>

    {!! Form::close() !!}

  </div>
</div>
