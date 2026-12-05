<div class="space-y-6 animate-in fade-in duration-500" x-on:open-print-window.window="window.open($event.detail.url, '_blank', 'width=450,height=600')">
    @php $serviceOrder = $serviceOrder ?? $order ?? null; @endphp
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <flux:button href="{{ route('bengkel.service-orders') }}" icon="arrow-left" variant="ghost" size="sm" wire:navigate.hover>Kembali</flux:button>
            <flux:heading size="xl" class="font-black uppercase tracking-tighter">Detail Order Servis</flux:heading>
        </div>
        <div class="flex gap-2">
            @if(($serviceOrder->payment_status ?? null) === 'PAID' || $serviceOrder->status === 'DELIVERED')
            <flux:button wire:click="printReceipt" icon="printer" variant="primary">Cetak Struk</flux:button>
            @endif
            @if($serviceOrder->status === 'PENDING')
            <flux:button wire:click="updateStatus('WAITING_PARTS')" icon="play" variant="primary">Mulai Dikerjakan</flux:button>
            @endif
            @if($serviceOrder->status === 'WAITING_PARTS')
            <flux:button wire:click="updateStatus('IN_PROGRESS')" icon="play" variant="primary">Mulai Dikerjakan</flux:button>
            @endif
            @if($serviceOrder->status === 'IN_PROGRESS')
            <flux:button wire:click="updateStatus('COMPLETED')" icon="check" variant="primary">Selesai Dikerjakan</flux:button>
            @endif
            @if($serviceOrder->status === 'COMPLETED' and $serviceOrder->payment_status === 'UNPAID')
            <flux:button wire:click="$set('showPaymentModal', true)" icon="currency-dollar" variant="primary">Bayar</flux:button>
            @endif
            @if($serviceOrder->status === 'COMPLETED' and $serviceOrder->payment_status === 'PAID')
            <flux:button wire:click="updateStatus('DELIVERED')" icon="check" variant="primary">Sudah diambil</flux:button>
            @endif
            @if($serviceOrder->status === 'DELIVERED')
            <flux:button href="{{ route('bengkel.service-orders') }}" icon="arrow-left" variant="ghost">Order Selesai</flux:button>
            @endif
        </div>
    </div>

    @if (session('success'))
        <div class="p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 rounded-2xl">
            <p class="text-sm font-bold text-green-600">{{ session('success') }}</p>
        </div>
    @endif

    @if (session('error'))
        <div class="p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 rounded-2xl">
            <p class="text-sm font-bold text-red-600">{{ session('error') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <!-- HEADER DETAIL -->
            <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200 dark:border-zinc-800 p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-bold">{{ $serviceOrder->invoice_code }}</h3>
                        <p class="text-zinc-500 text-sm">{{ $serviceOrder->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    @php
                        $statusColors = [
                            'PENDING' => 'bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400',
                            'IN_PROGRESS' => 'bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400',
                            'WAITING_PARTS' => 'bg-orange-100 text-orange-600 dark:bg-orange-900/30 dark:text-orange-400',
                            'COMPLETED' => 'bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400',
                            'DELIVERED' => 'bg-emerald-100 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400',
                        ];
                    @endphp
                    <span class="inline-flex px-3 py-1 rounded-full text-sm font-bold {{ $statusColors[$serviceOrder->status] ?? $statusColors['PENDING'] }}">
                        {{ ucfirst(str_replace('_', ' ', strtolower($serviceOrder->status))) }}
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-zinc-400">Pelanggan</p>
                        <p class="font-bold">{{ $serviceOrder->customer->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-zinc-400">Telepon</p>
                        <p class="font-bold">{{ $serviceOrder->customer->phone ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-zinc-400">Kendaraan</p>
                        <p class="font-bold">{{ $serviceOrder->vehicle->plate_number ?? '-' }} - {{ $serviceOrder->vehicle->brand ?? '' }} {{ $serviceOrder->vehicle->type ?? '' }}</p>
                    </div>
                    <div>
                        <p class="text-zinc-400">Teknisi Utama</p>
                        <p class="font-bold">{{ $serviceOrder->technician->name ?? '-' }}</p>
                    </div>
                </div>

                @if($serviceOrder->complaint)
                <div class="mt-4 pt-4 border-t border-zinc-200 dark:border-zinc-700">
                    <p class="text-zinc-400 text-sm">Keluhan</p>
                    <p class="mt-1 font-medium text-zinc-800 dark:text-zinc-200">{{ $serviceOrder->complaint }}</p>
                </div>
                @endif

                @if($serviceOrder->notes)
                <div class="mt-4 pt-4 border-t border-zinc-200 dark:border-zinc-700">
                    <p class="text-zinc-400 text-sm">Catatan</p>
                    <p class="mt-1 text-zinc-600 dark:text-zinc-400">{{ $serviceOrder->notes }}</p>
                </div>
                @endif
            </div>

            <!-- DETAIL ITEM ONDERDIL DAN JASA -->
            <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200 dark:border-zinc-800 p-6 space-y-6">
                <div class="flex items-center justify-between">
                    <flux:heading size="lg" class="font-bold">Item Onderdil & Jasa Service</flux:heading>
                    @if(in_array($serviceOrder->status, ['PENDING', 'WAITING_PARTS', 'IN_PROGRESS']))
                    <div class="flex gap-2">
                        <flux:button type="button" wire:click="$set('showPartModal', true)" icon="plus" size="sm" variant="primary">Tambah Item</flux:button>
                        <flux:button type="button" wire:click="$set('showServiceModal', true)" icon="plus" size="sm" variant="primary">Tambah Jasa</flux:button>
                    </div>
                    @endif
                </div>

                <!-- SUB-BAGIAN ONDERDIL / PARTS -->
                <div class="space-y-3">
                    <h4 class="text-xs font-black uppercase tracking-wider text-zinc-400">1. Sparepart / Onderdil</h4>
                    @forelse($serviceOrder->items as $item)
                    <div class="flex items-center justify-between p-4 bg-zinc-50 dark:bg-zinc-800/50 rounded-2xl">
                        <div>
                            <p class="font-bold text-zinc-800 dark:text-zinc-200">{{ $item->item_name }}</p>
                            <p class="text-xs text-zinc-500">Rp {{ number_format($item->price, 0, ',', '.') }} x {{ $item->quantity }}</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <p class="font-bold text-zinc-900 dark:text-zinc-100">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</p>
                            @if(in_array($serviceOrder->status, ['PENDING', 'WAITING_PARTS', 'IN_PROGRESS']))
                            <flux:button wire:click="deleteItem({{ $item->id }})" icon="trash" size="xs" variant="ghost" class="text-red-500" />
                            @endif
                        </div>
                    </div>
                    @empty
                    <p class="text-sm text-zinc-400 py-2 italic">Belum ada sparepart / onderdil.</p>
                    @endforelse
                </div>

                <!-- SUB-BAGIAN JASA SERVICE -->
                <div class="space-y-3 pt-4 border-t border-zinc-100 dark:border-zinc-800">
                    <h4 class="text-xs font-black uppercase tracking-wider text-zinc-400">2. Jasa Service</h4>
                    @forelse($serviceOrder->services as $service)
                    <div class="flex items-center justify-between p-4 bg-blue-50/50 dark:bg-blue-900/10 rounded-2xl border border-blue-100/50 dark:border-blue-900/20">
                        <div>
                            <p class="font-bold text-blue-900 dark:text-blue-200">{{ $service->service_name }}</p>
                            <p class="text-xs text-zinc-500">Teknisi: {{ $service->technician->name ?? ($serviceOrder->technician->name ?? 'Utama') }}</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <p class="font-bold text-blue-600 dark:text-blue-400">Rp {{ number_format($service->cost, 0, ',', '.') }}</p>
                            @if(in_array($serviceOrder->status, ['PENDING', 'WAITING_PARTS', 'IN_PROGRESS']))
                            <flux:button wire:click="deleteService({{ $service->id }})" icon="trash" size="xs" variant="ghost" class="text-red-500" />
                            @endif
                        </div>
                    </div>
                    @empty
                    <p class="text-sm text-zinc-400 py-2 italic">Belum ada jasa service.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- SIDEBAR RINGKASAN & PEMBAYARAN -->
        <div class="space-y-6">
            <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200 dark:border-zinc-800 p-6 space-y-4">
                <flux:heading size="lg" class="font-bold">Ringkasan Biaya</flux:heading>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-zinc-500">Total Onderdil</span>
                        <span class="font-bold">Rp {{ number_format($serviceOrder->parts_cost ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-zinc-500">Total Jasa</span>
                        <span class="font-bold">Rp {{ number_format($serviceOrder->service_cost ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-zinc-500">Diskon</span>
                        <span class="font-bold text-red-500">- Rp {{ number_format($serviceOrder->discount ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-lg pt-3 border-t border-zinc-200 dark:border-zinc-700">
                        <span class="font-bold">Total Akhir</span>
                        <span class="font-black text-emerald-600 dark:text-emerald-400">Rp {{ number_format($serviceOrder->final_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            @if($serviceOrder->status === 'DELIVERED' || ($serviceOrder->payment_status ?? null) === 'PAID')
            <div class="bg-emerald-50 dark:bg-emerald-900/20 rounded-3xl border border-emerald-200 dark:border-emerald-800 p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2 text-emerald-600">
                        <flux:icon name="check-circle" class="w-5 h-5" />
                        <span class="font-bold">Pembayaran Diterima</span>
                    </div>
                </div>
                <div class="text-sm space-y-1">
                    <div class="flex justify-between">
                        <span class="text-emerald-600">Metode</span>
                        <span class="font-bold">{{ $serviceOrder->payment_method ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-emerald-600">Status</span>
                        <span class="font-bold text-emerald-700">PAID</span>
                    </div>
                </div>
                <div class="pt-2">
                    <flux:button wire:click="printReceipt" icon="printer" variant="primary" class="w-full">
                        Cetak Struk Pembayaran
                    </flux:button>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- MODAL PEMBAYARAN -->
    <flux:modal wire:model.live="showPaymentModal">
        <form wire:submit="processPayment" class="space-y-4">
            <flux:heading size="lg">Proses Pembayaran Service</flux:heading>
            
            @if(!\App\Models\CashierShift::getActiveShift(auth()->id()))
                <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-amber-800 dark:text-amber-300 font-bold text-xs space-y-2">
                    <div class="flex items-center gap-2">
                        <flux:icon name="exclamation-triangle" class="w-5 h-5 text-amber-500 shrink-0" />
                        <span>Shift Kasir Belum Dibuka!</span>
                    </div>
                    <p class="text-[11px] font-normal text-zinc-600 dark:text-zinc-400">
                        Anda harus membuka shift kasir terlebih dahulu sebelum memproses transaksi pembayaran servis ini.
                    </p>
                    <a href="{{ route('store.cashier-shift') }}" class="inline-block px-3 py-1.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-[11px] uppercase tracking-wider">
                        Buka Kas Shift Now
                    </a>
                </div>
            @endif

            <div class="p-4 bg-zinc-50 dark:bg-zinc-800/50 rounded-2xl">
                <p class="text-zinc-500 text-sm">Total yang Harus Dibayar</p>
                <p class="text-2xl font-black text-emerald-600 dark:text-emerald-400">Rp {{ number_format($serviceOrder->final_amount, 0, ',', '.') }}</p>
            </div>
            <flux:select wire:model="paymentMethod" label="Metode Pembayaran" required>
                <flux:select.option value="CASH">Tunai (Kas)</flux:select.option>
                <flux:select.option value="TRANSFER">Transfer Bank</flux:select.option>
                <flux:select.option value="QRIS">QRIS / E-Wallet</flux:select.option>
                <flux:select.option value="DEBT">Piutang / Kasbon</flux:select.option>
            </flux:select>
            <flux:input wire:model="paymentNotes" label="Catatan Pembayaran (Opsional)" placeholder="Catatan transaksi..." />
            <div class="flex justify-end gap-2">
                <flux:button type="button" wire:click="$set('showPaymentModal', false)" variant="ghost">Batal</flux:button>
                <flux:button type="submit" variant="primary" :disabled="!@js(\App\Models\CashierShift::getActiveShift(auth()->id()))">
                    Konfirmasi Pembayaran
                </flux:button>
            </div>
        </form>
    </flux:modal>

    <!-- MODAL TAMBAH JASA -->
    <flux:modal wire:model.live="showServiceModal">
        <form wire:submit="addService" class="space-y-4">
            <flux:heading size="lg">Tambah Jasa Service</flux:heading>
            <flux:select wire:model="serviceTechnicianId" label="Teknisi Pelaksana">
                <flux:select.option value="">Pilih Teknisi (Default Teknisi Utama)</flux:select.option>
                @foreach($technicians as $tech)
                    <flux:select.option value="{{ $tech->id }}">{{ $tech->name }}</flux:select.option>
                @endforeach
            </flux:select>
            <flux:input wire:model="serviceName" label="Nama Jasa" placeholder="misal: Tune Up & Service Karburator" required />
            <flux:input wire:model="servicePrice" label="Biaya Jasa (Rp)" type="number" min="0" required />
            <flux:input wire:model="serviceDescription" label="Deskripsi (Opsional)" placeholder="Keterangan..." />
            <div class="flex justify-end gap-2">
                <flux:button type="button" wire:click="$set('showServiceModal', false)" variant="ghost">Batal</flux:button>
                <flux:button type="submit" variant="primary">Simpan Jasa</flux:button>
            </div>
        </form>
    </flux:modal>
    
    <!-- MODAL TAMBAH ITEM/PART -->
    <flux:modal wire:model.live="showPartModal">
        <form wire:submit="addPart" class="space-y-4">
            <flux:heading size="lg">Tambah Item / Sparepart</flux:heading>
            <flux:input wire:model.live.debounce.300ms="partSearch" placeholder="Cari item onderdil..." icon="magnifying-glass"/>
            @if(count($searchedParts) > 0)
            <div class="max-h-48 overflow-y-auto space-y-2">
                @foreach($searchedParts as $part)
                <button type="button" wire:click="selectPart({{ $part->id }})" class="w-full text-left p-3 bg-zinc-50 dark:bg-zinc-800/50 rounded-xl hover:bg-zinc-100 dark:hover:bg-zinc-800">
                    <p class="font-bold text-sm">{{ $part->name }}</p>
                    <p class="text-xs text-zinc-500">Rp {{ number_format($part->price_selling, 0, ',', '.') }} | Stok: {{ $part->stock_current }}</p>
                </button>
                @endforeach
            </div>
            @endif
            <div class="grid grid-cols-2 gap-4">
                <flux:input wire:model="selectedPartName" label="Item" readonly />
                <flux:input wire:model="selectedPartPrice" label="Harga (Rp)" readonly />
            </div>
            <div class="grid grid-cols-2 gap-4">
                <flux:input wire:model="partQuantity" label="Jumlah Qty" type="number" min="1" />
                <flux:input wire:model="partDiscount" label="Diskon (%)" type="number" min="0" max="100" />
            </div>
            <div class="flex justify-end gap-2">
                <flux:button type="button" wire:click="$set('showPartModal', false)" variant="ghost">Batal</flux:button>
                <flux:button type="submit" variant="primary">Simpan Item</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
