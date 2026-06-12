@extends('layouts.app')
@section('title','Quotations')

@section('actions')
    <a href="{{ route('quotations.create') }}" class="btn btn-primary">+ New Quotation</a>
@endsection

@section('content')
@php $currency = \App\Models\Setting::get('currency','THB'); @endphp
<div class="card">
    <form method="GET" class="p-4 border-b border-slate-100 flex flex-wrap items-center gap-3">
        <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search number or customer..." class="input max-w-sm">
        <select name="status" class="select max-w-[180px]">
            <option value="">All statuses</option>
            @foreach(['draft','saved','approved','expired','cancelled'] as $s)
                <option value="{{ $s }}" {{ ($filters['status'] ?? '') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button class="btn btn-secondary btn-sm">Filter</button>
    </form>

    <table class="data">
        <thead>
            <tr>
                <th>Number</th><th>Date</th><th>Customer</th><th>Salesperson</th>
                <th>Status</th><th class="text-right">Total</th><th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($quotations as $q)
                @php
                    $classes = ['draft' => 'badge-gray','saved' => 'badge-blue','approved' => 'badge-green','expired' => 'badge-yellow','cancelled' => 'badge-red'];
                @endphp
                <tr>
                    <td><a href="{{ route('quotations.show', $q) }}" class="font-medium text-brand-500 hover:underline">{{ $q->number }}</a></td>
                    <td>{{ $q->quotation_date?->format('d M Y') }}<div class="text-xs text-slate-500">exp. {{ $q->expiry_date?->format('d M Y') }}</div></td>
                    <td>{{ $q->customer?->name }}</td>
                    <td>{{ $q->salesperson_name }}</td>
                    <td><span class="badge {{ $classes[$q->status] ?? 'badge-gray' }}">{{ ucfirst($q->status) }}</span>
                        @if($q->is_locked)<span class="badge badge-gray ml-1">Locked</span>@endif
                    </td>
                    <td class="text-right font-medium">{{ number_format($q->grand_total, 2) }} {{ $currency }}</td>
                    <td class="text-right">
                        <a href="{{ route('quotations.show', $q) }}" class="text-sm text-blue-600 hover:underline">View</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-slate-500 py-10">No quotations yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4">{{ $quotations->links() }}</div>
</div>
@endsection
