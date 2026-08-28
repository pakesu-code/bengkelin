<div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header Page -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                Manajemen Kasbon Anggota
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Pantau daftar piutang anggota dari transaksi unit toko dan kantin.
            </flux:subheading>
        </div>
        <div class="relative z-10 flex items-center gap-2">
            <span class="px-4 py-1 bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 text-[10px] font-black rounded-full uppercase border border-red-100 dark:border-red-900/30 shadow-sm">
                Pelacakan Piutang Aktif
            </span>
        </div>
    </div>

    <!-- Toolbar: Search -->
    <div class="flex flex-col md:flex-row gap-4 items-center">
        <div class="w-full md:w-96">
            <flux:input 
                wire:model.live.debounce.500ms="searchCustomer" 
                placeholder="Cari nama pelanggan atau nomor invoice..." 
                icon="magnifying-glass" 
                class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm"
            />
        </div>
        <flux:spacer />
        <div class="text-[10px] font-black uppercase tracking-widest text-zinc-400">
            Total Kasbon Terdata: {{ $debts->total() }} Transaksi
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] uppercase font-black text-zinc-500 tracking-widest border-b border-zinc-100 dark:border-zinc-800">
                    <tr>
                        <th class="px-6 py-5 text-zinc-400">Tanggal / Invoice</th>
                        <th class="px-6 py-5">Subjek Anggota</th>
                        <th class="px-6 py-5 text-right">Nilai Piutang</th>
                        <th class="px-6 py-5 text-center">Unit Asal</th>
                        <th class="px-6 py-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse($debts as $debt)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition group">
                            <td class="px-6 py-5">
                                <div class="font-mono font-black text-xs text-zinc-900 dark:text-zinc-100 group-hover:text-blue-600 transition-colors uppercase tracking-tighter">
                                    {{ $debt->invoice_code }}
                                </div>
                                <div class="text-[10px] text-zinc-400 mt-1 font-bold">{{ $debt->created_at->translatedFormat('d M Y') }}</div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center text-[10px] font-black text-zinc-400 shadow-inner group-hover:bg-white dark:group-hover:bg-zinc-700 transition-colors uppercase">
                                        {{ substr($debt->customer->name ?? '?', 0, 2) }}
                                    </div>
                                    @if($debt->customer)
                                        <div>
                                            <div class="font-bold text-zinc-900 dark:text-zinc-100">{{ $debt->customer->name }}</div>
                                            <div class="text-[10px] text-zinc-400 font-mono tracking-tighter uppercase">{{ $debt->customer->phone }}</div>
                                        </div>
                                    @else
                                        <span class="text-red-500 text-xs font-bold">Data Pelanggan Hilang</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-5 text-right">
                                <div class="font-mono font-black text-red-600 dark:text-red-400 text-base">
                                    Rp {{ number_format($debt->final_amount, 0, ',', '.') }}
                                </div>
                            </td>
                            <td class="px-6 py-5 text-center">
                                @if($debt->type == 'STORE_SALE') 
                                    <span class="px-2.5 py-1 text-[9px] font-black rounded-full uppercase border border-blue-100 bg-blue-50 text-blue-700 dark:bg-blue-900/20 dark:text-blue-400 dark:border-blue-900/30">Toko</span>
                                @else 
                                    <span class="px-2.5 py-1 text-[9px] font-black rounded-full uppercase border border-orange-100 bg-orange-50 text-orange-700 dark:bg-orange-900/20 dark:text-orange-400 dark:border-orange-900/30">Kantin</span>
                                @endif
                            </td>
                            <td class="px-6 py-5 text-center">
                                <flux:button 
                                    wire:click="openPaymentModal({{ $debt->id }})" 
                                    size="xs" 
                                    icon="banknotes" 
                                    variant="primary" 
                                    class="font-black uppercase text-[10px] h-9 px-4 rounded-xl shadow-lg shadow-blue-500/10"
                                >
                                    Lunasi
                                </flux:button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-24 text-center text-zinc-400">
                                <flux:icon name="magnifying-glass" class="mx-auto w-12 h-12 mb-3 opacity-20" />
                                <p class="font-medium uppercase tracking-widest text-xs">Tidak ada kasbon yang belum lunas</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $debts->links() }}
    </div>

    <!-- MODAL PELUNASAN (Premium Look) -->
    <flux:modal wire:model="showPaymentModal" class="w-full max-w-lg mx-auto p-0 md:p-4">
        @if($selectedTransaction)
            <div class="space-y-8 p-4 md:p-2">
                <div class="flex justify-between items-start">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-blue-600 shadow-inner border border-blue-100 dark:border-blue-800">
                             <flux:icon name="banknotes" class="w-8 h-8" />
                        </div>
                        <div>
                            <flux:heading size="xl" class="font-black uppercase tracking-tight leading-tight">Pelunasan Kasbon</flux:heading>
                            <flux:subheading class="font-mono text-[10px] uppercase tracking-widest text-zinc-400 mt-1">Verification Code: {{ $selectedTransaction->invoice_code }}</flux:subheading>
                        </div>
                    </div>
                </div>

                <!-- Debt Snapshot Card (Responsive) -->
                <div class="p-6 bg-zinc-900 rounded-[2rem] text-white flex flex-col gap-6 shadow-2xl relative overflow-hidden group">
                    <div class="absolute top-0 right-0 -mr-6 -mt-6 w-24 h-24 bg-white/5 rounded-full blur-xl group-hover:scale-110 transition-transform"></div>
                    
                    <div class="flex flex-col sm:flex-row justify-between items-start gap-4 relative z-10">
                        <div class="min-w-0 flex-1">
                            <div class="text-[9px] font-black uppercase tracking-[0.2em] text-zinc-500 mb-1">Subjek Pelanggan</div>
                            <div class="text-xl font-black truncate pr-4">{{ $selectedTransaction->customer->name }}</div>
                            <div class="text-[10px] font-mono text-zinc-500 mt-1 uppercase">{{ $selectedTransaction->customer->phone }}</div>
                        </div>
                        <div class="text-left sm:text-right shrink-0">
                            <div class="text-[9px] font-black uppercase tracking-[0.2em] text-zinc-500 mb-1">Asal Transaksi</div>
                            <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-black bg-white/10 border border-white/10 uppercase">
                                {{ $selectedTransaction->type === 'STORE_SALE' ? 'Toko Retail' : 'Unit Kantin' }}
                            </span>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-white/10 flex flex-col sm:flex-row justify-between items-center gap-4 relative z-10">
                        <span class="text-xs font-black uppercase tracking-widest text-zinc-400">Total Sisa Hutang:</span>
                        <span class="text-3xl font-black font-mono text-primary-400 tracking-tighter">
                            Rp {{ number_format($selectedTransaction->final_amount, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <div class="p-5 bg-blue-50 dark:bg-blue-900/10 rounded-3xl border border-blue-100 dark:border-blue-800 text-[11px] text-blue-800 dark:text-blue-400 leading-relaxed flex gap-4">
                    <flux:icon name="information-circle" class="w-6 h-6 shrink-0" variant="solid" />
                    <p>Konfirmasi pelunasan ini akan secara otomatis mencatat penerimaan kas dan memulihkan batas kredit (limit) anggota jika diberlakukan.</p>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <flux:button wire:click="$set('showPaymentModal', false)" variant="ghost" class="flex-1 font-bold py-2 rounded-2xl uppercase tracking-widest text-xs">Batal</flux:button>
                    <flux:button wire:click="processPayment" variant="primary" class="flex-[2] py-2 text-sm font-black uppercase tracking-widest shadow-xl shadow-blue-500/20 bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none transition-all rounded-2xl" icon="check-badge">
                        KONFIRMASI LUNAS
                    </flux:button>
                </div>
            </div>
        @endif
    </flux:modal>
</div>