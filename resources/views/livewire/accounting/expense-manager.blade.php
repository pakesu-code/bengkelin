<div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                Operating Expense Ledger
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Catat dan klasifikasikan pengeluaran operasional, admin bank, & promosi untuk pelaporan laba rugi yang akurat.
            </flux:subheading>
        </div>
        
        <div class="relative z-10 flex gap-3 w-full md:w-auto">
            <flux:button wire:click="create" variant="primary" icon="plus" class="font-bold bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none shadow-lg flex-1 md:flex-none">
                Catat Baru
            </flux:button>
        </div>
    </div>

    <!-- Toolbar: Search & Meta Info -->
    <div class="flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="w-full md:w-96 relative group">
            <flux:input 
                wire:model.live.debounce.300ms="search" 
                placeholder="Cari keterangan biaya atau nomor referensi..." 
                icon="magnifying-glass" 
                class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm border-zinc-200 dark:border-zinc-800"
            />
        </div>
        <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-zinc-400 px-2">
            <flux:icon name="banknotes" variant="mini" class="w-3 h-3 text-blue-500" />
            Pilihan Akun: 503.01 (Operasional), 504.01 (Admin Bank), 505.01 (Promosi)
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-zinc-500 dark:text-zinc-400">
                <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] uppercase font-black text-zinc-500 tracking-widest border-b border-zinc-100 dark:border-zinc-800">
                    <tr>
                        <th class="px-6 py-5 text-zinc-400">Tanggal / Ref</th>
                        <th class="px-6 py-5">Jenis Beban (COA)</th>
                        <th class="px-6 py-5">Keterangan Detail</th>
                        <th class="px-6 py-5 text-right text-red-600">Nominal Keluar</th>
                        <th class="px-6 py-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse($expenses as $trx)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition group">
                            <td class="px-6 py-5 whitespace-nowrap">
                                <div class="font-mono font-black text-xs text-zinc-900 dark:text-zinc-100 group-hover:text-blue-600 transition-colors uppercase tracking-tighter">
                                    {{ $trx->invoice_code }}
                                </div>
                                <div class="text-[10px] text-zinc-400 mt-1 font-bold">{{ $trx->created_at->translatedFormat('d M Y') }}</div>
                            </td>
                            <td class="px-6 py-5 whitespace-nowrap">
                                @if($trx->type === 'JOURNAL_CORRECTION')
                                    <span class="px-2.5 py-1 text-[10px] font-black rounded-lg border uppercase tracking-wider bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-900/30 dark:text-amber-300 dark:border-amber-800">
                                        KOREKSI JURNAL
                                    </span>
                                @else
                                    @php
                                        $expCode = '503.01';
                                        if (preg_match('/\[ExpenseAccount:\s*([\d\.]+)\]/', $trx->notes, $accM)) {
                                            $expCode = $accM[1];
                                        }
                                        $expName = match($expCode) {
                                            '502.01' => 'BEBAN GAJI',
                                            '502.02' => 'BEBAN BONUS',
                                            '504.01' => 'BEBAN ADMIN BANK',
                                            '505.01' => 'BEBAN PROMOSI',
                                            default  => 'BEBAN OPERASIONAL'
                                        };
                                    @endphp
                                    <span class="px-2.5 py-1 text-[10px] font-black rounded-lg border uppercase tracking-wider bg-indigo-50 text-indigo-700 border-indigo-200 dark:bg-indigo-900/30 dark:text-indigo-300 dark:border-indigo-800">
                                        {{ $expCode }} • {{ $expName }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-5 max-w-md">
                                @php
                                    $cleanNotes = trim(preg_replace('/\[(ExpenseAccount|Target|RefTrx|DebitAcc|CreditAcc):[^\]]+\]/', '', $trx->notes));
                                @endphp
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-sm font-bold text-zinc-800 dark:text-zinc-200 group-hover:text-zinc-900 dark:group-hover:text-white transition-colors">
                                        {{ $cleanNotes ?: 'Pengeluaran Kas/Bank' }}
                                    </span>
                                </div>
                                <div class="text-[9px] text-zinc-400 font-medium uppercase tracking-widest flex items-center gap-1.5">
                                    <flux:icon name="credit-card" variant="mini" class="w-3 h-3" />
                                    {{ $trx->payment_method }} • Admin: {{ $trx->cashier->name ?? '-' }}
                                </div>
                            </td>
                            <td class="px-6 py-5 text-right whitespace-nowrap">
                                <div class="font-mono font-black text-red-600 dark:text-red-400 text-base">
                                    Rp {{ number_format($trx->final_amount, 0, ',', '.') }}
                                </div>
                            </td>
                            <td class="px-6 py-5 text-center whitespace-nowrap">
                                <flux:button 
                                    wire:click="openCorrectionModal({{ $trx->id }})" 
                                    variant="ghost" 
                                    size="sm"
                                    icon="arrows-right-left" 
                                    class="text-amber-600 hover:bg-amber-50 dark:hover:bg-amber-900/20 font-bold"
                                >
                                    Koreksi
                                </flux:button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-24 text-center">
                                <div class="flex flex-col items-center justify-center opacity-20">
                                    <flux:icon name="banknotes" class="w-16 h-16 mb-4" />
                                    <p class="font-black uppercase tracking-[0.2em] text-xs">Belum ada catatan pengeluaran</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4 px-2">
        {{ $expenses->links() }}
    </div>

    <!-- Modal Form (Premium UI) -->
    <flux:modal wire:model="showModal" class="w-full max-w-2xl mx-auto p-0 md:p-4">
        <div class="space-y-8 p-4 md:p-2">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-blue-600 shadow-inner border border-blue-100 dark:border-blue-800">
                    <flux:icon name="banknotes" class="w-8 h-8" />
                </div>
                <div>
                    <flux:heading size="xl" class="font-black uppercase tracking-tight leading-tight">Catat Biaya Baru</flux:heading>
                    <flux:subheading class="font-medium text-xs">Input rincian pengeluaran operasional untuk penjurnalan otomatis.</flux:subheading>
                </div>
            </div>

            <form wire:submit.prevent="save" class="space-y-6">
                <!-- Nominal Entry Section -->
                <div class="p-6 bg-zinc-900 rounded-[1.8rem] border border-zinc-800 shadow-2xl space-y-4 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 -mr-4 -mt-4 w-12 h-12 bg-white/5 rounded-full blur-xl group-hover:scale-110 transition-transform"></div>
                    <flux:input 
                        wire:model="amount" 
                        label="Total Nilai Pengeluaran" 
                        type="number" 
                        icon="banknotes" 
                        prefix="Rp" 
                        class="font-mono font-black text-xl text-primary-400 bg-zinc-800 border-none"
                        placeholder="0"
                    />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:select wire:model="expense_account" label="Jenis Beban (Akun COA)">
                        @foreach($expenseAccounts as $acc)
                            <flux:select.option value="{{ $acc->code }}">{{ $acc->code }} - {{ $acc->name }}</flux:select.option>
                        @endforeach
                    </flux:select>

                    <flux:select wire:model="payment_source" label="Sumber Dana (Kredit)">
                        @foreach($paymentAccounts as $acc)
                            <flux:select.option value="{{ $acc->code }}">{{ $acc->name }} ({{ $acc->code }})</flux:select.option>
                        @endforeach
                    </flux:select>
                </div>

                <flux:textarea 
                    wire:model="notes" 
                    label="Keterangan Detail Transaksi" 
                    placeholder="Contoh: Cetak spanduk promosi / Beban admin bulanan bank / Token listrik..." 
                    rows="3" 
                    class="rounded-2xl"
                />

                <div class="p-5 bg-blue-50 dark:bg-blue-900/10 rounded-3xl border border-blue-100 dark:border-blue-900/30 text-[11px] text-blue-800 dark:text-blue-400 leading-relaxed flex gap-3">
                    <flux:icon name="information-circle" class="w-5 h-5 shrink-0" variant="solid" />
                    <p>
                        Setiap pencatatan biaya akan otomatis menjurnal: <b>Debit Akun Beban Terpilih (503.01 / 504.01 / 505.01)</b> dan <b>Kredit Akun Kas/Bank</b> yang dipilih. Nilai ini akan mengurangi laba bersih pada Laporan Laba Rugi.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-zinc-100 dark:border-zinc-800">
                    <flux:button wire:click="$set('showModal', false)" variant="ghost" class="flex-1 font-bold py-2 rounded-2xl uppercase tracking-widest text-xs">Batal</flux:button>
                    <flux:button type="submit" variant="primary" class="flex-[2] py-2 font-black rounded-2xl shadow-xl shadow-blue-500/20 bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none transition-all uppercase tracking-widest text-sm" icon="check-badge">
                        Simpan & Jurnal Otomatis
                    </flux:button>
                </div>
            </form>
        </div>
    </flux:modal>

    <!-- Modal Form Koreksi Jurnal Transaksi -->
    <flux:modal wire:model="showCorrectionModal" class="w-full max-w-2xl mx-auto p-0 md:p-4">
        <div class="space-y-8 p-4 md:p-2">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-amber-50 dark:bg-amber-900/20 flex items-center justify-center text-amber-600 shadow-inner border border-amber-100 dark:border-amber-800">
                    <flux:icon name="arrows-right-left" class="w-8 h-8" />
                </div>
                <div>
                    <flux:heading size="xl" class="font-black uppercase tracking-tight leading-tight">Koreksi Jurnal Transaksi</flux:heading>
                    <flux:subheading class="font-medium text-xs">Buat transaksi & jurnal pembalik/koreksi baru untuk referensi <b>{{ $selectedTrxCode }}</b>.</flux:subheading>
                </div>
            </div>

            <form wire:submit.prevent="saveCorrection" class="space-y-6">
                <!-- Nominal Entry Section -->
                <div class="p-6 bg-zinc-900 rounded-[1.8rem] border border-zinc-800 shadow-2xl space-y-4 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 -mr-4 -mt-4 w-12 h-12 bg-amber-500/10 rounded-full blur-xl group-hover:scale-110 transition-transform"></div>
                    <flux:input 
                        wire:model="correction_amount" 
                        label="Nominal Koreksi (Rp)" 
                        type="number" 
                        icon="banknotes" 
                        prefix="Rp" 
                        class="font-mono font-black text-xl text-amber-400 bg-zinc-800 border-none"
                        placeholder="0"
                    />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:select wire:model="correction_debit_account" label="Akun DEBET Koreksi">
                        @foreach($allAccounts as $acc)
                            <flux:select.option value="{{ $acc->code }}">{{ $acc->code }} - {{ $acc->name }} (DEBIT)</flux:select.option>
                        @endforeach
                    </flux:select>

                    <flux:select wire:model="correction_credit_account" label="Akun KREDIT Koreksi">
                        @foreach($allAccounts as $acc)
                            <flux:select.option value="{{ $acc->code }}">{{ $acc->code }} - {{ $acc->name }} (KREDIT)</flux:select.option>
                        @endforeach
                    </flux:select>
                </div>

                <flux:textarea 
                    wire:model="correction_notes" 
                    label="Catatan / Alasan Koreksi" 
                    placeholder="Alasan koreksi transaksi..." 
                    rows="3" 
                    class="rounded-2xl"
                />

                <div class="p-5 bg-amber-50 dark:bg-amber-900/10 rounded-3xl border border-amber-100 dark:border-amber-900/30 text-[11px] text-amber-800 dark:text-amber-400 leading-relaxed flex gap-3">
                    <flux:icon name="information-circle" class="w-5 h-5 shrink-0" variant="solid" />
                    <p>
                        Koreksi ini akan dicatat sebagai <b>Transaksi Baru</b> dengan jurnal DEBIT dan KREDIT terpilih. Histori transaksi asli tetap utuh di Buku Besar untuk kebutuhan audit trail.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-zinc-100 dark:border-zinc-800">
                    <flux:button wire:click="$set('showCorrectionModal', false)" variant="ghost" class="flex-1 font-bold py-2 rounded-2xl uppercase tracking-widest text-xs">Batal</flux:button>
                    <flux:button type="submit" variant="primary" class="flex-[2] py-2 font-black rounded-2xl shadow-xl shadow-amber-500/20 bg-amber-600 hover:bg-amber-700 text-white border-none transition-all uppercase tracking-widest text-sm" icon="check-badge">
                        Simpan Koreksi & Jurnal Baru
                    </flux:button>
                </div>
            </form>
        </div>
    </flux:modal>
</div>