<div class="space-y-8 animate-in fade-in duration-500" wire:poll.30s>
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white dark:bg-zinc-900 p-8 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-indigo-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-indigo-600 to-blue-600 dark:from-indigo-400 dark:to-blue-400 bg-clip-text text-transparent">
                Service Analytics Dashboard
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Pantau performa layanan, bagi hasil staf pelaksana, dan efisiensi pendapatan jasa.
            </flux:subheading>
        </div>
        <div class="flex gap-3 w-full md:w-auto relative z-10">
            <flux:button href="{{ route('services.service-transaction') }}" variant="primary" icon="wrench-screwdriver" class="flex-1 font-bold text-indigo-100 bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-500/20">
                Jasa Baru
            </flux:button>
            <flux:button href="{{ route('service.commission-report') }}" variant="ghost" icon="document-chart-bar" class="font-bold border border-zinc-200 dark:border-zinc-700">
                Laporan Komisi
            </flux:button>
        </div>
    </div>

    <!-- Stats Grid: 4 Columns -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card: Today's Revenue -->
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-3xl border border-zinc-200 dark:border-zinc-800 shadow-sm group hover:shadow-md transition-all">
            <div class="w-10 h-10 rounded-2xl bg-indigo-50 dark:bg-indigo-900/20 flex items-center justify-center text-indigo-600 mb-4 shadow-inner">
                <flux:icon name="bolt" variant="mini" />
            </div>
            <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400">Omzet Jasa Hari Ini</p>
            <h3 class="text-2xl font-black font-mono text-zinc-900 dark:text-zinc-100 mt-1">
                Rp {{ number_format($todaySales, 0, ',', '.') }}
            </h3>
            <p class="mt-3 text-[10px] text-emerald-600 font-bold uppercase tracking-tighter flex items-center gap-1">
                <flux:icon name="arrow-trending-up" class="w-3 h-3" /> Transaksi Berjalan
            </p>
        </div>

        <!-- Card: Monthly Revenue -->
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-3xl border border-zinc-200 dark:border-zinc-800 shadow-sm group hover:shadow-md transition-all">
            <div class="w-10 h-10 rounded-2xl bg-zinc-50 dark:bg-zinc-800 flex items-center justify-center text-zinc-400 mb-4 shadow-inner">
                <flux:icon name="calendar" variant="mini" />
            </div>
            <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400">Total Omzet ({{ date('M') }})</p>
            <h3 class="text-2xl font-black font-mono text-zinc-900 dark:text-zinc-100 mt-1">
                Rp {{ number_format($monthlySales, 0, ',', '.') }}
            </h3>
            <p class="mt-3 text-[10px] text-zinc-500 font-bold uppercase tracking-tighter">Gross Service Revenue</p>
        </div>

        <!-- Card: Staff Commissions -->
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-3xl border border-zinc-200 dark:border-zinc-800 shadow-sm group hover:shadow-md transition-all">
            <div class="w-10 h-10 rounded-2xl bg-red-50 dark:bg-red-900/20 flex items-center justify-center text-red-600 mb-4 shadow-inner">
                <flux:icon name="gift" variant="mini" />
            </div>
            <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400">Beban Komisi Staf</p>
            <h3 class="text-2xl font-black font-mono text-red-600 dark:text-red-400 mt-1">
                Rp {{ number_format($monthlyCommissions, 0, ',', '.') }}
            </h3>
            <p class="mt-3 text-[10px] text-zinc-500 font-bold uppercase tracking-tighter">Bagi Hasil Petugas</p>
        </div>

        <!-- Card: Net Profit (Indigo Gradient) -->
        <div class="bg-gradient-to-br from-indigo-600 to-blue-700 p-6 rounded-3xl shadow-xl shadow-indigo-500/20 relative overflow-hidden group">
            <div class="absolute top-0 right-0 -mr-4 -mt-4 w-20 h-20 bg-white/10 rounded-full blur-xl group-hover:scale-125 transition-transform"></div>
            <div class="w-10 h-10 rounded-2xl bg-white/20 flex items-center justify-center text-white mb-4 backdrop-blur-md border border-white/10 shadow-inner">
                <flux:icon name="presentation-chart-line" variant="mini" />
            </div>
            <p class="text-[10px] font-black uppercase tracking-widest text-indigo-100 opacity-80">Net Koperasi</p>
            <h3 class="text-2xl font-black font-mono text-white mt-1">
                Rp {{ number_format($netRevenue, 0, ',', '.') }}
            </h3>
            <p class="mt-3 text-[10px] text-white/70 font-bold uppercase tracking-tighter">Profit Setelah Komisi</p>
        </div>
    </div>

    <!-- Central Visualization Section -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Sales Trend Chart -->
        <div class="lg:col-span-8 bg-white dark:bg-zinc-900 p-8 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm flex flex-col">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-10">
                <div>
                    <flux:heading size="lg" icon="chart-bar" class="font-black uppercase tracking-tighter">Tren Penjualan Jasa</flux:heading>
                    <flux:subheading class="text-xs">Statistik pendapatan jasa harian 30 hari terakhir.</flux:subheading>
                </div>
                <div class="px-5 py-2.5 bg-indigo-50 dark:bg-indigo-900/20 rounded-2xl border border-indigo-100 dark:border-indigo-800/50">
                    <span class="text-[10px] font-black text-indigo-600/60 dark:text-indigo-400/60 uppercase tracking-widest">Puncak Tertinggi:</span>
                    <span class="ml-2 font-mono font-black text-indigo-600 dark:text-indigo-400">Rp {{ number_format($salesTrend->max('total'), 0, ',', '.') }}</span>
                </div>
            </div>
            
            <div class="overflow-x-auto no-scrollbar pb-4">
                <div class="flex items-end gap-1.5 h-72 pt-16 min-w-[700px] md:min-w-full">
                    @php $maxVal = $salesTrend->max('total') ?: 100000; @endphp
                    @foreach($salesTrend as $index => $day)
                        <div class="flex-1 flex flex-col items-center gap-2 group h-full">

                            <div class="relative w-full flex items-end h-full focus:outline-none" tabindex="0">

                                <div class="relative w-full bg-zinc-50 dark:bg-zinc-800/50
                                            rounded-t-lg overflow-hidden flex items-end h-full shadow-inner">
                                    <div class="w-full bg-indigo-500 group-hover:bg-indigo-400
                                                transition-all duration-300 rounded-t-sm"
                                        style="height: {{ ($day->total / $maxVal) * 100 }}%">
                                    </div>
                                </div>

                                <!-- Tooltip -->
                                <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-3
                                            opacity-0 group-hover:opacity-100 group-focus-within:opacity-100 transition-all duration-300
                                            z-30 transform group-hover:-translate-y-1">
                                    <div class="bg-zinc-900 text-white text-[9px] font-black font-mono
                                                px-3 py-1.5 rounded-lg shadow-2xl whitespace-nowrap
                                                border border-white/10">
                                        Rp {{ number_format($day->total, 0) }}
                                    </div>
                                    <div class="w-2 h-2 bg-zinc-900 rotate-45 mx-auto -mt-1
                                                border-r border-b border-white/10"></div>
                                </div>

                            </div>

                            <!-- SLOT LABEL TETAP -->
                            <div class="h-4 flex items-center justify-center">
                                @if($index % 5 == 0 || $loop->last)
                                    <span class="text-[9px] font-black text-zinc-400 uppercase tracking-tighter">
                                        {{ date('d/m', strtotime($day->date)) }}
                                    </span>
                                @endif
                            </div>

                        </div>
                    @endforeach
                </div>
            </div>
            <!-- Indikator Geser di Mobile -->
            <div class="md:hidden mt-2 flex justify-center items-center gap-2 text-zinc-400">
                <flux:icon name="chevron-left" variant="mini" class="w-3 h-3 animate-pulse" />
                <span class="text-[8px] font-black uppercase tracking-widest">Geser untuk melihat riwayat</span>
                <flux:icon name="chevron-right" variant="mini" class="w-3 h-3 animate-pulse" />
            </div>
        </div>

        <!-- Top Services List -->
        <div class="lg:col-span-4 bg-white dark:bg-zinc-900 p-8 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm flex flex-col">
            <flux:heading size="lg" icon="fire" class="font-black uppercase tracking-tighter mb-8 text-zinc-800 dark:text-zinc-200">Jasa Paling Laris</flux:heading>
            
            <div class="space-y-6 flex-1">
                @foreach($topServices as $idx => $svc)
                    <div class="group">
                        <div class="flex justify-between items-end mb-2">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="text-xs font-black text-zinc-300">#{{ $idx+1 }}</span>
                                <span class="text-xs font-bold text-zinc-700 dark:text-zinc-300 truncate uppercase tracking-tight">{{ $svc->item_name }}</span>
                            </div>
                            <span class="font-mono font-black text-xs text-indigo-600 dark:text-indigo-400">{{ $svc->total_usage }} <span class="text-[9px] font-normal text-zinc-400">x</span></span>
                        </div>
                        <div class="w-full bg-zinc-50 dark:bg-zinc-800 h-2 rounded-full overflow-hidden shadow-inner border border-zinc-100 dark:border-zinc-700">
                            <div class="bg-gradient-to-r from-indigo-500 to-blue-500 h-full rounded-full group-hover:from-indigo-400 group-hover:to-blue-400 transition-all" 
                                 style="width: {{ ($svc->total_usage / ($topServices->first()->total_usage ?: 1)) * 100 }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8 p-4 bg-zinc-50 dark:bg-zinc-800/50 rounded-2xl border border-zinc-100 dark:border-zinc-700">
                <div class="flex gap-3">
                    <flux:icon name="light-bulb" class="w-5 h-5 text-amber-500 shrink-0" variant="solid" />
                    <p class="text-[10px] text-zinc-500 leading-relaxed font-medium">
                        Staf pelaksana akan otomatis menerima notifikasi saldo komisi setelah transaksi jasa divalidasi oleh sistem.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Staff Productivity & Top Customers -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Top Staff Pelaksana -->
        <div class="lg:col-span-6 bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm flex flex-col">
            <div class="p-6 bg-zinc-50 dark:bg-zinc-800/50 border-b border-zinc-100 dark:border-zinc-800 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center shadow-inner">
                        <flux:icon name="user-group" variant="mini" />
                    </div>
                    <flux:heading size="md" class="text-zinc-800 dark:text-zinc-200 font-black uppercase tracking-tighter">Top 5 Staf Pelaksana</flux:heading>
                </div>
            </div>
            <div class="flex-1">
                <table class="w-full text-left text-sm">
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @forelse($topStaff as $staf)
                            <tr class="hover:bg-indigo-50/30 dark:hover:bg-indigo-900/10 transition-colors group">
                                <td class="px-6 py-4 flex items-center gap-4">
                                    <div class="w-9 h-9 rounded-2xl bg-gradient-to-br from-indigo-500 to-blue-600 flex items-center justify-center text-white font-black text-[11px] shadow-md group-hover:scale-110 transition-transform">
                                        {{ substr($staf->executor->name ?? '?', 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-zinc-900 dark:text-zinc-100 text-xs">{{ $staf->executor->name ?? 'Unknown' }}</div>
                                        <div class="text-[9px] text-zinc-400 font-mono tracking-tighter uppercase">{{ $staf->executor->role ?? 'Staf Jasa' }}</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="text-[9px] text-zinc-400 font-black uppercase tracking-widest mb-0.5">Komisi Akumulatif</div>
                                    <div class="font-mono font-black text-indigo-600 dark:text-indigo-400 text-xs">
                                        Rp {{ number_format($staf->total_comm, 0, ',', '.') }}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="px-6 py-16 text-center text-zinc-400">Belum ada data staf untuk periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Top Service Customers -->
        <div class="lg:col-span-6 bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm flex flex-col">
            <div class="p-6 bg-zinc-50 dark:bg-zinc-800/50 border-b border-zinc-100 dark:border-zinc-800 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center">
                        <flux:icon name="star" variant="mini" />
                    </div>
                    <flux:heading size="md" class="text-zinc-800 dark:text-zinc-200 font-black uppercase tracking-tighter">Top 5 Pelanggan Jasa</flux:heading>
                </div>
            </div>
            <div class="flex-1">
                <table class="w-full text-left text-sm">
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @forelse($topServiceCustomers as $customer)
                            <tr class="hover:bg-amber-50/30 dark:hover:bg-amber-900/10 transition-colors group">
                                <td class="px-6 py-4 flex items-center gap-4">
                                    <div class="w-9 h-9 rounded-2xl bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center text-amber-600 font-black text-[11px] shadow-sm">
                                        {{ substr($customer->member->user->name ?? '?', 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-zinc-900 dark:text-zinc-100 text-xs">{{ $customer->member->user->name ?? 'Unknown' }}</div>
                                        <div class="text-[9px] text-zinc-400 font-mono tracking-tighter uppercase">{{ $customer->member->nip_nik }}</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="text-[9px] text-zinc-400 font-black uppercase tracking-widest mb-0.5">Total Kontribusi</div>
                                    <div class="font-mono font-black text-emerald-600 dark:text-emerald-400 text-xs">
                                        Rp {{ number_format($customer->total_spent, 0, ',', '.') }}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="px-6 py-16 text-center text-zinc-400">Belum ada transaksi jasa anggota bulan ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Custom Style for Non-invasive Scroll -->
    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</div>