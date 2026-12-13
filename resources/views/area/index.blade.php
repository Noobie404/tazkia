@extends('layouts.app')
@section('title', __('contact.area'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang( 'contact.area' )
    </h1>
</section>

<!-- Main content -->
<section class="content">
    @component('components.widget', ['class' => 'box-primary'])
        @can('user.create')
            @slot('tool')
                <div class="box-tools">
                    <button type="button" class="btn btn-primary btn-modal pull-right"
                        data-href="{{action('AreaController@create')}}" data-container=".area_info_modal"><i class="fa fa-plus"></i> @lang( 'messages.add' )</button>
                </div>
            @endslot
        @endcan
        @can('user.view')
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="area_management_table">
                    <thead>
                        <tr>
                            <th>@lang( 'lang_v1.sl' )</th>
                            <th>@lang( 'contact.name' )</th>
                            <th>@lang( 'contact.region' )</th>
                            <th>@lang( 'messages.action' )</th>
                        </tr>
                    </thead>
                </table>
            </div>
        @endcan
    @endcomponent

    <div class="modal fade area_info_modal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
    </div>

</section>
<!-- /.content -->

@endsection
@section('javascript')
<script>
    var area_management_table = $('#area_management_table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '/area',
        columnDefs: [
            {
                targets: 2,
                orderable: false,
                searchable: false,
            },
        ],
        columns: [
            { data: 'id',searchable: false,sortable:false,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            { data: 'name' },
            { data: 'region' },
            { data: 'action' }
        ]
    });
    $('div.area_info_modal').on('shown.bs.modal', function(e) {
        $('.date-picker').datepicker({
            autoclose: true,
            endDate: 'today',
        });
        $('form#area_info_form')
        .submit(function(e) {
            e.preventDefault();
        }).validate({        
                submitHandler: function(form) {
                    e.preventDefault();
                    var fd = new FormData();
                    var name = $('#name').val();
                    var region_id = $('#region_id').val();
                    fd.append('name',name);                    
                    fd.append('region_id',region_id);                    
                    $.ajax({
                        method: $(form).attr('method'),
                        url: $(form).attr('action'),
                        dataType: 'json',
                        data: fd,
                        contentType: false,
                        processData: false,
                        success: function(result) {
                            if (result.success == true) {
                                $('div.area_info_modal').modal('hide');
                                toastr.success(result.msg);
                                area_management_table.ajax.reload();
                            } else {
                                toastr.error(result.msg);
                            }
                        },
                    });
                }
            })
    });
    $(document).on('click', 'button.delete_area_button', function() {
        swal({
            title: LANG.sure,
            icon: 'warning',
            buttons: true,
            dangerMode: true,
        }).then(willDelete => {
            if (willDelete) {
                var href = $(this).data('href');
                var data = $(this).serialize();
                $.ajax({
                    method: 'DELETE',
                    url: href,
                    dataType: 'json',
                    data: data,
                    success: function(result) {
                        if (result.success == true) {
                            toastr.success(result.msg);
                            area_management_table.ajax.reload();
                        } else {
                            toastr.error(result.msg);
                        }
                    },
                });
            }
        });
    });
</script>
@endsection