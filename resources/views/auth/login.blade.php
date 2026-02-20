@extends('layouts.app')
@section('title','Admin Login')

@section('content')
<div class="min-h-screen bg-gray-50 flex items-center justify-center px-4">
    <div class="w-full max-w-md">

        {{-- Logo --}}
        <div class="text-center mb-8">
            <div class="w-14 h-14 rounded-2xl bg-blue-700 flex items-center justify-center font-display font-bold text-2xl text-white mx-auto mb-4 shadow-lg">D</div>
            <h1 class="font-display text-2xl font-bold text-gray-900">City Government of Dagupan</h1>
            <p class="text-sm text-gray-500 mt-1">Human Resource Management Office</p>
        </div>

        {{-- Card --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-blue-700 px-6 py-4 flex items-center gap-2.5">
                <i data-lucide="shield-check" class="w-5 h-5 text-blue-200"></i>
                <h2 class="font-semibold text-white text-base">Admin Sign In</h2>
            </div>
            <div class="p-6">
                <form method="POST" action="{{ route('login.submit') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Email Address</label>
                        <div class="relative">
                            <i data-lucide="mail" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"></i>
                            <input type="email" name="email" value="{{ old('email') }}" autofocus required
                                   placeholder="admin@dagupan.gov.ph"
                                   class="w-full border {{ $errors->has('email') ? 'border-red-400 bg-red-50' : 'border-gray-300 bg-white' }} rounded-lg pl-10 pr-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition-colors"/>
                        </div>
                        @error('email')
                        <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                            <i data-lucide="alert-circle" class="w-3 h-3"></i>{{ $message }}
                        </p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Password</label>
                        <div class="relative">
                            <i data-lucide="lock" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"></i>
                            <input type="password" name="password" required placeholder="••••••••"
                                   class="w-full border {{ $errors->has('password') ? 'border-red-400 bg-red-50' : 'border-gray-300 bg-white' }} rounded-lg pl-10 pr-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition-colors"/>
                        </div>
                        @error('password')
                        <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                            <i data-lucide="alert-circle" class="w-3 h-3"></i>{{ $message }}
                        </p>
                        @enderror
                    </div>

                    <label class="flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500 accent-blue-600"/>
                        <span class="text-sm text-gray-600">Remember me</span>
                    </label>

                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2 py-3 rounded-xl font-semibold text-sm bg-blue-700 text-white hover:bg-blue-800 transition-colors shadow-sm">
                        <i data-lucide="log-in" class="w-4 h-4"></i> Sign In to Dashboard
                    </button>
                </form>

                <div class="mt-5 pt-5 border-t border-gray-100 text-center">
                    <a href="{{ route('home') }}" class="text-sm text-gray-400 hover:text-blue-600 flex items-center justify-center gap-1.5 transition-colors">
                        <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back to Home
                    </a>
                </div>
            </div>
        </div>

        <p class="text-center text-xs text-gray-400 mt-4">
            admin@dagupan.gov.ph &nbsp;·&nbsp; Admin@2024
        </p>
    </div>
</div>
@endsection