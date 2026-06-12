@extends('layouts.app')
@section('title', $customer->exists ? 'Edit Customer' : 'New Customer')

@section('content')
<div class="max-w-3xl">
<form method="POST" action="{{ $customer->exists ? route('customers.update', $customer) : route('customers.store') }}" class="card p-6 space-y-4">
    @csrf
    @if($customer->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="label">Company Name Details *</label>
            <input type="text" name="name" value="{{ old('name', $customer->name) }}" class="input" required>
        </div>
        <div>
            <label class="label">Contact Person</label>
            <input type="text" name="contact_name" value="{{ old('contact_name', $customer->contact_name) }}" class="input">
        </div>
        <div>
            <label class="label">Phone *</label>
            <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}" class="input" required>
        </div>
        <div>
            <label class="label">Email</label>
            <input type="email" name="email" value="{{ old('email', $customer->email) }}" class="input">
        </div>
        <div>
            <label class="label">Tax ID</label>
            <input type="text" name="tax_id" value="{{ old('tax_id', $customer->tax_id) }}" class="input">
        </div>
        <div>
            <label class="label">Distance from company (km) *</label>
            <input type="number" step="0.01" min="0" name="distance_km" value="{{ old('distance_km', $customer->distance_km ?? 0) }}" class="input" required>
            <div class="text-xs text-slate-500 mt-1">Used to auto-calculate delivery.</div>
        </div>
    </div>
    <div>
        <label class="label">Address *</label>
        <textarea name="address" rows="3" class="textarea" required>{{ old('address', $customer->address) }}</textarea>
    </div>
    <div>
        <label class="label">Location Link *</label>
        <input type="url" name="location_link" value="{{ old('location_link', $customer->location_link) }}" class="input" placeholder="https://maps.google.com/..." required>
    </div>
    <div>
        <label class="label">Company Name Details</label>
        <textarea name="company_name_details" rows="2" class="textarea">{{ old('company_name_details', $customer->company_name_details) }}</textarea>
    </div>
    <div>
        <label class="label">Notes</label>
        <textarea name="notes" rows="2" class="textarea">{{ old('notes', $customer->notes) }}</textarea>
    </div>

    <div class="flex justify-end gap-2 pt-4 border-t border-slate-100">
        <a href="{{ route('customers.index') }}" class="btn btn-secondary">Cancel</a>
        <button class="btn btn-primary">{{ $customer->exists ? 'Save Changes' : 'Create Customer' }}</button>
    </div>
</form>
</div>
@endsection
