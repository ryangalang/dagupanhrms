@extends('layouts.admin')
@section('title','All Applicants')

@section('content')
<div class="space-y-5">

    {{-- Header --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">All Applicants</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ $applications->total() }} total records</p>
        </div>
        <a href="{{ route('admin.applications.export', request()->query()) }}"
           class="flex items-center gap-2 px-4 py-2 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-50 transition-colors text-sm font-medium">
            <i data-lucide="download" class="w-4 h-4"></i> Export CSV
        </a>
    </div>

    {{-- Filters --}}
    <form method="GET" class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 flex flex-wrap gap-3 items-center">
        <div class="relative flex-1 min-w-[180px] max-w-xs">
            <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"></i>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Search name, email, ref no..."
                   class="w-full border border-gray-300 rounded-lg pl-9 pr-4 py-2 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition-colors"/>
        </div>
        <select name="position_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-700 bg-white focus:outline-none focus:border-blue-500 min-w-[180px]">
            <option value="">All Positions</option>
            @foreach($positions as $p)
            <option value="{{ $p->id }}" {{ request('position_id')==$p->id?'selected':'' }}>
                {{ $p->code_pub }} – {{ Str::limit($p->position_title,28) }}
            </option>
            @endforeach
        </select>
        <select name="qs" class="border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-700 bg-white focus:outline-none focus:border-blue-500">
            <option value="">All QS</option>
            <option value="pass" {{ request('qs')=='pass'?'selected':'' }}>Met Q.S.</option>
            <option value="fail" {{ request('qs')=='fail'?'selected':'' }}>Not Met</option>
        </select>
        <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-700 bg-white focus:outline-none focus:border-blue-500">
            <option value="">All Stages</option>
            <option value="submitted"    {{ request('status')=='submitted'?'selected':''    }}>Submitted</option>
            <option value="under_review" {{ request('status')=='under_review'?'selected':'' }}>Under Review</option>
            <option value="shortlisted"  {{ request('status')=='shortlisted'?'selected':''  }}>Shortlisted</option>
            <option value="rejected"     {{ request('status')=='rejected'?'selected':''     }}>Not Qualified</option>
            <option value="hired"        {{ request('status')=='hired'?'selected':''        }}>For Appointment</option>
        </select>
        <button type="submit" class="flex items-center gap-1.5 px-4 py-2 rounded-lg bg-blue-700 text-white font-semibold text-sm hover:bg-blue-800 transition-colors">
            <i data-lucide="filter" class="w-3.5 h-3.5"></i> Filter
        </button>
        @if(request()->hasAny(['search','position_id','qs','status']))
        <a href="{{ route('admin.applications.index') }}"
           class="flex items-center gap-1 px-3 py-2 rounded-lg text-gray-400 hover:bg-gray-100 text-sm transition-colors">
            <i data-lucide="x" class="w-3.5 h-3.5"></i> Clear
        </a>
        @endif
    </form>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-left text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Ref. No.</th>
                        <th class="px-4 py-3 text-left text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Applicant</th>
                        <th class="px-4 py-3 text-left text-[11px] font-semibold text-gray-500 uppercase tracking-wider hidden md:table-cell">Position</th>
                        <th class="px-4 py-3 text-center text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Educ</th>
                        <th class="px-4 py-3 text-center text-[11px] font-semibold text-gray-500 uppercase tracking-wider hidden lg:table-cell">Train</th>
                        <th class="px-4 py-3 text-center text-[11px] font-semibold text-gray-500 uppercase tracking-wider hidden lg:table-cell">Exp</th>
                        <th class="px-4 py-3 text-center text-[11px] font-semibold text-gray-500 uppercase tracking-wider hidden lg:table-cell">Elig</th>
                        <th class="px-4 py-3 text-center text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-4 py-3 text-center text-[11px] font-semibold text-gray-500 uppercase tracking-wider">QS</th>
                        <th class="px-4 py-3 text-center text-[11px] font-semibold text-gray-500 uppercase tracking-wider hidden sm:table-cell">Stage</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($applications as $app)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 font-mono text-[11px] text-blue-600">{{ $app->reference_code }}</td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-gray-900">{{ $app->family_name }}, {{ $app->given_name }}</p>
                            <p class="text-xs text-gray-400">{{ $app->email }}</p>
                        </td>
                        <td class="px-4 py-3 hidden md:table-cell">
                            <p class="text-sm font-medium text-gray-800">{{ Str::limit($app->position->position_title ?? '—', 30) }}</p>
                            <p class="text-xs text-gray-400 font-mono">{{ $app->position->code_pub ?? '' }}</p>
                        </td>
                        <td class="px-4 py-3 text-center font-mono text-sm text-gray-700">{{ number_format($app->score_education,3) }}</td>
                        <td class="px-4 py-3 text-center font-mono text-sm text-gray-700 hidden lg:table-cell">{{ number_format($app->score_training,3) }}</td>
                        <td class="px-4 py-3 text-center font-mono text-sm text-gray-700 hidden lg:table-cell">{{ number_format($app->score_experience,3) }}</td>
                        <td class="px-4 py-3 text-center font-mono text-sm text-gray-700 hidden lg:table-cell">{{ number_format($app->score_eligibility,3) }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="font-mono text-base font-bold text-blue-700">{{ number_format($app->score_total,3) }}</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($app->met_qs)
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold bg-green-100 text-green-700">Met</span>
                            @else
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold bg-red-100 text-red-600">Not Met</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center hidden sm:table-cell">
                            @php
                            $map = [
                                'submitted'    => 'bg-blue-100 text-blue-700',
                                'under_review' => 'bg-yellow-100 text-yellow-700',
                                'shortlisted'  => 'bg-green-100 text-green-700',
                                'rejected'     => 'bg-red-100 text-red-600',
                                'hired'        => 'bg-purple-100 text-purple-700',
                            ];
                            @endphp
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $map[$app->status] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ $app->status_label }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.applications.show', $app) }}"
                               class="flex items-center gap-1 px-3 py-1.5 rounded-lg border border-gray-200 text-gray-600 hover:bg-blue-50 hover:border-blue-200 hover:text-blue-700 text-xs font-medium transition-colors whitespace-nowrap">
                                <i data-lucide="eye" class="w-3.5 h-3.5"></i> View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="text-center py-16 text-gray-400">
                            <i data-lucide="inbox" class="w-12 h-12 mx-auto mb-3 opacity-30"></i>
                            <p>No applications found.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($applications->hasPages())
        <div class="px-5 py-4 border-t border-gray-100">
            {{ $applications->links() }}
        </div>
        @endif
    </div>
</div>
@endsection