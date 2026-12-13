<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('AreaController@store'), 'method' => 'post', 'id' => 'area_info_form']) !!}

    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">@lang( 'contact.add_area' )</h4>
    </div>
    <div class="modal-body">
      <div class="row">
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('region_id', __( 'contact.region' ) . ':*') !!}
            {!! Form::select('region_id', $regions, null, ['id'=>'region_id','class' => 'form-control select2', 'required']); !!}
          </div>
        </div>        
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('name', __( 'office.name' ) . ':*') !!}
            {!! Form::text('name', null, ['id'=>'name','class' => 'form-control', 'required', 'placeholder' => __( 'office.name' ) ]); !!}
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

  $('form#parts_info_form').validate({
      messages: {
          name: {
              minlength: 'Password should be minimum 5 characters',
          },
          number_plate: {
              remote: 'Invalid number plate or parts already exist'
          }
      }
  });
</script>
@endsection --}}