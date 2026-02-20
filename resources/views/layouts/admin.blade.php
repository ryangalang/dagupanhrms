<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>@yield('title','Admin') · LGU Dagupan HRMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans:    ['Inter', 'sans-serif'],
                        display: ['Playfair Display', 'Georgia', 'serif'],
                    },
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    @stack('styles')
</head>
<body class="bg-gray-100 text-gray-800 font-sans min-h-screen flex flex-col">

{{-- Flash --}}
@if(session('success'))
<div id="flash" class="fixed top-4 right-4 z-[99] flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 px-5 py-3 rounded-xl shadow-lg text-sm max-w-xs">
    <i data-lucide="check-circle-2" class="w-4 h-4 text-green-600 shrink-0"></i>
    <span>{{ session('success') }}</span>
    <button onclick="document.getElementById('flash').remove()" class="ml-auto text-green-400 hover:text-green-600">
        <i data-lucide="x" class="w-3.5 h-3.5"></i>
    </button>
</div>
<script>setTimeout(()=>document.getElementById('flash')?.remove(),4500)</script>
@endif

@if(session('error'))
<div id="flash-err" class="fixed top-4 right-4 z-[99] flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-5 py-3 rounded-xl shadow-lg text-sm max-w-xs">
    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
    <span>{{ session('error') }}</span>
</div>
<script>setTimeout(()=>document.getElementById('flash-err')?.remove(),4500)</script>
@endif

{{-- TOP HEADER --}}
<header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-5 lg:px-7 sticky top-0 z-40 shadow-sm shrink-0">
    <div class="flex items-center gap-3.5">
        <button id="sb-toggle" class="lg:hidden p-2 rounded-lg hover:bg-gray-100 transition-colors">
            <i data-lucide="menu" class="w-5 h-5 text-gray-600"></i>
        </button>
        <div class="w-9 h-9 rounded-lg bg-blue-700 flex items-center justify-center font-display font-bold text-sm text-white shadow">D</div>
        <div class="leading-tight">
            <p class="font-semibold text-gray-900 text-[15px]">HR Management System</p>
            <p class="text-[10px] text-gray-400 uppercase tracking-widest">City Government of Dagupan</p>
        </div>
    </div>
    <div class="flex items-center gap-3">
        <span class="hidden sm:flex items-center gap-1.5 text-[11px] text-green-700 bg-green-50 border border-green-200 px-3 py-1 rounded-full font-medium">
            <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>Live
        </span>
        <div class="hidden sm:block text-right">
            <p class="text-sm font-semibold text-gray-800 leading-tight">{{ Auth::user()->name }}</p>
            <p class="text-[11px] text-gray-400 capitalize">{{ str_replace('_',' ', Auth::user()->role) }}</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex items-center gap-1.5 px-3 py-2 rounded-lg text-gray-500 hover:bg-gray-100 text-sm transition-colors">
                <i data-lucide="log-out" class="w-4 h-4"></i>
                <span class="hidden sm:inline">Logout</span>
            </button>
        </form>
    </div>
</header>

<div class="flex flex-1">

    {{-- SIDEBAR --}}
    <aside id="sidebar"
           class="w-56 shrink-0 bg-white border-r border-gray-200 flex flex-col
                  fixed lg:sticky top-16 h-[calc(100vh-4rem)] overflow-y-auto
                  -translate-x-full lg:translate-x-0 transition-transform duration-200 z-30 shadow-sm">
        <nav class="flex-1 py-4">
            <p class="px-4 text-[10px] font-semibold text-gray-400 uppercase tracking-widest mb-1.5 mt-2">Main</p>

            <a href="{{ route('admin.dashboard') }}"
               class="nav-link {{ request()->routeIs('admin.dashboard') ? 'nav-active' : '' }}">
                <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Dashboard
            </a>
            <a href="{{ route('admin.applications.index') }}"
               class="nav-link {{ request()->routeIs('admin.applications.index') ? 'nav-active' : '' }}">
                <i data-lucide="users" class="w-4 h-4"></i> All Applicants
            </a>
            <a href="{{ route('admin.applications.rankings') }}"
               class="nav-link {{ request()->routeIs('admin.applications.rankings') ? 'nav-active' : '' }}">
                <i data-lucide="trophy" class="w-4 h-4"></i> Rankings
            </a>
            <a href="{{ route('admin.positions.index') }}"
               class="nav-link {{ request()->routeIs('admin.positions.*') ? 'nav-active' : '' }}">
                <i data-lucide="briefcase" class="w-4 h-4"></i> Positions
            </a>

            <div class="border-t border-gray-100 my-3 mx-4"></div>

            <p class="px-4 text-[10px] font-semibold text-gray-400 uppercase tracking-widest mb-1.5">Tools</p>

            <a href="{{ route('admin.applications.export') }}" target="_blank" class="nav-link">
                <i data-lucide="download" class="w-4 h-4"></i> Export CSV
            </a>
            <a href="{{ route('apply.index') }}" target="_blank" class="nav-link">
                <i data-lucide="external-link" class="w-4 h-4"></i> Application Portal
            </a>
            <a href="{{ route('home') }}" target="_blank" class="nav-link">
                <i data-lucide="home" class="w-4 h-4"></i> Landing Page
            </a>
        </nav>
        <div class="p-4 border-t border-gray-100 text-center text-[11px] text-gray-400">
            HRMS v1.0 &middot; HRMO Dagupan
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <main class="flex-1 p-5 lg:p-8 min-w-0 overflow-auto">
        @yield('content')
    </main>
</div>

<style>
.nav-link {
    display:flex; align-items:center; gap:10px;
    padding:9px 16px; font-size:13px; font-weight:500;
    color:#6b7280; border-left:3px solid transparent;
    transition:all .15s; text-decoration:none;
}
.nav-link:hover { background:#f9fafb; color:#111827; }
.nav-active { background:#eff6ff; border-left-color:#2563eb; color:#1d4ed8; font-weight:600; }
</style>

<script>
document.getElementById('sb-toggle')?.addEventListener('click', () => {
    document.getElementById('sidebar').classList.toggle('-translate-x-full');
});
document.addEventListener('DOMContentLoaded', () => lucide.createIcons());
window.initIcons = () => lucide.createIcons();
</script>
@stack('scripts')
</body>
</html>