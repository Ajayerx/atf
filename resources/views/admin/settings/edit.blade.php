@extends('layouts.app')
@section('title','Company & Pricing Rules')
@section('subtitle','Global settings used by every quotation.')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6 max-w-4xl">@csrf @method('PUT')
    <div class="card p-6">
        <h3 class="font-semibold text-slate-800 mb-4">Company Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="label">Company Name *</label>
                <input type="text" name="company_name" value="{{ old('company_name', $values['company_name']) }}" class="input" required>
            </div>
            <div class="md:col-span-2">
                <label class="label">Address</label>
                <textarea name="company_address" rows="3" class="textarea">{{ old('company_address', $values['company_address']) }}</textarea>
            </div>
            <div>
                <label class="label">Phone</label>
                <input type="text" name="company_phone" value="{{ old('company_phone', $values['company_phone']) }}" class="input">
            </div>
            <div>
                <label class="label">Email</label>
                <input type="email" name="company_email" value="{{ old('company_email', $values['company_email']) }}" class="input">
            </div>
            <div>
                <label class="label">Tax ID</label>
                <input type="text" name="company_tax_id" value="{{ old('company_tax_id', $values['company_tax_id']) }}" class="input">
            </div>
            <div>
                <label class="label">Currency Code</label>
                <input type="text" name="currency" value="{{ old('currency', $values['currency']) }}" class="input" required>
            </div>
        </div>
    </div>

    <div class="card p-6">
        <h3 class="font-semibold text-slate-800 mb-4">Pricing Rules</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="label">VAT Rate (%)</label>
                <input type="number" step="0.01" min="0" max="100" name="vat_rate_percent" value="{{ old('vat_rate_percent', $values['vat_rate_percent']) }}" class="input" required>
            </div>
            <div>
                <label class="label">Max Discount (%)</label>
                <input type="number" step="0.01" min="0" max="100" name="max_discount_percent" value="{{ old('max_discount_percent', $values['max_discount_percent']) }}" class="input" required>
                <div class="text-xs text-slate-500 mt-1">Users cannot exceed this.</div>
            </div>
            <div>
                <label class="label">Quotation Validity (days)</label>
                <input type="number" min="1" max="365" name="validity_days" value="{{ old('validity_days', $values['validity_days']) }}" class="input" required>
                <div class="text-xs text-slate-500 mt-1">Expiry = quotation date + this.</div>
            </div>
            <div>
                <label class="label">Delivery Rate (per km)</label>
                <input type="number" step="0.01" min="0" name="delivery_rate_per_km" value="{{ old('delivery_rate_per_km', $values['delivery_rate_per_km']) }}" class="input" required>
            </div>
            <div>
                <label class="label">Free Delivery if ≤ (km)</label>
                <input type="number" step="0.01" min="0" name="delivery_free_km" value="{{ old('delivery_free_km', $values['delivery_free_km']) }}" class="input" required>
                <div class="text-xs text-slate-500 mt-1">Default: 30 km free.</div>
            </div>
        </div>
    </div>

    <div class="flex justify-end">
        <button class="btn btn-primary">Save Settings</button>
    </div>
</form>
@endsection
