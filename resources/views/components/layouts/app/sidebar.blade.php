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

                <flux:navlist.group :heading="__('Dashboard Utama')" class="grid">
                    <flux:navlist.item icon="squares-2x2" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate.hover>Ringkasan</flux:navlist.item>
                </flux:navlist.group>

                @if(auth()->user()->hasAnyRole(['admin', 'staff', 'technician']))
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
                @endif

                <flux:navlist.group :heading="__('Penjualan Bengkel')" class="grid">
                    @if(auth()->user()->hasAnyRole(['admin', 'cashier']))
                        <flux:navlist.item icon="calculator" :href="route('store.cashier-shift')" :current="request()->routeIs('store.cashier-shift')" wire:navigate.hover>Rekonsiliasi & Shift Kasir</flux:navlist.item>
                        <flux:navlist.item icon="computer-desktop" :href="route('store.pos')" :current="request()->routeIs('store.pos')" wire:navigate.hover>Kasir Bengkel (POS)</flux:navlist.item>
                        <flux:navlist.item icon="arrows-right-left" :href="route('sales.index')" :current="request()->routeIs('sales.index')" wire:navigate.hover>Riwayat Transaksi</flux:navlist.item>
                    @endif
                    <flux:navlist.item icon="wrench-screwdriver" :href="route('bengkel.service-orders')" :current="request()->routeIs('bengkel.service-orders')" wire:navigate.hover>Servis Order</flux:navlist.item>
                    <flux:navlist.item icon="user-plus" :href="route('bengkel.customer-index')" :current="request()->routeIs('bengkel.customer-index')" wire:navigate.hover>Customer</flux:navlist.item>
                    <flux:navlist.item icon="truck" :href="route('bengkel.vehicle-index')" :current="request()->routeIs('bengkel.vehicle-index')" wire:navigate.hover>Kendaraan</flux:navlist.item>
                    @if(auth()->user()->hasAnyRole(['admin', 'cashier']))
                        <flux:navlist.item icon="truck" :href="route('store.return')" :current="request()->routeIs('store.return')" wire:navigate.hover>Return Barang</flux:navlist.item>
                        <flux:navlist.item icon="arrows-right-left" :href="route('store.internaltransfer')" :current="request()->routeIs('store.internaltransfer', 'accounting.transfer')" wire:navigate.hover>Transfer Kas & Bank</flux:navlist.item>
                    @endif
                </flux:navlist.group>
                
                @if(auth()->user()->hasAnyRole(['admin', 'staff', 'technician', 'cashier']))
                <flux:navlist.group :heading="__('Jasa')" class="grid">
                    <flux:navlist.item icon="wrench-screwdriver" :href="route('service.index')" :current="request()->routeIs('service.index')" wire:navigate.hover>Servis</flux:navlist.item>
                    <flux:navlist.item icon="clipboard-document-list" :href="route('services.service-transaction')" :current="request()->routeIs('services.service-transaction')" wire:navigate.hover>Servis Order</flux:navlist.item>
                    <flux:navlist.item icon="wrench" :href="route('service.dashboard')" :current="request()->routeIs('service.dashboard')" wire:navigate.hover>Dashboard</flux:navlist.item>
                </flux:navlist.group>
                @endif

                <flux:navlist.group :heading="__('Laporan & Keuangan')" class="grid">
                    @if(auth()->user()->hasAnyRole(['admin', 'cashier']))
                        <flux:navlist.item icon="arrow-trending-up" :href="route('accounting.revenue-manager')" :current="request()->routeIs('accounting.revenue-manager')" wire:navigate.hover>Pendapatan Operasional</flux:navlist.item>
                        <flux:navlist.item icon="banknotes" :href="route('accounting.expense-manager')" :current="request()->routeIs('accounting.expense-manager', 'accounting.expense-category')" wire:navigate.hover>Biaya Operasional</flux:navlist.item>
                    @endif
                    @if(auth()->user()->hasRole('admin'))
                        <flux:navlist.item icon="presentation-chart-line" :href="route('accounting.coa-index')" :current="request()->routeIs('accounting.coa-index')" wire:navigate.hover>Daftar COA</flux:navlist.item>
                        <flux:navlist.item icon="presentation-chart-line" :href="route('accounting.general-ledger')" :current="request()->routeIs('accounting.general-ledger')" wire:navigate.hover>Buku Besar</flux:navlist.item>
                        <flux:navlist.item icon="presentation-chart-line" :href="route('accounting.payroll')" :current="request()->routeIs('accounting.payroll')" wire:navigate.hover>Gaji & Pegawai</flux:navlist.item>
                        <flux:navlist.item icon="presentation-chart-line" :href="route('accounting.financial-report')" :current="request()->routeIs('accounting.financial-report')" wire:navigate.hover>Laporan Keuangan</flux:navlist.item>
                        <flux:navlist.item icon="presentation-chart-line" :href="route('accounting.saldo-awal')" :current="request()->routeIs('accounting.saldo-awal')" wire:navigate.hover>Saldo Awal</flux:navlist.item>
                        <flux:navlist.item icon="presentation-chart-line" :href="route('accounting.closing')" :current="request()->routeIs('accounting.closing')" wire:navigate.hover>Close Periode</flux:navlist.item>
                    @endif
                    @if(auth()->user()->hasAnyRole(['admin', 'staff', 'technician']))
                        <flux:navlist.item icon="presentation-chart-line" :href="route('report.sales')" :current="request()->routeIs('report.sales')" wire:navigate.hover>Laporan Penjualan Onderdil</flux:navlist.item>
                        <flux:navlist.item icon="clipboard-document-list" :href="route('report.stock')" :current="request()->routeIs('report.stock')" wire:navigate.hover>Laporan Stok Onderdil</flux:navlist.item>
                        <flux:navlist.item icon="book-open" :href="route('inventory-log')" :current="request()->routeIs('inventory-log')" wire:navigate.hover>Kartu Stok Onderdil</flux:navlist.item>
                        <flux:navlist.item icon="exclamation-triangle" :href="route('report.stock') . '?filterStatus=low'" :current="false" wire:navigate.hover>Onderdil Stok Minimum</flux:navlist.item>
                    @endif
                </flux:navlist.group>

                @if(auth()->user()->hasRole('admin'))
                <flux:navlist.group :heading="__('Pengaturan Bengkel')" class="grid">
                    <flux:navlist.item icon="cog" :href="route('profile.edit')" :current="request()->routeIs('profile.edit')" wire:navigate.hover>Profil Bengkel</flux:navlist.item>
                </flux:navlist.group>
                @endif
            </flux:navlist>

            <flux:spacer />

            <!-- Sidebar Bottom: Profile -->
            <div class="px-3 pb-4 pt-2 border-t border-zinc-200/80 dark:border-zinc-800/60">
                <flux:dropdown position="top" align="start" class="w-full">
                    <!-- Trigger: Profile Card -->
                    <button class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-zinc-100 dark:hover:bg-zinc-800/70 transition-all duration-200 group">
                        <span class="relative flex h-9 w-9 shrink-0 overflow-hidden rounded-xl shadow-sm">
                            <span class="flex h-full w-full items-center justify-center rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white text-sm font-black">
                                {{ auth()->user()->initials() }}
                            </span>
                        </span>
                        <div class="grid flex-1 text-start leading-tight min-w-0">
                            <span class="truncate text-sm font-bold text-zinc-900 dark:text-zinc-100">{{ auth()->user()->name }}</span>
                            <span class="truncate text-[11px] text-zinc-500 dark:text-zinc-400">{{ auth()->user()->email }}</span>
                        </div>
                        <flux:icon name="chevron-up" class="w-4 h-4 text-zinc-400 group-hover:text-zinc-600 dark:group-hover:text-zinc-300 transition-colors shrink-0" />
                    </button>

                    <!-- Dropdown Menu -->
                    <flux:menu class="w-64 mb-2">
                        {{-- User Info Header --}}
                        <div class="px-3 py-3 border-b border-zinc-100 dark:border-zinc-800">
                            <div class="flex items-center gap-3">
                                <span class="relative flex h-10 w-10 shrink-0 overflow-hidden rounded-xl shadow-sm">
                                    <span class="flex h-full w-full items-center justify-center rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white text-sm font-black">
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-bold text-zinc-900 dark:text-zinc-100 truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-[11px] text-zinc-500 dark:text-zinc-400 truncate">{{ auth()->user()->email }}</p>
                                </div>
                            </div>
                        </div>

                        <flux:menu.item :href="route('profile.edit')" icon="user-circle" wire:navigate.hover>
                            Profil Saya
                        </flux:menu.item>
                        
                        <flux:menu.item :href="route('profile.edit')" icon="cog-6-tooth" wire:navigate.hover>
                            Pengaturan
                        </flux:menu.item>

                        <flux:menu.separator />

                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20">
                                Keluar
                            </flux:menu.item>
                        </form>
                    </flux:menu>
                </flux:dropdown>
            </div>
        </flux:sidebar>

        <!-- Mobile Header Only -->
        <flux:header class="lg:hidden border-b border-zinc-200/80 dark:border-zinc-800/80 glass-effect flex items-center justify-between">
            <flux:sidebar.toggle icon="bars-2" inset="left" />
            <div class="font-black tracking-widest text-zinc-800 dark:text-zinc-200 uppercase text-sm">BengkelKu</div>
            <livewire:components.notification-bell />
        </flux:header>

        {{ $slot }}

        @fluxScripts
    </body>
</html>
