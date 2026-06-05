<div class="space-y-6">
    <section class="rounded-3xl border border-border/70 bg-card px-6 py-7 shadow-sm sm:px-8">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <div class="text-xs font-semibold uppercase tracking-[0.3em] text-muted-foreground">Data Master</div>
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
            <div class="text-sm text-muted-foreground">Menampilkan {{ $filteredPatients->count() }} data pasien.</div>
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
                                        <button type="button" wire:click="openPatientDetail({{ $patient->id }})"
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
                        <x-field label="Tanggal Lahir"><input wire:model.live="patientForm.date_of_birth" type="date"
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
                            <div><span class="text-muted-foreground">Nama:</span> {{ $detailPatient->fullname }}</div>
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
