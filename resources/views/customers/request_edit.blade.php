@extends('layouts.app')
@section('title', 'Request Customer Change')

@section('content')
<div class="max-w-3xl">
    <div class="mb-4 bg-amber-50 border border-amber-200 text-amber-800 rounded-lg px-4 py-3 text-sm">
        <div class="font-medium">Approval required</div>
        Your proposed changes or deletion will be sent to an administrator for approval.
    </div>

<form method="POST" action="{{ route('customers.requestChange', $customer) }}" class="card p-6 space-y-4">
    @csrf
    <input type="hidden" name="action" value="update">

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
            <label class="label">Distance (km) *</label>
            <input type="number" step="0.01" min="0" name="distance_km" value="{{ old('distance_km', $customer->distance_km) }}" class="input" required>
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

    <div class="flex justify-between items-center pt-4 border-t border-slate-100">
        <button type="button" onclick="document.querySelector('[name=action]').value='delete'; if(confirm('Submit a DELETE request for this customer?')) this.closest('form').submit();" class="btn btn-danger">Request Deletion</button>
        <div class="flex gap-2">
            <a href="{{ route('customers.show', $customer) }}" class="btn btn-secondary">Cancel</a>
            <button class="btn btn-primary">Submit Change Request</button>
        </div>
    </div>
</form>
</div>
@endsection
