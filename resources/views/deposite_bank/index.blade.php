@extends('layouts.app')
@section('title', __('contact.deposite_bank'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang( 'contact.deposite_bank' )
    </h1>
</section>

<!-- Main content -->
<section class="content">
    @component('components.widget', ['class' => 'box-primary'])
        @can('user.create')
            @slot('tool')
                <div class="box-tools">
                    <button type="button" class="btn btn-primary btn-modal pull-right"
                        data-href="{{action('DepositeBankController@create')}}" data-container=".deposite_bank_info_modal"><i class="fa fa-plus"></i> @lang( 'messages.add' )</button>
                </div>
            @endslot
        @endcan
        @can('user.view')
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="deposite_bank_management_table">
                    <thead>
                        <tr>
                            <th>@lang( 'lang_v1.sl' )</th>
                            <th>@lang( 'contact.name' )</th>
                            <th>@lang( 'messages.action' )</th>
                        </tr>
                    </thead>
                </table>
            </div>
        @endcan
    @endcomponent

    <div class="modal fade deposite_bank_info_modal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
    </div>

</section>
<!-- /.content -->

@endsection
@section('javascript')
<script>
    var deposite_bank_management_table = $('#deposite_bank_management_table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '/deposite-bank',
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
            { data: 'action' }
        ]
    });
    $('div.deposite_bank_info_modal').on('shown.bs.modal', function(e) {
        $('.date-picker').datepicker({
            autoclose: true,
            endDate: 'today',
        });
        $('form#deposite_bank_info_form')
        .submit(function(e) {
            e.preventDefault();
        }).validate({        
                submitHandler: function(form) {
                    e.preventDefault();
                    var fd = new FormData();
                    var name= $('#name').val();
                    var account_id= $('#account_id').val();
                    fd.append('name',name);                    
                    fd.append('account_id',account_id);                    
                    $.ajax({
                        method: $(form).attr('method'),
                        url: $(form).attr('action'),
                        dataType: 'json',
                        data: fd,
                        contentType: false,
                        processData: false,
                        success: function(result) {
                            if (result.success == true) {
                                $('div.deposite_bank_info_modal').modal('hide');
                                toastr.success(result.msg);
                                deposite_bank_management_table.ajax.reload();
                            } else {
                                toastr.error(result.msg);
                            }
                        },
                    });
                }
            })
    });
    $(document).on('click', 'button.delete_deposite_bank_button', function() {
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
                            deposite_bank_management_table.ajax.reload();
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