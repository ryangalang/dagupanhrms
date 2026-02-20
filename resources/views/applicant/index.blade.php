@extends('layouts.app')
@section('title','Job Vacancies')

@section('content')

{{-- Nav --}}
<nav class="bg-white border-b border-gray-200 shadow-sm sticky top-0 z-30">
    <div class="max-w-4xl mx-auto px-5 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-blue-700 flex items-center justify-center font-bold text-white text-sm">D</div>
            <div>
                <p class="font-semibold text-gray-900 text-sm leading-tight">City Government of Dagupan</p>
                <p class="text-[10px] text-gray-400 uppercase tracking-widest">HRMO · Job Vacancies</p>
            </div>
        </div>
        <a href="{{ route('home') }}"
           class="flex items-center gap-1.5 text-sm text-gray-500 hover:text-blue-600 transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Home
        </a>
    </div>
</nav>

{{-- Hero --}}
<div class="bg-blue-700 text-white">
    <div class="max-w-4xl mx-auto px-5 py-10 text-center">
        <h1 class="font-display text-3xl font-bold mb-1">Job Vacancies</h1>
        <p class="text-blue-200 text-sm">Online Application Portal — Human Resource Management Office</p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-5 py-10">

    {{-- Open Positions --}}
    @if($openPositions->count())
    <div class="mb-10">
        <div class="flex items-center gap-2 mb-6">
            <i data-lucide="briefcase" class="w-5 h-5 text-blue-600"></i>
            <h2 class="text-lg font-bold text-gray-900">Open Vacancies</h2>
            <span class="bg-blue-100 text-blue-700 text-xs font-semibold px-2.5 py-0.5 rounded-full">{{ $openPositions->count() }} position{{ $openPositions->count()!=1?'s':'' }}</span>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            @foreach($openPositions as $pos)
            <a href="{{ route('apply.form', $pos) }}"
               class="group block bg-white border border-gray-200 hover:border-blue-300 hover:shadow-md rounded-2xl p-5 transition-all">
                <p class="font-mono text-[11px] text-blue-600 mb-1">{{ $pos->code_pub }}</p>
                <h3 class="font-semibold text-gray-900 group-hover:text-blue-700 transition-colors leading-snug mb-3">{{ $pos->position_title }}</h3>
                <div class="flex flex-wrap gap-2 mb-3">
                    <span class="text-[11px] bg-gray-100 text-gray-600 px-2 py-1 rounded-md font-medium">SG {{ $pos->salary_grade }}</span>
                    <span class="text-[11px] bg-gray-100 text-gray-600 px-2 py-1 rounded-md font-medium">₱{{ number_format($pos->monthly_salary,2) }}/mo</span>
                    <span class="text-[11px] bg-gray-100 text-gray-600 px-2 py-1 rounded-md">{{ $pos->place_of_assignment }}</span>
                </div>
                <p class="text-[11px] text-gray-500 mb-3">
                    <span class="font-medium text-gray-600">Eligibility:</span> {{ Str::limit($pos->eligibility_requirement,55) }}
                </p>
                <div class="flex items-center justify-between">
                    @if($pos->days_remaining <= 7 && $pos->days_remaining > 0)
                    <span class="flex items-center gap-1 text-[11px] text-amber-600 font-semibold">
                        <i data-lucide="alert-triangle" class="w-3 h-3"></i>
                        Closes in {{ $pos->days_remaining }} day{{ $pos->days_remaining!=1?'s':'' }}
                    </span>
                    @else
                    <span class="flex items-center gap-1 text-[11px] text-green-600 font-medium">
                        <i data-lucide="check-circle" class="w-3 h-3"></i>
                        Open until {{ $pos->date_expiration->format('M j, Y') }}
                    </span>
                    @endif
                    <span class="flex items-center gap-1 text-xs text-blue-600 font-semibold group-hover:gap-2 transition-all">
                        Apply <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @else
    <div class="text-center py-16 text-gray-400 bg-white border border-gray-200 rounded-2xl mb-10">
        <i data-lucide="briefcase" class="w-12 h-12 mx-auto mb-3 opacity-20"></i>
        <p class="font-semibold text-gray-500">No open vacancies at this time.</p>
        <p class="text-sm mt-1">Please check back later.</p>
    </div>
    @endif

    {{-- Closed Positions --}}
    @if($closedPositions->count())
    <div>
        <h2 class="text-sm font-semibold text-gray-400 mb-3 flex items-center gap-2">
            <i data-lucide="lock" class="w-4 h-4"></i> Closed Positions
        </h2>
        <div class="space-y-2">
            @foreach($closedPositions as $pos)
            <div class="flex items-center justify-between bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 opacity-60">
                <div>
                    <p class="font-mono text-[10px] text-gray-400">{{ $pos->code_pub }}</p>
                    <p class="text-sm text-gray-500 font-medium">{{ $pos->position_title }}</p>
                </div>
                <span class="text-[11px] bg-red-50 text-red-500 border border-red-100 px-2.5 py-1 rounded-md font-medium">Closed</span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Admin Link --}}
    <div class="mt-16 text-center border-t border-gray-100 pt-8">
        <a href="{{ route('login') }}" class="text-xs text-gray-400 hover:text-blue-600 transition-colors flex items-center justify-center gap-1.5">
            <i data-lucide="shield" class="w-3.5 h-3.5"></i> Admin Login
        </a>
    </div>
</div>
@endsection