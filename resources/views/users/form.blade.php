<x-app-layout :assets="$assets ?? []">
<div>
    <?php $id = $id ?? null; ?>
    @if(isset($id))
        {!! Form::model($data, ['route' => ['users.update', $id], 'method' => 'patch', 'enctype' => 'multipart/form-data']) !!}
    @else
        {!! Form::open(['route' => ['users.store'], 'method' => 'post', 'enctype' => 'multipart/form-data']) !!}
    @endif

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
    --slate:       #64748b;
    --slate-lt:    #f8fafc;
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
.card-title { font-family: var(--font) !important; font-weight: 800 !important; font-size: 14px !important; color: var(--text) !important; margin: 0 !important; letter-spacing: -.2px; }
.card-body { padding: 22px !important; }

/* ── SECTION BOX ── */
.sec {
    border: 1px solid var(--border);
    border-radius: var(--radius);
    margin-bottom: 16px;
    overflow: hidden;
    background: var(--white);
}
.sec-head {
    display: flex; align-items: center; gap: 10px;
    padding: 11px 16px;
    background: linear-gradient(90deg, #f8faff 0%, #fafbfc 100%);
    border-bottom: 1px solid var(--border-soft);
}
.sec-icon {
    width: 28px; height: 28px; border-radius: 7px;
    display: flex; align-items: center; justify-content: center;
    font-size: 14px; flex-shrink: 0;
}
.sec-title {
    font-size: 11px; font-weight: 800; letter-spacing: 1.8px;
    text-transform: uppercase; margin: 0;
}
.sec-body { padding: 16px 16px 6px; }

/* Color variants */
.sec-blue  .sec-head { border-left: 3px solid var(--primary); }
.sec-blue  .sec-icon { background: var(--primary-lt); }
.sec-blue  .sec-title { color: var(--primary); }
.sec-green .sec-head { border-left: 3px solid var(--green); }
.sec-green .sec-icon { background: var(--green-lt); }
.sec-green .sec-title { color: var(--green); }
.sec-amber .sec-head { border-left: 3px solid var(--amber); }
.sec-amber .sec-icon { background: var(--amber-lt); }
.sec-amber .sec-title { color: var(--amber); }
.sec-purple .sec-head { border-left: 3px solid var(--purple); }
.sec-purple .sec-icon { background: var(--purple-lt); }
.sec-purple .sec-title { color: var(--purple); }
.sec-teal  .sec-head { border-left: 3px solid var(--teal); }
.sec-teal  .sec-icon { background: var(--teal-lt); }
.sec-teal  .sec-title { color: var(--teal); }
.sec-red   .sec-head { border-left: 3px solid var(--red); }
.sec-red   .sec-icon { background: var(--red-lt); }
.sec-red   .sec-title { color: var(--red); }

/* ── LABELS / FIELDS ── */
.lbl {
    display: block; font-size: 11px; font-weight: 700;
    color: var(--text-3); letter-spacing: .5px;
    text-transform: uppercase; margin-bottom: 5px;
}
.lbl .req { color: var(--red); margin-left: 2px; }

.form-group { margin-bottom: 14px; }

.form-control, select.form-control {
    background: var(--white) !important;
    border: 1.5px solid var(--border) !important;
    border-radius: var(--radius-xs) !important;
    color: var(--text) !important;
    font-family: var(--font) !important;
    font-size: 13.5px !important;
    font-weight: 500 !important;
    padding: 8px 11px !important;
    height: auto !important;
    width: 100%;
    transition: border-color .18s, box-shadow .18s;
}
.form-control:focus, select.form-control:focus {
    border-color: var(--primary) !important;
    box-shadow: 0 0 0 3px rgba(37,99,235,.12) !important;
    outline: none !important;
}
.form-control[readonly] { background: #f8fafc !important; color: var(--text-3) !important; cursor: not-allowed; }

/* ── STEP BADGE ── */
.step-badge {
    display: inline-flex; align-items: center; gap: 8px;
    background: var(--primary-lt); border: 1px solid rgba(37,99,235,.2);
    border-radius: 50px; padding: 5px 14px; margin-bottom: 20px;
}
.step-num {
    width: 20px; height: 20px; border-radius: 50%;
    background: var(--primary); color: #fff;
    font-size: 11px; font-weight: 800;
    display: flex; align-items: center; justify-content: center;
}
.step-txt {
    font-size: 11px; font-weight: 700; letter-spacing: 1.5px;
    text-transform: uppercase; color: var(--primary);
}

/* ── PRICE PILL shown below package dropdown ── */
.price-pill {
    display: none;
    align-items: center; gap: 6px;
    padding: 6px 12px;
    background: var(--green-lt);
    border: 1px solid #bbf7d0;
    border-radius: 50px;
    margin-top: 6px;
    font-size: 12px; font-weight: 700;
    color: var(--green);
    font-family: var(--mono);
}

/* ══════════════════════════════════════════
   PAYMENT SECTION
══════════════════════════════════════════ */

/* Per-package settlement rows */
.pkg-settle-row {
    background: var(--white);
    border: 1.5px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 14px 16px;
    margin-bottom: 12px;
    position: relative;
}
.pkg-settle-row .pkg-head {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 12px;
}
.pkg-settle-row .pkg-badge {
    font-size: 10px; font-weight: 800; letter-spacing: 1.5px;
    text-transform: uppercase; padding: 3px 10px;
    border-radius: 50px;
}
.pkg-settle-row .pkg-full-price {
    font-family: var(--mono); font-size: 13px; font-weight: 700;
    color: var(--text-3);
}
.pkg-settle-row .settle-fields { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; }

/* Payment method checkboxes */
.pay-method-wrap { display: grid; grid-template-columns: repeat(4,1fr); gap: 10px; margin-bottom: 16px; }
.pay-method-card {
    border: 2px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 14px 10px 12px;
    text-align: center; cursor: pointer;
    transition: all .18s; background: var(--white);
    user-select: none;
}
.pay-method-card:hover { border-color: var(--primary); background: var(--primary-xlt); }
.pay-method-card.active { border-color: var(--primary); background: var(--primary-lt); }
.pay-method-card .pm-icon { font-size: 24px; margin-bottom: 6px; }
.pay-method-card .pm-label {
    font-size: 10px; font-weight: 800; letter-spacing: 1.5px;
    text-transform: uppercase; color: var(--text-3);
}
.pay-method-card.active .pm-label { color: var(--primary); }
.pay-method-card .pm-check {
    width: 16px; height: 16px; border-radius: 4px;
    border: 2px solid var(--border); background: var(--white);
    display: flex; align-items: center; justify-content: center;
    margin: 6px auto 0; transition: all .15s;
}
.pay-method-card.active .pm-check { background: var(--primary); border-color: var(--primary); }
.pay-method-card.active .pm-check::after { content:'✓'; color:#fff; font-size:10px; font-weight:900; }

/* Grand total summary box */
.grand-total-box {
    background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
    border-radius: var(--radius);
    padding: 20px 22px;
    margin-bottom: 16px;
    color: #fff;
}
.grand-total-box .gt-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.grand-total-box .gt-item .gt-label {
    font-size: 10px; font-weight: 700; letter-spacing: 1.5px;
    text-transform: uppercase; opacity: .7; margin-bottom: 4px;
}
.grand-total-box .gt-item .gt-value {
    font-family: var(--mono); font-size: 22px; font-weight: 700;
}
.grand-total-box .gt-item .gt-sub { font-size: 11px; opacity: .6; margin-top: 2px; }
.grand-total-box .gt-divider { border-top: 1px solid rgba(255,255,255,.2); margin: 14px 0; }

/* Tx & partial boxes */
.detail-box {
    background: #f8faff;
    border: 1px solid #c7d7fd;
    border-radius: var(--radius-sm);
    padding: 14px;
    margin-top: 8px;
    display: none;
}
.partial-box {
    background: #fdf4ff;
    border: 1px solid #e9d5ff;
    border-radius: var(--radius-sm);
    padding: 14px;
    margin-top: 8px;
    display: none;
}
.cheque-box {
    background: #fffbeb;
    border: 1px solid #fde68a;
    border-radius: var(--radius-sm);
    padding: 14px;
    margin-top: 8px;
    display: none;
}

/* GST */
.gst-toggle-row {
    display: flex; align-items: center; gap: 10px;
    background: var(--red-lt); border: 1px dashed #fca5a5;
    border-radius: var(--radius-sm); padding: 10px 14px;
    margin-bottom: 10px;
}
.gst-toggle-row label { font-size: 12px; font-weight: 700; color: var(--red); cursor: pointer; margin: 0; }
.gst_detail_box { display: none; }

/* Payment history table */
.history-table { width:100%; border-collapse: collapse; font-size: 12.5px; }
.history-table th {
    background: #f1f4f9; font-size: 10px; font-weight: 800;
    letter-spacing: 1.2px; text-transform: uppercase; color: var(--text-3);
    padding: 9px 12px; border-bottom: 2px solid var(--border);
    text-align: left;
}
.history-table td { padding: 10px 12px; border-bottom: 1px solid var(--border-soft); color: var(--text-2); vertical-align: middle; }
.history-table tr:last-child td { border-bottom: none; }
.history-table tr:hover td { background: var(--primary-xlt); }
.badge-pkg { font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 50px; }
.badge-main    { background: var(--primary-lt); color: var(--primary); }
.badge-pt      { background: var(--purple-lt);  color: var(--purple); }
.badge-class   { background: var(--teal-lt);    color: var(--teal); }
.badge-service { background: var(--amber-lt);   color: var(--amber); }
.badge-paid    { background: var(--green-lt);   color: var(--green);  font-size:10px; font-weight:700; padding:2px 8px; border-radius:50px; }
.badge-partial { background: var(--amber-lt);   color: var(--amber);  font-size:10px; font-weight:700; padding:2px 8px; border-radius:50px; }
.badge-pending { background: var(--red-lt);     color: var(--red);    font-size:10px; font-weight:700; padding:2px 8px; border-radius:50px; }

/* Buttons */
.btn-primary { background: var(--primary) !important; border-color: var(--primary) !important; color: #fff !important; font-family: var(--font) !important; font-weight: 700 !important; border-radius: var(--radius-xs) !important; }
.btn-primary:hover { background: var(--primary-dk) !important; box-shadow: 0 4px 14px rgba(37,99,235,.35) !important; }
.btn-next { background: linear-gradient(135deg,#2563eb,#1d4ed8); border: none; color: #fff; font-family: var(--font); font-weight: 800; font-size: 13px; letter-spacing: .5px; padding: 11px 28px; border-radius: var(--radius-xs); cursor: pointer; transition: all .2s; }
.btn-next:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(37,99,235,.4); }

hr { border-color: var(--border-soft) !important; margin: 18px 0 !important; }
.text-danger { color: var(--red) !important; }
.section-note { font-size: 11px; font-weight: 700; color: var(--text-3); text-transform: uppercase; letter-spacing: .5px; margin-bottom: 5px; }

/* Responsive */
@media(max-width:768px){
    .pay-method-wrap { grid-template-columns: 1fr 1fr; }
    .pkg-settle-row .settle-fields { grid-template-columns: 1fr; }
    .grand-total-box .gt-grid { grid-template-columns: 1fr; }
}
</style>

<!-- ═══════════════════════════════════════ -->
<!--  ROW WRAPPER                            -->
<!-- ═══════════════════════════════════════ -->
<div class="row">

    <!-- ── LEFT SIDEBAR ── -->
    <div class="col-xl-3 col-lg-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h4 class="card-title">{{ $pageTitle }}</h4>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <div class="profile-img-edit position-relative">
                        <img src="{{ $profileImage ?? asset('images/avatars/01.png')}}" alt="User-Profile" class="profile-pic rounded avatar-100">
                        <div class="upload-icone bg-primary">
                            <svg class="upload-button" width="14" height="14" viewBox="0 0 24 24">
                                <path fill="#fff" d="M14.06,9L15,9.94L5.92,19H5V18.08L14.06,9M17.66,3C17.41,3 17.15,3.1 16.96,3.29L15.13,5.12L18.88,8.87L20.71,7.04C21.1,6.65 21.1,6 20.71,5.63L18.37,3.29C18.17,3.09 17.92,3 17.66,3M14.06,6.19L3,17.25V21H6.75L17.81,9.94L14.06,6.19Z"/>
                            </svg>
                            <input class="file-upload" type="file" accept="image/*" name="profile_image">
                        </div>
                    </div>
                    <div class="img-extension mt-3">
                        <div class="d-inline-block align-items-center">
                            <span>{{ __('message.only') }}</span>
                            @foreach(config('constant.IMAGE_EXTENTIONS') as $extention)
                                <a href="javascript:void();">.{{ __('message.'.$extention) }}</a>
                            @endforeach
                            <span>{{ __('message.allowed') }}</span>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label lbl">{{ __('message.status') }}</label>
                    <div class="grid" style="--bs-gap:1rem">
                        <div class="form-check g-col-6">
                            {{ Form::radio('status','active',old('status')||true,['class'=>'form-check-input','id'=>'status-active']) }}
                            {{ Form::label('status-active',__('message.active'),['class'=>'form-check-label']) }}
                        </div>
                        <div class="form-check g-col-6">
                            {{ Form::radio('status','inactive',old('status'),['class'=>'form-check-input','id'=>'status-inactive']) }}
                            {{ Form::label('status-inactive',__('message.inactive'),['class'=>'form-check-label']) }}
                        </div>
                        <div class="form-check g-col-6">
                            {{ Form::radio('status','pending',old('status'),['class'=>'form-check-input','id'=>'status-pending']) }}
                            {{ Form::label('status-pending',__('message.pending'),['class'=>'form-check-label']) }}
                        </div>
                        <div class="form-check g-col-6">
                            {{ Form::radio('status','banned',old('status'),['class'=>'form-check-input','id'=>'status-banned']) }}
                            {{ Form::label('status-banned',__('message.banned'),['class'=>'form-check-label']) }}
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    {{ Form::label('role',__('message.role').' <span class="text-danger">*</span>',['class'=>'form-control-label lbl'],false) }}
                    {{ Form::select('user_type',$roles,old('user_type'),['class'=>'select2js form-group role','data-placeholder'=>__('message.select_name',['select'=>__('message.role')]),'required']) }}
                </div>
            </div>
        </div>
    </div>

    <!-- ── MAIN AREA ── -->
    <div class="col-xl-9 col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">{{ $pageTitle }} {{ __('message.information') }}</h4>
                <div class="d-flex gap-2">
                    <a href="{{ route('users.index') }}" class="btn btn-sm btn-primary void-fwd">{{ __('message.back') }}</a>
                    <a href="javascript:void(0)" onclick="backToUserInfo()" class="btn btn-sm btn-primary void-back">{{ __('message.back') }}</a>
                </div>
            </div>
            <div class="card-body">

                <!-- ═══════════════════════════════════ -->
                <!--  STEP 1 — CLIENT INFO               -->
                <!-- ═══════════════════════════════════ -->
                <div class="userInfo">
                    <div class="step-badge"><span class="step-num">1</span><span class="step-txt">Client Information</span></div>

                    <!-- ACCOUNT -->
                    <div class="sec sec-blue">
                        <div class="sec-head"><div class="sec-icon">🔐</div><h5 class="sec-title">Account Credentials</h5></div>
                        <div class="sec-body">
                            <div class="row">
                                <div class="col-md-4 form-group"><span class="lbl">Username</span>{{ Form::text('username',old('username'),['class'=>'form-control','placeholder'=>'username']) }}</div>
                                <div class="col-md-4 form-group"><span class="lbl">Password</span>{{ Form::password('password',['class'=>'form-control','placeholder'=>'••••••••']) }}</div>
                                <div class="col-md-4 form-group">
    <span class="lbl">Registration Date</span>

    {{ Form::text('registration_date', old('registration_date', date('d/m/Y')), [
        'class'=>'form-control',
        'id'=>'registration_date',
        'placeholder'=>'DD/MM/YYYY',
        'autocomplete'=>'off'
    ]) }}
</div>
                            </div>
                        </div>
                    </div>

                    <!-- PERSONAL -->
                    <div class="sec sec-teal">
                        <div class="sec-head"><div class="sec-icon">👤</div><h5 class="sec-title">Personal Details</h5></div>
                        <div class="sec-body">
                            <div class="row">
                                <div class="col-md-4 form-group"><span class="lbl">First Name</span>{{ Form::text('first_name',null,['class'=>'form-control','placeholder'=>'First name']) }}</div>
                                <div class="col-md-4 form-group"><span class="lbl">Last Name</span>{{ Form::text('last_name',null,['class'=>'form-control','placeholder'=>'Last name']) }}</div>
                               <div class="col-md-4 form-group">
    <span class="lbl">Phone</span>

    {{ Form::text('phone_number', null, [
        'class' => 'form-control',
        'id' => 'phone_number',
        'placeholder' => 'Enter 10 digit number',
        'maxlength' => '10',
        'oninput' => 'this.value = this.value.replace(/[^0-9]/g,"").slice(0,10);',
        'required'
    ]) }}

    <small id="phone_error" style="color:red; display:none;">Enter valid 10 digit number</small>
</div>
                                <div class="col-md-4 form-group"><span class="lbl">Email</span>{{ Form::email('email',null,['class'=>'form-control','placeholder'=>'email@example.com']) }}</div>
                                <div class="col-md-4 form-group"><span class="lbl">Gender</span>{{ Form::select('gender',['male'=>'Male','female'=>'Female'],null,['class'=>'form-control']) }}</div>
                                <div class="col-md-4 form-group"><span class="lbl">Date of Birth</span>{{ Form::date('dob',null,['class'=>'form-control']) }}</div>
                                <div class="col-md-4 form-group"><span class="lbl">Height (cm)</span>{{ Form::number('height_cm',null,['class'=>'form-control','placeholder'=>'175']) }}</div>
                                <div class="col-md-4 form-group"><span class="lbl">Marital Status</span>{{ Form::select('marital_status',[''=>'Select','single'=>'Single','married'=>'Married'],null,['class'=>'form-control']) }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- GYM -->
                    <div class="sec sec-green">
                        <div class="sec-head"><div class="sec-icon">🏋️</div><h5 class="sec-title">Gym &amp; Trainer</h5></div>
                        <div class="sec-body">
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <span class="lbl">Select Gym</span>
                                    <select class="form-control gym_id" name="gym_id" id="gym_id" onchange="get_trainer()">
                                        @foreach($gym_list as $value)
                                            <option value="{{ $value->id }}">{{ $value->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 form-group"><span class="lbl">Assigned Trainer</span><select class="form-control" name="trainer_id" id="trainer_id"></select></div>
                            </div>
                        </div>
                    </div>

                    <!-- MAIN PACKAGE -->
                    <div class="sec sec-blue">
                        <div class="sec-head"><div class="sec-icon">📦</div><h5 class="sec-title">Main Gym Package</h5></div>
                        <div class="sec-body">
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <span class="lbl">Package</span>
                                    <select class="form-control package_id" name="package_id" id="package_id" onchange="update_package_expiry()"></select>
                                    <div class="price-pill" id="main_price_pill">✅ Package Price: ₹<span id="main_pkg_price">0</span></div>
                                </div>
                                <div class="col-md-4 form-group"><span class="lbl">Start Date</span><input type="text" name="subscription_start_date" id="subscription_start_date" class="form-control datepicker" onchange="update_package_expiry()"></div>
                                <div class="col-md-4 form-group"><span class="lbl">Auto End Date</span><input type="text" name="subscription_end_date" id="subscription_end_date" class="form-control" readonly></div>
                            </div>
                        </div>
                    </div>

                    <!-- PT -->
                    <div class="sec sec-purple">
                        <div class="sec-head"><div class="sec-icon">🥊</div><h5 class="sec-title">Personal Training (PT)</h5></div>
                        <div class="sec-body">
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <span class="lbl">PT Package</span>
                                    <select name="pt_package" id="pt_package" class="form-control"></select>
                                    <div class="price-pill" id="pt_price_pill">✅ PT Price: ₹<span id="pt_pkg_price">0</span></div>
                                </div>
                                <div class="col-md-4 form-group"><span class="lbl">Start Date</span><input type="text" name="pt_start_date" id="pt_start_date" class="form-control datepicker"></div>
                                <div class="col-md-4 form-group"><span class="lbl">End Date</span><input type="text" name="pt_end_date" id="pt_end_date" class="form-control datepicker"></div>
                            </div>
                            <input type="hidden" name="pt_amount" id="pt_amount" value="0">
                        </div>
                    </div>

                    <!-- EXTRA CLASSES -->
                    <div class="sec sec-teal">
                        <div class="sec-head"><div class="sec-icon">🧘</div><h5 class="sec-title">Extra Classes (Yoga / Zumba / HIIT)</h5></div>
                        <div class="sec-body">
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <span class="lbl">Class Type</span>
                                    <select name="extra_class_type" id="extra_class_type" class="form-control"></select>
                                    <div class="price-pill" id="class_price_pill">✅ Class Price: ₹<span id="class_pkg_price">0</span></div>
                                </div>
                                <div class="col-md-4 form-group"><span class="lbl">Start Date</span><input type="text" name="extra_class_start_date" id="extra_class_start_date" class="form-control datepicker"></div>
                                <div class="col-md-4 form-group"><span class="lbl">End Date</span><input type="text" name="extra_class_end_date" id="extra_class_end_date" class="form-control datepicker"></div>
                            </div>
                            <input type="hidden" name="extra_class_amount" id="extra_class_amount" value="0">
                        </div>
                    </div>

                    <!-- OTHER SERVICES -->
                    <div class="sec sec-amber">
                        <div class="sec-head"><div class="sec-icon">⚡</div><h5 class="sec-title">Other Services / Packages</h5></div>
                        <div class="sec-body">
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <span class="lbl">Service Type</span>
                                    <select name="other_service_type" id="other_service_type" class="form-control"></select>
                                    <div class="price-pill" id="service_price_pill">✅ Service Price: ₹<span id="service_pkg_price">0</span></div>
                                </div>
                                <div class="col-md-4 form-group"><span class="lbl">Start Date</span><input type="text" name="other_service_start_date" id="other_service_start_date" class="form-control datepicker"></div>
                                <div class="col-md-4 form-group"><span class="lbl">End Date</span><input type="text" name="other_service_end_date" id="other_service_end_date" class="form-control datepicker"></div>
                            </div>
                            <input type="hidden" name="other_service_amount" id="other_service_amount" value="0">
                        </div>
                    </div>

                    <hr>
                    <div class="text-end">
                        <button type="button" class="btn-next void-fwd" onclick="showPaymentDiv()">Next: Payment &amp; Settlement →</button>
                    </div>
                </div><!-- end .userInfo -->


                <!-- ═══════════════════════════════════ -->
                <!--  STEP 2 — PAYMENT                   -->
                <!-- ═══════════════════════════════════ -->
                <div class="paymentInfo" style="display:none;">
                    <div class="step-badge"><span class="step-num">2</span><span class="step-txt">Payment &amp; Settlement</span></div>

                    <!-- ── PER-PACKAGE SETTLEMENT ── -->
                    <div class="sec sec-blue">
                        <div class="sec-head"><div class="sec-icon">💳</div><h5 class="sec-title">Per-Package Settlement Amount</h5></div>
                        <div class="sec-body" style="padding-bottom:14px;">

                            <!-- MAIN GYM PACKAGE ROW -->
                            <div class="pkg-settle-row" id="main_settle_row" style="display:none;">
                                <div class="pkg-head">
                                    <div>
                                        <span class="pkg-badge badge-main">Main Gym Package</span>
                                        <span style="margin-left:8px;font-size:12px;color:var(--text-3);">Full Price:</span>
                                        <span class="pkg-full-price" style="margin-left:4px;">₹<span id="disp_main_full">0</span></span>
                                    </div>
                                    <span style="font-size:11px;color:var(--text-3);">Enter settlement &amp; payment method for this package</span>
                                </div>
                                <div class="settle-fields">
                                    <div>
                                        <span class="lbl">Settlement Amount <span class="req">*</span></span>
                                        <input type="number" name="main_settlement_amount" id="main_settlement_amount" class="form-control" placeholder="0" onchange="recalcTotal()" onkeyup="recalcTotal()">
                                        <div style="font-size:10px;color:var(--text-3);margin-top:3px;">Cannot exceed full price</div>
                                    </div>
                                    <div>
                                        <span class="lbl">Payment Method <span class="req">*</span></span>
                                        <select name="main_payment_method" id="main_payment_method" class="form-control" onchange="toggleSubFields('main')">
                                            <option value="">— Select —</option>
                                            <option value="cash">💵 Cash</option>
                                            <option value="online">📱 Online / UPI</option>
                                            <option value="partial">🔀 Partial (Cash+UPI)</option>
                                            <option value="cheque">🏦 Cheque</option>
                                        </select>
                                    </div>
                                    <div>
                                        <span class="lbl">Deposit Amount <span class="req">*</span></span>
                                        <input type="number" name="main_deposit_amount" id="main_deposit_amount" class="form-control" placeholder="0">
                                        <div style="font-size:10px;color:var(--green);margin-top:3px;">Amount received today</div>
                                    </div>
                                </div>
                                <!-- sub-fields for main -->
                                <div class="detail-box" id="main_tx_box">
                                    <div class="row">
                                        <div class="col-md-6 form-group"><span class="lbl">Transaction ID</span><input type="text" name="main_transaction_id" class="form-control" placeholder="UTR / Ref No."></div>
                                        <div class="col-md-6 form-group"><span class="lbl">Transaction Detail</span><input type="text" name="main_transaction_detail" class="form-control" placeholder="Bank / App name"></div>
                                    </div>
                                </div>
                                <div class="partial-box" id="main_partial_box">
                                    <div class="row">
                                        <div class="col-md-6 form-group"><span class="lbl">Cash Amount</span><input type="number" name="main_partial_cash" class="form-control" placeholder="0"></div>
                                        <div class="col-md-6 form-group"><span class="lbl">Online Amount</span><input type="number" name="main_partial_online" class="form-control" placeholder="0"></div>
                                    </div>
                                </div>
                                <div class="cheque-box" id="main_cheque_box">
                                    <div class="row">
                                        <div class="col-md-4 form-group"><span class="lbl">Cheque Number</span><input type="text" name="main_cheque_number" class="form-control" placeholder="000000"></div>
                                        <div class="col-md-4 form-group"><span class="lbl">Bank Name</span><input type="text" name="main_cheque_bank" class="form-control" placeholder="Bank name"></div>
                                        <div class="col-md-4 form-group"><span class="lbl">Cheque Date</span><input type="date" name="main_cheque_date" class="form-control"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- PT ROW -->
                            <div class="pkg-settle-row" id="pt_settle_row" style="display:none;">
                                <div class="pkg-head">
                                    <div>
                                        <span class="pkg-badge badge-pt">Personal Training (PT)</span>
                                        <span style="margin-left:8px;font-size:12px;color:var(--text-3);">Full Price:</span>
                                        <span class="pkg-full-price" style="margin-left:4px;">₹<span id="disp_pt_full">0</span></span>
                                    </div>
                                </div>
                                <div class="settle-fields">
                                    <div>
                                        <span class="lbl">Settlement Amount</span>
                                        <input type="number" name="pt_settlement_amount" id="pt_settlement_amount" class="form-control" placeholder="0" onchange="recalcTotal()" onkeyup="recalcTotal()">
                                    </div>
                                    <div>
                                        <span class="lbl">Payment Method</span>
                                        <select name="pt_payment_method" id="pt_payment_method" class="form-control" onchange="toggleSubFields('pt')">
                                            <option value="">— Select —</option>
                                            <option value="cash">💵 Cash</option>
                                            <option value="online">📱 Online / UPI</option>
                                            <option value="partial">🔀 Partial (Cash+UPI)</option>
                                            <option value="cheque">🏦 Cheque</option>
                                        </select>
                                    </div>
                                    <div>
                                        <span class="lbl">Deposit Amount</span>
                                        <input type="number" name="pt_deposit_amount" id="pt_deposit_amount" class="form-control" placeholder="0">
                                    </div>
                                </div>
                                <div class="detail-box" id="pt_tx_box">
                                    <div class="row">
                                        <div class="col-md-6 form-group"><span class="lbl">Transaction ID</span><input type="text" name="pt_transaction_id" class="form-control" placeholder="UTR / Ref No."></div>
                                        <div class="col-md-6 form-group"><span class="lbl">Transaction Detail</span><input type="text" name="pt_transaction_detail" class="form-control" placeholder="Bank / App name"></div>
                                    </div>
                                </div>
                                <div class="partial-box" id="pt_partial_box">
                                    <div class="row">
                                        <div class="col-md-6 form-group"><span class="lbl">Cash Amount</span><input type="number" name="pt_partial_cash" class="form-control" placeholder="0"></div>
                                        <div class="col-md-6 form-group"><span class="lbl">Online Amount</span><input type="number" name="pt_partial_online" class="form-control" placeholder="0"></div>
                                    </div>
                                </div>
                                <div class="cheque-box" id="pt_cheque_box">
                                    <div class="row">
                                        <div class="col-md-4 form-group"><span class="lbl">Cheque Number</span><input type="text" name="pt_cheque_number" class="form-control" placeholder="000000"></div>
                                        <div class="col-md-4 form-group"><span class="lbl">Bank Name</span><input type="text" name="pt_cheque_bank" class="form-control" placeholder="Bank name"></div>
                                        <div class="col-md-4 form-group"><span class="lbl">Cheque Date</span><input type="date" name="pt_cheque_date" class="form-control"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- CLASS ROW -->
                            <div class="pkg-settle-row" id="class_settle_row" style="display:none;">
                                <div class="pkg-head">
                                    <div>
                                        <span class="pkg-badge badge-class">Extra Classes</span>
                                        <span style="margin-left:8px;font-size:12px;color:var(--text-3);">Full Price:</span>
                                        <span class="pkg-full-price" style="margin-left:4px;">₹<span id="disp_class_full">0</span></span>
                                    </div>
                                </div>
                                <div class="settle-fields">
                                    <div>
                                        <span class="lbl">Settlement Amount</span>
                                        <input type="number" name="class_settlement_amount" id="class_settlement_amount" class="form-control" placeholder="0" onchange="recalcTotal()" onkeyup="recalcTotal()">
                                    </div>
                                    <div>
                                        <span class="lbl">Payment Method</span>
                                        <select name="class_payment_method" id="class_payment_method" class="form-control" onchange="toggleSubFields('class')">
                                            <option value="">— Select —</option>
                                            <option value="cash">💵 Cash</option>
                                            <option value="online">📱 Online / UPI</option>
                                            <option value="partial">🔀 Partial (Cash+UPI)</option>
                                            <option value="cheque">🏦 Cheque</option>
                                        </select>
                                    </div>
                                    <div>
                                        <span class="lbl">Deposit Amount</span>
                                        <input type="number" name="class_deposit_amount" id="class_deposit_amount" class="form-control" placeholder="0">
                                    </div>
                                </div>
                                <div class="detail-box" id="class_tx_box">
                                    <div class="row">
                                        <div class="col-md-6 form-group"><span class="lbl">Transaction ID</span><input type="text" name="class_transaction_id" class="form-control" placeholder="UTR / Ref No."></div>
                                        <div class="col-md-6 form-group"><span class="lbl">Transaction Detail</span><input type="text" name="class_transaction_detail" class="form-control" placeholder="Bank / App name"></div>
                                    </div>
                                </div>
                                <div class="partial-box" id="class_partial_box">
                                    <div class="row">
                                        <div class="col-md-6 form-group"><span class="lbl">Cash Amount</span><input type="number" name="class_partial_cash" class="form-control" placeholder="0"></div>
                                        <div class="col-md-6 form-group"><span class="lbl">Online Amount</span><input type="number" name="class_partial_online" class="form-control" placeholder="0"></div>
                                    </div>
                                </div>
                                <div class="cheque-box" id="class_cheque_box">
                                    <div class="row">
                                        <div class="col-md-4 form-group"><span class="lbl">Cheque Number</span><input type="text" name="class_cheque_number" class="form-control" placeholder="000000"></div>
                                        <div class="col-md-4 form-group"><span class="lbl">Bank Name</span><input type="text" name="class_cheque_bank" class="form-control" placeholder="Bank name"></div>
                                        <div class="col-md-4 form-group"><span class="lbl">Cheque Date</span><input type="date" name="class_cheque_date" class="form-control"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- SERVICE ROW -->
                            <div class="pkg-settle-row" id="service_settle_row" style="display:none;">
                                <div class="pkg-head">
                                    <div>
                                        <span class="pkg-badge badge-service">Other Services</span>
                                        <span style="margin-left:8px;font-size:12px;color:var(--text-3);">Full Price:</span>
                                        <span class="pkg-full-price" style="margin-left:4px;">₹<span id="disp_service_full">0</span></span>
                                    </div>
                                </div>
                                <div class="settle-fields">
                                    <div>
                                        <span class="lbl">Settlement Amount</span>
                                        <input type="number" name="service_settlement_amount" id="service_settlement_amount" class="form-control" placeholder="0" onchange="recalcTotal()" onkeyup="recalcTotal()">
                                    </div>
                                    <div>
                                        <span class="lbl">Payment Method</span>
                                        <select name="service_payment_method" id="service_payment_method" class="form-control" onchange="toggleSubFields('service')">
                                            <option value="">— Select —</option>
                                            <option value="cash">💵 Cash</option>
                                            <option value="online">📱 Online / UPI</option>
                                            <option value="partial">🔀 Partial (Cash+UPI)</option>
                                            <option value="cheque">🏦 Cheque</option>
                                        </select>
                                    </div>
                                    <div>
                                        <span class="lbl">Deposit Amount</span>
                                        <input type="number" name="service_deposit_amount" id="service_deposit_amount" class="form-control" placeholder="0">
                                    </div>
                                </div>
                                <div class="detail-box" id="service_tx_box">
                                    <div class="row">
                                        <div class="col-md-6 form-group"><span class="lbl">Transaction ID</span><input type="text" name="service_transaction_id" class="form-control" placeholder="UTR / Ref No."></div>
                                        <div class="col-md-6 form-group"><span class="lbl">Transaction Detail</span><input type="text" name="service_transaction_detail" class="form-control" placeholder="Bank / App name"></div>
                                    </div>
                                </div>
                                <div class="partial-box" id="service_partial_box">
                                    <div class="row">
                                        <div class="col-md-6 form-group"><span class="lbl">Cash Amount</span><input type="number" name="service_partial_cash" class="form-control" placeholder="0"></div>
                                        <div class="col-md-6 form-group"><span class="lbl">Online Amount</span><input type="number" name="service_partial_online" class="form-control" placeholder="0"></div>
                                    </div>
                                </div>
                                <div class="cheque-box" id="service_cheque_box">
                                    <div class="row">
                                        <div class="col-md-4 form-group"><span class="lbl">Cheque Number</span><input type="text" name="service_cheque_number" class="form-control" placeholder="000000"></div>
                                        <div class="col-md-4 form-group"><span class="lbl">Bank Name</span><input type="text" name="service_cheque_bank" class="form-control" placeholder="Bank name"></div>
                                        <div class="col-md-4 form-group"><span class="lbl">Cheque Date</span><input type="date" name="service_cheque_date" class="form-control"></div>
                                    </div>
                                </div>
                            </div>

                            <div id="no_package_msg" style="text-align:center;padding:20px;color:var(--text-3);font-size:13px;">
                                ⬅ Please go back and select at least one package to continue.
                            </div>
                        </div>
                    </div>

                    <!-- ── GRAND TOTAL BOX ── -->
                    <div class="grand-total-box">
                        <div class="gt-grid">
                            <div class="gt-item">
                                <div class="gt-label">📦 Main Package</div>
                                <div class="gt-value">₹<span id="package_amount">0</span></div>
                                <div class="gt-sub">Settled: ₹<span id="main_settled_disp">0</span></div>
                            </div>
                            <div class="gt-item">
                                <div class="gt-label">🥊 PT Package</div>
                                <div class="gt-value">₹<span id="pt_package_amount">0</span></div>
                                <div class="gt-sub">Settled: ₹<span id="pt_settled_disp">0</span></div>
                            </div>
                            <div class="gt-item">
                                <div class="gt-label">🧘 Extra Classes</div>
                                <div class="gt-value">₹<span id="class_package_amount">0</span></div>
                                <div class="gt-sub">Settled: ₹<span id="class_settled_disp">0</span></div>
                            </div>
                            <div class="gt-item">
                                <div class="gt-label">⚡ Other Services</div>
                                <div class="gt-value">₹<span id="service_package_amount">0</span></div>
                                <div class="gt-sub">Settled: ₹<span id="service_settled_disp">0</span></div>
                            </div>
                        </div>
                        <div class="gt-divider"></div>
                        <div class="gt-grid">
                            <div class="gt-item">
                                <div class="gt-label">💰 Total Package Price</div>
                                <div class="gt-value" style="font-size:26px;">₹<span id="total_package_amount">0</span></div>
                            </div>
                            <div class="gt-item">
                                <div class="gt-label">✅ Total Settlement</div>
                                <div class="gt-value" style="font-size:26px;color:#86efac;">₹<span id="total_settled_amount">0</span></div>
                                <div class="gt-sub" style="color:#fde68a;" id="balance_due_txt"></div>
                            </div>
                        </div>
                    </div>

                    <!-- ── HIDDEN FIELDS (legacy + totals) ── -->
                    <input type="hidden" name="settlement_amount" id="settlement_amount" value="0">
                    <input type="hidden" name="deposit_amount"    id="deposit_amount"    value="0">
                    <input type="hidden" name="payment_method"    id="payment_method"    value="">
                    <input type="hidden" name="final_amount"      id="final_amount"      value="0">

                    <!-- ── GST ── -->
                    <div class="gst-toggle-row">
                        <input type="checkbox" name="is_gst" id="is_gst" onclick="is_gst_exist()">
                        <label for="is_gst">🧾 Add GST Details (optional)</label>
                        <span style="font-size:11px;color:var(--text-3);">Check if GST invoice is required</span>
                    </div>
                    <div class="gst_detail_box sec sec-red" style="display:none; margin-bottom:16px;">
                        <div class="sec-head"><div class="sec-icon">🧾</div><h5 class="sec-title">GST Invoice Details</h5></div>
                        <div class="sec-body">
                            <div class="row">
                                <div class="col-md-6 form-group">{{ Form::label('company_name',__('message.company_name').' <span class="text-danger">*</span>',['class'=>'lbl'],false) }}{{ Form::text('company_name',old('company_name'),['class'=>'form-control','placeholder'=>'Company name']) }}</div>
                                <div class="col-md-6 form-group">{{ Form::label('gst_number',__('message.gst_number').' <span class="text-danger">*</span>',['class'=>'lbl'],false) }}{{ Form::text('gst_number',old('gst_number'),['class'=>'form-control','placeholder'=>'22AAAAA0000A1Z5']) }}</div>
                                <div class="col-md-3 form-group"><span class="lbl">CGST %</span><input type="number" name="cgst_persent" id="cgst_persent" class="form-control" value="9" step="0.01" onchange="update_deposit_amount()"></div>
                                <div class="col-md-3 form-group"><span class="lbl">SGST %</span><input type="number" name="sgst_persent" id="sgst_persent" class="form-control" value="9" step="0.01" onchange="update_deposit_amount()"></div>
                                <div class="col-md-6 form-group">{{ Form::label('details',__('message.details').' <span class="text-danger">*</span>',['class'=>'lbl'],false) }}{{ Form::text('details',old('details'),['class'=>'form-control','placeholder'=>'Details']) }}</div>
                                <div class="col-md-12 form-group">{{ Form::label('address',__('message.address').' <span class="text-danger">*</span>',['class'=>'lbl'],false) }}{{ Form::text('address',old('address'),['class'=>'form-control','placeholder'=>'Billing address']) }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- ── PAYMENT HISTORY (shown on edit) ── -->
                    @if(isset($id) && isset($paymentHistory) && count($paymentHistory))
                    <div class="sec sec-green" style="margin-bottom:16px;">
                        <div class="sec-head"><div class="sec-icon">🕐</div><h5 class="sec-title">Payment History</h5></div>
                        <div style="padding:0;">
                            <table class="history-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        <th>Package Type</th>
                                        <th>Full Price</th>
                                        <th>Settlement</th>
                                        <th>Deposit</th>
                                        <th>Method</th>
                                        <th>Txn ID</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($paymentHistory as $i => $ph)
                                    <tr>
                                        <td>{{ $i+1 }}</td>
                                        <td>{{ \Carbon\Carbon::parse($ph->payment_date)->format('d M Y') }}</td>
                                        <td>
                                            @if($ph->package_type == 'main')     <span class="badge-pkg badge-main">Main Gym</span>
                                            @elseif($ph->package_type == 'pt')   <span class="badge-pkg badge-pt">PT</span>
                                            @elseif($ph->package_type == 'class')<span class="badge-pkg badge-class">Class</span>
                                            @else                                <span class="badge-pkg badge-service">Service</span>
                                            @endif
                                        </td>
                                        <td>₹{{ number_format($ph->full_price,2) }}</td>
                                        <td>₹{{ number_format($ph->settlement_amount,2) }}</td>
                                        <td>₹{{ number_format($ph->deposit_amount,2) }}</td>
                                        <td style="text-transform:capitalize;">{{ $ph->payment_method }}</td>
                                        <td style="font-family:var(--mono);font-size:11px;">{{ $ph->transaction_id ?: '—' }}</td>
                                        <td>
                                            @if($ph->payment_status == 'paid')       <span class="badge-paid">Paid</span>
                                            @elseif($ph->payment_status == 'partial')<span class="badge-partial">Partial</span>
                                            @else                                     <span class="badge-pending">Pending</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif

                    <hr>
                    {{ Form::submit(__('message.save'), ['class'=>'btn btn-md btn-primary float-end','style'=>'padding:10px 30px;font-size:13px;letter-spacing:.4px;']) }}
                </div><!-- end .paymentInfo -->

            </div><!-- card-body -->
        </div><!-- card -->
    </div><!-- col -->
</div><!-- row -->
{!! Form::close() !!}
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
/* =========================================================
   ATF GYM — Payment Logic
   All original functions preserved + new per-package logic
========================================================= */

// ── ORIGINAL FUNCTIONS (untouched) ──────────────────────

function update_package_expiry() {
    var selectedOption = $('.package_id').find(':selected');
    var month_count    = selectedOption.data('month');
    var date           = $('#subscription_start_date').val();
    if (month_count && date) {
        var d = new Date(date);
        d.setMonth(d.getMonth() + month_count);
        $('#subscription_end_date').val(convertToYMD(d));
    }
    var price = selectedOption.data('price') || 0;
    $('#package_amount').text(price);
    refreshPaymentAmounts();
}

function convertToYMD(dateString) {
    var date  = new Date(dateString);
    var year  = date.getFullYear();
    var month = String(date.getMonth() + 1).padStart(2, '0');
    var day   = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

function get_trainer() {
    var gym_id = $('#gym_id').val();
    $.ajax({
        url: '{{url("/get-trainer-according-gym")}}?gym_id=' + gym_id,
        type: 'GET', dataType: 'JSON',
        success: function(res) {
            var selectedTrainer = $('#trainer_id').data('selected') || '';
            var html = '<option value="">Select Trainer</option>';
            $.each(res.data, function(key, value) {
                var selected = String(value.id) === String(selectedTrainer) ? ' selected' : '';
                html += '<option value="' + value.id + '"' + selected + '>' + value.first_name + '</option>';
            });
            $('#trainer_id').html(html);
            get_package(gym_id);
        }
    });
}

function get_package(gym_id) {
    $.ajax({
        url: '{{url("/get-package-according-gym")}}?gym_id=' + gym_id,
        type: 'GET', dataType: 'JSON',
        success: function(resp) {
            var selectedMainPackage = $('#package_id').data('selected') || '';
            var html2 = '<option value="">Select Package</option>';
            $.each(resp.data, function(key, value) {
                var selected = String(value.id) === String(selectedMainPackage) ? ' selected' : '';
                html2 += '<option value="' + value.id + '" data-month="' + value.duration + '" data-price="' + value.price + '"' + selected + '>' + value.name + ' (' + value.duration + ') — ₹' + value.price + '</option>';
            });
            $('#package_id').html(html2).trigger('change');
            populateCategoryPackages('#pt_package',         resp.categorized_packages ? resp.categorized_packages.pt    : [], 'Select PT Package');
            populateCategoryPackages('#extra_class_type',   resp.categorized_packages ? resp.categorized_packages.extra  : [], 'Select Class Package');
            populateCategoryPackages('#other_service_type', resp.categorized_packages ? resp.categorized_packages.other  : [], 'Select Service Package');
        }
    });
}

function populateCategoryPackages(selectId, packages, placeholder) {
    var selectedValue = $(selectId).data('selected') || '';
    var options = '<option value="">' + placeholder + '</option>';
    $.each(packages, function(index, pkg) {
        var selected = String(pkg.id) === String(selectedValue) ? ' selected' : '';
        options += '<option value="' + pkg.id + '" data-duration="' + pkg.duration + '" data-price="' + pkg.price + '"' + selected + '>' + pkg.name + ' (' + pkg.duration + ') — ₹' + pkg.price + '</option>';
    });
    $(selectId).html(options).trigger('change');
}

function normalizeAmount(value) {
    var amount = parseFloat(value);
    return isNaN(amount) ? 0 : amount;
}

function updateCategoryPackageAmount(packageSelector, amountInputSelector) {
    var selectedOption = $(packageSelector).find(':selected');
    var price = normalizeAmount(selectedOption.data('price'));
    $(amountInputSelector).val(price);
    return price;
}

function extractDurationInMonths(durationValue) {
    if (durationValue === undefined || durationValue === null || durationValue === '') return 0;
    var numericMatch   = String(durationValue).match(/\d+/);
    var numericDuration = numericMatch ? parseInt(numericMatch[0], 10) : NaN;
    return isNaN(numericDuration) ? 0 : numericDuration;
}

function updateCategoryPackageEndDate(packageSelector, startDateSelector, endDateSelector) {
    var selectedOption = $(packageSelector).find(':selected');
    var duration       = extractDurationInMonths(selectedOption.data('duration'));
    var startDate      = $(startDateSelector).val();
    if (!duration || !startDate) return;
    var calculatedDate = new Date(startDate);
    if (isNaN(calculatedDate.getTime())) return;
    calculatedDate.setMonth(calculatedDate.getMonth() + duration);
    $(endDateSelector).val(convertToYMD(calculatedDate));
}

// Original refreshPaymentAmounts — keeps #settlement_amount & #deposit_amount populated
function refreshPaymentAmounts() {
    var mainAmount    = normalizeAmount($('.package_id').find(':selected').data('price'));
    var ptAmount      = normalizeAmount($('#pt_amount').val());
    var classAmount   = normalizeAmount($('#extra_class_amount').val());
    var serviceAmount = normalizeAmount($('#other_service_amount').val());
    var totalAmount   = mainAmount + ptAmount + classAmount + serviceAmount;

    $('#package_amount').text(mainAmount);
    $('#pt_package_amount').text(ptAmount);
    $('#class_package_amount').text(classAmount);
    $('#service_package_amount').text(serviceAmount);
    $('#total_package_amount').text(totalAmount);

    // Legacy hidden fields
    $('#settlement_amount').val(totalAmount);
    $('#deposit_amount').val(totalAmount);
    $('#final_amount').val(totalAmount);

    // Price pills in Step 1
    showPricePill('main_price_pill',    'main_pkg_price',    mainAmount);
    showPricePill('pt_price_pill',      'pt_pkg_price',      ptAmount);
    showPricePill('class_price_pill',   'class_pkg_price',   classAmount);
    showPricePill('service_price_pill', 'service_pkg_price', serviceAmount);

    // Per-package settlement rows
    toggleSettleRow('main_settle_row',    'disp_main_full',    mainAmount,    'main_settlement_amount',    'main_deposit_amount');
    toggleSettleRow('pt_settle_row',      'disp_pt_full',      ptAmount,      'pt_settlement_amount',      'pt_deposit_amount');
    toggleSettleRow('class_settle_row',   'disp_class_full',   classAmount,   'class_settlement_amount',   'class_deposit_amount');
    toggleSettleRow('service_settle_row', 'disp_service_full', serviceAmount, 'service_settlement_amount', 'service_deposit_amount');

    // Show "no package" msg if nothing selected
    var anySelected = mainAmount > 0 || ptAmount > 0 || classAmount > 0 || serviceAmount > 0;
    $('#no_package_msg').toggle(!anySelected);

    recalcTotal();
}

function showPricePill(pillId, spanId, amount) {
    if (amount > 0) { $('#' + spanId).text(amount); $('#' + pillId).css('display','inline-flex'); }
    else            { $('#' + pillId).hide(); }
}

function toggleSettleRow(rowId, dispId, amount, settleId, depositId) {
    if (amount > 0) {
        $('#' + rowId).show();
        $('#' + dispId).text(amount);
        if (parseFloat($('#' + settleId).val()) === 0 || $('#' + settleId).val() === '') {
            $('#' + settleId).val(amount);
            $('#' + depositId).val(amount);
        }
    } else {
        $('#' + rowId).hide();
        $('#' + settleId).val(0);
        $('#' + depositId).val(0);
    }
}

// ── NEW: Recalculate grand totals from per-package fields ──
function recalcTotal() {
    var mSettle = normalizeAmount($('#main_settlement_amount').val());
    var pSettle = normalizeAmount($('#pt_settlement_amount').val());
    var cSettle = normalizeAmount($('#class_settlement_amount').val());
    var sSettle = normalizeAmount($('#service_settlement_amount').val());
    var totalSettle = mSettle + pSettle + cSettle + sSettle;

    var totalFull = normalizeAmount($('#total_package_amount').text());
    var balance   = totalFull - totalSettle;

    $('#total_settled_amount').text(totalSettle);
    $('#main_settled_disp').text(mSettle);
    $('#pt_settled_disp').text(pSettle);
    $('#class_settled_disp').text(cSettle);
    $('#service_settled_disp').text(sSettle);

    if (balance > 0) {
        $('#balance_due_txt').text('Balance due: ₹' + balance.toFixed(2));
    } else if (balance < 0) {
        $('#balance_due_txt').text('⚠ Over-settled by ₹' + Math.abs(balance).toFixed(2));
    } else {
        $('#balance_due_txt').text('✓ Fully settled');
    }

    // Update legacy hidden fields from totals
    $('#settlement_amount').val(totalSettle);
    $('#deposit_amount').val(totalSettle);
    $('#final_amount').val(totalSettle);
}

// ── Payment method sub-fields per package ──
function toggleSubFields(prefix) {
    var method = $('#' + prefix + '_payment_method').val();
    $('#' + prefix + '_tx_box').hide();
    $('#' + prefix + '_partial_box').hide();
    $('#' + prefix + '_cheque_box').hide();

    if (method === 'online')  { $('#' + prefix + '_tx_box').show(); }
    if (method === 'partial') { $('#' + prefix + '_tx_box').show(); $('#' + prefix + '_partial_box').show(); }
    if (method === 'cheque')  { $('#' + prefix + '_cheque_box').show(); }

    // Update legacy hidden payment_method (use main package's choice as primary)
    if (prefix === 'main') { $('#payment_method').val(method); }
}

// Legacy functions (kept as-is)
function selectPaymentMethod() {
    var paymentMethod = document.getElementById('payment_method').value;
    if (paymentMethod === 'online')       { $(".transactionDetail").show(); $(".partial").hide(); }
    else if (paymentMethod === 'partial') { $(".transactionDetail").show(); $(".partial").show(); }
    else                                  { $(".transactionDetail").hide(); $(".partial").hide(); }
}

function showPaymentDiv() {
    
    
  var username = $('input[name="username"]').val();
    var password = $('input[name="password"]').val();
    var phone    = $('#phone_number').val();
    var email    = $('input[name="email"]').val();
    var package_id = $('#package_id').val();

    if(!username){ alert('Enter Username'); return false; }
    if(!password){ alert('Enter Password'); return false; }
    if(!phone || phone.length !== 10){ alert('Enter valid 10 digit mobile'); return false; }
    if(!email || !email.includes('@')){ alert('Enter valid email'); return false; }
    if(!package_id){ alert('Select main package'); return false; }


    // move to step 2
    $(".userInfo").hide();
    $(".paymentInfo").show();
    $(".void-back").show();
    $(".void-fwd").hide();

    refreshPaymentAmounts();// refresh when entering payment step
}

function backToUserInfo() {
    $(".userInfo").show();
    $(".paymentInfo").hide();
    $(".void-fwd").show();
    $(".void-back").hide();
}

function is_gst_exist() {
    if ($("#is_gst").is(":checked")) { $('.gst_detail_box').show(); }
    else                             { $('.gst_detail_box').hide(); }
}

function update_deposit_amount() {
    var settlement_amount = parseFloat($('#settlement_amount').val());
    var cgst_persent      = parseFloat($('#cgst_persent').val()) || 0;
    var sgst_persent      = parseFloat($('#sgst_persent').val()) || 0;
    var total_gst         = cgst_persent + sgst_persent;
    var grand_total       = settlement_amount + (settlement_amount * total_gst / 100);
    $('#deposit_amount').val(grand_total);
    $('#final_amount').val(grand_total);
}

function set_final_amount() {
    var settlement_amount = parseFloat($('#settlement_amount').val());
    var package_mount     = parseFloat($('#total_package_amount').text()) || 0;
    if (settlement_amount > package_mount) {
        alert('Settlement Amount cannot be greater than package amount');
        $('#settlement_amount').val(package_mount);
        settlement_amount = parseFloat($('#settlement_amount').val());
    }
    $('#deposit_amount').val(settlement_amount);
    $('#final_amount').val(settlement_amount);
}

// ── INIT ──
$(document).ready(function() {
    $(".paymentInfo").hide();
    $(".void-back").hide();
    get_trainer();

    $('#pt_package, #pt_start_date').on('change', function() {
        updateCategoryPackageEndDate('#pt_package', '#pt_start_date', '#pt_end_date');
        updateCategoryPackageAmount('#pt_package', '#pt_amount');
        refreshPaymentAmounts();
    });
    $('#extra_class_type, #extra_class_start_date').on('change', function() {
        updateCategoryPackageEndDate('#extra_class_type', '#extra_class_start_date', '#extra_class_end_date');
        updateCategoryPackageAmount('#extra_class_type', '#extra_class_amount');
        refreshPaymentAmounts();
    });
    $('#other_service_type, #other_service_start_date').on('change', function() {
        updateCategoryPackageEndDate('#other_service_type', '#other_service_start_date', '#other_service_end_date');
        updateCategoryPackageAmount('#other_service_type', '#other_service_amount');
        refreshPaymentAmounts();
    });
    $('#package_id').on('change', function() { refreshPaymentAmounts(); });

    updateCategoryPackageEndDate('#pt_package', '#pt_start_date', '#pt_end_date');
    updateCategoryPackageEndDate('#extra_class_type', '#extra_class_start_date', '#extra_class_end_date');
    updateCategoryPackageEndDate('#other_service_type', '#other_service_start_date', '#other_service_end_date');
    updateCategoryPackageAmount('#pt_package', '#pt_amount');
    updateCategoryPackageAmount('#extra_class_type', '#extra_class_amount');
    updateCategoryPackageAmount('#other_service_type', '#other_service_amount');
    refreshPaymentAmounts();
});






</script>

<script>
document.addEventListener("DOMContentLoaded", function() {

    // force flatpickr (works even if system uses something else)
    if (typeof flatpickr !== "undefined") {

        flatpickr("#registration_date", {
            dateFormat: "Y-m-d",
            maxDate: null,   // ✅ allows past
            allowInput: true
        });

    } else {

        // fallback (manual typing allowed)
        var input = document.getElementById('registration_date');
        input.removeAttribute('readonly');

    }

});
</script>
<script>
document.addEventListener("DOMContentLoaded", function() {

    setTimeout(function(){

        document.querySelectorAll('.datepicker').forEach(function(el){

            if (el._flatpickr) {
                // ONLY remove restriction (don’t destroy)
                el._flatpickr.set('minDate', null);
            }

        });

    }, 500); // wait for system load

});
</script>
</x-app-layout>