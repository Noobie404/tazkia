<thead>
    <th>Date/Vehicles</th>
    @foreach ($vehicles as $item)
        <th>{{ $item }}</th>
    @endforeach
</thead>
<tbody>
    @foreach ($data as $key => $value)
        <tr>
            <td>{{ $value->db_date }}</td>
                @foreach ($vehicles as $v_key => $item)
                <td>
                    @if (isset($value->vehicles[$v_key])) 
                        <span  class="label {{ $value->vehicles[$v_key]['status_color'] }}">{{ $value->vehicles[$v_key]['shipping_status'] }}</span>
                        <span>Qty : {{ $value->vehicles[$v_key]['quantity'] }}</span><br>
                        <a data-href="{{ auth()->user()->can("sell.view") || auth()->user()->can("view_own_sell_only") ? action('SellController@show', [$value->vehicles[$v_key]['transaction_id']]) : '' }}" href="javascript:void(0)" class="show-invoice">#{{ $value->vehicles[$v_key]['invoice_no'] }}</a>
                        <span>Brick : {{ $value->vehicles[$v_key]['product'] }}</span>
                    @else
                        <span class="label bg-light-green">Free</span>
                    @endif
                </td>
                @endforeach
        </tr>
    @endforeach    
</tbody>