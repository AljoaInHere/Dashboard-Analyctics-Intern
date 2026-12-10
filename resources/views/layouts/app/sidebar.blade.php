<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-[#f4f6fb] dark:bg-[#090b14] text-slate-800 dark:text-zinc-100 antialiased selection:bg-indigo-500 selection:text-white">
        @php
            $currentTab = request()->query('tab', 'overview');
            $isDashboard = request()->routeIs('dashboard');
            $isAdmin = auth()->user()?->hasRole('admin');
        @endphp

        <flux:sidebar sticky collapsible="mobile" style="background: linear-gradient(180deg, #11162d 0%, #0b0f1f 100%);" class="border-r border-indigo-500/20 text-slate-200 px-3 py-3 overflow-y-hidden">
            <flux:sidebar.header class="mb-2 px-2">
                <a href="{{ route('dashboard', ['tab' => 'overview']) }}" wire:navigate class="flex items-center gap-2.5 group">
                    <div style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #06b6d4 100%);" class="w-9 h-9 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/30 group-hover:scale-105 transition-transform shrink-0">
                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm font-extrabold tracking-tight text-white leading-none">SIE SMS A2P</div>
                        <div class="text-[10px] font-medium text-indigo-300/80 mt-0.5">PT Triple One Global</div>
                    </div>
                </a>
                <flux:sidebar.collapse class="lg:hidden text-white" />
            </flux:sidebar.header>

            <div class="space-y-3 flex-1 px-0.5">
                <div>
                    <div class="px-3 mb-1 text-[10px] font-bold uppercase tracking-widest text-indigo-300/60">Menu Analitik Eksekutif</div>
                    <nav class="space-y-0.5">
                        @php
                            $menus = [
                                ['tab' => 'overview', 'label' => 'Ringkasan Eksekutif', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                                ['tab' => 'regional', 'label' => 'Analisis Regional', 'icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z'],
                                ['tab' => 'traffic', 'label' => 'Trafik & Jam Sibuk', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                                ['tab' => 'supplier', 'label' => 'Performa Supplier', 'icon' => 'M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2'],
                                ['tab' => 'sender', 'label' => 'Sender & Klien', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                            ];
                        @endphp
                        @foreach ($menus as $m)
                            @php $active = $isDashboard && $currentTab === $m['tab']; @endphp
                            <a href="{{ route('dashboard', ['tab' => $m['tab']]) }}"
                               @if($active) style="background: linear-gradient(90deg, #4f46e5 0%, #7c3aed 65%, #06b6d4 100%); box-shadow: 0 6px 16px -4px rgba(99, 102, 241, 0.55);" @endif
                               class="flex items-center gap-2.5 px-3 py-1.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ $active ? 'text-white' : 'text-slate-300 hover:text-white hover:bg-white/10 hover:translate-x-1' }}">
                                <svg class="w-4 h-4 shrink-0 {{ $active ? 'text-white' : 'text-indigo-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $m['icon'] }}" />
                                </svg>
                                <span>{{ $m['label'] }}</span>
                            </a>
                        @endforeach
                    </nav>
                </div>

                @if ($isAdmin)
                <div>
                    <div class="px-3 mb-1 text-[10px] font-bold uppercase tracking-widest text-indigo-300/60">Kontrol Administrator</div>
                    <nav class="space-y-0.5">
                        @php
                            $adminMenus = [
                                ['tab' => 'anomaly', 'label' => 'Anomali & Simulasi', 'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'],
                                ['tab' => 'audit', 'label' => 'Manajemen & Audit Login', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                            ];
                        @endphp
                        @foreach ($adminMenus as $am)
                            @php $active = $isDashboard && $currentTab === $am['tab']; @endphp
                            <a href="{{ route('dashboard', ['tab' => $am['tab']]) }}"
                               @if($active) style="background: linear-gradient(90deg, #4f46e5 0%, #7c3aed 65%, #06b6d4 100%); box-shadow: 0 6px 16px -4px rgba(99, 102, 241, 0.55);" @endif
                               class="flex items-center gap-2.5 px-3 py-1.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ $active ? 'text-white' : 'text-slate-300 hover:text-white hover:bg-white/10 hover:translate-x-1' }}">
                                <svg class="w-4 h-4 shrink-0 {{ $active ? 'text-white' : 'text-cyan-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $am['icon'] }}" />
                                </svg>
                                <span>{{ $am['label'] }}</span>
                            </a>
                        @endforeach
                    </nav>
                </div>
                @endif

                <div>
                    <div class="px-3 mb-1 text-[10px] font-bold uppercase tracking-widest text-indigo-300/60">Preferensi</div>
                    <a href="{{ route('profile.edit') }}" wire:navigate
                       class="flex items-center gap-2.5 px-3 py-1.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('profile.edit') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:text-white hover:bg-white/10 hover:translate-x-1' }}">
                        <svg class="w-4 h-4 shrink-0 text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Pengaturan Akun</span>
                    </a>
                </div>
            </div>

            <flux:spacer />

            <div class="mt-2 space-y-2 px-0.5">
                <div style="background: linear-gradient(135deg, rgba(99,102,241,0.18) 0%, rgba(6,182,212,0.12) 100%);" class="px-3 py-2 rounded-xl border border-indigo-400/20">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span class="text-[11px] font-bold text-white">PT Triple One Global</span>
                    </div>
                    <p class="text-[10px] text-indigo-200/75 mt-0.5">SMS A2P Executive Analytics</p>
                </div>

                <flux:dropdown position="top" align="start" class="w-full">
                    <button type="button" class="w-full flex items-center justify-between gap-2 p-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 transition-colors cursor-pointer text-left">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div style="background: linear-gradient(135deg, #4f46e5, #06b6d4);" class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-extrabold text-white shrink-0">
                                {{ auth()->user()->initials() }}
                            </div>
                            <div class="truncate">
                                <div class="text-xs font-bold text-white truncate">{{ auth()->user()->name }}</div>
                                <div class="text-[10px] text-indigo-300/80 uppercase font-semibold">{{ $isAdmin ? 'Admin' : 'Analyst' }}</div>
                            </div>
                        </div>
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                        </svg>
                    </button>

                    <flux:menu class="w-[220px]">
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>Pengaturan Profil</flux:menu.item>
                        <flux:menu.separator />
                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">Keluar</flux:menu.item>
                        </form>
                    </flux:menu>
                </flux:dropdown>
            </div>
        </flux:sidebar>

        <flux:header class="lg:hidden bg-[#11162d] border-b border-indigo-500/20 text-white">
            <flux:sidebar.toggle class="lg:hidden text-white" icon="bars-2" inset="left" />
            <span class="text-sm font-bold">SIE SMS A2P</span>
            <flux:spacer />
        </flux:header>

        {{ $slot }}

        @fluxScripts
    </body>
</html>