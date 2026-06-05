<div class="space-y-6">
    <section class="rounded-3xl border border-border/70 bg-card px-6 py-7 shadow-sm sm:px-8">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <div class="text-xs font-semibold uppercase tracking-[0.3em] text-muted-foreground">Rekap</div>
                <h1 class="mt-2 text-3xl font-bold">Laporan</h1>
                <p class="mt-2 max-w-2xl text-sm text-muted-foreground">Rekap aktivitas klinik berdasarkan rentang
                    tanggal dan status pembayaran.</p>
            </div>
        </div>
    </section>

    <x-panel title="Filter">
        <div class="grid gap-3 sm:grid-cols-4">
            <x-field label="Dari">
                <input wire:model.live="reportFrom" type="date"
                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" />
            </x-field>
            <x-field label="Sampai">
                <input wire:model.live="reportTo" type="date"
                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" />
            </x-field>
            <x-field label="Jenis Laporan">
                <select wire:model.live="reportJenis"
                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                    <option value="all">Semua</option>
                    <option value="kunjungan">Kunjungan</option>
                    <option value="pembayaran">Pembayaran</option>
                    <option value="antrian">Antrian</option>
                </select>
            </x-field>
            <x-field label="Status Bayar">
                <select wire:model.live="reportStatus"
                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                    <option value="all">Semua</option>
                    <option value="pending">Pending</option>
                    <option value="paid">Paid</option>
                    <option value="failed">Failed</option>
                </select>
            </x-field>
        </div>
    </x-panel>

    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
        <x-tile color="teal" label="Jumlah Pasien" :value="$reportCounts['patients']" />
        <x-tile color="amber" label="Jumlah Antrian" :value="$reportCounts['queues']" />
        <x-tile color="emerald" label="Jumlah Kunjungan" :value="$reportCounts['visits']" />
        <x-tile color="sky" label="Total Pembayaran" :value="$reportCounts['payments']" />
        <x-tile color="rose" label="Transaksi Pending" :value="$reportPayments->where('status', 'pending')->count()" />
    </div>

    @if ($reportJenis === 'all' || $reportJenis === 'pembayaran')
        <x-panel title="Ringkasan Pembayaran" class="mb-4">
            @if ($reportPayments->isEmpty())
                <div class="rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground">Tidak
                    ada data pada rentang ini.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-xs uppercase text-muted-foreground">
                            <tr class="border-b">
                                <th class="py-2 pr-3">Tanggal</th>
                                <th class="py-2 pr-3">Pasien</th>
                                <th class="py-2 pr-3">Jumlah</th>
                                <th class="py-2 pr-3">Metode</th>
                                <th class="py-2 pr-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($reportPayments as $payment)
                                <tr wire:key="report-payment-{{ $payment->id }}" class="border-b last:border-0">
                                    <td class="py-2 pr-3">{{ $payment->created_at?->format('d M Y') }}</td>
                                    <td class="py-2 pr-3">{{ $payment->visit?->patien?->fullname ?? '-' }}</td>
                                    <td class="py-2 pr-3">Rp {{ number_format($payment->payment_amount) }}</td>
                                    <td class="py-2 pr-3 capitalize">{{ $payment->payment_method }}</td>
                                    <td class="py-2 pr-3"><x-status-badge :status="$payment->status" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-panel>
    @endif

    @if ($reportJenis === 'all' || $reportJenis === 'kunjungan')
        <x-panel title="Ringkasan Kunjungan" class="mb-4">
            @if ($reportVisits->isEmpty())
                <div class="rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground">Tidak
                    ada data pada rentang ini.</div>
            @else
                <ul class="divide-y">
                    @foreach ($reportVisits as $visit)
                        <li wire:key="report-visit-{{ $visit->id }}"
                            class="flex items-center justify-between py-2 text-sm">
                            <div>
                                <div class="font-medium">{{ $visit->patien?->fullname ?? '-' }}</div>
                                <div class="text-xs text-muted-foreground">
                                    {{ $visit->created_at?->format('d M Y H:i') }} ·
                                    {{ $visit->actions ?: '-' }}</div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-panel>
    @endif

    @if ($reportJenis === 'all' || $reportJenis === 'antrian')
        <x-panel title="Ringkasan Antrian">
            @if ($reportQueues->isEmpty())
                <div class="rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground">Tidak
                    ada data pada rentang ini.</div>
            @else
                <ul class="divide-y">
                    @foreach ($reportQueues as $queue)
                        <li wire:key="report-queue-{{ $queue->id }}"
                            class="flex items-center justify-between py-2 text-sm">
                            <div>
                                <div class="font-medium">#{{ $queue->queue_number }} ·
                                    {{ $queue->patien?->fullname ?? '-' }}</div>
                                <div class="text-xs text-muted-foreground">{{ $queue->registration_code }} ·
                                    {{ optional($queue->scheduled_at)->format('d M Y') }}</div>
                            </div>
                            <x-status-badge :status="$queue->status" />
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-panel>
    @endif
</div>
