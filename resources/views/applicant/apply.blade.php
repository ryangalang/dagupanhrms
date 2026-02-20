@extends('layouts.app')
@section('title','Apply — ' . $position->position_title)

@section('content')

{{-- Header --}}
<nav class="bg-white border-b border-gray-200 shadow-sm">
    <div class="max-w-2xl mx-auto px-5 py-4 flex items-center gap-3">
        <a href="{{ route('apply.index') }}" class="p-2 rounded-lg hover:bg-gray-100 transition-colors text-gray-400 hover:text-gray-700">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
        </a>
        <div class="w-8 h-8 rounded-lg bg-blue-700 flex items-center justify-center font-bold text-white text-sm">D</div>
        <div>
            <p class="font-mono text-[10px] text-blue-600">{{ $position->code_pub }}</p>
            <p class="font-semibold text-gray-900 text-sm leading-tight">{{ $position->position_title }}</p>
        </div>
        <div class="ml-auto text-right hidden sm:block">
            <p class="text-[11px] text-gray-400">SG {{ $position->salary_grade }}</p>
            <p class="text-[11px] text-gray-400">₱{{ number_format($position->monthly_salary,2) }}/mo</p>
        </div>
    </div>
</nav>

{{-- Step Indicator --}}
<div class="bg-white border-b border-gray-100">
    <div class="max-w-2xl mx-auto px-5 py-4 flex items-center justify-between">
        @php $steps = ['Personal','Education','Training & Exp','Review']; @endphp
        @foreach($steps as $i => $label)
        <div class="flex items-center {{ $i < count($steps)-1 ? 'flex-1' : '' }}">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-full border-2 border-gray-200 flex items-center justify-center text-xs font-bold text-gray-400 transition-all" id="sc-{{ $i+1 }}">{{ $i+1 }}</div>
                <span class="text-xs text-gray-400 hidden sm:block transition-colors" id="sl-{{ $i+1 }}">{{ $label }}</span>
            </div>
            @if($i < count($steps)-1)
            <div class="flex-1 h-px bg-gray-200 mx-2" id="sline-{{ $i+1 }}"></div>
            @endif
        </div>
        @endforeach
    </div>
</div>

<div class="bg-gray-50 min-h-screen">
<div class="max-w-2xl mx-auto px-5 py-8">

<form method="POST" action="{{ route('apply.store', $position) }}" id="app-form" novalidate>
@csrf

{{-- STEP 1: Personal --}}
<div class="form-step" id="step-1">
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-4">
        <div class="bg-blue-700 px-6 py-4 flex items-center gap-3">
            <i data-lucide="user" class="w-5 h-5 text-blue-200"></i>
            <div>
                <p class="font-semibold text-white">Personal Information</p>
                <p class="text-xs text-blue-200">Fields marked * are required</p>
            </div>
        </div>
        <div class="p-6 space-y-4">
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                <div class="col-span-2 sm:col-span-1"><x-form-field name="family_name" label="Family Name" required placeholder="e.g. Dela Cruz"/></div>
                <div><x-form-field name="given_name" label="Given Name" required placeholder="e.g. Juan"/></div>
                <div><x-form-field name="middle_name" label="Middle Name" placeholder="e.g. Santos"/></div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><x-form-field name="name_extension" label="Name Extension" placeholder="Jr. / Sr. / III"/></div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Sex *</label>
                    <select name="sex" required class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm text-gray-900 bg-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition-colors @error('sex') border-red-400 @enderror">
                        <option value="">— Select —</option>
                        <option value="Male"              {{ old('sex')=='Male'?'selected':'' }}>Male</option>
                        <option value="Female"            {{ old('sex')=='Female'?'selected':'' }}>Female</option>
                        <option value="Prefer not to say" {{ old('sex')=='Prefer not to say'?'selected':'' }}>Prefer not to say</option>
                    </select>
                    @error('sex')<p class="text-red-500 text-xs mt-1 flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>{{ $message }}</p>@enderror
                </div>
            </div>
            <div><x-form-field name="birthdate" label="Date of Birth" type="date" required/></div>
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2"><x-form-field name="barangay" label="Barangay / Street Address" required placeholder="e.g. Brgy. Poblacion, Dagupan City"/></div>
                <div><x-form-field name="city_municipality" label="City / Municipality" required value="Dagupan City"/></div>
                <div><x-form-field name="province" label="Province" placeholder="e.g. Pangasinan"/></div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><x-form-field name="email" label="Email Address" type="email" required placeholder="juan@email.com"/></div>
                <div><x-form-field name="cellphone" label="Mobile Number" required placeholder="09XX-XXX-XXXX"/></div>
            </div>
        </div>
    </div>
    <div class="flex justify-end">
        <button type="button" onclick="nextStep(2)" class="btn-primary">
            Next: Education <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </button>
    </div>
