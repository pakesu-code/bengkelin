@php
    $activeTab = $activeTab ?? 'form';
    $direction = $direction ?? 'CASH_TO_BANK';
    $from_account_code = $from_account_code ?? '101.01';
    $to_account_code = $to_account_code ?? '101.02';
    $amount = $amount ?? null;
    $transaction_date = $transaction_date ?? date('Y-m-d');
    $notes = $notes ?? '';
    $accounts = $accounts ?? collect();
    $cashBalance = $cashBalance ?? 0;
    $bankBalance = $bankBalance ?? 0;
    $totalLiquidity = $totalLiquidity ?? 0;
    $fromAccount = $fromAccount ?? null;
    $toAccount = $toAccount ?? null;
    $fromBalance = $fromBalance ?? 0;
    $toBalance = $toBalance ?? 0;
    $transfers = $transfers ?? new \Illuminate\Pagination\LengthAwarePaginator([], 0, 10);
    $showDetailModal = $showDetailModal ?? false;
    $selectedTransaction = $selectedTransaction ?? null;
@endphp
<div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                Transfer Kas & Bank
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Kelola pemindahbukuan dana internal antara akun COA Kas Tunai dan Bank beserta pencatatan jurnal otomatis.
            </flux:subheading>
        </div>

        <!-- Navigation Tabs -->
        <div class="relative z-10 flex p-1.5 bg-zinc-100 dark:bg-zinc-800 rounded-2xl border border-zinc-200 dark:border-zinc-700 shadow-inner w-full md:w-auto">
            <button wire:click="$set('activeTab', 'form')"
                class="flex-1 md:flex-none px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-wide transition-all {{ $activeTab === 'form' ? 'bg-white dark:bg-zinc-700 shadow-sm text-blue-600 dark:text-blue-400 ring-1 ring-zinc-200 dark:ring-zinc-600' : 'text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300' }}">
                Form Transfer
            </button>
            <button wire:click="$set('activeTab', 'history')"
                class="flex-1 md:flex-none px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-wide transition-all {{ $activeTab === 'history' ? 'bg-white dark:bg-zinc-700 shadow-sm text-blue-600 dark:text-blue-400 ring-1 ring-zinc-200 dark:ring-zinc-600' : 'text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300' }}">
                Riwayat Transfer
            </button>
        </div>
    </div>

    <!-- Alert Notifikasi Flash -->
    @if (session('success'))
        <div class="p-5 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 rounded-2xl flex items-center justify-between gap-4 animate-in slide-in-from-top-2">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                    <flux:icon name="check-circle" class="w-6 h-6" />
                </div>
                <div>
                    <div class="font-black text-xs uppercase tracking-wider text-emerald-800 dark:text-emerald-200">Transaksi Berhasil</div>
                    <div class="text-sm font-medium text-emerald-700 dark:text-emerald-300">{{ session('success') }}</div>
                </div>
            </div>
            <button wire:click="$set('activeTab', 'history')" class="text-xs font-black uppercase text-emerald-700 hover:text-emerald-900 underline shrink-0">
                Lihat di Riwayat &rarr;
            </button>
        </div>
    @endif

    <!-- Cards Ringkasan Saldo Likuiditas -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Kas Tunai -->
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden group hover:border-emerald-300 dark:hover:border-emerald-700/50 transition-all">
            <div class="absolute top-0 right-0 w-24 h-24 bg-emerald-500/5 rounded-full -mr-8 -mt-8 group-hover:scale-125 transition-transform"></div>
            <div class="relative z-10 flex items-center justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border border-emerald-200/50 dark:border-emerald-800/50 flex items-center justify-center shadow-inner">
                        <flux:icon name="banknotes" class="w-6 h-6" />
                    </div>
                    <div>
                        <div class="text-[10px] font-black uppercase tracking-widest text-zinc-400">Akun 101.01</div>
                        <div class="text-sm font-black uppercase tracking-tight text-zinc-800 dark:text-zinc-200">Kas Tunai (Koperasi)</div>
                    </div>
                </div>
            </div>
            <div class="text-3xl font-black font-mono tracking-tight text-zinc-900 dark:text-zinc-100">
                <span class="text-sm font-bold text-zinc-400 mr-1">Rp</span>{{ number_format($cashBalance, 0, ',', '.') }}
            </div>
            <div class="mt-2 text-[11px] font-medium text-zinc-400 flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full {{ $cashBalance >= 0 ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                Saldo kas fisik siap setor
            </div>
        </div>

        <!-- Rekening Bank -->
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden group hover:border-blue-300 dark:hover:border-blue-700/50 transition-all">
            <div class="absolute top-0 right-0 w-24 h-24 bg-blue-500/5 rounded-full -mr-8 -mt-8 group-hover:scale-125 transition-transform"></div>
            <div class="relative z-10 flex items-center justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 border border-blue-200/50 dark:border-blue-800/50 flex items-center justify-center shadow-inner">
                        <flux:icon name="building-library" class="w-6 h-6" />
                    </div>
                    <div>
                        <div class="text-[10px] font-black uppercase tracking-widest text-zinc-400">Akun 101.02</div>
                        <div class="text-sm font-black uppercase tracking-tight text-zinc-800 dark:text-zinc-200">Rekening Bank (BCA)</div>
                    </div>
                </div>
            </div>
            <div class="text-3xl font-black font-mono tracking-tight text-zinc-900 dark:text-zinc-100">
                <span class="text-sm font-bold text-zinc-400 mr-1">Rp</span>{{ number_format($bankBalance, 0, ',', '.') }}
            </div>
            <div class="mt-2 text-[11px] font-medium text-zinc-400 flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full {{ $bankBalance >= 0 ? 'bg-blue-500' : 'bg-red-500' }}"></span>
                Saldo bank siap tarik
            </div>
        </div>

        <!-- Total Likuiditas -->
        <div class="bg-zinc-900 dark:bg-black p-6 rounded-[2rem] border border-zinc-800 shadow-xl relative overflow-hidden text-white group">
            <div class="absolute top-0 right-0 w-28 h-28 bg-indigo-500/10 rounded-full -mr-10 -mt-10 group-hover:scale-125 transition-transform"></div>
            <div class="relative z-10 flex items-center justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-white/10 text-indigo-400 border border-white/10 flex items-center justify-center backdrop-blur-md">
                        <flux:icon name="scale" class="w-6 h-6" />
                    </div>
                    <div>
                        <div class="text-[10px] font-black uppercase tracking-widest text-zinc-400">Total Aset Likuid</div>
                        <div class="text-sm font-black uppercase tracking-tight text-zinc-200">Total Kas & Bank</div>
                    </div>
                </div>
            </div>
            <div class="text-3xl font-black font-mono tracking-tight text-white">
                <span class="text-sm font-bold text-zinc-500 mr-1">Rp</span>{{ number_format($totalLiquidity, 0, ',', '.') }}
            </div>
            <div class="mt-2 text-[11px] font-medium text-zinc-400 flex items-center gap-1.5">
                <flux:icon name="arrow-trending-up" class="w-3.5 h-3.5 text-indigo-400" />
                Agregat aset lancar bengkel
            </div>
        </div>
    </div>

    <!-- TAB 1: FORM TRANSFER -->
    @if ($activeTab === 'form')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start animate-in slide-in-from-bottom-4 duration-500">
            <!-- LEFT COLUMN: INPUT FORM (7 Cols) -->
            <div class="lg:col-span-7 space-y-6">
                <div class="bg-white dark:bg-zinc-900 p-8 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm space-y-6">
                    <div>
                        <flux:heading size="lg" class="font-black uppercase tracking-tight">Formulir Transfer Dana</flux:heading>
                        <flux:subheading class="text-zinc-500">Pilih arah transaksi, tentukan nominal, dan sistem akan membuat jurnal debet-kredit otomatis.</flux:subheading>
                    </div>

                    <!-- 1. Direction Switcher -->
                    <div>
                        <label class="block text-[10px] font-black uppercase text-zinc-400 tracking-[0.2em] mb-3">1. Jenis / Arah Transaksi</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Option A: Setor Tunai -->
                            <button type="button" wire:click="setDirection('CASH_TO_BANK')"
                                class="p-5 rounded-2xl border text-left transition-all relative overflow-hidden group {{ $direction === 'CASH_TO_BANK' ? 'bg-emerald-50/60 dark:bg-emerald-950/30 border-emerald-500 ring-2 ring-emerald-500/20 shadow-sm' : 'bg-zinc-50 dark:bg-zinc-950 border-zinc-200 dark:border-zinc-800 hover:border-zinc-300 dark:hover:border-zinc-700' }}">
                                <div class="flex items-center gap-3 mb-2">
                                    <div class="w-9 h-9 rounded-xl flex items-center justify-center font-bold {{ $direction === 'CASH_TO_BANK' ? 'bg-emerald-500 text-white shadow-sm' : 'bg-zinc-200 dark:bg-zinc-800 text-zinc-500' }}">
                                        <flux:icon name="arrow-down-right" class="w-5 h-5" />
                                    </div>
                                    <div class="font-black text-xs uppercase tracking-wider {{ $direction === 'CASH_TO_BANK' ? 'text-emerald-700 dark:text-emerald-300' : 'text-zinc-700 dark:text-zinc-300' }}">
                                        Setor Tunai ke Bank
                                    </div>
                                </div>
                                <div class="text-[11px] text-zinc-500 dark:text-zinc-400 font-medium">
                                    Kas Tunai &rarr; Rekening Bank
                                </div>
                                <div class="mt-2 text-[10px] font-mono font-bold text-emerald-600 dark:text-emerald-400">
                                    Kas Berkurang (-) • Bank Bertambah (+)
                                </div>
                            </button>

                            <!-- Option B: Tarik Tunai -->
                            <button type="button" wire:click="setDirection('BANK_TO_CASH')"
                                class="p-5 rounded-2xl border text-left transition-all relative overflow-hidden group {{ $direction === 'BANK_TO_CASH' ? 'bg-blue-50/60 dark:bg-blue-950/30 border-blue-500 ring-2 ring-blue-500/20 shadow-sm' : 'bg-zinc-50 dark:bg-zinc-950 border-zinc-200 dark:border-zinc-800 hover:border-zinc-300 dark:hover:border-zinc-700' }}">
                                <div class="flex items-center gap-3 mb-2">
                                    <div class="w-9 h-9 rounded-xl flex items-center justify-center font-bold {{ $direction === 'BANK_TO_CASH' ? 'bg-blue-500 text-white shadow-sm' : 'bg-zinc-200 dark:bg-zinc-800 text-zinc-500' }}">
                                        <flux:icon name="arrow-up-left" class="w-5 h-5" />
                                    </div>
                                    <div class="font-black text-xs uppercase tracking-wider {{ $direction === 'BANK_TO_CASH' ? 'text-blue-700 dark:text-blue-300' : 'text-zinc-700 dark:text-zinc-300' }}">
                                        Tarik Tunai dari Bank
                                    </div>
                                </div>
                                <div class="text-[11px] text-zinc-500 dark:text-zinc-400 font-medium">
                                    Rekening Bank &rarr; Kas Tunai
                                </div>
                                <div class="mt-2 text-[10px] font-mono font-bold text-blue-600 dark:text-blue-400">
                                    Bank Berkurang (-) • Kas Bertambah (+)
                                </div>
                            </button>
                        </div>
                    </div>

                    <!-- 2. Akun Sumber & Tujuan Selection -->
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <label class="block text-[10px] font-black uppercase text-zinc-400 tracking-[0.2em]">2. Akun Rekening COA</label>
                            <button type="button" wire:click="switchAccounts" class="text-[11px] font-black uppercase text-blue-600 dark:text-blue-400 hover:underline flex items-center gap-1">
                                <flux:icon name="arrows-right-left" class="w-3.5 h-3.5" />
                                Tukar Posisi (Swap)
                            </button>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Dari Akun (Sumber) -->
                            <div class="space-y-2 p-4 bg-zinc-50 dark:bg-zinc-950 rounded-2xl border border-zinc-200 dark:border-zinc-800">
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] font-black uppercase tracking-wider text-red-500">Dari Akun (Sumber / Kredit)</span>
                                </div>
                                <flux:select wire:model.live="from_account_code">
                                    @foreach ($accounts as $acc)
                                        <flux:select.option value="{{ $acc->code }}">
                                            {{ $acc->code }} - {{ $acc->name }}
                                        </flux:select.option>
                                    @endforeach
                                </flux:select>
                                <div class="text-[11px] font-mono text-zinc-500 flex justify-between items-center pt-1">
                                    <span>Saldo Tersedia:</span>
                                    <span class="font-bold {{ $fromBalance > 0 ? 'text-zinc-800 dark:text-zinc-200' : 'text-red-500' }}">
                                        Rp {{ number_format($fromBalance, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            <!-- Ke Akun (Tujuan) -->
                            <div class="space-y-2 p-4 bg-zinc-50 dark:bg-zinc-950 rounded-2xl border border-zinc-200 dark:border-zinc-800">
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] font-black uppercase tracking-wider text-emerald-600">Ke Akun (Tujuan / Debet)</span>
                                </div>
                                <flux:select wire:model.live="to_account_code">
                                    @foreach ($accounts as $acc)
                                        <flux:select.option value="{{ $acc->code }}">
                                            {{ $acc->code }} - {{ $acc->name }}
                                        </flux:select.option>
                                    @endforeach
                                </flux:select>
                                <div class="text-[11px] font-mono text-zinc-500 flex justify-between items-center pt-1">
                                    <span>Saldo Saat Ini:</span>
                                    <span class="font-bold text-zinc-800 dark:text-zinc-200">
                                        Rp {{ number_format($toBalance, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        @error('to_account_code')
                            <p class="text-xs text-red-500 font-bold mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 3. Nominal & Tanggal -->
                    <div class="space-y-4">
                        <label class="block text-[10px] font-black uppercase text-zinc-400 tracking-[0.2em]">3. Nominal & Tanggal Transfer</label>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <!-- Nominal Input (2 Cols) -->
                            <div class="sm:col-span-2 space-y-1">
                                <flux:input
                                    wire:model.live="amount"
                                    type="number"
                                    min="1"
                                    label="Nominal Transfer (Rp)"
                                    placeholder="0"
                                    icon="banknotes"
                                    class="font-mono text-base font-bold"
                                />
                                @if ($amount && is_numeric($amount) && $amount > 0)
                                    <div class="text-[11px] font-mono font-bold text-blue-600 dark:text-blue-400">
                                        Terbilang: Rp {{ number_format((float) $amount, 0, ',', '.') }}
                                    </div>
                                @endif
                            </div>

                            <!-- Tanggal Transaksi (1 Col) -->
                            <div>
                                <flux:input
                                    wire:model="transaction_date"
                                    type="date"
                                    label="Tanggal Transaksi"
                                />
                            </div>
                        </div>

                        <!-- Quick Amount Buttons -->
                        <div class="flex flex-wrap items-center gap-2 pt-1">
                            <span class="text-[10px] font-black uppercase text-zinc-400 tracking-wider">Cepat:</span>
                            <button type="button" wire:click="setQuickAmount(100000)" class="px-3 py-1 bg-zinc-100 dark:bg-zinc-800 hover:bg-zinc-200 dark:hover:bg-zinc-700 rounded-lg text-xs font-mono font-bold text-zinc-700 dark:text-zinc-300 transition">
                                100 rb
                            </button>
                            <button type="button" wire:click="setQuickAmount(250000)" class="px-3 py-1 bg-zinc-100 dark:bg-zinc-800 hover:bg-zinc-200 dark:hover:bg-zinc-700 rounded-lg text-xs font-mono font-bold text-zinc-700 dark:text-zinc-300 transition">
                                250 rb
                            </button>
                            <button type="button" wire:click="setQuickAmount(500000)" class="px-3 py-1 bg-zinc-100 dark:bg-zinc-800 hover:bg-zinc-200 dark:hover:bg-zinc-700 rounded-lg text-xs font-mono font-bold text-zinc-700 dark:text-zinc-300 transition">
                                500 rb
                            </button>
                            <button type="button" wire:click="setQuickAmount(1000000)" class="px-3 py-1 bg-zinc-100 dark:bg-zinc-800 hover:bg-zinc-200 dark:hover:bg-zinc-700 rounded-lg text-xs font-mono font-bold text-zinc-700 dark:text-zinc-300 transition">
                                1 jt
                            </button>
                            <button type="button" wire:click="setQuickAmount(5000000)" class="px-3 py-1 bg-zinc-100 dark:bg-zinc-800 hover:bg-zinc-200 dark:hover:bg-zinc-700 rounded-lg text-xs font-mono font-bold text-zinc-700 dark:text-zinc-300 transition">
                                5 jt
                            </button>
                            @if ($fromBalance > 0)
                                <button type="button" wire:click="setAllSourceBalance" class="px-3 py-1 bg-blue-50 dark:bg-blue-950/60 hover:bg-blue-100 dark:hover:bg-blue-900 border border-blue-200 dark:border-blue-800 rounded-lg text-xs font-mono font-black text-blue-600 dark:text-blue-400 transition">
                                    Semua Saldo (Rp {{ number_format($fromBalance, 0, ',', '.') }})
                                </button>
                            @endif
                        </div>
                    </div>

                    <!-- 4. Catatan / Referensi -->
                    <div>
                        <flux:input
                            wire:model="notes"
                            label="Keterangan / Catatan Transaksi (Opsional)"
                            placeholder="Contoh: Setoran penerimaan kasir shift 1, Pengambilan dana operasional tunai"
                        />
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-4 border-t border-zinc-100 dark:border-zinc-800 flex justify-end">
                        <flux:button wire:click="save" variant="primary" icon="arrows-right-left" class="w-full sm:w-auto px-8 py-3 font-black uppercase tracking-wider text-xs">
                            <span wire:loading.remove wire:target="save">Simpan & Buat Jurnal</span>
                            <span wire:loading wire:target="save">Memproses Transaksi...</span>
                        </flux:button>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: PREVIEW JURNAL OTOMATIS (5 Cols) -->
            <div class="lg:col-span-5 space-y-6">
                <!-- Preview Jurnal Box -->
                <div class="bg-zinc-900 dark:bg-black p-7 rounded-[2rem] border border-zinc-800 text-white shadow-2xl relative overflow-hidden">
                    <div class="absolute top-0 right-0 -mr-10 -mt-10 w-36 h-36 bg-blue-500/10 rounded-full blur-2xl"></div>
                    
                    <div class="relative z-10 flex items-center justify-between border-b border-zinc-800 pb-5 mb-5">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-500/20 text-blue-400 flex items-center justify-center border border-blue-500/30">
                                <flux:icon name="book-open" class="w-5 h-5" />
                            </div>
                            <div>
                                <h3 class="text-xs font-black uppercase tracking-widest text-zinc-200">Pratinjau Jurnal Otomatis</h3>
                                <p class="text-[10px] text-zinc-400 font-medium">Double-entry bookkeeping live preview</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[9px] font-black uppercase tracking-widest bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                            Auto Balanced
                        </span>
                    </div>

                    <!-- Entries Detail -->
                    <div class="space-y-4 text-xs">
                        <!-- DEBIT (Penerima) -->
                        <div class="p-4 bg-zinc-800/60 rounded-xl border border-zinc-700/60 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                    DEBIT (Bertambah +)
                                </span>
                                <span class="font-mono font-black text-sm text-emerald-400">
                                    Rp {{ number_format((float) ($amount ?? 0), 0, ',', '.') }}
                                </span>
                            </div>
                            <div>
                                <div class="font-black text-sm text-white">{{ $toAccount ? $toAccount->name : 'Akun Tujuan' }}</div>
                                <div class="text-[10px] font-mono text-zinc-400">Kode Akun: {{ $to_account_code }}</div>
                            </div>
                            <div class="text-[10px] text-zinc-400 italic">
                                &rarr; {{ $direction === 'CASH_TO_BANK' ? 'Penerimaan Setoran Kas ke Bank' : 'Penambahan Kas Tunai Fisik dari Bank' }}
                            </div>
                        </div>

                        <!-- KREDIT (Pengirim) -->
                        <div class="p-4 bg-zinc-800/60 rounded-xl border border-zinc-700/60 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-red-500/20 text-red-300 border border-red-500/30">
                                    KREDIT (Berkurang -)
                                </span>
                                <span class="font-mono font-black text-sm text-red-400">
                                    Rp {{ number_format((float) ($amount ?? 0), 0, ',', '.') }}
                                </span>
                            </div>
                            <div>
                                <div class="font-black text-sm text-white">{{ $fromAccount ? $fromAccount->name : 'Akun Sumber' }}</div>
                                <div class="text-[10px] font-mono text-zinc-400">Kode Akun: {{ $from_account_code }}</div>
                            </div>
                            <div class="text-[10px] text-zinc-400 italic">
                                &rarr; {{ $direction === 'CASH_TO_BANK' ? 'Pengurangan Kas Fisik Disetor ke Bank' : 'Pengurangan Saldo Bank Ditarik Tunai' }}
                            </div>
                        </div>
                    </div>

                    <!-- Balance Summary Footer -->
                    <div class="mt-5 pt-4 border-t border-zinc-800 flex items-center justify-between text-xs">
                        <div class="flex items-center gap-1.5 text-zinc-400 font-medium">
                            <flux:icon name="check" class="w-4 h-4 text-emerald-400" />
                            Total Selisih: <span class="font-mono font-black text-white">Rp 0 (Seimbang)</span>
                        </div>
                        <div class="text-[10px] font-mono text-zinc-500 uppercase">
                            Tgl: {{ $transaction_date ? \Carbon\Carbon::parse($transaction_date)->format('d/m/Y') : date('d/m/Y') }}
                        </div>
                    </div>
                </div>

                <!-- Petunjuk Singkat Card -->
                <div class="bg-white dark:bg-zinc-900 p-6 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm space-y-3">
                    <div class="flex items-center gap-2 text-xs font-black uppercase tracking-wider text-zinc-700 dark:text-zinc-300">
                        <flux:icon name="information-circle" class="w-4 h-4 text-blue-500" />
                        Panduan Pemindahbukuan
                    </div>
                    <ul class="text-xs text-zinc-500 dark:text-zinc-400 space-y-2 pl-4 list-disc font-medium">
                        <li><strong>Setor Tunai (Kas &rarr; Bank):</strong> Gunakan saat menyetor penerimaan kas kasir ke rekening bank operasional.</li>
                        <li><strong>Tarik Tunai (Bank &rarr; Kas):</strong> Gunakan saat menarik uang tunai dari bank untuk persediaan modal kasir (kas kecil/float).</li>
                        <li>Jurnal langsung otomatis terposting ke Buku Besar (General Ledger) dan Laporan Keuangan secara real-time.</li>
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <!-- TAB 2: RIWAYAT TRANSFER -->
    @if ($activeTab === 'history')
        <div class="space-y-6 animate-in slide-in-from-bottom-4 duration-500">
            <!-- Filter Section -->
            <div class="bg-white dark:bg-zinc-900 p-6 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                    <flux:input wire:model.live.debounce.400ms="search" icon="magnifying-glass" label="Pencarian" placeholder="No. Invoice / Catatan..." />

                    <flux:select wire:model.live="filterDirection" label="Arah Transfer">
                        <flux:select.option value="ALL">Semua Arah</flux:select.option>
                        <flux:select.option value="CASH_TO_BANK">Setor Tunai (Kas &rarr; Bank)</flux:select.option>
                        <flux:select.option value="BANK_TO_CASH">Tarik Tunai (Bank &rarr; Kas)</flux:select.option>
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
                                <th class="px-6 py-5">No. Bukti & Waktu</th>
                                <th class="px-6 py-5 text-center">Jenis Transfer</th>
                                <th class="px-6 py-5">Akun Sumber &rarr; Tujuan</th>
                                <th class="px-6 py-5 text-right">Nominal</th>
                                <th class="px-6 py-5">Keterangan & Petugas</th>
                                <th class="px-6 py-5 text-center">Jurnal</th>
                                <th class="px-6 py-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                            @forelse ($transfers as $item)
                                @php
                                    $isCashToBank = str_contains($item->notes, 'CASH_TO_BANK');
                                    $userNote = trim(preg_replace('/\[(Direction|From|To|Target):[^\]]+\]/', '', $item->notes));
                                    
                                    // Parse accounts
                                    preg_match('/\[From:\s*([\d\.]+)\]/', $item->notes, $fromM);
                                    preg_match('/\[To:\s*([\d\.]+)\]/', $item->notes, $toM);
                                    $fromCode = $fromM[1] ?? ($isCashToBank ? '101.01' : '101.02');
                                    $toCode = $toM[1] ?? ($isCashToBank ? '101.02' : '101.01');
                                @endphp
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors group">
                                    <!-- No Bukti & Waktu -->
                                    <td class="px-6 py-5 whitespace-nowrap">
                                        <div class="font-mono font-black text-xs text-zinc-900 dark:text-zinc-100 group-hover:text-blue-600 transition-colors uppercase tracking-tight">
                                            {{ $item->invoice_code }}
                                        </div>
                                        <div class="text-[10px] text-zinc-400 mt-0.5 font-medium">
                                            {{ $item->period ? \Carbon\Carbon::parse($item->period)->translatedFormat('d M Y') : $item->created_at->translatedFormat('d M Y') }} • {{ $item->created_at->format('H:i') }}
                                        </div>
                                    </td>

                                    <!-- Jenis Transfer Badge -->
                                    <td class="px-6 py-5 text-center whitespace-nowrap">
                                        @if ($isCashToBank)
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-400 dark:border-emerald-800/60">
                                                <flux:icon name="arrow-down-right" class="w-3.5 h-3.5" />
                                                Setor Tunai
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-blue-50 text-blue-700 border border-blue-200 dark:bg-blue-950/40 dark:text-blue-400 dark:border-blue-800/60">
                                                <flux:icon name="arrow-up-left" class="w-3.5 h-3.5" />
                                                Tarik Tunai
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Akun Sumber & Tujuan -->
                                    <td class="px-6 py-5 whitespace-nowrap">
                                        <div class="flex items-center gap-2 text-xs font-bold text-zinc-800 dark:text-zinc-200">
                                            <span class="font-mono text-zinc-500">{{ $fromCode }}</span>
                                            <flux:icon name="arrow-right" class="w-3.5 h-3.5 text-zinc-400" />
                                            <span class="font-mono text-zinc-900 dark:text-zinc-100 font-black">{{ $toCode }}</span>
                                        </div>
                                        <div class="text-[10px] text-zinc-400 mt-0.5">
                                            {{ $isCashToBank ? 'Kas &rarr; Bank' : 'Bank &rarr; Kas' }}
                                        </div>
                                    </td>

                                    <!-- Nominal -->
                                    <td class="px-6 py-5 text-right whitespace-nowrap font-mono font-black text-sm text-zinc-900 dark:text-zinc-100">
                                        Rp {{ number_format($item->final_amount, 0, ',', '.') }}
                                    </td>

                                    <!-- Keterangan & Petugas -->
                                    <td class="px-6 py-5 max-w-xs">
                                        <div class="text-xs font-medium text-zinc-800 dark:text-zinc-200 truncate">
                                            {{ $userNote ?: ($isCashToBank ? 'Setoran Tunai ke Bank' : 'Penarikan Tunai dari Bank') }}
                                        </div>
                                        <div class="text-[10px] text-zinc-400 mt-0.5 flex items-center gap-1">
                                            <flux:icon name="user" class="w-3 h-3 text-zinc-400" />
                                            {{ $item->cashier->name ?? 'Sistem' }}
                                        </div>
                                    </td>

                                    <!-- Jurnal Status -->
                                    <td class="px-6 py-5 text-center whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-zinc-100 text-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">
                                            <flux:icon name="check-circle" class="w-3 h-3 text-emerald-500" />
                                            {{ $item->journalEntries->count() }} Baris
                                        </span>
                                    </td>

                                    <!-- Aksi -->
                                    <td class="px-6 py-5 text-right whitespace-nowrap">
                                        <flux:button wire:click="viewDetail({{ $item->id }})" size="xs" variant="ghost" icon="eye" class="font-bold">
                                            Detail Jurnal
                                        </flux:button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-12 text-center text-zinc-400">
                                        <div class="flex flex-col items-center justify-center gap-2">
                                            <flux:icon name="arrows-right-left" class="w-8 h-8 text-zinc-300 dark:text-zinc-700" />
                                            <div class="font-bold text-sm">Belum ada riwayat transaksi transfer kas & bank.</div>
                                            <div class="text-xs">Gunakan formulir transfer untuk memulai transaksi pemindahbukuan.</div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if ($transfers->hasPages())
                    <div class="p-4 border-t border-zinc-100 dark:border-zinc-800">
                        {{ $transfers->links() }}
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- MODAL DETAIL JURNAL TRANSAKSI -->
    <flux:modal wire:model.live="showDetailModal" class="max-w-2xl">
        @if ($selectedTransaction)
            <div class="space-y-6">
                <!-- Modal Header -->
                <div class="flex items-start justify-between border-b border-zinc-100 dark:border-zinc-800 pb-4">
                    <div>
                        <flux:heading size="lg" class="font-black uppercase tracking-tight">Rincian Jurnal Transaksi</flux:heading>
                        <flux:subheading class="font-mono text-xs text-blue-600 dark:text-blue-400 font-bold">
                            {{ $selectedTransaction->invoice_code }}
                        </flux:subheading>
                    </div>
                </div>

                <!-- Transaction Meta Info -->
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 p-4 bg-zinc-50 dark:bg-zinc-800/50 rounded-2xl border border-zinc-200 dark:border-zinc-800 text-xs">
                    <div>
                        <div class="text-[10px] font-black uppercase text-zinc-400 tracking-wider">Tanggal Transaksi</div>
                        <div class="font-bold text-zinc-800 dark:text-zinc-200 mt-0.5">
                            {{ $selectedTransaction->period ? \Carbon\Carbon::parse($selectedTransaction->period)->translatedFormat('d F Y') : $selectedTransaction->created_at->translatedFormat('d F Y') }}
                        </div>
                    </div>
                    <div>
                        <div class="text-[10px] font-black uppercase text-zinc-400 tracking-wider">Nominal Transfer</div>
                        <div class="font-mono font-black text-emerald-600 dark:text-emerald-400 mt-0.5 text-sm">
                            Rp {{ number_format($selectedTransaction->final_amount, 0, ',', '.') }}
                        </div>
                    </div>
                    <div>
                        <div class="text-[10px] font-black uppercase text-zinc-400 tracking-wider">Petugas / Kasir</div>
                        <div class="font-bold text-zinc-800 dark:text-zinc-200 mt-0.5">
                            {{ $selectedTransaction->cashier->name ?? 'Sistem' }}
                        </div>
                    </div>
                    <div class="col-span-2 sm:col-span-3">
                        <div class="text-[10px] font-black uppercase text-zinc-400 tracking-wider">Catatan</div>
                        <div class="font-medium text-zinc-700 dark:text-zinc-300 mt-0.5">
                            {{ trim(preg_replace('/\[(Direction|From|To|Target):[^\]]+\]/', '', $selectedTransaction->notes)) ?: 'Transfer Kas & Bank Internal' }}
                        </div>
                    </div>
                </div>

                <!-- Journal Entries Table -->
                <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 overflow-hidden">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-zinc-50 dark:bg-zinc-800/80 font-black uppercase tracking-wider text-[10px] text-zinc-400 border-b border-zinc-200 dark:border-zinc-800">
                            <tr>
                                <th class="px-4 py-3">Akun COA</th>
                                <th class="px-4 py-3">Keterangan Jurnal</th>
                                <th class="px-4 py-3 text-right">Debit</th>
                                <th class="px-4 py-3 text-right">Kredit</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                            @php
                                $totalDebit = 0;
                                $totalCredit = 0;
                            @endphp
                            @foreach ($selectedTransaction->journalEntries as $entry)
                                @php
                                    if ($entry->type === 'DEBIT') $totalDebit += $entry->amount;
                                    if ($entry->type === 'CREDIT') $totalCredit += $entry->amount;
                                @endphp
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/40">
                                    <td class="px-4 py-3">
                                        <div class="font-mono font-bold text-blue-600 dark:text-blue-400">{{ $entry->account->code ?? '-' }}</div>
                                        <div class="font-black text-zinc-800 dark:text-zinc-200 uppercase text-[11px]">{{ $entry->account->name ?? '-' }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        {{ $entry->description }}
                                    </td>
                                    <td class="px-4 py-3 text-right font-mono font-bold {{ $entry->type === 'DEBIT' ? 'text-zinc-900 dark:text-zinc-100' : 'text-zinc-300 dark:text-zinc-700' }}">
                                        {{ $entry->type === 'DEBIT' ? 'Rp ' . number_format($entry->amount, 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-right font-mono font-bold {{ $entry->type === 'CREDIT' ? 'text-zinc-900 dark:text-zinc-100' : 'text-zinc-300 dark:text-zinc-700' }}">
                                        {{ $entry->type === 'CREDIT' ? 'Rp ' . number_format($entry->amount, 0, ',', '.') : '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-zinc-50 dark:bg-zinc-800/60 font-black font-mono text-xs border-t border-zinc-200 dark:border-zinc-800">
                            <tr>
                                <td colspan="2" class="px-4 py-3 text-right uppercase tracking-wider text-[10px] text-zinc-500 font-sans">
                                    Total Seimbang:
                                </td>
                                <td class="px-4 py-3 text-right text-emerald-600 dark:text-emerald-400">
                                    Rp {{ number_format($totalDebit, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right text-emerald-600 dark:text-emerald-400">
                                    Rp {{ number_format($totalCredit, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Modal Footer -->
                <div class="flex justify-end gap-2 pt-2">
                    <flux:button wire:click="closeDetailModal" variant="ghost">Tutup</flux:button>
                </div>
            </div>
        @endif
    </flux:modal>
</div>