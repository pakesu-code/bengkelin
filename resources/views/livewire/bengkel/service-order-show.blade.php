<div class="space-y-6 animate-in fade-in duration-500">
    @php $serviceOrder = $serviceOrder ?? $order ?? null; @endphp
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <flux:button href="{{ route('bengkel.service-orders') }}" icon="arrow-left" variant="ghost" size="sm" wire:navigate.hover>Kembali</flux:button>
            <flux:heading size="xl" class="font-black uppercase tracking-tighter">Detail Order Servis</flux:heading>
        </div>
        <div class="flex gap-2">
            @if($serviceOrder->status === 'PENDING')
            <flux:button wire:click="updateStatus('IN_PROGRESS')" icon="play" variant="primary">Mulai Dikerjakan</flux:button>
            @endif
            @if($serviceOrder->status === 'IN_PROGRESS')
            <flux:button wire:click="updateStatus('COMPLETED')" icon="check" variant="primary">Selesai Dikerjakan</flux:button>
            @endif
            @if($serviceOrder->status === 'COMPLETED')
            <flux:button wire:click="$set('showPaymentModal', true)" icon="currency-dollar" variant="primary">Bayar</flux:button>
            @endif
        </div>
    </div>

    @if (session('success'))
        <div class="p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 rounded-2xl">
            <p class="text-sm font-bold text-green-600">{{ session('success') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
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
                        <p class="text-zinc-400">Teknisi</p>
                        <p class="font-bold">{{ $serviceOrder->technician->name ?? '-' }}</p>
                    </div>
                </div>

                @if($serviceOrder->complaint)
                <div class="mt-4 pt-4 border-t border-zinc-200 dark:border-zinc-700">
                    <p class="text-zinc-400 text-sm">Keluhan</p>
                    <p class="mt-1">{{ $serviceOrder->complaint }}</p>
                </div>
                @endif

                @if($serviceOrder->notes)
                <div class="mt-4 pt-4 border-t border-zinc-200 dark:border-zinc-700">
                    <p class="text-zinc-400 text-sm">Catatan</p>
                    <p class="mt-1">{{ $serviceOrder->notes }}</p>
                </div>
                @endif
            </div>

            <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200 dark:border-zinc-800 p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <flux:heading size="lg" class="font-bold">Item & Jasa</flux:heading>
                    @if(in_array($serviceOrder->status, ['PENDING', 'IN_PROGRESS']))
                    <flux:button wire:click="$set('showAddItemModal', true)" icon="plus" size="sm" variant="primary">Tambah</flux:button>
                    <flux:button type="button" wire:click="$set('showPartModal', true)" icon="plus" size="sm" variant="primary">Tambah Item</flux:button>
                    @endif
                </div>

                <div class="space-y-3">
                    @forelse($serviceOrder->items as $item)
                    <div class="flex items-center justify-between p-4 bg-zinc-50 dark:bg-zinc-800/50 rounded-2xl">
                        <div>
                            <p class="font-bold">{{ $item->item_name }}</p>
                            <p class="text-sm text-zinc-500">Rp {{ number_format($item->price, 0, ',', '.') }} x {{ $item->quantity }}</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <p class="font-bold">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</p>
                            @if(in_array($serviceOrder->status, ['PENDING', 'IN_PROGRESS']))
                            <flux:button wire:click="removeItem({{ $item->id }})" icon="trash" size="xs" variant="ghost" class="text-red-500" />
                            @endif
                        </div>
                    </div>
                    @empty
                    <p class="text-center text-zinc-400 py-8">Belum ada item atau jasa.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200 dark:border-zinc-800 p-6 space-y-4">
                <flux:heading size="lg" class="font-bold">Ringkasan</flux:heading>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-zinc-500">Subtotal</span>
                        <span class="font-bold">Rp {{ number_format(($serviceOrder->parts_cost ?? 0) + ($serviceOrder->service_cost ?? 0), 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-zinc-500">Diskon</span>
                        <span class="font-bold text-red-500">- Rp {{ number_format($serviceOrder->discount ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-lg pt-3 border-t border-zinc-200 dark:border-zinc-700">
                        <span class="font-bold">Total</span>
                        <span class="font-black">Rp {{ number_format($serviceOrder->final_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            @if($serviceOrder->status === 'DELIVERED' || ($serviceOrder->payment_status ?? null) === 'PAID')
            <div class="bg-emerald-50 dark:bg-emerald-900/20 rounded-3xl border border-emerald-200 dark:border-emerald-800 p-6 space-y-3">
                <div class="flex items-center gap-2 text-emerald-600">
                    <flux:icon name="check-circle" class="w-5 h-5" />
                    <span class="font-bold">Pembayaran Diterima</span>
                </div>
                <div class="text-sm space-y-1">
                    <div class="flex justify-between">
                        <span class="text-emerald-600">Metode</span>
                        <span class="font-bold">{{ $serviceOrder->payment_method ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-emerald-600">Tanggal</span>
                        <span class="font-bold">{{ $serviceOrder->paid_at?->format('d/m/Y H:i') ?? $serviceOrder->delivered_at?->format('d/m/Y H:i') ?? '-' }}</span>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <flux:modal wire:model.live="showPaymentModal">
        <form wire:submit="processPayment" class="space-y-4">
            <flux:heading size="lg">Pembayaran</flux:heading>
            <div class="p-4 bg-zinc-50 dark:bg-zinc-800/50 rounded-2xl">
                <p class="text-zinc-500 text-sm">Total yang harus dibayar</p>
                <p class="text-2xl font-black">Rp {{ number_format($serviceOrder->final_amount, 0, ',', '.') }}</p>
            </div>
            <flux:select wire:model="payment_method" label="Metode Pembayaran" required>
                <flux:select.option value="">Pilih Metode</flux:select.option>
                <flux:select.option value="cash">Tunai</flux:select.option>
                <flux:select.option value="transfer">Transfer Bank</flux:select.option>
                <flux:select.option value="ewallet">E-Wallet</flux:select.option>
                <flux:select.option value="credit_card">Kartu Kredit</flux:select.option>
            </flux:select>
            <flux:input wire:model="payment_amount" label="Jumlah Bayar" type="number" required />
            <flux:input wire:model="payment_notes" label="Catatan Pembayaran" />
            <div class="flex justify-end gap-2">
                <flux:button type="button" wire:click="$set('showPaymentModal', false)" variant="ghost">Batal</flux:button>
                <flux:button type="submit" variant="primary">Konfirmasi Pembayaran</flux:button>
            </div>
        </form>
    </flux:modal>

    <flux:modal wire:model.live="showAddItemModal">
        <form wire:submit="addItem" class="space-y-4">
            <flux:heading size="lg">Tambah Item/Jasa</flux:heading>
            <flux:input wire:model="itemName" label="Nama Item/Jasa" required />
            <flux:input wire:model="itemDescription" label="Deskripsi" />
            <flux:input wire:model="itemPrice" label="Harga" type="number" required />
            <flux:input wire:model="itemQuantity" label="Jumlah" type="number" min="1" required />
            <div class="flex justify-end gap-2">
                <flux:button type="button" wire:click="$set('showAddItemModal', false)" variant="ghost">Batal</flux:button>
                <flux:button type="submit" variant="primary">Tambah</flux:button>
            </div>
        </form>
    </flux:modal>

    <flux:modal wire:model.live="showServiceModal">
        <form wire:submit="addService" class="space-y-4">
            <flux:heading size="lg">Tambah Jasa</flux:heading>
            <flux:input wire:model="serviceName" label="Nama Jasa" required />
            <flux:input wire:model="serviceDescription" label="Deskripsi" />
            <flux:input wire:model="servicePrice" label="Harga" type="number" required />
            <div class="flex justify-end gap-2">
                <flux:button type="button" wire:click="$set('showServiceModal', false)" variant="ghost">Batal</flux:button>
                <flux:button type="submit" variant="primary">Tambah</flux:button>
            </div>
        </form>
    </flux:modal>
    
    <flux:modal wire:model.live="showPartModal">
        <form wire:submit="addPart" class="space-y-4">
            <flux:heading size="lg">Tambah Item/Part</flux:heading>
            <flux:input wire:model="partSearch" placeholder="Cari item..." icon="magnifying-glass" wire:change="searchParts" />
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
                <flux:input wire:model="selectedPartPrice" label="Harga" readonly />
            </div>
            <div class="grid grid-cols-2 gap-4">
                <flux:input wire:model="partQuantity" label="Jumlah" type="number" min="1" />
                <flux:input wire:model="partDiscount" label="Diskon (%)" type="number" min="0" max="100" />
            </div>
            <div class="flex justify-end gap-2">
                <flux:button type="button" wire:click="$set('showPartModal', false)" variant="ghost">Batal</flux:button>
                <flux:button type="submit" variant="primary">Tambah</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
