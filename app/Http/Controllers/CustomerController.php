<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerChangeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $customers = Customer::query()
            ->when($q !== '', function ($qb) use ($q) {
                $qb->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%$q%")
                      ->orWhere('code', 'like', "%$q%")
                      ->orWhere('phone', 'like', "%$q%")
                      ->orWhere('email', 'like', "%$q%")
                      ->orWhere('tax_id', 'like', "%$q%");
                });
            })
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('customers.index', compact('customers', 'q'));
    }

    public function create()
    {
        return view('customers.form', ['customer' => new Customer()]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['created_by'] = $request->user()->id;
        $customer = Customer::create($data);

        return redirect()->route('customers.index')->with('success', 'Customer created.');
    }

    public function show(Customer $customer)
    {
        $customer->load(['quotations' => fn ($q) => $q->latest()->take(20)]);
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer, Request $request)
    {
        if ($request->user()->isAdmin()) {
            return view('customers.form', compact('customer'));
        }
        return view('customers.request_edit', compact('customer'));
    }

    public function update(Customer $customer, Request $request)
    {
        if (! $request->user()->isAdmin()) {
            abort(403);
        }
        $data = $this->validateData($request, $customer);
        $customer->update($data);
        return redirect()->route('customers.show', $customer)->with('success', 'Customer updated.');
    }

    public function destroy(Customer $customer, Request $request)
    {
        if (! $request->user()->isAdmin()) {
            abort(403);
        }
        if ($customer->quotations()->exists()) {
            return back()->with('error', 'Cannot delete: customer has quotations.');
        }
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer deleted.');
    }

    public function requestChange(Customer $customer, Request $request)
    {
        $action = $request->input('action');
        abort_unless(in_array($action, ['update', 'delete']), 422);

        $payload = null;
        if ($action === 'update') {
            $payload = $this->validateData($request, $customer);
        }

        CustomerChangeRequest::create([
            'customer_id' => $customer->id,
            'requested_by' => $request->user()->id,
            'action' => $action,
            'payload' => $payload,
        ]);

        return redirect()->route('customers.show', $customer)
            ->with('success', 'Your change request has been submitted for admin approval.');
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $columns = ['id', 'code', 'name', 'contact_name', 'phone', 'email', 'address', 'tax_id', 'distance_km'];
        foreach (['location_link', 'company_name_details'] as $optional) {
            if (Schema::hasColumn('customers', $optional)) {
                $columns[] = $optional;
            }
        }
        $rows = Customer::query()
            ->when($q !== '', function ($qb) use ($q) {
                $qb->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%$q%")
                      ->orWhere('code', 'like', "%$q%")
                      ->orWhere('phone', 'like', "%$q%");
                });
            })
            ->orderBy('name')
            ->limit(15)
            ->get($columns);

        return response()->json($rows);
    }

    protected function validateData(Request $request, ?Customer $customer = null): array
    {
        return $request->validate([
            'name'         => ['required','string','max:255'],
            'contact_name' => ['nullable','string','max:255'],
            'phone'        => ['required','string','max:50'],
            'email'        => ['nullable','email','max:255'],
            'address'      => ['required','string'],
            'location_link' => ['required','url','max:2048'],
            'company_name_details' => ['nullable','string'],
            'tax_id'       => ['nullable','string','max:50'],
            'distance_km'  => ['required','numeric','min:0'],
            'notes'        => ['nullable','string'],
        ]);
    }
}
