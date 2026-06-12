@push('scripts')
{{ $dataTable->scripts() }}
<script>
    function getAssignList(type = '') {
        let url = "{{ route('get.assigndietlist') }}";
        if (type === 'workout') url = "{{ route('get.assignworkoutlist') }}";
        else if (type === 'post') url = "{{ route('get.assignpostlist') }}";

        $.ajax({
            type: 'get', url: url,
            data: { 'user_id': "{{ $data->id }}" },
            success: function(res) { $('#' + type + '-data').html(res.data); }
        });
    }
    $(document).ready(function() {
        getAssignList('diet');
        getAssignList('workout');
        getAssignList('post');
    });
</script>
@endpush

<x-app-layout :assets="$assets ?? []">
<style>
@import url('[fonts.googleapis.com](https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600&display=swap)');

:root {
    --white:#fff; --bg:#f0f3f8; --card:#fff; --border:#e2e8f0; --border-s:#edf2f7;
    --primary:#2563eb; --primary-dk:#1d4ed8; --primary-lt:#eff6ff; --primary-mid:#dbeafe;
    --green:#16a34a; --green-lt:#dcfce7; --amber:#d97706; --amber-lt:#fef3c7;
    --red:#dc2626; --red-lt:#fee2e2; --purple:#7c3aed; --purple-lt:#ede9fe;
    --teal:#0d9488; --teal-lt:#ccfbf1; --slate:#475569;
    --text:#0f172a; --text-2:#334155; --text-3:#64748b; --text-4:#94a3b8;
    --shadow-sm:0 1px 3px rgba(15,23,42,.07),0 1px 2px rgba(15,23,42,.04);
    --shadow:0 4px 16px rgba(15,23,42,.08);
    --r:14px; --r-sm:10px; --r-xs:6px;
    --font:'Plus Jakarta Sans',sans-serif; --mono:'JetBrains Mono',monospace;
}
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:var(--font);background:var(--bg);color:var(--text);}

.atf-card{background:var(--card);border:1px solid var(--border);border-radius:var(--r);
    box-shadow:var(--shadow-sm);margin-bottom:20px;overflow:hidden;}

/* HERO */
.profile-hero{padding:28px 30px;display:flex;align-items:center;
    justify-content:space-between;gap:24px;flex-wrap:wrap;
    background:var(--white);border-bottom:1px solid var(--border-s);}
.profile-hero-left{display:flex;align-items:center;gap:22px;flex:1;}
.profile-avatar-wrap{position:relative;flex-shrink:0;}
.profile-avatar{width:88px;height:88px;border-radius:50%;object-fit:cover;
    border:3px solid var(--primary-mid);display:block;}
.profile-status-dot{position:absolute;bottom:4px;right:4px;width:14px;height:14px;
    border-radius:50%;border:2px solid var(--white);}
.profile-name{font-size:22px;font-weight:800;color:var(--text);letter-spacing:-.3px;
    margin-bottom:5px;display:flex;align-items:center;gap:10px;flex-wrap:wrap;}
.status-pill{font-size:10px;font-weight:800;letter-spacing:1px;text-transform:uppercase;
    padding:3px 10px;border-radius:50px;display:inline-flex;align-items:center;gap:4px;}
.status-active{background:var(--green-lt);color:var(--green);}
.status-inactive{background:var(--amber-lt);color:var(--amber);}
.status-banned{background:var(--red-lt);color:var(--red);}
.profile-meta{display:flex;flex-wrap:wrap;gap:14px;margin-top:6px;}
.profile-meta-item{display:flex;align-items:center;gap:5px;font-size:13px;
    color:var(--text-3);font-weight:500;}
.profile-meta-item svg{width:14px;height:14px;opacity:.7;flex-shrink:0;}
.profile-hero-actions{display:flex;gap:10px;flex-wrap:wrap;align-items:center;}

