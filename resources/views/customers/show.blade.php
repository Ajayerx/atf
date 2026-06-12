@extends('layouts.app')
@section('title', $customer->name)

@section('actions')
    @if(auth()->user()->isAdmin())
        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-secondary">Edit</a>
        <form method="POST" action="{{ route('customers.destroy', $customer) }}" onsubmit="return confirm('Delete this customer?');" class="inline">
            @csrf @method('DELETE')
            <button class="btn btn-danger">Delete</button>
        </form>
    @else
        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-secondary">Request Edit</a>
    @endif
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="card p-6 lg:col-span-2">
        <div class="text-xs text-slate-500 mb-1">Customer Code</div>
        <div class="font-mono text-sm mb-4">{{ $customer->code }}</div>

        <h2 class="text-xl font-semibold text-slate-800">{{ $customer->name }}</h2>
        <div class="text-sm text-slate-500 mb-4">{{ $customer->contact_name }}</div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div><dt class="text-slate-500">Phone</dt><dd class="font-medium">{{ $customer->phone ?: '—' }}</dd></div>
            <div><dt class="text-slate-500">Email</dt><dd class="font-medium">{{ $customer->email ?: '—' }}</dd></div>
            <div><dt class="text-slate-500">Tax ID</dt><dd class="font-medium">{{ $customer->tax_id ?: '—' }}</dd></div>
            <div><dt class="text-slate-500">Distance</dt><dd class="font-medium">{{ number_format($customer->distance_km, 2) }} km</dd></div>
            <div class="sm:col-span-2"><dt class="text-slate-500">Address</dt><dd class="font-medium whitespace-pre-line">{{ $customer->address ?: '—' }}</dd></div>
            <div class="sm:col-span-2">
                <dt class="text-slate-500">Location Link</dt>
                <dd class="font-medium">
                    @if($customer->location_link)
                        <a href="{{ $customer->location_link }}" target="_blank" rel="noopener noreferrer" class="text-brand-500 hover:underline">
                            {{ $customer->location_link }}
                        </a>
                    @else
                        —
                    @endif
                </dd>
            </div>
            <div class="sm:col-span-2"><dt class="text-slate-500">Company Name Details</dt><dd class="font-medium whitespace-pre-line">{{ $customer->company_name_details ?: '—' }}</dd></div>
            <div class="sm:col-span-2"><dt class="text-slate-500">Notes</dt><dd class="font-medium whitespace-pre-line">{{ $customer->notes ?: '—' }}</dd></div>
        </dl>
    </div>

    <div class="card p-6">
        <h3 class="font-semibold mb-3">Quotations</h3>
        @forelse($customer->quotations as $q)
            <a href="{{ route('quotations.show', $q) }}" class="block py-2 border-b border-slate-100 hover:bg-slate-50">
                <div class="flex justify-between">
                    <span class="font-medium text-sm">{{ $q->number }}</span>
                    <span class="text-sm">{{ number_format($q->grand_total, 2) }}</span>
                </div>
                <div class="text-xs text-slate-500">{{ $q->quotation_date?->format('d M Y') }}</div>
            </a>
        @empty
            <div class="text-sm text-slate-500">No quotations yet.</div>
        @endforelse
    </div>
</div>
@endsection
