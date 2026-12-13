<div class="modal-dialog modal-lg" role="document">
  <div class="modal-content">
    {!! Form::open(['url' => action('TransactionPaymentController@update', [$payment_line->id]), 'method' => 'put', 'id' => 'transaction_payment_add_form', 'files' => true ]) !!}
    {!! Form::hidden('default_payment_accounts', !empty($transaction->location) ? $transaction->location->default_payment_accounts : '[]', ['id' => 'default_payment_accounts']) !!}

    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">@lang( 'purchase.edit_payment' )</h4>
    </div>

    <div class="modal-body">
      <div class="row">
        @if(!empty($transaction->contact))
        <div class="col-md-4">
          <div class="well">
            <strong>@lang('purchase.supplier'): </strong>{{ $transaction->contact->name }}<br>
            <strong>@lang('business.business'): </strong>{{ $transaction->contact->supplier_business_name }}
          </div>
        </div>
        @endif
        @if($transaction->type != 'opening_balance')
        <div class="col-md-4">
          <div class="well">
            <strong>@lang('purchase.ref_no'): </strong>{{ $transaction->ref_no }}<br>
            @if(!empty($transaction->location))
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
        @endif
      </div>
      <div class="row payment_row">
        <div class="col-md-4">
          <div class="form-group">
            {!! Form::label("amount" , __('sale.amount') . ':*') !!}
            <div class="input-group">
              <span class="input-group-addon">
                <i class="fas fa-money-bill-alt"></i>
              </span>
              {!! Form::text("amount", @num_format($payment_line->amount), ['class' => 'form-control input_number', 'required', 'placeholder' => 'Amount', 'id' => 'receive_amount_edit']) !!}
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            {!! Form::label("paid_on" , __('lang_v1.paid_on') . ':*') !!}
            <div class="input-group">
              <span class="input-group-addon">
                <i class="fa fa-calendar"></i>
              </span>
              {!! Form::text('paid_on', @format_date($payment_line->paid_on), ['class' => 'form-control', 'required']) !!}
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
              {!! Form::select("method", $payment_types, $payment_line->method, ['class' => 'form-control select2 payment_types_dropdown', 'required', 'style' => 'width:100%;']) !!}
            </div>
          </div>
        </div>
        <div class="col-md-4 hide">
          <div class="form-group">
            {!! Form::label('document', __('purchase.attach_document') . ':') !!}
            {!! Form::file('document', ['accept' => implode(',', array_keys(config('constants.document_upload_mimes_types')))]) !!}
            <p class="help-block">@lang('lang_v1.previous_file_will_be_replaced')
            @includeIf('components.document_help_text')</p>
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
                {!! Form::select("account_id", $accounts, !empty($payment_line->account_id) ? $payment_line->account_id : 3 , ['class' => 'form-control select2', 'id' => "account_id", 'style' => 'width:100%;', 'required']) !!}
              </div>
            </div>
          </div>
        @endif
        
        <div class="clearfix"></div>
          @include('transaction_payment.payment_type_details')
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label("note", __('lang_v1.payment_note') . ':') !!}
            {!! Form::textarea("note", $payment_line->note, ['class' => 'form-control', 'rows' => 3]) !!}
          </div>
        </div>
          {!! Form::hidden('', $due ?? 0, ['id' => 'due_hidden_edit']) !!}
          {!! Form::hidden('', $payment_line->amount ?? 0, ['id' => 'current_payment_amount_edit']) !!}
        @if (isset($sell_lines) && isset($payment_line) && isset($product_payments) && count($product_payments) > 0)
        <div class="col-md-12">
          <div class="append_section">
            @if (isset($sell_lines))
            <div class="extended_shipment_section">
              @foreach ($sell_lines as $line)
                @php
                  $line_total = ($line->quantity * $line->unit_price_before_discount) - $line->get_discount_amount() + $line->item_tax;
                  $line_due = $line_total - ($item->paid_amount ?? 0);
                @endphp
                <div class="nested_col">
                  <div class="col-md-4">
                     @if ($loop->first)
                        <label>@lang('product.product_name')</label>
                      @endif
                      <div class="form-group">
                        <input type="text" class="form-control" value="{{$line->product->name}}" readonly>
                        {!! Form::hidden('product_extended[]', $line->product_id) !!}
                        {!! Form::hidden('sale_line_extended[]', $line->id) !!}
                      </div>
                  </div>
                  <div class="col-md-2">
                     @if ($loop->first)
                        <label>@lang('sale.qty')</label>
                      @endif
                      <div class="form-group">
                        <input type="text" class="form-control" value="{{@num_format($line->quantity)}}" readonly>
                        {!! Form::hidden('quantity_extended[]', $line->quantity) !!}
                      </div>
                  </div>
                  <div class="col-md-2">
                    <div class="form-group">
                     @if ($loop->first)
                      <label for="sell_amount_extended">Price:</label>
                      @endif
                      <input style="" class="form-control input_quantity" placeholder="@lang('messages.please_enter')" name="" type="text" value="{{@num_format($line_total)}}" readonly>
                    </div>
                  </div>
                  <div class="col-md-2">
                     @if ($loop->first)
                        <label>Due</label>
                      @endif
                      <div class="form-group">
                        <input type="text" class="form-control due_extended" value="{{@num_format($line->due)}}" readonly>
                        {!! Form::hidden('line_total_extended[]', $line->line_total, ['class' => 'line_total_extended']) !!}
                      </div>
                  </div>
                  <div class="col-md-2">
                     @if ($loop->first)
                        <label>@lang('sale.amount')</label>
                      @endif
                      <div class="form-group">
                        <input type="text" name="amount_extended[]" class="form-control input_number amount_extended" value="{{$line->current_payment > 0 ? @num_format($line->current_payment) : 0}}" placeholder="@lang('sale.amount')">
                      </div>
                  </div>
                </div>
              @endforeach
            </div>
            @endif
          </div>
        </div>
        @endif
      </div>
    </div>

    <div class="modal-footer">
      <button type="submit" class="btn btn-primary">@lang( 'messages.update' )</button>
      <button type="button" class="btn btn-default" data-dismiss="modal">@lang( 'messages.close' )</button>
    </div>

    {!! Form::close() !!}

  </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->

