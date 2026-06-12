<x-app-layout :assets="$assets ?? []">
    <div>
        <div class="row">
            <div class="col-xl-12 col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div class="header-title">
                            <h4 class="card-title">{{ $pageTitle }} ({{ __('message.user_wise') }})</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="{{ route('admin.daily-sales-report') }}">
                            <div class="row align-items-end">
                                <div class="col-md-3">
                                    <label class="form-label">{{ __('message.date') }}</label>
                                    <div class="col-md-3">
                                        <label class="form-label">Start Date</label>
                                        <input type="date" name="start_date" class="form-control" value="{{ $startDate }}" required></div>
</div>
    

<div class="col-md-3">
    <label class="form-label">End Date</label>
    <input type="date" name="end_date" class="form-control" value="{{ $endDate }}" required>
</div>
                                </div>
                                <div class="col-md-3 mt-3 mt-md-0">
                                    <label class="form-label">{{ __('message.gym') }}</label>
                                    <select name="gym_id" class="form-control select2js">
                                        <option value="">All Branches</option>
                                        @foreach($gymOptions as $gymId => $gymTitle)
                                            <option value="{{ $gymId }}" {{ (string) $selectedGymId === (string) $gymId ? 'selected' : '' }}>
                                                {{ $gymTitle }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 mt-3 mt-md-0">
                                    <label class="form-label">{{ __('message.user') }}</label>
                                    <select name="user_id" class="form-control select2js">
                                        <option value="">All Users</option>
                                        @foreach($userOptions as $userId => $userName)
                                            <option value="{{ $userId }}" {{ (string) $selectedUserId === (string) $userId ? 'selected' : '' }}>
                                                {{ $userName }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 mt-3 mt-md-0">
                                    <button type="submit" class="btn btn-sm btn-primary">{{ __('message.search') }}</button>
                                    <a href="{{ route('admin.daily-sales-report') }}" class="btn btn-sm btn-secondary">{{ __('message.reset') }}</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 col-lg-2">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-1">{{ __('message.total_users') }}</h6>
                        <h4 class="mb-0">{{ $summary['total_users'] }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-2">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-1">{{ __('message.total_transactions') }}</h6>
                        <h4 class="mb-0">{{ $summary['total_transactions'] }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-2">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-1">{{ __('message.total_amount') }}</h6>
                        <h4 class="mb-0">{{ number_format((float) $summary['total_amount'], 2) }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-2">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-1">{{ __('message.cash') }}</h6>
                        <h4 class="mb-0">{{ number_format((float) $summary['cash_amount'], 2) }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-2">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-1">{{ __('message.online') }}</h6>
                        <h4 class="mb-0">{{ number_format((float) $summary['online_amount'], 2) }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-2">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-1">{{ __('message.other') }}</h6>
                        <h4 class="mb-0">{{ number_format((float) $summary['other_amount'], 2) }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12 col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <div class="header-title">
                            <h4 class="card-title">{{ $pageTitle }} ({{ __('message.user_wise') }})</h4>
                        </div>
                    </div>
                    <div class="card-body px-0">
                        <div class="table-responsive">
                            <table class="table table-striped w-100">
                                <thead>
                                    <tr>
                                        <th>{{ __('message.srno') }}</th>
                                        <th>{{ __('message.name') }}</th>
                                        <th>{{ __('message.email') }}</th>
                                        <th>{{ __('message.phone_number') }}</th>
                                        <th>{{ __('message.total_transactions') }}</th>
                                        <th>{{ __('message.cash') }}</th>
                                        <th>{{ __('message.online') }}</th>
                                        <th>{{ __('message.other') }}</th>
                                        <th>{{ __('message.total_amount') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($salesRows as $index => $row)
                                        @php
                                            $userName = trim($row->display_name ?: ($row->first_name . ' ' . $row->last_name));
                                        @endphp
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $userName !== '' ? $userName : '-' }}</td>
                                            <td>{{ $row->email ?: '-' }}</td>
                                            <td>{{ $row->phone_number ?: '-' }}</td>
                                            <td>{{ $row->total_transactions }}</td>
                                            <td>{{ number_format((float) $row->cash_amount, 2) }}</td>
                                            <td>{{ number_format((float) $row->online_amount, 2) }}</td>
                                            <td>{{ number_format((float) $row->other_amount, 2) }}</td>
                                            <td>{{ number_format((float) $row->total_amount, 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center py-4">No sales found for selected date range.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
