@php
    $routeName = request()->route()?->getName();
    $settingName = $setting?->business ?? config('app.name', 'GliciaCare');
@endphp

@if ($routeName === 'app.dashboard')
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
                                        <div
                                            class="text-xs font-medium uppercase tracking-[0.24em] text-muted-foreground">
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
                        <div><span class="text-muted-foreground">Telepon:</span> {{ $setting?->telephone ?? '-' }}
                        </div>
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
                                        <div class="font-semibold">{{ $payment->visit?->patien?->fullname ?? '-' }}
                                        </div>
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
@elseif ($routeName === 'app.pasien')
    <div class="space-y-6">
        <section class="rounded-3xl border border-border/70 bg-card px-6 py-7 shadow-sm sm:px-8">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-[0.3em] text-muted-foreground">Data Master
                    </div>
                    <h1 class="mt-2 text-3xl font-bold">Pasien</h1>
                    <p class="mt-2 max-w-2xl text-sm text-muted-foreground">Kelola data pasien, nomor rekam medis, umur,
                        kunjungan, dan alamat yang terhubung ke tabel lokasi.</p>
                </div>
                <button type="button" wire:click="openCreatePatient"
                    class="inline-flex items-center justify-center rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground shadow-sm transition hover:opacity-95">Tambah
                    Pasien</button>
            </div>
        </section>

        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            <x-tile color="teal" label="Total Pasien" :value="$patientCounts['total']" />
            <x-tile color="sky" label="Laki-laki" :value="$patientCounts['male']" />
            <x-tile color="violet" label="Perempuan" :value="$patientCounts['female']" />
            <x-tile color="emerald" label="Total Kunjungan" :value="$patientCounts['visits']" />
        </div>

        <x-panel title="Daftar Pasien">
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="text-sm text-muted-foreground">Menampilkan {{ $filteredPatients->count() }} data pasien.
                </div>
                <input wire:model.live.debounce.300ms="patientSearch" type="search" placeholder="Cari nama atau RM"
                    class="h-10 w-full rounded-xl border border-input bg-background px-3 text-sm outline-none sm:max-w-sm" />
            </div>

            @if ($filteredPatients->isEmpty())
                <div class="rounded-xl border border-dashed p-10 text-center text-sm text-muted-foreground">Belum ada
                    data pasien.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-xs uppercase text-muted-foreground">
                            <tr class="border-b">
                                <th class="py-2 pr-3">No. RM</th>
                                <th class="py-2 pr-3">Nama</th>
                                <th class="py-2 pr-3">JK</th>
                                <th class="py-2 pr-3">Umur</th>
                                <th class="py-2 pr-3">Telepon</th>
                                <th class="py-2 pr-3">Kunjungan</th>
                                <th class="py-2 pr-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($filteredPatients as $patient)
                                <tr wire:key="patient-{{ $patient->id }}" class="border-b last:border-0">
                                    <td class="py-3 pr-3 font-mono text-xs">{{ $patient->rm }}</td>
                                    <td class="py-3 pr-3 font-medium">{{ $patient->fullname }}</td>
                                    <td class="py-3 pr-3">{{ $patient->gender }}</td>
                                    <td class="py-3 pr-3">{{ $patient->age }}</td>
                                    <td class="py-3 pr-3">{{ $patient->telephone ?: '-' }}</td>
                                    <td class="py-3 pr-3">{{ $patient->visits_count }}</td>
                                    <td class="py-3 pr-3">
                                        <div class="flex justify-end gap-2">
                                            <button type="button"
                                                wire:click="openPatientDetail({{ $patient->id }})"
                                                class="rounded-lg border px-3 py-1.5 text-xs font-medium hover:bg-muted">Detail</button>
                                            <button type="button" wire:click="openEditPatient({{ $patient->id }})"
                                                class="rounded-lg border px-3 py-1.5 text-xs font-medium hover:bg-muted">Edit</button>
                                            <button type="button" wire:click="deletePatient({{ $patient->id }})"
                                                class="rounded-lg border px-3 py-1.5 text-xs font-medium text-destructive hover:bg-destructive/5">Hapus</button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-panel>

        @if ($patientModalOpen)
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4 py-8">
                <div class="max-h-[90vh] w-full max-w-4xl overflow-y-auto rounded-3xl bg-background p-6 shadow-2xl">
                    <div class="flex items-center justify-between gap-3 border-b pb-4">
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-[0.3em] text-muted-foreground">
                                {{ $editingPatientId ? 'Edit' : 'Tambah' }}</div>
                            <h2 class="mt-1 text-2xl font-bold">Data Pasien</h2>
                        </div>
                        <button type="button" wire:click="closePatientModal"
                            class="rounded-full border px-3 py-1.5 text-sm hover:bg-muted">Tutup</button>
                    </div>

                    <form wire:submit.prevent="savePatient" class="mt-5 space-y-5">
                        <div class="grid gap-4 md:grid-cols-2">
                            <x-field label="No. RM"><input wire:model="patientForm.rm" type="text"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                            <x-field label="Nama Lengkap"><input wire:model="patientForm.fullname" type="text"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                            <x-field label="Tanggal Lahir"><input wire:model.live="patientForm.date_of_birth"
                                    type="date"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                            <x-field label="Jenis Kelamin">
                                <select wire:model="patientForm.gender"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </x-field>
                            <x-field label="Nomor Telepon"><input wire:model="patientForm.telephone" type="text"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                            <x-field label="Umur"><input wire:model="patientForm.age" type="number" readonly
                                    class="w-full rounded-xl border border-input bg-muted px-3 py-2 text-sm" /></x-field>
                            <x-field label="Jumlah Kunjungan"><input wire:model="patientForm.visits_count"
                                    type="number"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                        </div>

                        <div class="grid gap-4 md:grid-cols-2">
                            <x-field label="Provinsi">
                                <select wire:model.live="patientForm.provinsi_id"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                                    <option value="">Pilih provinsi</option>
                                    @foreach ($locationOptions['provinsis'] as $provinsi)
                                        <option value="{{ $provinsi->id }}">{{ $provinsi->name }}</option>
                                    @endforeach
                                </select>
                            </x-field>
                            <x-field label="Kabupaten">
                                <select wire:model.live="patientForm.kabupaten_id"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                                    <option value="">Pilih kabupaten</option>
                                    @foreach ($locationOptions['kabupatens'] as $kabupaten)
                                        <option value="{{ $kabupaten->id }}">{{ $kabupaten->name }}</option>
                                    @endforeach
                                </select>
                            </x-field>
                            <x-field label="Kecamatan">
                                <select wire:model.live="patientForm.kecamatan_id"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                                    <option value="">Pilih kecamatan</option>
                                    @foreach ($locationOptions['kecamatans'] as $kecamatan)
                                        <option value="{{ $kecamatan->id }}">{{ $kecamatan->name }}</option>
                                    @endforeach
                                </select>
                            </x-field>
                            <x-field label="Kelurahan">
                                <select wire:model.live="patientForm.kelurahan_id"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                                    <option value="">Pilih kelurahan</option>
                                    @foreach ($locationOptions['kelurahans'] as $kelurahan)
                                        <option value="{{ $kelurahan->id }}">{{ $kelurahan->name }}</option>
                                    @endforeach
                                </select>
                            </x-field>
                        </div>

                        <div class="flex items-center justify-end gap-2 border-t pt-4">
                            <button type="button" wire:click="closePatientModal"
                                class="rounded-xl border px-4 py-2 text-sm font-medium hover:bg-muted">Batal</button>
                            <button type="submit"
                                class="rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        @if ($detailPatient)
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4 py-8">
                <div class="w-full max-w-2xl rounded-3xl bg-background p-6 shadow-2xl">
                    <div class="flex items-center justify-between gap-3 border-b pb-4">
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-[0.3em] text-muted-foreground">Detail
                            </div>
                            <h2 class="mt-1 text-2xl font-bold">Pasien</h2>
                        </div>
                        <button type="button" wire:click="closePatientDetail"
                            class="rounded-full border px-3 py-1.5 text-sm hover:bg-muted">Tutup</button>
                    </div>

                    <div class="mt-5 grid gap-3 text-sm sm:grid-cols-2">
                        <x-panel title="Identitas">
                            <div class="space-y-2">
                                <div><span class="text-muted-foreground">No. RM:</span> {{ $detailPatient->rm }}</div>
                                <div><span class="text-muted-foreground">Nama:</span> {{ $detailPatient->fullname }}
                                </div>
                                <div><span class="text-muted-foreground">Tanggal Lahir:</span>
                                    {{ $detailPatient->date_of_birth?->format('d M Y') ?? '-' }}</div>
                                <div><span class="text-muted-foreground">JK:</span> {{ $detailPatient->gender }}</div>
                            </div>
                        </x-panel>
                        <x-panel title="Kontak & Kunjungan">
                            <div class="space-y-2">
                                <div><span class="text-muted-foreground">Telepon:</span>
                                    {{ $detailPatient->telephone ?: '-' }}</div>
                                <div><span class="text-muted-foreground">Umur:</span> {{ $detailPatient->age }}</div>
                                <div><span class="text-muted-foreground">Kunjungan:</span>
                                    {{ $detailPatient->visits_count }}</div>
                            </div>
                        </x-panel>
                        <x-panel class="sm:col-span-2" title="Alamat">
                            <div class="text-sm">
                                {{ collect([$detailPatient->address?->kelurahan?->name, $detailPatient->address?->kecamatan?->name, $detailPatient->address?->kabupaten?->name, $detailPatient->address?->provinsi?->name])->filter()->join(', ') ?:'-' }}
                            </div>
                        </x-panel>
                    </div>
                </div>
            </div>
        @endif
    </div>
