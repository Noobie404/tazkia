{{-- Due invoices statement: styled like the classic sale invoice (sale_pos/receipts/classic) --}}
<style>
    body { font-family: sans-serif; font-size: 12px; color: #000; }
    table { border-collapse: collapse; }
    .w-100 { width: 100%; }
    .valign-top td { vertical-align: top; }
    .section-heading { font-size: 16px; font-weight: bold; font-style: italic; margin: 0 0 10px 0; }
    .small { font-size: 12px; line-height: 1.4; }
    .doc-title { text-align: center; font-size: 13px; font-weight: bold; margin: 14px 0 6px 0; }
    .table-classic { width: 100%; border: 1px solid #000; }
    .table-classic th { background-color: #C0C0C0; color: #000; font-weight: bold; font-style: italic; font-size: 12px; padding: 3px 5px; text-align: left; }
    .table-classic td { font-size: 12px; padding: 3px 5px; border: 1px solid #cacaca; }
    .table-classic tfoot td { font-weight: bold; border-top: 1px solid #000; }
    .right { text-align: right !important; }
    .center { text-align: center !important; }
    .summary td { font-size: 12px; padding: 2px 5px; border-bottom: 1px solid #cacaca; }
    .sign-line { border-top: 1px dashed #000; width: 140px; margin: 0 auto 3px auto; }
    .sign-label { font-size: 11px; font-style: italic; text-align: center; }
</style>

{{-- Logo + business address (same as sale invoice) --}}
<table class="w-100 valign-top">
    <tr>
        <td width="50%">
            @if(!empty($logo))
                <img src="{{ $logo }}" style="width: 220px;">
            @else
                <strong style="font-size: 18px;">{{ $contact->business->name }}</strong>
            @endif
        </td>
        <td width="22%"></td>
        <td width="28%" class="small" style="padding-top: 10px;">
            @if(!empty($location))
                @if(!empty($location->landmark)){!! $location->landmark !!}@endif
                @if(!empty($location->state))<br>{!! $location->state !!}@endif
                @if(!empty($location->city))<br>{!! $location->city !!}@endif
                @if(!empty($location->zip_code)) {!! $location->zip_code !!}@endif
                @if(!empty($location->country))<br>{!! $location->country !!}@endif
                @foreach($location_contact as $line)
                    <br>{{ $line }}
                @endforeach
                @if(!empty($location->website))<br>{{ $location->website }}@endif
            @else
                {!! $contact->business->business_address !!}
            @endif
        </td>
    </tr>
</table>

<br>

{{-- Bill To / Ship To (Invoice column intentionally hidden) --}}
<table class="w-100 valign-top">
    <tr>
        <td width="50%">
            <p class="section-heading">BILL TO</p>
            <div class="small">
                @if(!empty($contact->contact_id))
                    <b>{{ $client_id_label }}</b> : {{ $contact->contact_id }}<br>
                @endif
                {{ !empty($contact->name) ? $contact->name : $contact->supplier_business_name }}
                @if(!empty($contact->mobile))<br>{{ $contact->mobile }}@endif
                @if(!empty($contact->shipping_address))
                    <br>{!! $contact->shipping_address !!}
                @elseif(!empty($contact->address_line_1) || !empty($contact->city))
                    <br>{!! $contact->contact_address !!}
                @endif
            </div>
        </td>
        <td width="22%"></td>
        <td width="28%">
            <p class="section-heading">SHIP TO</p>
            <div class="small">
                {!! !empty($contact->shipping_address) ? $contact->shipping_address : $contact->contact_address !!}
            </div>
        </td>
    </tr>
</table>

<p class="doc-title">
    DUE INVOICE STATEMENT
    <br><span style="font-size: 11px; font-weight: normal;">
        @if(!empty($start_date) && !empty($end_date))
            Period: {{ @format_date($start_date) }} - {{ @format_date($end_date) }}
        @else
            Period: All dates
        @endif
        &nbsp;|&nbsp; Printed: {{ @format_date(\Carbon\Carbon::now()) }}
    </span>
</p>

<table class="table-classic">
    <thead>
        <tr>
            <th width="5%">SN</th>
            <th width="15%">Invoice No.</th>
            <th width="13%">Date</th>
            <th width="10%" class="right">Days</th>
            <th width="11%">Status</th>
            <th width="15%" class="right">Amount</th>
            <th width="15%" class="right">Paid</th>
            <th width="16%" class="right">Due</th>
        </tr>
    </thead>
    <tbody>
        @forelse($invoices as $invoice)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $invoice->invoice_no }}</td>
                <td>{{ @format_date($invoice->transaction_date) }}</td>
                <td class="right">{{ \Carbon\Carbon::parse($invoice->transaction_date)->startOfDay()->diffInDays(\Carbon\Carbon::today()) }}</td>
                <td>{{ $invoice->payment_status == 'partial' ? 'Partial' : 'Due' }}</td>
                <td class="right">{{ @num_format($invoice->final_total) }}</td>
                <td class="right">{{ @num_format($invoice->total_paid) }}</td>
                <td class="right">{{ @num_format($invoice->due) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="center">No due invoices found.</td>
            </tr>
        @endforelse
    </tbody>
    @if($invoices->count())
    <tfoot>
        <tr>
            <td colspan="5" class="right">Total :</td>
            <td class="right">{{ @num_format($totals['final_total']) }}</td>
            <td class="right">{{ @num_format($totals['total_paid']) }}</td>
            <td class="right">{{ @num_format($totals['due']) }}</td>
        </tr>
    </tfoot>
    @endif
</table>

<br>

<table class="w-100 valign-top" style="border-top: 1px solid #000;">
    <tr>
        <td width="55%" style="padding-top: 6px;">
            <strong style="font-size: 14px;">Total Due</strong> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <strong style="font-size: 14px;">{{ @num_format($totals['due']) }}</strong>
        </td>
        <td width="45%" style="padding-top: 6px;">
            <table class="w-100 summary">
                <tr><td>Total Invoices</td><td class="right">{{ $invoices->count() }}</td></tr>
                <tr><td>Total Amount</td><td class="right">{{ @num_format($totals['final_total']) }}</td></tr>
                <tr><td>Total Paid</td><td class="right">{{ @num_format($totals['total_paid']) }}</td></tr>
                <tr><td><strong>Total Due</strong></td><td class="right"><strong>{{ @num_format($totals['due']) }}</strong></td></tr>
            </table>
        </td>
    </tr>
</table>
