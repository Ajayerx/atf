<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $quotation->number }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; margin: 0; }
        .container { padding: 28px 32px; }
        .header { display: table; width: 100%; border-bottom: 2px solid #0f4c81; padding-bottom: 12px; margin-bottom: 20px; }
        .header .left, .header .right { display: table-cell; vertical-align: top; }
        .header .right { text-align: right; }
        .company { font-size: 16px; font-weight: bold; color: #0f4c81; }
        .title { font-size: 24px; font-weight: bold; color: #0f4c81; letter-spacing: 2px; }
        .meta { margin-top: 4px; font-size: 10px; color: #6b7280; }
        .info { display: table; width: 100%; margin-bottom: 16px; }
        .info-col { display: table-cell; width: 50%; vertical-align: top; padding-right: 12px; }
        .info-col h4 { text-transform: uppercase; font-size: 9px; color: #6b7280; letter-spacing: 1px; margin: 0 0 4px; }
        .info-col .v { font-weight: bold; }
        table.items { width: 100%; border-collapse: collapse; margin: 14px 0; }
        table.items th { background: #0f4c81; color: #fff; padding: 7px 6px; font-size: 10px; text-align: left; text-transform: uppercase; letter-spacing: .5px; }
        table.items td { padding: 7px 6px; border-bottom: 1px solid #e5e7eb; vertical-align: top; }
        table.items tr:nth-child(even) td { background: #f8fafc; }
        .desc-small { color: #6b7280; font-size: 9px; }
        .right { text-align: right; }
        .center { text-align: center; }
        .totals { width: 300px; float: right; margin-top: 12px; }
        .totals .row { display: table; width: 100%; padding: 3px 0; }
        .totals .row .l { display: table-cell; color: #4b5563; }
        .totals .row .r { display: table-cell; text-align: right; font-weight: 600; }
        .totals .grand { border-top: 2px solid #0f4c81; margin-top: 6px; padding-top: 6px; font-size: 14px; color: #0f4c81; font-weight: bold; }
        .notes { clear: both; margin-top: 80px; font-size: 10px; color: #6b7280; border-top: 1px solid #e5e7eb; padding-top: 8px; }
        .signature { margin-top: 40px; display: table; width: 100%; }
        .sig-box { display: table-cell; width: 33%; text-align: center; padding: 0 10px; }
        .sig-line { margin-top: 40px; border-top: 1px solid #1f2937; padding-top: 4px; font-size: 10px; }
        .discount { color: #b91c1c; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div class="left">
            <div class="company">{{ $company['name'] }}</div>
            <div class="meta">{!! nl2br(e($company['address'])) !!}</div>
            <div class="meta">
                @if($company['phone']) Tel: {{ $company['phone'] }} @endif
                @if($company['email']) · {{ $company['email'] }} @endif
            </div>
            @if($company['tax_id'])<div class="meta">Tax ID: {{ $company['tax_id'] }}</div>@endif
        </div>
        <div class="right">
            <div class="title">QUOTATION</div>
            <div class="meta"><strong>No.</strong> {{ $quotation->number }}</div>
            <div class="meta">Date: {{ $quotation->quotation_date->format('d M Y') }}</div>
            <div class="meta">Valid until: {{ $quotation->expiry_date->format('d M Y') }}</div>
        </div>
    </div>

    <div class="info">
        <div class="info-col">
            <h4>Customer</h4>
            <div class="v">{{ $quotation->customer->name }}</div>
            <div>{{ $quotation->customer->contact_name }}</div>
            <div>{!! nl2br(e($quotation->customer->address)) !!}</div>
            <div>{{ $quotation->customer->phone }} {{ $quotation->customer->email ? '· ' . $quotation->customer->email : '' }}</div>
            @if($quotation->customer->tax_id)<div class="meta">Tax ID: {{ $quotation->customer->tax_id }}</div>@endif
        </div>
        <div class="info-col">
            <h4>Salesperson</h4>
            <div class="v">{{ $quotation->salesperson_name }}</div>
            @if($quotation->remarks)
                <h4 style="margin-top:10px">Remarks</h4>
                <div>{!! nl2br(e($quotation->remarks)) !!}</div>
            @endif
        </div>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th style="width: 26px">#</th>
                <th>Description</th>
                <th class="center" style="width: 70px">Size (m)</th>
                <th class="center" style="width: 40px">m²</th>
                <th class="center" style="width: 30px">Qty</th>
                <th class="right" style="width: 70px">Unit</th>
                <th class="right" style="width: 80px">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($quotation->items as $i => $item)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>
                        <strong>{{ $item->design->name }} — {{ $item->material->name }}</strong>
                        <div class="desc-small">
                            Color: {{ $item->color->name }}, Glass: {{ $item->glass->name }}
                            @if($item->screen), Screen: {{ $item->screen->name }}@endif
                            @if($item->keyLock), Lock: {{ $item->keyLock->name }}@endif
                        </div>
                    </td>
                    <td class="center">{{ number_format($item->width_m,2) }} × {{ number_format($item->height_m,2) }}</td>
                    <td class="center">{{ number_format($item->area_sqm,2) }}</td>
                    <td class="center">{{ $item->quantity }}</td>
                    <td class="right">{{ number_format($item->unit_price, 2) }}</td>
                    <td class="right">{{ number_format($item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <div class="row"><div class="l">Products Subtotal</div><div class="r">{{ number_format($quotation->products_subtotal, 2) }}</div></div>
        @if($quotation->discount_amount > 0)
            <div class="row discount"><div class="l">Discount ({{ number_format($quotation->discount_percent,2) }}%)</div><div class="r">-{{ number_format($quotation->discount_amount, 2) }}</div></div>
        @endif
        <div class="row" style="border-top:1px solid #e5e7eb;padding-top:6px"><div class="l">Subtotal after Discount</div><div class="r">{{ number_format($quotation->subtotal_after_discount, 2) }}</div></div>
        <div class="row"><div class="l">Installation</div><div class="r">{{ number_format($quotation->installation_total, 2) }}</div></div>
        <div class="row"><div class="l">Delivery ({{ number_format($quotation->delivery_km, 2) }} km)</div><div class="r">{{ number_format($quotation->delivery_total, 2) }}</div></div>
        <div class="row"><div class="l">VAT {{ rtrim(rtrim(number_format((float) \App\Models\Setting::get('vat_rate_percent', 7), 2), '0'), '.') }}%</div><div class="r">{{ number_format($quotation->vat_amount, 2) }}</div></div>
        <div class="row grand"><div class="l">TOTAL</div><div class="r">{{ number_format($quotation->grand_total, 2) }} {{ $company['currency'] }}</div></div>
    </div>

    <div style="clear: both"></div>

    <div class="signature">
        <div class="sig-box"><div class="sig-line">Customer Acceptance</div></div>
        <div class="sig-box"><div class="sig-line">Salesperson</div></div>
        <div class="sig-box"><div class="sig-line">Authorized Signature</div></div>
    </div>

    <div class="notes">
        <strong>Terms:</strong> This quotation is valid until {{ $quotation->expiry_date->format('d M Y') }}.
        Prices include VAT 7%. All products are measured in square meters (m²).
        Installation and delivery are calculated separately and not subject to discount.
    </div>
</div>
</body>
</html>
