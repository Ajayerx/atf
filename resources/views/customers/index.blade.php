@extends('layouts.app')
@section('title','Customers')

@section('actions')
    <a href="{{ route('customers.create') }}" class="btn btn-primary">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        New Customer
    </a>
@endsection

@section('content')
<div class="card">
    <div class="p-4 border-b border-slate-100 flex items-center justify-between gap-3">
        <form method="GET" class="flex-1 max-w-md">
            <div class="relative">
                <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 110-16 8 8 0 010 16z"/></svg>
                <input type="text" name="q" value="{{ $q }}" placeholder="Search by name, code, phone, email..." class="input pl-9">
            </div>
        </form>
        <div class="text-sm text-slate-500">{{ $customers->total() }} records</div>
    </div>
    <table class="data">
        <thead>
            <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Distance</th>
                <th>Quotations</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($customers as $c)
                <tr>
                    <td class="font-mono text-xs">{{ $c->code }}</td>
                    <td>
                        <a href="{{ route('customers.show', $c) }}" class="text-brand-500 font-medium hover:underline">{{ $c->name }}</a>
                        <div class="text-xs text-slate-500">{{ $c->contact_name }}</div>
                    </td>
                    <td>{{ $c->phone }}<div class="text-xs text-slate-500">{{ $c->email }}</div></td>
                    <td>{{ number_format($c->distance_km, 2) }} km</td>
                    <td>{{ $c->quotations()->count() }}</td>
                    <td class="text-right">
                        <a href="{{ route('customers.show', $c) }}" class="text-sm text-blue-600 hover:underline">View</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-slate-500 py-10">No customers found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4">{{ $customers->links() }}</div>
</div>
@endsection
