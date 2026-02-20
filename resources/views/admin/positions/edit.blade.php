@extends('layouts.admin')
@section('title','Edit Position — ' . $position->position_title)

@section('content')
<div class="max-w-2xl mx-auto space-y-5">

    {{-- Header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.positions.index') }}"
           class="p-2 rounded-lg hover:bg-gray-100 transition-colors text-gray-400 hover:text-gray-700">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
        </a>
        <div>
            <h1 class="text-xl font-bold text-gray-900">Edit Position Schedule</h1>
            <p class="text-sm text-gray-500 mt-0.5 font-mono">{{ $position->code_pub }}</p>
        </div>
    </div>

    {{-- Flash --}}
    @if(session('success'))
    <div class="flex items-center gap-3 px-4 py-3 rounded-xl bg-green-50 border border-green-200 text-green-800 text-sm">
        <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0 text-green-600"></i>
        {{ session('success') }}
    </div>
    @endif

    {{-- Position Info Card --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="bg-blue-700 px-6 py-4 flex items-center gap-3">
            <i data-lucide="briefcase" class="w-5 h-5 text-blue-200"></i>
            <div>
                <p class="font-semibold text-white">{{ $position->position_title }}</p>
                <p class="text-xs text-blue-200">{{ $position->place_of_assignment }} · SG {{ $position->salary_grade }}</p>
            </div>
            <div class="ml-auto">
                @php
                    $status = $position->status_label;
                    $badgeClass = match($status) {
                        'Open'     => 'bg-green-400/20 text-green-100 border-green-400/30',
                        'Upcoming' => 'bg-yellow-400/20 text-yellow-100 border-yellow-400/30',
                        'Expired'  => 'bg-orange-400/20 text-orange-100 border-orange-400/30',
                        default    => 'bg-white/10 text-white/70 border-white/20',
                    };
                @endphp
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $badgeClass }}">
                    {{ $status }}
                </span>
            </div>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('admin.positions.update', $position) }}">
            @csrf @method('PATCH')

            <div class="p-6 space-y-5">

                {{-- Accept Applications Toggle --}}
                <div class="flex items-center justify-between p-4 rounded-xl bg-gray-50 border border-gray-200">
                    <div>
                        <p class="font-semibold text-gray-900 text-sm">Accepting Applications</p>
                        <p class="text-xs text-gray-500 mt-0.5">
                            When OFF, the position is closed regardless of dates.
                        </p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_open" value="1" id="is_open"
                               {{ $position->is_open ? 'checked' : '' }}
                               class="sr-only peer"/>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:ring-2 peer-focus:ring-blue-500/20 rounded-full peer
                                    peer-checked:bg-blue-600 transition-colors after:content-[''] after:absolute after:top-0.5
                                    after:left-0.5 after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all
                                    peer-checked:after:translate-x-5"></div>
                    </label>
                </div>

                {{-- Opens On --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                        Opens On
                        <span class="normal-case text-gray-400 font-normal ml-1">(optional — leave blank to open immediately)</span>
                    </label>
                    <input type="date" name="date_open"
                           value="{{ old('date_open', $position->date_open?->format('Y-m-d')) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm text-gray-900 bg-white
                                  focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition-colors
                                  @error('date_open') border-red-400 @enderror"/>
                    @error('date_open')
                    <p class="text-red-500 text-xs mt-1 flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3 h-3"></i> {{ $message }}
                    </p>
                    @enderror
                    <p class="text-[11px] text-gray-400 mt-1">
                        Applicants will see an "Opening on [date]" badge until this date arrives.
                    </p>
                </div>

                {{-- Closes On --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                        Closes On <span class="text-red-400">*</span>
                    </label>
                    <input type="date" name="date_expiration" required
                           value="{{ old('date_expiration', $position->date_expiration?->format('Y-m-d')) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm text-gray-900 bg-white
                                  focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition-colors
                                  @error('date_expiration') border-red-400 @enderror"/>
                    @error('date_expiration')
                    <p class="text-red-500 text-xs mt-1 flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3 h-3"></i> {{ $message }}
                    </p>
                    @enderror
                    <p class="text-[11px] text-gray-400 mt-1">
                        Applications will automatically stop being accepted after this date.
                    </p>
                </div>

                {{-- Summary Preview --}}
                <div class="p-4 rounded-xl bg-blue-50 border border-blue-100 text-sm text-blue-800 space-y-1" id="schedule-preview">
                    <p class="font-semibold flex items-center gap-1.5">
                        <i data-lucide="info" class="w-3.5 h-3.5"></i> Schedule Preview
                    </p>
                    <p id="preview-text" class="text-xs text-blue-700 leading-relaxed">
                        Adjust the fields above to see a preview.
                    </p>
                </div>

            </div>

            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
                <a href="{{ route('admin.positions.index') }}"
                   class="flex items-center gap-2 px-4 py-2 rounded-lg border border-gray-300 text-gray-600 text-sm font-medium hover:bg-gray-100 transition-colors">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i> Cancel
                </a>
                <button type="submit"
                        class="flex items-center gap-2 px-5 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold transition-colors">
                    <i data-lucide="save" class="w-4 h-4"></i> Save Changes
                </button>
            </div>
        </form>
    </div>

</div>

<script>
function updatePreview() {
    const isOpen     = document.getElementById('is_open').checked;
    const dateOpen   = document.querySelector('[name=date_open]').value;
    const dateExpiry = document.querySelector('[name=date_expiration]').value;
    const preview    = document.getElementById('preview-text');
    const today      = new Date().toISOString().split('T')[0];

    if (!isOpen) {
        preview.textContent = '⛔ Position is manually CLOSED. Applicants cannot apply.';
        return;
    }
    if (!dateExpiry) {
        preview.textContent = 'Please set a closing date.';
        return;
    }
    if (dateExpiry < today) {
        preview.textContent = '⚠️ Closing date is in the past — position will show as Expired.';
        return;
    }
    if (dateOpen && dateOpen > today) {
        preview.textContent = `⏳ Position will appear as "Upcoming" and open automatically on ${dateOpen}. Closes on ${dateExpiry}.`;
        return;
    }
    preview.textContent = `✅ Position is OPEN and accepting applications. Closes on ${dateExpiry}.`;
}

document.getElementById('is_open').addEventListener('change', updatePreview);
document.querySelector('[name=date_open]').addEventListener('change', updatePreview);
document.querySelector('[name=date_expiration]').addEventListener('change', updatePreview);
updatePreview();
</script>

@endsection