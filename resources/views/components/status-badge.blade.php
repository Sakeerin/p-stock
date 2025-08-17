@props(['status'])

@php
    $map = [
        'available' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'ring' => 'ring-emerald-200', 'label' => 'ห้องว่าง'],
        'unavailable' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'ring' => 'ring-rose-200', 'label' => 'ห้องไม่ว่าง'],
        'other' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-800', 'ring' => 'ring-amber-200', 'label' => 'อื่น ๆ'],
    ];
    $s = $map[$status] ?? $map['other'];
@endphp

<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium {{ $s['bg'] }} {{ $s['text'] }} ring-1 {{ $s['ring'] }}">
    <span class="h-1.5 w-1.5 rounded-full {{ $status === 'available' ? 'bg-emerald-500' : ($status === 'unavailable' ? 'bg-rose-500' : 'bg-amber-500') }}"></span>
    {{ $s['label'] }}
</span>
