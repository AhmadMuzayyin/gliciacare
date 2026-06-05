@php
    $settingName = $setting?->business ?? config('app.name', 'GliciaCare');
@endphp

<div class="space-y-6">
    <section class="overflow-hidden rounded-3xl border border-border/70 bg-card shadow-sm">
        <div
            class="relative isolate overflow-hidden bg-gradient-to-r from-teal-600 via-cyan-600 to-sky-700 px-6 py-7 text-white sm:px-8 sm:py-8">
            <div
                class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(255,255,255,0.22),transparent_36%),radial-gradient(circle_at_bottom_left,rgba(255,255,255,0.14),transparent_30%)]">
            </div>
            <div class="relative flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-3xl space-y-3">
                    <div
                        class="inline-flex rounded-full border border-white/20 bg-white/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.3em] text-white/85">
                        {{ $settingName }}</div>
                    <div>
                        <h1 class="text-3xl font-bold leading-tight sm:text-4xl">Operasional klinik yang dibaca
                            cepat, dikerjakan rapi.</h1>
                        <p class="mt-3 max-w-2xl text-sm leading-6 text-white/80 sm:text-base">Dashboard ini
                            merangkum pasien, antrian, kunjungan, dan pembayaran dengan data langsung dari model
                            Laravel.</p>
                    </div>
                </div>
                <div class="grid gap-3 text-sm sm:grid-cols-3 lg:min-w-[28rem]">
                    <div class="rounded-2xl border border-white/15 bg-white/10 px-4 py-3 backdrop-blur">
                        <div class="text-white/70">Pasien</div>
                        <div class="mt-1 text-2xl font-bold">{{ $dashboard['patients'] }}</div>
                    </div>
                    <div class="rounded-2xl border border-white/15 bg-white/10 px-4 py-3 backdrop-blur">
                        <div class="text-white/70">Antrian Aktif</div>
                        <div class="mt-1 text-2xl font-bold">{{ $dashboard['queues'] }}</div>
                    </div>
                    <div class="rounded-2xl border border-white/15 bg-white/10 px-4 py-3 backdrop-blur">
                        <div class="text-white/70">Pembayaran Lunas</div>
                        <div class="mt-1 text-2xl font-bold">{{ number_format($dashboard['paid_total']) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        <x-tile color="teal" label="Total Pasien" :value="$dashboard['patients']" />
        <x-tile color="amber" label="Total Antrian" :value="$dashboard['queues']" />
        <x-tile color="emerald" label="Total Kunjungan" :value="$dashboard['visits']" />
        <x-tile color="sky" label="Total Pembayaran" :value="$dashboard['payments']" />
    </div>

    <div class="grid gap-4 xl:grid-cols-3">
        <x-panel class="xl:col-span-2" title="Antrian Aktif">
            @if ($dashboard['active_queues']->isEmpty())
                <div class="rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground">Belum ada
                    antrian aktif.</div>
            @else
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach ($dashboard['active_queues'] as $queue)
                        <div class="rounded-2xl border bg-background p-4 shadow-sm"
                            wire:key="dashboard-queue-{{ $queue->id }}">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <div class="text-xs font-medium uppercase tracking-[0.24em] text-muted-foreground">
                                        {{ $queue->registration_code }}</div>
                                    <div class="mt-1 text-lg font-semibold">#{{ $queue->queue_number }} ·
                                        {{ $queue->patien?->fullname ?? 'Tanpa nama' }}</div>
                                    <div class="mt-1 text-xs text-muted-foreground">
                                        {{ optional($queue->scheduled_at)->format('d M Y') }}</div>
                                </div>
                                <x-status-badge :status="$queue->status" />
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-panel>

        <div class="space-y-4">
            <x-panel title="Statistik Cepat">
                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between rounded-xl bg-muted px-4 py-3">
                        <span>Pengguna</span><span class="font-semibold">{{ $user_count }}</span>
                    </div>
                    <div class="flex items-center justify-between rounded-xl bg-muted px-4 py-3"><span>Status
                            login</span><span class="font-semibold">{{ $user ? 'Aktif' : 'Guest' }}</span></div>
                    <div class="flex items-center justify-between rounded-xl bg-muted px-4 py-3">
                        <span>Peran</span><span class="font-semibold">{{ $user?->role ?? '-' }}</span>
                    </div>
                </div>
            </x-panel>

            <x-panel title="Informasi Klinik">
                <div class="space-y-2 text-sm">
                    <div><span class="text-muted-foreground">Pemilik:</span> {{ $setting?->owner ?? '-' }}</div>
                    <div><span class="text-muted-foreground">SIP:</span> {{ $setting?->sip_number ?? '-' }}</div>
                    <div><span class="text-muted-foreground">Telepon:</span> {{ $setting?->telephone ?? '-' }}</div>
                </div>
            </x-panel>
        </div>
    </div>

    <div class="grid gap-4 lg:grid-cols-2">
        <x-panel title="Kunjungan Terbaru">
            @if ($dashboard['recent_visits']->isEmpty())
                <div class="rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground">Belum ada
                    kunjungan.</div>
            @else
                <div class="space-y-3">
                    @foreach ($dashboard['recent_visits'] as $visit)
                        <div class="rounded-2xl border bg-background p-4"
                            wire:key="dashboard-visit-{{ $visit->id }}">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <div class="font-semibold">{{ $visit->patien?->fullname ?? '-' }}</div>
                                    <div class="text-xs text-muted-foreground">
                                        {{ $visit->created_at?->format('d M Y H:i') }} ·
                                        {{ $visit->actions ?: 'Tanpa tindakan' }}</div>
                                </div>
                                <x-status-badge status="completed" />
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-panel>

        <x-panel title="Pembayaran Terbaru">
            @if ($dashboard['recent_payments']->isEmpty())
                <div class="rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground">Belum ada
                    pembayaran.</div>
            @else
                <div class="space-y-3">
                    @foreach ($dashboard['recent_payments'] as $payment)
                        <div class="rounded-2xl border bg-background p-4"
                            wire:key="dashboard-payment-{{ $payment->id }}">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <div class="font-semibold">{{ $payment->visit?->patien?->fullname ?? '-' }}</div>
                                    <div class="text-xs text-muted-foreground">
                                        {{ $payment->created_at?->format('d M Y H:i') }} · Rp
                                        {{ number_format($payment->payment_amount) }}</div>
                                </div>
                                <x-status-badge :status="$payment->status" />
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-panel>
    </div>
</div>