@elseif ($routeName === 'app.antrian')
    <div class="space-y-6">
        <section class="rounded-3xl border border-border/70 bg-card px-6 py-7 shadow-sm sm:px-8">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-[0.3em] text-muted-foreground">Operasional
                    </div>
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
                                        <div
                                            class="text-xs font-medium uppercase tracking-[0.24em] text-muted-foreground">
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
                                    @if ($queue->status === 'in_progress')
                                        <button type="button"
                                            wire:click="setQueueStatus({{ $queue->id }}, 'completed')"
                                            class="rounded-lg border px-3 py-1.5 text-xs font-medium hover:bg-muted">Selesai</button>
                                    @endif
                                    <button type="button"
                                        wire:click="setQueueStatus({{ $queue->id }}, 'waiting')"
                                        class="rounded-lg border px-3 py-1.5 text-xs font-medium hover:bg-muted">Waiting</button>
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
                            <div class="text-xs font-semibold uppercase tracking-[0.3em] text-muted-foreground">Tambah
                            </div>
                            <h2 class="mt-1 text-2xl font-bold">Antrian</h2>
                        </div>
                        <button type="button" wire:click="closeQueueModal"
                            class="rounded-full border px-3 py-1.5 text-sm hover:bg-muted">Tutup</button>
                    </div>
                    <form wire:submit.prevent="saveQueue" class="mt-5 space-y-4">
                        <x-field label="Pasien"><select wire:model="queueForm.patien_id"
                                class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                                <option value="">Pilih pasien</option>
                                @foreach ($queuePatients as $patient)
                                    <option value="{{ $patient->id }}">{{ $patient->rm }} ·
                                        {{ $patient->fullname }}</option>
                                @endforeach
                            </select></x-field>
                        <x-field label="Jadwal Kunjungan"><input wire:model="queueForm.scheduled_at" type="date"
                                class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                        <x-field label="Status"><select wire:model="queueForm.status"
                                class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                                <option value="waiting">Waiting</option>
                                <option value="in_progress">In Progress</option>
                                <option value="completed">Completed</option>
                            </select></x-field>
                        <div class="flex items-center justify-end gap-2 border-t pt-4"><button type="button"
                                wire:click="closeQueueModal"
                                class="rounded-xl border px-4 py-2 text-sm font-medium hover:bg-muted">Batal</button><button
                                type="submit"
                                class="rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
