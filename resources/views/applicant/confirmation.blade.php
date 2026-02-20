@extends('layouts.app')
@section('title','Application Submitted')

@section('content')
<div class="min-h-screen bg-gray-50 flex items-center justify-center px-5 py-12">
    <div class="w-full max-w-lg text-center">

        {{-- Success Icon --}}
        <div class="w-20 h-20 rounded-full bg-green-100 border-2 border-green-300 flex items-center justify-center mx-auto mb-6 shadow-md">
            <i data-lucide="check-circle-2" class="w-10 h-10 text-green-600"></i>
        </div>

        <h1 class="font-display text-3xl font-bold text-gray-900 mb-2">Application Submitted!</h1>
        <p class="text-gray-500 text-sm mb-8 max-w-sm mx-auto leading-relaxed">
            Your application has been successfully received by the City Government of Dagupan HRMO. Please keep your reference number for follow-up.
        </p>

        {{-- Reference Code --}}
        <div class="inline-block bg-blue-700 rounded-2xl px-8 py-4 mb-8 shadow-lg">
            <p class="text-[11px] text-blue-200 uppercase tracking-widest mb-1">Reference Number</p>
            <p class="font-mono text-2xl font-bold text-white tracking-wider">{{ $application->reference_code }}</p>
        </div>

        {{-- Details Card --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-8 text-left">

            {{-- Score Banner --}}
            <div class="bg-blue-700 px-6 py-5 flex items-center justify-between">
                <div>
                    <p class="text-xs text-blue-200 uppercase tracking-wider mb-1">Computed Rating Score</p>
                    <p class="font-display text-5xl font-black text-white">{{ number_format($application->score_total, 3) }}</p>
                </div>
                <div>
                    @if($application->met_qs)
                    <div class="flex items-center gap-2 bg-green-500 text-white px-4 py-2 rounded-xl">
                        <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                        <span class="text-sm font-bold">Met Q.S.</span>
                    </div>
                    @else
                    <div class="flex items-center gap-2 bg-white/20 text-white px-4 py-2 rounded-xl">
                        <i data-lucide="clock" class="w-4 h-4"></i>
                        <span class="text-sm font-bold">Under Review</span>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Score Breakdown --}}
            <div class="grid grid-cols-4 divide-x divide-gray-100 border-b border-gray-100">
                @php
                $breakdown = [
                    'Education'=>$application->score_education,
                    'Training'=>$application->score_training,
                    'Experience'=>$application->score_experience,
                    'Eligibility'=>$application->score_eligibility,
                ];
                @endphp
                @foreach($breakdown as $label=>$val)
                <div class="px-3 py-4 text-center">
                    <p class="font-mono text-base font-bold text-blue-700">{{ number_format($val,3) }}</p>
                    <p class="text-[10px] text-gray-400 mt-0.5 uppercase tracking-wider">{{ $label }}</p>
                </div>
                @endforeach
            </div>

            {{-- Application Details --}}
            <div class="p-5 space-y-2.5">
                @php
                $details = [
                    'Applicant' => $application->full_name,
                    'Position'  => $application->position->position_title ?? '—',
                    'Office'    => $application->position->place_of_assignment ?? '—',
                    'Email'     => $application->email,
                    'Submitted' => $application->created_at->format('F j, Y · g:i A'),
                ];
                @endphp
                @foreach($details as $label=>$val)
                <div class="flex justify-between text-sm">
                    <span class="text-gray-400 font-medium">{{ $label }}</span>
                    <span class="text-gray-900 font-semibold text-right max-w-[60%]">{{ $val }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- What's Next --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-5 mb-8 text-left shadow-sm">
            <h3 class="font-semibold text-gray-900 text-sm mb-3 flex items-center gap-2">
                <i data-lucide="info" class="w-4 h-4 text-blue-600"></i> What Happens Next?
            </h3>
            <ol class="space-y-2 text-sm text-gray-500">
                <li class="flex gap-2.5"><span class="w-5 h-5 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-[11px] font-bold shrink-0 mt-0.5">1</span>Your application will be reviewed by the HRMO.</li>
                <li class="flex gap-2.5"><span class="w-5 h-5 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-[11px] font-bold shrink-0 mt-0.5">2</span>Shortlisted applicants will be contacted via email or phone.</li>
                <li class="flex gap-2.5"><span class="w-5 h-5 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-[11px] font-bold shrink-0 mt-0.5">3</span>Keep your reference number: <strong class="text-blue-700 font-mono">{{ $application->reference_code }}</strong></li>
            </ol>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="{{ route('apply.index') }}"
               class="flex items-center gap-2 px-6 py-2.5 rounded-xl border border-gray-300 text-gray-600 hover:bg-gray-50 transition-colors text-sm font-medium">
                <i data-lucide="briefcase" class="w-4 h-4"></i> View Other Vacancies
            </a>
            <button onclick="window.print()"
               class="flex items-center gap-2 px-6 py-2.5 rounded-xl bg-blue-700 text-white font-semibold text-sm hover:bg-blue-800 transition-colors">
                <i data-lucide="printer" class="w-4 h-4"></i> Print Confirmation
            </button>
        </div>
    </div>
</div>
@endsection