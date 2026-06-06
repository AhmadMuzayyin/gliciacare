<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', 'Laravel') }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="min-h-screen">
    @if (auth()->user())
        @php
            $user = auth()->user();
            $menu = [
                ['route' => 'app.dashboard', 'label' => 'Dashboard', 'icon' => 'layout'],
                ['route' => 'app.pasien', 'label' => 'Pasien', 'icon' => 'users', 'roles' => ['admin', 'staff']],
                [
                    'route' => 'app.antrian',
                    'label' => 'Antrian',
                    'icon' => 'queue',
                    'roles' => ['admin', 'staff'],
                ],
                [
                    'route' => 'app.kunjungan',
                    'label' => 'Kunjungan',
                    'icon' => 'visit',
                    'roles' => ['admin', 'staff', 'dokter'],
                ],
                [
                    'route' => 'app.pembayaran',
                    'label' => 'Pembayaran',
                    'icon' => 'payment',
                    'roles' => ['admin', 'staff'],
                ],
                ['route' => 'app.laporan', 'label' => 'Laporan', 'icon' => 'report', 'roles' => ['admin']],
                ['route' => 'app.pengguna', 'label' => 'Pengguna', 'icon' => 'user', 'roles' => ['admin']],
                ['route' => 'app.pengaturan', 'label' => 'Pengaturan', 'icon' => 'settings', 'roles' => ['admin']],
            ];
            $menu = array_values(
                array_filter($menu, function ($item) use ($user) {
                    if (!isset($item['roles'])) {
                        return true;
                    }
                    return in_array($user?->role, $item['roles'], true);
                }),
            );
            $settingName = $setting?->business ?? config('app.name', 'GliciaCare');
        @endphp
        <div class="min-h-screen">
            <header class="sticky top-0 z-30 border-b bg-background/80 backdrop-blur">
                <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-3">
                    <a href="{{ route('app.dashboard') }}" wire:navigate class="flex items-center gap-2">
                        <div class="grid h-10 w-10 place-items-center">
                            @if ($setting?->icon)
                                <img src="{{ $setting->icon }}" alt="Logo" class="rounded-md object-cover">
                            @else
                                <span class="text-sm font-bold">G</span>
                            @endif
                        </div>
                        <div class="leading-tight">
                            <div class="text-sm font-bold">{{ $settingName }}</div>
                            <div class="text-[10px] uppercase tracking-[0.28em] text-muted-foreground">
                                {{ $user?->role === 'admin' ? 'Administrator' : 'Staff' }}
                            </div>
                        </div>
                    </a>

                    <div class="flex items-center gap-2">
                        <div class="hidden text-right text-xs sm:block">
                            <div class="font-medium">{{ $user?->name }}</div>
                            <div class="text-muted-foreground">{{ $user?->email }}</div>
                        </div>
                        <livewire:logout />
                    </div>
                </div>

                <nav class="border-t bg-background/60">
                    <div class="mx-auto flex max-w-7xl gap-1 overflow-x-auto px-2 py-2">
                        @foreach ($menu as $item)
                            @php($active = request()->routeIs($item['route']))
                            <a href="{{ route($item['route']) }}" wire:navigate
                                class="inline-flex shrink-0 items-center gap-1.5 rounded-md px-3 py-1.5 text-xs font-medium transition-colors {{ $active ? 'bg-primary text-primary-foreground' : 'text-muted-foreground hover:bg-muted hover:text-foreground' }}"
                                wire:key="queue-active-{{ $item['route'] }}">
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </nav>
            </header>

            <main class="mx-auto max-w-7xl px-4 py-6 sm:py-8">
                {{ $slot }}
            </main>
        </div>
    @else
        {{ $slot }}
    @endif
    @livewireScripts
</body>

</html>
