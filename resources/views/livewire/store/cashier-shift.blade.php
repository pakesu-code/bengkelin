<div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-emerald-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-emerald-600 to-teal-600 dark:from-emerald-400 dark:to-teal-400 bg-clip-text text-transparent">
                Rekonsiliasi & Shift Kasir
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Buka Kas Pagi, Catat Penyesuaian Kas Operasional, dan Rekonsiliasi Uang Fisik Kasir saat Closing Shift.
            </flux:subheading>
        </div>
        
        @if($activeShift)
            <div class="relative z-10 flex items-center gap-3">
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-black bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20 uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                    SHIFT AKTIF: {{ $activeShift->shift_name }}
                </span>
            </div>
        @endif
    </div>

    <!-- Alert Flash Messages -->
    @if(session()->has('message'))
        <div class="p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 font-bold text-sm flex items-center gap-3">
            <flux:icon name="check-circle" class="w-5 h-5 text-emerald-500" />
            {{ session('message') }}
        </div>
    @endif
    @if(session()->has('error'))
        <div class="p-4 rounded-2xl bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-300 font-bold text-sm flex items-center gap-3">
            <flux:icon name="exclamation-triangle" class="w-5 h-5 text-red-500" />
            {{ session('error') }}
        </div>
    @endif

    @if(!$activeShift)
        <!-- Form Buka Kas Pagi -->
        <div class="bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm max-w-2xl mx-auto space-y-6">
            <div class="flex items-center gap-4 border-b border-zinc-100 dark:border-zinc-800 pb-6">
                <div class="p-3 bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400 rounded-2xl">
                    <flux:icon name="banknotes" class="w-8 h-8" />
                </div>
                <div>
                    <h2 class="text-xl font-black text-zinc-900 dark:text-zinc-100 tracking-tight">Buka Kas Shift Baru</h2>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 font-medium">Input modal/kas awal di laci kasir sebelum memulai transaksi harian.</p>
                </div>
            </div>

            <form wire:submit.prevent="openShift" class="space-y-5">
                <div>
                    <flux:label class="font-bold text-xs">Nama Shift</flux:label>
                    <flux:select wire:model="shift_name" class="rounded-xl">
                        <option value="Shift Pagi">Shift Pagi</option>
                        <option value="Shift Siang">Shift Siang</option>
                        <option value="Shift Malam">Shift Malam</option>
                        <option value="Shift 1">Shift 1</option>
                        <option value="Shift 2">Shift 2</option>
                    </flux:select>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-1">
                        <flux:label class="font-bold text-xs">Modal Awal / Kas Laci (Rp)</flux:label>
                        @if($opening_cash > 0)
                            <span class="text-[10px] font-bold text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/40 px-2 py-0.5 rounded-md border border-emerald-200 dark:border-emerald-800">
                                💡 Mengambil kas fisik shift sebelumnya: Rp {{ number_format($opening_cash, 0, ',', '.') }}
                            </span>
                        @endif
                    </div>
                    <flux:input 
                        type="number" 
                        wire:model="opening_cash" 
                        placeholder="Masukkan nominal rupiah kas awal..." 
                        class="rounded-xl font-mono text-lg font-bold"
                    />
                </div>

                <div>
                    <flux:label class="font-bold text-xs">Catatan Buka Kas (Opsional)</flux:label>
                    <flux:textarea wire:model="opening_notes" placeholder="Contoh: Pecahan modal 50rb 4 lembar, 20rb 5 lembar..." rows="2" class="rounded-xl" />
                </div>

                <div class="pt-4">
                    <flux:button type="submit" variant="primary" icon="key" class="w-full font-bold py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl shadow-lg">
                        Buka Kas Shift Sekarang
                    </flux:button>
                </div>
            </form>
        </div>
    @else
        <!-- Shift Aktif Dashboard -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-4">
            <!-- Modal Awal -->
            <div class="bg-white dark:bg-zinc-900 p-5 rounded-3xl border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
                <div class="text-[10px] font-black uppercase tracking-widest text-zinc-400">1. Modal Kas Awal</div>
                <div class="text-xl font-black font-mono text-zinc-900 dark:text-zinc-100 mt-2">
                    Rp {{ number_format($activeShift->opening_cash, 0, ',', '.') }}
                </div>
                <div class="text-[10px] text-zinc-400 mt-2 flex items-center gap-1 font-medium">
                    <flux:icon name="clock" class="w-3 h-3 text-zinc-400" />
                    {{ $activeShift->opened_at->format('H:i, d M Y') }}
                </div>
            </div>

            <!-- Penjualan Tunai -->
            <div class="bg-white dark:bg-zinc-900 p-5 rounded-3xl border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
                <div class="text-[10px] font-black uppercase tracking-widest text-emerald-600 dark:text-emerald-400">2. Penjualan Tunai</div>
                <div class="text-xl font-black font-mono text-emerald-600 dark:text-emerald-400 mt-2">
                    Rp {{ number_format($system_cash_sales, 0, ',', '.') }}
                </div>
                <div class="text-[10px] text-zinc-400 mt-2 font-medium">
                    + Penyesuaian Tambah: Rp {{ number_format($cash_additions, 0, ',', '.') }}
                </div>
            </div>

            <!-- Penjualan Non-Tunai -->
            <div class="bg-white dark:bg-zinc-900 p-5 rounded-3xl border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
                <div class="text-[10px] font-black uppercase tracking-widest text-blue-600 dark:text-blue-400">3. Penjualan Non-Tunai</div>
                <div class="text-xl font-black font-mono text-blue-600 dark:text-blue-400 mt-2">
                    Rp {{ number_format($system_non_cash_sales, 0, ',', '.') }}
                </div>
                <div class="text-[10px] text-zinc-400 mt-2 font-medium">
                    QRIS & Transfer Bank
                </div>
            </div>

            <!-- Setor Tunai Bank & Pengeluaran Tunai -->
            <div class="bg-white dark:bg-zinc-900 p-5 rounded-3xl border border-amber-200 dark:border-amber-900/30 shadow-sm relative overflow-hidden">
                <div class="text-[10px] font-black uppercase tracking-widest text-amber-600 dark:text-amber-400">4. Setor Bank & Keluar Kas</div>
                <div class="text-xl font-black font-mono text-amber-600 dark:text-amber-400 mt-2">
                    Rp {{ number_format($cash_bank_deposits + $cash_expenses + $cash_subtractions, 0, ',', '.') }}
                </div>
                <div class="text-[10px] text-zinc-400 mt-2 font-medium">
                    Setor Bank: {{ number_format($cash_bank_deposits, 0, ',', '.') }} | Biaya: {{ number_format($cash_expenses, 0, ',', '.') }}
                </div>
            </div>

            <!-- Target Kas Laci Sistem -->
            <div class="bg-gradient-to-br from-emerald-600 to-teal-700 p-5 rounded-3xl text-white shadow-lg relative overflow-hidden">
                <div class="text-[10px] font-black uppercase tracking-widest text-emerald-100 opacity-90">5. Saldo Kas Laci (Target)</div>
                <div class="text-xl font-black font-mono mt-2">
                    Rp {{ number_format($system_expected_cash, 0, ',', '.') }}
                </div>
                <div class="text-[10px] text-emerald-100 mt-2 font-medium">
                    Modal + Tunai - Setor - Biaya
                </div>
            </div>
        </div>

        <!-- Action Control Center -->
        <div class="flex flex-col sm:flex-row gap-4 justify-between items-center bg-white dark:bg-zinc-900 p-6 rounded-3xl border border-zinc-200 dark:border-zinc-800">
            <div class="flex items-center gap-3">
                <div class="w-3 h-3 rounded-full bg-emerald-500 animate-pulse"></div>
                <span class="text-sm font-bold text-zinc-700 dark:text-zinc-300">
                    Kasir Aktif: <strong class="text-zinc-900 dark:text-zinc-100 font-black">{{ Auth::user()->name }}</strong>
                </span>
            </div>
            
            <div class="flex gap-3 w-full sm:w-auto">
                <flux:button wire:click="openAdjustmentModal" variant="subtle" icon="adjustments-horizontal" class="font-bold rounded-xl flex-1 sm:flex-none">
                    Penyesuaian Kas (+ / -)
                </flux:button>
                <flux:button wire:click="openCloseModal" variant="primary" icon="lock-closed" class="font-bold bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl shadow-md flex-1 sm:flex-none">
                    Closing Shift & Rekonsiliasi Uang Fisik
                </flux:button>
            </div>
        </div>

        <!-- Rincian Transaksi Shift Kasir Aktif Table -->
        <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 p-6 space-y-4 shadow-sm">
            <div class="flex justify-between items-center border-b border-zinc-100 dark:border-zinc-800 pb-4">
                <div>
                    <h3 class="font-black text-sm uppercase tracking-wider text-zinc-900 dark:text-zinc-100 flex items-center gap-2">
                        <flux:icon name="receipt-percent" class="w-5 h-5 text-emerald-500" />
                        Rincian Semua Transaksi Shift Kasir Aktif
                    </h3>
                    <p class="text-xs text-zinc-400">Daftar transaksi penjualan, pengeluaran, dan setor tunai bank selama shift ini.</p>
                </div>
                <span class="px-3 py-1 bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 font-mono text-xs font-bold rounded-full">
                    Total: {{ $activeShiftTransactions->count() }} Transaksi
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50 uppercase font-black text-zinc-400 border-b border-zinc-100 dark:border-zinc-800">
                        <tr>
                            <th class="px-4 py-3">Waktu</th>
                            <th class="px-4 py-3">No. Ref / Invoice</th>
                            <th class="px-4 py-3">Jenis Transaksi</th>
                            <th class="px-4 py-3">Metode</th>
                            <th class="px-4 py-3">Efek Kas Laci</th>
                            <th class="px-4 py-3 text-right">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @forelse($activeShiftTransactions as $trx)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/30">
                                <td class="px-4 py-3 font-mono text-zinc-500">{{ $trx->created_at->format('H:i:s') }}</td>
                                <td class="px-4 py-3 font-mono font-bold text-zinc-900 dark:text-zinc-100">{{ $trx->invoice_code }}</td>
                                <td class="px-4 py-3">
                                    @switch($trx->type)
                                        @case('STORE_SALE')
                                        @case('POS')
                                            <span class="px-2 py-0.5 rounded text-[10px] font-black bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300">PENJUALAN POS</span>
                                            @break
                                        @case('SERVICE_FEE')
                                            <span class="px-2 py-0.5 rounded text-[10px] font-black bg-blue-100 text-blue-800 dark:bg-blue-950/60 dark:text-blue-300">JASA / SERVIS</span>
                                            @break
                                        @case('INTERNAL_TRANSFER')
                                            <span class="px-2 py-0.5 rounded text-[10px] font-black bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300">SETOR TUNAI BANK</span>
                                            @break
                                        @case('EXPENSE')
                                            <span class="px-2 py-0.5 rounded text-[10px] font-black bg-red-100 text-red-800 dark:bg-red-950/60 dark:text-red-300">BIAYA OPERASIONAL</span>
                                            @break
                                        @default
                                            <span class="px-2 py-0.5 rounded text-[10px] font-black bg-zinc-100 text-zinc-800 dark:bg-zinc-800 dark:text-zinc-300">{{ $trx->type }}</span>
                                    @endswitch
                                </td>
                                <td class="px-4 py-3 font-bold">{{ $trx->payment_method }}</td>
                                <td class="px-4 py-3 font-bold">
                                    @if($trx->type === 'INTERNAL_TRANSFER')
                                        <span class="text-amber-600 dark:text-amber-400 flex items-center gap-1">
                                            <flux:icon name="arrow-up-right" class="w-3.5 h-3.5" />
                                            Setor Tunai (Pengurang Laci)
                                        </span>
                                    @elseif($trx->type === 'EXPENSE' && $trx->payment_method === 'CASH')
                                        <span class="text-red-600 dark:text-red-400 flex items-center gap-1">
                                            <flux:icon name="minus-circle" class="w-3.5 h-3.5" />
                                            Biaya Tunai (Pengurang Laci)
                                        </span>
                                    @elseif($trx->payment_method === 'CASH')
                                        <span class="text-emerald-600 dark:text-emerald-400 flex items-center gap-1">
                                            <flux:icon name="plus-circle" class="w-3.5 h-3.5" />
                                            Kas Masuk Laci
                                        </span>
                                    @else
                                        <span class="text-blue-600 dark:text-blue-400">Non-Tunai (Bank)</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right font-mono font-bold">
                                    Rp {{ number_format($trx->final_amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-6 text-zinc-400">Belum ada transaksi pada shift ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Penyesuaian Kas Harian Table -->
        @if($activeShift->adjustments->count() > 0)
            <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 p-6 space-y-4 shadow-sm">
                <h3 class="font-black text-sm uppercase tracking-wider text-zinc-700 dark:text-zinc-300 flex items-center gap-2">
                    <flux:icon name="arrows-right-left" class="w-4 h-4 text-emerald-500" />
                    Riwayat Penyesuaian Kas Shift Ini
                </h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-zinc-50 dark:bg-zinc-800/50 uppercase font-black text-zinc-400 border-b border-zinc-100 dark:border-zinc-800">
                            <tr>
                                <th class="px-4 py-3">Waktu</th>
                                <th class="px-4 py-3">Jenis Adjustment</th>
                                <th class="px-4 py-3">Metode</th>
                                <th class="px-4 py-3 text-right">Nominal</th>
                                <th class="px-4 py-3">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                            @foreach($activeShift->adjustments as $adj)
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/30">
                                    <td class="px-4 py-3 font-mono text-zinc-500">{{ $adj->created_at->format('H:i:s') }}</td>
                                    <td class="px-4 py-3">
                                        @if($adj->type === 'ADD')
                                            <span class="px-2 py-0.5 rounded text-[10px] font-black bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300">TAMBAH KAS</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded text-[10px] font-black bg-red-100 text-red-800 dark:bg-red-950/60 dark:text-red-300">KURANG KAS</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 font-bold">{{ $adj->payment_method }}</td>
                                    <td class="px-4 py-3 text-right font-mono font-bold">Rp {{ number_format($adj->amount, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">{{ $adj->notes }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @endif

    <!-- History Table Section -->
    <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm space-y-4 p-6">
        <div class="flex justify-between items-center border-b border-zinc-100 dark:border-zinc-800 pb-4">
            <div>
                <h3 class="font-black text-base uppercase tracking-tight text-zinc-900 dark:text-zinc-100">Riwayat Shift & Rekonsiliasi Kasir</h3>
                <p class="text-xs text-zinc-400 font-medium">Daftar histori buka-tutup shift dan hasil rekonsiliasi selisih kasir.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-zinc-500 dark:text-zinc-400">
                <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] uppercase font-black text-zinc-400 tracking-widest border-b border-zinc-100 dark:border-zinc-800">
                    <tr>
                        <th class="px-6 py-4">Kasir / Shift</th>
                        <th class="px-6 py-4">Waktu Buka / Tutup</th>
                        <th class="px-6 py-4 text-right">Modal Awal</th>
                        <th class="px-6 py-4 text-right">Penjualan Tunai</th>
                        <th class="px-6 py-4 text-right">Target Kas Sistem</th>
                        <th class="px-6 py-4 text-right">Fisik Kasir</th>
                        <th class="px-6 py-4 text-right">Selisih</th>
                        <th class="px-6 py-4 text-center">Status Rekonsiliasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse($shiftsHistory as $shift)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-bold text-zinc-900 dark:text-zinc-100">{{ $shift->cashier->name ?? 'Kasir' }}</div>
                                <div class="text-[10px] font-black text-emerald-600 uppercase">{{ $shift->shift_name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-mono text-[11px] text-zinc-700 dark:text-zinc-300">Buka: {{ $shift->opened_at->format('d/m/Y H:i') }}</div>
                                <div class="font-mono text-[10px] text-zinc-400">
                                    Tutup: {{ $shift->closed_at ? $shift->closed_at->format('d/m/Y H:i') : 'MASIH AKTIF' }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right font-mono font-bold whitespace-nowrap">
                                Rp {{ number_format($shift->opening_cash, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right font-mono font-bold whitespace-nowrap text-emerald-600">
                                Rp {{ number_format($shift->system_cash_sales, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right font-mono font-bold whitespace-nowrap text-blue-600">
                                Rp {{ number_format($shift->system_expected_cash, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right font-mono font-bold whitespace-nowrap text-zinc-900 dark:text-zinc-100">
                                Rp {{ number_format($shift->physical_cash, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right font-mono font-bold whitespace-nowrap">
                                @if($shift->status === 'OPEN')
                                    <span class="text-zinc-400">-</span>
                                @else
                                    @if($shift->cash_difference == 0)
                                        <span class="text-emerald-600">Rp 0</span>
                                    @elseif($shift->cash_difference > 0)
                                        <span class="text-blue-600">+Rp {{ number_format($shift->cash_difference, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-red-600">-Rp {{ number_format(abs($shift->cash_difference), 0, ',', '.') }}</span>
                                    @endif
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                @if($shift->status === 'OPEN')
                                    <span class="px-2.5 py-1 text-[10px] font-black rounded-lg bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300">
                                        AKTIF
                                    </span>
                                @else
                                    @if($shift->reconciliation_status === 'MATCH')
                                        <span class="px-2.5 py-1 text-[10px] font-black rounded-lg bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300">
                                            PAS / COCOK
                                        </span>
                                    @elseif($shift->reconciliation_status === 'SURPLUS')
                                        <span class="px-2.5 py-1 text-[10px] font-black rounded-lg bg-blue-100 text-blue-800 dark:bg-blue-950/60 dark:text-blue-300">
                                            SURPLUS (+KAS)
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 text-[10px] font-black rounded-lg bg-red-100 text-red-800 dark:bg-red-950/60 dark:text-red-300">
                                            SELISIH KURANG
                                        </span>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-8 text-zinc-400">Belum ada riwayat shift kasir.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $shiftsHistory->links() }}
        </div>
    </div>

    <!-- Modal Penyesuaian Kas (Tambah/Kurang Kas) -->
    <flux:modal wire:model="showAdjustmentModal" class="max-w-md">
        <div class="space-y-6 p-2">
            <div>
                <flux:heading size="lg" class="font-black tracking-tight">Catat Penyesuaian Kas Kasir</flux:heading>
                <flux:subheading class="text-xs">Catat penambahan atau pengeluaran kas operasional kecil kasir selama shift.</flux:subheading>
            </div>

            <form wire:submit.prevent="saveAdjustment" class="space-y-4">
                <div>
                    <flux:label class="font-bold text-xs">Jenis Adjustment</flux:label>
                    <flux:select wire:model="adj_type" class="rounded-xl">
                        <option value="ADD">Tambah Kas (+)</option>
                        <option value="SUBTRACT">Pengeluaran / Kurang Kas (-)</option>
                    </flux:select>
                </div>

                <div>
                    <flux:label class="font-bold text-xs">Metode Pembayaran</flux:label>
                    <flux:select wire:model="adj_payment_method" class="rounded-xl">
                        <option value="CASH">Tunai (Kas Laci)</option>
                        <option value="NON_CASH">Non-Tunai (Bank/QRIS)</option>
                    </flux:select>
                </div>

                <div>
                    <flux:label class="font-bold text-xs">Nominal (Rp)</flux:label>
                    <flux:input type="number" wire:model="adj_amount" placeholder="Masukkan nominal..." class="rounded-xl font-mono font-bold" />
                </div>

                <div>
                    <flux:label class="font-bold text-xs">Keterangan / Alasan</flux:label>
                    <flux:input wire:model="adj_notes" placeholder="Contoh: Beli es batu, isi kembalian 10rb..." class="rounded-xl" />
                </div>

                <div class="flex gap-3 pt-4 justify-end">
                    <flux:button wire:click="$set('showAdjustmentModal', false)" variant="subtle" class="font-bold rounded-xl">Batal</flux:button>
                    <flux:button type="submit" variant="primary" class="font-bold bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl">Simpan Adjustment</flux:button>
                </div>
            </form>
        </div>
    </flux:modal>

    <!-- Modal Closing Shift & Rekonsiliasi Money Counter -->
    <flux:modal wire:model="showCloseModal" class="max-w-2xl">
        <div class="space-y-6 p-2">
            <div class="border-b border-zinc-100 dark:border-zinc-800 pb-4">
                <flux:heading size="lg" class="font-black tracking-tight text-emerald-600 dark:text-emerald-400">
                    Closing Shift & Hitung Uang Fisik (Money Counter)
                </flux:heading>
                <flux:subheading class="text-xs">
                    Hitung dan masukkan jumlah lembar/koin uang fisik di laci kasir untuk mencocokkan dengan saldo sistem.
                </flux:subheading>
            </div>

            <form wire:submit.prevent="closeShift" class="space-y-6">
                <!-- Denomination Counter Grid -->
                <div class="bg-zinc-50 dark:bg-zinc-800/50 p-4 rounded-2xl border border-zinc-200 dark:border-zinc-700 space-y-3">
                    <h4 class="text-xs font-black uppercase tracking-wider text-zinc-500">Kalkulator Lembar & Koin Uang Fisik</h4>
                    
                    <div class="grid grid-cols-2 gap-4 text-xs font-bold">
                        <!-- 100k -->
                        <div class="flex items-center justify-between bg-white dark:bg-zinc-900 p-2.5 rounded-xl border">
                            <span class="text-red-600 font-mono font-black">Rp 100.000</span>
                            <div class="flex items-center gap-2">
                                <flux:input type="number" min="0" wire:model.live="denom_100k" class="w-20 text-center font-mono font-bold rounded-lg py-1 text-xs" />
                                <span class="text-zinc-400 text-[10px]">lbr</span>
                            </div>
                        </div>

                        <!-- 50k -->
                        <div class="flex items-center justify-between bg-white dark:bg-zinc-900 p-2.5 rounded-xl border">
                            <span class="text-blue-600 font-mono font-black">Rp 50.000</span>
                            <div class="flex items-center gap-2">
                                <flux:input type="number" min="0" wire:model.live="denom_50k" class="w-20 text-center font-mono font-bold rounded-lg py-1 text-xs" />
                                <span class="text-zinc-400 text-[10px]">lbr</span>
                            </div>
                        </div>

                        <!-- 20k -->
                        <div class="flex items-center justify-between bg-white dark:bg-zinc-900 p-2.5 rounded-xl border">
                            <span class="text-emerald-600 font-mono font-black">Rp 20.000</span>
                            <div class="flex items-center gap-2">
                                <flux:input type="number" min="0" wire:model.live="denom_20k" class="w-20 text-center font-mono font-bold rounded-lg py-1 text-xs" />
                                <span class="text-zinc-400 text-[10px]">lbr</span>
                            </div>
                        </div>

                        <!-- 10k -->
                        <div class="flex items-center justify-between bg-white dark:bg-zinc-900 p-2.5 rounded-xl border">
                            <span class="text-purple-600 font-mono font-black">Rp 10.000</span>
                            <div class="flex items-center gap-2">
                                <flux:input type="number" min="0" wire:model.live="denom_10k" class="w-20 text-center font-mono font-bold rounded-lg py-1 text-xs" />
                                <span class="text-zinc-400 text-[10px]">lbr</span>
                            </div>
                        </div>

                        <!-- 5k -->
                        <div class="flex items-center justify-between bg-white dark:bg-zinc-900 p-2.5 rounded-xl border">
                            <span class="text-amber-600 font-mono font-black">Rp 5.000</span>
                            <div class="flex items-center gap-2">
                                <flux:input type="number" min="0" wire:model.live="denom_5k" class="w-20 text-center font-mono font-bold rounded-lg py-1 text-xs" />
                                <span class="text-zinc-400 text-[10px]">lbr</span>
                            </div>
                        </div>

                        <!-- 2k -->
                        <div class="flex items-center justify-between bg-white dark:bg-zinc-900 p-2.5 rounded-xl border">
                            <span class="text-zinc-600 font-mono font-black">Rp 2.000</span>
                            <div class="flex items-center gap-2">
                                <flux:input type="number" min="0" wire:model.live="denom_2k" class="w-20 text-center font-mono font-bold rounded-lg py-1 text-xs" />
                                <span class="text-zinc-400 text-[10px]">lbr</span>
                            </div>
                        </div>

                        <!-- 1k -->
                        <div class="flex items-center justify-between bg-white dark:bg-zinc-900 p-2.5 rounded-xl border">
                            <span class="text-zinc-500 font-mono font-black">Rp 1.000</span>
                            <div class="flex items-center gap-2">
                                <flux:input type="number" min="0" wire:model.live="denom_1k" class="w-20 text-center font-mono font-bold rounded-lg py-1 text-xs" />
                                <span class="text-zinc-400 text-[10px]">lbr</span>
                            </div>
                        </div>

                        <!-- Coin -->
                        <div class="flex items-center justify-between bg-white dark:bg-zinc-900 p-2.5 rounded-xl border">
                            <span class="text-zinc-500 font-mono font-black">Total Koin (Rp)</span>
                            <div class="flex items-center gap-2">
                                <flux:input type="number" min="0" wire:model.live="denom_coin" class="w-28 text-center font-mono font-bold rounded-lg py-1 text-xs" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reconciliation Summary Box -->
                <div class="p-5 rounded-2xl border space-y-3 
                    @if($this->cashDifference == 0) bg-emerald-50 border-emerald-200 dark:bg-emerald-950/40 dark:border-emerald-800
                    @elseif($this->cashDifference > 0) bg-blue-50 border-blue-200 dark:bg-blue-950/40 dark:border-blue-800
                    @else bg-red-50 border-red-200 dark:bg-red-950/40 dark:border-red-800 @endif">
                    
                    <div class="flex justify-between items-center text-xs font-bold">
                        <span class="text-zinc-600 dark:text-zinc-300">Total Uang Fisik Kasir (Hasil Hitung):</span>
                        <span class="font-mono font-black text-base text-zinc-900 dark:text-zinc-100">
                            Rp {{ number_format($this->physicalCash, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between items-center text-xs font-bold">
                        <span class="text-zinc-600 dark:text-zinc-300">Target Kas Laci (Sistem):</span>
                        <span class="font-mono text-sm text-zinc-700 dark:text-zinc-300">
                            Rp {{ number_format($system_expected_cash, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="pt-2 border-t flex justify-between items-center text-sm font-black">
                        <span>Hasil Rekonsiliasi / Selisih:</span>
                        <div>
                            @if($this->cashDifference == 0)
                                <span class="px-3 py-1 rounded-full bg-emerald-600 text-white text-xs font-black">COCOK / PAS (Rp 0)</span>
                            @elseif($this->cashDifference > 0)
                                <span class="px-3 py-1 rounded-full bg-blue-600 text-white text-xs font-black">SURPLUS (+Rp {{ number_format($this->cashDifference, 0, ',', '.') }})</span>
                            @else
                                <span class="px-3 py-1 rounded-full bg-red-600 text-white text-xs font-black">SELISIH KURANG (-Rp {{ number_format(abs($this->cashDifference), 0, ',', '.') }})</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div>
                    <flux:label class="font-bold text-xs">Catatan Closing & Rekonsiliasi (Opsional)</flux:label>
                    <flux:textarea wire:model="closing_notes" placeholder="Tuliskan catatan selisih atau penyerahan kas ke supervisor..." rows="2" class="rounded-xl" />
                </div>

                <div class="flex gap-3 justify-end pt-2">
                    <flux:button wire:click="$set('showCloseModal', false)" variant="subtle" class="font-bold rounded-xl">Batal</flux:button>
                    <flux:button type="submit" variant="primary" icon="check" class="font-bold bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl shadow-lg">
                        Konfirmasi Closing & Rekonsiliasi
                    </flux:button>
                </div>
            </form>
        </div>
    </flux:modal>
</div>