</div>

{{-- STEP 2: Education & Eligibility --}}
<div class="form-step hidden" id="step-2">
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-4">
        <div class="bg-blue-700 px-6 py-4 flex items-center gap-3">
            <i data-lucide="graduation-cap" class="w-5 h-5 text-blue-200"></i>
            <p class="font-semibold text-white">Education & Eligibility</p>
        </div>
        <div class="p-6 space-y-4">
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Highest Educational Attainment *</label>
                <select name="code_education" id="code_education" required onchange="syncEducLabel(); updatePreview()" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm text-gray-900 bg-white focus:outline-none focus:border-blue-500 transition-colors @error('code_education') border-red-400 @enderror">
                    <option value="">— Select —</option>
                    <option value="Able to Read and Write"          data-val="0"    {{ old('code_education')=='Able to Read and Write'?'selected':'' }}>Able to Read and Write</option>
                    <option value="Elementary Graduate"              data-val="1"    {{ old('code_education')=='Elementary Graduate'?'selected':'' }}>Elementary Graduate</option>
                    <option value="High School Graduate"             data-val="2"    {{ old('code_education')=='High School Graduate'?'selected':'' }}>High School Graduate / ALS</option>
                    <option value="College Undergraduate"            data-val="3"    {{ old('code_education')=='College Undergraduate'?'selected':'' }}>College Undergraduate (2+ years)</option>
                    <option value="Bachelor's Degree (Non-Relevant)" data-val="3.75" {{ old("code_education")=="Bachelor's Degree (Non-Relevant)"?'selected':'' }}>Bachelor's Degree (Non-Relevant)</option>
                    <option value="Bachelor's Degree"                data-val="4"    {{ old("code_education")=="Bachelor's Degree"?'selected':'' }}>Bachelor's Degree (Relevant)</option>
                    <option value="Master's Degree"                  data-val="5"    {{ old("code_education")=="Master's Degree"?'selected':'' }}>Master's Degree</option>
                    <option value="Doctorate Degree"                 data-val="6"    {{ old('code_education')=='Doctorate Degree'?'selected':'' }}>Doctorate Degree (PhD/EdD)</option>
                </select>
                <input type="hidden" name="code_education_value" id="code_education_value" value="{{ old('code_education_value',0) }}"/>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><x-form-field name="txt_education" label="Degree / Course Completed" required placeholder="e.g. BS Civil Engineering"/></div>
                <div><x-form-field name="school_name" label="School / University" placeholder="e.g. UP Diliman"/></div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><x-form-field name="graduation_year" label="Year Graduated" type="number" placeholder="e.g. 2018"/></div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Post-Graduate Units</label>
                    <input type="number" name="code_education_units" value="{{ old('code_education_units',0) }}" min="0" max="200"
                           onchange="updatePreview()" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm text-gray-900 focus:outline-none focus:border-blue-500 transition-colors"/>
                    <p class="text-[11px] text-gray-400 mt-1">If enrolled in graduate studies</p>
                </div>
            </div>
            <hr class="border-gray-100"/>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Civil Service Eligibility *</label>
                <select name="code_eligibility_value" required onchange="updatePreview()" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm text-gray-900 bg-white focus:outline-none focus:border-blue-500 transition-colors @error('code_eligibility_value') border-red-400 @enderror">
                    <option value="">— Select —</option>
                    <option value="0"    {{ old('code_eligibility_value')==='0'?'selected':'' }}>None / Not Applicable (Cat. III)</option>
                    <option value="0.5"  {{ old('code_eligibility_value')=='0.5'?'selected':'' }}>MC 10 / MC 11 (Trade Eligibility)</option>
                    <option value="0.75" {{ old('code_eligibility_value')=='0.75'?'selected':'' }}>Professional Driver's License</option>
                    <option value="1"    {{ old('code_eligibility_value')=='1'?'selected':'' }}>CSE Sub-Professional</option>
                    <option value="2"    {{ old('code_eligibility_value')=='2'?'selected':'' }}>CSE Professional (2nd Level)</option>
                    <option value="2.5"  {{ old('code_eligibility_value')=='2.5'?'selected':'' }}>R.A. 1080 — Board / Bar Passer</option>
                    <option value="3"    {{ old('code_eligibility_value')=='3'?'selected':'' }}>Special Eligibility</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><x-form-field name="txt_eligibility" label="Eligibility Description" placeholder="e.g. Civil Engineer, Bar Passer"/></div>
                <div><x-form-field name="eligibility_rating" label="Exam Rating (if applicable)" placeholder="e.g. 85.50"/></div>
                <div><x-form-field name="eligibility_date" label="Date Conferred / Exam Date" type="date"/></div>
            </div>
        </div>
    </div>
    <div class="flex justify-between">
        <button type="button" onclick="prevStep(1)" class="btn-back"><i data-lucide="arrow-left" class="w-4 h-4"></i> Back</button>
        <button type="button" onclick="nextStep(3)" class="btn-primary">Next: Training & Exp <i data-lucide="arrow-right" class="w-4 h-4"></i></button>
    </div>
