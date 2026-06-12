<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->paginate(25);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.form', ['user' => new User()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','max:255','unique:users,email'],
            'phone' => ['nullable','string','max:50'],
            'role' => ['required', Rule::in(['admin','user','executive_sales','sales_manager'])],
            'max_discount' => ['nullable','numeric','min:0','max:100'],
            'is_active' => ['nullable','boolean'],
            'password' => ['required','string','min:6'],
            'id_card' => ['nullable','file','mimes:jpg,jpeg,png,pdf','max:4096'],
        ]);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['max_discount'] = $data['max_discount'] ?? 0;
        if ($request->hasFile('id_card')) {
            $data['id_card_path'] = $request->file('id_card')->store('id-cards', 'public');
        }
        unset($data['id_card']);
        $data['password'] = Hash::make($data['password']);
        User::create($data);
        return redirect()->route('admin.users.index')->with('success', 'User created.');
    }

    public function edit(User $user)
    {
        return view('admin.users.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','max:255', Rule::unique('users','email')->ignore($user->id)],
            'phone' => ['nullable','string','max:50'],
            'role' => ['required', Rule::in(['admin','user','executive_sales','sales_manager'])],
            'max_discount' => ['nullable','numeric','min:0','max:100'],
            'is_active' => ['nullable','boolean'],
            'password' => ['nullable','string','min:6'],
            'id_card' => ['nullable','file','mimes:jpg,jpeg,png,pdf','max:4096'],
        ]);
        $data['is_active'] = $request->boolean('is_active', false);
        $data['max_discount'] = $data['max_discount'] ?? 0;
        if ($request->hasFile('id_card')) {
            if (! empty($user->id_card_path)) {
                Storage::disk('public')->delete($user->id_card_path);
            }
            $data['id_card_path'] = $request->file('id_card')->store('id-cards', 'public');
        }
        unset($data['id_card']);
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $user->update($data);
        return redirect()->route('admin.users.index')->with('success', 'User updated.');
    }

    public function destroy(User $user, Request $request)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Cannot delete yourself.');
        }
        if (! empty($user->id_card_path)) {
            Storage::disk('public')->delete($user->id_card_path);
        }
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted.');
    }
}
