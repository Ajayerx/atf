@extends('layouts.app')
@section('title', $quotation ? 'Edit Quotation ' . $quotation->number : 'New Quotation')

@section('content')
@php $currency = \App\Models\Setting::get('currency','THB'); @endphp

<form method="POST" action="{{ $quotation ? route('quotations.update', $quotation) : route('quotations.store') }}"
      id="quoteForm" class="space-y-5">
    @csrf
    @if($quotation) @method('PUT') @endif

    {{-- Header / Meta --}}
    <div class="card p-5">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="label">Quotation No.</label>
                <div class="input bg-slate-50 font-mono text-sm">{{ $defaults['number'] }}</div>
            </div>
            <div>
                <label class="label">Quotation Date</label>
                <input type="date" name="quotation_date" value="{{ old('quotation_date', $defaults['quotation_date']) }}" class="input" id="qDate">
            </div>
            <div>
                <label class="label">Valid Until</label>
                <div class="input bg-slate-50 text-sm" id="qExpiry">{{ $defaults['expiry_date'] }}</div>
                <div class="text-xs text-slate-500 mt-1">{{ $defaults['validity_days'] }} days validity</div>
            </div>
            <div>
                <label class="label">Salesperson</label>
                <div class="input bg-slate-50 text-sm">{{ auth()->user()->name }}</div>
            </div>
        </div>
    </div>

    {{-- Customer --}}
    <div class="card p-5" x-data="customerPicker()" x-init="init()">
        <div class="flex items-center justify-between mb-3">
            <h3 class="font-semibold text-slate-800">Customer</h3>
            <a href="{{ route('customers.create') }}" target="_blank" class="text-sm text-brand-500 hover:underline">+ Add new customer</a>
        </div>

        <input type="hidden" name="customer_id" :value="selected?.id" x-model="selectedId">

        <div x-show="!selected" class="relative">
            <input type="text" x-model="query" @input.debounce.300ms="search()" placeholder="Search customer by name, code or phone..." class="input">
            <div x-show="results.length > 0" class="absolute z-10 mt-1 bg-white border border-slate-200 rounded-lg shadow w-full max-h-64 overflow-auto">
                <template x-for="r in results" :key="r.id">
                    <button type="button" @click="pick(r)" class="w-full text-left px-4 py-2 hover:bg-slate-50 border-b border-slate-100">
                        <div class="font-medium text-sm" x-text="r.name"></div>
                        <div class="text-xs text-slate-500"><span x-text="r.code"></span> · <span x-text="r.phone||'—'"></span> · <span x-text="(r.distance_km||0)+' km'"></span></div>
                    </button>
                </template>
            </div>
        </div>

        <div x-show="selected" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="md:col-span-2">
                <div class="font-semibold text-slate-800" x-text="selected?.name"></div>
                <div class="text-sm text-slate-600" x-text="selected?.contact_name"></div>
                <div class="text-xs text-slate-500 mt-1">
                    <span x-text="selected?.phone"></span> · <span x-text="selected?.email"></span>
                </div>
                <div class="text-xs text-slate-500 mt-1 whitespace-pre-line" x-text="selected?.address"></div>
            </div>
            <div>
                <div class="text-xs text-slate-500">Distance</div>
                <div class="font-medium"><span x-text="(selected?.distance_km||0)"></span> km</div>
                <button type="button" class="btn btn-secondary btn-sm mt-3" @click="selected = null; selectedId=null">Change</button>
            </div>
        </div>
    </div>

    {{-- Line Items --}}
    <div class="card" x-data="quoteCalc()" x-init="init()" @change="schedule()">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-semibold text-slate-800">Line Items</h3>
            <button type="button" @click="addLine()" class="btn btn-primary btn-sm">+ Add Line</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                    <tr>
                        <th class="px-3 py-2 text-left">#</th>
                        <th class="px-2 py-2 text-left">Design</th>
                        <th class="px-2 py-2 text-left">Material</th>
                        <th class="px-2 py-2 text-left">Color</th>
                        <th class="px-2 py-2 text-left">Glass</th>
                        <th class="px-2 py-2 text-left">Screen</th>
                        <th class="px-2 py-2 text-left">Key Lock</th>
                        <th class="px-2 py-2">W(m)</th>
                        <th class="px-2 py-2">H(mm)</th>
                        <th class="px-2 py-2">Qty</th>
                        <th class="px-2 py-2 text-right">Unit</th>
                        <th class="px-2 py-2 text-right">Line Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="(it, idx) in items" :key="idx">
                        <tr class="border-b border-slate-100">
                            <td class="px-3 py-2 align-top font-medium text-slate-500" x-text="idx+1"></td>
                            <td class="px-1 py-2 align-top">
                                <select :name="`items[${idx}][design_id]`" x-model="it.design_id" @change="onDesignChange(it)" class="select !py-1 min-w-[140px]">
                                    <option value="">-- Design --</option>
                                    @foreach($designs as $d)
                                        <option value="{{ $d->id }}">{{ $d->name }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="px-1 py-2 align-top">
                                <select :name="`items[${idx}][material_id]`" x-model="it.material_id" @change="onMaterialChange(it)" class="select !py-1 min-w-[170px]">
                                    <option value="">-- Material --</option>
                                    @foreach($materials as $m)
                                        <option value="{{ $m->id }}">{{ $m->name }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="px-1 py-2 align-top">
                                <select :name="`items[${idx}][color_id]`" x-model="it.color_id" class="select !py-1 min-w-[120px]">
                                    <option value="">-- Color --</option>
                                    <template x-for="c in filteredColors(it)" :key="`color-${c.id}`">
                                        <option :value="c.id" x-text="c.name"></option>
                                    </template>
                                </select>
                            </td>
                            <td class="px-1 py-2 align-top">
                                <select :name="`items[${idx}][glass_id]`" x-model="it.glass_id" class="select !py-1 min-w-[130px]">
                                    <option value="">-- Glass --</option>
                                    @foreach($glasses as $g)
                                        <option value="{{ $g->id }}">{{ $g->name }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="px-1 py-2 align-top">
                                <select :name="`items[${idx}][screen_id]`" x-model="it.screen_id" class="select !py-1 min-w-[130px]">
                                    <option value="">— none —</option>
                                    <template x-for="s in filteredScreens(it)" :key="`screen-${s.id}`">
                                        <option :value="s.id" x-text="s.name"></option>
                                    </template>
                                </select>
                            </td>
                            <td class="px-1 py-2 align-top">
                                <select :name="`items[${idx}][key_lock_id]`" x-model="it.key_lock_id" class="select !py-1 min-w-[130px]">
                                    <option value="">— none —</option>
                                    @foreach($keyLocks as $k)
                                        <option value="{{ $k->id }}">{{ $k->name }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="px-1 py-2 align-top"><input type="number" step="0.01" min="0" :name="`items[${idx}][width_m]`" x-model.number="it.width_m" class="input !py-1 w-20"></td>
                            <td class="px-1 py-2 align-top"><input type="number" step="0.01" min="0" :name="`items[${idx}][height_m]`" x-model.number="it.height_m" class="input !py-1 w-20"></td>
                            <td class="px-1 py-2 align-top"><input type="number" min="1" :name="`items[${idx}][quantity]`" x-model.number="it.quantity" class="input !py-1 w-16"></td>
                            <td class="px-2 py-2 text-right align-top font-medium text-slate-700" x-text="money(calcItems[idx]?.unit_price)"></td>
                            <td class="px-2 py-2 text-right align-top font-semibold text-slate-800" x-text="money(calcItems[idx]?.line_total)"></td>
                            <td class="px-2 py-2 align-top">
                                <button type="button" @click="removeLine(idx)" class="text-red-500 hover:text-red-700">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M8 7V4a1 1 0 011-1h6a1 1 0 011 1v3"/></svg>
                                </button>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="items.length===0"><td colspan="13" class="text-center text-slate-500 py-8">No line items yet. Click <b>+ Add Line</b>.</td></tr>
                </tbody>
            </table>
        </div>

        {{-- Summary --}}
        <div class="p-5 border-t border-slate-100 grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="space-y-4">
                <div>
                    <label class="label">Remarks</label>
                    <textarea name="remarks" rows="3" class="textarea">{{ old('remarks', $quotation?->remarks) }}</textarea>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="label">Discount %
                            <span class="text-slate-400 font-normal">(max {{ $defaults['max_discount_percent'] }}%)</span>
                        </label>
                        <input type="number" step="0.01" min="0" :max="maxDiscount" name="discount_percent" x-model.number="discount" class="input">
                    </div>
                    <div>
                        <label class="label">Delivery Distance (km)</label>
                        <input type="number" step="0.01" min="0" name="delivery_km" x-model.number="deliveryKm" class="input">
                        <div class="text-xs text-slate-500 mt-1">Free if ≤ {{ $defaults['delivery_free_km'] }} km, else {{ number_format($defaults['delivery_rate_per_km'],2) }} / km.</div>
                    </div>
                </div>
                <label class="flex items-start gap-2 text-sm bg-slate-50 rounded-lg p-3 border border-slate-200">
                    <input type="checkbox" name="installation_enabled" value="1" x-model="installEnabled" class="mt-0.5 rounded">
                    <span>
                        <span class="font-medium">Include Installation</span>
                        <span class="block text-xs text-slate-500">Uses the <b>highest</b> installation rate among materials in this quotation × total area.</span>
                    </span>
                </label>
            </div>

            <div class="bg-slate-50 border border-slate-200 rounded-lg p-5">
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between"><dt class="text-slate-600">Products Subtotal</dt><dd class="font-medium" x-text="money(totals.products_subtotal)"></dd></div>
                    <div class="flex justify-between text-red-700"><dt>Discount (<span x-text="(totals.discount_percent||0)+'%'"></span>)</dt><dd>-<span x-text="money(totals.discount_amount)"></span></dd></div>
                    <div class="flex justify-between border-t border-slate-300 pt-2"><dt class="text-slate-700">Subtotal after Discount</dt><dd class="font-medium" x-text="money(totals.subtotal_after_discount)"></dd></div>
                    <div class="flex justify-between"><dt class="text-slate-600">Installation <span x-show="totals.installation_enabled" class="text-xs">(<span x-text="money(totals.highest_install_rate)"></span>/m² × <span x-text="(totals.total_area_sqm||0).toFixed(2)"></span>m²)</span></dt><dd x-text="money(totals.installation_total)"></dd></div>
                    <div class="flex justify-between"><dt class="text-slate-600">Delivery <span x-show="totals.delivery_total>0" class="text-xs">(<span x-text="(totals.delivery_km||0)"></span>km × <span x-text="money(totals.delivery_rate_per_km)"></span>)</span></dt><dd x-text="money(totals.delivery_total)"></dd></div>
                    <div class="flex justify-between"><dt class="text-slate-600">VAT <span x-text="(totals.vat_rate_percent||0)+'%'"></span></dt><dd x-text="money(totals.vat_amount)"></dd></div>
                    <div class="flex justify-between text-lg border-t-2 border-slate-400 pt-2 mt-2">
                        <dt class="font-semibold">Grand Total</dt>
                        <dd class="font-bold text-brand-700" x-text="money(totals.grand_total) + ' {{ $currency }}'"></dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>

    <div class="flex justify-end gap-2">
        <a href="{{ $quotation ? route('quotations.show', $quotation) : route('quotations.index') }}" class="btn btn-secondary">Cancel</a>
        <button class="btn btn-primary">{{ $quotation ? 'Save Changes' : 'Save Quotation' }}</button>
    </div>
</form>
@endsection

@push('head')
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js" defer></script>
@endpush

@push('scripts')
<script>
const INITIAL_ITEMS = @json(json_decode($itemsJson, true));
const COLORS = @json($colors->map(fn($c) => ['id' => $c->id, 'name' => $c->name, 'material_id' => $c->material_id])->values());
const SCREENS = @json($screens->map(fn($s) => ['id' => $s->id, 'name' => $s->name, 'design_id' => $s->design_id])->values());
const CUSTOMER_INIT = @json($quotation?->customer ?? null);
const QUOTATION_INIT = @json($quotation ? ['discount_percent'=>(float)$quotation->discount_percent,'installation_enabled'=>(bool)$quotation->installation_enabled,'delivery_km'=>(float)$quotation->delivery_km] : null);
const MAX_DISCOUNT = {{ $defaults['max_discount_percent'] }};
const VALIDITY_DAYS = {{ $defaults['validity_days'] }};
const CSRF = document.querySelector('meta[name=csrf-token]').content;

function customerPicker() {
    return {
        query: '',
        results: [],
        selected: CUSTOMER_INIT,
        selectedId: CUSTOMER_INIT?.id || null,
        init(){},
        async search() {
            if (!this.query || this.query.length < 2) { this.results = []; return; }
            try {
                const r = await fetch(`{{ route('customers.search') }}?q=`+encodeURIComponent(this.query));
                if (!r.ok) { this.results = []; return; }
                this.results = await r.json();
            } catch (e) {
                this.results = [];
            }
        },
        pick(r) {
            this.selected = r;
            this.selectedId = r.id;
            this.query = '';
            this.results = [];
            if (r.distance_km != null) {
                const form = document.getElementById('quoteForm');
                const ev = new Event('customer-picked');
                form.dispatchEvent(ev);
                window._pickedDistance = r.distance_km;
            }
        }
    }
}

function quoteCalc() {
    return {
        items: [],
        calcItems: [],
        totals: {},
        discount: {{ $quotation ? (float)$quotation->discount_percent : 0 }},
        deliveryKm: {{ $quotation ? (float)$quotation->delivery_km : 0 }},
        installEnabled: {{ $quotation && $quotation->installation_enabled ? 'true' : 'false' }},
        maxDiscount: MAX_DISCOUNT,
        _timer: null,
        init() {
            this.items = INITIAL_ITEMS.length ? JSON.parse(JSON.stringify(INITIAL_ITEMS)) : [];
            if (this.items.length === 0) this.addLine();
            this.items.forEach(it => {
                this.onMaterialChange(it);
                this.onDesignChange(it);
            });
            document.getElementById('quoteForm').addEventListener('customer-picked', () => {
                if (window._pickedDistance != null) this.deliveryKm = parseFloat(window._pickedDistance) || 0;
                this.schedule();
            });
            document.getElementById('qDate').addEventListener('change', e => {
                const d = new Date(e.target.value);
                if (!isNaN(d)) {
                    d.setDate(d.getDate() + VALIDITY_DAYS);
                    document.getElementById('qExpiry').textContent = d.toISOString().slice(0,10);
                }
            });
            this.schedule();
        },
        addLine() {
            this.items.push({
                design_id:'', material_id:'', color_id:'', glass_id:'',
                screen_id:'', key_lock_id:'',
                width_m:1.00, height_m:1.00, quantity:1
            });
            this.schedule();
        },
        removeLine(i) { this.items.splice(i,1); this.schedule(); },
        onMaterialChange(it) {
            const allowed = this.filteredColors(it).some(c => String(c.id) === String(it.color_id));
            if (!allowed) it.color_id = '';
            this.schedule();
        },
        onDesignChange(it) {
            const allowed = this.filteredScreens(it).some(s => String(s.id) === String(it.screen_id));
            if (!allowed) it.screen_id = '';
            this.schedule();
        },
        filteredColors(it) {
            if (!it.material_id) return COLORS;
            return COLORS.filter(c => String(c.material_id) === String(it.material_id));
        },
        filteredScreens(it) {
            if (!it.design_id) return SCREENS;
            return SCREENS.filter(s => String(s.design_id) === String(it.design_id));
        },
        schedule() {
            clearTimeout(this._timer);
            this._timer = setTimeout(() => this.recalc(), 200);
        },
        async recalc() {
            try {
                const res = await fetch(`{{ route('quotations.preview') }}`, {
                    method: 'POST',
                    headers: {'Content-Type':'application/json','X-CSRF-TOKEN':CSRF,'Accept':'application/json'},
                    body: JSON.stringify({
                        discount_percent: this.discount,
                        installation_enabled: this.installEnabled,
                        delivery_km: this.deliveryKm,
                        items: this.items
                    })
                });
                const data = await res.json();
                this.calcItems = data.items || [];
                this.totals = data.totals || {};
            } catch(e) { console.error(e); }
        },
        money(v) {
            v = Number(v||0);
            return v.toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2});
        }
    }
}
</script>
@endpush
