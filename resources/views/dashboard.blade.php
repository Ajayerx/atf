@extends('layouts.app')
@section('title','Dashboard')

@section('actions')
    <a href="{{ route('quotations.create') }}" class="btn btn-primary">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        New Quotation
    </a>
@endsection

@section('content')
@php $currency = \App\Models\Setting::get('currency','THB'); @endphp

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="kpi-card">
        <div class="text-sm text-slate-500">Total Quotations</div>
        <div class="text-3xl font-semibold mt-1">{{ number_format($stats['total']) }}</div>
        <div class="text-xs text-slate-500 mt-2">All-time</div>
    </div>
    <div class="kpi-card">
        <div class="text-sm text-slate-500">This Month</div>
        <div class="text-3xl font-semibold mt-1">{{ number_format($stats['this_month']) }}</div>
        <div class="text-xs text-slate-500 mt-2">{{ now()->format('F Y') }}</div>
    </div>
    <div class="kpi-card">
        <div class="text-sm text-slate-500">Monthly Revenue</div>
        <div class="text-3xl font-semibold mt-1">{{ number_format($stats['revenue'], 2) }}</div>
        <div class="text-xs text-slate-500 mt-2">{{ $currency }}</div>
    </div>
    <div class="kpi-card">
        <div class="text-sm text-slate-500">Customers</div>
        <div class="text-3xl font-semibold mt-1">{{ number_format($stats['customers']) }}</div>
        <div class="text-xs text-slate-500 mt-2">Active records</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="card lg:col-span-2">
        <div class="flex items-center justify-between p-4 border-b border-slate-100">
            <h3 class="font-semibold text-slate-800">Recent Quotations</h3>
            <a href="{{ route('quotations.index') }}" class="text-sm text-blue-600 hover:text-blue-700">View all →</a>
        </div>
        @if($recent->isEmpty())
            <div class="text-center text-slate-500 py-10 text-sm">No quotations yet. Create your first one.</div>
        @else
        <table class="data">
            <thead>
                <tr>
                    <th>Number</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recent as $q)
                    <tr class="cursor-pointer" onclick="location.href='{{ route('quotations.show', $q) }}'">
                        <td><span class="font-medium text-slate-800">{{ $q->number }}</span></td>
                        <td>{{ $q->customer?->name }}</td>
                        <td>{{ $q->quotation_date?->format('d M Y') }}</td>
                        <td>
                            @php
                                $classes = [
                                    'draft' => 'badge-gray','saved' => 'badge-blue',
                                    'approved' => 'badge-green','expired' => 'badge-yellow','cancelled' => 'badge-red',
                                ];
                            @endphp
                            <span class="badge {{ $classes[$q->status] ?? 'badge-gray' }}">{{ ucfirst($q->status) }}</span>
                        </td>
                        <td class="text-right font-medium">{{ number_format($q->grand_total, 2) }} {{ $currency }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>

    <div class="card">
        <div class="p-4 border-b border-slate-100">
            <h3 class="font-semibold text-slate-800">Monthly Revenue</h3>
            <div class="text-xs text-slate-500">Last 6 months</div>
        </div>
        <div class="p-4 space-y-3">
            @php $max = max($monthly->pluck('total')->map(fn($v)=>(float)$v)->toArray() ?: [1]); @endphp
            @forelse($monthly as $m)
                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="text-slate-600 font-medium">{{ \Carbon\Carbon::createFromFormat('Y-m', $m->ym)->format('M Y') }}</span>
                        <span class="text-slate-800 font-medium">{{ number_format($m->total, 0) }}</span>
                    </div>
                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-brand-500" style="width: {{ $max > 0 ? ((float)$m->total / $max) * 100 : 0 }}%"></div>
                    </div>
                    <div class="text-[11px] text-slate-400 mt-0.5">{{ $m->cnt }} quotations</div>
                </div>
            @empty
                <div class="text-sm text-slate-500 text-center py-6">No data yet.</div>
            @endforelse
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
    <div class="kpi-card">
        <div class="text-sm text-slate-500">Pending / Saved</div>
        <div class="text-2xl font-semibold mt-1">{{ $stats['pending'] }}</div>
    </div>
    <div class="kpi-card">
        <div class="text-sm text-slate-500">Expired</div>
        <div class="text-2xl font-semibold mt-1 text-amber-600">{{ $stats['expired'] }}</div>
    </div>
    <div class="kpi-card">
        <div class="text-sm text-slate-500">Quick Action</div>
        <div class="flex gap-2 mt-2">
            <a href="{{ route('customers.create') }}" class="btn btn-secondary btn-sm">+ Customer</a>
            <a href="{{ route('quotations.create') }}" class="btn btn-primary btn-sm">+ Quotation</a>
        </div>
    </div>
</div>
@endsection
