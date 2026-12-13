<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('TransactionPaymentController@store'), 'method' => 'post', 'id' => 'transaction_payment_add_form', 'files' => true ]) !!}
    {!! Form::hidden('transaction_id', $transaction->id); !!}
    @if(!empty($transaction->location))
      {!! Form::hidden('default_payment_accounts', $transaction->location->default_payment_accounts, ['id' => 'default_payment_accounts']); !!}
    @endif
    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">@lang( 'purchase.add_payment' )</h4>
    </div>

    <div class="modal-body">
      <div class="row">
      @if(!empty($transaction->contact))
        <div class="col-md-4">
          <div class="well">
            <strong>
            @if(in_array($transaction->type, ['purchase', 'purchase_return']))
              @lang('purchase.supplier') 
            @elseif(in_array($transaction->type, ['sell', 'sell_return']))
              @lang('contact.customer') 
            @endif
            </strong>:{{ $transaction->contact->name }}<br>
            @if($transaction->type == 'purchase')
            <strong>@lang('business.business'): </strong>{{ $transaction->contact->supplier_business_name }}
            @endif
          </div>
        </div>
        @endif
        <div class="col-md-4">
          <div class="well">
          @if(in_array($transaction->type, ['sell', 'sell_return']))
            <strong>@lang('sale.invoice_no'): </strong>{{ $transaction->invoice_no }}
          @else
            <strong>@lang('purchase.ref_no'): </strong>{{ $transaction->ref_no }}
          @endif
          @if(!empty($transaction->location))
            <br>
            <strong>@lang('purchase.location'): </strong>{{ $transaction->location->name }}
          @endif
          </div>
        </div>
        <div class="col-md-4">
          <div class="well">
            <strong>@lang('sale.total_amount'): </strong><span class="display_currency" data-currency_symbol="true">{{ $transaction->final_total }}</span><br>
            <strong>@lang('purchase.payment_note'): </strong>
            @if(!empty($transaction->additional_notes))
            {{ $transaction->additional_notes }}
            @else
              --
            @endif
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-12">
          @if(!empty($transaction->contact))
            <strong>@lang('lang_v1.advance_balance'):</strong> <span class="display_currency" data-currency_symbol="true">{{$transaction->contact->balance}}</span>

            {!! Form::hidden('advance_balance', $transaction->contact->balance, ['id' => 'advance_balance', 'data-error-msg' => __('lang_v1.required_advance_balance_not_available')]); !!}
          @endif
        </div>
      </div>
      <div class="row payment_row">
        <div class="col-md-4">
          <div class="form-group">
            {!! Form::label("amount" , __('sale.amount') . ':*') !!}
            <div class="input-group">
              <span class="input-group-addon">
                <i class="fas fa-money-bill-alt"></i>
              </span>
              {!! Form::text("amount", @num_format($payment_line->amount), ['class' => 'form-control input_number', 'required', 'placeholder' => 'Amount', 'id' => 'amount', 'data-rule-max-value' => @num_format($payment_line->amount), 'data-msg-max-value' => __('lang_v1.max_amount_to_be_paid_is', ['amount' => $amount_formated])]); !!}
            </div>
          </div>
        </div>
        {!! Form::hidden('', $payment_line->amount ?? 0, ['id' => 'due_hidden']) !!}
        <div class="col-md-4">
          <div class="form-group">
            {!! Form::label("paid_on" , __('lang_v1.paid_on') . ':*') !!}
            <div class="input-group">
              <span class="input-group-addon">
                <i class="fa fa-calendar"></i>
              </span>
              {!! Form::text('paid_on', @format_date($payment_line->paid_on), ['class' => 'form-control', 'required']); !!}
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            {!! Form::label("method" , __('purchase.payment_method') . ':*') !!}
            <div class="input-group">
              <span class="input-group-addon">
                <i class="fas fa-money-bill-alt"></i>
              </span>
              {!! Form::select("method", $payment_types, $payment_line->method, ['class' => 'form-control select2 payment_types_dropdown', 'required', 'style' => 'width:100%;']); !!}
            </div>
          </div>
        </div>
        @if(!empty($accounts))
          <div class="col-md-6">
            <div class="form-group">
              {!! Form::label("account_id" , __('lang_v1.payment_account') . ':*') !!}
              <div class="input-group">
                <span class="input-group-addon">
                  <i class="fas fa-money-bill-alt"></i>
                </span>
                {!! Form::select("account_id", $accounts, !empty($payment_line->account_id) ? $payment_line->account_id : 3 , ['class' => 'form-control select2', 'id' => "account_id", 'style' => 'width:100%;', 'required']); !!}
              </div>
            </div>
          </div>
        @endif
        <div class="col-md-4 hide">
          <div class="form-group">
            {!! Form::label('document', __('purchase.attach_document') . ':') !!}
            {!! Form::file('document', ['accept' => implode(',', array_keys(config('constants.document_upload_mimes_types')))]); !!}
            <p class="help-block">
            @includeIf('components.document_help_text')</p>
          </div>
        </div>
        <div class="clearfix"></div>
          @include('transaction_payment.payment_type_details')
        @if (isset($sell_lines) && in_array($transaction->type, ['sell', 'sell_return']))
        <div class="col-md-12">
          <div class="append_section">
            @if (isset($sell_lines))
            <div class="extended_shipment_section">
              <?php $i = 0; ?>
              @foreach ($sell_lines as $key => $item)
              @php
                $line_total = ($item->quantity * $item->unit_price_before_discount) - $item->get_discount_amount() + $item->item_tax;
                $line_due = $line_total - ($item->paid_amount ?? 0);
              @endphp
                @if ($line_due > 0)
                <div class="nested_col">
                  <div class="col-md-4">
                    <div class="form-group">
                      @if ($i == 0)
                      <label for="product_extended">@lang('product.product_name'):</label>
                      @endif
                      {!! Form::hidden('product_extended[]', $item->product_id, []) !!}
                      {!! Form::hidden('sale_line_extended[]', $item->id, []) !!}
                      {!! Form::text('', $item->product->name, ['class' => 'form-control', 'readonly']) !!}
                    </div>
                  </div>
                  <div class="col-md-2">
                    <div class="form-group">
                      @if ($i == 0)
                      <label for="quantity_extended">@lang('sale.qty'):</label>
                      @endif
                      <input style="" class="form-control input_quantity" placeholder="@lang('messages.please_enter')" name="quantity_extended[]" type="text" value="{{@num_format($item->quantity)}}" readonly>
                    </div>
                  </div>
                  <div class="col-md-2">
                    <div class="form-group">
                      @if ($i == 0)
                      <label for="sell_amount_extended">Price:</label>
                      @endif
                      <input style="" class="form-control input_quantity" placeholder="@lang('messages.please_enter')" name="" type="text" value="{{@num_format($line_total)}}" readonly>
                    </div>
                  </div>
                  <div class="col-md-2">
                    <div class="form-group">
                      @if ($i == 0)
                      <label for="sell_amount_extended">Due:</label>
                      @endif
                      <input style="" class="form-control input_quantity due_extended" placeholder="@lang('messages.please_enter')" name="" type="text" data-due="{{ $line_due }}" value="{{@num_format($line_due)}}" readonly>
                      {!! Form::hidden('line_total_extended[]', $line_total, ['class' => 'line_total_extended']) !!}
                    </div>
                  </div>
                  <div class="col-md-2">
                    <div class="form-group">
                      @if ($i == 0)
                      <label for="amount_extended">@lang('sale.amount'):</label>
                      <br>
                      @endif
                      <input style="" class="form-control extended_product_add_section input_number amount_extended" placeholder="@lang('messages.please_enter')" max="{{ $line_due }}" name="amount_extended[]" type="text" value="0">
                    </div>
                  </div>
                </div>
                @endif
                <?php $i++ ?>
              @endforeach
            </div>
            @endif
          </div>
        </div>
        @endif
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label("note", __('lang_v1.payment_note') . ':') !!}
            {!! Form::textarea("note", $payment_line->note, ['class' => 'form-control', 'rows' => 3]); !!}
          </div>
        </div>
      </div>
    </div>

    <div class="modal-footer">
      <button type="submit" class="btn btn-primary">@lang( 'messages.save' )</button>
      <button type="button" class="btn btn-default" data-dismiss="modal">@lang( 'messages.close' )</button>
    </div>

    {!! Form::close() !!}

  </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->

