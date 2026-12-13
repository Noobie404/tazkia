{!! Form::open(['url' => action('TransactionPaymentController@store'), 'method' => 'post', 'id' => 'transaction_payment_add_form', 'files' => true ]) !!}
{!! Form::hidden('transaction_id', null,['id' => 'transaction_id']); !!}
  <div class="payment_row">
    <div class="col-md-3">
      <div class="row">
        <div class="col-md-6" style="padding: 0px">
          <div class="form-group">
            {!! Form::label("amount" , __('lang_v1.receive_amount') . ':*') !!}
            {!! Form::text("amount", 0, ['class' => 'form-control input_number input_quantity', 'id' => 'receive_amount', 'required', 'placeholder' => 'Amount', 'data-rule-max-value' => @num_format($payment_line->amount ?? 0), 'data-max' => $payment_line->amount ?? 0, 'data-msg-max-value' => __('lang_v1.max_amount_to_be_paid_is', ['amount' => $amount_formated ?? 0.00]),'max' => $payment_line->amount ?? 0]); !!}
          </div>
        </div>
        <div class="col-md-6" style="padding: 0px 15px 0px 7px;">
          <div class="form-group">
            {!! Form::label("due" , __('lang_v1.due') . ':*') !!}
            {!! Form::text("due", @num_format($payment_line->amount ?? 0), ['class' => 'form-control input_number total_due', 'required', 'placeholder' => 'Due', 'data-rule-max-value' => @num_format($payment_line->amount ?? 0), 'data-due' => $payment_line->amount ?? 0, 'data-msg-max-value' => __('lang_v1.max_amount_to_be_paid_is', ['amount' => $amount_formated ?? 0.00]),'readonly']); !!}
          </div>
          {!! Form::hidden('', $payment_line->amount ?? 0, ['id' => 'due_hidden']) !!}
        </div>
      </div>      
    </div>
    <div class="col-md-3">
      <div class="form-group">
        {!! Form::label("paid_on" , __('lang_v1.paid_on') . ':*') !!}
        <div class="input-group">
          <span class="input-group-addon">
            <i class="fa fa-calendar"></i>
          </span>
          {!! Form::text('paid_on', @format_date($payment_line->paid_on ?? date('d-m-Y')), ['class' => 'form-control', 'required']); !!}
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="form-group">
        {!! Form::label("method" , __('purchase.payment_method') . ':*') !!}
        <div class="input-group">
          <span class="input-group-addon">
            <i class="fas fa-money-bill-alt"></i>
          </span>
          {!! Form::select("method", $payment_types, $payment_line->method ?? '', ['class' => 'form-control select2 payment_types_dropdown', 'required', 'style' => 'width:100%;']); !!}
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
    <div class="col-md-3 hide">
      <div class="form-group">
        {!! Form::label('document', __('purchase.attach_document') . ':') !!}
        {!! Form::file('document', ['accept' => implode(',', array_keys(config('constants.document_upload_mimes_types')))]); !!}
        <p class="help-block">
        @includeIf('components.document_help_text')</p>
      </div>
    </div>
    <div class="clearfix"></div>
    <div class="col-md-12">
      <div class="append_section">
        <div class="hide append_product_section">
          <div class="nested_col">
            <div class="col-md-6">
              <div class="form-group">
                {!! Form::select('product_extended[]',$products ?? [], null, ['class' => 'form-control']) !!}
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group">
                {!! Form::number('quantity_extended[]', 0, ['style' => '','class' => 'form-control','placeholder' => __('messages.please_enter')]) !!}
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                {!! Form::number('amount_extended[]', 0, ['style' => '','class' => 'form-control extended_product_add_section amount_extended','placeholder' => __('messages.please_enter')]) !!}
                <button type="button" class="btn btn-xs btn-info add_product_button"><i class="glyphicon glyphicon-plus"></i></button>
                <button type="button" class="btn btn-xs btn-danger delete_product_button"><i class="glyphicon glyphicon-trash"></i></button>
              </div>
            </div>
          </div>
        </div>
        @if (isset($sell_lines))
        <div class="extended_shipment_section">
          <?php $i = 0; ?>
          @foreach ($sell_lines as $key => $item)
          @php
            $line_price = ($item->unit_price_inc_tax * $item->quantity) ?? 0;
            $line_due = ($line_price - $item->paid_amount) ?? 0;
          @endphp
            @if ($line_due != 0)
            <div class="nested_col">
              <div class="col-md-3">
                <div class="form-group">
                  @if ($i == 0)
                  <label for="product_extended">Product:</label>
                  @endif
                  {!! Form::hidden('product_extended[]', $item->product_id, []) !!}
                  {!! Form::hidden('sale_line_extended[]', $item->id, []) !!}
                  {!! Form::text('', $item->product->name, ['class' => 'form-control', 'disabled']) !!}
                </div>
              </div>
              <div class="col-md-2">
                <div class="form-group">
                  @if ($i == 0)
                  <label>Brand:</label>
                  @endif
                  {!! Form::text('', optional($item->product->brand)->name, ['class' => 'form-control', 'disabled']) !!}
                </div>
              </div>
              <div class="col-md-1">
                <div class="form-group">
                  @if ($i == 0)
                  <label for="quantity_extended">Quantity:</label>
                  @endif
                  <input style="" class="form-control input_quantity" placeholder="Please Enter" name="quantity_extended[]" type="number" min="0" max="{{ $item->quantity }}" value="{{ $item->quantity }}" readonly>
                  </div>
              </div>
              <div class="col-md-2">
                <div class="form-group">
                  @if ($i == 0)
                  <label for="sell_amount_extended">Selling Price:</label>
                  @endif
                  <input style="" class="form-control input_quantity" placeholder="Please Enter" name="" type="number" min="0" max="{{ $line_price }}" value="{{ (float)($line_price) }}" readonly>
                  </div>
              </div>
              <div class="col-md-2">
                <div class="form-group">
                  @if ($i == 0)
                  <label for="sell_amount_extended">Due Amount:</label>
                  @endif
                  <input style="" class="form-control input_quantity due_extended" placeholder="Please Enter" name="" type="number" data-due="{{ ($line_due) }}" value="{{ (float)($line_due) }}" readonly>
                  </div>
              </div>
              <div class="col-md-2">
                <div class="form-group">
                  @if ($i == 0)
                  <label for="amount_extended">Amount:</label>
                  <br>
                  @endif
                  <input style="" class="form-control extended_product_add_section input_quantity amount_extended" placeholder="Please Enter" max="{{ $line_due }}" name="amount_extended[]" type="number" value="0">
                  {{-- <button type="button" class="btn btn-xs btn-info add_product_button"><i class="glyphicon glyphicon-plus"></i></button>
                  <button type="button" class="btn btn-xs btn-danger delete_product_button"><i class="glyphicon glyphicon-trash"></i></button> --}}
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
      @include('transaction_payment.payment_type_details')
    <div class="col-md-12">
      <div class="form-group">
        {!! Form::label("note", __('lang_v1.payment_note') . ':') !!}
        {!! Form::textarea("note", $payment_line->note ?? '', ['class' => 'form-control', 'rows' => 1]); !!}
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <button type="submit" class="btn btn-primary collection_submit">@lang( 'messages.save' )</button>
  </div>
{!! Form::close() !!}