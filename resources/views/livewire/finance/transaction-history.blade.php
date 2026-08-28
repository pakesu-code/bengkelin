<div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header Page -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                Daftar Penjualan Onderdil
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Riwayat penjualan sparepart bengkel – nota, pelanggan, metode bayar & status.
            </flux:subheading>
        </div>
        <div class="relative z-10 flex gap-2 w-full md:w-auto">
            <flux:button href="{{ route('print.sales-report', ['search' => $search, 'filterType' => $filterType, 'dateStart' => $dateStart, 'dateEnd' => $dateEnd]) }}" target="_blank" icon="printer" variant="ghost" class="font-bold border border-zinc-200 dark:border-zinc-800 flex-1 md:flex-none">
                Cetak Laporan
            </flux:button>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="bg-white dark:bg-zinc-900 p-6 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 items-end">
            <flux:input wire:model.live.debounce.500ms="search" icon="magnifying-glass" label="Pencarian" placeholder="No. Invoice / Nama..." />
            
            <flux:select wire:model.live="filterType" label="Tipe Transaksi">
                <option value="">Semua Tipe</option>
                <option value="STORE_SALE">Penjualan Toko</option>
                <option value="CANTEEN_SALE">Penjualan Kantin</option>
                <option value="SAVING_DEPOSIT">Simpanan</option>
                <option value="LOAN_PAYMENT">Cicilan Pinjaman</option>
                <option value="SERVICE_FEE">Layanan Jasa</option>
                <option value="EXPENSE">Beban Operasional</option>
            </flux:select>

            <flux:input wire:model.live="dateStart" type="date" label="Mulai Tanggal" />
            <flux:input wire:model.live="dateEnd" type="date" label="Sampai Tanggal" />
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] uppercase font-black text-zinc-400 tracking-widest border-b border-zinc-100 dark:border-zinc-800">
                    <tr>
                        <th class="px-6 py-5">Invoice & Waktu</th>
                        <th class="px-6 py-5">Subjek (Anggota)</th>
                        <th class="px-6 py-5 text-center">Kategori</th>
                        <th class="px-6 py-5 text-right">Nominal Transaksi</th>
                        <th class="px-6 py-5 text-center">Metode</th>
                        <th class="px-6 py-5 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse($transactions as $trx)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors group">
                            <td class="px-6 py-5">
                                <div class="font-mono font-black text-xs text-zinc-900 dark:text-zinc-100 group-hover:text-blue-600 transition-colors uppercase tracking-tighter">
                                    {{ $trx->invoice_code }}
                                </div>
                                <div class="text-[10px] text-zinc-400 mt-0.5 font-medium">
                                    {{ $trx->created_at->translatedFormat('d M Y') }} • {{ $trx->created_at->format('H:i') }}
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                @if($trx->customer)
                                    <div class="font-bold text-zinc-800 dark:text-zinc-200">{{ $trx->customer->name }}</div>
                                    <div class="text-[10px] text-zinc-400 font-mono tracking-tighter uppercase">{{ $trx->customer->phone ?? '-' }}</div>
                                @else
                                    <div class="flex items-center gap-1.5 text-zinc-400 text-xs">
                                        <flux:icon name="user" variant="mini" class="w-3 h-3" /> Umum (Non-Pelanggan)
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-5 text-center">
                                @php
                                    $badges = [
                                        'STORE_SALE' => 'bg-blue-50 text-blue-700 border-blue-100 dark:bg-blue-900/20 dark:text-blue-400 dark:border-blue-900/30',
                                        'CANTEEN_SALE' => 'bg-orange-50 text-orange-700 border-orange-100 dark:bg-orange-900/20 dark:text-orange-400 dark:border-orange-900/30',
                                        'SAVING_DEPOSIT' => 'bg-emerald-50 text-emerald-700 border-emerald-100 dark:bg-emerald-900/20 dark:text-emerald-400 dark:border-emerald-900/30',
                                        'LOAN_PAYMENT' => 'bg-purple-50 text-purple-700 border-purple-100 dark:bg-purple-900/20 dark:text-purple-400 dark:border-purple-900/30',
                                        'EXPENSE' => 'bg-red-50 text-red-700 border-red-100 dark:bg-red-900/20 dark:text-red-400 dark:border-red-900/30',
                                        'SERVICE_FEE' => 'bg-indigo-50 text-indigo-700 border-indigo-100 dark:bg-indigo-900/20 dark:text-indigo-400 dark:border-indigo-900/30',
                                    ];
                                    $colorClass = $badges[$trx->type] ?? 'bg-zinc-50 text-zinc-500 border-zinc-100';
                                @endphp
                                <span class="px-2.5 py-1 text-[9px] font-black rounded-full border uppercase tracking-wider {{ $colorClass }}">
                                    {{ str_replace('_', ' ', $trx->type) }}
                                </span>
                            </td>
                            <td class="px-6 py-5 text-right">
                                <div class="font-mono font-black text-zinc-900 dark:text-zinc-100 text-base">
                                    Rp {{ number_format($trx->final_amount, 0, ',', '.') }}
                                </div>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <span class="px-2 py-0.5 bg-zinc-100 dark:bg-zinc-800 text-zinc-500 dark:text-zinc-400 rounded text-[9px] font-black uppercase tracking-tighter border border-zinc-200 dark:border-zinc-700">
                                    {{ $trx->payment_method }}
                                </span>
                            </td>
                            <td class="px-6 py-5 text-center">
                                @if($trx->status === 'PAID')
                                    <div class="flex items-center justify-center gap-1.5 text-emerald-600 dark:text-emerald-400 font-black text-[10px] uppercase tracking-widest">
                                        <flux:icon name="check-circle" variant="solid" class="w-4 h-4 text-emerald-500" /> 
                                        <span class="hidden sm:inline">Success</span>
                                    </div>
                                @else
                                    <span class="px-2.5 py-1 bg-zinc-100 dark:bg-zinc-800 text-zinc-400 text-[10px] font-black rounded-full uppercase border border-zinc-200 dark:border-zinc-700">
                                        {{ $trx->status }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-24 text-center text-zinc-400">
                                <flux:icon name="magnifying-glass" class="mx-auto w-12 h-12 mb-4 opacity-10" />
                                <p class="font-medium uppercase tracking-widest text-xs">Belum ada transaksi yang tercatat</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $transactions->links() }}
    </div>
</div>