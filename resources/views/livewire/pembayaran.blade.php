<div class="space-y-6">
    <section class="rounded-3xl border border-border/70 bg-card px-6 py-7 shadow-sm sm:px-8">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <div class="text-xs font-semibold uppercase tracking-[0.3em] text-muted-foreground">Kasir</div>
                <h1 class="mt-2 text-3xl font-bold">Pembayaran</h1>
                <p class="mt-2 max-w-2xl text-sm text-muted-foreground">Catat pembayaran kunjungan pasien dan
                    pantau status lunas, pending, atau gagal.</p>
            </div>
            <button type="button" wire:click="openCreatePayment"
                class="inline-flex items-center justify-center rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground shadow-sm transition hover:opacity-95">Tambah
                Pembayaran</button>
        </div>
    </section>

    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        <x-tile color="emerald" label="Total Lunas" :value="$paymentCounts['paid']" />
        <x-tile color="amber" label="Pending" :value="$paymentCounts['pending']" />
        <x-tile color="rose" label="Gagal" :value="$paymentCounts['failed']" />
        <x-tile color="teal" label="Total Transaksi" :value="$paymentCounts['total']" />
    </div>

    <x-panel title="Daftar Pembayaran">
        @if ($payments->isEmpty())
            <div class="rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground">Belum ada
                pembayaran.</div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="text-left text-xs uppercase text-muted-foreground">
                        <tr class="border-b">
                            <th class="py-2 pr-3">Pasien</th>
                            <th class="py-2 pr-3">Tanggal</th>
                            <th class="py-2 pr-3">Total</th>
                            <th class="py-2 pr-3">Bayar</th>
                            <th class="py-2 pr-3">Kembali</th>
                            <th class="py-2 pr-3">Metode</th>
                            <th class="py-2 pr-3">Status</th>
                            <th class="py-2 pr-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payments as $payment)
                            <tr wire:key="payment-{{ $payment->id }}" class="border-b last:border-0">
                                <td class="py-3 pr-3 font-medium">{{ $payment->visit?->patien?->fullname ?? '-' }}</td>
                                <td class="py-3 pr-3">{{ $payment->created_at?->format('d M Y') }}</td>
                                <td class="py-3 pr-3">Rp {{ number_format($payment->cost_total) }}</td>
                                <td class="py-3 pr-3">Rp {{ number_format($payment->payment_amount) }}</td>
                                <td class="py-3 pr-3">Rp {{ number_format($payment->return_amount) }}</td>
                                <td class="py-3 pr-3 capitalize">{{ $payment->payment_method }}</td>
                                <td class="py-3 pr-3"><x-status-badge :status="$payment->status" /></td>
                                <td class="py-3 pr-3">
                                    <div class="flex justify-end gap-2">
                                        <button type="button"
                                            wire:click="openPayment({{ $payment->visit?->id }}, 'paid')"
                                            class="rounded-lg border px-3 py-1.5 text-xs font-medium bg-status-done/15 text-status-done border-status-done/30 hover:bg-muted cursor-pointer">
                                            Paid
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-panel>

    @if ($paymentModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4 py-8">
            <div class="w-full max-w-2xl rounded-3xl bg-background p-6 shadow-2xl">
                <div class="flex items-center justify-between gap-3 border-b pb-4">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-[0.3em] text-muted-foreground">
                            Selesaikan Pembayaran
                        </div>
                        <h2 class="mt-1 text-2xl font-bold">{{ $visit?->patien?->fullname ?? '-' }}</h2>
                        <div class="text-xs font-semibold uppercase tracking-[0.3em] text-muted-foreground mt-1">
                            #<span class="text-tile-rose">{{ $visit?->queue?->queue_number ?? '-' }}</span> ·
                            <span class="text-tile-teal">{{ $visit?->queue?->registration_code ?? '-' }}</span>
                        </div>
                    </div>
                    <button type="button" wire:click="closePaymentModal"
                        class="rounded-full border px-3 py-1.5 text-sm hover:bg-muted">Tutup</button>
                </div>

                <form wire:submit.prevent="savePayment" class="mt-5 space-y-4">
                    <x-field label="Kunjungan">
                        <input wire:model="paymentForm.visit_id"
                            class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm"
                            value="{{ $visit?->id }}" hidden />
                        <table class="w-full text-sm">
                            <td class="py-2 pr-3 font-medium">Tanggal Kunjungan</td>
                            <td class="py-2 pr-3">{{ $visit?->created_at?->format('d M Y H:i') ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="py-2 pr-3 font-medium">S</td>
                                <td class="py-2 pr-3">
                                    <textarea class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" rows="3" disabled>{{ $visit?->s ?? '-' }}
                                    </textarea>
                                </td>

                                <td class="py-2 pr-3 font-medium">O</td>
                                <td class="py-2 pr-3">
                                    <textarea class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" rows="3" disabled>{{ $visit?->o ?? '-' }}
                                    </textarea>
                                </td>
                            </tr>
                            <tr>
                                <td class="py-2 pr-3 font-medium">A</td>
                                <td class="py-2 pr-3">
                                    <textarea class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" rows="3" disabled>{{ $visit?->a ?? '-' }}
                                    </textarea>
                                </td>
                                <td class="py-2 pr-3 font-medium">P</td>
                                <td class="py-2 pr-3">
                                    <textarea class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" rows="3" disabled>{{ $visit?->p ?? '-' }}
                                    </textarea>
                                </td>
                            </tr>
                            <tr>
                                <td class="py-2 pr-3 font-medium">Actions</td>
                                <td class="py-2 pr-3">{{ $visit?->actions ?? '-' }}</td>
                            </tr>
                        </table>
                    </x-field>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-field label="Biaya">
                            <input wire:model.live="paymentForm.cost_total" type="number"
                                class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" />
                        </x-field>
                        <x-field label="Bayar">
                            <input wire:model.live="paymentForm.payment_amount" type="number"
                                class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" />
                        </x-field>
                    </div>
                    <div class="rounded-xl bg-muted px-4 py-3 text-sm">Kembalian: <b>Rp
                            {{ number_format((int) $paymentForm['return_amount']) }}</b></div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <input wire:model="paymentForm.payment_method"
                            class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" value="cash"
                            hidden />
                        <input wire:model="paymentForm.status"
                            class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm"
                            value="paid" hidden />
                    </div>
                    <div class="flex items-center justify-end gap-2 border-t pt-4">
                        <button type="button" wire:click="closePaymentModal"
                            class="rounded-xl border px-4 py-2 text-sm font-medium hover:bg-muted">Batal</button>
                        <button type="submit"
                            class="rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
