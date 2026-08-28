<div class="space-y-6 animate-in fade-in duration-500">
    <div class="flex items-center justify-between">
        <flux:heading size="xl" class="font-black uppercase tracking-tighter">Order Servis</flux:heading>
        <flux:button href="{{ route('bengkel.service-order-create') }}" icon="plus" variant="primary" wire:navigate.hover>Buat Order</flux:button>
    </div>

    @if (session('success'))
        <div class="p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 rounded-2xl">
            <p class="text-sm font-bold text-green-600">{{ session('success') }}</p>
        </div>
    @endif

    <div class="flex flex-col sm:flex-row gap-4">
        <div class="flex-1">
            <flux:input wire:model.live="search" placeholder="Cari no. order, nama pelanggan, atau plat nomor..." icon="magnifying-glass" />
        </div>
        <div class="w-full sm:w-48">
            <flux:select wire:model.live="statusFilter" placeholder="Semua Status">
                <flux:select.option value="">Semua Status</flux:select.option>
                <flux:select.option value="PENDING">Pending</flux:select.option>
                <flux:select.option value="IN_PROGRESS">Dikerjakan</flux:select.option>
                <flux:select.option value="WAITING_PARTS">Menunggu Part</flux:select.option>
                <flux:select.option value="COMPLETED">Selesai</flux:select.option>
                <flux:select.option value="DELIVERED">Diambil</flux:select.option>
            </flux:select>
        </div>
    </div>

    <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200 dark:border-zinc-800 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-zinc-50 dark:bg-zinc-800/50 border-b border-zinc-100 dark:border-zinc-800">
                <tr>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">No. Order</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">Tanggal</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">Pelanggan</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">Kendaraan</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">Teknisi</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">Status</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest text-right">Total</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                @forelse($orders as $order)
                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                    <td class="px-6 py-4 font-bold">{{ $order->invoice_code }}</td>
                    <td class="px-6 py-4 text-zinc-500">{{ $order->created_at->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 text-zinc-500">{{ $order->customer->name ?? '-' }}</td>
                    <td class="px-6 py-4 text-zinc-500">{{ $order->vehicle->plate_number ?? '-' }}<br><span class="text-xs">{{ $order->vehicle->brand ?? '' }} {{ $order->vehicle->type ?? '' }}</span></td>
                    <td class="px-6 py-4 text-zinc-500">{{ $order->technician->name ?? '-' }}</td>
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
                            {{ str_replace('_', ' ', $order->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right font-bold">Rp {{ number_format($order->final_amount, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-right">
                        <flux:button href="{{ route('bengkel.service-order-show', $order->id) }}" size="xs" variant="ghost" wire:navigate.hover>Lihat</flux:button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="p-12 text-center text-zinc-400">Belum ada order servis.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $orders->links() }}
</div>
