<div class="space-y-6">
    <section class="rounded-3xl border border-border/70 bg-card px-6 py-7 shadow-sm sm:px-8">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <div class="text-xs font-semibold uppercase tracking-[0.3em] text-muted-foreground">Kasir</div>
                <h1 class="mt-2 text-3xl font-bold">Pembayaran</h1>
                <p class="mt-2 max-w-2xl text-sm text-muted-foreground">Catat pembayaran kunjungan pasien dan
                    pantau status lunas, pending, atau gagal.</p>
            </div>
        </div>
    </section>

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
                                <td class="py-3 pr-3">
                                    <div class="flex justify-start gap-2">
                                        @if ($payment->status === 'paid')
                                            <span
                                                class="rounded-lg border px-3 py-1.5 text-xs font-medium bg-status-done/15 text-status-done border-status-done/30 hover:bg-muted cursor-pointer uppercase">
                                                {{ $payment->status }}
                                            </span>
                                        @else
                                            <button type="button" wire:click="openPayment({{ $payment->visit?->id }})"
                                                class="rounded-lg border px-3 py-1.5 text-xs font-medium bg-status-waiting/15 text-status-waiting border-status-waiting/30 hover:bg-muted cursor-pointer uppercase">
                                                {{ $payment->status }}
                                            </button>
                                        @endif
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
            <div class="max-h-[90vh] w-full max-w-4xl overflow-y-auto rounded-3xl bg-background p-6 shadow-2xl">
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
                            class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">{{ $visit?->id }}
                        </input>
                        <table class="w-full text-sm border-collapse">
                            <tbody>
                                <tr class="border-b border-border/50">
                                    <td class="py-3 pr-4 font-semibold text-muted-foreground w-1/4">Tanggal Kunjungan
                                    </td>
                                    <td class="py-3 text-foreground font-medium">
                                        {{ $visit?->created_at?->format('d M Y H:i') ?? '-' }}
                                    </td>
                                </tr>

                                <tr class="border-b border-border/50">
                                    <td class="py-4 pr-4 font-semibold text-muted-foreground valign-top align-top pt-4">
                                        Catatan SOAP</td>
                                    <td class="py-4">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div class="bg-muted/40 p-3 rounded-xl border border-border/60">
                                                <span
                                                    class="inline-flex items-center rounded-md bg-amber-50 px-2 py-1 text-xs font-medium text-amber-800 ring-1 ring-inset ring-amber-600/20 mb-1">S
                                                    (Subjective)</span>
                                                <p class="text-sm text-foreground/90 mt-1 whitespace-pre-line">
                                                    {{ $visit?->s ?? '-' }}</p>
                                            </div>
                                            <div class="bg-muted/40 p-3 rounded-xl border border-border/60">
                                                <span
                                                    class="inline-flex items-center rounded-md bg-sky-50 px-2 py-1 text-xs font-medium text-sky-800 ring-1 ring-inset ring-sky-600/20 mb-1">O
                                                    (Objective)</span>
                                                <p class="text-sm text-foreground/90 mt-1 whitespace-pre-line">
                                                    {{ $visit?->o ?? '-' }}</p>
                                            </div>
                                            <div class="bg-muted/40 p-3 rounded-xl border border-border/60">
                                                <span
                                                    class="inline-flex items-center rounded-md bg-emerald-50 px-2 py-1 text-xs font-medium text-emerald-800 ring-1 ring-inset ring-emerald-600/20 mb-1">A
                                                    (Assessment)</span>
                                                <p class="text-sm text-foreground/90 mt-1 whitespace-pre-line">
                                                    {{ $visit?->a ?? '-' }}</p>
                                            </div>
                                            <div class="bg-muted/40 p-3 rounded-xl border border-border/60">
                                                <span
                                                    class="inline-flex items-center rounded-md bg-purple-50 px-2 py-1 text-xs font-medium text-purple-800 ring-1 ring-inset ring-purple-600/20 mb-1">P
                                                    (Plan)</span>
                                                <p class="text-sm text-foreground/90 mt-1 whitespace-pre-line">
                                                    {{ $visit?->p ?? '-' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="py-3 pr-4 font-semibold text-muted-foreground align-top pt-3">Tindakan
                                        (Actions)</td>
                                    <td class="py-3 text-foreground whitespace-pre-line">{{ $visit?->actions ?? '-' }}
                                    </td>
                                </tr>
                            </tbody>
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
                    <div class="rounded-xl bg-muted px-4 py-3 text-sm">
                        Kembalian: <b>Rp {{ number_format((int) $paymentForm['return_amount']) }}</b>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <input wire:model="paymentForm.payment_method"
                            class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" value="cash"
                            hidden />
                        <input wire:model="paymentForm.status"
                            class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" value="paid"
                            hidden />
                    </div>
                    <div class="flex items-center justify-end gap-2 border-t pt-4">
                        <button type="button" wire:click="closePaymentModal"
                            class="rounded-xl border px-4 py-2 text-sm font-medium hover:bg-muted hover:cursor-pointer">Batal</button>
                        <button type="submit"
                            class="rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground hover:cursor-pointer">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
