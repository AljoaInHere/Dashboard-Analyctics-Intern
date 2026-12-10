<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-slate-100/80 dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 antialiased">
        @php
            $currentTab = request()->query('tab', 'overview');
            $isDashboard = request()->routeIs('dashboard');
        @endphp

        <flux:sidebar sticky collapsible="mobile" class="border-e border-slate-200/80 bg-white dark:border-zinc-800/80 dark:bg-zinc-900">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.group :heading="__('Menu Analitik Eksekutif')" class="grid">
                    <flux:sidebar.item icon="chart-pie" href="{{ route('dashboard', ['tab' => 'overview']) }}" :current="$isDashboard && $currentTab === 'overview'" wire:navigate>
                        Ringkasan Eksekutif
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="map-pin" href="{{ route('dashboard', ['tab' => 'regional']) }}" :current="$isDashboard && $currentTab === 'regional'" wire:navigate>
                        Analisis Regional
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="clock" href="{{ route('dashboard', ['tab' => 'traffic']) }}" :current="$isDashboard && $currentTab === 'traffic'" wire:navigate>
                        Trafik & Jam Sibuk
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="server-stack" href="{{ route('dashboard', ['tab' => 'supplier']) }}" :current="$isDashboard && $currentTab === 'supplier'" wire:navigate>
                        Performa Supplier
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="identification" href="{{ route('dashboard', ['tab' => 'sender']) }}" :current="$isDashboard && $currentTab === 'sender'" wire:navigate>
                        Sender & Klien
                    </flux:sidebar.item>
                </flux:sidebar.group>

                @role('admin')
                    <flux:sidebar.group :heading="__('Kontrol Administrator')" class="grid mt-2">
                        <flux:sidebar.item icon="exclamation-triangle" href="{{ route('dashboard', ['tab' => 'anomaly']) }}" :current="$isDashboard && $currentTab === 'anomaly'" wire:navigate>
                            Anomali & Simulasi
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="shield-check" href="{{ route('dashboard', ['tab' => 'audit']) }}" :current="$isDashboard && $currentTab === 'audit'" wire:navigate>
                            Manajemen & Audit Login
                        </flux:sidebar.item>
                    </flux:sidebar.group>
                @endrole

                <flux:sidebar.group :heading="__('Preferensi')" class="grid mt-2">
                    <flux:sidebar.item icon="cog-6-tooth" :href="route('profile.edit')" :current="request()->routeIs('profile.edit', 'user-password.edit', 'appearance.edit')" wire:navigate>
                        Pengaturan Akun
                    </flux:sidebar.item>
                </flux:sidebar.group>
            </flux:sidebar.nav>

            <flux:spacer />

            <div class="px-3 py-2 hidden lg:block">
                <div class="rounded-xl bg-indigo-50/70 dark:bg-zinc-800/80 border border-indigo-100 dark:border-zinc-700 p-3 text-xs">
                    <p class="font-bold text-slate-900 dark:text-white">PT Triple One Global</p>
                    <p class="text-slate-500 dark:text-zinc-400 mt-0.5">SMS A2P Executive Analytics</p>
                </div>
            </div>

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            {{ __('Settings') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>