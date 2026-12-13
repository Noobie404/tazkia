<table class="table bg-gray">
    <tr class="bg-green">
        <th>#</th>
        <th>{{ __('sale.product') }}</th>
        @if( session()->get('business.enable_lot_number') == 1)
            <th>{{ __('lang_v1.lot_n_expiry') }}</th>
            @endif
            @if($sell->type == 'sales_order')
            <th>@lang('lang_v1.quantity_remaining')</th>
            @endif
        <th>{{ __('product.size') }}</th>
        <th>{{ __('product.pack') }}</th>
        <th>{{ __('product.model') }}</th>
        <th>{{ __('sale.qty') }}</th>
        @if(!empty($pos_settings['inline_service_staff']))
            <th>
                @lang('restaurant.service_staff')
            </th>
        @endif
        <th>{{ __('sale.unit_price') }}</th>
        <th>{{ __('sale.discount') }}</th>
        <th>{{ __('sale.vat') }}</th>
        {{-- <th>{{ __('sale.price_inc_tax') }}</th> --}}
        <th>{{ __('sale.subtotal') }}</th>
    </tr>
    @foreach($sell->sell_lines as $sell_line)
        @if (!isset($sell_line->offer_id))
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
                {{ $sell_line->product->name }}
                @if( $sell_line->product->type == 'variable')
                - {{ $sell_line->variations->product_variation->name ?? ''}}
                - {{ $sell_line->variations->name ?? ''}},
                @endif
                {{ $sell_line->variations->sub_sku ?? ''}}
                @php
                $brand = $sell_line->product->brand;                
                @endphp
                @if(isset($brand->name))
                , {{$brand->name}}
                @endif
                {{-- @if(!empty($size->name))
                <br>Size: {{$size->name}}
                @endif
                @if(!empty($pack->name))
                Pack: {{$pack->name}}
                @endif --}}

                @if(!empty($sell_line->sell_line_note))
                <br> {{$sell_line->sell_line_note}}
                @endif
                @if($is_warranty_enabled && !empty($sell_line->warranties->first()) )
                    <br><small>{{$sell_line->warranties->first()->display_name ?? ''}} - {{ @format_date($sell_line->warranties->first()->getEndDate($sell->transaction_date))}}</small>
                    @if(!empty($sell_line->warranties->first()->description))
                    <br><small>{{$sell_line->warranties->first()->description ?? ''}}</small>
                    @endif
                @endif

                @if(in_array('kitchen', $enabled_modules))
                    <br><span class="label @if($sell_line->res_line_order_status == 'cooked' ) bg-red @elseif($sell_line->res_line_order_status == 'served') bg-green @else bg-light-blue @endif">@lang('restaurant.order_statuses.' . $sell_line->res_line_order_status) </span>
                @endif
            </td>
            @if( session()->get('business.enable_lot_number') == 1)
            <?php 
            // dd($sell_line->sell_line_purchase_lines);
            ?>
                <td>
                    @if (isset($sell_line->sell_line_purchase_lines))
                    <?php $qty = 0; ?>
                        @foreach ($sell_line->sell_line_purchase_lines as $key => $item)
                        @if ($qty < $item->quantity)
                        {{ $item->purchase_line->lot_number ?? '' }} ({{ (int)$item->quantity }} Qty)<br>
                        {{ isset($item->purchase_line->exp_date) ? (@format_date($item->purchase_line->exp_date)) : '' }}<br>
                        <?php $qty += $item->quantity; ?>
                        @endif
                        @endforeach
                        {{-- {{ $sell_line->sell_line_purchase_lines->purchase_line->lot_number ?? '--' }}
                        @if( session()->get('business.enable_product_expiry') == 1 && !empty($sell_line->sell_line_purchase_lines->purchase_line->exp_date))
                        ({{@format_date($sell_line->sell_line_purchase_lines->purchase_line->exp_date)}}) --}}
                    @else
                        {{ $sell_line->lot_details->lot_number ?? '' }} ({{ (int)$sell_line->lot_details->quantity }} Qty)<br>
                        @if( session()->get('business.enable_product_expiry') == 1 && !empty($sell_line->lot_details->exp_date))
                        {{ isset($sell_line->lot_details->exp_date) ? (@format_date($sell_line->lot_details->exp_date)) : '' }}<br>
                        @endif
                    @endif
                </td>
            @endif
            @if($sell->type == 'sales_order')
                <td><span class="display_currency" data-currency_symbol="false" data-is_quantity="true">{{ (int)$sell_line->quantity - (int)$sell_line->so_quantity_invoiced }}</span> @if(!empty($sell_line->sub_unit)) {{$sell_line->sub_unit->short_name}} @else {{$sell_line->product->unit->short_name}} @endif</td>
            @endif
            <td>
                <span class="" data-currency_symbol="false" data-is_quantity="false">{{ $sell_line->product->size->name ?? '' }}</span>
            </td>
            <td>
                <span class="" data-currency_symbol="false" data-is_quantity="false">{{ $sell_line->product->pack->name ?? '' }}</span>
            </td>
            <td>
                <span class="" data-currency_symbol="false" data-is_quantity="false">{{ $sell_line->product_model->name ?? '' }}</span>
            </td>
            <td>
                <span class="" data-currency_symbol="false" data-is_quantity="false">{{ (int)$sell_line->quantity }}</span>
            </td>
            @if(!empty($pos_settings['inline_service_staff']))
                <td>
                {{ $sell_line->service_staff->user_full_name ?? '' }}
                </td>
            @endif
            <td>
                <span class="display_currency" data-currency_symbol="false">{{ $sell_line->unit_price_before_discount }}</span>
            </td>
            <td>
                <span class="display_currency" data-currency_symbol="false">{{ $sell_line->get_discount_amount() }}</span> @if($sell_line->line_discount_type == 'percentage') ({{$sell_line->line_discount_amount}}%) @endif
            </td>
            <td>
                <span class="display_currency" data-currency_symbol="false">{{ $sell_line->item_tax }}</span> 
                @if(!empty($taxes[$sell_line->tax_id]))
                ( {{ $taxes[$sell_line->tax_id]}} )
                @endif
            </td>
            {{-- <td>
                <span class="display_currency" data-currency_symbol="false">{{ $sell_line->unit_price_inc_tax }}</span>
            </td> --}}
            <td>
                <span class="display_currency" data-currency_symbol="false">{{ $sell_line->quantity * $sell_line->unit_price_before_discount }}</span>
            </td>
        </tr>
        @endif
        @if(!empty($sell_line->modifiers))
        @foreach($sell_line->modifiers as $modifier)
            <tr>
                <td>&nbsp;</td>
                <td>
                    {{ $modifier->product->name }} - {{ $modifier->variations->name ?? ''}},
                    {{ $modifier->variations->sub_sku ?? ''}}
                </td>
                @if( session()->get('business.enable_lot_number') == 1)
                    <td>&nbsp;</td>
                @endif
                @if($sell->type == 'sales_order')
                    <td>&nbsp;</td>
                @endif
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>{{ $modifier->quantity }}</td>
                @if(!empty($pos_settings['inline_service_staff']))
                    <td>
                        &nbsp;
                    </td>
                @endif
                <td>
                    <span class="display_currency" data-currency_symbol="false">{{ $modifier->unit_price }}</span>
                </td>
                <td>
                    &nbsp;
                </td>
                <td>
                    <span class="display_currency" data-currency_symbol="false">{{ $modifier->item_tax }}</span> 
                    @if(!empty($taxes[$modifier->tax_id]))
                    ( {{ $taxes[$modifier->tax_id]}} )
                    @endif
                </td>
                <td>
                    <span class="display_currency" data-currency_symbol="false">{{ $modifier->unit_price_inc_tax }}</span>
                </td>
                <td>
                    <span class="display_currency" data-currency_symbol="false">{{ $modifier->quantity * $modifier->unit_price_inc_tax }}</span>
                </td>
            </tr>
            @endforeach
        @endif
    @endforeach
</table>