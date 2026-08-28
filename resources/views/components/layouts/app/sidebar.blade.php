<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
        <x-pwa-head />
    </head>
    <body class="min-h-screen bg-zinc-50 dark:bg-zinc-950 font-sans antialiased transition-colors duration-300">
        <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
            <div class="absolute -top-[40%] -left-[20%] w-[80%] h-[80%] rounded-full bg-blue-500/5 dark:bg-blue-600/10 blur-[120px]"></div>
            <div class="absolute -bottom-[30%] -right-[10%] w-[60%] h-[60%] rounded-full bg-indigo-500/5 dark:bg-indigo-600/10 blur-[100px]"></div>
        </div>

        <flux:sidebar sticky stashable class="border-e border-zinc-200/80 dark:border-zinc-800/80 glass-effect">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            <div class="flex items-center justify-between px-2 py-2 mb-4">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-2" wire:navigate.hover>
                    <x-app-logo class="h-8 w-auto" />
                </a>
                <div class="hidden lg:block">
                    <!-- Notification bell moved to header -->
                </div>
            </div>

            <flux:navlist variant="outline">

                <flux:navlist.group :heading="__('Dashboard Bengkel')" class="grid">
                    <flux:navlist.item icon="squares-2x2" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate.hover>Dashboard Bengkel</flux:navlist.item>
                    <flux:navlist.item icon="chart-bar" :href="route('store.dashboard')" :current="request()->routeIs('store.dashboard')" wire:navigate.hover>Dashboard Onderdil</flux:navlist.item>
                </flux:navlist.group>

                <flux:navlist.group :heading="__('Master Onderdil')" class="grid">
                    <flux:navlist.item icon="cube" :href="route('product.index')" :current="request()->routeIs('product.index')" wire:navigate.hover>Data Onderdil</flux:navlist.item>
                    <flux:navlist.item icon="tag" :href="route('category.index')" :current="request()->routeIs('category.index')" wire:navigate.hover>Kategori Onderdil</flux:navlist.item>
                    <flux:navlist.item icon="star" :href="route('brand.index')" :current="request()->routeIs('brand.index')" wire:navigate.hover>Merek Onderdil</flux:navlist.item>
                    <flux:navlist.item icon="scale" :href="route('unit.index')" :current="request()->routeIs('unit.index')" wire:navigate.hover>Satuan Onderdil</flux:navlist.item>
                </flux:navlist.group>

                <flux:navlist.group :heading="__('Gudang Onderdil')" class="grid">
                    <flux:navlist.item icon="building-storefront" :href="route('warehouse.index')" :current="request()->routeIs('warehouse.index')" wire:navigate.hover>Daftar Gudang Bengkel</flux:navlist.item>
                    <flux:navlist.item icon="squares-2x2" :href="route('product.index')" :current="request()->routeIs('product.index')" wire:navigate.hover>Stok Onderdil</flux:navlist.item>
                    <flux:navlist.item icon="arrow-down-on-square" :href="route('store.purchase-order')" :current="request()->routeIs('store.purchase-order')" wire:navigate.hover>Input Stok Onderdil</flux:navlist.item>
                    <flux:navlist.item icon="list-bullet" :href="route('inventory-log')" :current="request()->routeIs('inventory-log')" wire:navigate.hover>Riwayat Stok Onderdil</flux:navlist.item>
                    <flux:navlist.item icon="adjustments-horizontal" :href="route('store.stock-opname')" :current="request()->routeIs('store.stock-opname')" wire:navigate.hover>Penyesuaian Stok Bengkel</flux:navlist.item>
                </flux:navlist.group>

                <flux:navlist.group :heading="__('Penjualan Bengkel')" class="grid">
                    <flux:navlist.item icon="computer-desktop" :href="route('store.pos')" :current="request()->routeIs('store.pos')" wire:navigate.hover>Kasir Bengkel (POS)</flux:navlist.item>
                    <flux:navlist.item icon="arrows-right-left" :href="route('sales.index')" :current="request()->routeIs('sales.index')" wire:navigate.hover>Daftar Penjualan Onderdil</flux:navlist.item>
                </flux:navlist.group>

                <flux:navlist.group :heading="__('Laporan Bengkel')" class="grid">
                    <flux:navlist.item icon="presentation-chart-line" :href="route('report.sales')" :current="request()->routeIs('report.sales')" wire:navigate.hover>Laporan Penjualan Onderdil</flux:navlist.item>
                    <flux:navlist.item icon="clipboard-document-list" :href="route('report.stock')" :current="request()->routeIs('report.stock')" wire:navigate.hover>Laporan Stok Onderdil</flux:navlist.item>
                    <flux:navlist.item icon="book-open" :href="route('inventory-log')" :current="request()->routeIs('inventory-log')" wire:navigate.hover>Kartu Stok Onderdil</flux:navlist.item>
                    <flux:navlist.item icon="exclamation-triangle" :href="route('report.stock') . '?filterStatus=low'" :current="false" wire:navigate.hover>Onderdil Stok Minimum</flux:navlist.item>
                </flux:navlist.group>

                <flux:navlist.group :heading="__('Pengaturan Bengkel')" class="grid">
                    <flux:navlist.item icon="cog" :href="route('profile.edit')" :current="request()->routeIs('profile.edit')" wire:navigate.hover>Profil Bengkel</flux:navlist.item>
                </flux:navlist.group>
            </flux:navlist>

            <flux:spacer />


        </flux:sidebar>

        <flux:header class="border-b border-zinc-200/80 dark:border-zinc-800/80 glass-effect">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />
            <flux:spacer />
            <div class="flex items-center gap-4 mr-2">
                <livewire:components.notification-bell />
            </div>
            <flux:dropdown position="bottom" align="end">
                <flux:profile
                    :name="auth()->user()->name"
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />
                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white">
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>
                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>
                    <flux:menu.separator />
                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate.hover>{{ __('Settings') }}</flux:menu.item>
                    </flux:menu.radio.group>
                    <flux:menu.separator />
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @fluxScripts
    </body>
</html>
