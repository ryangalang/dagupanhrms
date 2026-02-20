@extends('layouts.admin')
@section('title', $application->full_name)

@section('content')
<div class="space-y-6 max-w-5xl">

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-sm text-gray-400">
        <a href="{{ route('admin.applications.index') }}" class="hover:text-blue-600 transition-colors">Applicants</a>
        <i data-lucide="chevron-right" class="w-4 h-4"></i>
        <span class="text-gray-700 font-medium">{{ $application->family_name }}, {{ $application->given_name }}</span>
    </div>

    {{-- Top Banner --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="bg-blue-700 px-6 py-5 flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="font-mono text-xs text-blue-200 mb-1">{{ $application->reference_code }}</p>
                <h1 class="font-display text-2xl font-bold text-white">{{ $application->full_name }}</h1>
                <p class="text-sm text-blue-200 mt-1">{{ $application->position->position_title ?? '—' }}</p>
                <p class="text-xs text-blue-300 font-mono mt-0.5">{{ $application->position->code_pub ?? '' }} · {{ $application->position->place_of_assignment ?? '' }}</p>
            </div>
            <div class="text-right">
                <p class="text-xs text-blue-200 uppercase tracking-wider mb-1">Total Score</p>
                <p class="font-display text-5xl font-black text-white">{{ number_format($application->score_total,3) }}</p>
                <div class="mt-2 flex items-center justify-end gap-2">
                    @if($application->met_qs)
                        <span class="flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-green-500 text-white">
                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i> Met Q.S.
                        </span>
                    @else
                        <span class="flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-white/20 text-white">
                            <i data-lucide="x-circle" class="w-3.5 h-3.5"></i> Did Not Meet Q.S.
                        </span>
                    @endif
                </div>
                <p class="text-xs text-blue-300 mt-2">Rank #{{ $rank }} of {{ $total }} for this position</p>
            </div>
        </div>

        {{-- Score Breakdown --}}
        <div class="grid grid-cols-4 divide-x divide-gray-100 border-b border-gray-100">
            @php
            $scores = [
                ['label'=>'Education',   'value'=>$application->score_education],
                ['label'=>'Training',    'value'=>$application->score_training],
                ['label'=>'Experience',  'value'=>$application->score_experience],
                ['label'=>'Eligibility', 'value'=>$application->score_eligibility],
            ];
            @endphp
            @foreach($scores as $sc)
            <div class="px-4 py-4 text-center">
                <p class="font-mono text-lg font-bold text-blue-700">{{ number_format($sc['value'],3) }}</p>
                <p class="text-[10px] text-gray-400 mt-0.5 uppercase tracking-wider">{{ $sc['label'] }}</p>
            </div>
            @endforeach
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">

        {{-- Left: Details --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Personal --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
                    <i data-lucide="user" class="w-4 h-4 text-blue-600"></i>
                    <h3 class="font-semibold text-gray-900">Personal Information</h3>
                </div>
                <div class="p-5 grid sm:grid-cols-2 gap-x-6 gap-y-4">
                    @php
                    $personal = [
                        'Full Name'    => $application->full_name,
                        'Date of Birth'=> $application->birthdate?->format('F j, Y') ?? '—',
                        'Sex'          => $application->sex,
                        'Address'      => $application->barangay . ', ' . $application->city_municipality,
                        'Email'        => $application->email,
                        'Cellphone'    => $application->cellphone,
                        'Submitted'    => $application->created_at->format('F j, Y · g:i A'),
                    ];
                    @endphp
                    @foreach($personal as $label => $val)
                    <div>
                        <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">{{ $label }}</p>
                        <p class="text-sm text-gray-900 font-medium mt-0.5">{{ $val }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Education --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
                    <i data-lucide="graduation-cap" class="w-4 h-4 text-blue-600"></i>
                    <h3 class="font-semibold text-gray-900">Education & Eligibility</h3>
                </div>
                <div class="p-5 grid sm:grid-cols-2 gap-x-6 gap-y-4">
                    <div><p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Degree / Course</p><p class="text-sm text-gray-900 font-medium mt-0.5">{{ $application->txt_education }}</p></div>
                    <div><p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Attainment Level</p><p class="text-sm text-gray-900 font-medium mt-0.5">{{ $application->code_education }}</p></div>
                    <div><p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">School</p><p class="text-sm text-gray-900 font-medium mt-0.5">{{ $application->school_name ?? '—' }}</p></div>
                    <div><p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Year Graduated</p><p class="text-sm text-gray-900 font-medium mt-0.5">{{ $application->graduation_year ?? '—' }}</p></div>
                    <div><p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Post-Grad Units</p><p class="text-sm text-gray-900 font-medium mt-0.5">{{ $application->code_education_units }} units</p></div>
                    <div><p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Eligibility</p><p class="text-sm text-gray-900 font-medium mt-0.5">{{ $application->txt_eligibility ?? '—' }}</p></div>
                    <div><p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Rating</p><p class="text-sm text-gray-900 font-medium mt-0.5">{{ $application->eligibility_rating ?? '—' }}</p></div>
                    <div><p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Date Conferred</p><p class="text-sm text-gray-900 font-medium mt-0.5">{{ $application->eligibility_date?->format('Y-m-d') ?? '—' }}</p></div>
                </div>
            </div>

            {{-- Training & Experience --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
                    <i data-lucide="briefcase" class="w-4 h-4 text-blue-600"></i>
                    <h3 class="font-semibold text-gray-900">Training & Experience</h3>
                </div>
                <div class="p-5 space-y-4">
                    <div class="grid sm:grid-cols-2 gap-x-6 gap-y-4">
                        <div><p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Training Hours</p><p class="text-sm text-gray-900 font-medium mt-0.5">{{ $application->code_training_hours }} hours</p></div>
                        <div><p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Years of Experience</p><p class="text-sm text-gray-900 font-medium mt-0.5">{{ $application->code_experience_years }} years</p></div>
                        <div><p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Last Position</p><p class="text-sm text-gray-900 font-medium mt-0.5">{{ $application->last_position ?? '—' }}</p></div>
                        <div><p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Last Employer</p><p class="text-sm text-gray-900 font-medium mt-0.5">{{ $application->last_employer ?? '—' }}</p></div>
                    </div>
                    @if($application->txt_training)
                    <div><p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-1">Training Details</p><p class="text-sm text-gray-600 whitespace-pre-line">{{ $application->txt_training }}</p></div>
                    @endif
                    @if($application->txt_experience)
                    <div><p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-1">Work History</p><p class="text-sm text-gray-600 whitespace-pre-line">{{ $application->txt_experience }}</p></div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Right: Admin Panel --}}
        <div class="space-y-5">

            {{-- Update Status --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
                    <i data-lucide="clipboard-check" class="w-4 h-4 text-blue-600"></i>
                    <h3 class="font-semibold text-gray-900">Update Status</h3>
                </div>
                <div class="p-5">
                    <form method="POST" action="{{ route('admin.applications.status', $application) }}">
                        @csrf @method('PATCH')
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Application Stage</label>
                                <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm text-gray-900 bg-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition-colors">
                                    <option value="submitted"    {{ $application->status=='submitted'?'selected':''    }}>Submitted</option>
                                    <option value="under_review" {{ $application->status=='under_review'?'selected':'' }}>Under Review</option>
                                    <option value="shortlisted"  {{ $application->status=='shortlisted'?'selected':''  }}>Shortlisted</option>
                                    <option value="rejected"     {{ $application->status=='rejected'?'selected':''     }}>Not Qualified</option>
                                    <option value="hired"        {{ $application->status=='hired'?'selected':''        }}>For Appointment</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Remarks</label>
                                <textarea name="admin_remarks" rows="4"
                                          class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition-colors resize-none"
                                          placeholder="Optional notes...">{{ $application->admin_remarks }}</textarea>
                            </div>
                            <button type="submit" class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl bg-blue-700 text-white font-semibold text-sm hover:bg-blue-800 transition-colors">
                                <i data-lucide="save" class="w-4 h-4"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Delete --}}
            <div class="bg-white rounded-2xl border border-red-100 shadow-sm p-5">
                <p class="text-sm font-semibold text-red-600 mb-1 flex items-center gap-1.5">
                    <i data-lucide="trash-2" class="w-4 h-4"></i> Danger Zone
                </p>
                <p class="text-xs text-gray-400 mb-4">Permanently delete this record. This cannot be undone.</p>
                <form method="POST" action="{{ route('admin.applications.destroy', $application) }}"
                      onsubmit="return confirm('Delete this application? This cannot be undone.')">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full flex items-center justify-center gap-2 py-2 rounded-xl bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 text-sm font-semibold transition-colors">
                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i> Delete Record
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection