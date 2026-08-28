<x-layouts.app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        
        <!-- Welcome Section -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-2">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-zinc-900 dark:text-white">
                    Halo, {{ explode(' ', auth()->user()->name)[0] }}! 👋
                </h1>
                <p class="text-sm sm:text-base text-zinc-500 dark:text-zinc-400 mt-1">
                    Berikut adalah ringkasan performa Bengkel Onderdil Anda hari ini.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <flux:button icon="arrow-down-tray" variant="outline">Unduh Laporan</flux:button>
                <flux:button icon="plus" variant="primary">Transaksi Baru</flux:button>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            <!-- Stat 1: Total Onderdil -->
            <div class="relative p-5 sm:p-6 overflow-hidden rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm transition-all hover:shadow-md">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-500/10 rounded-full blur-xl"></div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Total Onderdil</h3>
                    <div class="p-2 rounded-lg bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400">
                        <flux:icon name="cube" class="size-5" />
                    </div>
                </div>
                <div class="relative z-10">
                    <p class="text-2xl sm:text-3xl font-bold text-zinc-900 dark:text-white">1,248 SKU</p>
                    <p class="text-xs sm:text-sm text-green-600 flex items-center gap-1 mt-2 font-medium">
                        <flux:icon name="arrow-trending-up" class="size-3 sm:size-4" />
                        <span>+12 onderdil baru bulan ini</span>
                    </p>
                </div>
            </div>

            <!-- Stat 2: Stok Onderdil -->
            <div class="relative p-5 sm:p-6 overflow-hidden rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm transition-all hover:shadow-md">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-orange-500/10 rounded-full blur-xl"></div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Stok Onderdil</h3>
                    <div class="p-2 rounded-lg bg-orange-50 dark:bg-orange-500/10 text-orange-600 dark:text-orange-400">
                        <flux:icon name="archive-box" class="size-5" />
                    </div>
                </div>
                <div class="relative z-10">
                    <p class="text-2xl sm:text-3xl font-bold text-zinc-900 dark:text-white">8,420 Pcs</p>
                    <p class="text-xs sm:text-sm text-zinc-500 flex items-center gap-1 mt-2 font-medium">
                        <flux:icon name="arrow-trending-down" class="size-3 sm:size-4" />
                        <span>Stok gudang aktif</span>
                    </p>
                </div>
            </div>

            <!-- Stat 3: Pendapatan Bengkel -->
            <div class="relative p-5 sm:p-6 overflow-hidden rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm transition-all hover:shadow-md">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-500/10 rounded-full blur-xl"></div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Pendapatan Bengkel</h3>
                    <div class="p-2 rounded-lg bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                        <flux:icon name="shopping-bag" class="size-5" />
                    </div>
                </div>
                <div class="relative z-10">
                    <p class="text-2xl sm:text-3xl font-bold text-zinc-900 dark:text-white">Rp 12.8M</p>
                    <p class="text-xs sm:text-sm text-green-600 flex items-center gap-1 mt-2 font-medium">
                        <flux:icon name="arrow-trending-up" class="size-3 sm:size-4" />
                        <span>+15% hari ini</span>
                    </p>
                </div>
            </div>

            <!-- Stat 4: Pelanggan Bengkel -->
            <div class="relative p-5 sm:p-6 overflow-hidden rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm transition-all hover:shadow-md">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-500/10 rounded-full blur-xl"></div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Pelanggan Bengkel</h3>
                    <div class="p-2 rounded-lg bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400">
                        <flux:icon name="users" class="size-5" />
                    </div>
                </div>
                <div class="relative z-10">
                    <p class="text-2xl sm:text-3xl font-bold text-zinc-900 dark:text-white">342</p>
                    <p class="text-xs sm:text-sm text-zinc-500 dark:text-zinc-400 mt-2 font-medium">
                        <span>8 pelanggan baru bulan ini</span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Main Content Area (Charts & Lists) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
            <!-- Chart Placeholder -->
            <div class="lg:col-span-2 relative min-h-[350px] sm:min-h-[400px] flex flex-col overflow-hidden rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-5 sm:p-6 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6">
                    <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">Grafik Kas & Bank</h2>
                    <flux:select size="sm" variant="outline" class="w-32 mt-2 sm:mt-0">
                        <option>Bulan Ini</option>
                        <option>Tahun Ini</option>
                    </flux:select>
                </div>
                <div class="flex-1 rounded-xl bg-zinc-50 dark:bg-zinc-950/50 border border-dashed border-zinc-200 dark:border-zinc-800 flex items-center justify-center">
                    <div class="text-center text-zinc-400">
                        <flux:icon name="chart-bar" class="size-10 mx-auto mb-2 opacity-50" />
                        <p class="text-sm">Area visualisasi grafik</p>
                    </div>
                </div>
            </div>

            <!-- Recent Activity List -->
            <div class="relative min-h-[350px] sm:min-h-[400px] flex flex-col overflow-hidden rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-5 sm:p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-zinc-900 dark:text-white mb-6">Aktivitas Terakhir</h2>
                <div class="flex-1 space-y-6 overflow-y-auto pr-2">
                    <!-- Item 1 -->
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 mt-1">
                            <div class="w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-500/20 flex items-center justify-center text-blue-600 dark:text-blue-400">
                                <flux:icon name="arrow-down-on-square-stack" class="size-4" />
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-zinc-900 dark:text-white">Penerimaan Onderdil</p>
                            <p class="text-xs text-zinc-500">Oli Shell 4L masuk 20 Pcs</p>
                            <p class="text-xs text-zinc-400 mt-0.5">Baru saja</p>
                        </div>
                    </div>
                    
                    <!-- Item 2 -->
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 mt-1">
                            <div class="w-8 h-8 rounded-full bg-emerald-100 dark:bg-emerald-500/20 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                                <flux:icon name="shopping-cart" class="size-4" />
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-zinc-900 dark:text-white">Penjualan Onderdil</p>
                            <p class="text-xs text-zinc-500">Transaksi POS #TRX-1029</p>
                            <p class="text-xs text-zinc-400 mt-0.5">15 menit yang lalu</p>
                        </div>
                    </div>
                    
                    <!-- Item 3 -->
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 mt-1">
                            <div class="w-8 h-8 rounded-full bg-orange-100 dark:bg-orange-500/20 flex items-center justify-center text-orange-600 dark:text-orange-400">
                                <flux:icon name="wrench-screwdriver" class="size-4" />
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-zinc-900 dark:text-white">Service Kendaraan</p>
                            <p class="text-xs text-zinc-500">Beat – Ganti Oli + Kampas Rem</p>
                            <p class="text-xs text-zinc-400 mt-0.5">1 jam yang lalu</p>
                        </div>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-zinc-100 dark:border-zinc-800/80 text-center">
                    <a href="#" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline font-medium">Lihat Semua Aktivitas</a>
                </div>
            </div>
        </div>
        
    </div>
</x-layouts.app>
