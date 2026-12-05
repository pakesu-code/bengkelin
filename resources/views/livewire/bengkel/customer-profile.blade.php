<div class="space-y-6 animate-in fade-in duration-500">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <flux:button href="{{ route('bengkel.customers') }}" icon="arrow-left" variant="ghost" size="sm" wire:navigate.hover>Kembali</flux:button>
            <flux:heading size="xl" class="font-black uppercase tracking-tighter">Profil Pelanggan</flux:heading>
        </div>
        <flux:button wire:click="$set('showEditModal', true)" icon="pencil" variant="primary">Edit</flux:button>
    </div>

    @if (session('success'))
        <div class="p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 rounded-2xl">
            <p class="text-sm font-bold text-green-600">{{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200 dark:border-zinc-800 p-6">
        <div class="flex items-start gap-6">
            <div class="w-20 h-20 rounded-2xl bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center text-2xl font-black text-zinc-400">
                {{ strtoupper(substr($customer->name, 0, 2)) }}
            </div>
            <div class="flex-1 space-y-1">
                <h2 class="text-xl font-bold">{{ $customer->name }}</h2>
                <p class="text-zinc-500">{{ $customer->phone ?? '-' }}</p>
                <p class="text-zinc-500">{{ $customer->email ?? '-' }}</p>
                <p class="text-zinc-400 text-sm">{{ $customer->address ?? '-' }}</p>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-between">
        <flux:heading size="lg" class="font-bold">Kendaraan</flux:heading>
        <flux:button wire:click="$set('showVehicleModal', true)" icon="plus" size="sm" variant="primary">Tambah Kendaraan</flux:button>
    </div>

    <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200 dark:border-zinc-800 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-zinc-50 dark:bg-zinc-800/50 border-b border-zinc-100 dark:border-zinc-800">
                <tr>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">Plat Nomor</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">Merek</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">Tipe</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">Tahun</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">Warna</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                @forelse($customer->vehicles as $vehicle)
                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                    <td class="px-6 py-4 font-bold">{{ $vehicle->plate_number }}</td>
                    <td class="px-6 py-4 text-zinc-500">{{ $vehicle->brand }}</td>
                    <td class="px-6 py-4 text-zinc-500">{{ $vehicle->type }}</td>
                    <td class="px-6 py-4 text-zinc-500">{{ $vehicle->year }}</td>
                    <td class="px-6 py-4 text-zinc-500">{{ $vehicle->color ?? '-' }}</td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <flux:button wire:click="editVehicle({{ $vehicle->id }})" size="xs" variant="ghost">Edit</flux:button>
                        <flux:button wire:click="deleteVehicle({{ $vehicle->id }})" size="xs" variant="ghost" class="text-red-500" wire:confirm="Yakin hapus kendaraan ini?">Hapus</flux:button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="p-12 text-center text-zinc-400">Belum ada kendaraan terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <flux:heading size="lg" class="font-bold">Riwayat Servis</flux:heading>

    <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200 dark:border-zinc-800 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-zinc-50 dark:bg-zinc-800/50 border-b border-zinc-100 dark:border-zinc-800">
                <tr>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">No. SO</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">Tanggal</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">Kendaraan</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">Status</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest text-right">Total</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                @forelse($customer->serviceOrders as $order)
                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                    <td class="px-6 py-4 font-bold">{{ $order->invoice_code }}</td>
                    <td class="px-6 py-4 text-zinc-500">{{ $order->created_at->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 text-zinc-500">{{ $order->vehicle->plate_number ?? '-' }}</td>
                    <td class="px-6 py-4">
                        @php
                            $statusColors = [
                                'PENDING' => 'bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400',
                                'IN_PROGRESS' => 'bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400',
                                'WAITING_PARTS' => 'bg-orange-100 text-orange-600 dark:bg-orange-900/30 dark:text-orange-400',
                                'COMPLETED' => 'bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400',
                                'DELIVERED' => 'bg-emerald-100 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400',
                            ];
                        @endphp
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold {{ $statusColors[$order->status] ?? $statusColors['PENDING'] }}">
                            {{ ucfirst(str_replace('_', ' ', strtolower($order->status))) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right font-bold">Rp {{ number_format($order->final_amount, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-right">
                        <flux:button href="{{ route('bengkel.service-order-show', $order->id) }}" size="xs" variant="ghost" wire:navigate.hover>Lihat</flux:button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="p-12 text-center text-zinc-400">Belum ada riwayat servis.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <flux:modal wire:model.live="showEditModal">
        <form wire:submit="updateProfile" class="space-y-4">
            <flux:heading size="lg">Edit Pelanggan</flux:heading>
            <flux:input wire:model="name" label="Nama Lengkap" required />
            <flux:input wire:model="phone" label="Telepon" />
            <flux:input wire:model="email" label="Email" type="email" />
            <flux:select wire:model="customerType" label="Tipe Pelanggan">
                <flux:select.option value="retail">Retail (Umum)</flux:select.option>
                <flux:select.option value="reseller">Reseller (Grosir)</flux:select.option>
            </flux:select>
            <flux:textarea wire:model="address" label="Alamat" />
            <div class="flex justify-end gap-2">
                <flux:button wire:click="$set('showEditModal', false)" variant="ghost">Batal</flux:button>
                <flux:button type="submit" variant="primary">Simpan</flux:button>
            </div>
        </form>
    </flux:modal>

    <flux:modal wire:model.live="showVehicleModal">
        <form wire:submit="saveVehicle" class="space-y-4">
            <flux:heading size="lg">{{ $vehicleId ? 'Edit' : 'Tambah' }} Kendaraan</flux:heading>
            <flux:input wire:model="plateNumber" label="Plat Nomor" required />
            <flux:input wire:model="brand" label="Merek" required />
            <flux:input wire:model="vehicleType" label="Tipe" />
            <flux:input wire:model="year" label="Tahun" type="number" />
            <flux:input wire:model="color" label="Warna" />
            <flux:textarea wire:model="notes" label="Catatan" />
            <div class="flex justify-end gap-2">
                <flux:button wire:click="resetVehicleForm" variant="ghost">Batal</flux:button>
                <flux:button type="submit" variant="primary">Simpan</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
