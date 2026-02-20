@extends('layouts.app')
@section('title','Welcome')

@section('content')

{{-- Nav --}}
<nav class="bg-white border-b border-gray-200 shadow-sm">
    <div class="max-w-6xl mx-auto px-5 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-blue-700 flex items-center justify-center font-bold text-white text-sm">D</div>
            <div>
                <p class="font-semibold text-gray-900 text-sm leading-tight">City Government of Dagupan</p>
                <p class="text-[10px] text-gray-400 uppercase tracking-widest">HRMO</p>
            </div>
        </div>
        <a href="{{ route('login') }}"
           class="flex items-center gap-2 px-4 py-2 rounded-lg border border-blue-600 text-blue-700 hover:bg-blue-50 transition-colors text-sm font-medium">
            <i data-lucide="shield" class="w-4 h-4"></i> Admin Login
        </a>
    </div>
</nav>

{{-- Hero --}}
<div class="bg-gradient-to-br from-blue-700 to-blue-900 text-white">
    <div class="max-w-4xl mx-auto px-5 py-20 text-center">
        <div class="w-20 h-20 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center font-display font-bold text-3xl text-white mx-auto mb-6 shadow-xl">D</div>
        <h1 class="font-display text-4xl sm:text-5xl font-bold mb-3 leading-tight">
            City Government of Dagupan
        </h1>
        <p class="text-blue-200 text-lg mb-2">Human Resource Management Office</p>
        <p class="text-blue-300 text-sm mb-10 max-w-md mx-auto leading-relaxed">
            Online Job Application Portal — Apply for government positions quickly and easily.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('apply.index') }}"
               class="flex items-center gap-2 px-8 py-3.5 rounded-xl bg-white text-blue-700 font-bold text-base hover:bg-blue-50 transition-colors shadow-lg">
                <i data-lucide="briefcase" class="w-5 h-5"></i> View Job Vacancies
            </a>
            <a href="{{ route('login') }}"
               class="flex items-center gap-2 px-8 py-3.5 rounded-xl border-2 border-white/40 text-white hover:bg-white/10 transition-colors font-semibold text-base">
                <i data-lucide="lock" class="w-5 h-5"></i> Admin / HR Login
            </a>
        </div>
    </div>
</div>

{{-- Stats --}}
<div class="bg-white border-b border-gray-200">
    <div class="max-w-3xl mx-auto px-5 py-8 grid grid-cols-3 gap-6 text-center">
        <div>
            <p class="font-display text-4xl font-bold text-blue-700">15</p>
            <p class="text-xs text-gray-500 mt-1 uppercase tracking-wider font-medium">Open Vacancies</p>
        </div>
        <div class="border-x border-gray-100">
            <p class="font-display text-4xl font-bold text-blue-700">3</p>
            <p class="text-xs text-gray-500 mt-1 uppercase tracking-wider font-medium">Offices</p>
        </div>
        <div>
            <p class="font-display text-4xl font-bold text-blue-700">100%</p>
            <p class="text-xs text-gray-500 mt-1 uppercase tracking-wider font-medium">Online Process</p>
        </div>
    </div>
</div>

{{-- Features --}}
<div class="bg-gray-50 py-16">
    <div class="max-w-4xl mx-auto px-5">
        <h2 class="font-display text-2xl font-bold text-gray-900 text-center mb-10">How It Works</h2>
        <div class="grid sm:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 text-center">
                <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="file-text" class="w-6 h-6 text-blue-600"></i>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Fill Out Form</h3>
                <p class="text-sm text-gray-500 leading-relaxed">Complete your application in 4 simple steps online</p>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 text-center">
                <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="calculator" class="w-6 h-6 text-blue-600"></i>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Auto-Computed Score</h3>
                <p class="text-sm text-gray-500 leading-relaxed">PRIME-HRM rating calculated automatically</p>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 text-center">
                <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="check-circle" class="w-6 h-6 text-blue-600"></i>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Instant Confirmation</h3>
                <p class="text-sm text-gray-500 leading-relaxed">Get your reference number immediately after submitting</p>
            </div>
        </div>
    </div>
</div>

{{-- Footer --}}
<footer class="bg-white border-t border-gray-200 py-6 text-center text-sm text-gray-400">
    City Government of Dagupan &middot; Human Resource Management Office &middot; {{ now()->year }}
</footer>

@endsection