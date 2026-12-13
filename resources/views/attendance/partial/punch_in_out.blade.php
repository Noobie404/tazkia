<input type="hidden" name="id" value="{{ $data->attendance_id ?? 0 }}">
<input type="hidden" name="employee_id" value="{{ $data->employee_id }}">
<input type="hidden" name="date" value="{{ $data->date }}">
@if ($type == 'punch_in')
<label>{{ __('In Time') }} <span class="text-danger">*</span></label>
<div class="form-group">
    <input type="text" name="check_in" class="form-control punch_in_out" value="{{ $data->check_in }}">
</div>
@else
<label>{{ __('Out Time') }}<span class="text-danger">*</span></label>
<div class="form-group">
    <input type="text" name="check_out" class="form-control punch_in_out" value="{{ $data->check_out }}">
</div>
@endif
<script>
    $('.punch_in_out').datetimepicker({
        format:'HH:mm:ss'
    });
</script>