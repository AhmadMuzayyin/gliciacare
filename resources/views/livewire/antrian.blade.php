<div class="space-y-6">
    <section class="rounded-3xl border border-border/70 bg-card px-6 py-7 shadow-sm sm:px-8">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <div class="text-xs font-semibold uppercase tracking-[0.3em] text-muted-foreground">Operasional</div>
                <h1 class="mt-2 text-3xl font-bold">Antrian</h1>
                <p class="mt-2 max-w-2xl text-sm text-muted-foreground">Kelola antrian pasien hari ini, ubah
                    status, dan pantau antrean yang masih aktif.</p>
            </div>
            <button type="button" wire:click="openCreateQueue"
                class="inline-flex items-center justify-center rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground shadow-sm transition hover:opacity-95">Tambah
                Antrian</button>
        </div>
    </section>

    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        <x-tile color="amber" label="Menunggu" :value="$queueCounts['waiting']" />
        <x-tile color="sky" label="Diproses" :value="$queueCounts['progress']" />
        <x-tile color="emerald" label="Selesai" :value="$queueCounts['completed']" />
        <x-tile color="teal" label="Total Antrian" :value="$queueCounts['total']" />
    </div>

    <div class="grid gap-4 xl:grid-cols-2">
        <x-panel title="Antrian Aktif">
            @if ($activeQueues->isEmpty())
                <div class="rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground">Tidak
                    ada antrian aktif.</div>
            @else
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach ($activeQueues as $queue)
                        <div wire:key="queue-active-{{ $queue->id }}"
                            class="rounded-2xl border bg-background p-4 shadow-sm">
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
                            <div class="mt-3 flex flex-wrap gap-2">
                                @if ($queue->status === 'waiting')
                                    <button type="button"
                                        wire:click="setQueueStatus({{ $queue->id }}, 'in_progress')"
                                        class="rounded-lg border px-3 py-1.5 text-xs font-medium hover:bg-muted">Panggil</button>
                                @endif
                                {{-- @if ($queue->status === 'in_progress')
                                    <button type="button" wire:click="setQueueStatus({{ $queue->id }}, 'completed')"
                                        class="rounded-lg border px-3 py-1.5 text-xs font-medium hover:bg-muted">Selesai</button>
                                @endif --}}
                                {{-- <button type="button" wire:click="setQueueStatus({{ $queue->id }}, 'waiting')"
                                    class="rounded-lg border px-3 py-1.5 text-xs font-medium hover:bg-muted">Waiting</button> --}}
                                <button type="button" wire:click="deleteQueue({{ $queue->id }})"
                                    class="rounded-lg border px-3 py-1.5 text-xs font-medium text-destructive hover:bg-destructive/5">Hapus</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-panel>

        <x-panel title="Antrian Selesai">
            @if ($completedQueues->isEmpty())
                <div class="rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground">Belum
                    ada antrian selesai.</div>
            @else
                <ul class="space-y-2">
                    @foreach ($completedQueues as $queue)
                        <li wire:key="queue-completed-{{ $queue->id }}"
                            class="rounded-2xl border bg-background p-4 text-sm">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <div class="font-medium">#{{ $queue->queue_number }} ·
                                        {{ $queue->patien?->fullname ?? 'Tanpa nama' }}</div>
                                    <div class="text-xs text-muted-foreground">{{ $queue->registration_code }} ·
                                        {{ optional($queue->scheduled_at)->format('d M Y') }}</div>
                                </div>
                                <x-status-badge :status="$queue->status" />
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-panel>
    </div>

    @if ($queueModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4 py-8">
            <div class="w-full max-w-xl rounded-3xl bg-background p-6 shadow-2xl">
                <div class="flex items-center justify-between gap-3 border-b pb-4">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-[0.3em] text-muted-foreground">Tambah</div>
                        <h2 class="mt-1 text-2xl font-bold">Antrian</h2>
                    </div>
                    <button type="button" wire:click="closeQueueModal"
                        class="rounded-full border px-3 py-1.5 text-sm hover:bg-muted">Tutup</button>
                </div>
                <form wire:submit.prevent="saveQueue" class="mt-5 space-y-4">
                    <x-field label="Pasien">
                        <select wire:model="queueForm.patien_id"
                            class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                            <option value="">Pilih pasien</option>
                            @foreach ($queuePatients as $patient)
                                <option value="{{ $patient->id }}">{{ $patient->rm }} ·
                                    {{ $patient->fullname }}</option>
                            @endforeach
                        </select>
                    </x-field>
                    <x-field label="Jadwal Kunjungan">
                        <input wire:model="queueForm.scheduled_at" type="date"
                            class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" />
                    </x-field>
                    <x-field label="Status">
                        <select wire:model="queueForm.status"
                            class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                            <option value="waiting">Waiting</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                        </select>
                    </x-field>
                    <div class="flex items-center justify-end gap-2 border-t pt-4">
                        <button type="button" wire:click="closeQueueModal"
                            class="rounded-xl border px-4 py-2 text-sm font-medium hover:bg-muted">Batal</button>
                        <button type="submit"
                            class="rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
