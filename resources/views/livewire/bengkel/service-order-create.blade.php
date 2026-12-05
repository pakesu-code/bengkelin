@php
    $customers = $customers ?? collect();
    $vehicles = $vehicles ?? collect();
    $technicians = $technicians ?? collect();
    $items = $items ?? [];
    $services = $services ?? [];
    $subtotal = $subtotal ?? 0;
    $discountAmount = $discountAmount ?? 0;
    $total = $total ?? 0;
    $discount = $discount ?? 0;
    $searchedParts = $searchedParts ?? [];
    $showPartModal = $showPartModal ?? false;
    $showServiceModal = $showServiceModal ?? false;
@endphp
<div class="space-y-6 animate-in fade-in duration-500">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <flux:button href="{{ route('bengkel.service-orders') }}" icon="arrow-left" variant="ghost" size="sm" wire:navigate.hover>Kembali</flux:button>
            <flux:heading size="xl" class="font-black uppercase tracking-tighter">Buat Order Servis</flux:heading>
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

    <form wire:submit="save" class="space-y-6">
        <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200 dark:border-zinc-800 p-6 space-y-4">
            <flux:heading size="lg" class="font-bold">Informasi Order</flux:heading>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <flux:select wire:model.live="customerId" label="Pelanggan" required>
                    <flux:select.option value="">Pilih Pelanggan</flux:select.option>
                    @foreach($customers as $customer)
                        <flux:select.option value="{{ $customer->id }}">{{ $customer->name }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:select wire:model.live="vehicleId" label="Kendaraan" required>
                    <flux:select.option value="">Pilih Kendaraan</flux:select.option>
                    @foreach($vehicles as $vehicle)
                        <flux:select.option value="{{ $vehicle->id }}">{{ $vehicle->plate_number }} - {{ $vehicle->brand }} {{ $vehicle->type }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:select wire:model="technicianId" label="Teknisi">
                    <flux:select.option value="">Pilih Teknisi</flux:select.option>
                    @foreach($technicians as $technician)
                        <flux:select.option value="{{ $technician->id }}">{{ $technician->name }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:input wire:model="estimated_completion" label="Estimasi Selesai" type="datetime-local" />
            </div>

            <flux:textarea wire:model="complaint" label="Keluhan Pelanggan" placeholder="Deskripsikan keluhan pelanggan..." />
            <flux:textarea wire:model="notes" label="Catatan" placeholder="Catatan tambahan..." />
        </div>

        <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200 dark:border-zinc-800 p-6 space-y-6">
            <div class="flex items-center justify-between">
                <flux:heading size="lg" class="font-bold">Item & Jasa</flux:heading>
                <div class="flex gap-2">
                    <flux:button type="button" wire:click="$set('showPartModal', true)" icon="plus" size="sm" variant="primary">Tambah Item</flux:button>
                    <flux:button type="button" wire:click="$set('showServiceModal', true)" icon="plus" size="sm" variant="primary">Tambah Jasa</flux:button>
                </div>
            </div>

            <!-- TABEL ITEM ONDERDIL -->
            <div class="space-y-3">
                <h4 class="text-xs font-black uppercase tracking-wider text-zinc-400">Daftar Item / Sparepart</h4>
                @forelse($items as $index => $item)
                <div class="flex items-center gap-4 p-4 bg-zinc-50 dark:bg-zinc-800/50 rounded-2xl">
                    <div class="flex-1">
                        <p class="font-bold text-zinc-800 dark:text-zinc-200">{{ $item['name'] ?? $item['item_name'] ?? 'Item' }}</p>
                        <p class="text-xs text-zinc-500">Rp {{ number_format($item['price'] ?? 0, 0, ',', '.') }} x {{ $item['quantity'] ?? 1 }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-zinc-900 dark:text-zinc-100">Rp {{ number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 1), 0, ',', '.') }}</p>
                    </div>
                    <flux:button type="button" wire:click="removeItem({{ $index }})" icon="trash" size="xs" variant="ghost" class="text-red-500" />
                </div>
                @empty
                <p class="text-sm text-zinc-400 py-2 italic">Belum ada item/sparepart ditambahkan.</p>
                @endforelse
            </div>

            <!-- TABEL JASA SERVICE -->
            <div class="space-y-3 pt-4 border-t border-zinc-100 dark:border-zinc-800">
                <h4 class="text-xs font-black uppercase tracking-wider text-zinc-400">Daftar Jasa Service</h4>
                @forelse($services as $index => $svc)
                <div class="flex items-center gap-4 p-4 bg-blue-50/50 dark:bg-blue-900/10 rounded-2xl border border-blue-100/50 dark:border-blue-900/20">
                    <div class="flex-1">
                        <p class="font-bold text-blue-900 dark:text-blue-200">{{ $svc['service_name'] ?? 'Jasa' }}</p>
                        @if(!empty($svc['description']))
                        <p class="text-xs text-zinc-500">{{ $svc['description'] }}</p>
                        @endif
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-blue-600 dark:text-blue-400">Rp {{ number_format($svc['cost'] ?? 0, 0, ',', '.') }}</p>
                    </div>
                    <flux:button type="button" wire:click="removeService({{ $index }})" icon="trash" size="xs" variant="ghost" class="text-red-500" />
                </div>
                @empty
                <p class="text-sm text-zinc-400 py-2 italic">Belum ada jasa service ditambahkan.</p>
                @endforelse
            </div>

            @if(count($items) > 0 || count($services) > 0)
            <div class="border-t border-zinc-200 dark:border-zinc-700 pt-4 space-y-2">
                <div class="flex justify-between items-center text-sm">
                    <span class="text-zinc-500">Subtotal Item (Parts)</span>
                    <span class="font-bold">Rp {{ number_format($partsTotal ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-zinc-500">Subtotal Jasa</span>
                    <span class="font-bold">Rp {{ number_format($servicesTotal ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-zinc-500">Diskon ({{ $discount }}%)</span>
                    <span class="font-bold text-red-500">- Rp {{ number_format($discountAmount, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center text-lg mt-2 pt-2 border-t border-zinc-200 dark:border-zinc-700">
                    <span class="font-bold">Total Final</span>
                    <span class="font-black text-emerald-600 dark:text-emerald-400">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>
            @endif
        </div>

        <div class="flex justify-end gap-3">
            <flux:button href="{{ route('bengkel.service-orders') }}" variant="ghost" wire:navigate.hover>Batal</flux:button>
            <flux:button type="submit" variant="primary" class="h-12 px-6 text-base">Simpan Order</flux:button>
        </div>
    </form>

    <flux:modal wire:model.live="showPartModal">
        <form wire:submit="addPart" class="space-y-4">
            <flux:heading size="lg">Tambah Item/Part</flux:heading>
            <flux:input wire:model.live.debounce.300ms="partSearch" placeholder="Cari item..." icon="magnifying-glass" />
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

    <flux:modal wire:model.live="showServiceModal">
        <form wire:submit="addService" class="space-y-4">
            <flux:heading size="lg">Tambah Jasa</flux:heading>
            <flux:input wire:model="serviceName" label="Nama Jasa" placeholder="misal: Ganti Oli & Tune Up" required />
            <flux:input wire:model="serviceDescription" label="Deskripsi" placeholder="Keterangan pekerjaan..." />
            <flux:input wire:model="servicePrice" label="Harga (Biaya Jasa)" type="number" required />
            <div class="flex justify-end gap-2">
                <flux:button type="button" wire:click="$set('showServiceModal', false)" variant="ghost">Batal</flux:button>
                <flux:button type="submit" variant="primary">Tambah</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
