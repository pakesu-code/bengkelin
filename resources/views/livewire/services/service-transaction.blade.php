<div class="space-y-8 animate-in fade-in duration-500" x-on:open-print-window.window="window.open($event.detail.url, '_blank', 'width=450,height=600')">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                Service Transaction Entry
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Catat pemberian layanan jasa, hubungkan ke pelanggan, dan kelola bagi hasil petugas pelaksana secara otomatis.
            </flux:subheading>
        </div>
        <div class="relative z-10 flex items-center gap-2">
            <span class="px-4 py-1 bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 text-[10px] font-black rounded-full uppercase border border-blue-100 dark:border-blue-900/30 shadow-sm">
                Revenue Tracking Active
            </span>
        </div>
    </div>

    @if(!\App\Models\CashierShift::getActiveShift(auth()->id()))
        <div class="p-5 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-amber-800 dark:text-amber-300 font-bold text-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 shadow-sm">
            <div class="flex items-center gap-3">
                <flux:icon name="exclamation-triangle" class="w-6 h-6 text-amber-500 shrink-0" />
                <span>Perhatian: <strong>Shift Kasir belum dibuka</strong>. Anda tidak dapat menyimpan transaksi jasa sebelum membuka shift kasir.</span>
            </div>
            <a href="{{ route('store.cashier-shift') }}" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs uppercase tracking-wider shrink-0 shadow">
                Buka Kas Shift Sekarang
            </a>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- LEFT: Form Input (4 Columns) -->
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-[2rem] p-8 shadow-sm h-fit relative overflow-hidden group">
                <div class="absolute top-0 right-0 -mr-6 -mt-6 w-24 h-24 bg-blue-500/5 rounded-full blur-2xl group-hover:bg-blue-500/10 transition-all duration-700"></div>
                
                <div class="mb-8 border-b border-zinc-100 dark:border-zinc-800 pb-5 flex items-center gap-4 relative z-10">
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-blue-600 shadow-inner">
                        <flux:icon name="wrench-screwdriver" variant="mini" />
                    </div>
                    <div>
                        <flux:heading size="lg" class="font-black uppercase tracking-tight">Input Jasa Baru</flux:heading>
                        <p class="text-[10px] text-zinc-400 uppercase font-bold tracking-widest mt-0.5">Pendapatan & Komisi</p>
                    </div>
                </div>

                <form wire:submit.prevent="save" class="space-y-6 relative z-10">
                    <!-- Pilih Layanan (Perbaikan: Menggunakan komponen opsi milik Flux UI) -->
                    <flux:select wire:model.live="service_id" label="Jenis Layanan / Jasa">
                        <flux:select.option value="">-- Cari Layanan --</flux:select.option>
                        @foreach($services as $svc)
                            <flux:select.option value="{{ $svc->id }}">
                                {{ $svc->name }} - Rp {{ number_format($svc->price_selling,0,',','.') }}
                            </flux:select.option>
                        @endforeach
                    </flux:select>

                    <!-- Pilih Pelaksana (Perbaikan: Menggunakan komponen opsi milik Flux UI) -->
                    <flux:select wire:model="executor_id" label="Petugas Pelaksana">
                        <flux:select.option value="">-- Pilih Staf --</flux:select.option>
                        @foreach($executors as $user)
                            <flux:select.option value="{{ $user->id }}">{{ $user->name }}</flux:select.option>
                        @endforeach
                    </flux:select>

                    <!-- Pilih Pelanggan (Autocomplete) -->
                    <flux:select wire:model.live="customer_id" label="Pelanggan">
                    <flux:select.option value="">Pilih Pelanggan</flux:select.option>
                    @foreach($customers as $customer)
                        <flux:select.option value="{{ $customer->id }}">{{ $customer->name }}</flux:select.option>
                    @endforeach
                    </flux:select>
                    
                    <!-- Metode Pembayaran (Perbaikan: Menggunakan komponen opsi milik Flux UI) -->
                    <flux:select wire:model.live="payment_method" label="Metode Pembayaran">
                        <flux:select.option value="CASH">Tunai (Cash)</flux:select.option>
                        <flux:select.option value="QRIS">QRIS / Transfer Bank</flux:select.option>
                    </flux:select>
                    <flux:textarea wire:model="notes" label="Catatan Tambahan (Opsional)" rows="2" />

                    <div class="pt-4">
                        <flux:button type="submit" variant="primary" icon="check-badge">
                            Simpan Jurnal
                        </flux:button>
        
                    </div>
                </form>
            </div>
        </div>

        <!-- RIGHT: History Hari Ini (8 Columns) -->
        <div class="lg:col-span-8 space-y-6">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 px-2">
                <flux:heading size="lg" icon="clock" class="font-black uppercase tracking-tighter">Riwayat Hari Ini</flux:heading>
                <div class="flex items-center gap-3">
                    <span class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400">{{ now()->translatedFormat('l, d F Y') }}</span>
                    <div class="h-4 w-[1px] bg-zinc-200 dark:bg-zinc-800"></div>
                    <span class="text-[10px] font-black uppercase text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/20 px-3 py-1 rounded-full border border-blue-100 dark:border-blue-800 shadow-sm">Live Updates</span>
                </div>
            </div>
            
            <div class="grid grid-cols-1 gap-4">
                @forelse($history as $trx)
                    <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-[1.8rem] p-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 hover:shadow-xl hover:border-blue-400/50 transition-all duration-300 relative overflow-hidden group">
                        <!-- Decorative Accents -->
                        <div class="absolute top-0 right-0 -mr-6 -mt-6 w-20 h-20 bg-blue-500/5 rounded-full blur-xl group-hover:scale-125 transition-transform"></div>
                        
                        <div class="flex items-center gap-5 relative z-10 flex-1 min-w-0">
                            <div class="w-14 h-14 rounded-2xl bg-zinc-50 dark:bg-zinc-800 flex items-center justify-center text-blue-600 shadow-inner group-hover:bg-blue-600 group-hover:text-white transition-all duration-500">
                                 <flux:icon name="wrench-screwdriver" class="w-7 h-7" />
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <h4 class="font-black text-zinc-900 dark:text-zinc-100 uppercase tracking-tight truncate text-base leading-none">
                                        {{ $trx->items->first()->item_name ?? 'Layanan Jasa' }}
                                    </h4>
                                    <span class="px-2 py-0.5 text-[9px] font-black rounded-lg uppercase border border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800 text-zinc-400 tracking-tighter">
                                        {{ $trx->payment_method }}
                                    </span>
                                </div>
                                <div class="flex flex-wrap items-center gap-y-1 gap-x-3 text-[11px] text-zinc-500 dark:text-zinc-400 font-medium">
                                    <div class="flex items-center gap-1.5">
                                        <flux:icon name="user" variant="mini" class="w-3 h-3 text-zinc-300" />
                                        <span>Cust: <span class="text-zinc-900 dark:text-zinc-100 font-bold not-italic">{{ $trx->customer->user->name ?? 'Umum' }}</span></span>
                                    </div>
                                    <span class="text-zinc-200 dark:text-zinc-800">|</span>
                                    <div class="flex items-center gap-1.5">
                                        <flux:icon name="identification" variant="mini" class="w-3 h-3 text-zinc-300" />
                                        <span>Staf: <span class="text-zinc-700 dark:text-zinc-300 font-bold not-italic">{{ $trx->items->first()->executor->name ?? '-' }}</span></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex sm:flex-col items-center sm:items-end justify-between sm:justify-center gap-4 sm:gap-1.5 w-full sm:w-auto relative z-10 pt-4 sm:pt-0 border-t sm:border-t-0 border-zinc-100 dark:border-zinc-800">
                            <div class="text-right leading-none">
                                <p class="text-[9px] font-black text-zinc-400 uppercase tracking-widest mb-1">Total Tagihan</p>
                                <div class="font-black text-xl text-blue-600 dark:text-blue-400 font-mono tracking-tighter">
                                    Rp {{ number_format($trx->final_amount, 0, ',', '.') }}
                                </div>
                            </div>
                            <div class="text-right leading-none space-y-1">
                                <div class="inline-flex items-center gap-1 px-2 py-0.5 bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 rounded-lg border border-red-100 dark:border-red-900/30 text-[10px] font-black uppercase tracking-tighter">
                                    <flux:icon name="gift" variant="mini" class="w-2.5 h-2.5" />
                                    Komisi: Rp {{ number_format($trx->items->first()->commission_amount ?? 0, 0, ',', '.') }}
                                </div>
                                <div class="pt-1">
                                    <flux:button wire:click="printReceipt('{{ $trx->invoice_code }}')" icon="printer" variant="subtle" size="xs" class="font-bold rounded-lg text-[10px]">
                                        Cetak Struk
                                    </flux:button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-32 flex flex-col items-center justify-center text-center bg-white dark:bg-zinc-900 rounded-[2.5rem] border-2 border-dashed border-zinc-200 dark:border-zinc-800 animate-in zoom-in duration-500">
                        <div class="w-20 h-20 bg-zinc-50 dark:bg-zinc-800 rounded-full flex items-center justify-center mb-6 shadow-inner">
                            <flux:icon name="magnifying-glass" class="w-10 h-10 text-zinc-300 dark:text-zinc-700" />
                        </div>
                        <h3 class="text-lg font-bold text-zinc-900 dark:text-zinc-100 uppercase tracking-tight">Data Kosong</h3>
                        <p class="text-zinc-500 text-sm mt-1 max-w-xs">Belum ada transaksi layanan jasa yang dicatat hari ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('open-print-window', (event) => {
            // Membuka jendela print baru menggunakan URL dari komponen backend
            window.open(event.url, '_blank', 'width=800,height=600');
        });
    });
</script>