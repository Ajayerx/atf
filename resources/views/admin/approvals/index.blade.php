@extends('layouts.app')
@section('title','Approvals')
@section('subtitle','Review pending customer and quotation change requests.')

@section('content')
<div class="space-y-6">
    <div class="card">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-semibold text-slate-800">Customer Change Requests</h3>
            <span class="badge badge-yellow">{{ $customerReqs->count() }} pending</span>
        </div>
        @if($customerReqs->isEmpty())
            <div class="p-6 text-sm text-slate-500 text-center">No pending customer requests.</div>
        @else
        <table class="data">
            <thead><tr><th>Customer</th><th>Requested By</th><th>Action</th><th>When</th><th></th></tr></thead>
            <tbody>
                @foreach($customerReqs as $r)
                <tr>
                    <td>
                        <a href="{{ route('customers.show', $r->customer) }}" class="font-medium text-brand-500 hover:underline">{{ $r->customer->name }}</a>
                        @if($r->action === 'update' && $r->payload)
                            <details class="mt-1 text-xs text-slate-500"><summary class="cursor-pointer">View proposed changes</summary>
                                <div class="bg-slate-50 mt-2 p-2 rounded">
                                    @foreach($r->payload as $k=>$v)
                                        <div><strong>{{ $k }}:</strong> {{ is_array($v) ? json_encode($v) : $v }}</div>
                                    @endforeach
                                </div>
                            </details>
                        @endif
                    </td>
                    <td>{{ $r->requester?->name }}</td>
                    <td><span class="badge {{ $r->action === 'delete' ? 'badge-red' : 'badge-blue' }}">{{ ucfirst($r->action) }}</span></td>
                    <td class="text-sm text-slate-500">{{ $r->created_at->diffForHumans() }}</td>
                    <td class="text-right whitespace-nowrap">
                        <form method="POST" action="{{ route('admin.approvals.customer', $r) }}" class="inline">
                            @csrf
                            <input type="hidden" name="decision" value="approve">
                            <button class="btn btn-primary btn-sm">Approve</button>
                        </form>
                        <form method="POST" action="{{ route('admin.approvals.customer', $r) }}" class="inline">
                            @csrf
                            <input type="hidden" name="decision" value="reject">
                            <button class="btn btn-danger btn-sm">Reject</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>

    <div class="card">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-semibold text-slate-800">Quotation Edit Requests</h3>
            <span class="badge badge-yellow">{{ $quotationReqs->count() }} pending</span>
        </div>
        @if($quotationReqs->isEmpty())
            <div class="p-6 text-sm text-slate-500 text-center">No pending quotation edit requests.</div>
        @else
        <table class="data">
            <thead><tr><th>Quotation</th><th>Requested By</th><th>Reason</th><th>When</th><th></th></tr></thead>
            <tbody>
                @foreach($quotationReqs as $r)
                    <tr>
                        <td>
                            <a href="{{ route('quotations.show', $r->quotation) }}" class="font-medium text-brand-500 hover:underline">{{ $r->quotation->number }}</a>
                            <div class="text-xs text-slate-500">{{ $r->quotation->customer?->name }}</div>
                        </td>
                        <td>{{ $r->requester?->name }}</td>
                        <td class="text-sm">{{ $r->reason }}</td>
                        <td class="text-sm text-slate-500">{{ $r->created_at->diffForHumans() }}</td>
                        <td class="text-right whitespace-nowrap">
                            <form method="POST" action="{{ route('admin.approvals.quotation', $r) }}" class="inline">
                                @csrf
                                <input type="hidden" name="decision" value="approve">
                                <button class="btn btn-primary btn-sm">Approve (unlock)</button>
                            </form>
                            <form method="POST" action="{{ route('admin.approvals.quotation', $r) }}" class="inline">
                                @csrf
                                <input type="hidden" name="decision" value="reject">
                                <button class="btn btn-danger btn-sm">Reject</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>

    <div class="card">
        <div class="p-4 border-b border-slate-100"><h3 class="font-semibold text-slate-800">Recent Decisions</h3></div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-0 divide-x divide-slate-100">
            <div class="p-4">
                <div class="text-xs font-semibold text-slate-500 uppercase mb-2">Customer</div>
                @forelse($historyC as $h)
                    <div class="text-sm py-1.5 border-b border-slate-50 last:border-0">
                        <span class="badge {{ $h->status === 'approved' ? 'badge-green' : 'badge-red' }}">{{ $h->status }}</span>
                        <span class="ml-2">{{ $h->customer?->name ?? '—' }} ({{ $h->action }})</span>
                        <div class="text-xs text-slate-500">by {{ $h->reviewer?->name }} · {{ $h->reviewed_at?->diffForHumans() }}</div>
                    </div>
                @empty <div class="text-sm text-slate-500">No history.</div> @endforelse
            </div>
            <div class="p-4">
                <div class="text-xs font-semibold text-slate-500 uppercase mb-2">Quotation</div>
                @forelse($historyQ as $h)
                    <div class="text-sm py-1.5 border-b border-slate-50 last:border-0">
                        <span class="badge {{ $h->status === 'approved' ? 'badge-green' : 'badge-red' }}">{{ $h->status }}</span>
                        <span class="ml-2">{{ $h->quotation?->number }}</span>
                        <div class="text-xs text-slate-500">{{ $h->reviewed_at?->diffForHumans() }}</div>
                    </div>
                @empty <div class="text-sm text-slate-500">No history.</div> @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