@elseif ($routeName === 'app.kunjungan')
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
                            <div wire:key="visit-{{ $visit->id }}"
                                class="rounded-2xl border bg-background p-4 text-sm">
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
                    <div class="sm:col-span-2 flex items-center justify-end gap-2 border-t pt-4"><button
                            type="button" wire:click="closeVisitModal"
                            class="rounded-xl border px-4 py-2 text-sm font-medium hover:bg-muted">Batal</button><button
                            type="submit"
                            class="rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground">Simpan
                            Kunjungan</button></div>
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
@elseif ($routeName === 'app.pembayaran')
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
                                    <td class="py-3 pr-3 font-medium">{{ $payment->visit?->patien?->fullname ?? '-' }}
                                    </td>
                                    <td class="py-3 pr-3">{{ $payment->created_at?->format('d M Y') }}</td>
                                    <td class="py-3 pr-3">Rp {{ number_format($payment->cost_total) }}</td>
                                    <td class="py-3 pr-3">Rp {{ number_format($payment->payment_amount) }}</td>
                                    <td class="py-3 pr-3">Rp {{ number_format($payment->return_amount) }}</td>
                                    <td class="py-3 pr-3 capitalize">{{ $payment->payment_method }}</td>
                                    <td class="py-3 pr-3"><x-status-badge :status="$payment->status" /></td>
                                    <td class="py-3 pr-3">
                                        <div class="flex justify-end gap-2">
                                            <button type="button"
                                                wire:click="setPaymentStatus({{ $payment->id }}, 'pending')"
                                                class="rounded-lg border px-3 py-1.5 text-xs font-medium hover:bg-muted">Pending</button>
                                            <button type="button"
                                                wire:click="setPaymentStatus({{ $payment->id }}, 'paid')"
                                                class="rounded-lg border px-3 py-1.5 text-xs font-medium hover:bg-muted">Paid</button>
                                            <button type="button"
                                                wire:click="setPaymentStatus({{ $payment->id }}, 'failed')"
                                                class="rounded-lg border px-3 py-1.5 text-xs font-medium hover:bg-muted">Failed</button>
                                            <button type="button" wire:click="deletePayment({{ $payment->id }})"
                                                class="rounded-lg border px-3 py-1.5 text-xs font-medium text-destructive hover:bg-destructive/5">Hapus</button>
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
                            <div class="text-xs font-semibold uppercase tracking-[0.3em] text-muted-foreground">Tambah
                            </div>
                            <h2 class="mt-1 text-2xl font-bold">Pembayaran</h2>
                        </div>
                        <button type="button" wire:click="closePaymentModal"
                            class="rounded-full border px-3 py-1.5 text-sm hover:bg-muted">Tutup</button>
                    </div>

                    <form wire:submit.prevent="savePayment" class="mt-5 space-y-4">
                        <x-field label="Kunjungan">
                            <select wire:model="paymentForm.visit_id"
                                class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                                <option value="">Pilih kunjungan</option>
                                @foreach ($paymentVisits as $visit)
                                    <option value="{{ $visit->id }}">{{ $visit->created_at?->format('d M Y') }} ·
                                        {{ $visit->patien?->fullname ?? '-' }}</option>
                                @endforeach
                            </select>
                        </x-field>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <x-field label="Total Biaya"><input wire:model.live="paymentForm.cost_total"
                                    type="number"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                            <x-field label="Jumlah Pembayaran"><input wire:model.live="paymentForm.payment_amount"
                                    type="number"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                        </div>
                        <div class="rounded-xl bg-muted px-4 py-3 text-sm">Kembalian: <b>Rp
                                {{ number_format((int) $paymentForm['return_amount']) }}</b></div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <x-field label="Metode">
                                <select wire:model="paymentForm.payment_method"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                                    <option value="cash">Cash</option>
                                    <option value="card">Card</option>
                                    <option value="insurance">Insurance</option>
                                </select>
                            </x-field>
                            <x-field label="Status">
                                <select wire:model="paymentForm.status"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                                    <option value="pending">Pending</option>
                                    <option value="paid">Paid</option>
                                    <option value="failed">Failed</option>
                                </select>
                            </x-field>
                        </div>
                        <div class="flex items-center justify-end gap-2 border-t pt-4"><button type="button"
                                wire:click="closePaymentModal"
                                class="rounded-xl border px-4 py-2 text-sm font-medium hover:bg-muted">Batal</button><button
                                type="submit"
                                class="rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
@elseif ($routeName === 'app.laporan')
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
                <x-field label="Dari"><input wire:model.live="reportFrom" type="date"
                        class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                <x-field label="Sampai"><input wire:model.live="reportTo" type="date"
                        class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                <x-field label="Jenis Laporan"><select wire:model.live="reportJenis"
                        class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                        <option value="all">Semua</option>
                        <option value="kunjungan">Kunjungan</option>
                        <option value="pembayaran">Pembayaran</option>
                        <option value="antrian">Antrian</option>
                    </select></x-field>
                <x-field label="Status Bayar"><select wire:model.live="reportStatus"
                        class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                        <option value="all">Semua</option>
                        <option value="pending">Pending</option>
                        <option value="paid">Paid</option>
                        <option value="failed">Failed</option>
                    </select></x-field>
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
                                    <tr wire:key="report-payment-{{ $payment->id }}"
                                        class="border-b last:border-0">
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
                                </div><x-status-badge :status="$queue->status" />
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-panel>
        @endif
    </div>