/* BUTTONS */
.btn-atf{display:inline-flex;align-items:center;gap:7px;font-family:var(--font);
    font-size:12.5px;font-weight:700;padding:9px 18px;border-radius:var(--r-xs);
    border:none;cursor:pointer;transition:all .18s;text-decoration:none;
    letter-spacing:.2px;white-space:nowrap;}
.btn-atf svg{width:15px;height:15px;flex-shrink:0;}
.btn-primary-atf{background:var(--primary);color:#fff;}
.btn-primary-atf:hover{background:var(--primary-dk);
    box-shadow:0 4px 14px rgba(37,99,235,.35);transform:translateY(-1px);color:#fff;}
.btn-outline-atf{background:var(--white);color:var(--text-2);border:1.5px solid var(--border);}
.btn-outline-atf:hover{border-color:var(--primary);color:var(--primary);background:var(--primary-lt);}
.btn-danger-atf{background:var(--red-lt);color:var(--red);border:1.5px solid #fca5a5;}
.btn-danger-atf:hover{background:var(--red);color:#fff;}
.btn-success-atf{background:var(--green-lt);color:var(--green);border:1.5px solid #86efac;}
.btn-success-atf:hover{background:var(--green);color:#fff;}
.btn-sm-atf{padding:6px 12px;font-size:11.5px;}

/* STATS STRIP */
.stats-strip{display:grid;grid-template-columns:repeat(4,1fr);border-top:1px solid var(--border-s);}
.stat-cell{padding:18px 20px;text-align:center;border-right:1px solid var(--border-s);transition:background .15s;}
.stat-cell:last-child{border-right:none;}
.stat-cell:hover{background:var(--primary-lt);}
.stat-value{font-family:var(--mono);font-size:20px;font-weight:700;color:var(--primary);
    letter-spacing:-.5px;margin-bottom:3px;}
.stat-label{font-size:9px;font-weight:800;letter-spacing:2px;text-transform:uppercase;color:var(--text-4);}

/* TABS */
.atf-tabs{display:flex;gap:0;border-bottom:2px solid var(--border-s);padding:0 4px;background:var(--white);}
.atf-tab{padding:13px 20px;font-size:12.5px;font-weight:700;color:var(--text-3);cursor:pointer;
    border-bottom:2px solid transparent;margin-bottom:-2px;transition:all .15s;
    display:flex;align-items:center;gap:6px;user-select:none;white-space:nowrap;}
.atf-tab:hover{color:var(--primary);}
.atf-tab.active{color:var(--primary);border-bottom-color:var(--primary);}
.tab-pane{display:none;padding:0;}
.tab-pane.active{display:block;}

/* SECTION HEADERS */
.section-hdr{display:flex;align-items:center;justify-content:space-between;
    padding:16px 20px;border-bottom:1px solid var(--border-s);}
.section-title{font-size:13px;font-weight:800;color:var(--text);
    display:flex;align-items:center;gap:8px;}

/* MEMBERSHIP CARD */
.mem-card{margin:16px 20px;border:1px solid var(--border-s);border-radius:var(--r-sm);overflow:hidden;}
.mem-card-header{display:flex;align-items:center;justify-content:space-between;
    padding:14px 18px;background:linear-gradient(135deg,#eff6ff,#dbeafe);}
.mem-card-title{font-size:13px;font-weight:800;color:var(--primary);}
.mem-card-body{padding:16px 18px;display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;}
.mem-detail{display:flex;flex-direction:column;gap:3px;}
.mem-detail-label{font-size:10px;font-weight:800;letter-spacing:1.2px;text-transform:uppercase;color:var(--text-4);}
.mem-detail-value{font-size:13px;font-weight:600;color:var(--text-2);}
.mem-detail-value.mono{font-family:var(--mono);color:var(--primary);}

/* PROGRESS BAR */
.mem-progress-wrap{padding:12px 18px;border-top:1px solid var(--border-s);background:#fafbfc;}
.progress-label{display:flex;justify-content:space-between;font-size:11px;
    font-weight:600;color:var(--text-3);margin-bottom:6px;}
.progress-bar-bg{height:7px;background:var(--border-s);border-radius:50px;overflow:hidden;}
.progress-bar-fill{height:100%;border-radius:50px;background:linear-gradient(90deg,var(--primary),var(--primary-dk));transition:width .4s;}
.progress-bar-fill.expired{background:linear-gradient(90deg,var(--red),#f87171);}
.progress-bar-fill.warning{background:linear-gradient(90deg,var(--amber),#fbbf24);}

/* TABLES */
.data-table-wrap{border:1px solid var(--border-s);border-radius:var(--r-sm);overflow:hidden;margin:16px 20px;}
.data-table{width:100%;border-collapse:collapse;}
.data-table th{font-size:10px;font-weight:800;letter-spacing:1.2px;text-transform:uppercase;
    color:var(--text-3);background:#fafbfc;border-bottom:1px solid var(--border-s);
    padding:9px 14px;text-align:left;}
.data-table td{font-size:12.5px;color:var(--text-2);border-bottom:1px solid var(--border-s);
    padding:11px 14px;vertical-align:middle;}
.data-table tr:last-child td{border-bottom:none;}
.data-table tr:hover td{background:var(--primary-lt);}

/* BADGES */
.badge{display:inline-flex;align-items:center;gap:4px;font-size:11px;font-weight:700;
    padding:3px 10px;border-radius:50px;}
.badge-green{background:var(--green-lt);color:var(--green);}
.badge-red{background:var(--red-lt);color:var(--red);}
.badge-amber{background:var(--amber-lt);color:var(--amber);}
.badge-blue{background:var(--primary-lt);color:var(--primary);}
.badge-purple{background:var(--purple-lt);color:var(--purple);}
.badge-slate{background:var(--border-s);color:var(--slate);}
.badge-teal{background:var(--teal-lt);color:var(--teal);}

.pkg-tag{display:inline-block;font-size:9px;font-weight:800;letter-spacing:1px;
    text-transform:uppercase;padding:2px 7px;border-radius:4px;margin-bottom:3px;}
.tag-main{background:var(--primary-lt);color:var(--primary);}
.tag-pt{background:var(--purple-lt);color:var(--purple);}
.tag-class{background:var(--teal-lt);color:var(--teal);}
.tag-service{background:var(--amber-lt);color:var(--amber);}

.amt{font-family:var(--mono);font-weight:600;}
.pkg-name{font-weight:700;color:var(--text);}
.view-link{display:inline-flex;align-items:center;gap:4px;font-size:12px;
    font-weight:700;color:var(--primary);text-decoration:none;}
.view-link:hover{opacity:.7;}

/* EMPTY STATE */
.empty-state{text-align:center;padding:36px 20px;color:var(--text-4);}
.empty-state .ei{font-size:32px;margin-bottom:8px;}
.empty-state p{font-size:13px;}

/* ASSIGN SECTION */
.assign-section{padding:0;}
.assign-table{width:100%;border-collapse:collapse;}
.assign-table th{font-size:10px;font-weight:800;letter-spacing:1.2px;text-transform:uppercase;
    color:var(--text-3);padding:9px 14px;border-bottom:1px solid var(--border-s);background:#fafbfc;text-align:left;}
.assign-table td{padding:11px 14px;font-size:13px;color:var(--text-2);
    border-bottom:1px solid var(--border-s);vertical-align:middle;}
.assign-table tr:last-child td{border-bottom:none;}
.assign-table tr:hover td{background:var(--primary-lt);}
.assign-table img{width:38px;height:38px;border-radius:var(--r-xs);object-fit:cover;}

/* DATATABLE OVERRIDE */
.dataTables_wrapper{padding:0;}
.dataTables_wrapper .dataTables_filter input{border:1.5px solid var(--border)!important;
    border-radius:var(--r-xs)!important;padding:6px 10px!important;font-family:var(--font)!important;font-size:12.5px!important;}
.dataTables_wrapper .dataTables_length select{border:1.5px solid var(--border)!important;
    border-radius:var(--r-xs)!important;padding:4px 8px!important;font-family:var(--font)!important;}
table.dataTable thead th{font-size:10px!important;font-weight:800!important;letter-spacing:1.2px!important;
    text-transform:uppercase!important;color:var(--text-3)!important;background:#fafbfc!important;
    border-bottom:2px solid var(--border-s)!important;padding:10px 14px!important;}
table.dataTable tbody td{font-size:13px!important;padding:12px 14px!important;color:var(--text-2)!important;
    border-bottom:1px solid var(--border-s)!important;font-family:var(--font)!important;vertical-align:middle!important;}
table.dataTable tbody tr:hover td{background:var(--primary-lt)!important;}
.dataTables_wrapper .dataTables_info,.dataTables_wrapper .dataTables_paginate{padding:12px 16px!important;font-size:12px!important;}
.dataTables_wrapper .paginate_button.current{background:var(--primary)!important;color:#fff!important;
    border-radius:var(--r-xs)!important;border:none!important;}
.dataTables_wrapper .paginate_button:hover{background:var(--primary-lt)!important;color:var(--primary)!important;border:none!important;}

@media(max-width:768px){
    .stats-strip{grid-template-columns:repeat(2,1fr);}
    .profile-hero{flex-direction:column;align-items:flex-start;}
    .profile-hero-actions{width:100%;}
    .mem-card-body{grid-template-columns:1fr 1fr;}
}
@media(max-width:480px){
    .atf-tabs{overflow-x:auto;}
    .mem-card-body{grid-template-columns:1fr;}
}
</style>

<div class="container-fluid" style="max-width:1200px;padding:0 16px;">

{{-- ══════════════════════════════════════
     PROFILE HERO CARD
══════════════════════════════════════ --}}
<div class="atf-card">
    <div class="profile-hero">
        <div class="profile-hero-left">
            <div class="profile-avatar-wrap">
                <img src="{{ getSingleMedia($data, 'profile_image') }}"
                     class="profile-avatar" alt="{{ $data->display_name }}">
                <span class="profile-status-dot"
                      style="background:{{ $data->status==='active' ? 'var(--green)' : ($data->status==='banned' ? 'var(--red)' : 'var(--amber)') }};"></span>
            </div>
            <div>
                <div class="profile-name">
                    {{ $data->display_name }}
                    <span class="status-pill status-{{ $data->status ?? 'active' }}">
                        <span style="width:6px;height:6px;border-radius:50%;background:currentColor;display:inline-block;"></span>
                        {{ ucfirst($data->status ?? 'Active') }}
                    </span>
                </div>
                <div class="profile-meta">
                    <span class="profile-meta-item">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        {{ $data->email }}
                    </span>
                    <span class="profile-meta-item">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 01.12 4.18 2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                        {{ $data->phone_number }}
                    </span>
                    <span class="profile-meta-item">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M20 21a8 8 0 10-16 0"/></svg>
                        {{ ucfirst($data->gender ?? '—') }}
                    </span>
                    @if($data->registration_date)
                    <span class="profile-meta-item">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        Member since {{ \Carbon\Carbon::parse($data->registration_date)->format('d M Y') }}
                    </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="profile-hero-actions">
            {{-- ADD PACKAGE → opens renew-now page --}}
            @if(isset($subscription) && $subscription)
                <a href="{{ route('renew-now', [$subscription->id, $data['id']]) }}"
                   class="btn-atf btn-primary-atf">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Add / Renew Package
                </a>
            @else
                <a href="{{ route('renew-now', [0, $data['id']]) }}"
                   class="btn-atf btn-primary-atf">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Add Package
                </a>
            @endif

            <a href="{{ route('users.edit', $data['id']) }}" class="btn-atf btn-outline-atf">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                Edit Profile
            </a>

            <a href="#" class="btn-atf btn-danger-atf"
               onclick="return confirm('Deactivate this account?')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>
                Deactivate
            </a>
        </div>
    </div>

    {{-- STATS STRIP (gym-relevant, no followers/following) --}}
    <div class="stats-strip">
        @foreach(data_get($data, 'metrics', []) as $metric)
        <div class="stat-cell">
            <div class="stat-value">{{ $metric['value'] }}</div>
            <div class="stat-label">{{ $metric['title'] }}</div>
        </div>
        @endforeach
    </div>
</div>

{{-- ══════════════════════════════════════
     MAIN TABS CARD
══════════════════════════════════════ --}}
<div class="atf-card">
    <div class="atf-tabs" id="profileTabs">
        <div class="atf-tab active" onclick="switchTab('membership',this)">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
            Membership
        </div>
        <div class="atf-tab" onclick="switchTab('payments',this)">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
            Payment History
        </div>
        <div class="atf-tab" onclick="switchTab('extra',this)">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            Extra Packages
        </div>
        <div class="atf-tab" onclick="switchTab('expired',this)">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            Expired
        </div>
        <div class="atf-tab" onclick="switchTab('diet',this)">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8h1a4 4 0 010 8h-1"/><path d="M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg>
            Diet Plan
        </div>
        <div class="atf-tab" onclick="switchTab('workout',this)">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6.5 6.5h11M6.5 17.5h11M12 2v20M3 12h18"/></svg>
            Workouts
        </div>
        <div class="atf-tab" onclick="switchTab('post',this)">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
            Posts
        </div>
    </div>

    {{-- ── TAB: ACTIVE MEMBERSHIP ── --}}
    <div class="tab-pane active" id="tab-membership">

        {{-- Active Membership Card --}}
        @if($activeMembership)
        @php
            $start = \Carbon\Carbon::parse($activeMembership->subscription_start_date);
            $end   = \Carbon\Carbon::parse($activeMembership->subscription_end_date);
            $today = now();
            $totalDays = max($start->diffInDays($end), 1);
            $elapsed   = min($start->diffInDays($today), $totalDays);
            $pct = round(($elapsed / $totalDays) * 100);
            $daysLeft = max($end->diffInDays($today, false), 0);
            $barClass = $daysLeft <= 7 ? 'expired' : ($daysLeft <= 30 ? 'warning' : '');
            $pd = (array)($activeMembership->package_data ?? []);
            $mainLine = $pd['main'] ?? null;
        @endphp

        <div class="section-hdr">
            <div class="section-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                Active Membership
            </div>
            <a href="{{ route('renew-now', [$activeMembership->id, $data->id]) }}"
               class="btn-atf btn-success-atf btn-sm-atf">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 11-2.12-9.36L23 10"/></svg>
                Renew Now
            </a>
        </div>

        <div class="mem-card">
            <div class="mem-card-header">
                <div class="mem-card-title">
                    {{ optional($activeMembership->package)->name ?? ($mainLine['label'] ?? 'Gym Membership') }}
                </div>
                <span class="badge badge-green">
                    <span style="width:6px;height:6px;border-radius:50%;background:currentColor;display:inline-block;"></span>
                    Active
                </span>
            </div>
            <div class="mem-card-body">
                <div class="mem-detail">
                    <div class="mem-detail-label">Start Date</div>
                    <div class="mem-detail-value">{{ $start->format('d M Y') }}</div>
                </div>
                <div class="mem-detail">
                    <div class="mem-detail-label">End Date</div>
                    <div class="mem-detail-value">{{ $end->format('d M Y') }}</div>
                </div>
                <div class="mem-detail">
                    <div class="mem-detail-label">Days Left</div>
                    <div class="mem-detail-value mono" style="{{ $daysLeft<=7?'color:var(--red)':($daysLeft<=30?'color:var(--amber)':'') }}">
                        {{ $daysLeft }} days
                    </div>
                </div>
                <div class="mem-detail">
                    <div class="mem-detail-label">Package Amount</div>
                    <div class="mem-detail-value mono">₹{{ number_format($activeMembership->package_amount ?? 0, 0) }}</div>
                </div>
                <div class="mem-detail">
                    <div class="mem-detail-label">Settlement</div>
                    <div class="mem-detail-value mono">₹{{ number_format($activeMembership->settlement_amount ?? $activeMembership->grand_total ?? 0, 0) }}</div>
                </div>
                <div class="mem-detail">
                    <div class="mem-detail-label">Remaining Due</div>
                    <div class="mem-detail-value mono" style="{{ ($activeMembership->remaining_amount??0)>0?'color:var(--red)':'' }}">
                        ₹{{ number_format($activeMembership->remaining_amount ?? 0, 0) }}
                    </div>
                </div>
                <div class="mem-detail">
                    <div class="mem-detail-label">Payment Method</div>
                    <div class="mem-detail-value">{{ ucfirst($activeMembership->payment_type ?? '—') }}</div>
                </div>
                <div class="mem-detail">
                    <div class="mem-detail-label">Payment Status</div>
                    <div class="mem-detail-value">
                        @php $ps = $activeMembership->payment_status ?? 'pending'; @endphp
                        <span class="badge {{ $ps==='paid'?'badge-green':($ps==='partial'?'badge-amber':'badge-red') }}">
                            {{ ucfirst($ps) }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="mem-progress-wrap">
                <div class="progress-label">
                    <span>{{ $start->format('d M Y') }}</span>
                    <span>{{ $pct }}% elapsed · {{ $daysLeft }} days remaining</span>
                    <span>{{ $end->format('d M Y') }}</span>
                </div>
                <div class="progress-bar-bg">
                    <div class="progress-bar-fill {{ $barClass }}" style="width:{{ $pct }}%;"></div>
                </div>
            </div>
        </div>

        @else
        <div class="empty-state" style="padding:40px;">
            <div class="ei">🏋️</div>
            <p>No active membership found.</p>
            <a href="{{ route('renew-now', [0, $data->id]) }}"
               class="btn-atf btn-primary-atf" style="margin-top:14px;display:inline-flex;">
                + Add Package
            </a>
        </div>
        @endif

        {{-- Full Subscription Log (DataTable) --}}
        <div style="padding:16px 20px;">
            <div style="font-size:11px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;
                        color:var(--text-3);margin-bottom:12px;padding-bottom:8px;border-bottom:1px solid var(--border-s);">
                Full Subscription Log
            </div>
            {{ $dataTable->table(['class'=>'table w-100'],false) }}
        </div>
    </div>

    {{-- ── TAB: PAYMENT HISTORY ── --}}
    <div class="tab-pane" id="tab-payments">
        <div class="section-hdr">
            <div class="section-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
                All Transactions
            </div>
            <span style="font-size:12px;font-weight:700;color:var(--text-3);">
                Total: <span style="color:var(--primary);font-family:var(--mono);">
                    ₹{{ number_format($paymentHistory->sum('amount'), 0) }}
                </span>
            </span>
        </div>

        <div class="data-table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Description</th>
                        <th>Amount</th>
                        <th>Type</th>
                        <th>Transaction ID</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($paymentHistory as $i => $ph)
                    <tr>
                        <td style="color:var(--text-4);font-size:11px;">{{ $i+1 }}</td>
                        <td><div class="pkg-name">{{ $ph->description ?? 'Gym Payment' }}</div></td>
                        <td><span class="amt">₹{{ number_format($ph->amount ?? 0, 0) }}</span></td>
                        <td>
                            @php $pm = strtolower($ph->type ?? 'cash'); @endphp
                            <span class="badge {{ $pm==='cash'?'badge-green':($pm==='online'?'badge-blue':'badge-purple') }}">
                                {{ $pm==='cash'?'💵':($pm==='online'?'📱':'💳') }}
                                {{ ucfirst($ph->type ?? 'Cash') }}
                            </span>
                        </td>
                        <td style="font-family:var(--mono);font-size:11.5px;color:var(--text-3);">
                            {{ $ph->transaction_id ?: '—' }}
                        </td>
                        <td>{{ $ph->created_at ? \Carbon\Carbon::parse($ph->created_at)->format('d M Y, h:i A') : '—' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6">
                        <div class="empty-state"><div class="ei">📋</div><p>No transactions found.</p></div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PT / Class / Service history from package_data --}}
        @if($userHistory->count())
        <div style="padding:0 20px 16px;">
            <div style="font-size:11px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;
                        color:var(--text-3);margin-bottom:10px;">
                Add-On Service Payments
            </div>
            <div class="data-table-wrap" style="margin:0;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Package</th>
                            <th>Start</th>
                            <th>End</th>
                            <th>Method</th>
                            <th>Settlement</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($userHistory as $uh)
                        <tr>
                            <td><span class="badge badge-purple">{{ $uh['group'] }}</span></td>
                            <td><div class="pkg-name">{{ $uh['package_name'] }}</div></td>
                            <td>{{ $uh['start_date'] ? \Carbon\Carbon::parse($uh['start_date'])->format('d M Y') : '—' }}</td>
                            <td>{{ $uh['end_date'] ? \Carbon\Carbon::parse($uh['end_date'])->format('d M Y') : '—' }}</td>
                            <td>{{ ucfirst($uh['payment_method']) }}</td>
                            <td><span class="amt">₹{{ number_format($uh['settlement_amount'], 0) }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>

    {{-- ── TAB: EXTRA PACKAGES ── --}}
    <div class="tab-pane" id="tab-extra">
        <div class="section-hdr">
            <div class="section-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                Extra & Add-On Packages
            </div>
            <a href="{{ route('renew-now', [optional($activeMembership)->id ?? 0, $data->id]) }}"
               class="btn-atf btn-primary-atf btn-sm-atf">
                + Add Package
            </a>
        </div>

        <div class="data-table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Package Name</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Method</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($extraPackages as $ep)
                    @php
                        $isExpired = !empty($ep['end_date']) && \Carbon\Carbon::parse($ep['end_date'])->isPast();
                    @endphp
                    <tr>
                        <td>
                            @php
                                $typeMap = [
                                    'Personal Training (PT)' => ['tag-pt','badge-purple'],
                                    'Extra Classes'          => ['tag-class','badge-teal'],
                                    'Other Services'         => ['tag-service','badge-amber'],
                                ];
                                $tags = $typeMap[$ep['group']] ?? ['tag-main','badge-blue'];
                            @endphp
                            <span class="pkg-tag {{ $tags[0] }}">{{ $ep['group'] }}</span>
                        </td>
                        <td><div class="pkg-name">{{ $ep['package_name'] }}</div></td>
                        <td>{{ $ep['start_date'] ? \Carbon\Carbon::parse($ep['start_date'])->format('d M Y') : '—' }}</td>
                        <td>{{ $ep['end_date'] ? \Carbon\Carbon::parse($ep['end_date'])->format('d M Y') : '—' }}</td>
                        <td>{{ ucfirst($ep['payment_method']) }}</td>
                        <td><span class="amt">₹{{ number_format($ep['settlement_amount'], 0) }}</span></td>
                        <td>
                            <span class="badge {{ $isExpired ? 'badge-slate' : 'badge-green' }}">
                                {{ $isExpired ? 'Expired' : 'Active' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7">
                        <div class="empty-state"><div class="ei">⭐</div><p>No extra packages found.</p></div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ── TAB: EXPIRED MEMBERSHIPS ── --}}
    <div class="tab-pane" id="tab-expired">
        <div class="section-hdr">
            <div class="section-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                Expired Memberships
            </div>
        </div>

        <div class="data-table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Package</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Expired</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expiredMemberships as $exp)
                    @php
                        $expEnd = \Carbon\Carbon::parse($exp->subscription_end_date);
                        $expStart = \Carbon\Carbon::parse($exp->subscription_start_date);
                        $expAgo = $expEnd->diffForHumans();
                        $pd2 = (array)($exp->package_data ?? []);
                        $mainLine2 = $pd2['main'] ?? null;
                    @endphp
                    <tr>
                        <td>
                            <div class="pkg-tag tag-main">Expired</div>
                            <div class="pkg-name">
                                {{ optional($exp->package)->name ?? ($mainLine2['label'] ?? 'Gym Membership') }}
                            </div>
                        </td>
                        <td>{{ $expStart->format('d M Y') }}</td>
                        <td>{{ $expEnd->format('d M Y') }}</td>
                        <td style="color:var(--red);font-size:12px;font-weight:600;">{{ $expAgo }}</td>
                        <td><span class="amt">₹{{ number_format($exp->grand_total ?? 0, 0) }}</span></td>
                        <td>{{ ucfirst($exp->payment_type ?? '—') }}</td>
                        <td>
                            <a href="{{ route('renew-now', [$exp->id, $data->id]) }}"
                               class="btn-atf btn-success-atf btn-sm-atf">
                                Renew
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7">
                        <div class="empty-state"><div class="ei">✅</div><p>No expired memberships.</p></div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ── TAB: DIET PLAN ── --}}
    <div class="tab-pane" id="tab-diet">
        <div class="assign-section">
            <div class="section-hdr">
                <div class="section-title">🥗 Assigned Diet Plans</div>
                <a href="#"
                   class="btn-atf btn-primary-atf btn-sm-atf"
                   data-modal-form="form" data-size="small"
                   data--href="{{ route('add.assigndiet', $data['id']) }}"
                   data-app-title="{{ __('message.add_form_title',['form'=>__('message.assigndiet')]) }}"
                   data-placement="top">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    {{ __('message.add_form_title', ['form'=>__('message.diet')]) }}
                </a>
            </div>
            <div class="table-responsive">
                <table class="assign-table">
                    <thead><tr>
                        <th>{{ __('message.image') }}</th>
                        <th>{{ __('message.title') }}</th>
                        <th></th>
                    </tr></thead>
                    <tbody id="diet-data">
                        <tr><td colspan="3"><div class="empty-state"><div class="ei">🥗</div><p>Loading...</p></div></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ── TAB: WORKOUTS ── --}}
    <div class="tab-pane" id="tab-workout">
        <div class="assign-section">
            <div class="section-hdr">
                <div class="section-title">🏋️ Assigned Workouts</div>
                <a href="#"
                   class="btn-atf btn-primary-atf btn-sm-atf"
                   data-modal-form="form" data-size="small"
                   data--href="{{ route('add.assignworkout', $data['id']) }}"
                   data-app-title="{{ __('message.add_form_title',['form'=>__('message.assignworkout')]) }}"
                   data-placement="top">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    {{ __('message.add_form_title', ['form'=>__('message.workout')]) }}
                </a>
            </div>
            <div class="table-responsive">
                <table class="assign-table">
                    <thead><tr>
                        <th>{{ __('message.image') }}</th>
                        <th>{{ __('message.title') }}</th>
                        <th></th>
                    </tr></thead>
                    <tbody id="workout-data">
                        <tr><td colspan="3"><div class="empty-state"><div class="ei">🏋️</div><p>Loading...</p></div></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ── TAB: POSTS ── --}}
    <div class="tab-pane" id="tab-post">
        <div class="assign-section">
            <div class="section-hdr">
                <div class="section-title">📸 Posts</div>
            </div>
            <div class="table-responsive">
                <table class="assign-table">
                    <thead><tr>
                        <th>{{ __('message.image') }}</th>
                        <th>{{ __('message.title') }}</th>
                        <th></th>
                    </tr></thead>
                    <tbody id="post-data">
                        <tr><td colspan="3"><div class="empty-state"><div class="ei">📸</div><p>Loading...</p></div></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>{{-- end atf-card --}}
</div>{{-- end container --}}

<script>
function switchTab(name, el) {
    document.querySelectorAll('.atf-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('tab-' + name).classList.add('active');
}
</script>

</x-app-layout>
