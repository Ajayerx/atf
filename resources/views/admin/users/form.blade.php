@extends('layouts.app')
@section('title', $user->exists ? 'Edit User' : 'New User')

@section('content')
<div class="max-w-2xl">
<form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" enctype="multipart/form-data" class="card p-6 space-y-4">
    @csrf
    @if($user->exists) @method('PUT') @endif
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="label">Name *</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="input" required>
        </div>
        <div>
            <label class="label">Email *</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="input" required>
        </div>
        <div>
            <label class="label">Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="input">
        </div>
        <div>
            <label class="label">Role *</label>
            <select name="role" class="select">
                <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>User (Sales)</option>
                <option value="executive_sales" {{ old('role', $user->role) === 'executive_sales' ? 'selected' : '' }}>Executive Sales</option>
                <option value="sales_manager" {{ old('role', $user->role) === 'sales_manager' ? 'selected' : '' }}>Sales Manager</option>
                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>
        <div>
            <label class="label">Max Discount (%)</label>
            <input type="number" name="max_discount" value="{{ old('max_discount', $user->max_discount ?? 0) }}" class="input" min="0" max="100" step="0.01">
        </div>
        <div>
            <label class="label">Password {{ $user->exists ? '(leave blank to keep)' : '*' }}</label>
            <div class="relative">
                <input type="password" name="password" class="input pr-10" {{ $user->exists ? '' : 'required' }} data-password-input>
                <button type="button" class="absolute inset-y-0 right-0 px-3 text-slate-500 hover:text-slate-700" data-password-toggle aria-label="Show password">
                    <svg data-eye-open xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg data-eye-closed xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.956 9.956 0 012.223-3.592M9.88 9.88a3 3 0 104.24 4.24M6.1 6.1l11.8 11.8" />
                    </svg>
                </button>
            </div>
        </div>
        <div>
            <label class="label">ID Card Upload</label>
            <input type="file" name="id_card" class="input" accept=".jpg,.jpeg,.png,.pdf">
            @if($user->id_card_path)
                <a href="{{ \Illuminate\Support\Facades\Storage::url($user->id_card_path) }}" target="_blank" class="text-xs text-brand-600 hover:underline mt-2 inline-block">
                    View current uploaded ID card
                </a>
            @endif
        </div>
        <div class="flex items-end">
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active ?? true) ? 'checked' : '' }} class="rounded">
                Active
            </label>
        </div>
    </div>
    <div class="flex justify-end gap-2 pt-4 border-t border-slate-100">
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Cancel</a>
        <button class="btn btn-primary">{{ $user->exists ? 'Save' : 'Create' }}</button>
    </div>
</form>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const btn = document.querySelector('[data-password-toggle]');
    const input = document.querySelector('[data-password-input]');
    if (!btn || !input) return;

    const openIcon = btn.querySelector('[data-eye-open]');
    const closedIcon = btn.querySelector('[data-eye-closed]');

    btn.addEventListener('click', () => {
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        btn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
        openIcon?.classList.toggle('hidden', isHidden);
        closedIcon?.classList.toggle('hidden', !isHidden);
    });
});
</script>
@endsection
