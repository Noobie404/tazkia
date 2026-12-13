@extends('layouts.app')
@section('title', __('report.recovered_expense_report'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>{{ __('report.recovered_expense_report')}}</h1>
</section>

<!-- Main content -->
<section class="content">
    <div class="row no-print">
        <div class="col-md-12">
            @component('components.filters', ['title' => __('report.filters')])
              {!! Form::open(['url' => action('ReportController@getRecoveredExpenseReport'), 'method' => 'get' ]) !!}
                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('trending_product_date_range', __('report.date_range') . ':') !!}
                        {!! Form::text('date_range', null , ['placeholder' => __('lang_v1.select_a_date_range'), 'class' => 'form-control', 'id' => 'trending_product_date_range']); !!}
                    </div>
                </div>
                <div class="col-sm-12">
                  <button type="submit" class="btn btn-primary pull-left">@lang('report.apply_filters')</button>
                </div> 
                {!! Form::close() !!}
            @endcomponent
        </div>
    </div>
    {{-- <div class="row">
        <div class="col-xs-12">
            @component('components.widget', ['class' => 'box-primary'])
                {!! $chart->container() !!}
            @endcomponent
        </div>
    </div> --}}
    <div class="row">
        <div class="col-md-12">
        @component('components.widget', ['class' => 'box-primary'])
            <table class="table" id="recovered_expense_report_table">
                <thead>
                    <tr>
                        <th>@lang( 'lang_v1.sl' )</th>
                        <th>@lang( 'lang_v1.date' )</th>
                        <th>@lang( 'expense.recovered' )</th>
                        <th>@lang( 'expense.expense' )</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $total_expense = 0;
                        $total_recovered = 0;
                        // dd($expenses);
                    @endphp
                    @foreach($expenses as $expense)
                        <tr>
                            <td>{{ $loop->index+1 }}</td>
                            <td>{{ $expense->date }}</td>
                            <td>{{ @num_format($expense->recovered_amount) }}</td>
                            <td>{{ @num_format($expense->total_expense) }}</td>
                        </tr>
                        @php
                            $total_recovered += $expense->recovered_amount;
                            $total_expense += $expense->total_expense;
                        @endphp
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-gray font-17 footer-total">
                        <td colspan="2" class="text-center">@lang('sale.total')</td>
                        <td>{{ @num_format($total_recovered) }}</td>
                        <td>{{ @num_format($total_expense) }}</td>
                        {{-- <td><span class="display_currency" data-currency_symbol="true">{{$total_expense}}</span></td> --}}
                    </tr>
                </tfoot>
            </table>
        @endcomponent
        </div>
    </div>

</section>
<!-- /.content -->

@endsection

@section('javascript')
    <script src="{{ asset('js/report.js?v=' . $asset_v) }}"></script>
@endsection