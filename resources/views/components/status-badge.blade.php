@props(['status'])

@php
    $isStatusActive = $status === 'active';
    $classes = $isStatusActive
        ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20'
        : 'bg-slate-100 text-slate-600 ring-slate-500/10';
    $label = $isStatusActive ? 'Active' : 'Inactive';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset ' . $classes]) }}>
    <span class="mr-1.5 h-1.5 w-1.5 rounded-full {{ $isStatusActive ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
    {{ $label }}
</span>
