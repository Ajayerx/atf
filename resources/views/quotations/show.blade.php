@extends('layouts.app')
@section('title', 'Quotation ' . $quotation->number)

@section('actions')
    <a href="{{ route('quotations.pdf', $quotation) }}" class="btn btn-secondary">Download PDF</a>
    @if(auth()->user()->isAdmin() || ! $quotation->is_locked)
        <a href="{{ route('quotations.edit', $quotation) }}" class="btn btn-primary">Edit</a>
    @else
        <button type="button" onclick="document.getElementById('reqDialog').showModal()" class="btn btn-secondary">Request Edit</button>
    @endif
    @if(auth()->user()->isAdmin())
        <form method="POST" action="{{ route('quotations.destroy', $quotation) }}" class="inline" onsubmit="return confirm('Delete this quotation?');">
            @csrf @method('DELETE')
            <button class="btn btn-danger">Delete</button>
        </form>
    @endif
@endsection

@push('head')
<style>
    .quotation-sheet {
        width: 100%;
        max-width: 1080px;
        margin: 0 auto;
        background: #fff;
        border: 1px solid #bfdbfe;
        box-shadow: 0 8px 24px rgba(15, 76, 129, 0.08);
    }
    .quotation-header {
        display: grid;
        grid-template-columns: minmax(0, 1.3fr) minmax(0, 1fr);
        gap: 1rem;
        padding: 1rem 1.2rem .75rem;
        border-bottom: 2px solid #0f4c81;
    }
    .quotation-logo {
        display: flex;
        gap: .75rem;
        align-items: flex-start;
    }
    .quotation-logo-badge {
        width: 58px;
        height: 58px;
        background: linear-gradient(150deg, #c7e3ff, #0f4c81);
        border: 1px solid #0b3d6b;
        border-radius: 6px;
        color: #fff;
        display: grid;
        place-items: center;
        font-weight: 700;
        font-size: 1.2rem;
        letter-spacing: .08em;
    }
    .quotation-company h2 {
        margin: 0;
        color: #0f4c81;
        font-size: 1.3rem;
        line-height: 1.1;
        font-weight: 700;
    }
    .quotation-company p {
        margin: .15rem 0 0;
        color: #334155;
        font-size: .74rem;
    }
    .quotation-title {
        text-align: right;
    }
    .quotation-title h1 {
        margin: 0;
        font-size: 2rem;
        line-height: 1;
        color: #0f4c81;
        letter-spacing: .05em;
    }
    .quotation-meta {
        margin-top: .35rem;
        font-size: .76rem;
        color: #1e293b;
        display: grid;
        gap: .15rem;
    }
    .quotation-info {
        border-bottom: 1px solid #93c5fd;
        padding: .65rem 1.2rem;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .75rem 1.2rem;
        font-size: .76rem;
    }
    .quotation-info-label {
        width: 66px;
        display: inline-block;
        color: #0f4c81;
        font-weight: 600;
    }
    table.quote-grid {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }
    .quote-grid th,
    .quote-grid td {
        border: 1px solid #60a5fa;
        padding: .35rem .4rem;
        vertical-align: top;
        font-size: .72rem;
        line-height: 1.3;
    }
    .quote-grid thead th {
        background: #0f4c81;
        color: #fff;
        font-weight: 600;
        text-transform: uppercase;
        font-size: .66rem;
        letter-spacing: .02em;
        text-align: center;
    }
    .quote-grid td.num {
        text-align: center;
        width: 34px;
    }
    .quote-grid td.center {
        text-align: center;
    }
    .quote-grid td.right {
        text-align: right;
    }
    .quote-grid .line-title {
        font-weight: 600;
        color: #0f172a;
        margin-bottom: .1rem;
    }
    .quote-grid .line-sub {
        color: #475569;
        font-size: .67rem;
    }
    .quotation-bottom {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 330px;
        border-top: 1px solid #60a5fa;
    }
    .quotation-notes {
        padding: .7rem 1rem 1rem;
        font-size: .74rem;
        color: #1e293b;
        border-right: 1px solid #60a5fa;
    }
    .quotation-notes .heading {
        color: #0f4c81;
        font-weight: 700;
        margin-bottom: .25rem;
    }
    .quotation-notes .comment-box {
        min-height: 44px;
        border-bottom: 1px dotted #94a3b8;
        margin-bottom: .45rem;
    }
    table.quote-totals {
        width: 100%;
        border-collapse: collapse;
    }
    .quote-totals td {
        border: 1px solid #60a5fa;
        padding: .33rem .45rem;
        font-size: .75rem;
    }
    .quote-totals td:first-child {
        font-weight: 600;
        color: #0f4c81;
        background: #eff6ff;
        width: 62%;
    }
    .quote-totals td:last-child {
        text-align: right;
        font-variant-numeric: tabular-nums;
    }
    .quote-totals tr.grand td {
        background: #0f4c81;
        color: #fff;
        font-weight: 700;
        font-size: .8rem;
    }
    .quotation-sign {
        margin-top: .8rem;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
        font-size: .74rem;
    }
    .quotation-sign .line {
        margin-top: 1.75rem;
        border-top: 1px solid #1e293b;
        padding-top: .2rem;
    }
    .quotation-terms-payments {
        border-top: 1px solid #60a5fa;
    }
    .quotation-remarks-list {
        padding: .5rem .8rem .2rem;
        font-size: .72rem;
        color: #0f172a;
    }
    .quotation-remarks-list .heading {
        color: #dc2626;
        font-weight: 700;
        margin-bottom: .2rem;
    }
    .quotation-remarks-list .line {
        border-bottom: 1px solid #dbeafe;
        padding: .2rem 0;
    }
    .quotation-payment {
        background: #2f7dca;
        color: #fff;
        padding: .45rem .8rem .65rem;
        font-size: .75rem;
    }
    .quotation-payment .heading {
        color: #fee2e2;
        font-weight: 700;
        margin-bottom: .3rem;
    }
    .quotation-payment .row {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 20px 160px;
        gap: .4rem;
        padding: .14rem 0;
    }
    .quotation-payment .amount {
        text-align: right;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }
    @media (max-width: 980px) {
        .quotation-header,
        .quotation-info,
        .quotation-bottom {
            grid-template-columns: 1fr;
        }
        .quotation-notes {
            border-right: 0;
            border-bottom: 1px solid #60a5fa;
        }
        .quotation-title {
            text-align: left;
        }
    }
</style>
@endpush

@section('content')
@php
    $c = ['name' => \App\Models\Setting::get('company_name'), 'currency' => \App\Models\Setting::get('currency', 'THB')];
    $vatRate = rtrim(rtrim(number_format((float) \App\Models\Setting::get('vat_rate_percent', 7), 2), '0'), '.');
    $payment50 = $quotation->grand_total * 0.50;
    $payment40 = $quotation->grand_total * 0.40;
    $payment10 = $quotation->grand_total - $payment50 - $payment40;
@endphp

<div class="quotation-sheet">
    <div class="quotation-header">
        <div class="quotation-logo">
            <div class="quotation-logo-badge">AW</div>
            <div class="quotation-company">
                <h2>{{ strtoupper($c['name'] ?? 'ADVANCED WINDOWS') }}</h2>
                <p>{!! nl2br(e($company['address'] ?? '-')) !!}</p>
                <p>
                    @if(!empty($company['phone'])) Tel: {{ $company['phone'] }} @endif
                    @if(!empty($company['email'])) | {{ $company['email'] }} @endif
                </p>
            </div>
        </div>
        <div class="quotation-title">
            <h1>QUOTATION</h1>
            <div class="quotation-meta">
                <div><strong>Quotation No:</strong> {{ $quotation->number }}</div>
                <div><strong>Date:</strong> {{ $quotation->quotation_date->format('d M Y') }}</div>
                <div><strong>Expiry:</strong> {{ $quotation->expiry_date->format('d M Y') }}</div>
                <div><strong>Sales:</strong> {{ $quotation->salesperson_name }}</div>
            </div>
        </div>
    </div>

    <div class="quotation-info">
        <div>
            <div><span class="quotation-info-label">Customer:</span> {{ $quotation->customer->name }}</div>
            <div><span class="quotation-info-label">Contact:</span> {{ $quotation->customer->contact_name ?: '-' }}</div>
            <div><span class="quotation-info-label">Address:</span> {{ $quotation->customer->address ?: '-' }}</div>
        </div>
        <div>
            <div><span class="quotation-info-label">Phone:</span> {{ $quotation->customer->phone ?: '-' }}</div>
            <div><span class="quotation-info-label">Email:</span> {{ $quotation->customer->email ?: '-' }}</div>
            <div><span class="quotation-info-label">Tax ID:</span> {{ $quotation->customer->tax_id ?: '-' }}</div>
        </div>
    </div>

    <table class="quote-grid">
        <thead>
            <tr>
                <th style="width: 4%">Item</th>
                <th style="width: 20%">Description / Product Type</th>
                <th style="width: 33%">Specifications (Color / Glass / Size)</th>
                <th style="width: 11%">Style</th>
                <th style="width: 10%">Mosquito Netting</th>
                <th style="width: 6%">Qty</th>
                <th style="width: 8%">Unit Price</th>
                <th style="width: 8%">Total Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($quotation->items as $i => $item)
                <tr>
                    <td class="num">{{ $i + 1 }}</td>
                    <td>
                        <div class="line-title">{{ $item->design->name }}</div>
                        <div class="line-sub">{{ $item->material->name }}</div>
                    </td>
                    <td>
                        <div><strong>Color:</strong> {{ $item->color->name }}</div>
                        <div><strong>Glass:</strong> {{ $item->glass->name }}</div>
                        <div><strong>Size:</strong> {{ number_format($item->width_m, 2) }}m x {{ number_format($item->height_m, 2) }}m</div>
                        @if($item->keyLock)
                            <div><strong>Lock:</strong> {{ $item->keyLock->name }}</div>
                        @endif
                    </td>
                    <td class="center">
                        {{ $item->design->name }}
                    </td>
                    <td class="center">
                        @if($item->screen)
                            {{ $item->screen->name }}
                        @else
                            None
                        @endif
                    </td>
                    <td class="center">{{ $item->quantity }}</td>
                    <td class="right">{{ number_format($item->unit_price, 2) }}</td>
                    <td class="right">{{ number_format($item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="quotation-bottom">
        <div class="quotation-notes">
            <div class="heading">Comment:</div>
            <div class="comment-box">{{ $quotation->remarks ?: '' }}</div>
            <div class="heading">Remark:</div>
            <div>1 - uPVC profile warranty for 10 years.</div>
            <div class="quotation-sign">
                <div>
                    <strong>Terms &amp; Conditions</strong><br>
                    Validity: {{ max(1, $quotation->quotation_date->diffInDays($quotation->expiry_date)) }} days<br>
                    Installation is shown separately.
                </div>
                <div>
                    <strong>Acceptance</strong>
                    <div class="line">Customer Signature</div>
                    <div class="mt-1">Date: ____________________</div>
                </div>
            </div>
        </div>
        <div>
            <table class="quote-totals">
                <tr>
                    <td>Sub Total</td>
                    <td>{{ number_format($quotation->products_subtotal, 2) }}</td>
                </tr>
                <tr>
                    <td>Discount @if($quotation->discount_percent > 0) ({{ number_format($quotation->discount_percent, 2) }}%) @endif</td>
                    <td>{{ number_format($quotation->discount_amount, 2) }}</td>
                </tr>
                <tr>
                    <td>Installation</td>
                    <td>{{ number_format($quotation->installation_total, 2) }}</td>
                </tr>
                <tr>
                    <td>VAT {{ $vatRate }}%</td>
                    <td>{{ number_format($quotation->vat_amount, 2) }}</td>
                </tr>
                <tr>
                    <td>Total Price</td>
                    <td>{{ number_format($quotation->subtotal_after_discount + $quotation->installation_total + $quotation->vat_amount, 2) }}</td>
                </tr>
                <tr class="grand">
                    <td>GRAND TOTAL</td>
                    <td>{{ number_format($quotation->grand_total, 2) }} {{ $c['currency'] }}</td>
                </tr>
            </table>
        </div>
    </div>
    <div class="quotation-terms-payments">
        <div class="quotation-remarks-list">
            <div class="heading">Remark:</div>
            <div class="line">1 - uPVC profile warranty for 10 years.</div>
            <div class="line">2 - Hardware warranty for 2 years.</div>
            <div class="line">3 - Quotation acts as purchase order and part of contract.</div>
            <div class="line">4 - Production starts after signed order and first deposit.</div>
            <div class="line">5 - Delivery about 15-30 days after deposit received.</div>
            <div class="line">6 - Product remains company property until payment is completed.</div>
            <div class="line">7 - Payment work is not included in this quotation unless stated.</div>
            <div class="line">8 - Finished products tolerance about +/- 0.5 cm.</div>
            <div class="line">9 - Area less than 1 sq.m. is charged as 1 sq.m.</div>
        </div>
        <div class="quotation-payment">
            <div class="heading">Condition for Payments:</div>
            <div class="row">
                <div>1 - 50% advance deposit at confirmation of proforma invoice</div>
                <div>=</div>
                <div class="amount">{{ number_format($payment50, 2) }}</div>
            </div>
            <div class="row">
                <div>2 - 40% goods delivery at project</div>
                <div>=</div>
                <div class="amount">{{ number_format($payment40, 2) }}</div>
            </div>
            <div class="row">
                <div>3 - 10% when finished installation</div>
                <div>=</div>
                <div class="amount">{{ number_format($payment10, 2) }}</div>
            </div>
        </div>
    </div>
</div>

<dialog id="reqDialog" class="rounded-xl p-0 backdrop:bg-black/40">
    <form method="POST" action="{{ route('quotations.requestEdit', $quotation) }}" class="p-6 w-[420px]">@csrf
        <h3 class="font-semibold text-lg mb-2">Request Edit Approval</h3>
        <p class="text-sm text-slate-500 mb-4">This quotation is locked. Please provide a reason for editing.</p>
        <textarea name="reason" rows="3" class="textarea" required placeholder="Reason..."></textarea>
        <div class="flex justify-end gap-2 mt-4">
            <button type="button" onclick="document.getElementById('reqDialog').close()" class="btn btn-secondary">Cancel</button>
            <button class="btn btn-primary">Submit Request</button>
        </div>
    </form>
</dialog>
@endsection
