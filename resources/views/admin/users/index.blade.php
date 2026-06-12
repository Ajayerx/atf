@extends('layouts.app')
@section('title','Users')

@section('actions')
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">+ New User</a>
@endsection

@section('content')
<div class="card">
    <table class="data">
        <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Max Discount</th><th>Status</th><th></th></tr></thead>
        <tbody>
            @foreach($users as $u)
                <tr>
                    <td class="font-medium">{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->phone }}</td>
                    <td>
                        <span class="badge {{ $u->role === 'admin' ? 'badge-blue' : 'badge-gray' }}">{{ ucwords(str_replace('_', ' ', $u->role)) }}</span>
                    </td>
                    <td>{{ number_format((float) $u->max_discount, 2) }}%</td>
                    <td>
                        <span class="badge {{ $u->is_active ? 'badge-green' : 'badge-red' }}">{{ $u->is_active ? 'Active' : 'Inactive' }}</span>
                    </td>
                    <td class="text-right whitespace-nowrap">
                        <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-secondary btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="inline" onsubmit="return confirm('Delete user?');">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-4">{{ $users->links() }}</div>
</div>
@endsection
