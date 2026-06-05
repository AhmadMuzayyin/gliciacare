<div class="relative flex min-h-screen items-center justify-center overflow-hidden bg-background px-4 py-12">

    {{-- Background blobs pakai tile colors yang sudah ada --}}
    <div class="pointer-events-none absolute -left-32 -top-32 h-[500px] w-[500px] rounded-full bg-tile-teal/20 blur-3xl">
    </div>
    <div
        class="pointer-events-none absolute -bottom-40 right-0 h-[400px] w-[400px] rounded-full bg-tile-emerald/15 blur-3xl">
    </div>

    {{-- Grid pattern --}}
    <div class="pointer-events-none absolute inset-0 opacity-[0.03]"
        style="background-image: linear-gradient(var(--color-foreground) 1px, transparent 1px), linear-gradient(90deg, var(--color-foreground) 1px, transparent 1px); background-size: 40px 40px;">
    </div>

    {{-- Card --}}
    <div class="relative z-10 w-full max-w-md">

        {{-- Logo --}}
        <div class="mb-8 flex flex-col items-center gap-3">
            <div class="grid h-14 w-14 place-items-center rounded-2xl bg-tile-teal shadow-lg shadow-tile-teal/40">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path
                        d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                </svg>
            </div>
            <div class="text-center">
                <div class="text-xl font-bold tracking-tight text-foreground">Glicia Care</div>
                <div class="mt-0.5 text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Klinik Keperawatan
                    Mandiri</div>
            </div>
        </div>

        {{-- Form card --}}
        <div class="rounded-2xl border bg-card/80 p-8 shadow-xl shadow-black/5 backdrop-blur-sm">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-card-foreground">Masuk</h1>
                <p class="mt-1 text-sm text-muted-foreground">Gunakan akun yang terdaftar untuk melanjutkan.</p>
            </div>

            @if ($errors->any())
                <div
                    class="mb-4 rounded-lg border border-destructive/20 bg-destructive/10 px-4 py-3 text-sm text-destructive">
                    {{ $errors->first() }}
                </div>
            @endif

            <form wire:submit.prevent="login" class="space-y-4">
                @csrf

                <div class="space-y-1.5">
                    <label for="email"
                        class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">Email</label>
                    <input id="email" type="email" wire:model="email" autocomplete="email"
                        placeholder="admin@gliciacare.id" required
                        class="w-full rounded-xl border bg-background px-4 py-3 text-sm text-foreground placeholder-muted-foreground/50 outline-none transition focus:border-primary focus:ring-2 focus:ring-ring/20" />
                </div>

                <div class="space-y-1.5">
                    <label for="password"
                        class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">Password</label>
                    <input id="password" type="password" wire:model="password" autocomplete="current-password"
                        placeholder="••••••••" required
                        class="w-full rounded-xl border bg-background px-4 py-3 text-sm text-foreground placeholder-muted-foreground/50 outline-none transition focus:border-primary focus:ring-2 focus:ring-ring/20" />
                </div>

                <button type="submit" wire:loading.attr="disabled"
                    class="mt-2 w-full rounded-xl bg-tile-teal px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-tile-teal/25 transition hover:opacity-90 active:scale-[0.98] disabled:opacity-60 hover:cursor-pointer">
                    <span wire:loading.remove>Masuk</span>
                    <span wire:loading class="flex items-center justify-center gap-2">
                        <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4" />
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z" />
                        </svg>
                        Memproses...
                    </span>
                </button>
            </form>
        </div>

        <p class="mt-6 text-center text-xs text-muted-foreground/50">© {{ date('Y') }} Glicia Care. All rights
            reserved.</p>
    </div>
</div>
