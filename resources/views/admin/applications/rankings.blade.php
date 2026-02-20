@extends('layouts.admin')
@section('title','Rankings')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Rankings</h1>
            <p class="text-sm text-gray-500 mt-0.5">Applicants ranked by total score per position</p>
        </div>
        @if($positionId)
        <a href="{{ route('admin.applications.export', ['position_id'=>$positionId]) }}"
           class="flex items-center gap-2 px-4 py-2 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-50 transition-colors text-sm font-medium">
            <i data-lucide="download" class="w-4 h-4"></i> Export Rankings
        </a>
        @endif
    </div>

    {{-- Position Filter --}}
    <form method="GET" class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 flex flex-wrap gap-3 items-center">
        <select name="position_id" class="border border-gray-300 rounded-lg px-3 py-2.5 text-sm text-gray-700 bg-white focus:outline-none focus:border-blue-500 min-w-[250px] flex-1">
            <option value="">— Select a Position —</option>
            @foreach($positions as $p)
            <option value="{{ $p->id }}" {{ $positionId==$p->id?'selected':'' }}>
                {{ $p->code_pub }} – {{ $p->position_title }} ({{ $p->applications_count }})
            </option>
            @endforeach
        </select>
        <button type="submit" class="flex items-center gap-1.5 px-5 py-2.5 rounded-lg bg-blue-700 text-white font-semibold text-sm hover:bg-blue-800 transition-colors">
            <i data-lucide="bar-chart-2" class="w-4 h-4"></i> Show Rankings
        </button>
    </form>

    {{-- Results --}}
    @if($selectedPosition)
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="bg-blue-700 px-5 py-4">
            <p class="font-mono text-xs text-blue-200">{{ $selectedPosition->code_pub }}</p>
            <h3 class="font-display font-bold text-white text-lg mt-0.5">{{ $selectedPosition->position_title }}</h3>
            <p class="text-sm text-blue-200 mt-0.5">{{ $selectedPosition->place_of_assignment }} · SG {{ $selectedPosition->salary_grade }} · ₱{{ number_format($selectedPosition->monthly_salary,2) }}/mo</p>
        </div>

        @if($ranked->count())
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-left text-[11px] font-semibold text-gray-500 uppercase tracking-wider w-16">Rank</th>
                        <th class="px-4 py-3 text-left text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Applicant</th>
                        <th class="px-4 py-3 text-center text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Education</th>
                        <th class="px-4 py-3 text-center text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Training</th>
                        <th class="px-4 py-3 text-center text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Experience</th>
                        <th class="px-4 py-3 text-center text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Eligibility</th>
                        <th class="px-4 py-3 text-center text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-4 py-3 text-center text-[11px] font-semibold text-gray-500 uppercase tracking-wider">QS</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($ranked as $i => $app)
                    @php $medals = ['🥇','🥈','🥉']; @endphp
                    <tr class="hover:bg-gray-50 transition-colors {{ $i < 3 ? 'bg-blue-50/30' : '' }}">
                        <td class="px-4 py-3">
                            @if(isset($medals[$i]))
                                <span class="text-2xl">{{ $medals[$i] }}</span>
                            @else
                                <span class="font-bold text-gray-400 text-lg">#{{ $i+1 }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-gray-900">{{ $app->family_name }}, {{ $app->given_name }}</p>
                            <p class="text-xs text-gray-400">{{ $app->email }}</p>
                            <p class="font-mono text-[11px] text-blue-500 mt-0.5">{{ $app->reference_code }}</p>
                        </td>
                        <td class="px-4 py-3 text-center font-mono text-sm text-gray-700">{{ number_format($app->score_education,3) }}</td>
                        <td class="px-4 py-3 text-center font-mono text-sm text-gray-700">{{ number_format($app->score_training,3) }}</td>
                        <td class="px-4 py-3 text-center font-mono text-sm text-gray-700">{{ number_format($app->score_experience,3) }}</td>
                        <td class="px-4 py-3 text-center font-mono text-sm text-gray-700">{{ number_format($app->score_eligibility,3) }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="font-mono text-lg font-bold {{ $i===0?'text-yellow-600':($i===1?'text-gray-500':($i===2?'text-orange-500':'text-blue-700')) }}">
                                {{ number_format($app->score_total,3) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($app->met_qs)
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold bg-green-100 text-green-700">Met</span>
                            @else
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold bg-red-100 text-red-600">Not Met</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.applications.show', $app) }}"
                               class="flex items-center gap-1 px-3 py-1.5 rounded-lg border border-gray-200 text-gray-600 hover:bg-blue-50 hover:border-blue-200 hover:text-blue-700 text-xs font-medium transition-colors whitespace-nowrap">
                                <i data-lucide="eye" class="w-3.5 h-3.5"></i> View
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-12 text-gray-400">
            <i data-lucide="inbox" class="w-10 h-10 mx-auto mb-3 opacity-30"></i>
            <p>No applications for this position yet.</p>
        </div>
        @endif
    </div>

    @elseif(!$positionId)
    <div class="text-center py-16 text-gray-400 bg-white border border-gray-200 rounded-2xl shadow-sm">
        <i data-lucide="bar-chart-2" class="w-12 h-12 mx-auto mb-3 opacity-20"></i>
        <p class="text-sm">Select a position above to see rankings.</p>
    </div>
    @endif
</div>
@endsection