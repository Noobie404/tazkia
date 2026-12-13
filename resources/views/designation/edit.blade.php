<div class="modal-dialog" role="document">
  <div class="modal-content">

    
    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">@lang( 'contact.edit_designation' )</h4>
    </div>
    {!! Form::open(array('url' => action('DesignationController@update', [$designation->id]), 'method' => 'put' , 'id' => 'designation_info_form')) !!}
    <div class="modal-body">
      <div class="row">        
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('name', __( 'office.name' ) . ':*') !!}
            {!! Form::text('name', $designation->name, ['id'=>'name','class' => 'form-control', 'required', 'placeholder' => __( 'office.name' ) ]); !!}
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