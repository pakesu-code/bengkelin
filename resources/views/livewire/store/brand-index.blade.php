<div class="space-y-8 animate-in fade-in duration-500">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                Master Merek Onderdil
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Kelola merek onderdil bengkel (Toyota, Honda, Yamaha) untuk klasifikasi sparepart.
            </flux:subheading>
        </div>
        <div class="relative z-10 w-full md:w-auto">
            <flux:button wire:click="create" variant="primary" icon="plus" class="w-full md:w-auto font-bold bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none shadow-lg">
                Tambah Merek
            </flux:button>
        </div>
    </div>
    <div class="flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="w-full md:w-96 relative group">
            <flux:input wire:model.live.debounce.300ms="search" placeholder="Cari nama merek..." icon="magnifying-glass" class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm"/>
        </div>
        <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-zinc-400">
            <flux:icon name="tag" variant="mini" class="w-3 h-3" />
            Total: {{ $brands->total() }} Merek
        </div>
    </div>
    <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-zinc-500 dark:text-zinc-400">
                <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] uppercase font-black text-zinc-500 tracking-widest border-b">
                    <tr>
                        <th class="px-6 py-5">Nama Merek</th>
                        <th class="px-6 py-5">Kode</th>
                        <th class="px-6 py-5">Deskripsi</th>
                        <th class="px-6 py-5 text-center">Status</th>
                        <th class="px-6 py-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse($brands as $b)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition group">
                            <td class="px-6 py-5"><div class="font-black text-zinc-900 dark:text-zinc-100 uppercase tracking-tight">{{ $b->name }}</div></td>
                            <td class="px-6 py-5"><span class="px-2 py-1 bg-zinc-100 dark:bg-zinc-800 rounded font-mono text-[10px]">{{ $b->code }}</span></td>
                            <td class="px-6 py-5 max-w-xs"><div class="truncate text-xs">{{ $b->description ?? '-' }}</div></td>
                            <td class="px-6 py-5 text-center">
                                @if($b->is_active)<span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-700 text-[9px] font-black rounded-full uppercase border">Aktif</span>
                                @else<span class="inline-flex items-center gap-1.5 px-3 py-1 bg-zinc-100 text-zinc-400 text-[9px] font-black rounded-full uppercase border">Non-Aktif</span>@endif
                            </td>
                            <td class="px-6 py-5 text-center">
                                <div class="flex justify-center items-center gap-1">
                                    <flux:button wire:click="edit({{ $b->id }})" size="xs" icon="pencil-square" variant="ghost" />
                                    <flux:button wire:click="delete({{ $b->id }})" wire:confirm="Hapus merek?" size="xs" icon="trash" variant="ghost" class="text-red-500" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-24 text-center opacity-20"><flux:icon name="tag" class="w-16 h-16 mb-4 mx-auto"/><p class="font-black uppercase text-xs">Belum ada merek</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $brands->links() }}</div>
    <flux:modal name="brand-modal" class="w-full max-w-lg mx-auto p-0 md:p-4">
        <div class="space-y-8 p-4 md:p-2">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-blue-600"><flux:icon name="tag" class="w-8 h-8" /></div>
                <div>
                    <flux:heading size="xl" class="font-black uppercase tracking-tight">{{ $isEditMode ? 'Update Merek' : 'Merek Baru' }}</flux:heading>
                    <flux:subheading class="font-medium text-xs">Kelola merek produk onderdil.</flux:subheading>
                </div>
            </div>
            <form wire:submit.prevent="save" class="space-y-6">
                <flux:input wire:model="name" label="Nama Merek" placeholder="Contoh: Toyota, Honda" class="font-bold uppercase h-12"/>
                <flux:textarea wire:model="description" label="Deskripsi (Opsional)" rows="3"/>
                <div class="p-5 bg-zinc-50 dark:bg-zinc-800 rounded-3xl border">
                    <flux:checkbox wire:model="is_active" label="Merek Aktif" />
                </div>
                <div class="flex gap-3 pt-4 border-t">
                    <flux:modal.close>
                        <flux:button variant="ghost" class="flex-1 w-full">Batal</flux:button>
                    </flux:modal.close>
                    <flux:button type="submit" variant="primary" class="flex-[2] bg-zinc-900 dark:bg-white dark:text-zinc-900">{{ $isEditMode ? 'Simpan' : 'Terbitkan' }}</flux:button>
                </div>
            </form>
        </div>
    </flux:modal>
</div>
