<div class="space-y-8 animate-in fade-in duration-500" wire:poll.15s>
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white dark:bg-zinc-900 p-8 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                Online Orders Queue
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Validasi dan proses pesanan masuk dari portal anggota secara real-time.
            </flux:subheading>
        </div>
    </div>

    <!-- Toolbar: Filter & Polling Indicator -->
    <div class="flex flex-col md:flex-row justify-between items-center gap-4">
        <!-- Filter Tabs -->
        <div class="flex p-1.5 bg-zinc-100 dark:bg-zinc-900 rounded-2xl w-full md:w-auto border border-zinc-200 dark:border-zinc-800 shadow-inner">
            <button wire:click="$set('filterStatus', 'PENDING')" 
                class="relative px-2 lg:px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-wide transition-all flex items-center gap-2 {{ $filterStatus === 'PENDING' ? 'bg-white dark:bg-zinc-800 shadow-sm text-blue-600 dark:text-blue-400 ring-1 ring-zinc-200 dark:ring-zinc-700' : 'text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300' }}">
                Antrian Baru
                @if($this->pendingCount > 0)
                    <span class="flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-2 w-2 rounded-full bg-red-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                    </span>
                @endif
            </button>
            <button wire:click="$set('filterStatus', 'PAID')" 
                class="px-2 lg:px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-wide transition-all {{ $filterStatus === 'PAID' ? 'bg-white dark:bg-zinc-800 shadow-sm text-emerald-600' : 'text-zinc-500' }}">
                Disetujui
            </button>
            <button wire:click="$set('filterStatus', 'CANCELLED')" 
                class="px-2 lg:px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-wide transition-all {{ $filterStatus === 'CANCELLED' ? 'bg-white dark:bg-zinc-800 shadow-sm text-red-600' : 'text-zinc-500' }}">
                Dibatalkan
            </button>
        </div>

        <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-zinc-400">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
            </span>
            Auto-refresh active
        </div>
    </div>

    @if($filterStatus === 'PENDING')
        <!-- TAMPILAN GRID CARD (KHUSUS PESANAN BARU) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($orders as $order)
                <div class="group bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-[2rem] p-6 flex flex-col shadow-sm hover:shadow-xl hover:border-blue-400/50 transition-all duration-300 relative overflow-hidden">
                    <!-- Status Indicator Top Right -->
                    <div class="absolute top-0 right-0 px-4 py-1.5 bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 text-[9px] font-black rounded-bl-2xl uppercase tracking-tighter border-l border-b border-blue-100 dark:border-blue-800">
                        PENDING
                    </div>
                    
                    <!-- Header Card: Member Info -->
                    <div class="mb-5">
                        <div class="font-black text-sm text-zinc-900 dark:text-zinc-100 truncate pr-12">{{ $order->member->user->name }}</div>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="text-[10px] font-mono text-zinc-400 font-bold tracking-tighter uppercase">{{ $order->invoice_code }}</span>
                            <span class="text-zinc-200 dark:text-zinc-700 text-[10px]">|</span>
                            <span class="text-[10px] font-bold text-blue-600 dark:text-blue-400">{{ $order->created_at->diffForHumans(null, true, true) }}</span>
                        </div>
                    </div>

                    <!-- Items List (Sleek Mini Table Style) -->
                    <div class="flex-1 mb-6 space-y-2">
                        <p class="text-[9px] font-black text-zinc-400 uppercase tracking-[0.2em] mb-3">Item Pesanan</p>
                        <div class="space-y-1.5 max-h-40 overflow-y-auto pr-1 custom-scrollbar">
                            @foreach($order->items as $item)
                                <div class="flex justify-between items-center bg-zinc-50 dark:bg-zinc-800/50 p-2.5 rounded-xl border border-zinc-100 dark:border-zinc-800">
                                    <span class="text-xs font-bold text-zinc-700 dark:text-zinc-300 truncate w-32">{{ $item->item_name }}</span>
                                    <span class="text-[10px] font-black px-1.5 py-0.5 bg-white dark:bg-zinc-700 rounded shadow-sm border border-zinc-100 dark:border-zinc-600 text-zinc-900 dark:text-zinc-100">
                                        {{ $item->quantity }}x
                                    </span>
                                </div>
                            @endforeach
                        </div>
                        
                        @if($order->notes)
                            <div class="mt-4 p-3 bg-amber-50 dark:bg-amber-900/10 rounded-xl border border-amber-100 dark:border-amber-900/20 flex gap-2">
                                <flux:icon name="chat-bubble-bottom-center-text" class="w-3.5 h-3.5 text-amber-600 shrink-0" />
                                <p class="text-[10px] text-amber-800 dark:text-amber-500 leading-tight line-clamp-2">
                                    {{ str_replace(['[ONLINE QRIS] ', '[ONLINE ORDER] '], '', $order->notes) }}
                                </p>
                            </div>
                        @endif
                    </div>

                    <!-- Footer Card: Pricing & Action -->
                    <div class="mt-auto pt-5 border-t border-dashed border-zinc-200 dark:border-zinc-800">
                        <div class="flex justify-between items-center mb-5">
                            <span class="text-[10px] font-black text-zinc-400 uppercase tracking-widest">Total Belanja</span>
                            <span class="font-black text-xl text-zinc-900 dark:text-zinc-100 font-mono tracking-tighter">
                                Rp {{ number_format($order->final_amount, 0, ',', '.') }}
                            </span>
                        </div>
                        
                        <flux:button wire:click="showDetails({{ $order->id }})" class="w-full h-11 font-black uppercase text-xs rounded-2xl shadow-lg shadow-blue-500/10 group-hover:scale-[1.02] transition-all" variant="primary" icon="magnifying-glass">
                            Periksa Pesanan
                        </flux:button>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-32 flex flex-col items-center justify-center text-center bg-white dark:bg-zinc-900 rounded-[2.5rem] border-2 border-dashed border-zinc-200 dark:border-zinc-800">
                    <div class="w-20 h-20 bg-zinc-50 dark:bg-zinc-800 rounded-full flex items-center justify-center mb-6">
                        <flux:icon name="check-circle" class="w-10 h-10 text-zinc-300 dark:text-zinc-600" variant="solid" />
                    </div>
                    <h3 class="text-lg font-bold text-zinc-900 dark:text-zinc-100 uppercase tracking-tight">Antrian Bersih</h3>
                    <p class="text-zinc-500 text-sm mt-1">Tidak ada pesanan baru yang perlu divalidasi saat ini.</p>
                </div>
            @endforelse
        </div>
    @else
        <!-- TAMPILAN TABEL (UNTUK RIWAYAT PAID/CANCELLED) -->
        <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-zinc-100 dark:border-zinc-800">
                <div class="w-full md:w-96">
                    <flux:input wire:model.live.debounce.500ms="search" placeholder="Cari Kode TRX atau nama anggota..." icon="magnifying-glass" />
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] uppercase font-black text-zinc-400 tracking-widest border-b">
                        <tr>
                            <th class="px-6 py-4">Ref / Anggota</th>
                            <th class="px-6 py-4">Item Pesanan</th>
                            <th class="px-6 py-4 text-right">Total Tagihan</th>
                            <th class="px-6 py-4 text-center">Metode</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @forelse($orders as $order)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="font-black text-zinc-900 dark:text-zinc-100 group-hover:text-blue-600 transition-colors">{{ $order->member->user->name }}</div>
                                    <div class="text-[10px] font-mono text-zinc-400 mt-0.5">{{ $order->invoice_code }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-[11px] text-zinc-500 dark:text-zinc-400 font-medium">
                                        {{ $order->items->count() }} item: 
                                        @foreach($order->items->take(2) as $item)
                                            {{ $item->item_name }}{{ !$loop->last ? ',' : '' }}
                                        @endforeach
                                        {{ $order->items->count() > 2 ? '...' : '' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="font-mono font-black text-zinc-900 dark:text-zinc-100">
                                        Rp {{ number_format($order->final_amount, 0, ',', '.') }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-2.5 py-1 text-[9px] font-black rounded-full uppercase border border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800 text-zinc-500">
                                        {{ $order->payment_method }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <flux:button wire:click="showDetails({{ $order->id }})" size="xs" variant="ghost" icon="magnifying-glass" class="font-bold">
                                        Detail
                                    </flux:button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-20 text-center text-zinc-400">
                                    <flux:icon name="magnifying-glass" class="mx-auto w-12 h-12 mb-3 opacity-20" />
                                    Tidak ada data riwayat transaksi untuk kategori ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="mt-4">{{ $orders->links() }}</div>

    <!-- MODAL DETAIL & PERSETUJUAN (UX ENHANCED) -->
    <flux:modal wire:model="showDetailModal" class="w-full max-w-2xl mx-auto p-0 md:p-4">
        @if($selectedOrder)
            <div class="space-y-8 p-4 md:p-2">
                <div class="flex justify-between items-start">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-blue-600 shadow-inner border border-blue-100 dark:border-blue-800">
                             <flux:icon name="shopping-bag" class="w-8 h-8" />
                        </div>
                        <div>
                            <flux:heading size="xl" class="font-black uppercase tracking-tight leading-tight">Review Order</flux:heading>
                            <flux:subheading class="font-mono text-[10px] uppercase tracking-widest text-zinc-400 mt-0.5">{{ $selectedOrder->invoice_code }} • {{ $selectedOrder->created_at->translatedFormat('d M Y H:i') }}</flux:subheading>
                        </div>
                    </div>
                    <span class="px-4 py-1 bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 text-[10px] font-black rounded-full uppercase border border-blue-100 dark:border-blue-900/30 shadow-sm">{{ $selectedOrder->status }}</span>
                </div>

                <!-- Section: Info Subjek & Metode (Responsive Grid) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-5 bg-zinc-50 dark:bg-zinc-800 rounded-3xl border border-zinc-100 dark:border-zinc-700">
                        <div class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-2 px-1">Subjek Pemesan</div>
                        <div class="font-black text-zinc-900 dark:text-zinc-100 text-base uppercase leading-tight">{{ $selectedOrder->member->user->name }}</div>
                        <div class="text-[10px] font-mono text-zinc-500 mt-1 uppercase">{{ $selectedOrder->member->nip_nik }} • {{ $selectedOrder->member->department }}</div>
                    </div>
                    <div class="p-5 bg-zinc-50 dark:bg-zinc-800 rounded-3xl border border-zinc-100 dark:border-zinc-700 flex flex-col justify-between">
                        <div>
                            <div class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1 px-1">Metode Pembayaran</div>
                            <div class="font-black text-blue-600 dark:text-blue-400 uppercase tracking-tighter text-base">{{ $selectedOrder->payment_method }}</div>
                        </div>
                        <div class="text-[10px] text-zinc-500 mt-2 leading-tight">
                            "{{ str_replace(['[ONLINE ORDER] ', '[ONLINE QRIS] '], '', $selectedOrder->notes) ?: 'Tanpa catatan tambahan.' }}"
                        </div>
                    </div>
                </div>

                <!-- Section: Daftar Belanja -->
                <div class="space-y-4">
                    <flux:heading size="sm" class="font-black uppercase tracking-widest text-zinc-400 flex items-center gap-2">
                        <flux:icon name="list-bullet" variant="mini" /> Rincian Keranjang Belanja
                    </flux:heading>
                    <div class="border border-zinc-100 dark:border-zinc-800 rounded-[1.8rem] overflow-hidden shadow-sm">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs border-collapse">
                                <thead class="bg-zinc-50 dark:bg-zinc-800">
                                    <tr>
                                        <th class="px-5 py-3 font-black uppercase text-[9px] text-zinc-400 tracking-widest">Barang</th>
                                        <th class="px-5 py-3 text-center font-black uppercase text-[9px] text-zinc-400">Qty</th>
                                        <th class="px-5 py-3 text-right font-black uppercase text-[9px] text-zinc-400">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-zinc-50 dark:divide-zinc-800 bg-white dark:bg-zinc-900">
                                    @foreach($selectedOrder->items as $item)
                                        <tr class="group">
                                            <td class="px-5 py-4">
                                                <div class="font-bold text-zinc-800 dark:text-zinc-200 uppercase tracking-tight">{{ $item->item_name }}</div>
                                                <div class="text-[9px] text-zinc-400 font-mono">@Rp{{ number_format($item->price, 0) }}</div>
                                            </td>
                                            <td class="px-5 py-4 text-center font-mono font-black text-zinc-900 dark:text-zinc-100">
                                                {{ $item->quantity }}
                                            </td>
                                            <td class="px-5 py-4 text-right font-mono font-black text-zinc-900 dark:text-zinc-100">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-zinc-900 text-white dark:bg-black">
                                    <tr>
                                        <td colspan="2" class="px-5 py-5 text-right uppercase tracking-[0.2em] text-[10px] opacity-70 font-black leading-none">Net Total Bill</td>
                                        <td class="px-5 py-5 text-right font-mono text-xl font-black text-blue-400 tracking-tighter leading-none">
                                            Rp {{ number_format($selectedOrder->final_amount, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Footer Action Section (Responsive Buttons) -->
                <div class="pt-6 border-t border-dashed border-zinc-200 dark:border-zinc-800">
                    @if($selectedOrder->status === 'PENDING')
                        <div class="flex flex-col sm:flex-row gap-3">
                            <flux:button 
                                wire:click="cancelOrder" 
                                wire:confirm="PERINGATAN: Menolak pesanan akan membuat Jurnal Pembalik otomatis di pembukuan. Lanjutkan?"
                                variant="ghost" 
                                class="flex-1 font-black uppercase text-xs py-2 rounded-2xl text-red-600 hover:bg-red-50 dark:hover:bg-red-950/20" 
                                icon="x-mark">
                                Tolak Pesanan
                            </flux:button>
                            <flux:button 
                                wire:click="approveOrder" 
                                variant="primary" 
                                class="flex-[2] font-black uppercase text-sm py-2 rounded-2xl dark:text-blue-100 bg-blue-600 hover:bg-blue-700 shadow-xl shadow-blue-500/20 border-none transition-all" 
                                icon="check-badge">
                                Setujui & Kirim
                            </flux:button>
                        </div>
                    @elseif($selectedOrder->status === 'PAID')
                        <div class="flex flex-col gap-4">
                            <div class="p-5 bg-emerald-50 dark:bg-emerald-900/10 rounded-2xl border border-emerald-100 dark:border-emerald-800 text-center flex items-center justify-center gap-3">
                                <flux:icon name="check-circle" variant="solid" class="w-6 h-6 text-emerald-500" />
                                <span class="text-xs font-black text-emerald-700 dark:text-emerald-400 uppercase tracking-[0.2em] leading-tight">Order Fulfilled & Inventory Deducted</span>
                            </div>
                            <flux:button 
                                wire:click="cancelOrder" 
                                wire:confirm="PERINGATAN KRITIS: Transaksi ini sudah lunas & stok sudah terpotong. Membatalkan akan mengembalikan stok fisik dan membalikkan arus kas di Buku Besar. Lanjutkan?"
                                variant="danger" 
                                class="w-full font-black uppercase text-xs py-2 rounded-2xl border-none shadow-lg shadow-red-500/10" 
                                icon="arrow-path">
                                Batalkan & Balik Jurnal
                            </flux:button>
                        </div>
                    @else
                        <flux:button wire:click="$set('showDetailModal', false)" variant="ghost" class="w-full h-14 font-black rounded-2xl uppercase text-xs tracking-widest border border-zinc-100 dark:border-zinc-800">Tutup Rincian</flux:button>
                    @endif
                </div>
            </div>
        @endif
    </flux:modal>
</div>