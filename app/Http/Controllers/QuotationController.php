<?php

namespace App\Http\Controllers;

use App\Models\Color;
use App\Models\Customer;
use App\Models\Design;
use App\Models\Glass;
use App\Models\KeyLock;
use App\Models\Material;
use App\Models\Quotation;
use App\Models\QuotationEditRequest;
use App\Models\QuotationItem;
use App\Models\Screen;
use App\Models\Setting;
use App\Services\QuotationCalculator;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuotationController extends Controller
{
    public function __construct(protected QuotationCalculator $calculator) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $q = Quotation::with(['customer','salesperson'])
            ->when(! $user->isAdmin(), fn ($qb) => $qb->where('salesperson_id', $user->id))
            ->when($request->filled('search'), function ($qb) use ($request) {
                $s = $request->get('search');
                $qb->where(function ($w) use ($s) {
                    $w->where('number', 'like', "%$s%")
                      ->orWhereHas('customer', fn ($cq) => $cq->where('name', 'like', "%$s%"));
                });
            })
            ->when($request->filled('status'), fn ($qb) => $qb->where('status', $request->status))
            ->latest()->paginate(20)->withQueryString();

        return view('quotations.index', ['quotations' => $q, 'filters' => $request->only('search','status')]);
    }

    public function create(Request $request)
    {
        $data = $this->formData();
        $defaults = [
            'quotation_date' => now()->toDateString(),
            'expiry_date' => now()->addDays((int) Setting::get('validity_days', 30))->toDateString(),
            'number' => Quotation::nextNumber(),
            'validity_days' => (int) Setting::get('validity_days', 30),
            'max_discount_percent' => (float) Setting::get('max_discount_percent', 10),
            'vat_rate_percent' => (float) Setting::get('vat_rate_percent', 7),
            'delivery_rate_per_km' => (float) Setting::get('delivery_rate_per_km', 20),
            'delivery_free_km' => (float) Setting::get('delivery_free_km', 30),
        ];

        return view('quotations.form', array_merge($data, [
            'quotation' => null,
            'defaults' => $defaults,
            'itemsJson' => '[]',
        ]));
    }

    public function store(Request $request)
    {
        $validated = $this->validateInput($request);
        $calc = $this->calculator->calculate($validated);

        if (! empty($calc['errors'])) {
            return back()->withErrors($calc['errors'])->withInput();
        }
        if (empty($calc['items'])) {
            return back()->withErrors(['items' => 'At least one line item is required.'])->withInput();
        }

        $customer = Customer::findOrFail($validated['customer_id']);
        $user = $request->user();
        $validityDays = (int) Setting::get('validity_days', 30);
        $date = $validated['quotation_date'] ?? now()->toDateString();

        $quotation = DB::transaction(function () use ($validated, $calc, $user, $date, $validityDays) {
            $quotation = Quotation::create([
                'number' => Quotation::nextNumber(),
                'quotation_date' => $date,
                'expiry_date' => \Illuminate\Support\Carbon::parse($date)->addDays($validityDays),
                'customer_id' => $validated['customer_id'],
                'salesperson_id' => $user->id,
                'salesperson_name' => $user->name,
                'remarks' => $validated['remarks'] ?? null,
                'discount_percent' => $calc['totals']['discount_percent'],
                'installation_enabled' => $calc['totals']['installation_enabled'],
                'delivery_km' => $calc['totals']['delivery_km'],
                'products_subtotal' => $calc['totals']['products_subtotal'],
                'discount_amount' => $calc['totals']['discount_amount'],
                'subtotal_after_discount' => $calc['totals']['subtotal_after_discount'],
                'installation_total' => $calc['totals']['installation_total'],
                'delivery_total' => $calc['totals']['delivery_total'],
                'vat_amount' => $calc['totals']['vat_amount'],
                'grand_total' => $calc['totals']['grand_total'],
                'status' => 'saved',
                'is_locked' => true,
            ]);

            foreach ($calc['items'] as $item) {
                unset($item['labels']);
                $item['quotation_id'] = $quotation->id;
                QuotationItem::create($item);
            }
            return $quotation;
        });

        return redirect()->route('quotations.show', $quotation)->with('success', "Quotation {$quotation->number} saved.");
    }

    public function show(Quotation $quotation, Request $request)
    {
        $this->authorizeView($quotation, $request);
        $quotation->load(['items.design','items.material','items.color','items.glass','items.screen','items.keyLock','customer','salesperson']);
        $company = $this->companyInfo();
        return view('quotations.show', compact('quotation','company'));
    }

    public function edit(Quotation $quotation, Request $request)
    {
        $this->authorizeView($quotation, $request);
        $user = $request->user();

        if ($quotation->is_locked && ! $user->isAdmin()) {
            return redirect()->route('quotations.show', $quotation)
                ->with('error', 'This quotation is locked. Request admin approval to edit.');
        }

        $data = $this->formData();
        $quotation->load('items');

        $items = $quotation->items->map(function ($it) {
            return [
                'design_id' => $it->design_id,
                'material_id' => $it->material_id,
                'color_id' => $it->color_id,
                'glass_id' => $it->glass_id,
                'screen_id' => $it->screen_id,
                'key_lock_id' => $it->key_lock_id,
                'width_m' => (float) $it->width_m,
                'height_m' => (float) $it->height_m,
                'quantity' => (int) $it->quantity,
            ];
        })->values();

        $defaults = [
            'quotation_date' => $quotation->quotation_date->toDateString(),
            'expiry_date' => $quotation->expiry_date->toDateString(),
            'number' => $quotation->number,
            'validity_days' => (int) Setting::get('validity_days', 30),
            'max_discount_percent' => (float) Setting::get('max_discount_percent', 10),
            'vat_rate_percent' => (float) Setting::get('vat_rate_percent', 7),
            'delivery_rate_per_km' => (float) Setting::get('delivery_rate_per_km', 20),
            'delivery_free_km' => (float) Setting::get('delivery_free_km', 30),
        ];

        return view('quotations.form', array_merge($data, [
            'quotation' => $quotation,
            'defaults' => $defaults,
            'itemsJson' => $items->toJson(),
        ]));
    }

    public function update(Quotation $quotation, Request $request)
    {
        $user = $request->user();
        if ($quotation->is_locked && ! $user->isAdmin()) {
            abort(403, 'Locked');
        }

        $validated = $this->validateInput($request);
        $calc = $this->calculator->calculate($validated);
        if (! empty($calc['errors'])) {
            return back()->withErrors($calc['errors'])->withInput();
        }
        if (empty($calc['items'])) {
            return back()->withErrors(['items' => 'At least one line item is required.'])->withInput();
        }

        DB::transaction(function () use ($quotation, $validated, $calc, $user) {
            $quotation->update([
                'customer_id' => $validated['customer_id'],
                'remarks' => $validated['remarks'] ?? null,
                'discount_percent' => $calc['totals']['discount_percent'],
                'installation_enabled' => $calc['totals']['installation_enabled'],
                'delivery_km' => $calc['totals']['delivery_km'],
                'products_subtotal' => $calc['totals']['products_subtotal'],
                'discount_amount' => $calc['totals']['discount_amount'],
                'subtotal_after_discount' => $calc['totals']['subtotal_after_discount'],
                'installation_total' => $calc['totals']['installation_total'],
                'delivery_total' => $calc['totals']['delivery_total'],
                'vat_amount' => $calc['totals']['vat_amount'],
                'grand_total' => $calc['totals']['grand_total'],
                'is_locked' => true,
            ]);
            $quotation->items()->delete();
            foreach ($calc['items'] as $item) {
                unset($item['labels']);
                $item['quotation_id'] = $quotation->id;
                QuotationItem::create($item);
            }
        });

        return redirect()->route('quotations.show', $quotation)->with('success', 'Quotation updated.');
    }

    public function destroy(Quotation $quotation, Request $request)
    {
        if (! $request->user()->isAdmin()) {
            abort(403);
        }
        $quotation->delete();
        return redirect()->route('quotations.index')->with('success', 'Quotation deleted.');
    }

    public function requestEdit(Quotation $quotation, Request $request)
    {
        $this->authorizeView($quotation, $request);
        $data = $request->validate(['reason' => 'required|string|min:3|max:1000']);
        QuotationEditRequest::create([
            'quotation_id' => $quotation->id,
            'requested_by' => $request->user()->id,
            'reason' => $data['reason'],
        ]);
        return back()->with('success', 'Edit request submitted for admin approval.');
    }

    public function preview(Request $request)
    {
        $input = [
            'discount_percent' => (float) $request->input('discount_percent', 0),
            'installation_enabled' => $request->boolean('installation_enabled'),
            'delivery_km' => (float) $request->input('delivery_km', 0),
            'items' => $request->input('items', []),
        ];
        return response()->json($this->calculator->calculate($input));
    }

    public function pdf(Quotation $quotation, Request $request)
    {
        $this->authorizeView($quotation, $request);
        $quotation->load(['items.design','items.material','items.color','items.glass','items.screen','items.keyLock','customer','salesperson']);
        $company = $this->companyInfo();
        $pdf = Pdf::loadView('quotations.pdf', compact('quotation','company'))
            ->setPaper('a4');
        return $pdf->download($quotation->number . '.pdf');
    }

    protected function authorizeView(Quotation $quotation, Request $request): void
    {
        $user = $request->user();
        if (! $user->isAdmin() && $quotation->salesperson_id !== $user->id) {
            abort(403, 'You do not have access to this quotation.');
        }
    }

    protected function formData(): array
    {
        return [
            'designs'   => Design::active()->orderBy('name')->get(['id','name','price_per_sqm']),
            'materials' => Material::active()->orderBy('name')->get(['id','name','price_per_sqm','installation_rate_per_sqm']),
            'colors'    => Color::active()->orderBy('name')->get(['id','name','price_per_sqm','hex','material_id']),
            'glasses'   => Glass::active()->orderBy('name')->get(['id','name','price_per_sqm']),
            'screens'   => Screen::active()->orderBy('name')->get(['id','name','price_per_sqm','design_id']),
            'keyLocks'  => KeyLock::active()->orderBy('name')->get(['id','name','price_each']),
        ];
    }

    protected function validateInput(Request $request): array
    {
        return $request->validate([
            'customer_id' => ['required','exists:customers,id'],
            'quotation_date' => ['nullable','date'],
            'remarks' => ['nullable','string'],
            'discount_percent' => ['nullable','numeric','min:0'],
            'installation_enabled' => ['nullable','boolean'],
            'delivery_km' => ['nullable','numeric','min:0'],
            'items' => ['required','array','min:1'],
            'items.*.design_id' => ['required','exists:designs,id'],
            'items.*.material_id' => ['required','exists:materials,id'],
            'items.*.color_id' => ['required','exists:colors,id'],
            'items.*.glass_id' => ['required','exists:glasses,id'],
            'items.*.screen_id' => ['nullable','exists:screens,id'],
            'items.*.key_lock_id' => ['nullable','exists:key_locks,id'],
            'items.*.width_m' => ['required','numeric','min:0.01'],
            'items.*.height_m' => ['required','numeric','min:0.01'],
            'items.*.quantity' => ['required','integer','min:1'],
        ]);
    }

    protected function companyInfo(): array
    {
        return [
            'name' => Setting::get('company_name', config('app.name')),
            'address' => Setting::get('company_address', ''),
            'phone' => Setting::get('company_phone', ''),
            'email' => Setting::get('company_email', ''),
            'tax_id' => Setting::get('company_tax_id', ''),
            'currency' => Setting::get('currency', 'THB'),
        ];
    }
}
