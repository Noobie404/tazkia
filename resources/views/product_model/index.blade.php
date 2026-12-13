@extends('layouts.app')
@section('title', 'Product Models')

@section('content')

<section class="content-header">
    <h1>@lang( 'product_model.models' )
        <small>@lang( 'product_model.manage_your_models' )</small>
    </h1>
</section>

<section class="content">
    @component('components.widget', ['class' => 'box-primary', 'title' => __( 'product_model.all_your_models' )])
        @can('product_model.create')
            @slot('tool')
                <div class="box-tools">
                    <button type="button" class="btn btn-block btn-primary btn-modal" 
                        data-href="{{action('ProductModelController@create')}}" 
                        data-container=".product_models_modal">
                        <i class="fa fa-plus"></i> @lang( 'messages.add' )</button>
                </div>
            @endslot
        @endcan
        @can('product_model.view')
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="product_models_table">
                    <thead>
                        <tr>
                            <th>@lang( 'product_model.models' )</th>
                            <th>@lang( 'product_model.note' )</th>
                            <th>@lang( 'messages.action' )</th>
                        </tr>
                    </thead>
                </table>
            </div>
        @endcan
    @endcomponent

    <div class="modal fade product_models_modal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
    </div>

</section>

@endsection

@section('javascript')
<script type="text/javascript">
    $(document).ready(function(){
        var product_models_table = $('#product_models_table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{action("ProductModelController@index")}}',
            columnDefs: [ {
                "targets": 2,
                "orderable": false,
                "searchable": false
            }]
        });

        $(document).on('click', '.edit_product_model_button', function(){
            $('div.product_models_modal').load($(this).data('href'), function(){
                $(this).modal('show');
            });
        });

        $(document).on('click', '.delete_product_model_button', function(){
            swal({
                title: LANG.sure,
                icon: "warning",
                buttons: true,
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    var href = $(this).data('href');
                    var data = $(this).serialize();

                    $.ajax({
                        method: 'DELETE',
                        url: href,
                        dataType: 'json',
                        data: data,
                        success: function(result){
                            if(result.success == true){
                                toastr.success(result.msg);
                                product_models_table.ajax.reload();
                            } else {
                                toastr.error(result.msg);
                            }
                        }
                    });
                }
            });
        });

        $(document).on('submit', 'form#product_model_add_form, form#product_model_edit_form', function(e){
            e.preventDefault();
            var form = $(this);
            var data = form.serialize();

            $.ajax({
                method: 'POST',
                url: form.attr('action'),
                dataType: 'json',
                data: data,
                beforeSend: function(xhr){
                    __disable_submit_button(form.find('button[type="submit"]'));
                },
                success: function(result){
                    if(result.success == true){
                        $('div.product_models_modal').modal('hide');
                        toastr.success(result.msg);
                        product_models_table.ajax.reload();
                    } else {
                        toastr.error(result.msg);
                    }
                }
            });
        });
    });
</script>
@endsection
