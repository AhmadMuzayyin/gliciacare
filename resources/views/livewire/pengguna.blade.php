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
                    </div>
                    <button type="button" wire:click="closeUserModal"
                        class="rounded-full border px-3 py-1.5 text-sm hover:bg-muted">Tutup</button>
                </div>
                <form wire:submit.prevent="saveUser" class="mt-5 space-y-4">
                    <x-field label="Nama">
                        <input wire:model="userForm.name" type="text"
                            class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" />
                    </x-field>
                    <x-field label="Email">
                        <input wire:model="userForm.email" type="email"
                            class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" />
                    </x-field>
                    <x-field label="Password">
                        <input wire:model="userForm.password" type="password"
                            class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" />
                    </x-field>
                    <x-field label="Role">
                        <select wire:model="userForm.role"
                            class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">
                            <option value="admin">Admin</option>
                            <option value="staff">Staff</option>
                        </select>
                    </x-field>
                    <x-field label="Avatar URL">
                        <input wire:model="userForm.avatar" type="text"
                            class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm" />
                    </x-field>
                    <div class="flex items-center justify-end gap-2 border-t pt-4">
                        <button type="button" wire:click="closeUserModal"
                            class="rounded-xl border px-4 py-2 text-sm font-medium hover:bg-muted">Batal</button>
                        <button type="submit"
                            class="rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