@elseif ($routeName === 'app.pengguna')
    <div class="space-y-6">
        <section class="rounded-3xl border border-border/70 bg-card px-6 py-7 shadow-sm sm:px-8">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-[0.3em] text-muted-foreground">Akun</div>
                    <h1 class="mt-2 text-3xl font-bold">Pengguna</h1>
                    <p class="mt-2 max-w-2xl text-sm text-muted-foreground">Kelola akun admin dan staff klinik.</p>
                </div>
                <button type="button" wire:click="openCreateUser"
                    class="inline-flex items-center justify-center rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground shadow-sm transition hover:opacity-95">Tambah
                    Pengguna</button>
            </div>
        </section>

        <x-panel title="Daftar Pengguna">
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($users as $item)
                    <div wire:key="user-{{ $item->id }}"
                        class="flex items-center gap-3 rounded-2xl border bg-background p-3">
                        <div class="grid h-12 w-12 place-items-center rounded-full bg-muted text-sm font-semibold">
                            {{ $item->initials() }}</div>
                        <div class="min-w-0 flex-1">
                            <div class="truncate font-medium">{{ $item->name }}</div>
                            <div class="truncate text-xs text-muted-foreground">{{ $item->email }}</div>
                            <span
                                class="mt-1 inline-block rounded-full px-2 py-0.5 text-[10px] font-medium uppercase {{ $item->role === 'admin' ? 'bg-violet-500/15 text-violet-600' : 'bg-teal-500/15 text-teal-600' }}">{{ $item->role }}</span>
                        </div>
                        <div class="flex flex-col gap-1">
                            <button type="button" wire:click="openEditUser({{ $item->id }})"
                                class="rounded-lg border px-3 py-1 text-xs hover:bg-muted">Edit</button>
                            <button type="button" wire:click="deleteUser({{ $item->id }})"
                                class="rounded-lg border px-3 py-1 text-xs text-destructive hover:bg-destructive/5">Hapus</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-panel>

        @if ($userModalOpen)
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4 py-8">
                <div class="w-full max-w-2xl rounded-3xl bg-background p-6 shadow-2xl">
                    <div class="flex items-center justify-between gap-3 border-b pb-4">
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-[0.3em] text-muted-foreground">
                                {{ $editingUserId ? 'Edit' : 'Tambah' }}</div>
                            <h2 class="mt-1 text-2xl font-bold">Pengguna</h2>
                        </div><button type="button" wire:click="closeUserModal"
                            class="rounded-full border px-3 py-1.5 text-sm hover:bg-muted">Tutup</button>
                    </div>
                    <form wire:submit.prevent="saveUser" class="mt-5 space-y-4">
                        <x-field label="Nama"><input wire:model="userForm.name" type="text"
                                class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                        <x-field label="Email"><input wire:model="userForm.email" type="email"
                                class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                        <x-field label="Password"><input wire:model="userForm.password" type="password"
                                class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                        <x-field label="Role"><select wire:model="userForm.role"
                                class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                                <option value="admin">Admin</option>
                                <option value="staff">Staff</option>
                            </select></x-field>
                        <x-field label="Avatar URL"><input wire:model="userForm.avatar" type="text"
                                class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                        <div class="flex items-center justify-end gap-2 border-t pt-4"><button type="button"
                                wire:click="closeUserModal"
                                class="rounded-xl border px-4 py-2 text-sm font-medium hover:bg-muted">Batal</button><button
                                type="submit"
                                class="rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
@elseif ($routeName === 'app.pengaturan')
    <div class="space-y-6">
        <section class="rounded-3xl border border-border/70 bg-card px-6 py-7 shadow-sm sm:px-8">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-[0.3em] text-muted-foreground">Identitas</div>
                    <h1 class="mt-2 text-3xl font-bold">Pengaturan</h1>
                    <p class="mt-2 max-w-2xl text-sm text-muted-foreground">Identitas aplikasi dan klinik disimpan di
                        tabel setting.</p>
                </div>
            </div>
        </section>

        <x-panel title="Identitas Klinik">
            <form wire:submit.prevent="saveSettings" class="grid gap-4 lg:grid-cols-[160px_1fr]">
                <div>
                    <div class="grid h-40 w-40 place-items-center overflow-hidden rounded-2xl border bg-muted">
                        @if ($settingsForm['icon'])
                            <img src="{{ $settingsForm['icon'] }}" alt="logo"
                                class="h-full w-full object-cover" />
                        @else
                            <span class="text-xs text-muted-foreground">Logo</span>
                        @endif
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <x-field label="Logo / Icon URL"><input wire:model="settingsForm.icon" type="text"
                            class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                    <x-field label="Nama Usaha"><input wire:model="settingsForm.business" type="text"
                            class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                    <x-field label="Nama Pemilik"><input wire:model="settingsForm.owner" type="text"
                            class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                    <x-field label="Nomor SIP"><input wire:model="settingsForm.sip_number" type="text"
                            class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                    <x-field label="Nomor Telepon"><input wire:model="settingsForm.telephone" type="text"
                            class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                    <x-field label="Alamat" class="sm:col-span-2">
                        <textarea wire:model="settingsForm.address" rows="3"
                            class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm"></textarea>
                    </x-field>
                </div>
                <div class="lg:col-span-2 flex justify-end">
                    <button type="submit"
                        class="rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground">Simpan
                        Pengaturan</button>
                </div>
            </form>
        </x-panel>
    </div>
@else
    <div class="space-y-6">
        <x-panel :title="'Dashboard'">
            <p class="text-sm text-muted-foreground">Section ini masih memakai shell awal. Berikutnya akan diisi dengan
                data model dan form Livewire yang sesuai.</p>
        </x-panel>
    </div>
@endif
@php return; @endphp
@php
    $routeName = request()->route()?->getName();
    $settingName = $setting?->business ?? config('app.name', 'GliciaCare');
@endphp

