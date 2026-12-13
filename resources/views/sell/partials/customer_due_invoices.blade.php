@foreach ($invoices as $key => $invoice)
    <tr data-href="{{ action("SellController@show", [$invoice->id]) }}">
        {!! Form::hidden('due_invoice_id[]', $invoice->id, []) !!}
        <td>{{ $loop->index+1 }}</td>
        <td>#{{ $invoice->invoice_no }}</td>
        <td>{{ $invoice->sale_date }}</td>
        <td>{{ $invoice->total_quantity }}</td>
        <td>{{ $invoice->final_total }}</td>
        <td>{{ $invoice->total_paid ?? 0 }}</td>
        <td>{{ $invoice->final_total-$invoice->total_paid }}</td>
        <td class="clickable_td">
            <div>
                <input type="number" class="form-control mousetrap input_quantity valid due_invoice_inputs" name="due_invoice_inputs[{{ $key }}]" value="0" min="0" max="{{ $invoice->final_total-$invoice->total_paid }}">
            </div>
        </td>
    </tr>
@endforeach