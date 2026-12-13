<div class="modal-dialog" role="document">
  <div class="modal-content">

    
    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">@lang( 'contact.edit_territory' )</h4>
    </div>
    {!! Form::open(array('url' => action('TerritoryController@update', [$territory->id]), 'method' => 'put' , 'id' => 'territory_info_form')) !!}
    <div class="modal-body">
      <div class="row">        
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('name', __( 'office.name' ) . ':*') !!}
            {!! Form::text('name', $territory->name, ['id'=>'name','class' => 'form-control', 'required', 'placeholder' => __( 'office.name' ) ]); !!}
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