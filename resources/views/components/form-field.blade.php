{{-- resources/views/components/form-field.blade.php --}}
@props([
    'name',
    'label'       => null,
    'type'        => 'text',
    'required'    => false,
    'placeholder' => '',
    'value'       => null,
    'hint'        => null,
])

<div>
    @if($label)
    <label for="{{ $name }}" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
        {{ $label }}@if($required)<span class="text-red-500 ml-0.5">*</span>@endif
    </label>
    @endif

    <input type="{{ $type }}"
           id="{{ $name }}"
           name="{{ $name }}"
           value="{{ $value ?? old($name) }}"
           placeholder="{{ $placeholder }}"
           {{ $required ? 'required' : '' }}
           class="w-full bg-white border {{ $errors->has($name) ? 'border-red-400' : 'border-gray-300' }} rounded-lg px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition-colors"/>

    @error($name)
    <p class="flex items-center gap-1 text-red-500 text-xs mt-1">
        <i data-lucide="alert-circle" class="w-3 h-3"></i> {{ $message }}
    </p>
    @enderror

    @if($hint)
    <p class="text-[11px] text-gray-400 mt-1">{{ $hint }}</p>
    @endif
</div>