@if ($routeName === 'app.dashboard')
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
                            {{ $settingName }}
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold leading-tight sm:text-4xl">Operasional klinik yang dibaca
                                cepat, dikerjakan rapi.</h1>
                            <p class="mt-3 max-w-2xl text-sm leading-6 text-white/80 sm:text-base">
                                Dashboard ini merangkum pasien, antrian, kunjungan, dan pembayaran dengan data langsung
                                dari model Laravel.
                            </p>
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
                    <div class="rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground">Belum
                        ada antrian aktif.</div>
                @else
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach ($dashboard['active_queues'] as $queue)
                            <div class="rounded-2xl border bg-background p-4 shadow-sm">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <div
                                            class="text-xs font-medium uppercase tracking-[0.24em] text-muted-foreground">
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
                        <div><span class="text-muted-foreground">Telepon:</span> {{ $setting?->telephone ?? '-' }}
                        </div>
                    </div>
                </x-panel>
            </div>
        </div>

        <div class="grid gap-4 lg:grid-cols-2">
            <x-panel title="Kunjungan Terbaru">
                @if ($dashboard['recent_visits']->isEmpty())
                    <div class="rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground">Belum
                        ada kunjungan.</div>
                @else
                    <div class="space-y-3">
                        @foreach ($dashboard['recent_visits'] as $visit)
                            <div class="rounded-2xl border bg-background p-4">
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
                    <div class="rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground">Belum
                        ada pembayaran.</div>
                @else
                    <div class="space-y-3">
                        @foreach ($dashboard['recent_payments'] as $payment)
                            <div class="rounded-2xl border bg-background p-4">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <div class="font-semibold">{{ $payment->visit?->patien?->fullname ?? '-' }}
                                        </div>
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
@elseif ($routeName === 'app.pasien')
    <div class="space-y-6">
        <section class="rounded-3xl border border-border/70 bg-card px-6 py-7 shadow-sm sm:px-8">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-[0.3em] text-muted-foreground">Data Master
                    </div>
                    <h1 class="mt-2 text-3xl font-bold">Pasien</h1>
                    <p class="mt-2 max-w-2xl text-sm text-muted-foreground">Kelola data pasien, nomor rekam medis,
                        umur, kunjungan, dan alamat yang terhubung ke tabel lokasi.</p>
                </div>
                <button type="button" wire:click="openCreatePatient"
                    class="inline-flex items-center justify-center rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground shadow-sm transition hover:opacity-95">Tambah
                    Pasien</button>
            </div>
        </section>

        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            <x-tile color="teal" label="Total Pasien" :value="$patientCounts['total']" />
            <x-tile color="sky" label="Laki-laki" :value="$patientCounts['male']" />
            <x-tile color="violet" label="Perempuan" :value="$patientCounts['female']" />
            <x-tile color="emerald" label="Total Kunjungan" :value="$patientCounts['visits']" />
        </div>

        <x-panel title="Daftar Pasien">
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="text-sm text-muted-foreground">Menampilkan {{ $filteredPatients->count() }} data pasien.
                </div>
                <input wire:model.live.debounce.300ms="patientSearch" type="search" placeholder="Cari nama atau RM"
                    class="h-10 w-full rounded-xl border border-input bg-background px-3 text-sm outline-none sm:max-w-sm" />
            </div>

            @if ($filteredPatients->isEmpty())
                <div class="rounded-xl border border-dashed p-10 text-center text-sm text-muted-foreground">Belum ada
                    data pasien.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-xs uppercase text-muted-foreground">
                            <tr class="border-b">
                                <th class="py-2 pr-3">No. RM</th>
                                <th class="py-2 pr-3">Nama</th>
                                <th class="py-2 pr-3">JK</th>
                                <th class="py-2 pr-3">Umur</th>
                                <th class="py-2 pr-3">Telepon</th>
                                <th class="py-2 pr-3">Kunjungan</th>
                                <th class="py-2 pr-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($filteredPatients as $patient)
                                <tr wire:key="patient-{{ $patient->id }}" class="border-b last:border-0">
                                    <td class="py-3 pr-3 font-mono text-xs">{{ $patient->rm }}</td>
                                    <td class="py-3 pr-3 font-medium">{{ $patient->fullname }}</td>
                                    <td class="py-3 pr-3">{{ $patient->gender }}</td>
                                    <td class="py-3 pr-3">{{ $patient->age }}</td>
                                    <td class="py-3 pr-3">{{ $patient->telephone ?: '-' }}</td>
                                    <td class="py-3 pr-3">{{ $patient->visits_count }}</td>
                                    <td class="py-3 pr-3">
                                        <div class="flex justify-end gap-2">
                                            <button type="button"
                                                wire:click="openPatientDetail({{ $patient->id }})"
                                                class="rounded-lg border px-3 py-1.5 text-xs font-medium hover:bg-muted">Detail</button>
                                            <button type="button" wire:click="openEditPatient({{ $patient->id }})"
                                                class="rounded-lg border px-3 py-1.5 text-xs font-medium hover:bg-muted">Edit</button>
                                            <button type="button" wire:click="deletePatient({{ $patient->id }})"
                                                class="rounded-lg border px-3 py-1.5 text-xs font-medium text-destructive hover:bg-destructive/5">Hapus</button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-panel>

        @if ($patientModalOpen)
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4 py-8">
                <div class="max-h-[90vh] w-full max-w-4xl overflow-y-auto rounded-3xl bg-background p-6 shadow-2xl">
                    <div class="flex items-center justify-between gap-3 border-b pb-4">
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-[0.3em] text-muted-foreground">
                                {{ $editingPatientId ? 'Edit' : 'Tambah' }}</div>
                            <h2 class="mt-1 text-2xl font-bold">Data Pasien</h2>
                        </div>
                        <button type="button" wire:click="closePatientModal"
                            class="rounded-full border px-3 py-1.5 text-sm hover:bg-muted">Tutup</button>
                    </div>

                    <form wire:submit.prevent="savePatient" class="mt-5 space-y-5">
                        <div class="grid gap-4 md:grid-cols-2">
                            <x-field label="No. RM"><input wire:model="patientForm.rm" type="text"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                            <x-field label="Nama Lengkap"><input wire:model="patientForm.fullname" type="text"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                            <x-field label="Tanggal Lahir"><input wire:model.live="patientForm.date_of_birth"
                                    type="date"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                            <x-field label="Jenis Kelamin">
                                <select wire:model="patientForm.gender"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </x-field>
                            <x-field label="Nomor Telepon"><input wire:model="patientForm.telephone" type="text"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                            <x-field label="Umur"><input wire:model="patientForm.age" type="number" readonly
                                    class="w-full rounded-xl border border-input bg-muted px-3 py-2 text-sm" /></x-field>
                            <x-field label="Jumlah Kunjungan"><input wire:model="patientForm.visits_count"
                                    type="number"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                        </div>

                        <div class="grid gap-4 md:grid-cols-2">
                            <x-field label="Provinsi">
                                <select wire:model.live="patientForm.provinsi_id"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                                    <option value="">Pilih provinsi</option>
                                    @foreach ($locationOptions['provinsis'] as $provinsi)
                                        <option value="{{ $provinsi->id }}">{{ $provinsi->name }}</option>
                                    @endforeach
                                </select>
                            </x-field>
                            <x-field label="Kabupaten">
                                <select wire:model.live="patientForm.kabupaten_id"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                                    <option value="">Pilih kabupaten</option>
                                    @foreach ($locationOptions['kabupatens'] as $kabupaten)
                                        <option value="{{ $kabupaten->id }}">{{ $kabupaten->name }}</option>
                                    @endforeach
                                </select>
                            </x-field>
                            <x-field label="Kecamatan">
                                <select wire:model.live="patientForm.kecamatan_id"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                                    <option value="">Pilih kecamatan</option>
                                    @foreach ($locationOptions['kecamatans'] as $kecamatan)
                                        <option value="{{ $kecamatan->id }}">{{ $kecamatan->name }}</option>
                                    @endforeach
                                </select>
                            </x-field>
                            <x-field label="Kelurahan">
                                <select wire:model.live="patientForm.kelurahan_id"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                                    <option value="">Pilih kelurahan</option>
                                    @foreach ($locationOptions['kelurahans'] as $kelurahan)
                                        <option value="{{ $kelurahan->id }}">{{ $kelurahan->name }}</option>
                                    @endforeach
                                </select>
                            </x-field>
                        </div>

                        <div class="flex items-center justify-end gap-2 border-t pt-4">
                            <button type="button" wire:click="closePatientModal"
                                class="rounded-xl border px-4 py-2 text-sm font-medium hover:bg-muted">Batal</button>
                            <button type="submit"
                                class="rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        @if ($detailPatient)
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4 py-8">
                <div class="w-full max-w-2xl rounded-3xl bg-background p-6 shadow-2xl">
                    <div class="flex items-center justify-between gap-3 border-b pb-4">
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-[0.3em] text-muted-foreground">Detail
                            </div>
                            <h2 class="mt-1 text-2xl font-bold">Pasien</h2>
                        </div>
                        <button type="button" wire:click="closePatientDetail"
                            class="rounded-full border px-3 py-1.5 text-sm hover:bg-muted">Tutup</button>
                    </div>

                    <div class="mt-5 grid gap-3 text-sm sm:grid-cols-2">
                        <x-panel title="Identitas">
                            <div class="space-y-2">
                                <div><span class="text-muted-foreground">No. RM:</span> {{ $detailPatient->rm }}
                                </div>
                                <div><span class="text-muted-foreground">Nama:</span> {{ $detailPatient->fullname }}
                                </div>
                                <div><span class="text-muted-foreground">Tanggal Lahir:</span>
                                    {{ $detailPatient->date_of_birth?->format('d M Y') ?? '-' }}</div>
                                <div><span class="text-muted-foreground">JK:</span> {{ $detailPatient->gender }}
                                </div>
                            </div>
                        </x-panel>
                        <x-panel title="Kontak & Kunjungan">
                            <div class="space-y-2">
                                <div><span class="text-muted-foreground">Telepon:</span>
                                    {{ $detailPatient->telephone ?: '-' }}</div>
                                <div><span class="text-muted-foreground">Umur:</span> {{ $detailPatient->age }}</div>
                                <div><span class="text-muted-foreground">Kunjungan:</span>
                                    {{ $detailPatient->visits_count }}</div>
                            </div>
                        </x-panel>
                        <x-panel class="sm:col-span-2" title="Alamat">
                            <div class="text-sm">
                                {{ collect([
                                    $detailPatient->address?->kelurahan?->name,
                                    $detailPatient->address?->kecamatan?->name,
                                    $detailPatient->address?->kabupaten?->name,
                                    $detailPatient->address?->provinsi?->name,
                                ])->filter()->join(', ') ?:
                                    '-' }}
                            </div>
                        </x-panel>
                    </div>
                </div>
            </div>
        @endif
    </div>
