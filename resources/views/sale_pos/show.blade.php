<div class="modal-dialog modal-xl no-print" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span
          aria-hidden="true">&times;</span></button>
      <h4 class="modal-title" id="modalTitle"> @lang('sale.sell_details') (<b>@if($sell->type == 'sales_order')
          @lang('restaurant.order_no') @else @lang('sale.invoice_no') @endif :</b> {{ $sell->invoice_no }})
      </h4>
    </div>
    <div class="modal-body">
      <div class="row">
        <div class="col-xs-12">
          <p class="pull-right"><b>@lang('messages.date'):</b> {{ @format_date($sell->transaction_date) }}</p>
        </div>
      </div>
      <div class="row">
        @php
        $custom_labels = json_decode(session('business.custom_labels'), true);
        $export_custom_fields = [];
        if (!empty($sell->is_export) && !empty($sell->export_custom_fields_info)) {
        $export_custom_fields = $sell->export_custom_fields_info;
        }
        @endphp
        <div class="@if(!empty($export_custom_fields)) col-sm-3 @else col-sm-4 @endif">
          <b>@if($sell->type == 'sales_order') {{ __('restaurant.order_no') }} @else {{ __('sale.invoice_no') }}
            @endif:</b> #{{ $sell->invoice_no }}<br>
          <b>{{ __('sale.status') }}:</b>
          @if($sell->status == 'draft' && $sell->is_quotation == 1)
          {{ __('lang_v1.quotation') }}
          @else
          {{ $statuses[$sell->status] ?? __('sale.' . $sell->status) }}
          @endif
          <br>
          @if($sell->type != 'sales_order')
          <b>{{ __('sale.payment_status') }}:</b>
          @if(!empty($sell->payment_status)){{ __('lang_v1.' . $sell->payment_status) }}
          <br>
          <b>{{ __('sale.invoice_type') }}:</b>
          @if(!empty($sell->service_custom_field_1)){{ $sell->service_custom_field_1 }}
          @endif
          @endif
          @endif
          @if(!empty($custom_labels['sell']['custom_field_1']))
          <br><strong>{{$custom_labels['sell']['custom_field_1'] ?? ''}}: </strong> {{$sell->custom_field_1}}
          @endif
          @if(!empty($custom_labels['sell']['custom_field_2']))
          <br><strong>{{$custom_labels['sell']['custom_field_2'] ?? ''}}: </strong> {{$sell->custom_field_2}}
          @endif
          @if(!empty($custom_labels['sell']['custom_field_3']))
          <br><strong>{{$custom_labels['sell']['custom_field_3'] ?? ''}}: </strong> {{$sell->custom_field_3}}
          @endif
          @if(!empty($custom_labels['sell']['custom_field_4']))
          <br><strong>{{$custom_labels['sell']['custom_field_4'] ?? ''}}: </strong> {{$sell->custom_field_4}}
          @endif

          @if(!empty($sales_orders))
          <br><br><strong>@lang('lang_v1.sales_orders'):</strong>
          <table class="table table-slim no-border">
            <tr>
              <th>@lang('lang_v1.sales_order')</th>
              <th>@lang('lang_v1.date')</th>
            </tr>
            @foreach($sales_orders as $so)
            <tr>
              <td>{{$so->invoice_no}}</td>
              <td>{{@format_datetime($so->transaction_date)}}</td>
            </tr>
            @endforeach
          </table>
          @endif
          @if($sell->document_path)
          <br>
          <br>
          <a href="{{$sell->document_path}}" download="{{$sell->document_name}}"
            class="btn btn-xs btn-success pull-left no-print">
            <i class="fa fa-download"></i>
            &nbsp;{{ __('purchase.download_document') }}
          </a>
          @endif
        </div>
        <div class="@if(!empty($export_custom_fields)) col-sm-3 @else col-sm-4 @endif">
          @if(!empty($sell->contact->supplier_business_name))
          {{ $sell->contact->supplier_business_name }}<br>
          @endif
          <b>{{ __('sale.customer_name') }}:</b> {{ $sell->contact->name }}<br>
          <b>{{ __('business.address') }}:</b><br>
          @if(!empty($sell->billing_address()))
          {{-- {{$sell->billing_address()}} --}}
          @else
          {!! $sell->billing_address !!}
          @if($sell->contact->mobile)
          <br>
          {{__('contact.mobile')}}: {{ $sell->contact->mobile }}
          @endif
          @if($sell->contact->alternate_number)
          <br>
          {{__('contact.alternate_contact_number')}}: {{ $sell->contact->alternate_number }}
          @endif
          @if($sell->contact->landline)
          <br>
          {{__('contact.landline')}}: {{ $sell->contact->landline }}
          @endif
          @endif

        </div>
        <div class="@if(!empty($export_custom_fields)) col-sm-3 @else col-sm-4 @endif">
          @if(in_array('tables' ,$enabled_modules))
          <strong>@lang('restaurant.table'):</strong>
          {{$sell->table->name ?? ''}}<br>
          @endif
          @if(in_array('service_staff' ,$enabled_modules))
          <strong>@lang('restaurant.service_staff'):</strong>
          {{$sell->service_staff->user_full_name ?? ''}}<br>
          @endif

          <strong>@lang('sale.shipping'):</strong>
          <span
            class="label @if(!empty($shipping_status_colors[$sell->shipping_status])) {{$shipping_status_colors[$sell->shipping_status]}} @else {{'bg-gray'}} @endif">{{$shipping_statuses[$sell->shipping_status] ?? '' }}</span><br>
          @if(!empty($sell->shipping_address()))
          {{$sell->shipping_address()}}
          @else
          {{$sell->shipping_address ?? '--'}}
          @endif
          @if(!empty($sell->delivered_to))
          <br><strong>@lang('lang_v1.delivered_to'): </strong> {{$sell->delivered_to}}
          @endif
          @if(!empty($sell->shipping_custom_field_1))
          <br><strong>{{$custom_labels['shipping']['custom_field_1'] ?? ''}}: </strong>
          {{$sell->shipping_custom_field_1}}
          @endif
          @if(!empty($sell->shipping_custom_field_2))
          <br><strong>{{$custom_labels['shipping']['custom_field_2'] ?? ''}}: </strong>
          {{$sell->shipping_custom_field_2}}
          @endif
          @if(!empty($sell->shipping_custom_field_3))
          <br><strong>{{$custom_labels['shipping']['custom_field_3'] ?? ''}}: </strong>
          {{$sell->shipping_custom_field_3}}
          @endif
          @if(!empty($sell->shipping_custom_field_4))
          <br><strong>{{$custom_labels['shipping']['custom_field_4'] ?? ''}}: </strong>
          {{$sell->shipping_custom_field_4}}
          @endif
          @if(!empty($sell->shipping_custom_field_5))
          <br><strong>{{$custom_labels['shipping']['custom_field_5'] ?? ''}}: </strong>
          {{$sell->shipping_custom_field_5}}
          @endif
          @php
          $medias = $sell->media->where('model_media_type', 'shipping_document')->all();
          @endphp
          @if(count($medias))
          @include('sell.partials.media_table', ['medias' => $medias])
          @endif

          @if(in_array('types_of_service' ,$enabled_modules))
          @if(!empty($sell->types_of_service))
          <strong>@lang('lang_v1.types_of_service'):</strong>
          {{$sell->types_of_service->name}}<br>
          @endif
          @if(!empty($sell->types_of_service->enable_custom_fields))
          <strong>{{ $custom_labels['types_of_service']['custom_field_1'] ?? __('lang_v1.service_custom_field_1' )}}:</strong>
          {{$sell->service_custom_field_1}}<br>
          <strong>{{ $custom_labels['types_of_service']['custom_field_2'] ?? __('lang_v1.service_custom_field_2' )}}:</strong>
          {{$sell->service_custom_field_2}}<br>
          <strong>{{ $custom_labels['types_of_service']['custom_field_3'] ?? __('lang_v1.service_custom_field_3' )}}:</strong>
          {{$sell->service_custom_field_3}}<br>
          <strong>{{ $custom_labels['types_of_service']['custom_field_4'] ?? __('lang_v1.service_custom_field_4' )}}:</strong>
          {{$sell->service_custom_field_4}}<br>
          <strong>{{ $custom_labels['types_of_service']['custom_field_5'] ?? __('lang_v1.custom_field', ['number' => 5])}}:</strong>
          {{$sell->service_custom_field_5}}<br>
          <strong>{{ $custom_labels['types_of_service']['custom_field_6'] ?? __('lang_v1.custom_field', ['number' => 6])}}:</strong>
          {{$sell->service_custom_field_6}}
          @endif
          @endif
        </div>
        @if(!empty($export_custom_fields))
        <div class="col-sm-3">
          @foreach($export_custom_fields as $label => $value)
          <strong>
            @php
            $export_label = __('lang_v1.export_custom_field1');
            if ($label == 'export_custom_field_1') {
            $export_label =__('lang_v1.export_custom_field1');
            } elseif ($label == 'export_custom_field_2') {
            $export_label = __('lang_v1.export_custom_field2');
            } elseif ($label == 'export_custom_field_3') {
            $export_label = __('lang_v1.export_custom_field3');
            } elseif ($label == 'export_custom_field_4') {
            $export_label = __('lang_v1.export_custom_field4');
            } elseif ($label == 'export_custom_field_5') {
            $export_label = __('lang_v1.export_custom_field5');
            } elseif ($label == 'export_custom_field_6') {
            $export_label = __('lang_v1.export_custom_field6');
            }
            @endphp

            {{$export_label}}
            :
          </strong> {{$value ?? ''}} <br>
          @endforeach
        </div>
        @endif
      </div>
      <br>
      <div class="row">
        <div class="col-sm-12 col-xs-12">
          <h4>{{ __('sale.products') }}:</h4>
        </div>

        <div class="col-sm-12 col-xs-12">
          <div class="table-responsive">
            @include('sale_pos.partials.sale_line_details')
          </div>
        </div>
      </div>
      @if ($sell->offer_id)
        <div class="row">
          <div class="col-sm-12 col-xs-12">
            <h4>{{ __('sale.offer_products') }}:</h4>
          </div>

          <div class="col-sm-12 col-xs-12">
            <div class="table-responsive">
              @include('sale_pos.partials.sale_line_offer_details')
            </div>
          </div>
        </div>
      @endif
      @if (!empty($has_returns))
      <div class="row">
        <div class="col-sm-12 col-xs-12">
          <h4>{{ __('sale.return_products') }}:</h4>
        </div>
        <div class="col-sm-12 col-xs-12">
          <div class="table-responsive">
            @include('sell_return.partials.return_line_details')
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-sm-12 col-xs-12">
          <h4>{{ __('lang_v1.sell_return_history') }}:</h4>
        </div>
        <div class="col-sm-12 col-xs-12">
          @foreach($return_invoices as $return)
          <div class="panel panel-default">
            <div class="panel-heading">
              <strong>#{{ $loop->iteration }}</strong>
              {{ __('sale.invoice_no') }}: {{ $return->invoice_no }} |
              {{ __('messages.date') }}: {{ @format_date($return->transaction_date) }} |
              {{ __('sale.total_amount') }}: <span class="display_currency" data-currency_symbol="false">{{ $return->final_total }}</span>
              <span class="pull-right">
                <a href="#" class="print-invoice" data-href="{{ action('SellReturnController@printInvoice', [$return->id]) }}">
                  <i class="fa fa-print"></i> {{ __('messages.print') }}
                </a>
              </span>
            </div>
            <div class="panel-body">
              @include('sell_return.partials.return_invoice_lines', ['return' => $return])
            </div>
          </div>
          @endforeach
        </div>
      </div>
      @endif
      <div class="row">
        @php
        $total_paid = 0;
        @endphp
        @if($sell->type != 'sales_order')
        <div class="col-sm-12 col-xs-12">
          <h4>{{ __('sale.payment_info') }}:</h4>
        </div>
        <div class="col-md-6 col-sm-12 col-xs-12">
          <div class="table-responsive">
            <table class="table bg-gray">
              <tr class="bg-green">
                <th>#</th>
                <th>{{ __('messages.date') }}</th>
                <th>{{ __('purchase.ref_no') }}</th>
                <th>{{ __('sale.amount') }}</th>
                <th>{{ __('sale.payment_mode') }}</th>
                <th>{{ __('sale.payment_note') }}</th>
              </tr>
              @foreach($sell->payment_lines as $payment_line)
              @php
              if($payment_line->is_return == 1){
              $total_paid -= $payment_line->amount;
              } else {
              $total_paid += $payment_line->amount;
              }
              @endphp
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ @format_date($payment_line->paid_on) }}</td>
                <td>{{ $payment_line->payment_ref_no }}</td>
                <td><span class="display_currency" data-currency_symbol="true">{{ $payment_line->amount }}</span></td>
                <td>
                  {{ $payment_types[$payment_line->method] ?? $payment_line->method }}
                  @if($payment_line->is_return == 1)
                  <br />
                  ( {{ __('lang_v1.change_return') }} )
                  @endif
                </td>
                <td>@if($payment_line->note)
                  {{ ucfirst($payment_line->note) }}
                  @else
                  --
                  @endif
                </td>
              </tr>
              @endforeach
            </table>
          </div>
        </div>
        @endif
        @if(isset($shipments))
        <div class="col-sm-12 col-xs-12">
          <h4>{{ __('sale.shipping_details') }}:</h4>
        </div>
        <div class="col-md-6 col-sm-12 col-xs-12">
          <div class="table-responsive">
            <table class="table bg-gray">
              <tr class="bg-green">
                <th>#</th>
                <th>{{ __('messages.date') }}</th>
                <th>{{ __('sale.products') }}</th>
                <th>{{ __('sale.qty') }}</th>
                <th>{{ __('sale.shipment_status') }}</th>
                {{-- <th>{{ __('sale.truck') }}</th> --}}
                {{-- <th>{{ __('sale.delivery_time') }}</th> --}}
              </tr>
              @foreach($shipments as $shipment)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ @format_date($shipment->shipment_date) }}</td>
                <td>{{ $shipment->product_name }}</td>
                <td>{{ $shipment->quantity }}</td>
                <td>{{ $shipment->shipping_status }}</td>
                {{-- <td>{{ $shipment->vehicle_info->name ?? null }}</td> --}}
                {{-- <td>{{ $shipment->shipment_date ?? null }}</td> --}}
              </tr>
              @endforeach
            </table>
          </div>
        </div>
        @endif
        <div class="col-md-6 col-sm-12 col-xs-12 @if($sell->type == 'sales_order') col-md-offset-6 @endif">
          <div class="table-responsive">
            <table class="table bg-gray">
              <tr>
                <th>{{ __('sale.total') }}: </th>
                <td></td>
                <td><span class="display_currency pull-right"
                    data-currency_symbol="false">{{ $sell->subtotal }}</span></td>
              </tr>
              <tr>
                <th>{{ __('sale.discount') }}:</th>
                <td><b>(-)</b></td>
                <td>
                  <div class="pull-right"><span class="display_currency" @if( $sell->discount_type == 'fixed')
                      data-currency_symbol="false" @endif>{{ $sell->discount_amount }}</span> @if( $sell->discount_type
                    == 'percentage') {{ '%'}} @endif</span></div>
                </td>
              </tr>
              @if(in_array('types_of_service' ,$enabled_modules) && !empty($sell->packing_charge))
              <tr>
                <th>{{ __('lang_v1.packing_charge') }}:</th>
                <td><b>(+)</b></td>
                <td>
                  <div class="pull-right"><span class="display_currency" @if( $sell->packing_charge_type == 'fixed')
                      data-currency_symbol="false" @endif>{{ $sell->packing_charge }}</span> @if(
                    $sell->packing_charge_type == 'percent') {{ '%'}} @endif </div>
                </td>
              </tr>
              @endif
              @if(session('business.enable_rp') == 1 && !empty($sell->rp_redeemed) )
              <tr>
                <th>{{session('business.rp_name')}}:</th>
                <td><b>(-)</b></td>
                <td> <span class="display_currency pull-right"
                    data-currency_symbol="false">{{ $sell->rp_redeemed_amount }}</span></td>
              </tr>
              @endif
              <tr>
                <th>{{ __('sale.order_tax') }}:</th>
                <td><b>(+)</b></td>
                <td class="text-right">
                  @if(!empty($order_taxes))
                  @foreach($order_taxes as $k => $v)
                  <span class="display_currency pull-right" data-currency_symbol="false">{{ $v }}</span><br>
                  {{-- <strong><small>{{$k}}</small></strong> - <span class="display_currency pull-right"
                    data-currency_symbol="false">{{ $v }}</span><br> --}}
                  @endforeach
                  @else
                  0.00
                  @endif
                </td>
              </tr>
              @if(!empty($line_taxes))
              <tr>
                <th>{{ __('lang_v1.line_taxes') }}:</th>
                <td></td>
                <td class="text-right">
                  @if(!empty($line_taxes))
                  @foreach($line_taxes as $k => $v)
                  <strong><small>{{$k}}</small></strong> - <span class="display_currency pull-right"
                    data-currency_symbol="false">{{ $v }}</span><br>
                  @endforeach
                  @else
                  0.00
                  @endif
                </td>
              </tr>
              @endif
              <tr>
                <th>{{ __('sale.shipping') }}: @if($sell->shipping_details)({{$sell->shipping_details}}) @endif</th>
                <td><b>(+)</b></td>
                <td><span class="display_currency pull-right"
                    data-currency_symbol="false">{{ $sell->shipping_charges }}</span></td>
              </tr>

              @if( !empty( $sell->additional_expense_value_1 ) && !empty( $sell->additional_expense_key_1 ))
              <tr>
                <th>{{ $sell->additional_expense_key_1 }}:</th>
                <td><b>(+)</b></td>
                <td><span class="display_currency pull-right">{{ $sell->additional_expense_value_1 }}</span></td>
              </tr>
              @endif
              @if( !empty( $sell->additional_expense_value_2 ) && !empty( $sell->additional_expense_key_2 ))
              <tr>
                <th>{{ $sell->additional_expense_key_2 }}:</th>
                <td><b>(+)</b></td>
                <td><span class="display_currency pull-right">{{ $sell->additional_expense_value_2 }}</span></td>
              </tr>
              @endif
              @if( !empty( $sell->additional_expense_value_3 ) && !empty( $sell->additional_expense_key_3 ))
              <tr>
                <th>{{ $sell->additional_expense_key_3 }}:</th>
                <td><b>(+)</b></td>
                <td><span class="display_currency pull-right">{{ $sell->additional_expense_value_3 }}</span></td>
              </tr>
              @endif
              @if( !empty( $sell->additional_expense_value_4 ) && !empty( $sell->additional_expense_key_4 ))
              <tr>
                <th>{{ $sell->additional_expense_key_4 }}:</th>
                <td><b>(+)</b></td>
                <td><span class="display_currency pull-right">{{ $sell->additional_expense_value_4 }}</span></td>
              </tr>
              @endif
              <tr>
                <th>{{ __('lang_v1.round_off') }}: </th>
                <td></td>
                <td><span class="display_currency pull-right"
                    data-currency_symbol="false">{{ $sell->round_off_amount }}</span></td>
              </tr>
              @if (isset($return_invoice))
              <tr>
                <th>{{ __('sale.total') }}: </th>
                <td></td>
                <td><span class="display_currency pull-right"
                    data-currency_symbol="false">{{ $sell->final_total_before_return }}</span></td>
              </tr>
              <tr>
                <th>{{ __('lang_v1.sell_return') }}: </th>
                <td><b>(-)</b></td>
                <td><span class="display_currency pull-right"
                    data-currency_symbol="false">{{ $sell->final_total_before_return - $sell->final_total }}</span></td>
              </tr>
              @endif
              <tr>
                <th>{{ __('sale.total_payable') }}: </th>
                <td></td>
                <td><span class="display_currency pull-right"
                    data-currency_symbol="false">{{ $sell->final_total }}</span></td>
              </tr>
              @if($sell->type != 'sales_order')
              <tr>
                <th>{{ __('sale.total_paid') }}:</th>
                <td></td>
                <td><span class="display_currency pull-right" data-currency_symbol="false">{{ $total_paid }}</span></td>
              </tr>
              <tr>
                <th>{{ __('sale.total_remaining') }}:</th>
                <td></td>
                <td>
                  <!-- Converting total paid to string for floating point substraction issue -->
                  @php
                  $total_paid = (string) $total_paid;
                  @endphp
                  <span class="display_currency pull-right"
                    data-currency_symbol="false">{{ $sell->final_total - $total_paid }}</span></td>
              </tr>
              @endif
            </table>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-sm-6">
          <strong>{{ __( 'sale.sell_note')}}:</strong><br>
          <p class="well well-sm no-shadow bg-gray">
            @if($sell->additional_notes)
            {!! nl2br($sell->additional_notes) !!}
            @else
            --
            @endif
          </p>
        </div>
        <div class="col-sm-6">
          <strong>{{ __( 'sale.staff_note')}}:</strong><br>
          <p class="well well-sm no-shadow bg-gray">
            @if($sell->staff_note)
            {!! nl2br($sell->staff_note) !!}
            @else
            --
            @endif
          </p>
        </div>
      </div>
      <div class="row">
        <div class="col-md-12">
          <strong>{{ __('lang_v1.activities') }}:</strong><br>
          @includeIf('activity_log.activities', ['activity_type' => 'sell'])
        </div>
      </div>
    </div>
    <div class="modal-footer">
      {!! Form::checkbox('show_include_vat', 1, $sell->tax_amount > 0 ? true : false, ['id' => 'show_include_vat']) !!}
      {!! Form::label('show_include_vat', __("sale.show_include_vat"), []) !!}
      </a>
      @if (isset($labour_cost))
        <a href="#" class="print-invoice btn btn-success"
          data-href="{{route('sell.printInvoice', [$labour_cost->id])}}?package_slip=true"><i class="fas fa-file-alt" aria-hidden="true"></i> @lang("sale.labour_cost")
        </a>
      @endif
      @if($sell->type != 'sales_order')
      @if (isset($shipments) && $shipments->count() > 1)
        @foreach ($shipments as $key => $item)
          <a href="#" class="print-invoice btn btn-success"
            data-href="{{route('sell.printInvoice', [$sell->id])}}?package_slip=true&multi-shipment={{ $item->id }}"><i class="fas fa-file-alt" aria-hidden="true"></i> @lang("lang_v1.packing_slip")-{{ $key+1 }}
          </a>
        @endforeach
      @endif
      <a href="#" class="print-invoice btn btn-success"
        data-href="{{route('sell.printInvoice', [$sell->id])}}?package_slip=true"><i class="fas fa-file-alt" aria-hidden="true"></i> @lang("lang_v1.packing_slip")
        </a>
      @endif
      @can('print_invoice')
      <a href="#" id="print_invoice_show" class="print-custom-invoice btn btn-primary" data-orghref="{{route('show_invoice', [$sell->id,'print_on_load=true'])}}" data-href="{{route('show_invoice', [$sell->id,'show_vat' => $sell->tax_amount > 0 ? 1 : 0])}}"><i
          class="fa fa-print" aria-hidden="true"></i> @lang("lang_v1.print_invoice")</a>
      @endcan
      <button type="button" class="btn btn-default no-print" data-dismiss="modal">@lang( 'messages.close' )</button>
      <div id="asdf"></div>
    </div>
  </div>
</div>

<script type="text/javascript">
  $(document).ready(function () {
    var element = $('div.modal-xl');
    __currency_convert_recursively(element);
  });

  $(document).on('change','#show_include_vat',function(){
    if ($(this).is(':checked')) {
      var param = "show_vat=1";
    }else{
      var param = "show_vat=0";
    }
    $('#print_invoice_show').attr('data-orghref', function(index, href) {

      var new_href = $('#print_invoice_show').attr('data-orghref');

      if (new_href.indexOf('?') > 0)
        new_href = new_href + '&' + param;
      else
        new_href = new_href + '?' + param;
      console.log(new_href);
      $('#print_invoice_show').attr('data-href',new_href);
      $('#print_invoice_show').data('href',new_href);
    });
  })
</script>