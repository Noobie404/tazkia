<tr class="product_shipment">
    <td>
        <select class="form-control mousetrap valid select2  multiple_shipments" name="shipment[{{ $data['iteration'] }}][product_id][]" id="product-{{ $data['iteration'] }}"></select>
    </td>
    <td>
        <input type="number" class="form-control mousetrap input_quantity per-shipment-qty valid" name="shipment[{{ $data['iteration'] }}][quantity]" id="quantity{{ $data['iteration'] }}" value="{{ $data['qty'] }}" min="0">
    </td>
    <td>
        {!! Form::hidden('', $data['selectedvehicle'], ['class' => 'old_vehicle_id']) !!}
        {!! Form::select('shipment['.$data['iteration'].'][vehicle]', $data['vehicles'], $data['selectedvehicle'], ['class' => 'vehicle_dropdown select2']) !!}
    </td>
    <td>
        {!! Form::hidden('', $data['fulldate'], ['class' => 'old_shipment_date']) !!}
        <input type="text" class="form-control dob-date-picker" name="shipment[{{ $data['iteration'] }}][shipment_date]" id="purchase_price{{ $data['iteration'] }}" value="{{ date('m/d/Y',strtotime($data['fulldate'])) }}">
    </td>
</tr>