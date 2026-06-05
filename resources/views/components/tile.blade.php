@props([
    'color' => 'teal',
    'label',
    'value' => null,
    'hint' => null,
    'to' => null,
    'class' => '',
])

@php
    $backgrounds = [
        'teal' => 'bg-tile-teal',
        'emerald' => 'bg-tile-emerald',
        'amber' => 'bg-tile-amber',
        'rose' => 'bg-tile-rose',
        'violet' => 'bg-tile-violet',
        'sky' => 'bg-tile-sky',
        'slate' => 'bg-tile-slate',
        'fuchsia' => 'bg-tile-fuchsia',
    ];
    $background = $backgrounds[$color] ?? $backgrounds['teal'];
@endphp

@if ($to)
    <a href="{{ $to }}"
        {{ $attributes->class(['tile tile-hover block h-full min-h-[120px]', $background, $class]) }}>
        <div class="flex items-start justify-between gap-2">
            <span class="text-xs font-medium uppercase tracking-wider opacity-80">{{ $label }}</span>
            @isset($icon)
                <span>{{ $icon }}</span>
            @endisset
        </div>

        @if ($slot->isNotEmpty())
            <div class="mt-2">{{ $slot }}</div>
        @else
            <div class="mt-2">
                @if ($value !== null)
                    <div class="text-3xl font-bold leading-none">{{ $value }}</div>
                @endif
                @if ($hint)
                    <div class="mt-1 text-xs opacity-80">{{ $hint }}</div>
                @endif
            </div>
        @endif
    </a>
@else
    <div {{ $attributes->class(['tile tile-hover h-full min-h-[120px]', $background, $class]) }}>
        <div class="flex items-start justify-between gap-2">
            <span class="text-xs font-medium uppercase tracking-wider opacity-80">{{ $label }}</span>
            @isset($icon)
                <span>{{ $icon }}</span>
            @endisset
        </div>

        @if ($slot->isNotEmpty())
            <div class="mt-2">{{ $slot }}</div>
        @else
            <div class="mt-2">
                @if ($value !== null)
                    <div class="text-3xl font-bold leading-none">{{ $value }}</div>
                @endif
                @if ($hint)
                    <div class="mt-1 text-xs opacity-80">{{ $hint }}</div>
                @endif
            </div>
        @endif
    </div>
@endif
