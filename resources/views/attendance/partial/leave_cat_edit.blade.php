<div class="modal-dialog" role="document">
    <div class="modal-content">
  
      {!! Form::open(['url' => action('AttendanceController@updateLeaveCategory',$leave_cat->id), 'method' => 'post', 'id' => 'leave_cat_info_form']) !!}
  
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">@lang( 'attendance.rdit_leave_cat' )</h4>
      </div>
  
      <div class="modal-body">
        <div class="row">
          
          <div class="col-md-12">
            <div class="form-group">
              {!! Form::label('leave_name', __( 'attendance.leave_name' ) . ':*') !!}
              {!! Form::text('leave_name', $leave_cat->leave_category ?? null, ['id'=>'leave_name','class' => 'form-control', 'required', 'placeholder' => __( 'attendance.leave_name' ) ]); !!}
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              {!! Form::label('status', __( 'lang_v1.status' ) . ':*') !!}
              {!! Form::select('status', array(1 => 'Published',2 => 'Unpublished'), $leave_cat->publication_status ?? 1, ['class' => 'form-control', 'required','placeholder' => __('lang_v1.select_status')]) !!}
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              {!! Form::label('description', __( 'lang_v1.description' ) . ':*') !!}
              {!! Form::textarea('description', $leave_cat->leave_category_description ?? null, ['id' => 'description', 'required','placeholder' => __('lang_v1.description') , 'class' => 'form-control']); !!}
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