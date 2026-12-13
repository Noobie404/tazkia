<div class="modal-dialog" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">@lang( 'office.update_employee' )</h4>
    </div>
    {!! Form::open(array('url' => action('EmployeeController@update', [$employee_info->id]), 'method' => 'POST' , 'id' => 'employee_info_form', 'files' => true )) !!}
    
    <div class="modal-body">
      <div class="row">
        <div class="col-md-12">
          @if(!empty($parent_employees))
              <div class="form-group">
                <div class="checkbox">
                  <label>
                     {!! Form::checkbox('add_as_sub_cat', 1, !$is_parent,[ 'class' => 'toggler', 'id' => 'add_as_sub_cat', 'data-toggle_id' => 'parent_cat_div' ]); !!} @lang( 'lang_v1.add_as_sub_employee' )
                  </label>
                </div>
              </div>
              <div class="form-group @if($is_parent) {{'hide' }} @endif" id="parent_cat_div">
                {!! Form::label('parent_id', __( 'lang_v1.add_as_sub_employee' ) . ':') !!}
                {!! Form::select('parent_id', $parent_employees, $selected_parent, ['class' => 'form-control select2', 'style' => 'width:100%']); !!}
              </div>
          @endif
        </div>
        <div class="col-sm-12">
          <div class="form-group">
            {!! Form::label('business_location_id', __('lang_v1.business_location_address') . ':') !!}
            {!! Form::select('business_location_id', $business_locations, $employee_info->business_location_id, ['placeholder' => __('messages.please_select'), 'class' => 'form-control select2', 'required']); !!}
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            {!! Form::label('first_name', __( 'office.first_name' ) . ':*') !!}
            {!! Form::text('first_name', $employee_info->first_name, ['id'=>'first_name','class' => 'form-control', 'required', 'placeholder' => __( 'office.first_name' ) ]); !!}
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            {!! Form::label('last_name', __( 'office.last_name' ) . ':') !!}
            {!! Form::text('last_name',  $employee_info->last_name, ['id'=>'last_name','class' => 'form-control', 'placeholder' => __( 'office.last_name' ) ]); !!}
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            {!! Form::label('email', __( 'driver.email' ) . ':') !!}
            {!! Form::text('email', $employee_info->email, ['id'=>'email','class' => 'form-control', 'placeholder' => __( 'driver.email' ) ]); !!}
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            {!! Form::label('base_town', __( 'contact.base_town' ) . ':') !!}
            {!! Form::text('base_town', $employee_info->base_town, ['id'=>'base_town','class' => 'form-control', 'placeholder' => __( 'contact.base_town' ) ]); !!}
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            {!! Form::label('mobile', __( 'driver.mobile_no' ) . ':') !!}
            {!! Form::text('mobile', $employee_info->mobile ?? null, ['id'=>'mobile','class' => 'form-control', 'placeholder' => __( 'driver.mobile_no' ) ]); !!}
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            {!! Form::label('certificate', __( 'contact.certificate' ) . ':') !!}
            {!! Form::text('certificate', $employee_info->certificate ?? null, ['id'=>'certificate','class' => 'form-control', 'placeholder' => __( 'contact.certificate' ) ]); !!}
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            {!! Form::label('dob', __( 'lang_v1.dob' ) . ':') !!}
            {!! Form::text('dob',  $employee_info->dob ? @format_date($employee_info->dob) : null, ['id'=>'dob','class' => 'form-control date-picker','placeholder' => __('lang_v1.dob')]); !!}
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            {!! Form::label('designation', __( 'contact.designation' ) . ':') !!}
            {!! Form::select('designation', $designations,$employee_info->designation->id ?? null, ['id'=>'designation','class' => 'form-control select2' ]); !!}
          </div>
        </div>
        <div class="col-md-6 hide">
          <div class="form-group">
            {!! Form::label('region', __( 'contact.region' ).' :*') !!}
            {!! Form::select('region', $regions, $employee_info->region_id ?? null, ['id' => 'region' , 'class' => 'form-control select2']); !!}
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            {!! Form::label('joining_date', __( 'office.joining_date' ) . ':') !!}
            {!! Form::text('joining_date', $employee_info->joining_date ? @format_date($employee_info->joining_date) : null, ['id'=>'joining_date','class' => 'form-control date-picker','placeholder' => __('office.joining_date')]); !!}
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            {!! Form::label('resignation_date', __( 'office.resignation_date' ) . ':') !!}
            {!! Form::text('resignation_date', $employee_info->resignation_date ? @format_date($employee_info->resignation_date) : null, ['id'=>'resignation_date','class' => 'form-control date-picker','placeholder' => __('office.resignation_date')]); !!}
          </div>
        </div>  
        <div class="col-md-6">
          <div class="form-group">
            {!! Form::label('type', __( 'office.employment_type' ) . ':*') !!}
            {!! Form::select('type', ['part time'=>'Part Time','full time'=>'Full Time','contractual'=>'Contractual'], $employee_info->type, ['id' => 'type' , 'class' => 'form-control select2']); !!}
          </div>
        </div>
        {{-- <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('salary', __( 'office.salary' ) . ':*') !!}
            {!! Form::number('salary', $employee_info->salary, ['id'=>'salary','class' => 'form-control','placeholder' => __('office.salary'), 'min' => 100,'required']); !!}
          </div>
        </div> --}}
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('present_address', __( 'contact.present_address' ) . ':*') !!}
            {!! Form::textarea('present_address',$employee_info->present_address ?? '', ['id' => 'present_address', 'class' => 'form-control', 'rows' => 3, 'requried']); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('permanent_address', __( 'contact.permanent_address' ) . ':*') !!}
            {!! Form::textarea('permanent_address',$employee_info->permanent_address ?? '', ['id' => 'permanent_address', 'class' => 'form-control', 'rows' => 3, 'requried']); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {{-- <input type="checkbox" name="in_service" class="form-check-input" id="in_service" @if(!empty($employee_info->in_service))? checked @else @endif> --}}
            {!! Form::checkbox('in_service', null, $employee_info->in_service == 1 ? true : false , ['id' => 'in_service', 'class' => 'input-icheck']) !!}
            {!! Form::label('in_service', __( 'driver.in_service' )) !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('image', __( 'driver.image' ) . ':') !!}
            {!! Form::file('image', ['id' => 'upload_image', 'accept' => 'image/*']); !!}
            <small><p class="help-block">@lang('purchase.max_file_size', ['size' => (config('constants.document_size_limit') / 1000000)]) <br> @lang('lang_v1.aspect_ratio_should_be_1_1')</p></small>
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
  <script>
    $('#parent_id').select2();
  </script>