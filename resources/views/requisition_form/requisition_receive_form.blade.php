<div class="modal-dialog modal-xl" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('RequisitionController@postReceiveRequisition', [$requisitions->id]), 'method' => 'post', 'id' => 'requisition_received_form' ]) !!}

    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">@lang( 'office.requisition_info' )</h4>
    </div>

    <div class="modal-body">
      <div class="row">
        <div class="table-responsive">
          <table class="table table-bordered table-striped" id="requisitions_edit_table">
            <thead>
                <tr>
                  <th>@lang('lang_v1.received')</th>
                  <th>@lang('product.product_name')</th>
                  <th>@lang('lang_v1.items_received')</th>
                  <th>@lang('sale.unit_price')</th>
                  @if ($requisitions->type == 'office-returnable')
                  <th>@lang('office.receieved_at')</th>
                  @endif
                  <th>@lang('sale.total_amount')</th>
                </tr>
            </thead>
            <tbody>
              <?php $total_amount = 0; ?>
              @foreach ($requisitions->requisition_groups as $requisition)
              <?php 
                $single_row_price = (($requisition->received_quantity ?? $requisition->quantity)*($requisition->received_price ?? $requisition->purchase_price));
                $total_amount += $single_row_price;
              ?>
                <tr>
                  <td>
                    {!! Form::hidden('requisition_id[]', $requisition->id) !!}
                    {!! Form::hidden('is_complete[]', $requisition->is_complete, ['id'=>'is_complete_checkbox']) !!}
                    {!! Form::checkbox('', 1, $requisition->is_complete == 1 ? true : false,
                    ['class' => 'is_checked', 'id' => '',$requisition->is_complete == 1 ? 'disabled' : '']); !!}
                  </td>
                  <td>
                    <strong>product : </strong>{{ $requisition->product->name }}<br>
                    <strong>qty : </strong>{{ @format_quantity($requisition->quantity) }}
                    @if (isset($requisition->received_quantity) && $requisition->received_quantity < $requisition->quantity && $requisition->received_quantity > 0)
                        <small>( already received {{ @format_quantity($requisition->received_quantity) }})</small>
                    @endif
                    <br>
                    <strong>unit price : </strong>{{ @format_quantity($requisition->purchase_price) }}<br>
                    <strong>total price : </strong>{{ @format_quantity($requisition->quantity*$requisition->purchase_price) }}
                  </td>
                  <td>
                    {!! Form::number('quantity[]', $requisition->received_quantity ? $requisition->quantity-$requisition->received_quantity : $requisition->quantity, ['class' => 'form-control calculate_sum','min' => 0,'max' => ($requisition->quantity-($requisition->received_quantity ?? 0)), 'placeholder' => __( 'office.quantity' ) ]) !!}
                  </td>
                  <td>
                    {!! Form::number('purchase_price[]', $requisition->received_price ?? $requisition->purchase_price, ['class' => 'form-control calculate_sum', 'required', 'placeholder' => __( 'office.purchase_price' ) ]) !!}
                  </td>
                  @if ($requisition->type == 'office-returnable')
                  <td>
                    <div class="row">
                      <div class="col-md-12">
                        <div class="form-group">
                        {!! Form::text('to_time[]', @format_datetime($requisition->received_at ?? date('Y-m-d H:i:s')), ['class' => 'form-control datetime', 'required', 'placeholder' => __( 'office.receieved_at' ) ]); !!}
                        </div>
                      </div>
                    </div>
                  </td>
                  @endif
                  <td class="per_item_total_amount">{{ @format_quantity($single_row_price) }}</td>
                </tr>
              @endforeach
            </tbody>
            <tfoot>
              <tr clas="text-center">
                @if ($requisition->type == 'office-returnable')
                <td colspan="5" ></td>
                @else
                <td colspan="4" ></td>
                @endif
                <td id="total_amount">{{ number_format($total_amount,2) }}</td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>

    {{-- <div class="modal-body">
      <div class="row">
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('name', __( 'sale.product' ) . ':') !!}
            {!! Form::text('name', $requisition->product->name, ['class' => 'form-control', 'required', 'placeholder' => __( 'office.name_placeholder' ), 'disabled' => true ]); !!}
          </div>
        </div>
      </div>
      @if ($requisition->type == 'office-returnable')
        <div class="row">
          <div class="col-md-4">
            {!! Form::label('from_time', __( 'office.from_time' ) . ':') !!}
          </div>
          <div class="col-md-4">
            {{ @format_datetime($requisition->acquired_from_time) }}
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            {!! Form::label('to_time', __( 'office.to_time' ) . ':') !!}
          </div>
          <div class="col-md-4">
            {{ @format_datetime($requisition->acquired_to_time) }}
          </div>
        </div>
      @endif
      <div class="row">
        <div class="col-md-4">
          {!! Form::label('quantity', __( 'sale.requested_qty' ) . ':') !!}
        </div>
        <div class="col-md-5">
          {{ $requisition->quantity }}
        </div>
      </div>
      <div class="row">
        <div class="col-md-4">
          {!! Form::label('purchase_price', __( 'sale.reques_unit_price' ) . ':') !!}
        </div>
        <div class="col-md-4">
          {{ $requisition->purchase_price }}
        </div>
      </div>
      <hr>
      <div class="row margin-bottom">
        <div class="col-md-4">
          {!! Form::label('total', __( 'sale.total' ) . ':') !!}
        </div>
        <div class="col-md-4">
          @format_currency($requisition->quantity*$requisition->purchase_price)
        </div>
      </div>
      <div class="row">
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('received_quantity', __( 'sale.received_unit_price' ) . ':') !!}
            {!! Form::number('received_quantity', $requisition->received_quantity ?? $requisition->quantity, ['class' => 'form-control','min' => 0, 'placeholder' => __( 'office.quantity' ) ]); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            {!! Form::label('received_price', __( 'sale.received_qty' ) . ':*') !!}
            {!! Form::number('received_price', $requisition->received_price ?? $requisition->purchase_price, ['class' => 'form-control','min' => 0, 'required', 'placeholder' => __( 'office.purchase_price' ) ]); !!}
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            <div class="checkbox">
              <label>
                {!! Form::checkbox('is_complete', 1, $requisition->is_complete, [ 'class' => 'input-icheck',$requisition->is_complete == 1 ? 'disabled' : '']); !!} {{ __( 'sale.is_complete' ) }}
              </label>
            </div>
          </div>
        </div>
      </div>
    </div> --}}

    <div class="modal-footer">
      <button type="submit" class="btn btn-primary" @if ($requisitions->is_complete == 1) disabled @endif>@lang( 'messages.save' )</button>
      <button type="button" class="btn btn-default" data-dismiss="modal">@lang( 'messages.close' )</button>
    </div>

    {!! Form::close() !!}

  </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->
<script>
  $('.datetime').datetimepicker({
    format: moment_date_format + ' ' + moment_time_format,
    ignoreReadonly: true,
  });
  $(document).on('input','.calculate_sum',function(){
    var total_amount = 0;
      
    $('#requisitions_edit_table tbody tr').each(function(i1,row1){
      var amount = 1;
      $(row1).find('.calculate_sum').each(function(i2,row2){
        var row2 = $(row2);
        var single_amount = row2.val();
        amount *= single_amount;
      })
      total_amount += amount;
      $(row1).find('.per_item_total_amount').text(parseFloat(amount).toFixed(2));
    })
    $('#total_amount').text(parseFloat(total_amount).toFixed(2));
  })
  $('.is_checked').change(function() {
    if(this.checked) {
      $(this).closest('td').find('#is_complete_checkbox').val(1);
    }else{
      $(this).closest('td').find('#is_complete_checkbox').val(0);
    }
  });
</script>