@elseif ($routeName === 'app.antrian')
    <div class="space-y-6">
        <section class="rounded-3xl border border-border/70 bg-card px-6 py-7 shadow-sm sm:px-8">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-[0.3em] text-muted-foreground">Operasional
                    </div>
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
                                        <div
                                            class="text-xs font-medium uppercase tracking-[0.24em] text-muted-foreground">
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
                                    @if ($queue->status === 'in_progress')
                                        <button type="button"
                                            wire:click="setQueueStatus({{ $queue->id }}, 'completed')"
                                            class="rounded-lg border px-3 py-1.5 text-xs font-medium hover:bg-muted">Selesai</button>
                                    @endif
                                    <button type="button"
                                        wire:click="setQueueStatus({{ $queue->id }}, 'waiting')"
                                        class="rounded-lg border px-3 py-1.5 text-xs font-medium hover:bg-muted">Waiting</button>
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
                            <div class="text-xs font-semibold uppercase tracking-[0.3em] text-muted-foreground">Tambah
                            </div>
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
                        <x-field label="Jadwal Kunjungan"><input wire:model="queueForm.scheduled_at" type="date"
                                class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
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
@else
    <div class="space-y-6">
        <x-panel :title="match ($routeName) {
            'app.kunjungan' => 'Kunjungan',
            'app.pembayaran' => 'Pembayaran',
            'app.laporan' => 'Laporan',
            'app.pengguna' => 'Pengguna',
            'app.pengaturan' => 'Pengaturan',
            default => 'Dashboard',
        }">
            <p class="text-sm text-muted-foreground">Section ini masih memakai shell awal. Berikutnya akan diisi dengan
                data model dan form Livewire yang sesuai.</p>
        </x-panel>
    </div>
@endif
@php
    $routeName = request()->route()?->getName();
    $settingName = $setting?->business ?? config('app.name', 'GliciaCare');
@endphp

