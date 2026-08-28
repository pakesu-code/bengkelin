<div>
    <!-- Header Page -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <flux:heading size="xl">Belanja Kantin</flux:heading>
            <flux:subheading>Catat transaksi pembelian anggota di kantin koperasi.</flux:subheading>
        </div>
        <flux:button wire:click="create" variant="primary" icon="shopping-cart">Input Belanja</flux:button>
    </div>

    <!-- Search & Filter -->
    <div class="mb-6 flex gap-4">
        <flux:input wire:model.live.debounce.300ms="search" placeholder="Cari nama anggota atau barang..." icon="magnifying-glass" class="w-full md:w-1/3" />
    </div>

    <!-- Table Section -->
    <div class="overflow-x-auto border border-zinc-200 dark:border-zinc-700 rounded-lg">
        <table class="w-full text-left text-sm text-zinc-500 dark:text-zinc-400">
            <thead class="bg-zinc-50 dark:bg-zinc-800 text-xs uppercase font-medium text-zinc-500">
                <tr>
                    <th class="px-6 py-3">Tanggal</th>
                    <th class="px-6 py-3">Anggota</th>
                    <th class="px-6 py-3">Item / Keterangan</th>
                    <th class="px-6 py-3">Metode Bayar</th>
                    <th class="px-6 py-3 text-right">Total Belanja</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700 bg-white dark:bg-zinc-900">
                @forelse($transactions as $trx)
                    <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition">
                        <td class="px-6 py-4">
                            <div class="font-mono text-xs text-zinc-500">{{ $trx->created_at->format('d M Y') }}</div>
                            <div class="text-xs text-zinc-400">{{ $trx->created_at->format('H:i') }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-zinc-900 dark:text-zinc-100">{{ $trx->user->name ?? 'Guest' }}</div>
                            <div class="text-xs text-zinc-400">{{ $trx->user->email ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-zinc-700 dark:text-zinc-300">{{ $trx->notes }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @if($trx->payment_method === 'CASH')
                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400">TUNAI</span>
                            @else
                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400">SALDO</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right font-mono font-bold text-zinc-900 dark:text-zinc-100">
                            Rp {{ number_format($trx->final_amount, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-zinc-400">
                            Belum ada data transaksi kantin.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $transactions->links() }}
    </div>

    <!-- Modal Form (Create) -->
    <flux:modal wire:model="showModal" class="min-w-[500px]">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Input Belanja Baru</flux:heading>
                <flux:subheading>Masukkan detail pembelanjaan anggota.</flux:subheading>
            </div>

            <form wire:submit="save" class="space-y-4">
                <!-- Pilih Anggota -->
                <div>
                    <flux:select wire:model="user_id" label="Pilih Anggota" placeholder="Cari nama anggota...">
                        @foreach($users as $user)
                            <flux:select.option value="{{ $user->id }}">{{ $user->name }}</flux:select.option>
                        @endforeach
                    </flux:select>
                    @error('user_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Input Nominal -->
                <div>
                    <flux:input wire:model="amount" label="Total Nominal (Rp)" type="number" placeholder="Contoh: 15000" />
                    @error('amount') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Keterangan -->
                <div>
                    <flux:textarea wire:model="notes" label="Keterangan Barang" placeholder="Contoh: Nasi Goreng + Es Teh" rows="3" />
                    @error('notes') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="flex justify-end gap-2 mt-6">
                    <flux:button wire:click="$set('showModal', false)" variant="ghost">Batal</flux:button>
                    <flux:button type="submit" variant="primary">Simpan Transaksi</flux:button>
                </div>
            </form>
        </div>
    </flux:modal>
</div>