<script type="text/javascript">
    $(document).ready(function() {
        var $modal = $('.edit_payment_modal');

        // Add product row
        $modal.on('click', '.add_product_button', function() {
            // Assuming .append_product_section exists in the document (possibly from main page)
            var newRow = $('.append_product_section').html();
            $(this).closest('.nested_col').after(newRow);
            updateModalTotal();
        });

        // Delete product row
        $modal.on('click', '.delete_product_button', function() {
            if ($modal.find('.extended_shipment_section .nested_col').length > 1) {
                $(this).closest('.nested_col').remove();
                updateModalTotal();
            } else {
                alert('@lang("lang_v1.at_least_one_product_required")');
            }
        });

        // Update total amount when amount fields change
        $modal.on('input', '.amount_extended', function() {
            var the = $(this);
            var line_due = __read_number(the.closest('.nested_col').find('.due_extended'));
            var current_val = __read_number(the);
            
            if (current_val > line_due) {
                current_val = line_due;
                the.val(parseFloat(current_val).toFixed(2));
            }
            
            updateModalTotal();
        });

        $modal.on('input', '#receive_amount_edit', function(e) {
            var receive_amount = __read_number($(this));
            var total_due = parseFloat($('#due_hidden_edit').val()) || 0; // Hidden input usually raw
            var current_payment_amount = parseFloat($('#current_payment_amount_edit').val()) || 0;
            
            // Maximum allowed is current payment amount + remaining due
            // This allows editing even when fully paid (due = 0)
            var max_allowed = current_payment_amount + total_due;

            if (parseFloat(receive_amount) > parseFloat(max_allowed)) {
                receive_amount = max_allowed;
                $(this).val(parseFloat(receive_amount).toFixed(2));
            }

            var allocated = 0;
            var $rows = $modal.find('.amount_extended');
          console.log(receive_amount, total_due);
            if (total_due > 0) {
                // Distribute proportionally based on line_due when there's remaining due
                $rows.each(function (i, r) {
                    var row = $(r);
                    var line_due = __read_number(row.closest('.nested_col').find('.due_extended'));
                    var amount = 0;

                    if (i === $rows.length - 1) {
                        amount = receive_amount - allocated;
                    } else {
                        amount = (receive_amount / max_allowed) * line_due;
                        amount = Number(amount.toFixed(2));
                    }
                    row.val(parseFloat(amount).toFixed(2));
                    allocated += amount;
                    console.log({amount});
                    console.log({line_due});
                });
            } else {
                // When fully paid (total_due = 0), distribute proportionally based on line_total
                var total_line_total = 0;
                var line_totals = [];
                
                // Calculate total of all line totals
                $rows.each(function (i, r) {
                    var row = $(r);
                    var line_total = parseFloat(row.closest('.nested_col').find('.line_total_extended').val()) || 0;
                    line_totals.push(line_total);
                    total_line_total += line_total;
                });
                
                // Distribute proportionally based on line totals
                if (total_line_total > 0) {
                    $rows.each(function (i, r) {
                        var row = $(r);
                        var amount = 0;

                        if (i === $rows.length - 1) {
                            amount = receive_amount - allocated;
                        } else {
                            amount = (receive_amount / total_line_total) * line_totals[i];
                            amount = Number(amount.toFixed(2));
                        }
                        row.val(parseFloat(amount).toFixed(2));
                        allocated += amount;
                    });
                }
            }
        });

        function updateModalTotal() {
            var total = 0;
            $modal.find('.amount_extended').each(function() {
                var val = __read_number($(this));
                total += val;
            });
            __write_number($modal.find('#receive_amount_edit'), total);
        }

        // Initialize total on load (optional, as values should be pre-filled mostly)
        // updateModalTotal(); 
    });
</script>