@if ($routeName === 'app.dashboard')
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
                            {{ $settingName }}
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold leading-tight sm:text-4xl">Operasional klinik yang dibaca
                                cepat, dikerjakan rapi.</h1>
                            <p class="mt-3 max-w-2xl text-sm leading-6 text-white/80 sm:text-base">
                                Dashboard ini merangkum pasien, antrian, kunjungan, dan pembayaran dengan data langsung
                                dari model Laravel.
                            </p>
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
                    <div class="rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground">Belum
                        ada antrian aktif.</div>
                @else
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach ($dashboard['active_queues'] as $queue)
                            <div class="rounded-2xl border bg-background p-4 shadow-sm">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <div
                                            class="text-xs font-medium uppercase tracking-[0.24em] text-muted-foreground">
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
                        <div><span class="text-muted-foreground">SIP:</span> {{ $setting?->sip_number ?? '-' }}
                        </div>
                        <div><span class="text-muted-foreground">Telepon:</span> {{ $setting?->telephone ?? '-' }}
                        </div>
                    </div>
                </x-panel>
            </div>
        </div>

        <div class="grid gap-4 lg:grid-cols-2">
            <x-panel title="Kunjungan Terbaru">
                @if ($dashboard['recent_visits']->isEmpty())
                    <div class="rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground">Belum
                        ada kunjungan.</div>
                @else
                    <div class="space-y-3">
                        @foreach ($dashboard['recent_visits'] as $visit)
                            <div class="rounded-2xl border bg-background p-4">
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
                    <div class="rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground">Belum
                        ada pembayaran.</div>
                @else
                    <div class="space-y-3">
                        @foreach ($dashboard['recent_payments'] as $payment)
                            <div class="rounded-2xl border bg-background p-4">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <div class="font-semibold">{{ $payment->visit?->patien?->fullname ?? '-' }}
                                        </div>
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
@elseif ($routeName === 'app.pasien')
    <div class="space-y-6">
        <section class="rounded-3xl border border-border/70 bg-card px-6 py-7 shadow-sm sm:px-8">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-[0.3em] text-muted-foreground">Data Master
                    </div>
                    <h1 class="mt-2 text-3xl font-bold">Pasien</h1>
                    <p class="mt-2 max-w-2xl text-sm text-muted-foreground">Kelola data pasien, nomor rekam medis,
                        umur, kunjungan, dan alamat yang terhubung ke tabel lokasi.</p>
                </div>
                <button type="button" wire:click="openCreatePatient"
                    class="inline-flex items-center justify-center rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground shadow-sm transition hover:opacity-95">Tambah
                    Pasien</button>
            </div>
        </section>

        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            <x-tile color="teal" label="Total Pasien" :value="$patientCounts['total']" />
            <x-tile color="sky" label="Laki-laki" :value="$patientCounts['male']" />
            <x-tile color="violet" label="Perempuan" :value="$patientCounts['female']" />
            <x-tile color="emerald" label="Total Kunjungan" :value="$patientCounts['visits']" />
        </div>

        <x-panel title="Daftar Pasien">
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="text-sm text-muted-foreground">Menampilkan {{ $filteredPatients->count() }} data pasien.
                </div>
                <input wire:model.live.debounce.300ms="patientSearch" type="search"
                    placeholder="Cari nama atau RM"
                    class="h-10 w-full rounded-xl border border-input bg-background px-3 text-sm outline-none sm:max-w-sm" />
            </div>

            @if ($filteredPatients->isEmpty())
                <div class="rounded-xl border border-dashed p-10 text-center text-sm text-muted-foreground">Belum ada
                    data pasien.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-xs uppercase text-muted-foreground">
                            <tr class="border-b">
                                <th class="py-2 pr-3">No. RM</th>
                                <th class="py-2 pr-3">Nama</th>
                                <th class="py-2 pr-3">JK</th>
                                <th class="py-2 pr-3">Umur</th>
                                <th class="py-2 pr-3">Telepon</th>
                                <th class="py-2 pr-3">Kunjungan</th>
                                <th class="py-2 pr-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($filteredPatients as $patient)
                                <tr wire:key="patient-{{ $patient->id }}" class="border-b last:border-0">
                                    <td class="py-3 pr-3 font-mono text-xs">{{ $patient->rm }}</td>
                                    <td class="py-3 pr-3 font-medium">{{ $patient->fullname }}</td>
                                    <td class="py-3 pr-3">{{ $patient->gender }}</td>
                                    <td class="py-3 pr-3">{{ $patient->age }}</td>
                                    <td class="py-3 pr-3">{{ $patient->telephone ?: '-' }}</td>
                                    <td class="py-3 pr-3">{{ $patient->visits_count }}</td>
                                    <td class="py-3 pr-3">
                                        <div class="flex justify-end gap-2">
                                            <button type="button"
                                                wire:click="openPatientDetail({{ $patient->id }})"
                                                class="rounded-lg border px-3 py-1.5 text-xs font-medium hover:bg-muted">Detail</button>
                                            <button type="button"
                                                wire:click="openEditPatient({{ $patient->id }})"
                                                class="rounded-lg border px-3 py-1.5 text-xs font-medium hover:bg-muted">Edit</button>
                                            <button type="button" wire:click="deletePatient({{ $patient->id }})"
                                                wire:confirm="Hapus data pasien ini?"
                                                class="rounded-lg border px-3 py-1.5 text-xs font-medium text-destructive hover:bg-destructive/5">Hapus</button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-panel>

        @if ($patientModalOpen)
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4 py-8">
                <div class="max-h-[90vh] w-full max-w-4xl overflow-y-auto rounded-3xl bg-background p-6 shadow-2xl">
                    <div class="flex items-center justify-between gap-3 border-b pb-4">
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-[0.3em] text-muted-foreground">
                                {{ $editingPatientId ? 'Edit' : 'Tambah' }}</div>
                            <h2 class="mt-1 text-2xl font-bold">Data Pasien</h2>
                        </div>
                        <button type="button" wire:click="closePatientModal"
                            class="rounded-full border px-3 py-1.5 text-sm hover:bg-muted">Tutup</button>
                    </div>

                    <form wire:submit.prevent="savePatient" class="mt-5 space-y-5">
                        <div class="grid gap-4 md:grid-cols-2">
                            <x-field label="No. RM"><input wire:model="patientForm.rm" type="text"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                            <x-field label="Nama Lengkap"><input wire:model="patientForm.fullname" type="text"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                            <x-field label="Tanggal Lahir"><input wire:model.live="patientForm.date_of_birth"
                                    type="date"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                            <x-field label="Jenis Kelamin">
                                <select wire:model="patientForm.gender"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </x-field>
                            <x-field label="Nomor Telepon"><input wire:model="patientForm.telephone"
                                    type="text"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                            <x-field label="Umur"><input wire:model="patientForm.age" type="number" readonly
                                    class="w-full rounded-xl border border-input bg-muted px-3 py-2 text-sm" /></x-field>
                            <x-field label="Jumlah Kunjungan"><input wire:model="patientForm.visits_count"
                                    type="number"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" /></x-field>
                        </div>

                        <div class="grid gap-4 md:grid-cols-2">
                            <x-field label="Provinsi">
                                <select wire:model.live="patientForm.provinsi_id"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                                    <option value="">Pilih provinsi</option>
                                    @foreach ($locationOptions['provinsis'] as $provinsi)
                                        <option value="{{ $provinsi->id }}">{{ $provinsi->name }}</option>
                                    @endforeach
                                </select>
                            </x-field>
                            <x-field label="Kabupaten">
                                <select wire:model.live="patientForm.kabupaten_id"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                                    <option value="">Pilih kabupaten</option>
                                    @foreach ($locationOptions['kabupatens'] as $kabupaten)
                                        <option value="{{ $kabupaten->id }}">{{ $kabupaten->name }}</option>
                                    @endforeach
                                </select>
                            </x-field>
                            <x-field label="Kecamatan">
                                <select wire:model.live="patientForm.kecamatan_id"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                                    <option value="">Pilih kecamatan</option>
                                    @foreach ($locationOptions['kecamatans'] as $kecamatan)
                                        <option value="{{ $kecamatan->id }}">{{ $kecamatan->name }}</option>
                                    @endforeach
                                </select>
                            </x-field>
                            <x-field label="Kelurahan">
                                <select wire:model.live="patientForm.kelurahan_id"
                                    class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                                    <option value="">Pilih kelurahan</option>
                                    @foreach ($locationOptions['kelurahans'] as $kelurahan)
                                        <option value="{{ $kelurahan->id }}">{{ $kelurahan->name }}</option>
                                    @endforeach
                                </select>
                            </x-field>
                        </div>

                        <div class="flex items-center justify-end gap-2 border-t pt-4">
                            <button type="button" wire:click="closePatientModal"
                                class="rounded-xl border px-4 py-2 text-sm font-medium hover:bg-muted">Batal</button>
                            <button type="submit"
                                class="rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        @if ($detailPatient)
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4 py-8">
                <div class="w-full max-w-2xl rounded-3xl bg-background p-6 shadow-2xl">
                    <div class="flex items-center justify-between gap-3 border-b pb-4">
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-[0.3em] text-muted-foreground">Detail
                            </div>
                            <h2 class="mt-1 text-2xl font-bold">Pasien</h2>
                        </div>
                        <button type="button" wire:click="closePatientDetail"
                            class="rounded-full border px-3 py-1.5 text-sm hover:bg-muted">Tutup</button>
                    </div>

                    <div class="mt-5 grid gap-3 text-sm sm:grid-cols-2">
                        <x-panel title="Identitas">
                            <div class="space-y-2">
                                <div><span class="text-muted-foreground">No. RM:</span> {{ $detailPatient->rm }}
                                </div>
                                <div><span class="text-muted-foreground">Nama:</span> {{ $detailPatient->fullname }}
                                </div>
                                <div><span class="text-muted-foreground">Tanggal Lahir:</span>
                                    {{ $detailPatient->date_of_birth?->format('d M Y') ?? '-' }}</div>
                                <div><span class="text-muted-foreground">JK:</span> {{ $detailPatient->gender }}
                                </div>
                            </div>
                        </x-panel>
                        <x-panel title="Kontak & Kunjungan">
                            <div class="space-y-2">
                                <div><span class="text-muted-foreground">Telepon:</span>
                                    {{ $detailPatient->telephone ?: '-' }}</div>
                                <div><span class="text-muted-foreground">Umur:</span> {{ $detailPatient->age }}
                                </div>
                                <div><span class="text-muted-foreground">Kunjungan:</span>
                                    {{ $detailPatient->visits_count }}</div>
                            </div>
                        </x-panel>
                        <x-panel class="sm:col-span-2" title="Alamat">
                            <div class="text-sm">
                                {{ collect([
                                    $detailPatient->address?->kelurahan?->name,
                                    $detailPatient->address?->kecamatan?->name,
                                    $detailPatient->address?->kabupaten?->name,
                                    $detailPatient->address?->provinsi?->name,
                                ])->filter()->join(', ') ?:
                                    '-' }}
                            </div>
                        </x-panel>
                    </div>
                </div>
            </div>
        @endif
    </div>
