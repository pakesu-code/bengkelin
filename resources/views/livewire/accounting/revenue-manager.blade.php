<div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-emerald-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-emerald-600 to-teal-600 dark:from-emerald-400 dark:to-teal-400 bg-clip-text text-transparent">
                Operating Revenue Ledger
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Catat penerimaan pendapatan operasional non-penjualan utama (403.01 PENDAPATAN LAINNYA) & kelola koreksi jurnal.
            </flux:subheading>
        </div>
        
        <div class="relative z-10 flex gap-3 w-full md:w-auto">
            <flux:button wire:click="create" variant="primary" icon="plus" class="font-bold bg-emerald-600 hover:bg-emerald-700 text-white border-none shadow-lg flex-1 md:flex-none">
                Catat Pendapatan Baru
            </flux:button>
        </div>
    </div>

    <!-- Toolbar: Search & Meta Info -->
    <div class="flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="w-full md:w-96 relative group">
            <flux:input 
                wire:model.live.debounce.300ms="search" 
                placeholder="Cari keterangan pendapatan atau nomor referensi..." 
                icon="magnifying-glass" 
                class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm border-zinc-200 dark:border-zinc-800"
            />
        </div>
        <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-zinc-400 px-2">
            <flux:icon name="banknotes" variant="mini" class="w-3 h-3 text-emerald-500" />
            Target Akun Utama: 403.01 (Pendapatan Lainnya)
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-zinc-500 dark:text-zinc-400">
                <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] uppercase font-black text-zinc-500 tracking-widest border-b border-zinc-100 dark:border-zinc-800">
                    <tr>
                        <th class="px-6 py-5 text-zinc-400">Tanggal / Ref</th>
                        <th class="px-6 py-5">Jenis Pendapatan / Transaksi</th>
                        <th class="px-6 py-5">Keterangan Detail</th>
                        <th class="px-6 py-5 text-right text-emerald-600">Nominal Masuk</th>
                        <th class="px-6 py-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse($revenues as $trx)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition group">
                            <td class="px-6 py-5 whitespace-nowrap">
                                <div class="font-mono font-black text-xs text-zinc-900 dark:text-zinc-100 group-hover:text-emerald-600 transition-colors uppercase tracking-tighter">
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
                                        $revCode = '403.01';
                                        if (preg_match('/\[RevenueAccount:\s*([\d\.]+)\]/', $trx->notes, $accM)) {
                                            $revCode = $accM[1];
                                        }
                                        $revName = match($revCode) {
                                            '403.01' => 'PENDAPATAN LAINNYA',
                                            default  => 'PENDAPATAN OPERASIONAL'
                                        };
                                    @endphp
                                    <span class="px-2.5 py-1 text-[10px] font-black rounded-lg border uppercase tracking-wider bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-300 dark:border-emerald-800">
                                        {{ $revCode }} • {{ $revName }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-5 max-w-md">
                                @php
                                    $cleanNotes = trim(preg_replace('/\[(RevenueAccount|Target|RefTrx|DebitAcc|CreditAcc):[^\]]+\]/', '', $trx->notes));
                                @endphp
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-sm font-bold text-zinc-800 dark:text-zinc-200 group-hover:text-zinc-900 dark:group-hover:text-white transition-colors">
                                        {{ $cleanNotes ?: 'Penerimaan Pendapatan' }}
                                    </span>
                                </div>
                                <div class="text-[9px] text-zinc-400 font-medium uppercase tracking-widest flex items-center gap-1.5">
                                    <flux:icon name="credit-card" variant="mini" class="w-3 h-3" />
                                    {{ $trx->payment_method }} • Admin: {{ $trx->cashier->name ?? '-' }}
                                </div>
                            </td>
                            <td class="px-6 py-5 text-right whitespace-nowrap">
                                <div class="font-mono font-black text-emerald-600 dark:text-emerald-400 text-base">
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
                                    <flux:icon name="banknotes" class="w-16 h-16 mb-4 text-emerald-500" />
                                    <p class="font-black uppercase tracking-[0.2em] text-xs">Belum ada catatan pendapatan</p>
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
        {{ $revenues->links() }}
    </div>

    <!-- Modal Form Tambah Pendapatan Baru -->
    <flux:modal wire:model="showModal" class="w-full max-w-2xl mx-auto p-0 md:p-4">
        <div class="space-y-8 p-4 md:p-2">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 dark:bg-emerald-900/20 flex items-center justify-center text-emerald-600 shadow-inner border border-emerald-100 dark:border-emerald-800">
                    <flux:icon name="banknotes" class="w-8 h-8" />
                </div>
                <div>
                    <flux:heading size="xl" class="font-black uppercase tracking-tight leading-tight">Catat Pendapatan Baru</flux:heading>
                    <flux:subheading class="font-medium text-xs">Input rincian pendapatan operasional/lainnya (403.01) untuk penjurnalan otomatis.</flux:subheading>
                </div>
            </div>

            <form wire:submit.prevent="save" class="space-y-6">
                <!-- Nominal Entry Section -->
                <div class="p-6 bg-zinc-900 rounded-[1.8rem] border border-zinc-800 shadow-2xl space-y-4 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 -mr-4 -mt-4 w-12 h-12 bg-emerald-500/10 rounded-full blur-xl group-hover:scale-110 transition-transform"></div>
                    <flux:input 
                        wire:model="amount" 
                        label="Total Nilai Pendapatan" 
                        type="number" 
                        icon="banknotes" 
                        prefix="Rp" 
                        class="font-mono font-black text-xl text-emerald-400 bg-zinc-800 border-none"
                        placeholder="0"
                    />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:select wire:model="revenue_account" label="Jenis Pendapatan (Akun COA)">
                        @foreach($revenueAccounts as $acc)
                            <flux:select.option value="{{ $acc->code }}">{{ $acc->code }} - {{ $acc->name }} (KREDIT)</flux:select.option>
                        @endforeach
                    </flux:select>

                    <flux:select wire:model="payment_source" label="Penampung Dana (DEBIT)">
                        @foreach($paymentAccounts as $acc)
                            <flux:select.option value="{{ $acc->code }}">{{ $acc->name }} ({{ $acc->code }})</flux:select.option>
                        @endforeach
                    </flux:select>
                </div>

                <flux:textarea 
                    wire:model="notes" 
                    label="Keterangan Detail Transaksi" 
                    placeholder="Contoh: Penerimaan komisi penjualan pihak ketiga / Sewa alat workshop..." 
                    rows="3" 
                    class="rounded-2xl"
                />

                <div class="p-5 bg-emerald-50 dark:bg-emerald-900/10 rounded-3xl border border-emerald-100 dark:border-emerald-900/30 text-[11px] text-emerald-800 dark:text-emerald-400 leading-relaxed flex gap-3">
                    <flux:icon name="information-circle" class="w-5 h-5 shrink-0" variant="solid" />
                    <p>
                        Pencatatan pendapatan ini akan otomatis menjurnal: <b>Debit Akun Kas/Bank</b> terpilih dan <b>Kredit 403.01 (PENDAPATAN LAINNYA)</b>. Transaksi ini akan menambah pendapatan operasional pada Laporan Laba Rugi.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-zinc-100 dark:border-zinc-800">
                    <flux:button wire:click="$set('showModal', false)" variant="ghost" class="flex-1 font-bold py-2 rounded-2xl uppercase tracking-widest text-xs">Batal</flux:button>
                    <flux:button type="submit" variant="primary" class="flex-[2] py-2 font-black rounded-2xl shadow-xl shadow-emerald-500/20 bg-emerald-600 hover:bg-emerald-700 text-white border-none transition-all uppercase tracking-widest text-sm" icon="check-badge">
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
