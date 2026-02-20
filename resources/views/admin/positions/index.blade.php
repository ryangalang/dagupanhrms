@extends('layouts.admin')
@section('title','Manage Positions')

@section('content')
<div class="space-y-5">

    {{-- Header --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Manage Positions</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ $positions->count() }} total positions</p>
        </div>
        <a href="{{ route('apply.index') }}" target="_blank"
           class="flex items-center gap-2 px-4 py-2 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-50 transition-colors text-sm font-medium">
            <i data-lucide="external-link" class="w-4 h-4"></i> View Portal
        </a>
    </div>

    {{-- Flash --}}
    @if(session('success'))
    <div class="flex items-center gap-3 px-4 py-3 rounded-xl bg-green-50 border border-green-200 text-green-800 text-sm">
        <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0 text-green-600"></i>
        {{ session('success') }}
    </div>
    @endif

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-left text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Code</th>
                        <th class="px-4 py-3 text-left text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Position / Office</th>
                        <th class="px-4 py-3 text-center text-[11px] font-semibold text-gray-500 uppercase tracking-wider hidden sm:table-cell">SG</th>
                        <th class="px-4 py-3 text-center text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-center text-[11px] font-semibold text-gray-500 uppercase tracking-wider hidden md:table-cell">Opens On</th>
                        <th class="px-4 py-3 text-center text-[11px] font-semibold text-gray-500 uppercase tracking-wider hidden md:table-cell">Closes On</th>
                        <th class="px-4 py-3 text-center text-[11px] font-semibold text-gray-500 uppercase tracking-wider hidden lg:table-cell">Applicants</th>
                        <th class="px-4 py-3 text-center text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($positions as $pos)
                    @php
                        $status = $pos->status_label;
                        $badgeClass = match($status) {
                            'Open'     => 'bg-green-100 text-green-700',
                            'Upcoming' => 'bg-yellow-100 text-yellow-700',
                            'Expired'  => 'bg-orange-100 text-orange-600',
                            default    => 'bg-gray-100 text-gray-500',
                        };
                        $dotClass = match($status) {
                            'Open'     => 'bg-green-500',
                            'Upcoming' => 'bg-yellow-500',
                            'Expired'  => 'bg-orange-500',
                            default    => 'bg-gray-400',
                        };
                    @endphp
                    <tr class="hover:bg-gray-50 transition-colors">

                        {{-- Code --}}
                        <td class="px-4 py-3 font-mono text-[11px] text-blue-600">{{ $pos->code_pub }}</td>

                        {{-- Title / Office --}}
                        <td class="px-4 py-3">
                            <p class="font-semibold text-gray-900">{{ $pos->position_title }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $pos->place_of_assignment }}</p>
                        </td>

                        {{-- SG --}}
                        <td class="px-4 py-3 text-center text-sm text-gray-600 hidden sm:table-cell">{{ $pos->salary_grade }}</td>

                        {{-- Status Badge --}}
                        <td class="px-4 py-3 text-center">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $badgeClass }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $dotClass }}"></span>
                                {{ $status }}
                            </span>
                        </td>

                        {{-- Opens On --}}
                        <td class="px-4 py-3 text-center text-xs text-gray-500 hidden md:table-cell">
                            {{ $pos->date_open ? $pos->date_open->format('M d, Y') : '—' }}
                        </td>

                        {{-- Closes On --}}
                        <td class="px-4 py-3 text-center text-xs hidden md:table-cell {{ $pos->is_expired ? 'text-red-500 font-semibold' : 'text-gray-500' }}">
                            {{ $pos->date_expiration ? $pos->date_expiration->format('M d, Y') : '—' }}
                            @if($pos->status_label === 'Open')
                            <span class="block text-[10px] text-gray-400">{{ $pos->days_remaining }}d left</span>
                            @endif
                        </td>

                        {{-- Applicants --}}
                        <td class="px-4 py-3 text-center hidden lg:table-cell">
                            <span class="text-base font-bold text-blue-700">{{ $pos->applications_count }}</span>
                        </td>

                        {{-- Actions --}}
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2">

                                {{-- Quick Toggle --}}
                                <form method="POST" action="{{ route('admin.positions.toggle', $pos) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                        class="flex items-center gap-1 px-3 py-1.5 rounded-lg border text-xs font-semibold transition-colors
                                        {{ $pos->is_open
                                            ? 'border-red-200 bg-red-50 text-red-600 hover:bg-red-100'
                                            : 'border-green-200 bg-green-50 text-green-700 hover:bg-green-100' }}">
                                        <i data-lucide="{{ $pos->is_open ? 'lock' : 'lock-open' }}" class="w-3 h-3"></i>
                                        {{ $pos->is_open ? 'Close' : 'Open' }}
                                    </button>
                                </form>

                                {{-- Edit Dates --}}
                                <a href="{{ route('admin.positions.edit', $pos) }}"
                                   class="flex items-center gap-1 px-3 py-1.5 rounded-lg border border-gray-200 text-gray-600 hover:bg-blue-50 hover:border-blue-200 hover:text-blue-700 text-xs font-medium transition-colors">
                                    <i data-lucide="calendar" class="w-3 h-3"></i> Dates
                                </a>

                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection