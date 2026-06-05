<div class="space-y-6">
    <section class="rounded-3xl border border-border/70 bg-card px-6 py-7 shadow-sm sm:px-8">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <div class="text-xs font-semibold uppercase tracking-[0.3em] text-muted-foreground">SOAP</div>
                <h1 class="mt-2 text-3xl font-bold">Kunjungan</h1>
                <p class="mt-2 max-w-2xl text-sm text-muted-foreground">Catat kunjungan pasien, isi SOAP, dan lihat
                    riwayat pasien pada satu layar.</p>
            </div>
            <button type="button" wire:click="openCreateVisit"
                class="inline-flex items-center justify-center rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground shadow-sm transition hover:opacity-95">Entri
                Baru</button>
        </div>
    </section>

    <div class="grid gap-4 lg:grid-cols-5">
        <x-panel class="lg:col-span-2" title="Daftar Kunjungan">
            @if ($visits->isEmpty())
                <div class="rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground">Belum
                    ada kunjungan.</div>
            @else
                <div class="space-y-2">
                    @foreach ($visits as $visit)
                        <div wire:key="visit-{{ $visit->id }}" class="rounded-2xl border bg-background p-4 text-sm">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <div class="font-medium">{{ $visit->patien?->fullname ?? 'Tanpa nama' }}</div>
                                    <div class="text-xs text-muted-foreground">
                                        {{ $visit->created_at?->format('d M Y H:i') }} ·
                                        {{ $visit->actions ?: 'Tanpa tindakan' }}</div>
                                </div>
                                <div class="flex gap-1">
                                    <button type="button" wire:click="openVisitHistory({{ $visit->patien_id }})"
                                        class="rounded-lg border px-2.5 py-1 text-xs hover:bg-muted">Riwayat</button>
                                    <button type="button" wire:click="deleteVisit({{ $visit->id }})"
                                        class="rounded-lg border px-2.5 py-1 text-xs text-destructive hover:bg-destructive/5">Hapus</button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-panel>

        <x-panel class="lg:col-span-3" title="Entri Kunjungan">
            <form wire:submit.prevent="saveVisit" class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <x-field label="Pasien">
                    <select wire:model.live="visitForm.patien_id"
                        class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                        <option value="">Pilih pasien</option>
                        @foreach ($visitPatients as $patient)
                            <option value="{{ $patient->id }}">{{ $patient->rm }} · {{ $patient->fullname }}
                            </option>
                        @endforeach
                    </select>
                </x-field>
                <x-field label="Antrian">
                    <select wire:model="visitForm.queue_id"
                        class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                        <option value="">Pilih antrian</option>
                        @foreach ($visitQueues as $queue)
                            <option value="{{ $queue->id }}">#{{ $queue->queue_number }} ·
                                {{ $queue->registration_code }}</option>
                        @endforeach
                    </select>
                </x-field>
                <x-field label="S">
                    <textarea wire:model="visitForm.s" rows="3"
                        class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm"></textarea>
                </x-field>
                <x-field label="O">
                    <textarea wire:model="visitForm.o" rows="3"
                        class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm"></textarea>
                </x-field>
                <x-field label="A">
                    <textarea wire:model="visitForm.a" rows="3"
                        class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm"></textarea>
                </x-field>
                <x-field label="P">
                    <textarea wire:model="visitForm.p" rows="3"
                        class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm"></textarea>
                </x-field>
                <x-field label="Actions" class="sm:col-span-2">
                    <textarea wire:model="visitForm.actions" rows="2"
                        class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm"></textarea>
                </x-field>
                <div class="sm:col-span-2 flex items-center justify-end gap-2 border-t pt-4">
                    <button type="button" wire:click="closeVisitModal"
                        class="rounded-xl border px-4 py-2 text-sm font-medium hover:bg-muted">Batal</button>
                    <button type="submit"
                        class="rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground">Simpan
                        Kunjungan</button>
                </div>
            </form>
        </x-panel>
    </div>

    @if ($visitHistoryPatientId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4 py-8">
            <div class="w-full max-w-2xl rounded-3xl bg-background p-6 shadow-2xl">
                <div class="flex items-center justify-between gap-3 border-b pb-4">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-[0.3em] text-muted-foreground">Riwayat
                        </div>
                        <h2 class="mt-1 text-2xl font-bold">Pasien</h2>
                    </div>
                    <button type="button" wire:click="closeVisitHistory"
                        class="rounded-full border px-3 py-1.5 text-sm hover:bg-muted">Tutup</button>
                </div>
                <div class="mt-5 space-y-3 max-h-[60vh] overflow-y-auto pr-1">
                    @forelse ($visitHistory as $visit)
                        <div class="rounded-2xl border bg-background p-4 text-sm"
                            wire:key="history-{{ $visit->id }}">
                            <div class="text-xs text-muted-foreground">
                                {{ $visit->created_at?->format('d M Y H:i') }}</div>
                            <div class="mt-1 font-medium">{{ $visit->actions ?: 'Tanpa tindakan' }}</div>
                            <div class="mt-2 grid grid-cols-2 gap-2 text-xs text-muted-foreground">
                                <div><b>S:</b> {{ $visit->s ?: '-' }}</div>
                                <div><b>O:</b> {{ $visit->o ?: '-' }}</div>
                                <div><b>A:</b> {{ $visit->a ?: '-' }}</div>
                                <div><b>P:</b> {{ $visit->p ?: '-' }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground">
                            Belum ada riwayat.</div>
                    @endforelse
                </div>
            </div>
        </div>
    @endif
</div>
