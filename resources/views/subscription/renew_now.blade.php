<x-app-layout :assets="$assets ?? []">

<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap');

:root {
    --white:       #ffffff;
    --bg:          #f1f4f9;
    --card:        #ffffff;
    --border:      #e2e8f0;
    --border-soft: #edf0f5;
    --primary:     #2563eb;
    --primary-dk:  #1d4ed8;
    --primary-lt:  #eff6ff;
    --primary-xlt: #f8faff;
    --green:       #16a34a;
    --green-lt:    #f0fdf4;
    --amber:       #d97706;
    --amber-lt:    #fffbeb;
    --purple:      #7c3aed;
    --purple-lt:   #f5f3ff;
    --teal:        #0d9488;
    --teal-lt:     #f0fdfa;
    --red:         #dc2626;
    --red-lt:      #fef2f2;
    --text:        #0f172a;
    --text-2:      #334155;
    --text-3:      #64748b;
    --shadow-sm:   0 1px 3px rgba(15,23,42,.06), 0 1px 2px rgba(15,23,42,.04);
    --shadow:      0 4px 16px rgba(15,23,42,.08);
    --shadow-lg:   0 8px 32px rgba(15,23,42,.12);
    --radius:      12px;
    --radius-sm:   8px;
    --radius-xs:   5px;
    --font:        'Plus Jakarta Sans', sans-serif;
    --mono:        'JetBrains Mono', monospace;
}

* { box-sizing: border-box; }
body { font-family: var(--font); background: var(--bg); color: var(--text); }

