@props([
    'show' => false,
    'title' => null,
    'description' => null,
    'maxWidth' => 'lg',
    'footer' => null,
])

@php
    $maxWidthClass = match ($maxWidth) {
        'sm' => 'max-w-sm',
        'md' => 'max-w-md',
        'lg' => 'max-w-lg',
        'xl' => 'max-w-xl',
        '2xl' => 'max-w-2xl',
        default => 'max-w-lg',
    };
@endphp

<div x-data="{ show: @entangle($attributes->wire('model')) }" x-show="show" x-cloak class="relative z-50" role="dialog" aria-modal="true">
    {{-- Overlay --}}
    <div x-show="show" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black/80"
        @click="show = false"></div>

    {{-- Panel --}}
    <div class="fixed inset-0 flex items-center justify-center p-4">
        <div x-show="show" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="relative w-full {{ $maxWidthClass }} rounded-lg border bg-background p-6 shadow-lg" @click.stop>
            {{-- Close --}}
            <button type="button"
                class="absolute right-4 top-4 cursor-pointer rounded-sm opacity-70 ring-offset-background transition-opacity hover:opacity-100 focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2"
                @click="show = false">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
                <span class="sr-only">Tutup</span>
            </button>

            {{-- Header --}}
            @if ($title || $description)
                <div class="mb-4 flex flex-col space-y-1.5">
                    @if ($title)
                        <h2 class="text-lg font-semibold leading-none tracking-tight">{{ $title }}</h2>
                    @endif
                    @if ($description)
                        <p class="text-sm text-muted-foreground">{{ $description }}</p>
                    @endif
                </div>
            @endif

            {{-- Body --}}
            {{ $slot }}

            {{-- Footer --}}
            @if ($footer)
                <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    {{ $footer }}
                </div>
            @endif
        </div>
    </div>
</div>