</div>

{{-- STEP 3: Training & Experience --}}
<div class="form-step hidden" id="step-3">
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-4">
        <div class="bg-blue-700 px-6 py-4 flex items-center gap-3">
            <i data-lucide="dumbbell" class="w-5 h-5 text-blue-200"></i>
            <p class="font-semibold text-white">Training & Work Experience</p>
        </div>
        <div class="p-6 space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Total Training Hours *</label>
                    <input type="number" name="code_training_hours" value="{{ old('code_training_hours',0) }}" min="0" step="0.5"
                           onchange="updatePreview()" required class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm text-gray-900 focus:outline-none focus:border-blue-500 transition-colors"/>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Highest Training Level</label>
                    <select name="code_training_rate" onchange="updatePreview()" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm text-gray-900 bg-white focus:outline-none focus:border-blue-500 transition-colors">
                        <option value="0.005">Local / In-House</option>
                        <option value="0.010">Regional</option>
                        <option value="0.015">National / Conference</option>
                        <option value="0.020">International</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Training Details</label>
                <textarea name="txt_training" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:border-blue-500 transition-colors resize-none"
                          placeholder="List trainings attended: title, organizer, year, hours...">{{ old('txt_training') }}</textarea>
            </div>
            <hr class="border-gray-100"/>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Total Years of Experience *</label>
                    <input type="number" name="code_experience_years" value="{{ old('code_experience_years',0) }}" min="0" step="0.1"
                           onchange="updatePreview()" required class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm text-gray-900 focus:outline-none focus:border-blue-500 transition-colors"
                           placeholder="e.g. 3.5"/>
                    <p class="text-[11px] text-gray-400 mt-1">e.g. 3.5 = 3 years 6 months</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Sector of Employment</label>
                    <select name="code_experience_rate" onchange="updatePreview()" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm text-gray-900 bg-white focus:outline-none focus:border-blue-500 transition-colors">
                        <option value="0.010">Local Government Unit</option>
                        <option value="0.015">Regional Government Agency</option>
                        <option value="0.020">National Government Agency</option>
                        <option value="0.025">Private Sector / NGO</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><x-form-field name="last_position" label="Current / Last Position" placeholder="e.g. Admin Officer II"/></div>
                <div><x-form-field name="last_employer" label="Current / Last Employer" placeholder="e.g. City Health Office"/></div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Work History</label>
                <textarea name="txt_experience" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:border-blue-500 transition-colors resize-none"
                          placeholder="Describe relevant work experience...">{{ old('txt_experience') }}</textarea>
            </div>
        </div>
    </div>

    {{-- Score Preview --}}
    <div class="bg-white rounded-2xl border border-blue-100 shadow-sm p-5 mb-4">
        <h4 class="font-semibold text-gray-900 text-sm mb-4 flex items-center gap-2">
            <i data-lucide="bar-chart-2" class="w-4 h-4 text-blue-600"></i> Estimated Score Preview
        </h4>
        <div class="space-y-3">
            @foreach(['educ'=>'Education','trng'=>'Training','exp'=>'Experience','elg'=>'Eligibility'] as $key=>$label)
            <div class="flex items-center gap-3">
                <span class="text-xs text-gray-500 w-20 shrink-0">{{ $label }}</span>
                <div class="flex-1 h-2 bg-gray-100 rounded-full overflow-hidden">
                    <div class="score-bar h-full bg-blue-600 rounded-full transition-all duration-500" id="bar-{{ $key }}" style="width:0%"></div>
                </div>
                <span class="font-mono text-sm font-semibold text-blue-700 w-14 text-right" id="val-{{ $key }}">0.000</span>
            </div>
            @endforeach
            <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                <span class="text-sm text-gray-600 font-semibold">Estimated Total</span>
                <span class="font-display text-3xl font-black text-blue-700" id="val-total">0.000</span>
            </div>
        </div>
    </div>

    <div class="flex justify-between">
        <button type="button" onclick="prevStep(2)" class="btn-back"><i data-lucide="arrow-left" class="w-4 h-4"></i> Back</button>
        <button type="button" onclick="nextStep(4)" class="btn-primary">Review & Submit <i data-lucide="arrow-right" class="w-4 h-4"></i></button>
    </div>
