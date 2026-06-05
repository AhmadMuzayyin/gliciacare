@props(['label', 'help' => null])

<div {{ $attributes->class(['space-y-1.5']) }}>
    <label class="text-xs font-medium uppercase tracking-wide text-muted-foreground">{{ $label }}</label>
    {{ $slot }}
    @if ($help)
        <p class="text-xs text-muted-foreground">{{ $help }}</p>
    @endif
</div>
