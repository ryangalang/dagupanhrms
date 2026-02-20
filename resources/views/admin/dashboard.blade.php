@extends('layouts.admin')
@section('title','Dashboard')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ now()->format('l, F j, Y') }}</p>
        </div>
        <a href="{{ route('apply.index') }}" target="_blank"
           class="flex items-center gap-2 px-4 py-2 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-50 transition-colors text-sm font-medium">
            <i data-lucide="external-link" class="w-4 h-4"></i> Open Portal
        </a>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-4">
        @php
        $cards = [
            ['label'=>'Total Applications', 'value'=>$stats['total'],          'icon'=>'users',          'color'=>'text-blue-700',  'bg'=>'bg-blue-50',   'border'=>'border-blue-100'],
            ['label'=>'Met Qual. Standards','value'=>$stats['met_qs'],          'icon'=>'check-circle-2', 'color'=>'text-green-700', 'bg'=>'bg-green-50',  'border'=>'border-green-100'],
            ['label'=>'Open Positions',     'value'=>$stats['open_positions'],  'icon'=>'briefcase',      'color'=>'text-purple-700','bg'=>'bg-purple-50', 'border'=>'border-purple-100'],
            ['label'=>'Submitted Today',    'value'=>$stats['today'],           'icon'=>'calendar-check', 'color'=>'text-orange-700','bg'=>'bg-orange-50', 'border'=>'border-orange-100'],
        ];
        @endphp
        @foreach($cards as $c)
        <div class="bg-white rounded-2xl border {{ $c['border'] }} p-5 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs text-gray-500 font-medium uppercase tracking-wider mb-1">{{ $c['label'] }}</p>
                    <p class="text-4xl font-bold {{ $c['color'] }}">{{ $c['value'] }}</p>
                </div>
                <div class="p-2.5 {{ $c['bg'] }} rounded-xl">
                    <i data-lucide="{{ $c['icon'] }}" class="w-5 h-5 {{ $c['color'] }}"></i>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Two columns --}}
    <div class="grid lg:grid-cols-2 gap-6">

        {{-- Applications by Position --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="font-semibold text-gray-900 flex items-center gap-2">
                    <i data-lucide="briefcase" class="w-4 h-4 text-blue-600"></i> Applications by Position
                </h3>
                <a href="{{ route('admin.applications.rankings') }}" class="text-xs text-blue-600 hover:text-blue-800 font-medium">Rankings →</a>
            </div>
            <div class="p-4 space-y-2 max-h-[380px] overflow-y-auto">
                @forelse($positionSummary as $pos)
                <a href="{{ route('admin.applications.rankings', ['position_id'=>$pos->id]) }}"
                   class="flex items-center justify-between p-4 rounded-xl bg-gray-50 border border-gray-100 hover:border-blue-200 hover:bg-blue-50/50 group transition-all">
                    <div class="min-w-0">
                        <p class="font-mono text-[11px] text-blue-600 mb-0.5">{{ $pos->code_pub }}</p>
                        <p class="text-sm font-semibold text-gray-900 group-hover:text-blue-700 transition-colors truncate">{{ $pos->position_title }}</p>
                        <p class="text-xs text-gray-500 mt-0.5 truncate">{{ $pos->place_of_assignment }}</p>
                    </div>
                    <div class="text-right shrink-0 ml-3">
                        <p class="text-2xl font-bold text-blue-700">{{ $pos->applications_count }}</p>
                        <p class="text-[11px] text-gray-400">applicant{{ $pos->applications_count != 1 ? 's' : '' }}</p>
                        @if($pos->met_qs_count > 0)
                        <p class="text-[11px] text-green-600 font-medium">{{ $pos->met_qs_count }} met QS</p>
                        @endif
                    </div>
                </a>
                @empty
                <div class="text-center py-12 text-gray-400">
                    <i data-lucide="inbox" class="w-10 h-10 mx-auto mb-3 opacity-30"></i>
                    <p class="text-sm">No applications yet</p>
                    <a href="{{ route('apply.index') }}" target="_blank" class="text-xs text-blue-500 hover:text-blue-700 mt-1 block">Share the portal →</a>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Recent Applications --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="font-semibold text-gray-900 flex items-center gap-2">
                    <i data-lucide="clock" class="w-4 h-4 text-blue-600"></i> Recent Applications
                </h3>
                <a href="{{ route('admin.applications.index') }}" class="text-xs text-blue-600 hover:text-blue-800 font-medium">View All →</a>
            </div>
            <div class="divide-y divide-gray-50 max-h-[380px] overflow-y-auto">
                @forelse($recent as $app)
                <a href="{{ route('admin.applications.show', $app) }}"
                   class="flex items-center justify-between px-5 py-3.5 hover:bg-gray-50 group transition-colors">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-gray-900 group-hover:text-blue-700 transition-colors">
                            {{ $app->family_name }}, {{ $app->given_name }}
                        </p>
                        <p class="text-xs text-gray-500 mt-0.5 truncate">{{ $app->position->position_title ?? '—' }}</p>
                        <p class="font-mono text-[11px] text-blue-500 mt-0.5">{{ $app->reference_code }}</p>
                    </div>
                    <div class="text-right shrink-0 ml-3">
                        <p class="font-mono text-base font-bold text-gray-900">{{ number_format($app->score_total,3) }}</p>
                        @if($app->met_qs)
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold bg-green-100 text-green-700">Met QS</span>
                        @else
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold bg-red-100 text-red-600">Not Met</span>
                        @endif
                        <p class="text-[11px] text-gray-400 mt-0.5">{{ $app->created_at->diffForHumans() }}</p>
                    </div>
                </a>
                @empty
                <div class="text-center py-12 text-gray-400">
                    <i data-lucide="file-x" class="w-10 h-10 mx-auto mb-3 opacity-30"></i>
                    <p class="text-sm">No applications yet</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection