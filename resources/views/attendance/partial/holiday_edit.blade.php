<div class="modal-dialog" role="document">
    <div class="modal-content">
  
      {!! Form::open(['url' => action('AttendanceController@updateHoliday',$holiday->id), 'method' => 'post', 'id' => 'holiday_info_form']) !!}
  
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">@lang( 'attendance.rdit_holdiay' )</h4>
      </div>
  
      <div class="modal-body">
        <div class="row">
          
          <div class="col-md-12">
            <div class="form-group">
              {!! Form::label('event_name', __( 'attendance.event_name' ) . ':*') !!}
              {!! Form::text('event_name', $holiday->holiday_name ?? null, ['id'=>'event_name','class' => 'form-control', 'required', 'placeholder' => __( 'attendance.event_name' ) ]); !!}
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              {!! Form::label('date', __( 'lang_v1.date' ) . ':*') !!}
              {!! Form::text('date', $holiday->date ?? null, ['id'=>'date','class' => 'form-control holiday_date', 'required','placeholder' => __('lang_v1.date')]); !!}
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              {!! Form::label('status', __( 'lang_v1.status' ) . ':*') !!}
              {!! Form::select('status', array(1 => 'Published',2 => 'Unpublished'), $holiday->publication_status ?? 1, ['class' => 'form-control', 'required','placeholder' => __('lang_v1.select_status')]) !!}
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              {!! Form::label('description', __( 'lang_v1.description' ) . ':*') !!}
              {!! Form::textarea('description', $holiday->description ?? null, ['id' => 'description', 'required','placeholder' => __('lang_v1.description') , 'class' => 'form-control']); !!}
            </div>
          </div>
      </div>
  
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">@lang( 'messages.save' )</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">@lang( 'messages.update' )</button>
      </div>
  
      {!! Form::close() !!}
  
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
  <script>
    $('.holiday_date').datetimepicker({
        format:'YYYY-MM-DD'
    });
</script>