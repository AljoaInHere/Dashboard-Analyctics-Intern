<x-layouts::app :title="__('Dashboard Analitik SMS A2P')">
    @php
        $user = auth()->user();
        $isAdmin = $user?->hasRole('admin') ?? false;
        $roleLabel = $isAdmin ? 'Administrator' : 'User';
        $hourWib = (int) now('Asia/Jakarta')->format('H');
        $greeting = $hourWib < 11 ? 'Selamat Pagi' : ($hourWib < 15 ? 'Selamat Siang' : ($hourWib < 18 ? 'Selamat Sore' : 'Selamat Malam'));
    @endphp

    <div class="py-6 px-4 sm:px-6 lg:px-8 space-y-5 max-w-[1600px] mx-auto">
        {{-- Banner Header Eksekutif --}}
        <div class="relative overflow-hidden rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/90 dark:border-zinc-800 p-6 shadow-xs">
            <div style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(90deg, #4f46e5 0%, #06b6d4 50%, #10b981 100%);"></div>

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                <div class="space-y-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300 border border-indigo-200/70 dark:border-indigo-500/30">
                            <span style="width: 6px; height: 6px; border-radius: 9999px; background-color: #4f46e5;"></span>
                            PT Triple One Global
                        </span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $isAdmin ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300 border border-emerald-200/70 dark:border-emerald-500/30' : 'bg-slate-100 text-slate-700 dark:bg-zinc-800 dark:text-zinc-300' }}">
                            {{ $roleLabel }}
                        </span>
                        <span class="text-xs text-slate-400 dark:text-zinc-500">
                            • {{ now('Asia/Jakarta')->translatedFormat('l, d F Y') }}
                        </span>
                    </div>

                    <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                        Sistem Informasi Eksekutif — Analitik SMS A2P
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500 dark:text-zinc-400 max-w-3xl">
                        {{ $greeting }}, <span class="font-semibold text-slate-700 dark:text-zinc-200">{{ $user?->name }}</span>. Ringkasan performa pengiriman SMS A2P, sebaran geografis, rasio keberhasilan SLA supplier, dan deteksi anomali.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 self-start lg:self-center print:hidden" x-data>
                    <div class="px-3.5 py-2 rounded-xl bg-slate-50 dark:bg-zinc-950 border border-slate-200/80 dark:border-zinc-800 text-xs">
                        <div class="text-[11px] text-slate-400 dark:text-zinc-500">Status Basis Data</div>
                        <div class="font-semibold text-slate-700 dark:text-zinc-200 flex items-center gap-1.5 mt-0.5">
                            <span style="width: 7px; height: 7px; border-radius: 9999px; background-color: #10b981;"></span>
                            PostgreSQL Aktif (627.913 Log)
                        </div>
                    </div>

                    <button
                        type="button"
                        x-on:click="$flux.dark = ! $flux.dark"
                        class="px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 hover:bg-slate-50 dark:hover:bg-zinc-800 text-xs font-semibold text-slate-700 dark:text-zinc-200 shadow-xs transition cursor-pointer inline-flex items-center gap-2"
                    >
                        <flux:icon name="sun" class="size-4 hidden dark:block text-amber-400" />
                        <flux:icon name="moon" class="size-4 block dark:hidden text-slate-700" />
                        <span x-text="$flux.dark ? 'Light Mode' : 'Dark Mode'"></span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Komponen Utama Analytics --}}
        <livewire:dashboard-analytics />
    </div>
</x-layouts::app>