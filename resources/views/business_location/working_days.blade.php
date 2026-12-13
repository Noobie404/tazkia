@extends('layouts.app')
@section('title', __('business.working_days'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang( 'business.working_days' )
        <small>@lang( 'business.manage_your_working_days' )</small>
    </h1>
    <!-- <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Level</a></li>
        <li class="active">Here</li>
    </ol> -->
</section>

<!-- Main content -->
<section class="content">
    @component('components.widget', ['class' => 'box-primary', 'title' => __( 'business.all_your_working_days' )])
    <form action="{{ action('BusinessLocationController@updateWorkingDays')}}" method="post" id="working_days_form">
        <div class="box-body">
            <div class="col-md-12">
                <div class="form-group">
                    @foreach($working_days as $working_day)
                    <label class="checkbox-inline">
                        @if($working_day['working_status'] == 1)
                        <input type="hidden" name="day[]" value="1"><input checked type="checkbox"
                            onclick="this.previousSibling.value=1-this.previousSibling.value">
                        @else
                        <input type="hidden" name="day[]" value="0"><input type="checkbox"
                            onclick="this.previousSibling.value=1-this.previousSibling.value">
                        @endif
                        <span>{{ $working_day['day'] }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
        </div>
        <!-- /.box-body -->
        <div class="box-footer">
            <button type="submit" class="btn btn-primary btn-flat"><i class="icon fa fa-edit"></i>
                {{ __('Update') }}</button>
        </div>
    </form>
    @endcomponent

</section>
<!-- /.content -->

@endsection
@section('javascript')
    <script>
        $("#working_days_form").submit(function(e) {
            e.preventDefault();
            var form = $(this);
            var actionUrl = form.attr('action');
            $.ajax({
                type: "POST",
                url: actionUrl,
                data: form.serialize(),
                success: function(result){
                    if (result.success == true) {
                        toastr.success(result.msg);
                    } else {
                        toastr.error(result.msg);
                    }
                },
                complete(){
                    $("#working_days_form").find('button[type="submit"]').attr('disabled', false);
                }
            });
        });
    </script>
@endsection