/* ── CARD ── */
.card { background: var(--card) !important; border: 1px solid var(--border) !important; border-radius: var(--radius) !important; box-shadow: var(--shadow-sm) !important; }
.card-header { background: #fafbfc !important; border-bottom: 1px solid var(--border-soft) !important; padding: 14px 20px !important; }
.card-title  { font-family: var(--font) !important; font-weight: 800 !important; font-size: 14px !important; color: var(--text) !important; margin: 0 !important; }
.card-body   { padding: 22px !important; }

/* ── CURRENT MEMBERSHIP BANNER ── */
.renew-banner {
    background: linear-gradient(135deg,#1e3a8a 0%,#2563eb 55%,#7c3aed 100%);
    border-radius: var(--radius); padding: 20px 24px; margin-bottom: 22px;
    color: #fff; display: flex; align-items: center;
    justify-content: space-between; flex-wrap: wrap; gap: 16px;
}
.rb-item { flex: 1; min-width: 130px; }
.rb-lbl  { font-size: 10px; font-weight: 800; letter-spacing: 1.8px; text-transform: uppercase; opacity: .65; margin-bottom: 4px; }
.rb-val  { font-size: 17px; font-weight: 800; line-height: 1.2; }
.rb-sub  { font-size: 11px; opacity: .6; margin-top: 2px; font-family: var(--mono); }
.rb-divider { width: 1px; background: rgba(255,255,255,.2); height: 44px; flex-shrink: 0; }

/* ── SECTION BOX ── */
.sec { border: 1px solid var(--border); border-radius: var(--radius); margin-bottom: 16px; overflow: hidden; background: var(--white); }
.sec-head { display: flex; align-items: center; gap: 10px; padding: 11px 16px; background: linear-gradient(90deg,#f8faff 0%,#fafbfc 100%); border-bottom: 1px solid var(--border-soft); }
.sec-icon  { width: 28px; height: 28px; border-radius: 7px; display: flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0; }
.sec-title { font-size: 11px; font-weight: 800; letter-spacing: 1.8px; text-transform: uppercase; margin: 0; }
.sec-body  { padding: 16px 16px 6px; }

.sec-blue   .sec-head { border-left: 3px solid var(--primary); }
.sec-blue   .sec-icon { background: var(--primary-lt); }
.sec-blue   .sec-title { color: var(--primary); }
.sec-green  .sec-head { border-left: 3px solid var(--green); }
.sec-green  .sec-icon { background: var(--green-lt); }
.sec-green  .sec-title { color: var(--green); }
.sec-amber  .sec-head { border-left: 3px solid var(--amber); }
.sec-amber  .sec-icon { background: var(--amber-lt); }
.sec-amber  .sec-title { color: var(--amber); }
.sec-purple .sec-head { border-left: 3px solid var(--purple); }
.sec-purple .sec-icon { background: var(--purple-lt); }
.sec-purple .sec-title { color: var(--purple); }
.sec-teal   .sec-head { border-left: 3px solid var(--teal); }
.sec-teal   .sec-icon { background: var(--teal-lt); }
.sec-teal   .sec-title { color: var(--teal); }
.sec-red    .sec-head { border-left: 3px solid var(--red); }
.sec-red    .sec-icon { background: var(--red-lt); }
.sec-red    .sec-title { color: var(--red); }

/* ── STEP BADGE ── */
.step-badge { display: inline-flex; align-items: center; gap: 8px; background: var(--primary-lt); border: 1px solid rgba(37,99,235,.2); border-radius: 50px; padding: 5px 14px; margin-bottom: 20px; }
.step-num { width: 20px; height: 20px; border-radius: 50%; background: var(--primary); color: #fff; font-size: 11px; font-weight: 800; display: flex; align-items: center; justify-content: center; }
.step-txt { font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: var(--primary); }
.step-badge.green { background: var(--green-lt); border-color: rgba(22,163,74,.2); }
.step-badge.green .step-num { background: var(--green); }
.step-badge.green .step-txt { color: var(--green); }

/* ── LABELS / FIELDS ── */
.lbl { display: block; font-size: 11px; font-weight: 700; color: var(--text-3); letter-spacing: .5px; text-transform: uppercase; margin-bottom: 5px; }
.lbl .req { color: var(--red); margin-left: 2px; }
.form-group { margin-bottom: 14px; }
.form-control, select.form-control {
    background: var(--white) !important; border: 1.5px solid var(--border) !important;
    border-radius: var(--radius-xs) !important; color: var(--text) !important;
    font-family: var(--font) !important; font-size: 13.5px !important; font-weight: 500 !important;
    padding: 8px 11px !important; height: auto !important; width: 100%;
    transition: border-color .18s, box-shadow .18s;
}
.form-control:focus, select.form-control:focus {
    border-color: var(--primary) !important;
    box-shadow: 0 0 0 3px rgba(37,99,235,.12) !important;
    outline: none !important;
}
.form-control[readonly]   { background: #f8fafc !important; color: var(--text-3) !important; cursor: not-allowed; }
.form-control[disabled]   { background: #f1f5f9 !important; color: var(--text-3) !important; cursor: not-allowed; opacity: .75; }

/* ── GYM LOCK BADGE ── */
.gym-lock-badge {
    display: inline-flex; align-items: center; gap: 6px;
    background: var(--primary-lt); border: 1px solid rgba(37,99,235,.25);
    border-radius: 50px; padding: 4px 12px; font-size: 11px;
    font-weight: 700; color: var(--primary); margin-top: 6px;
}

/* ── PRICE PILL ── */
.price-pill {
    display: none; align-items: center; gap: 6px;
    padding: 6px 12px; background: var(--green-lt);
    border: 1px solid #bbf7d0; border-radius: 50px; margin-top: 6px;
    font-size: 12px; font-weight: 700; color: var(--green); font-family: var(--mono);
}

/* ── GRAND TOTAL BOX ── */
.grand-total-box {
    background: linear-gradient(135deg,#1e3a8a 0%,#2563eb 100%);
    border-radius: var(--radius); padding: 20px 22px; margin-bottom: 16px; color: #fff;
}
.grand-total-box .gt-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.grand-total-box .gt-item .gt-label { font-size: 10px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; opacity: .7; margin-bottom: 4px; }
.grand-total-box .gt-item .gt-value { font-family: var(--mono); font-size: 22px; font-weight: 700; }
.grand-total-box .gt-item .gt-sub   { font-size: 11px; opacity: .6; margin-top: 2px; }
.grand-total-box .gt-divider { border-top: 1px solid rgba(255,255,255,.2); margin: 14px 0; }

/* ── SETTLEMENT ROW ── */
.pkg-settle-row {
    background: var(--white); border: 1.5px solid var(--border);
    border-radius: var(--radius-sm); padding: 14px 16px; margin-bottom: 12px;
}
.pkg-settle-row .pkg-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
.pkg-badge { font-size: 10px; font-weight: 800; letter-spacing: 1.5px; text-transform: uppercase; padding: 3px 10px; border-radius: 50px; }
.badge-main    { background: var(--primary-lt); color: var(--primary); }
.badge-pt      { background: var(--purple-lt);  color: var(--purple); }
.badge-class   { background: var(--teal-lt);    color: var(--teal); }
.badge-service { background: var(--amber-lt);   color: var(--amber); }
.pkg-full-price { font-family: var(--mono); font-size: 13px; font-weight: 700; color: var(--text-3); }
.settle-fields  { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; }

/* ── DETAIL BOXES ── */
.detail-box  { background: #f8faff; border: 1px solid #c7d7fd; border-radius: var(--radius-sm); padding: 14px; margin-top: 8px; display: none; }
.partial-box { background: #fdf4ff; border: 1px solid #e9d5ff; border-radius: var(--radius-sm); padding: 14px; margin-top: 8px; display: none; }
.cheque-box  { background: #fffbeb; border: 1px solid #fde68a; border-radius: var(--radius-sm); padding: 14px; margin-top: 8px; display: none; }

/* ── GST ── */
.gst-toggle-row { display: flex; align-items: center; gap: 10px; background: var(--red-lt); border: 1px dashed #fca5a5; border-radius: var(--radius-sm); padding: 10px 14px; margin-bottom: 10px; }
.gst-toggle-row label { font-size: 12px; font-weight: 700; color: var(--red); cursor: pointer; margin: 0; }
.gst_detail_box { display: none; }

/* ── BUTTONS ── */
.btn-primary { background: var(--primary) !important; border-color: var(--primary) !important; color: #fff !important; font-family: var(--font) !important; font-weight: 700 !important; border-radius: var(--radius-xs) !important; }
.btn-primary:hover { background: var(--primary-dk) !important; box-shadow: 0 4px 14px rgba(37,99,235,.35) !important; }
.btn-next { background: linear-gradient(135deg,#2563eb,#1d4ed8); border: none; color: #fff; font-family: var(--font); font-weight: 800; font-size: 13px; letter-spacing: .5px; padding: 11px 28px; border-radius: var(--radius-xs); cursor: pointer; transition: all .2s; }
.btn-next:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(37,99,235,.4); }
.btn-renew { background: linear-gradient(135deg,#2563eb,#7c3aed); border: none; color: #fff; font-family: var(--font); font-weight: 800; font-size: 14px; letter-spacing: .3px; padding: 13px 36px; border-radius: var(--radius-xs); cursor: pointer; transition: all .2s; display: inline-flex; align-items: center; gap: 8px; }
.btn-renew:hover { transform: translateY(-1px); box-shadow: 0 6px 24px rgba(37,99,235,.45); }

hr { border-color: var(--border-soft) !important; margin: 18px 0 !important; }
.text-danger { color: var(--red) !important; }

@media(max-width:768px){
    .gt-grid, .settle-fields { grid-template-columns: 1fr; }
    .renew-banner { flex-direction: column; }
    .rb-divider { display: none; }
}
</style>

<div class="row">
    <div class="col-xl-12 col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">🔄 Renew Membership</h4>
                <a href="{{ route('subscription.index') }}" class="btn btn-sm btn-primary">← Back</a>
            </div>
            <div class="card-body">

                <form action="{{ url('/renew-now-api') }}" method="POST" id="renewForm">
                    @csrf
                    <input type="hidden" name="user_id"            id="user_id"            value="{{ $user_id }}">
                    <input type="hidden" name="current_package_id" id="current_package_id" value="{{ $subscription_detail->package->id ?? '' }}">
                    {{-- Legacy hidden fields consumed by renew_now_api --}}
                    <input type="hidden" name="final_amount"   id="final_amount"   value="0">
                    <input type="hidden" name="deposit_amount" id="deposit_amount" value="0">
                    <input type="hidden" name="payment_method" id="payment_method" value="cash">

                    {{-- ══════════════════════════════════════════
                         CURRENT MEMBERSHIP BANNER
                    ══════════════════════════════════════════ --}}
                    <div class="renew-banner">
                        <div class="rb-item">
                            <div class="rb-lbl">Member</div>
                            <div class="rb-val">{{ $subscription_detail->user->first_name ?? '' }} {{ $subscription_detail->user->last_name ?? '' }}</div>
                        </div>
                        <div class="rb-divider"></div>
                        <div class="rb-item">
                            <div class="rb-lbl">Current Package</div>
                            <div class="rb-val">{{ $subscription_detail->package->name ?? '—' }}</div>
                            <div class="rb-sub">₹{{ number_format($subscription_detail->package->price ?? 0) }}</div>
                        </div>
                        <div class="rb-divider"></div>
                        <div class="rb-item">
                            <div class="rb-lbl">Started On</div>
                            <div class="rb-val">{{ \Carbon\Carbon::parse($subscription_detail->subscription_start_date)->format('d M Y') }}</div>
                        </div>
                        <div class="rb-divider"></div>
                        <div class="rb-item">
                            <div class="rb-lbl">Expires On</div>
                            <div class="rb-val">{{ \Carbon\Carbon::parse($subscription_detail->subscription_end_date)->format('d M Y') }}</div>
                            @php $daysLeft = now()->diffInDays($subscription_detail->subscription_end_date, false); @endphp
                            <div class="rb-sub">{{ $daysLeft > 0 ? $daysLeft.' days remaining' : abs($daysLeft).' days expired' }}</div>
                        </div>
                        <div class="rb-divider"></div>
                        <div class="rb-item">
                            <div class="rb-lbl">Status</div>
                            <div class="rb-val">{{ ucfirst($subscription_detail->status ?? 'active') }}</div>
                        </div>
                    </div>

                    {{-- ══════════════════════════════════════════
                         STEP 1 — GYM, TRAINER & PACKAGES
                    ══════════════════════════════════════════ --}}
                    <div class="packageInfo">

                        <div class="step-badge">
                            <span class="step-num">1</span>
                            <span class="step-txt">Gym, Trainer &amp; New Package</span>
                        </div>

                        {{-- ── GYM & TRAINER ── --}}
                        <div class="sec sec-green">
                            <div class="sec-head">
                                <div class="sec-icon">🏋️</div>
                                <h5 class="sec-title">Gym &amp; Trainer</h5>
                            </div>
                            <div class="sec-body">
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <span class="lbl">Select Gym <span class="req">*</span></span>

                                        @php
                                            /*
                                             * SaaS multi-gym logic (mirrors form.blade):
                                             * — Super-admin / owner → full $gym_list, select freely
                                             * — Staff scoped to one gym → dropdown disabled, hidden input carries the value
                                             */
                                            $singleGym = count($gym_list) === 1;
                                        @endphp

                                        @if($singleGym)
                                            {{-- Staff can see but NOT change their gym --}}
                                            <input type="text"
                                                   class="form-control"
                                                   value="{{ $gym_list->first()->title }}"
                                                   readonly>
                                            <input type="hidden" name="gym_id" id="gym_id" value="{{ $gym_list->first()->id }}">
                                            <div class="gym-lock-badge">🔒 Locked to your gym</div>
                                        @else
                                            <select class="form-control" name="gym_id" id="gym_id" onchange="renewGetTrainer()">
                                                @foreach($gym_list as $gym)
                                                    <option value="{{ $gym->id }}"
                                                        {{ ($subscription_detail->user->gym_id ?? '') == $gym->id ? 'selected' : '' }}>
                                                        {{ $gym->title }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        @endif
                                    </div>

                                    <div class="col-md-6 form-group">
                                        <span class="lbl">Assigned Trainer</span>
                                        <select class="form-control" name="trainer_id" id="trainer_id">
                                            <option value="">Loading…</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ── MAIN GYM PACKAGE ── --}}
                        <div class="sec sec-blue">
                            <div class="sec-head">
                                <div class="sec-icon">📦</div>
                                <h5 class="sec-title">Main Gym Package</h5>
                            </div>
                            <div class="sec-body">
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                        <span class="lbl">Choose Package <span class="req">*</span></span>
                                        {{-- Options injected by AJAX (renewGetPackage) --}}
                                        <select class="form-control package_id" name="new_package_id" id="package_id"
                                                onchange="renewUpdatePackageExpiry()">
                                            <option value="">Select Package</option>
                                        </select>
                                        <div class="price-pill" id="main_price_pill">✅ Package Price: ₹<span id="main_pkg_price">0</span></div>
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <span class="lbl">Subscription Start Date <span class="req">*</span></span>
                                        <input type="text" name="subscription_start_date" id="subscription_start_date"
                                               class="datepicker form-control" required placeholder="YYYY-MM-DD"
                                               onchange="renewUpdatePackageExpiry()"
                                               style="background:#fff!important;">
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <span class="lbl">Auto End Date <span class="req">*</span></span>
                                        <input type="text" name="subscription_end_date" id="subscription_end_date"
                                               class="form-control" required placeholder="Auto-calculated" readonly
                                               style="background:#f8fafc!important;">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <span class="lbl">Package Amount</span>
                                            <div class="form-control" style="background:#f8fafc!important;color:var(--green);font-family:var(--mono);font-weight:700;pointer-events:none;">
                                                ₹<span id="pkg_amount_display">0</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ── PERSONAL TRAINING (PT) ── --}}
                        <div class="sec sec-purple">
                            <div class="sec-head">
                                <div class="sec-icon">🥊</div>
                                <h5 class="sec-title">Personal Training (PT)</h5>
                            </div>
                            <div class="sec-body">
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                        <span class="lbl">PT Package</span>
                                        {{-- Options injected by AJAX --}}
                                        <select name="pt_package" id="pt_package" class="form-control"
                                                onchange="renewCatEndDate('#pt_package','#pt_start_date','#pt_end_date'); renewCatAmount('#pt_package','#pt_amount','pt_price_pill','pt_pkg_price'); renewRefreshTotals();">
                                            <option value="">Select PT Package</option>
                                        </select>
                                        <div class="price-pill" id="pt_price_pill">✅ PT Price: ₹<span id="pt_pkg_price">0</span></div>
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <span class="lbl">Start Date</span>
                                        <input type="text" name="pt_start_date" id="pt_start_date"
                                               class="form-control datepicker"
                                               onchange="renewCatEndDate('#pt_package','#pt_start_date','#pt_end_date');">
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <span class="lbl">End Date</span>
                                        <input type="text" name="pt_end_date" id="pt_end_date"
                                               class="form-control" readonly style="background:#f8fafc!important;">
                                    </div>
                                </div>
                                <input type="hidden" name="pt_amount" id="pt_amount" value="0">
                            </div>
                        </div>

                        {{-- ── EXTRA CLASSES ── --}}
                        <div class="sec sec-teal">
                            <div class="sec-head">
                                <div class="sec-icon">🧘</div>
                                <h5 class="sec-title">Extra Classes (Yoga / Zumba / HIIT)</h5>
                            </div>
                            <div class="sec-body">
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                        <span class="lbl">Class Type</span>
                                        {{-- Options injected by AJAX --}}
                                        <select name="extra_class_type" id="extra_class_type" class="form-control"
                                                onchange="renewCatEndDate('#extra_class_type','#extra_class_start_date','#extra_class_end_date'); renewCatAmount('#extra_class_type','#extra_class_amount','class_price_pill','class_pkg_price'); renewRefreshTotals();">
                                            <option value="">Select Class Package</option>
                                        </select>
                                        <div class="price-pill" id="class_price_pill">✅ Class Price: ₹<span id="class_pkg_price">0</span></div>
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <span class="lbl">Start Date</span>
                                        <input type="text" name="extra_class_start_date" id="extra_class_start_date"
                                               class="form-control datepicker"
                                               onchange="renewCatEndDate('#extra_class_type','#extra_class_start_date','#extra_class_end_date');">
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <span class="lbl">End Date</span>
                                        <input type="text" name="extra_class_end_date" id="extra_class_end_date"
                                               class="form-control" readonly style="background:#f8fafc!important;">
                                    </div>
                                </div>
                                <input type="hidden" name="extra_class_amount" id="extra_class_amount" value="0">
                            </div>
                        </div>

                        {{-- ── OTHER SERVICES ── --}}
                        <div class="sec sec-amber">
                            <div class="sec-head">
                                <div class="sec-icon">⚡</div>
                                <h5 class="sec-title">Other Services / Packages</h5>
                            </div>
                            <div class="sec-body">
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                        <span class="lbl">Service Type</span>
                                        {{-- Options injected by AJAX --}}
                                        <select name="other_service_type" id="other_service_type" class="form-control"
                                                onchange="renewCatEndDate('#other_service_type','#other_service_start_date','#other_service_end_date'); renewCatAmount('#other_service_type','#other_service_amount','service_price_pill','service_pkg_price'); renewRefreshTotals();">
                                            <option value="">Select Service Package</option>
                                        </select>
                                        <div class="price-pill" id="service_price_pill">✅ Service Price: ₹<span id="service_pkg_price">0</span></div>
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <span class="lbl">Start Date</span>
                                        <input type="text" name="other_service_start_date" id="other_service_start_date"
                                               class="form-control datepicker"
                                               onchange="renewCatEndDate('#other_service_type','#other_service_start_date','#other_service_end_date');">
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <span class="lbl">End Date</span>
                                        <input type="text" name="other_service_end_date" id="other_service_end_date"
                                               class="form-control" readonly style="background:#f8fafc!important;">
                                    </div>
                                </div>
                                <input type="hidden" name="other_service_amount" id="other_service_amount" value="0">
                            </div>
                        </div>

                        <hr>
                        <div class="text-end">
                            <button type="button" class="btn-next" onclick="renewGoToPayment()">
                                Next: Payment &amp; Settlement →
                            </button>
                        </div>

                    </div>{{-- end .packageInfo --}}

                    {{-- ══════════════════════════════════════════
                         STEP 2 — PAYMENT & SETTLEMENT
                    ══════════════════════════════════════════ --}}
                    <div class="paymentInfo" style="display:none;">

                        <div class="step-badge green">
                            <span class="step-num">2</span>
                            <span class="step-txt">Payment &amp; Settlement</span>
                        </div>

                        {{-- GRAND TOTAL LIVE BOX --}}
                        <div class="grand-total-box">
                            <div class="gt-grid">
                                <div class="gt-item">
                                    <div class="gt-label">Total Package Amount</div>
                                    <div class="gt-value">₹<span id="total_package_amount">0</span></div>
                                    <div class="gt-sub">Sum of selected packages</div>
                                </div>
                                <div class="gt-item">
                                    <div class="gt-label">Amount to Collect</div>
                                    <div class="gt-value">₹<span id="total_settled_amount">0</span></div>
                                    <div class="gt-sub" id="balance_due_txt">Enter settlement below</div>
                                </div>
                            </div>
                            <div class="gt-divider"></div>
                            <div style="display:flex;gap:24px;font-size:12px;opacity:.75;flex-wrap:wrap;">
                                <span>Main: ₹<span id="disp_main_settled">0</span></span>
                                <span>PT: ₹<span id="disp_pt_settled">0</span></span>
                                <span>Class: ₹<span id="disp_class_settled">0</span></span>
                                <span>Service: ₹<span id="disp_service_settled">0</span></span>
                            </div>
                        </div>

                        {{-- ── PER-PACKAGE SETTLEMENT ── --}}
                        <div class="sec sec-blue">
                            <div class="sec-head"><div class="sec-icon">💳</div><h5 class="sec-title">Per-Package Settlement</h5></div>
                            <div class="sec-body" style="padding-bottom:14px;">

                                {{-- MAIN --}}
                                <div class="pkg-settle-row" id="main_settle_row" style="display:none;">
                                    <div class="pkg-head">
                                        <div>
                                            <span class="pkg-badge badge-main">Main Gym Package</span>
                                            <span style="margin-left:8px;font-size:12px;color:var(--text-3);">Full Price: ₹<span id="disp_main_full">0</span></span>
                                        </div>
                                        <span style="font-size:11px;color:var(--text-3);">Enter settlement &amp; payment method</span>
                                    </div>
                                    <div class="settle-fields">
                                        <div>
                                            <span class="lbl">Settlement Amount <span class="req">*</span></span>
                                            <input type="number" name="main_settlement_amount" id="main_settlement_amount"
                                                   class="form-control" placeholder="0"
                                                   onchange="renewRecalc()" onkeyup="renewRecalc()">
                                            <div style="font-size:10px;color:var(--text-3);margin-top:3px;">Cannot exceed full price</div>
                                        </div>
                                        <div>
                                            <span class="lbl">Payment Method <span class="req">*</span></span>
                                            <select name="main_payment_method" id="main_payment_method"
                                                    class="form-control" onchange="renewToggleSub('main')">
                                                <option value="">— Select —</option>
                                                <option value="cash">💵 Cash</option>
                                                <option value="online">📱 Online / UPI</option>
                                                <option value="partial">🔀 Partial (Cash + UPI)</option>
                                                <option value="cheque">🏦 Cheque</option>
                                            </select>
                                        </div>
                                        <div>
                                            <span class="lbl">Deposit Amount <span class="req">*</span></span>
                                            <input type="number" name="main_deposit_amount" id="main_deposit_amount"
                                                   class="form-control" placeholder="0"
                                                   onchange="renewRecalc()" onkeyup="renewRecalc()">
                                            <div style="font-size:10px;color:var(--green);margin-top:3px;">Amount received today</div>
                                        </div>
                                    </div>
                                    <div class="detail-box"  id="main_tx_box">
                                        <div class="row">
                                            <div class="col-md-6 form-group"><span class="lbl">Transaction ID</span><input type="text" name="transaction_id" class="form-control" placeholder="UTR / Ref No."></div>
                                            <div class="col-md-6 form-group"><span class="lbl">Transaction Detail</span><input type="text" name="transaction_detail" class="form-control" placeholder="Bank / App name"></div>
                                        </div>
                                    </div>
                                    <div class="partial-box" id="main_partial_box">
                                        <div class="row">
                                            <div class="col-md-6 form-group"><span class="lbl">Cash Amount</span><input type="number" name="main_partial_cash" class="form-control" placeholder="0"></div>
                                            <div class="col-md-6 form-group"><span class="lbl">Online Amount</span><input type="number" name="main_partial_online" class="form-control" placeholder="0"></div>
                                        </div>
                                    </div>
                                    <div class="cheque-box"  id="main_cheque_box">
                                        <div class="row">
                                            <div class="col-md-4 form-group"><span class="lbl">Cheque Number</span><input type="text" name="main_cheque_number" class="form-control" placeholder="000000"></div>
                                            <div class="col-md-4 form-group"><span class="lbl">Bank Name</span><input type="text" name="main_cheque_bank" class="form-control" placeholder="Bank name"></div>
                                            <div class="col-md-4 form-group"><span class="lbl">Cheque Date</span><input type="date" name="main_cheque_date" class="form-control"></div>
                                        </div>
                                    </div>
                                </div>

                                {{-- PT --}}
                                <div class="pkg-settle-row" id="pt_settle_row" style="display:none;">
                                    <div class="pkg-head">
                                        <div>
                                            <span class="pkg-badge badge-pt">Personal Training (PT)</span>
                                            <span style="margin-left:8px;font-size:12px;color:var(--text-3);">Full Price: ₹<span id="disp_pt_full">0</span></span>
                                        </div>
                                    </div>
                                    <div class="settle-fields">
                                        <div><span class="lbl">Settlement Amount</span><input type="number" name="pt_settlement_amount" id="pt_settlement_amount" class="form-control" placeholder="0" onchange="renewRecalc()" onkeyup="renewRecalc()"></div>
                                        <div>
                                            <span class="lbl">Payment Method</span>
                                            <select name="pt_payment_method" id="pt_payment_method" class="form-control" onchange="renewToggleSub('pt')">
                                                <option value="">— Select —</option>
                                                <option value="cash">💵 Cash</option>
                                                <option value="online">📱 Online / UPI</option>
                                                <option value="partial">🔀 Partial (Cash + UPI)</option>
                                                <option value="cheque">🏦 Cheque</option>
                                            </select>
                                        </div>
                                        <div><span class="lbl">Deposit Amount</span><input type="number" name="pt_deposit_amount" id="pt_deposit_amount" class="form-control" placeholder="0"></div>
                                    </div>
                                    <div class="detail-box"  id="pt_tx_box"><div class="row"><div class="col-md-6 form-group"><span class="lbl">Transaction ID</span><input type="text" name="pt_transaction_id" class="form-control" placeholder="UTR / Ref No."></div><div class="col-md-6 form-group"><span class="lbl">Transaction Detail</span><input type="text" name="pt_transaction_detail" class="form-control" placeholder="Bank / App name"></div></div></div>
                                    <div class="partial-box" id="pt_partial_box"><div class="row"><div class="col-md-6 form-group"><span class="lbl">Cash Amount</span><input type="number" name="pt_partial_cash" class="form-control" placeholder="0"></div><div class="col-md-6 form-group"><span class="lbl">Online Amount</span><input type="number" name="pt_partial_online" class="form-control" placeholder="0"></div></div></div>
                                    <div class="cheque-box"  id="pt_cheque_box"><div class="row"><div class="col-md-4 form-group"><span class="lbl">Cheque Number</span><input type="text" name="pt_cheque_number" class="form-control" placeholder="000000"></div><div class="col-md-4 form-group"><span class="lbl">Bank Name</span><input type="text" name="pt_cheque_bank" class="form-control" placeholder="Bank name"></div><div class="col-md-4 form-group"><span class="lbl">Cheque Date</span><input type="date" name="pt_cheque_date" class="form-control"></div></div></div>
                                </div>

                                {{-- CLASS --}}
                                <div class="pkg-settle-row" id="class_settle_row" style="display:none;">
                                    <div class="pkg-head">
                                        <div>
                                            <span class="pkg-badge badge-class">Extra Classes</span>
                                            <span style="margin-left:8px;font-size:12px;color:var(--text-3);">Full Price: ₹<span id="disp_class_full">0</span></span>
                                        </div>
                                    </div>
                                    <div class="settle-fields">
                                        <div><span class="lbl">Settlement Amount</span><input type="number" name="class_settlement_amount" id="class_settlement_amount" class="form-control" placeholder="0" onchange="renewRecalc()" onkeyup="renewRecalc()"></div>
                                        <div>
                                            <span class="lbl">Payment Method</span>
                                            <select name="class_payment_method" id="class_payment_method" class="form-control" onchange="renewToggleSub('class')">
                                                <option value="">— Select —</option>
                                                <option value="cash">💵 Cash</option>
                                                <option value="online">📱 Online / UPI</option>
                                                <option value="partial">🔀 Partial (Cash + UPI)</option>
                                                <option value="cheque">🏦 Cheque</option>
                                            </select>
                                        </div>
                                        <div><span class="lbl">Deposit Amount</span><input type="number" name="class_deposit_amount" id="class_deposit_amount" class="form-control" placeholder="0"></div>
                                    </div>
                                    <div class="detail-box"  id="class_tx_box"><div class="row"><div class="col-md-6 form-group"><span class="lbl">Transaction ID</span><input type="text" name="class_transaction_id" class="form-control" placeholder="UTR / Ref No."></div><div class="col-md-6 form-group"><span class="lbl">Transaction Detail</span><input type="text" name="class_transaction_detail" class="form-control" placeholder="Bank / App name"></div></div></div>
                                    <div class="partial-box" id="class_partial_box"><div class="row"><div class="col-md-6 form-group"><span class="lbl">Cash Amount</span><input type="number" name="class_partial_cash" class="form-control" placeholder="0"></div><div class="col-md-6 form-group"><span class="lbl">Online Amount</span><input type="number" name="class_partial_online" class="form-control" placeholder="0"></div></div></div>
                                    <div class="cheque-box"  id="class_cheque_box"><div class="row"><div class="col-md-4 form-group"><span class="lbl">Cheque Number</span><input type="text" name="class_cheque_number" class="form-control" placeholder="000000"></div><div class="col-md-4 form-group"><span class="lbl">Bank Name</span><input type="text" name="class_cheque_bank" class="form-control" placeholder="Bank name"></div><div class="col-md-4 form-group"><span class="lbl">Cheque Date</span><input type="date" name="class_cheque_date" class="form-control"></div></div></div>
                                </div>

                                {{-- SERVICE --}}
                                <div class="pkg-settle-row" id="service_settle_row" style="display:none;">
                                    <div class="pkg-head">
                                        <div>
                                            <span class="pkg-badge badge-service">Other Services</span>
                                            <span style="margin-left:8px;font-size:12px;color:var(--text-3);">Full Price: ₹<span id="disp_service_full">0</span></span>
                                        </div>
                                    </div>
                                    <div class="settle-fields">
                                        <div><span class="lbl">Settlement Amount</span><input type="number" name="service_settlement_amount" id="service_settlement_amount" class="form-control" placeholder="0" onchange="renewRecalc()" onkeyup="renewRecalc()"></div>
                                        <div>
                                            <span class="lbl">Payment Method</span>
                                            <select name="service_payment_method" id="service_payment_method" class="form-control" onchange="renewToggleSub('service')">
                                                <option value="">— Select —</option>
                                                <option value="cash">💵 Cash</option>
                                                <option value="online">📱 Online / UPI</option>
                                                <option value="partial">🔀 Partial (Cash + UPI)</option>
                                                <option value="cheque">🏦 Cheque</option>
                                            </select>
                                        </div>
                                        <div><span class="lbl">Deposit Amount</span><input type="number" name="service_deposit_amount" id="service_deposit_amount" class="form-control" placeholder="0"></div>
                                    </div>
                                    <div class="detail-box"  id="service_tx_box"><div class="row"><div class="col-md-6 form-group"><span class="lbl">Transaction ID</span><input type="text" name="service_transaction_id" class="form-control" placeholder="UTR / Ref No."></div><div class="col-md-6 form-group"><span class="lbl">Transaction Detail</span><input type="text" name="service_transaction_detail" class="form-control" placeholder="Bank / App name"></div></div></div>
                                    <div class="partial-box" id="service_partial_box"><div class="row"><div class="col-md-6 form-group"><span class="lbl">Cash Amount</span><input type="number" name="service_partial_cash" class="form-control" placeholder="0"></div><div class="col-md-6 form-group"><span class="lbl">Online Amount</span><input type="number" name="service_partial_online" class="form-control" placeholder="0"></div></div></div>
                                    <div class="cheque-box"  id="service_cheque_box"><div class="row"><div class="col-md-4 form-group"><span class="lbl">Cheque Number</span><input type="text" name="service_cheque_number" class="form-control" placeholder="000000"></div><div class="col-md-4 form-group"><span class="lbl">Bank Name</span><input type="text" name="service_cheque_bank" class="form-control" placeholder="Bank name"></div><div class="col-md-4 form-group"><span class="lbl">Cheque Date</span><input type="date" name="service_cheque_date" class="form-control"></div></div></div>
                                </div>

                                <div id="no_package_msg" style="display:none;text-align:center;padding:20px;color:var(--text-3);font-size:13px;font-weight:600;">
                                    ⚠ No package selected yet. Please go back and select at least one package.
                                </div>
                            </div>
                        </div>

                        {{-- ── GST ── --}}
                        <div class="sec sec-red">
                            <div class="sec-head"><div class="sec-icon">🧾</div><h5 class="sec-title">GST Details — Optional</h5></div>
                            <div class="sec-body">
                                <div class="gst-toggle-row">
                                    <input type="checkbox" name="is_gst" id="is_gst" onclick="renewToggleGst()" style="width:16px;height:16px;">
                                    <label for="is_gst">Add GST to this renewal</label>
                                </div>
                                <div class="gst_detail_box">
                                    <div class="row">
                                        <div class="col-md-3 form-group"><span class="lbl">CGST %</span><input type="text" name="cgst" id="cgst_persent" class="form-control" value="0" placeholder="9" onkeyup="renewGstCalc()"></div>
                                        <div class="col-md-3 form-group"><span class="lbl">SGST %</span><input type="text" name="sgst" id="sgst_persent" class="form-control" value="0" placeholder="9" onkeyup="renewGstCalc()"></div>
                                        <div class="col-md-3 form-group"><span class="lbl">Company Name</span><input type="text" name="company_name" class="form-control" placeholder="Company name"></div>
                                        <div class="col-md-3 form-group"><span class="lbl">GST Number</span><input type="text" name="gst_number" class="form-control" placeholder="27AAPFU0939F1ZV"></div>
                                        <div class="col-md-6 form-group"><span class="lbl">Details</span><input type="text" name="details" class="form-control" placeholder="Billing details"></div>
                                        <div class="col-md-6 form-group"><span class="lbl">Address</span><input type="text" name="address" class="form-control" placeholder="Billing address"></div>
                                    </div>
                                    <div style="background:var(--amber-lt);border:1px solid #fde68a;border-radius:var(--radius-xs);padding:10px 14px;font-size:12px;font-weight:700;color:var(--amber);">
                                        📊 GST: ₹<span id="gst_amount_disp">0</span> &nbsp;|&nbsp; Grand Total with GST: ₹<span id="gst_grand_disp">0</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ── SUBMIT ── --}}
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <button type="button" class="btn btn-sm btn-primary" onclick="renewBackToPackage()">
                                ← Back to Packages
                            </button>
                            <button type="submit" class="btn-renew">
                                🔄 Confirm Renewal
                            </button>
                        </div>

                    </div>{{-- end .paymentInfo --}}

                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
/* ================================================================
   RENEW NOW — JavaScript
   Mirrors form.blade pattern exactly:
   - renewGetTrainer() → AJAX /get-trainer-according-gym
   - renewGetPackage() → AJAX /get-package-according-gym
   - All category packages populated via categorized_packages response
   Posts to: /renew-now-api
================================================================ */

// ── SAAS GYM CONFIG (passed from Blade) ──────────────────────────
var CURRENT_MEMBER_GYM_ID = '{{ $subscription_detail->user->gym_id ?? "" }}';
var CURRENT_PACKAGE_ID    = '{{ $subscription_detail->package_id ?? "" }}';

// ── Date helpers ─────────────────────────────────────────────────
function renewConvertToYMD(d) {
    return d.getFullYear() + '-' +
           String(d.getMonth()+1).padStart(2,'0') + '-' +
           String(d.getDate()).padStart(2,'0');
}

function renewExtractMonths(val) {
    if (!val) return 0;
    var m = String(val).match(/\d+/);
    return m ? parseInt(m[0],10) : 0;
}

// ── Normalise ─────────────────────────────────────────────────────
function rn(v) { var f = parseFloat(v); return isNaN(f) ? 0 : f; }

// ══════════════════════════════════════════════════════════════════
//  AJAX: Fetch trainers for selected gym  (same as form.blade)
// ══════════════════════════════════════════════════════════════════
function renewGetTrainer() {
    var gym_id = $('#gym_id').val();
    if (!gym_id) return;

    $.ajax({
        url: '{{ url("/get-trainer-according-gym") }}?gym_id=' + gym_id,
        type: 'GET',
        dataType: 'JSON',
        success: function(res) {
            var html = '<option value="">Select Trainer</option>';
            $.each(res.data, function(key, value) {
                html += '<option value="' + value.id + '">' + value.first_name + '</option>';
            });
            $('#trainer_id').html(html);

            // Fetch packages for this gym too
            renewGetPackage(gym_id);
        },
        error: function() {
            $('#trainer_id').html('<option value="">Error loading trainers</option>');
        }
    });
}

// ══════════════════════════════════════════════════════════════════
//  AJAX: Fetch packages for selected gym  (same as form.blade)
// ══════════════════════════════════════════════════════════════════
function renewGetPackage(gym_id) {
    $.ajax({
        url: '{{ url("/get-package-according-gym") }}?gym_id=' + gym_id,
        type: 'GET',
        dataType: 'JSON',
        success: function(resp) {
            // ── Main package ──
            var mainHtml = '<option value="">Select Package</option>';
            $.each(resp.data, function(key, pkg) {
                var sel = String(pkg.id) === String(CURRENT_PACKAGE_ID) ? ' selected' : '';
                mainHtml += '<option value="' + pkg.id + '"'
                          + ' data-month="' + pkg.duration + '"'
                          + ' data-price="' + pkg.price + '"'
                          + sel + '>'
                          + pkg.name + ' (' + pkg.duration + ' Month' + (pkg.duration > 1 ? 's' : '') + ') — ₹' + pkg.price
                          + '</option>';
            });
            $('#package_id').html(mainHtml).trigger('change');

            // ── Categorised packages (PT / class / other) ──
            var cat = resp.categorized_packages || {};
            renewPopulateCat('#pt_package',         cat.pt    || [], 'Select PT Package');
            renewPopulateCat('#extra_class_type',   cat.extra || [], 'Select Class Package');
            renewPopulateCat('#other_service_type', cat.other || [], 'Select Service Package');

            renewRefreshTotals();
        },
        error: function() {
            $('#package_id').html('<option value="">Error loading packages</option>');
        }
    });
}

// ── Populate a category <select> ──────────────────────────────────
function renewPopulateCat(selectId, packages, placeholder) {
    var html = '<option value="">' + placeholder + '</option>';
    $.each(packages, function(i, pkg) {
        html += '<option value="' + pkg.id + '"'
              + ' data-duration="' + pkg.duration + '"'
              + ' data-price="'    + pkg.price    + '">'
              + pkg.name + ' (' + pkg.duration + ') — ₹' + pkg.price
              + '</option>';
    });
    $(selectId).html(html).trigger('change');
}

// ── Main package expiry ───────────────────────────────────────────
function renewUpdatePackageExpiry() {
    var sel    = $('.package_id').find(':selected');
    var months = parseInt(sel.data('month') || 0);
    var price  = parseFloat(sel.data('price') || 0);
    var date   = $('#subscription_start_date').val();

    if (months && date) {
        var d = new Date(date);
        d.setMonth(d.getMonth() + months);
        $('#subscription_end_date').val(renewConvertToYMD(d));
    }

    $('#pkg_amount_display').text(price);
    $('#disp_main_full').text(price);

    if (price > 0) {
        $('#main_pkg_price').text(price);
        $('#main_price_pill').css('display','inline-flex');
    } else {
        $('#main_price_pill').hide();
    }

    renewRefreshTotals();
}

// ── Category end-date calc ────────────────────────────────────────
function renewCatEndDate(selId, startId, endId) {
    var months = renewExtractMonths($(selId).find(':selected').data('duration'));
    var start  = $(startId).val();
    if (!months || !start) return;
    var d = new Date(start);
    if (isNaN(d.getTime())) return;
    d.setMonth(d.getMonth() + months);
    $(endId).val(renewConvertToYMD(d));
}

// ── Category amount + price pill ─────────────────────────────────
function renewCatAmount(selId, hiddenId, pillId, pillSpanId) {
    var price = parseFloat($(selId).find(':selected').data('price') || 0);
    $(hiddenId).val(price);
    if (price > 0) {
        $('#' + pillSpanId).text(price);
        $('#' + pillId).css('display','inline-flex');
    } else {
        $('#' + pillId).hide();
    }
}

// ── Settlement rows show/hide + fill defaults ─────────────────────
function toggleSettleRow(rowId, dispId, amount, settleId, depositId) {
    if (amount > 0) {
        $('#' + rowId).show();
        $('#' + dispId).text(amount);
        if (!rn($('#' + settleId).val())) { $('#' + settleId).val(amount); }
        if (!rn($('#' + depositId).val())) { $('#' + depositId).val(amount); }
    } else {
        $('#' + rowId).hide();
        $('#' + settleId).val(0);
        $('#' + depositId).val(0);
    }
}

// ── Refresh all totals ────────────────────────────────────────────
function renewRefreshTotals() {
    var mainAmt    = rn($('.package_id').find(':selected').data('price'));
    var ptAmt      = rn($('#pt_amount').val());
    var classAmt   = rn($('#extra_class_amount').val());
    var serviceAmt = rn($('#other_service_amount').val());
    var total      = mainAmt + ptAmt + classAmt + serviceAmt;

    $('#total_package_amount').text(total);

    toggleSettleRow('main_settle_row',    'disp_main_full',    mainAmt,    'main_settlement_amount',    'main_deposit_amount');
    toggleSettleRow('pt_settle_row',      'disp_pt_full',      ptAmt,      'pt_settlement_amount',      'pt_deposit_amount');
    toggleSettleRow('class_settle_row',   'disp_class_full',   classAmt,   'class_settlement_amount',   'class_deposit_amount');
    toggleSettleRow('service_settle_row', 'disp_service_full', serviceAmt, 'service_settlement_amount', 'service_deposit_amount');

    $('#no_package_msg').toggle(total === 0);

    renewRecalc();
}

// ── Recalculate settled + balance ─────────────────────────────────
function renewRecalc() {
    var mS = rn($('#main_settlement_amount').val());
    var pS = rn($('#pt_settlement_amount').val());
    var cS = rn($('#class_settlement_amount').val());
    var sS = rn($('#service_settlement_amount').val());
    var totalSettle = mS + pS + cS + sS;

    var totalFull = rn($('#total_package_amount').text());
    var balance   = totalFull - totalSettle;

    $('#total_settled_amount').text(totalSettle);
    $('#disp_main_settled').text(mS);
    $('#disp_pt_settled').text(pS);
    $('#disp_class_settled').text(cS);
    $('#disp_service_settled').text(sS);

    if (balance > 0)      { $('#balance_due_txt').text('Balance due: ₹' + balance.toFixed(2)); }
    else if (balance < 0) { $('#balance_due_txt').text('⚠ Over-settled by ₹' + Math.abs(balance).toFixed(2)); }
    else                  { $('#balance_due_txt').text('✓ Fully settled'); }

    // Sync legacy hidden fields consumed by renew_now_api
    $('#final_amount').val(totalSettle);
    $('#deposit_amount').val(rn($('#main_deposit_amount').val()));
    $('#payment_method').val($('#main_payment_method').val() || 'cash');
}

// ── Payment method sub-fields ─────────────────────────────────────
function renewToggleSub(prefix) {
    var method = $('#' + prefix + '_payment_method').val();
    $('#' + prefix + '_tx_box').hide();
    $('#' + prefix + '_partial_box').hide();
    $('#' + prefix + '_cheque_box').hide();
    if (method === 'online')  { $('#' + prefix + '_tx_box').show(); }
    if (method === 'partial') { $('#' + prefix + '_tx_box').show(); $('#' + prefix + '_partial_box').show(); }
    if (method === 'cheque')  { $('#' + prefix + '_cheque_box').show(); }
    if (prefix === 'main')    { $('#payment_method').val(method); }
}

// ── GST ──────────────────────────────────────────────────────────
function renewToggleGst() {
    if ($('#is_gst').is(':checked')) {
        $('.gst_detail_box').show();
        $('.gst_detail_box input').attr('required','required');
    } else {
        $('.gst_detail_box').hide();
        $('.gst_detail_box input').removeAttr('required');
        $('#cgst_persent').val(0); $('#sgst_persent').val(0);
        renewGstCalc();
    }
}

function renewGstCalc() {
    var base  = rn($('#final_amount').val());
    var cgst  = rn($('#cgst_persent').val());
    var sgst  = rn($('#sgst_persent').val());
    var gstAmt = base * (cgst + sgst) / 100;
    var grand  = base + gstAmt;
    $('#gst_amount_disp').text(gstAmt.toFixed(2));
    $('#gst_grand_disp').text(grand.toFixed(2));
    $('#deposit_amount').val(grand.toFixed(2));
}

// ── Step navigation ───────────────────────────────────────────────
function renewGoToPayment() {
    var pkg = $('#package_id').val();
    if (!pkg) { alert('Please select a Main Gym Package first.'); return; }
    var start = $('#subscription_start_date').val();
    if (!start) { alert('Please enter a Subscription Start Date.'); return; }
    renewRefreshTotals();
    $('.packageInfo').hide();
    $('.paymentInfo').show();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function renewBackToPackage() {
    $('.paymentInfo').hide();
    $('.packageInfo').show();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// ── INIT ──────────────────────────────────────────────────────────
$(document).ready(function () {

    // Flatpickr (matches form.blade pattern)
    if (typeof flatpickr !== 'undefined') {
        flatpickr('#subscription_start_date', {
            dateFormat: 'Y-m-d', allowInput: true,
            onChange: function() { renewUpdatePackageExpiry(); }
        });
        flatpickr('.datepicker', { dateFormat: 'Y-m-d', allowInput: true });
    } else {
        setTimeout(function () {
            document.querySelectorAll('.datepicker').forEach(function (el) {
                if (el._flatpickr) el._flatpickr.set('minDate', null);
            });
        }, 500);
    }

    // Watch main package change
    $('#package_id').on('change', function () { renewUpdatePackageExpiry(); });

    /*
     * BOOT:
     * Trigger the same gym → trainer → package chain as form.blade.
     * Uses the gym_id pre-selected in the dropdown (or the hidden input
     * for locked single-gym staff) so all dropdowns load on page open.
     */
    renewGetTrainer();
});
</script>

</x-app-layout>