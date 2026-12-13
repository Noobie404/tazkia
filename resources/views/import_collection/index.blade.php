@extends('layouts.app')
@section('title', __('lang_v1.import_collection'))

@section('content')
<br/>
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang('lang_v1.import_collection')</h1>
</section>

<!-- Main content -->
<section class="content">
    
@if (session('notification') || !empty($notification))
    <div class="row">
        <div class="col-sm-12">
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                @if(!empty($notification['msg']))
                    {{$notification['msg']}}
                @elseif(session('notification.msg'))
                    {{ session('notification.msg') }}
                @endif
              </div>
          </div>  
      </div>     
@endif
    <div class="row">
        <div class="col-sm-12">
            @component('components.widget', ['class' => 'box-primary'])
                {!! Form::open(['url' => action('ImportCollectionController@store'), 'method' => 'post', 'enctype' => 'multipart/form-data' ]) !!}
                    <div class="row">
                        <div class="col-sm-6">
                        <div class="col-sm-8">
                            <div class="form-group">
                                {!! Form::label('name', __( 'product.file_to_import' ) . ':') !!}
                                @show_tooltip(__('lang_v1.tooltip_collection'))
                                {!! Form::file('products_csv', ['accept'=> '.xls', 'required' => 'required']); !!}
                              </div>
                        </div>
                        <div class="col-sm-4">
                        <br>
                            <button type="submit" class="btn btn-primary">@lang('messages.submit')</button>
                        </div>
                        </div>
                    </div>

                {!! Form::close() !!}
                <br><br>
                <div class="row">
                    <div class="col-sm-4">
                        <a href="{{ asset('files/import_collection_template.xls') }}" class="btn btn-success" download><i class="fa fa-download"></i> @lang('lang_v1.download_template_file')</a>
                    </div>
                </div>
            @endcomponent
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            @component('components.widget', ['class' => 'box-primary', 'title' => __('lang_v1.instructions')])
            <strong>@lang('lang_v1.instruction_line1')</strong><br>@lang('lang_v1.instruction_line2')
            <br><br>
            <table class="table table-striped">
                <?php $col = 1; ?>
                <tr>
                    <th>@lang('lang_v1.col_no')</th>
                    <th>@lang('lang_v1.col_name')</th>
                    <th>@lang('lang_v1.instruction')</th>
                </tr>
                <tr>
                    <td>{{ $col++ }}</td>
                    <td>@lang('sale.invoice_no')<small class="text-muted">(@lang('lang_v1.required'))</small></td>
                    <td></td>
                </tr>
                <tr>
                    <td>{{ $col++ }}</td>
                    <td>@lang('lang_v1.receive_amount')<small class="text-muted">(@lang('lang_v1.required'))</small></td>
                    <td></td>
                <tr>
                    <td>{{ $col++ }}</td>
                    <td>@lang('lang_v1.paid_on')<small class="text-muted">(@lang('lang_v1.required'))</small></td>
                    <td></td>
                </tr>
                <tr>
                    <td>{{ $col++ }}</td>
                    <td>@lang('purchase.payment_method')<small class="text-muted">(@lang('lang_v1.required'))</small></td>
                    <td></td>
                </tr>
                <tr>
                    <td>{{ $col++ }}</td>
                    <td>@lang('lang_v1.cheque_no')</td>
                    <td></td>
                </tr>
                <tr>
                    <td>{{ $col++ }}</td>
                    <td>@lang('lang_v1.cheque_date')</td>
                    <td></td>
                </tr>
                <tr>
                    <td>{{ $col++ }}</td>
                    <td>@lang('lang_v1.issue_bank')</td>
                    <td></td>
                </tr>
                <tr>
                    <td>{{ $col++ }}</td>
                    <td>@lang('lang_v1.deposit_bank')</td>
                    <td></td>
                </tr>
                <tr>
                    <td>{{ $col++ }}</td>
                    <td>@lang('lang_v1.payment_note')</td>
                    <td></td>
                </tr>
            </table>
        @endcomponent
        </div>
    </div>
</section>
<!-- /.content -->

@endsection