</div>

{{-- STEP 4: Review & Submit --}}
<div class="form-step hidden" id="step-4">
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-4">
        <div class="bg-blue-700 px-6 py-4 flex items-center gap-3">
            <i data-lucide="clipboard-check" class="w-5 h-5 text-blue-200"></i>
            <p class="font-semibold text-white">Review Your Application</p>
        </div>
        <div class="p-6">
            <div id="review-content" class="space-y-1"></div>
        </div>
    </div>

    {{-- Declaration --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 mb-4">
        <label class="flex items-start gap-3 cursor-pointer">
            <input type="checkbox" name="declaration" value="1" id="declaration"
                   class="mt-0.5 w-4 h-4 rounded border-gray-300 text-blue-600 accent-blue-600 shrink-0"/>
            <span class="text-sm text-gray-600 leading-relaxed">
                I hereby certify that all information in this application is true and correct. I understand that any misrepresentation shall be grounds for disqualification or dismissal from service as provided by law.
            </span>
        </label>
        @error('declaration')
        <p class="text-red-500 text-xs mt-2 flex items-center gap-1"><i data-lucide="alert-circle" class="w-3 h-3"></i>{{ $message }}</p>
        @enderror
    </div>

    <div class="flex justify-between">
        <button type="button" onclick="prevStep(3)" class="btn-back"><i data-lucide="arrow-left" class="w-4 h-4"></i> Back</button>
        <button type="submit" class="btn-primary">
            <i data-lucide="send" class="w-4 h-4"></i> Submit Application
        </button>
    </div>
</div>

</form>
</div>
</div>

<style>
.btn-primary { display:inline-flex; align-items:center; gap:8px; padding:10px 20px; border-radius:10px; font-weight:600; font-size:14px; background:#1d4ed8; color:#fff; transition:background .15s; cursor:pointer; border:none; }
.btn-primary:hover { background:#1e40af; }
.btn-back { display:inline-flex; align-items:center; gap:8px; padding:10px 16px; border-radius:10px; border:1px solid #e5e7eb; color:#6b7280; font-size:14px; font-weight:500; transition:all .15s; background:#fff; cursor:pointer; }
.btn-back:hover { background:#f9fafb; color:#374151; }
.step-circle.active { background:#1d4ed8; border-color:#1d4ed8; color:#fff; }
.step-circle.done { background:#16a34a; border-color:#16a34a; color:#fff; }
.step-label.active { color:#1d4ed8; font-weight:600; }
.step-label.done { color:#16a34a; }
.step-line.done { background:#16a34a; }
.review-section { font-size:11px; font-weight:700; color:#2563eb; text-transform:uppercase; letter-spacing:.1em; margin:14px 0 6px; padding-bottom:4px; border-bottom:1px solid #e5e7eb; }
.review-row { display:flex; justify-content:space-between; padding:5px 0; font-size:13px; border-bottom:1px solid #f9fafb; }
.review-label { color:#6b7280; }
.review-val { color:#111827; font-weight:500; text-align:right; max-width:60%; }
</style>

@push('scripts')
<script>
let currentStep = 1;

function showStep(n) {
    document.querySelectorAll('.form-step').forEach(el => el.classList.add('hidden'));
    document.getElementById('step-' + n)?.classList.remove('hidden');
    currentStep = n;
    updateStepUI(n);
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function updateStepUI(n) {
    for (let i = 1; i <= 4; i++) {
        const c = document.getElementById('sc-' + i);
        const l = document.getElementById('sl-' + i);
        c.classList.remove('active','done');
        l?.classList.remove('active','done');
        if (i < n)       { c.innerHTML = '✓'; c.classList.add('done');   l?.classList.add('done'); }
        else if (i === n) { c.classList.add('active'); l?.classList.add('active'); c.innerHTML = i; }
        else              { c.innerHTML = i; }
        if (i < 4) document.getElementById('sline-' + i)?.classList.toggle('done', i < n);
    }
}

function nextStep(n) { if (!validateCurrentStep()) return; if (n===4) buildReview(); showStep(n); }
function prevStep(n) { showStep(n); }

function validateCurrentStep() {
    const step = document.getElementById('step-' + currentStep);
    let ok = true;
    step.querySelectorAll('[required]').forEach(el => {
        el.classList.remove('border-red-400');
        if (!el.value.trim()) { el.classList.add('border-red-400'); ok = false; }
    });
    if (!ok) step.querySelector('.border-red-400')?.scrollIntoView({ behavior:'smooth', block:'center' });
    return ok;
}

function syncEducLabel() {
    const sel = document.getElementById('code_education');
    const opt = sel.options[sel.selectedIndex];
    document.getElementById('code_education_value').value = opt?.dataset?.val ?? 0;
    updatePreview();
}

function updatePreview() {
    const eV = parseFloat(document.getElementById('code_education_value')?.value||0);
    const uV = parseFloat(document.querySelector('[name=code_education_units]')?.value||0);
    const tH = parseFloat(document.querySelector('[name=code_training_hours]')?.value||0);
    const tR = parseFloat(document.querySelector('[name=code_training_rate]')?.value||0.005);
    const xY = parseFloat(document.querySelector('[name=code_experience_years]')?.value||0);
    const xR = parseFloat(document.querySelector('[name=code_experience_rate]')?.value||0.010);
    const eL = parseFloat(document.querySelector('[name=code_eligibility_value]')?.value||0);
    const eS = eV + uV*0.005, tS = tH*tR, xS = xY*xR, total = eS+tS+xS+eL;
    const vals=[eS,tS,xS,eL], maxes=[6,2,0.5,3];
    ['educ','trng','exp','elg'].forEach((k,i)=>{
        document.getElementById('val-'+k).textContent = vals[i].toFixed(3);
        document.getElementById('bar-'+k).style.width = Math.min(100,(vals[i]/maxes[i])*100)+'%';
    });
    document.getElementById('val-total').textContent = total.toFixed(3);
}

function buildReview() {
    const g = n => document.querySelector('[name='+n+']')?.value??'—';
    const rows = [
        ['── Position ──',''],
        ['Code','{{ $position->code_pub }}'],['Title','{{ $position->position_title }}'],['Office','{{ $position->place_of_assignment }}'],
        ['── Personal ──',''],
        ['Full Name',`${g('given_name')} ${g('middle_name')} ${g('family_name')} ${g('name_extension')}`],
        ['Birthdate',g('birthdate')],['Sex',g('sex')],['Address',`${g('barangay')}, ${g('city_municipality')}`],
        ['Email',g('email')],['Cellphone',g('cellphone')],
        ['── Education ──',''],
        ['Degree / Course',g('txt_education')],['School',g('school_name')||'—'],['Attainment',g('code_education')],['Eligibility',g('txt_eligibility')||'—'],
        ['── Experience ──',''],
        ['Training Hours',g('code_training_hours')+' hrs'],['Years of Exp.',g('code_experience_years')+' years'],
        ['Last Position',g('last_position')||'—'],['Last Employer',g('last_employer')||'—'],
    ];
    const div = document.getElementById('review-content');
    div.innerHTML = rows.map(([l,v])=>l.startsWith('──')?`<div class="review-section">${l.replace(/──/g,'').trim()}</div>`:`<div class="review-row"><span class="review-label">${l}</span><span class="review-val">${v||'—'}</span></div>`).join('');
    updatePreview();
    const eV=parseFloat(document.getElementById('code_education_value')?.value||0);
    const uV=parseFloat(document.querySelector('[name=code_education_units]')?.value||0);
    const tH=parseFloat(document.querySelector('[name=code_training_hours]')?.value||0);
    const tR=parseFloat(document.querySelector('[name=code_training_rate]')?.value||0.005);
    const xY=parseFloat(document.querySelector('[name=code_experience_years]')?.value||0);
    const xR=parseFloat(document.querySelector('[name=code_experience_rate]')?.value||0.010);
    const eL=parseFloat(document.querySelector('[name=code_eligibility_value]')?.value||0);
    const total=(eV+uV*0.005)+(tH*tR)+(xY*xR)+eL;
    div.innerHTML += `<div class="review-section">Estimated Score</div><div class="flex items-center justify-between py-3"><span class="text-gray-500 text-sm">Total Rating Score</span><span class="font-display text-3xl font-black text-blue-700">${total.toFixed(3)}</span></div>`;
    window.initIcons?.();
}

updateStepUI(1);
</script>
@endpush
@endsection