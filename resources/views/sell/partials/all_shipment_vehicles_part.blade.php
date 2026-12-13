<!-- Main content -->
<section class="content no-print">
    @component('components.filters', ['title' => __('report.filters')])  
        <div class="col-md-3">
            <div class="form-group">
                {!! Form::label('shipment_list_filter_date_range', __('report.date_range') . ':') !!}
                {!! Form::text('shipment_list_filter_date_range', null, ['placeholder' => __('lang_v1.select_a_date_range'), 'class' => 'form-control', 'readonly']); !!}
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                {!! Form::label('sell_list_filter_customer_id',  __('contact.customer') . ':') !!}
                {!! Form::select('sell_list_filter_customer_id', $customers, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all')]); !!}
            </div>
        </div>
        {{-- <div class="col-md-3">
            <div class="form-group">
                {!! Form::label('created_by',  __('report.user') . ':') !!}
                {!! Form::select('created_by', $sales_representative, null, ['class' => 'form-control select2', 'style' => 'width:100%']); !!}
            </div>
        </div> --}}
        {{-- <div class="col-md-3">
            <div class="form-group">
                {!! Form::label('sell_list_filter_payment_status',  __('purchase.payment_status') . ':') !!}
                {!! Form::select('sell_list_filter_payment_status', ['paid' => __('lang_v1.paid'), 'due' => __('lang_v1.due'), 'partial' => __('lang_v1.partial'), 'overdue' => __('lang_v1.overdue')], null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all')]); !!}
            </div>
        </div> --}}
        <div class="col-md-3">
            {{-- <div class="form-group">
                {!! Form::label('shipping_filter_status',  __('lang_v1.shipping_status') . ':') !!}

                {!! Form::select('shipping_filter_status', $shipping_statuses, '', ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all') ]); !!}
            </div> --}}
        </div>
    @endcomponent
    @php
        $custom_labels = json_decode(session('business.custom_labels'), true);
    @endphp
    @component('components.widget', ['class' => 'box-primary'])
        @if(auth()->user()->can('access_shipping') ||
         auth()->user()->can('access_own_shipping') ||
          auth()->user()->can('access_commission_agent_shipping') )
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="all_shipment_vehicles">
                </table>
            </div>
        @endif
    @endcomponent
</section>