@if (isset($sell_lines) && in_array($transaction->type, ['sell', 'sell_return']))
<script type="text/javascript">
    $(document).ready(function() {
      $('#amount').trigger('input');
        var $modal = $('.payment_modal');
        
        // Update total amount when product amount fields change
        $modal.on('input', '.amount_extended', function() {
            var the = $(this);
            var line_due = __read_number(the.closest('.nested_col').find('.due_extended'));
            var current_val = __read_number(the);
            
            // Cap at line due amount
            if (current_val > line_due) {
                current_val = line_due;
                the.val(parseFloat(current_val).toFixed(2));
            }
            
            updatePaymentTotal();
        });

        // Update product amounts when main payment amount changes
        $modal.on('input', '#amount', function(e) {
            var receive_amount = __read_number($(this));
            var total_due = parseFloat($('#due_hidden').val()) || 0;
            
            // Cap at total due
            if (receive_amount > total_due) {
                receive_amount = total_due;
                $(this).val(parseFloat(receive_amount).toFixed(2));
            }

            var allocated = 0;
            var $rows = $modal.find('.amount_extended');

            if (total_due > 0) {
                // Calculate total of all line dues for proportional distribution
                var total_line_due = 0;
                var line_dues = [];
                
                $rows.each(function (i, r) {
                    var row = $(r);
                    var line_due = __read_number(row.closest('.nested_col').find('.due_extended'));
                    line_dues.push(line_due);
                    total_line_due += line_due;
                });
                
                // Distribute proportionally based on line_due
                if (total_line_due > 0) {
                    $rows.each(function (i, r) {
                        var row = $(r);
                        var amount = 0;

                        if (i === $rows.length - 1) {
                            amount = receive_amount - allocated;
                        } else {
                            amount = (receive_amount / total_line_due) * line_dues[i];
                            amount = Number(amount.toFixed(2));
                        }
                        row.val(parseFloat(amount).toFixed(2));
                        allocated += amount;
                    });
                }
            }
        });

        function updatePaymentTotal() {
            var total = 0;
            $modal.find('.amount_extended').each(function() {
                var val = __read_number($(this));
                total += val;
            });
            __write_number($modal.find('#amount'), total);
        }
    });
</script>
@endif