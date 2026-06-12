<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50:  '#f0f7ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            500: '#0f4c81',
                            600: '#0b3d6b',
                            700: '#083055',
                            800: '#06243f',
                            900: '#041827',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter','ui-sans-serif','system-ui','sans-serif'],
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        [x-cloak]{display:none!important}
        body{font-family:'Inter',sans-serif}
        .sidebar-link{display:flex;align-items:center;gap:.75rem;padding:.625rem .875rem;border-radius:.5rem;color:#cbd5e1;font-size:.875rem;font-weight:500;transition:all .15s}
        .sidebar-link:hover{background:rgba(255,255,255,.08);color:#fff}
        .sidebar-link.active{background:#0b3d6b;color:#fff;box-shadow:0 1px 2px rgba(0,0,0,.2)}
        .sidebar-link svg{width:1.125rem;height:1.125rem;flex-shrink:0}
        .sidebar-section{padding:0 .875rem;font-size:.7rem;text-transform:uppercase;letter-spacing:.08em;color:#64748b;font-weight:600;margin:1rem 0 .5rem}
        .kpi-card{background:#fff;border-radius:.75rem;padding:1.25rem;box-shadow:0 1px 3px rgba(0,0,0,.05);border:1px solid #eef2f7}
        table.data{width:100%;border-collapse:collapse}
        table.data thead th{text-align:left;font-size:.75rem;text-transform:uppercase;letter-spacing:.04em;color:#64748b;font-weight:600;padding:.75rem 1rem;background:#f8fafc;border-bottom:1px solid #e2e8f0}
        table.data tbody td{padding:.875rem 1rem;border-bottom:1px solid #f1f5f9;font-size:.875rem;color:#0f172a}
        table.data tbody tr:hover{background:#f8fafc}
        .btn{display:inline-flex;align-items:center;gap:.5rem;padding:.5rem 1rem;border-radius:.5rem;font-weight:500;font-size:.875rem;transition:all .15s;cursor:pointer;border:1px solid transparent}
        .btn-primary{background:#0f4c81;color:#fff}
        .btn-primary:hover{background:#0b3d6b}
        .btn-secondary{background:#fff;color:#0f172a;border-color:#e2e8f0}
        .btn-secondary:hover{background:#f8fafc}
        .btn-danger{background:#dc2626;color:#fff}
        .btn-danger:hover{background:#b91c1c}
        .btn-sm{padding:.375rem .75rem;font-size:.8125rem}
        .input, .select, .textarea{width:100%;border:1px solid #cbd5e1;border-radius:.5rem;padding:.5rem .75rem;font-size:.875rem;background:#fff}
        .input:focus, .select:focus, .textarea:focus{outline:none;border-color:#0f4c81;box-shadow:0 0 0 3px rgba(15,76,129,.15)}
        .label{font-size:.8125rem;font-weight:500;color:#334155;margin-bottom:.375rem;display:block}
        .badge{display:inline-flex;align-items:center;padding:.125rem .5rem;border-radius:9999px;font-size:.75rem;font-weight:500}
        .badge-green{background:#dcfce7;color:#166534}
        .badge-yellow{background:#fef3c7;color:#92400e}
        .badge-red{background:#fee2e2;color:#991b1b}
        .badge-gray{background:#f1f5f9;color:#475569}
        .badge-blue{background:#dbeafe;color:#1e40af}
        .card{background:#fff;border-radius:.75rem;box-shadow:0 1px 3px rgba(0,0,0,.05);border:1px solid #eef2f7}
    </style>
    @stack('head')
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen">
<div class="flex min-h-screen">
    <aside class="w-64 bg-brand-900 text-slate-200 flex-shrink-0 hidden lg:flex flex-col">
        <div class="px-5 py-5 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-brand-500 flex items-center justify-center text-white font-bold">Q</div>
                <div>
                    <div class="text-white font-semibold leading-tight">{{ config('app.name') }}</div>
                    <div class="text-xs text-slate-400">Windows &amp; Doors</div>
                </div>
            </div>
        </div>
        <nav class="flex-1 py-3 overflow-y-auto">
            <div class="px-3 space-y-1">
                <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3v-6h6v6h3a1 1 0 001-1V10"/></svg>
                    Dashboard
                </a>
                <a href="{{ route('quotations.index') }}" class="sidebar-link {{ request()->routeIs('quotations.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Quotations
                </a>
                <a href="{{ route('customers.index') }}" class="sidebar-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-5a4 4 0 11-8 0 4 4 0 018 0zm6 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    Customers
                </a>
            </div>

            @auth
                @if(auth()->user()->isAdmin())
                    <div class="sidebar-section">Admin</div>
                    <div class="px-3 space-y-1">
                        <a href="{{ route('admin.pricing.index') }}" class="sidebar-link {{ request()->routeIs('admin.pricing.*') ? 'active' : '' }}">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8v8m0 0v2m0-10V6m-9 6a9 9 0 1118 0 9 9 0 01-18 0z"/></svg>
                            Pricing Sheet
                        </a>
                        <a href="{{ route('admin.settings.edit') }}" class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317a1 1 0 011.35 0l1.216 1.09a1 1 0 00.7.258l1.634-.078a1 1 0 011.004.777l.356 1.598a1 1 0 00.455.61l1.41.816a1 1 0 01.36 1.365l-.84 1.41a1 1 0 000 .956l.84 1.41a1 1 0 01-.36 1.365l-1.41.816a1 1 0 00-.455.61l-.356 1.598a1 1 0 01-1.004.777l-1.634-.078a1 1 0 00-.7.258l-1.216 1.09a1 1 0 01-1.35 0l-1.216-1.09a1 1 0 00-.7-.258l-1.634.078a1 1 0 01-1.004-.777l-.356-1.598a1 1 0 00-.455-.61l-1.41-.816a1 1 0 01-.36-1.365l.84-1.41a1 1 0 000-.956l-.84-1.41a1 1 0 01.36-1.365l1.41-.816a1 1 0 00.455-.61l.356-1.598a1 1 0 011.004-.777l1.634.078a1 1 0 00.7-.258l1.216-1.09z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Company &amp; Rules
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197"/></svg>
                            Users
                        </a>
                        <a href="{{ route('admin.approvals.index') }}" class="sidebar-link {{ request()->routeIs('admin.approvals.*') ? 'active' : '' }}">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            Approvals
                            @php $pending = \App\Models\CustomerChangeRequest::where('status','pending')->count() + \App\Models\QuotationEditRequest::where('status','pending')->count(); @endphp
                            @if($pending)
                                <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-0.5">{{ $pending }}</span>
                            @endif
                        </a>
                    </div>
                @endif
            @endauth
        </nav>
        <div class="px-4 py-4 border-t border-white/10">
            @auth
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-brand-500 flex items-center justify-center text-white font-semibold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-white text-sm font-medium truncate">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-slate-400 capitalize">{{ auth()->user()->role }}</div>
                    </div>
                </div>
            @endauth
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200 px-6 h-16 flex items-center justify-between sticky top-0 z-30">
            <div>
                <h1 class="text-lg font-semibold text-slate-800">@yield('page-title', View::getSection('title') ?? 'Dashboard')</h1>
                @hasSection('subtitle')<div class="text-xs text-slate-500">@yield('subtitle')</div>@endif
            </div>
            <div class="flex items-center gap-3">
                @yield('actions')
                @auth
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="btn btn-secondary btn-sm">Log out</button>
                    </form>
                @endauth
            </div>
        </header>

        <main class="p-6 flex-1">
            @if (session('success'))
                <div class="mb-4 bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 text-sm">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 bg-red-50 border border-red-200 text-red-800 rounded-lg px-4 py-3 text-sm">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-800 rounded-lg px-4 py-3 text-sm">
                    <div class="font-medium mb-1">Please fix the following:</div>
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
