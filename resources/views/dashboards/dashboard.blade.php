<x-app-layout :assets="$assets ?? []">
@push('styles')
<style>
:root {
    --blue:   #1A6BFF;
    --green:  #22C55E;
    --orange: #F97316;
    --red:    #EF4444;
    --purple: #8B5CF6;
    --teal:   #14B8A6;
    --bg:     #F4F7FB;
    --card:   #FFFFFF;
    --border: #E2E8F0;
    --text:   #1E293B;
    --muted:  #64748B;
    --radius: 14px;
    --shadow: 0 2px 10px rgba(30,41,59,.08);
}
body { background: var(--bg) !important; }

/* WELCOME */
.wb { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; margin-bottom:20px; }
.wb-title { font-size:1.4rem; font-weight:800; color:var(--text); margin:0; }
.wb-sub   { font-size:.8rem; color:var(--muted); margin:2px 0 0; }
.wb-date  { background:#fff; border:1px solid var(--border); border-radius:8px; padding:6px 14px; font-size:.78rem; font-weight:600; color:var(--muted); }

/* SECTION LABEL */
.slbl { font-size:.65rem; font-weight:800; letter-spacing:.1em; text-transform:uppercase; color:var(--muted); margin-bottom:10px; }

/* STAT CARD */
.sc {
    background:#fff; border-radius:var(--radius); border:1px solid var(--border);
    box-shadow:var(--shadow); padding:18px 16px;
    display:flex; align-items:center; gap:14px; height:100%;
    transition:transform .18s, box-shadow .18s;
}
.sc:hover { transform:translateY(-2px); box-shadow:0 6px 20px rgba(30,41,59,.12); }
.si {
    width:46px; height:46px; border-radius:12px; flex-shrink:0;
    display:flex; align-items:center; justify-content:center; font-size:1.2rem;
}
.si-blue   { background:rgba(26,107,255,.13);  color:var(--blue); }
.si-green  { background:rgba(34,197,94,.13);   color:var(--green); }
.si-orange { background:rgba(249,115,22,.13);  color:var(--orange); }
.si-red    { background:rgba(239,68,68,.13);   color:var(--red); }
.si-purple { background:rgba(139,92,246,.13);  color:var(--purple); }
.si-teal   { background:rgba(20,184,166,.13);  color:var(--teal); }
.sc-lbl { font-size:.72rem; color:var(--muted); font-weight:600; margin-bottom:3px; }
.sc-val { font-size:1.3rem; font-weight:800; color:var(--text); line-height:1.1; }
.sc-sub { font-size:.68rem; color:var(--muted); margin-top:1px; }

/* PANEL */
.pnl { background:#fff; border-radius:var(--radius); border:1px solid var(--border); box-shadow:var(--shadow); height:100%; display:flex; flex-direction:column; }
.pnl-hd { display:flex; align-items:center; justify-content:space-between; padding:13px 16px; border-bottom:1px solid var(--border); flex-shrink:0; }
.pnl-title { font-size:.85rem; font-weight:800; color:var(--text); }
.pnl-sub   { font-size:.68rem; color:var(--muted); margin-top:1px; }
.pnl-bd    { padding:12px 16px; flex:1; overflow:hidden; }

/* SEARCH */
.srch { position:relative; margin-bottom:10px; }
.srch input {
    width:100%; border:1px solid var(--border); border-radius:7px;
    padding:7px 10px 7px 30px; font-size:.78rem; color:var(--text);
    outline:none; background:#F8FAFC;
}
.srch input:focus { border-color:var(--blue); }
.srch i { position:absolute; left:9px; top:50%; transform:translateY(-50%); color:var(--muted); font-size:.75rem; }

/* TABLE */
.gt { width:100%; border-collapse:collapse; font-size:.76rem; }
.gt thead th {
    background:#F8FAFC; color:var(--muted); font-weight:700; font-size:.64rem;
    text-transform:uppercase; letter-spacing:.05em;
    padding:7px 8px; border-bottom:1px solid var(--border); text-align:left; white-space:nowrap;
}
.gt tbody td { padding:8px 8px; border-bottom:1px solid #F1F5F9; color:var(--text); vertical-align:middle; }
.gt tbody tr:last-child td { border-bottom:none; }
.gt tbody tr:hover td { background:#F8FAFC; }
.due { color:var(--red); font-weight:700; }

/* AVATAR */
.av {
    width:26px; height:26px; border-radius:50%;
    background:linear-gradient(135deg,var(--blue),var(--purple));
    color:#fff; font-size:.58rem; font-weight:800;
    display:inline-flex; align-items:center; justify-content:center;
    flex-shrink:0; margin-right:5px;
}
.cln { display:flex; align-items:center; }

/* SCROLLABLE */
.scrl { overflow-y:auto; }
.scrl::-webkit-scrollbar { width:3px; }
.scrl::-webkit-scrollbar-thumb { background:var(--border); border-radius:3px; }

/* DONUT */
.donut-wrap { display:flex; flex-direction:column; align-items:center; }
.donut-rel  { position:relative; width:150px; height:150px; flex-shrink:0; }
.donut-ctr  { position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); text-align:center; }
.donut-ctr-lbl { font-size:.6rem; color:var(--muted); font-weight:600; }
.donut-ctr-val { font-size:1.4rem; font-weight:800; color:var(--text); line-height:1; }
.d-row { display:flex; gap:12px; margin-top:12px; justify-content:center; flex-wrap:wrap; }
.d-item { text-align:center; }
.d-val  { font-size:1rem; font-weight:800; }
.d-lbl  { font-size:.63rem; color:var(--muted); font-weight:600; }
.d-div  { width:1px; background:var(--border); margin:3px 0; }

/* EXPIRY MINI */
.exp-mini { display:flex; border-bottom:1px solid var(--border); margin-bottom:10px; }
.exp-mini-item { flex:1; text-align:center; padding:8px 2px; }
.exp-mini-val  { font-size:1.1rem; font-weight:800; color:var(--text); }
.exp-mini-lbl  { font-size:.62rem; color:var(--muted); font-weight:600; }
.exp-mini-div  { width:1px; background:var(--border); margin:5px 0; }

/* EXPIRY ROWS */
.exp-row { display:flex; align-items:center; justify-content:space-between; padding:7px 0; border-bottom:1px solid #F1F5F9; }
.exp-row:last-child { border-bottom:none; }
.exp-name { font-size:.78rem; font-weight:600; color:var(--text); }

/* BADGES */
.bp { font-size:.62rem; font-weight:700; border-radius:20px; padding:2px 9px; display:inline-block; white-space:nowrap; }
.bp-red    { background:rgba(239,68,68,.12);   color:var(--red); }
.bp-orange { background:rgba(249,115,22,.12);  color:var(--orange); }
.bp-muted  { background:rgba(100,116,139,.12); color:var(--muted); }

/* ACTIVITY */
.act-list { list-style:none; margin:0; padding:0; }
.act-item { display:flex; align-items:flex-start; gap:8px; padding:8px 0; border-bottom:1px solid #F1F5F9; }
.act-item:last-child { border-bottom:none; }
.act-dot  { width:26px; height:26px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:.6rem; flex-shrink:0; }
.act-bold { display:block; font-weight:700; font-size:.77rem; color:var(--text); }
.act-mute { font-size:.68rem; color:var(--muted); }

/* QUICK ACTIONS */
.qa-grid { display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:10px; }
.qa-btn {
    display:flex; align-items:center; justify-content:center; gap:6px;
    border-radius:9px; padding:11px 6px; font-size:.76rem; font-weight:700;
    border:none; cursor:pointer; text-decoration:none; transition:filter .15s, transform .15s;
}
.qa-btn:hover { filter:brightness(1.1); transform:translateY(-1px); text-decoration:none; }
.qa-blue   { background:var(--blue);   color:#fff; }
.qa-green  { background:var(--green);  color:#fff; }
.qa-orange { background:var(--orange); color:#fff; }
.qa-purple { background:var(--purple); color:#fff; }

/* CLIENT REPORT */
.rpt { background:#fff; border-radius:var(--radius); border:1px solid var(--border); box-shadow:var(--shadow); }
.sb { font-size:.63rem; font-weight:700; border-radius:20px; padding:2px 9px; white-space:nowrap; }
.sb-active  { background:rgba(34,197,94,.12);   color:var(--green); }
.sb-expired { background:rgba(239,68,68,.12);   color:var(--red); }
.sb-pending { background:rgba(249,115,22,.12);  color:var(--orange); }
</style>
@endpush

<div class="container-fluid" style="padding:20px 24px 40px;">

{{-- WELCOME --}}
<div class="wb">
    <div>
        <p class="wb-title">Welcome, {{ $auth_user->display_name ?? $auth_user->first_name ?? 'Admin' }} 👋</p>
        <p class="wb-sub">Gym Management Software</p>
    </div>
    <div class="wb-date"><i class="fas fa-calendar-alt me-1"></i>{{ now()->format('F d, Y') }}</div>
</div>

{{-- TOP STAT CARDS --}}
<p class="slbl">Top Summary Cards</p>
<div class="row g-3 mb-3">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="sc">
            <div class="si si-blue"><i class="fas fa-rupee-sign"></i></div>
            <div>
                <div class="sc-lbl">Today's Collection</div>
                <div class="sc-val">₹{{ number_format($data['dashboard']['today_revenue'] ?? 0) }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="sc">
            <div class="si si-green"><i class="fas fa-rupee-sign"></i></div>
            <div>
                <div class="sc-lbl">Monthly Collection</div>
                <div class="sc-val">₹{{ number_format($data['dashboard']['monthly_revenue'] ?? 0) }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="sc">
            <div class="si si-orange"><i class="fas fa-users"></i></div>
            <div>
                <div class="sc-lbl">Active Members</div>
                <div class="sc-val">{{ number_format($data['dashboard']['active_membership'] ?? 0) }}</div>
                <div class="sc-sub">Members</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="sc">
            <div class="si si-red"><i class="fas fa-exclamation-triangle"></i></div>
            <div>
                <div class="sc-lbl">Pending Payments</div>
                <div class="sc-val">₹{{ number_format($data['dashboard']['pending_payments'] ?? 0) }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="sc">
            <div class="si si-purple"><i class="fas fa-user-plus"></i></div>
            <div>
                <div class="sc-lbl">Total Members</div>
                <div class="sc-val">{{ number_format($data['dashboard']['total_members'] ?? 0) }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="sc">
            <div class="si si-teal"><i class="fas fa-calendar-times"></i></div>
            <div>
                <div class="sc-lbl">Upcoming Expiry</div>
                <div class="sc-val">{{ $data['dashboard']['upcoming_expiry'] ?? 0 }}</div>
                <div class="sc-sub">Next 5 Days</div>
            </div>
        </div>
    </div>
</div>

{{-- 4 MAIN PANELS --}}
<div class="row g-3 mb-3" style="align-items:stretch;">

    {{-- 1. PENDING CLIENTS --}}
    <div class="col-lg-3 col-md-6">
        <div class="pnl">
            <div class="pnl-hd">
                <div>
                    <div class="pnl-title">Pending Clients</div>
                    <div class="pnl-sub">Table</div>
                </div>
                <i class="fas fa-table" style="color:var(--muted);font-size:.8rem;"></i>
            </div>
            <div class="pnl-bd">
                <div class="srch">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search client..." oninput="filterPending(this.value)">
                </div>
                <div class="scrl" style="max-height:320px;">
                    <table class="gt">
                        <thead>
                            <tr>
                                <th>Client Name</th>
                                <th>Phone</th>
                                <th>Due Amt</th>
                            </tr>
                        </thead>
                        <tbody id="pendingBody">
                            @forelse($data['pending_clients'] ?? [] as $client)
                            <tr class="pc-row" data-name="{{ strtolower(($client->user->first_name ?? '').' '.($client->user->last_name ?? '')) }}">
                                <td>
                                    <div class="cln">
                                        <span class="av">{{ strtoupper(substr($client->user->first_name ?? 'U',0,1)) }}{{ strtoupper(substr($client->user->last_name ?? '',0,1)) }}</span>
                                        <span style="font-weight:600;">{{ $client->user->first_name ?? '-' }} {{ $client->user->last_name ?? '' }}</span>
                                    </div>
                                </td>
                                <td style="color:var(--muted);">{{ $client->user->phone_number ?? '-' }}</td>
                                <td class="due">₹{{ number_format($client->remaining_amount ?? 0) }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" style="text-align:center;color:var(--muted);padding:20px;font-size:.78rem;">No pending clients 🎉</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. MEMBERSHIP STATUS --}}
    <div class="col-lg-3 col-md-6">
        <div class="pnl">
            <div class="pnl-hd">
                <div>
                    <div class="pnl-title">Membership Status</div>
                    <div class="pnl-sub">Doughnut Chart and Stats</div>
                </div>
                <i class="fas fa-chart-pie" style="color:var(--muted);font-size:.8rem;"></i>
            </div>
            <div class="pnl-bd">
                <div class="donut-wrap">
                    <div class="donut-rel">
                        <canvas id="memDonut" width="150" height="150"></canvas>
                        <div class="donut-ctr">
                            <div class="donut-ctr-lbl">Total Members</div>
                            <div class="donut-ctr-val">{{ ($data['dashboard']['active_membership'] ?? 0) + ($data['dashboard']['expired_membership'] ?? 0) + ($data['dashboard']['new_this_month'] ?? 0) }}</div>
                        </div>
                    </div>
                    <div class="d-row">
                        <div class="d-item">
                            <div class="d-val" style="color:var(--green);">{{ $data['dashboard']['active_membership'] ?? 0 }}</div>
                            <div class="d-lbl">Active</div>
                        </div>
                        <div class="d-div"></div>
                        <div class="d-item">
                            <div class="d-val" style="color:var(--red);">{{ $data['dashboard']['expired_membership'] ?? 0 }}</div>
                            <div class="d-lbl">Expired</div>
                        </div>
                        <div class="d-div"></div>
                        <div class="d-item">
                            <div class="d-val" style="color:var(--blue);">{{ $data['dashboard']['new_this_month'] ?? 0 }}</div>
                            <div class="d-lbl">New</div>
                        </div>
                    </div>
                    <div class="d-row" style="gap:10px;margin-top:8px;">
                        <div class="d-item">
                            <div class="d-val" style="font-size:.9rem;">{{ $data['dashboard']['expiring_today'] ?? 0 }}</div>
                            <div class="d-lbl">Members</div>
                        </div>
                        <div class="d-div"></div>
                        <div class="d-item">
                            <div class="d-val" style="font-size:.9rem;">{{ $data['dashboard']['expiring_week'] ?? 0 }}</div>
                            <div class="d-lbl">This Week</div>
                        </div>
                        <div class="d-div"></div>
                        <div class="d-item">
                            <div class="d-val" style="font-size:.9rem;">{{ $data['dashboard']['expiring_month'] ?? 0 }}</div>
                            <div class="d-lbl">This Month</div>
                        </div>
                        <div class="d-div"></div>
                        <div class="d-item">
                            <div class="d-val" style="font-size:.9rem;">{{ $data['dashboard']['expiring_today'] ?? 0 }}</div>
                            <div class="d-lbl">Today</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. EXPIRY ALERT --}}
    <div class="col-lg-3 col-md-6">
        <div class="pnl">
            <div class="pnl-hd">
                <div>
                    <div class="pnl-title">Expiry Alert</div>
                    <div class="pnl-sub">List</div>
                </div>
                <i class="fas fa-list" style="color:var(--muted);font-size:.8rem;"></i>
            </div>
            <div class="pnl-bd">
                <div class="exp-mini">
                    <div class="exp-mini-item">
                        <div class="exp-mini-val">{{ $data['dashboard']['expiring_today'] ?? 0 }}</div>
                        <div class="exp-mini-lbl">Today</div>
                    </div>
                    <div class="exp-mini-div"></div>
                    <div class="exp-mini-item">
                        <div class="exp-mini-val">{{ $data['dashboard']['expiring_week'] ?? 0 }}</div>
                        <div class="exp-mini-lbl">This Week</div>
                    </div>
                    <div class="exp-mini-div"></div>
                    <div class="exp-mini-item">
                        <div class="exp-mini-val">{{ $data['dashboard']['expiring_month'] ?? 0 }}</div>
                        <div class="exp-mini-lbl">This Month</div>
                    </div>
                </div>
                <p style="font-size:.62rem;font-weight:800;color:var(--muted);text-transform:uppercase;letter-spacing:.08em;margin-bottom:6px;">Members Expiring</p>
                <div class="scrl" style="max-height:260px;">
                    @forelse($data['expiring_members'] ?? [] as $exp)
                    @php
                        $dl = now()->diffInDays($exp->subscription_end_date, false);
                        $bc = $dl <= 0 ? 'bp-red' : ($dl <= 3 ? 'bp-orange' : 'bp-muted');
                        $bt = $dl <= 0 ? 'Today' : 'Expiry Date';
                    @endphp
                    <div class="exp-row">
                        <span class="exp-name">{{ $exp->user->first_name ?? '-' }} {{ $exp->user->last_name ?? '' }}</span>
                        <span class="bp {{ $bc }}">{{ $bt }}</span>
                    </div>
                    @empty
                    <div style="text-align:center;color:var(--muted);padding:20px 0;font-size:.78rem;">No upcoming expiries 🎉</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- 4. RECENT ACTIVITY + QUICK ACTIONS --}}
    <div class="col-lg-3 col-md-6">
        <div class="d-flex flex-column gap-3" style="height:100%;">

            {{-- Recent Activity --}}
            <div class="pnl" style="flex:1;">
                <div class="pnl-hd">
                    <div>
                        <div class="pnl-title">Recent Activity</div>
                        <div class="pnl-sub">Activity Feed</div>
                    </div>
                    <i class="fas fa-bell" style="color:var(--muted);font-size:.8rem;"></i>
                </div>
                <div class="pnl-bd">
                    <ul class="act-list">
                        @forelse($data['recent_payments'] ?? [] as $txn)
                        <li class="act-item">
                            <div class="act-dot si-blue"><i class="fas fa-rupee-sign"></i></div>
                            <div>
                                <span class="act-bold">{{ $txn->user->first_name ?? 'Unknown' }} — ₹{{ number_format($txn->amount ?? 0) }}</span>
                                <span class="act-mute">Payment · {{ $txn->created_at->diffForHumans() }}</span>
                            </div>
                        </li>
                        @empty
                        @endforelse
                        @forelse($data['recent_registrations'] ?? [] as $reg)
                        <li class="act-item">
                            <div class="act-dot si-green"><i class="fas fa-user-plus"></i></div>
                            <div>
                                <span class="act-bold">New Registrations</span>
                                <span class="act-mute">{{ $reg->first_name ?? '' }} {{ $reg->last_name ?? '' }} · {{ $reg->created_at->diffForHumans() }}</span>
                            </div>
                        </li>
                        @empty
                        @endforelse
                        @forelse($data['recent_renewals'] ?? [] as $ren)
                        <li class="act-item">
                            <div class="act-dot si-orange"><i class="fas fa-sync-alt"></i></div>
                            <div>
                                <span class="act-bold">Renewals</span>
                                <span class="act-mute">{{ $ren->user->first_name ?? '' }} · {{ $ren->created_at->diffForHumans() }}</span>
                            </div>
                        </li>
                        @empty
                        @endforelse
                    </ul>
                </div>
            </div>

            {{-- Quick Actions --}}
            <div class="pnl">
                <div class="pnl-hd">
                    <div>
                        <div class="pnl-title">Quick Actions</div>
                        <div class="pnl-sub">Buttons</div>
                    </div>
                    <i class="fas fa-cog" style="color:var(--muted);font-size:.8rem;"></i>
                </div>
                <div class="pnl-bd">
                    <div class="qa-grid">
                        @if($auth_user->can('user-create') || $auth_user->can('member-create'))
                        <a href="{{ route('users.create') }}" class="qa-btn qa-blue">
                            <i class="fas fa-user-plus"></i> Add Member
                        </a>
                        @endif
                        @if($auth_user->can('subscription-create'))
                        <a href="{{ route('subscriptions.create') }}" class="qa-btn qa-green">
                            <i class="fas fa-rupee-sign"></i> Add Payment
                        </a>
                        @endif
                        @if($auth_user->can('subscription-list'))
                        <a href="{{ route('subscriptions.index') }}" class="qa-btn qa-orange">
                            <i class="fas fa-redo"></i> Renew Membership
                        </a>
                        @endif
                        @if($auth_user->can('user-list'))
                        <a href="{{ route('users.index') }}" class="qa-btn qa-purple">
                            <i class="fas fa-phone"></i> Contact Client
                        </a>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

{{-- CLIENT REPORT --}}
<p class="slbl">Client Report</p>
<div class="rpt mb-4">
    <div class="pnl-hd" style="flex-wrap:wrap;gap:10px;">
        <div>
            <div class="pnl-title">Client View Report</div>
            <div class="pnl-sub">All member subscriptions with payment status</div>
        </div>
        <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
            <select onchange="filterReport(this.value)"
                style="border:1px solid var(--border);border-radius:7px;padding:5px 10px;font-size:.76rem;color:var(--text);outline:none;">
                <option value="all">All Status</option>
                <option value="active">Active</option>
                <option value="expired">Expired</option>
                <option value="pending">Pending</option>
            </select>
            @if($auth_user->can('subscription-list'))
            <a href="{{ route('subscriptions.index') }}"
               style="background:var(--blue);color:#fff;border-radius:7px;padding:5px 14px;font-size:.76rem;font-weight:700;text-decoration:none;">
                <i class="fas fa-external-link-alt me-1"></i> Full Report
            </a>
            @endif
        </div>
    </div>
    <div style="overflow-x:auto;">
        <table class="gt">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Client</th>
                    <th>Phone</th>
                    <th>Package</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Amount</th>
                    <th>Remaining</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data['client_report'] ?? [] as $i => $sub)
                @php
                    $sc = 'sb-active'; $st = 'Active';
                    if(($sub->remaining_amount ?? 0) > 0 && $sub->status === 'active') { $sc='sb-pending'; $st='Pending'; }
                    elseif($sub->status !== 'active' || ($sub->subscription_end_date && $sub->subscription_end_date < now())) { $sc='sb-expired'; $st='Expired'; }
                @endphp
                <tr class="rpt-row" data-status="{{ strtolower($st) }}">
                    <td style="color:var(--muted);font-size:.7rem;">{{ $i+1 }}</td>
                    <td>
                        <div class="cln">
                            <span class="av">{{ strtoupper(substr($sub->user->first_name ?? 'U',0,1)) }}</span>
                            <span style="font-weight:600;">{{ $sub->user->first_name ?? '-' }} {{ $sub->user->last_name ?? '' }}</span>
                        </div>
                    </td>
                    <td style="color:var(--muted);">{{ $sub->user->phone_number ?? '-' }}</td>
                    <td style="font-weight:600;">{{ $sub->package->name ?? '-' }}</td>
                    <td>{{ $sub->subscription_start_date ? \Carbon\Carbon::parse($sub->subscription_start_date)->format('d/m/Y') : '-' }}</td>
                    <td>{{ $sub->subscription_end_date  ? \Carbon\Carbon::parse($sub->subscription_end_date)->format('d/m/Y')  : '-' }}</td>
                    <td style="font-weight:700;">₹{{ number_format($sub->grand_total ?? 0) }}</td>
                    <td class="{{ ($sub->remaining_amount ?? 0) > 0 ? 'due' : '' }}">₹{{ number_format($sub->remaining_amount ?? 0) }}</td>
                    <td><span class="sb {{ $sc }}">{{ $st }}</span></td>
                </tr>
                @empty
                <tr><td colspan="9" style="text-align:center;color:var(--muted);padding:24px;">No data available</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</div>

@push('scripts')
<script src="[cdn.jsdelivr.net](https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js)"></script>
<script>
(function(){
    const ctx = document.getElementById('memDonut');
    if(!ctx) return;
    new Chart(ctx,{
        type:'doughnut',
        data:{
            labels:['Active','Expired','New'],
            datasets:[{
                data:[
                    {{ max($data['dashboard']['active_membership'] ?? 0, 1) }},
                    {{ $data['dashboard']['expired_membership'] ?? 0 }},
                    {{ $data['dashboard']['new_this_month'] ?? 0 }}
                ],
                backgroundColor:['#22C55E','#EF4444','#1A6BFF'],
                borderWidth:3, borderColor:'#fff', hoverOffset:5
            }]
        },
        options:{
            cutout:'68%',
            plugins:{ legend:{display:false}, tooltip:{enabled:true} },
            animation:{ animateRotate:true, duration:800 }
        }
    });
})();

function filterPending(val){
    const q = val.toLowerCase();
    document.querySelectorAll('.pc-row').forEach(r=>{
        r.style.display = r.dataset.name.includes(q) ? '' : 'none';
    });
}

function filterReport(val){
    document.querySelectorAll('.rpt-row').forEach(r=>{
        r.style.display = (val==='all' || r.dataset.status===val) ? '' : 'none';
    });
}
</script>
@endpush

</x-app-layout>
