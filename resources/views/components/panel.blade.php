@props([
    'title' => null,
    'class' => '',
])

<div {{ $attributes->class(['rounded-xl border bg-card/70 p-4 shadow-sm backdrop-blur-sm sm:p-5', $class]) }}>
    @if ($title || isset($actions))
        <div class="mb-3 flex items-center justify-between gap-3">
            @if ($title)
                <h2 class="text-base font-semibold">{{ $title }}</h2>
            @endif
            @isset($actions)
                <div>{{ $actions }}</div>
            @endisset
        </div>
    @endif

    {{ $slot }}
</div>
