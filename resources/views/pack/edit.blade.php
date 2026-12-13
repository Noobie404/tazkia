<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('PackController@update', [$pack->id]), 'method' => 'PUT', 'id' => 'pack_edit_form' ]) !!}

    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">@lang( 'pack.edit_pack' )</h4>
    </div>

    <div class="modal-body">
      <div class="form-group">
        {!! Form::label('name', __( 'pack.pack_name' ) . ':*') !!}
          {!! Form::text('name', $pack->name, ['class' => 'form-control', 'required', 'placeholder' => __( 'pack.pack_name' )]); !!}
      </div>

      <div class="form-group">
        {!! Form::label('description', __( 'pack.short_description' ) . ':') !!}
          {!! Form::text('description', $pack->description, ['class' => 'form-control','placeholder' => __( 'pack.short_description' )]); !!}
      </div>

        @if($is_repair_installed)
          <div class="form-group">
             <label>
                {!!Form::checkbox('use_for_repair', 1, $pack->use_for_repair, ['class' => 'input-icheck']) !!}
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