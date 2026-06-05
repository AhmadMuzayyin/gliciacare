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
                        <img src="{{ $settingsForm['icon'] }}" alt="logo" class="h-full w-full object-cover" />
                    @else
                        <span class="text-xs text-muted-foreground">Logo</span>
                    @endif
                </div>
            </div>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <x-field label="Logo / Icon URL">
                    <input wire:model="settingsForm.icon" type="text"
                        class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" />
                </x-field>
                <x-field label="Nama Usaha">
                    <input wire:model="settingsForm.business" type="text"
                        class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" />
                </x-field>
                <x-field label="Nama Pemilik">
                    <input wire:model="settingsForm.owner" type="text"
                        class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" />
                </x-field>
                <x-field label="Nomor SIP">
                    <input wire:model="settingsForm.sip_number" type="text"
                        class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" />
                </x-field>
                <x-field label="Nomor Telepon">
                    <input wire:model="settingsForm.telephone" type="text"
                        class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" />
                </x-field>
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
