@extends('layouts.app')
@section('title', __('product.defective_products'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang( 'product.defective_products' )
    </h1>
</section>

<!-- Main content -->
<section class="content">
    @component('components.widget', ['class' => 'box-primary'])
        @can('defective.create')
            @slot('tool')
                <div class="box-tools">
                    <a class="btn btn-primary pull-right" href="{{action('DefectiveController@create')}}"><i class="fa fa-plus"></i> @lang( 'messages.add' )</a>
                </div>
            @endslot
        @endcan
        @can('defective.view')
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="defective_management_table">
                    <thead>
                        <tr>
                            <th>@lang( 'lang_v1.sl' )</th>
                            <th>@lang( 'product.product_name' )</th>
                            <th>@lang( 'product.barcode' )</th>
                            <th>@lang( 'messages.comment' )</th>
                            <th>@lang( 'messages.action' )</th>
                        </tr>
                    </thead>
                </table>
            </div>
        @endcan
    @endcomponent

    <div class="modal fade defective_info_modal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
    </div>

</section>
<!-- /.content -->

@endsection
@section('javascript')
<script>
    var defective_management_table = $('#defective_management_table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '/defective-product',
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
            { data: 'product_name', name: 'p.name' },
            { data: 'barcode' },
            { data: 'comment' },
            { data: 'action' }
        ]
    });
    $('div.defective_info_modal').on('shown.bs.modal', function(e) {
        $('.date-picker').datepicker({
            autoclose: true,
            endDate: 'today',
        });
        $('form#defective_info_form')
        .submit(function(e) {
            e.preventDefault();
        }).validate({        
                submitHandler: function(form) {
                    e.preventDefault();
                    var fd = new FormData();
                    var product_id= $('#product_id').val();
                    var barcode= $('#barcode').val();
                    fd.append('product_id',product_id);                    
                    fd.append('barcode',barcode);                    
                    $.ajax({
                        method: $(form).attr('method'),
                        url: $(form).attr('action'),
                        dataType: 'json',
                        data: fd,
                        contentType: false,
                        processData: false,
                        success: function(result) {
                            if (result.success == true) {
                                $('div.defective_info_modal').modal('hide');
                                toastr.success(result.msg);
                                defective_management_table.ajax.reload();
                            } else {
                                toastr.error(result.msg);
                            }
                        },
                    });
                }
            })
    });
    $(document).on('click', 'button.delete_defective_button', function() {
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
                            defective_management_table.ajax.reload();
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