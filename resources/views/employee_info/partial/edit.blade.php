<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('EmployeeController@updateTarget', [$employee_target->id]), 'method' => 'post', 'id' => 'target_add_edit_form' ]) !!}
    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">@lang( 'lang_v1.update_target' ) For <span id="modal_header"></span></h4>
    </div>

    <div class="modal-body">
      {!! Form::hidden('employee_id', 0, ['id' => 'employee_id']) !!}
      {!! Form::hidden('month', 0, ['id' => 'month']) !!}
      <div class="form-group">
        {!! Form::label('target','Enter Target' . ':*') !!}
          {!! Form::number('target', $employee_target->target, ['class' => 'form-control', 'required', 'placeholder' => 'Enter Target']); !!}
      </div>
    </div>

    <div class="modal-footer">
      <button type="submit" class="btn btn-primary">@lang( 'messages.update' )</button>
      <button type="button" class="btn btn-default" data-dismiss="modal">@lang( 'messages.close' )</button>
    </div>

    {!! Form::close() !!}

  </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->