@if($return->sell_lines && $return->sell_lines->isNotEmpty())
<table class="table table-condensed table-bordered">
    <thead>
        <tr class="bg-gray">
            <th>#</th>
            <th>@lang('product.product_name')</th>
            <th>@lang('product.size')</th>
            <th>@lang('product.pack')</th>
            <th>@lang('sale.qty')</th>
            <th>@lang('sale.unit_price')</th>
            <th>@lang('sale.subtotal')</th>
        </tr>
    </thead>
    <tbody>
        @php $row_num = 0; @endphp
        @foreach($return->sell_lines as $line)
        @php
            $qty = $line->quantity_returned ?: $line->quantity;
        @endphp
        @if($qty > 0)
        @php $row_num++; @endphp
        <tr>
            <td>{{ $row_num }}</td>
            <td>
                {{ $line->product->name ?? '' }}
                @if($line->product && $line->product->type == 'variable' && $line->variations)
                - {{ optional($line->variations->product_variation)->name ?? '' }} - {{ $line->variations->name ?? '' }}
                @endif
            </td>
            <td>{{ optional($line->product->size)->name ?? '' }}</td>
            <td>{{ optional($line->product->pack)->name ?? '' }}</td>
            <td>{{ (int) $qty }}</td>
            <td><span class="display_currency" data-currency_symbol="false">{{ $line->unit_price_before_discount ?? $line->unit_price }}</span></td>
            <td><span class="display_currency" data-currency_symbol="false">{{ ($line->unit_price_before_discount ?? $line->unit_price) * $qty }}</span></td>
        </tr>
        @endif
        @endforeach
    </tbody>
</table>
@endif