@else
    <div class="space-y-6">
        <x-panel :title="match ($routeName) {
            'app.antrian' => 'Antrian',
            'app.kunjungan' => 'Kunjungan',
            'app.pembayaran' => 'Pembayaran',
            'app.laporan' => 'Laporan',
            'app.pengguna' => 'Pengguna',
            'app.pengaturan' => 'Pengaturan',
            default => 'Dashboard',
        }">
            <p class="text-sm text-muted-foreground">
                Section ini masih memakai shell awal. Berikutnya aku isi halaman ini dengan data model dan form Livewire
                yang sesuai.
            </p>
        </x-panel>
    </div>
@endif
@php
    $routeName = request()->route()?->getName();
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
                        {{ $settingName }}
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold leading-tight sm:text-4xl">
                            Operasional klinik yang dibaca cepat, dikerjakan rapi.
                        </h1>
                        <p class="mt-3 max-w-2xl text-sm leading-6 text-white/80 sm:text-base">
                            Dashboard ini merangkum pasien, antrian, kunjungan, dan pembayaran dengan data langsung dari
                            model Laravel.
                        </p>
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
                <div class="rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground">
                    Belum ada antrian aktif.
                </div>
            @else
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach ($dashboard['active_queues'] as $queue)
                        <div class="rounded-2xl border bg-background p-4 shadow-sm">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <div
                                        class="text-xs font-medium uppercase tracking-[0.24em] text-muted-foreground">
                                        {{ $queue->registration_code }}
                                    </div>
                                    <div class="mt-1 text-lg font-semibold">
                                        #{{ $queue->queue_number }} ·
                                        {{ $queue->patien?->fullname ?? 'Tanpa nama' }}
                                    </div>
                                    <div class="mt-1 text-xs text-muted-foreground">
                                        {{ optional($queue->scheduled_at)->format('d M Y') }}
                                    </div>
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
                        <span>Pengguna</span>
                        <span class="font-semibold">{{ $user_count }}</span>
                    </div>
                    <div class="flex items-center justify-between rounded-xl bg-muted px-4 py-3">
                        <span>Status login</span>
                        <span class="font-semibold">{{ $user ? 'Aktif' : 'Guest' }}</span>
                    </div>
                    <div class="flex items-center justify-between rounded-xl bg-muted px-4 py-3">
                        <span>Peran</span>
                        <span class="font-semibold">{{ $user?->role ?? '-' }}</span>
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
                <div class="rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground">
                    Belum ada kunjungan.
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($dashboard['recent_visits'] as $visit)
                        <div class="rounded-2xl border bg-background p-4">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <div class="font-semibold">{{ $visit->patien?->fullname ?? '-' }}</div>
                                    <div class="text-xs text-muted-foreground">
                                        {{ $visit->created_at?->format('d M Y H:i') }} ·
                                        {{ $visit->actions ?: 'Tanpa tindakan' }}
                                    </div>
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
                <div class="rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground">
                    Belum ada pembayaran.
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($dashboard['recent_payments'] as $payment)
                        <div class="rounded-2xl border bg-background p-4">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <div class="font-semibold">
                                        {{ $payment->visit?->patien?->fullname ?? '-' }}
                                    </div>
                                    <div class="text-xs text-muted-foreground">
                                        {{ $payment->created_at?->format('d M Y H:i') }} · Rp
                                        {{ number_format($payment->payment_amount) }}
                                    </div>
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
