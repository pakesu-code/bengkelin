<div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header Page -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                Master Asset Management
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Kelola daftar inventaris peralatan, pantau nilai buku aset, dan eksekusi penyusutan berkala.
            </flux:subheading>
        </div>
        
        <div class="relative z-10 flex gap-3 w-full md:w-auto">
            <flux:button wire:click="openDepreciationModal" variant="ghost" icon="calculator" class="flex-1 md:flex-none font-bold text-red-600 border border-red-100 dark:border-red-900/30 hover:bg-red-50 dark:hover:bg-red-900/10">
                Penyusutan
            </flux:button>
            <flux:button wire:click="create" variant="primary" icon="plus" class="flex-1 md:flex-none font-black uppercase bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none shadow-lg transition-transform active:scale-95">
                Tambah Aset
            </flux:button>
        </div>
    </div>

    <!-- Toolbar: Search & Meta Info -->
    <div class="flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="w-full md:w-96 relative group">
            <flux:input 
                wire:model.live.debounce.300ms="search" 
                placeholder="Cari nama aset atau kode inventaris..." 
                icon="magnifying-glass" 
                class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm border-zinc-200 dark:border-zinc-800"
            />
        </div>
        <div class="flex items-center gap-4 px-2">
            <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-zinc-400">
                <flux:icon name="cube" variant="mini" class="w-3 h-3 text-blue-500" />
                Aset Aktif: {{ $assets->total() }} Unit
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-zinc-500 dark:text-zinc-400">
                <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] uppercase font-black text-zinc-500 tracking-widest border-b border-zinc-100 dark:border-zinc-800">
                    <tr>
                        <th class="px-6 py-5 text-zinc-400">Aset / Referensi</th>
                        <th class="px-6 py-5 text-center">Kategori & Tarif</th>
                        <th class="px-6 py-5 text-right">Harga Perolehan</th>
                        <th class="px-6 py-5 text-right text-emerald-600">Nilai Buku (Net)</th>
                        <th class="px-6 py-5 text-center">Status</th>
                        <th class="px-6 py-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse($assets as $asset)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition group">
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-2xl bg-zinc-100 dark:bg-zinc-800 overflow-hidden border border-zinc-200 dark:border-zinc-700 shadow-inner group-hover:scale-105 transition-transform shrink-0">
                                        @if($asset->image_path)
                                            <img src="{{ Storage::url($asset->image_path) }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="flex items-center justify-center h-full text-zinc-300 dark:text-zinc-600">
                                                <flux:icon name="photo" class="w-6 h-6" />
                                            </div>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-black text-zinc-900 dark:text-zinc-100 text-sm uppercase tracking-tight group-hover:text-blue-600 transition-colors truncate">
                                            {{ $asset->name }}
                                        </div>
                                        <div class="text-[10px] font-mono text-zinc-400 uppercase tracking-widest mt-0.5">{{ $asset->sku }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <span class="px-2.5 py-1 text-[9px] font-black rounded-lg border border-zinc-200 bg-zinc-50 text-zinc-500 dark:bg-zinc-800 dark:border-zinc-700 uppercase">
                                    {{ $asset->category->name }}
                                </span>
                                <div class="text-[9px] text-zinc-400 font-bold mt-1.5 uppercase tracking-tighter">
                                    {{ $asset->depreciation_rate + 0 }}% / Tahun
                                </div>
                            </td>
                            <td class="px-6 py-5 text-right whitespace-nowrap">
                                <div class="font-mono font-bold text-zinc-400 text-xs">
                                    Rp {{ number_format($asset->price_capital, 0, ',', '.') }}
                                </div>
                                <div class="text-[8px] font-black text-zinc-400 uppercase mt-1">Cost Price</div>
                            </td>
                            <td class="px-6 py-5 text-right whitespace-nowrap">
                                <div class="font-mono font-black text-emerald-600 dark:text-emerald-400 text-base tracking-tighter">
                                    Rp {{ number_format($asset->current_value, 0, ',', '.') }}
                                </div>
                                <div class="text-[9px] text-zinc-400 font-medium mt-1">
                                    Acc. Dep: Rp {{ number_format($asset->price_capital - $asset->current_value, 0, ',', '.') }}
                                </div>
                            </td>
                            <td class="px-6 py-5 text-center">
                                @if($asset->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400 text-[9px] font-black rounded-full uppercase border border-emerald-100 dark:border-emerald-900/30">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Baik
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-zinc-100 dark:bg-zinc-800 text-zinc-400 text-[9px] font-black rounded-full uppercase border border-zinc-200 dark:border-zinc-700">
                                        Non-Aktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-5 text-center">
                                <flux:button wire:click="edit({{ $asset->id }})" size="xs" icon="pencil-square" variant="ghost" class="text-zinc-400 hover:text-blue-600" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-24 text-center">
                                <div class="flex flex-col items-center justify-center opacity-20">
                                    <flux:icon name="cube" class="w-16 h-16 mb-4" />
                                    <p class="font-black uppercase tracking-[0.2em] text-xs">Belum ada aset terdaftar</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4 px-2">
        {{ $assets->links() }}
    </div>

    <!-- Modal Form Aset (Premium Financial UI) -->
    <flux:modal wire:model="showModal" class="w-full max-w-2xl mx-auto p-0 md:p-4">
        <div class="space-y-8 p-4 md:p-2">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-blue-600 shadow-inner border border-blue-100 dark:border-blue-800">
                    <flux:icon name="cube" class="w-8 h-8" />
                </div>
                <div>
                    <flux:heading size="xl" class="font-black uppercase tracking-tight">
                        {{ $isEditMode ? 'Update Data Aset' : 'Registrasi Aset Baru' }}
                    </flux:heading>
                    <flux:subheading class="font-medium text-xs">Informasi perolehan aset adalah dasar perhitungan pajak dan penyusutan.</flux:subheading>
                </div>
            </div>

            <form wire:submit.prevent="save" class="space-y-8">
                <!-- Foto & Identitas Utama -->
                <div class="flex flex-col md:flex-row gap-8 items-start">
                    <div class="w-full md:w-40 space-y-4 shrink-0">
                        <label class="block text-[10px] font-black uppercase text-zinc-400 tracking-[0.2em]">Visual Aset</label>
                        <div class="relative group aspect-square rounded-[2rem] border-2 border-dashed border-zinc-200 dark:border-zinc-700 flex items-center justify-center overflow-hidden bg-zinc-50 dark:bg-zinc-800 transition-all hover:border-blue-400 shadow-inner">
                             @if ($image) 
                                <img src="{{ $image->temporaryUrl() }}" class="w-full h-full object-cover">
                             @elseif ($existingImage) 
                                <img src="{{ Storage::url($existingImage) }}" class="w-full h-full object-cover">
                             @else 
                                <flux:icon name="photo" class="w-10 h-10 text-zinc-200 dark:text-zinc-700" />
                             @endif
                             <input type="file" wire:model="image" class="absolute inset-0 opacity-0 cursor-pointer z-20">
                             <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-[9px] font-black uppercase tracking-widest z-10 backdrop-blur-sm">Ganti Foto</div>
                        </div>
                    </div>
                    
                    <div class="flex-1 w-full space-y-6">
                        <flux:input 
                            wire:model="name" 
                            label="Nama Aset Peralatan" 
                            placeholder="Contoh: AC Panasonic 2 PK" 
                            class="font-bold uppercase tracking-tight h-12"
                        />
                        <flux:input 
                            wire:model="sku" 
                            label="Kode Inventaris (SKU)" 
                            placeholder="Contoh: INV-ELEC-001" 
                            class="font-mono font-black text-blue-600 dark:text-blue-400 uppercase"
                        />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:select wire:model="category_id" label="Klasifikasi Akun">
                        <option value="">Pilih Kategori...</option>
                        @foreach($categories as $c) <flux:select.option value="{{ $c->id }}">{{ $c->name }}</flux:select.option> @endforeach
                    </flux:select>
                    <flux:select wire:model="unit_id" label="Satuan Fisik">
                        <option value="">Pilih Satuan...</option>
                        @foreach($units as $u) <flux:select.option value="{{ $u->id }}">{{ $u->name }} ({{ $u->abbreviation }})</flux:select.option> @endforeach
                    </flux:select>
                </div>

                <!-- Financial Data Section -->
                <div class="space-y-4">
                    <label class="block text-[10px] font-black uppercase text-zinc-400 tracking-[0.2em]">Parameter Akuntansi</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="p-6 bg-zinc-50 dark:bg-zinc-800/50 rounded-3xl border border-zinc-100 dark:border-zinc-800 space-y-4">
                            <flux:input 
                                wire:model="price_capital" 
                                label="Harga Perolehan Awal" 
                                type="number" 
                                icon="banknotes" 
                                prefix="Rp" 
                                class="font-mono font-black"
                            />
                        </div>
                        <div class="p-6 bg-zinc-50 dark:bg-zinc-800/50 rounded-3xl border border-zinc-100 dark:border-zinc-800 space-y-4">
                            <flux:input 
                                wire:model="depreciation_rate" 
                                label="Tarif Penyusutan Tahunan (%)" 
                                type="number" 
                                step="0.01" 
                                icon="percent-badge" 
                                suffix="%" 
                                class="font-mono font-black text-red-600 dark:text-red-400"
                            />
                        </div>
                    </div>
                </div>

                <div class="p-5 bg-zinc-900 rounded-3xl border border-zinc-800 relative overflow-hidden group transition-all hover:border-emerald-400/30 shadow-2xl">
                    <div class="absolute top-0 right-0 -mr-4 -mt-4 w-12 h-12 bg-emerald-500/5 rounded-full blur-xl group-hover:bg-emerald-500/10 transition-colors"></div>
                    <div class="relative z-10 flex flex-col gap-2">
                        <flux:checkbox wire:model="is_active" label="Status Aset Tersedia & Produktif" class="text-white" />
                        <p class="text-[10px] text-zinc-500 px-6 leading-tight">
                            Aset yang non-aktif akan dikecualikan dari proses penyusutan bulanan otomatis.
                        </p>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-zinc-100 dark:border-zinc-800">
                    <flux:button wire:click="$set('showModal', false)" variant="ghost" class="flex-1 font-bold py-2 rounded-2xl uppercase tracking-widest text-xs">Batal</flux:button>
                    <flux:button type="submit" variant="primary" class="flex-[2] py-2 font-black rounded-2xl shadow-xl shadow-blue-500/20 bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none transition-all uppercase tracking-widest text-sm" icon="check-badge">
                        {{ $isEditMode ? 'Simpan Perubahan' : 'Publikasikan Aset' }}
                    </flux:button>
                </div>
            </form>
        </div>
    </flux:modal>

    <!-- Modal Konfirmasi Penyusutan (FIXED RESPONSIVE) -->
    <flux:modal wire:model="showDepreciationModal" class="w-full max-w-lg mx-auto p-0 md:p-4">
        <div class="space-y-8 p-4 md:p-2">
            <div class="text-center">
                <div class="mx-auto w-16 h-16 bg-red-50 dark:bg-red-900/20 rounded-2xl flex items-center justify-center text-red-600 mb-6 border border-red-100 dark:border-red-800 shadow-inner">
                    <flux:icon name="exclamation-triangle" class="w-8 h-8" variant="solid" />
                </div>
                <flux:heading size="xl" class="font-black uppercase tracking-tight">Penyusutan Bulanan</flux:heading>
                <flux:subheading class="mt-2">Proses ini akan mengunci nilai buku aset untuk periode berjalan.</flux:subheading>
            </div>

            <form wire:submit.prevent="processDepreciation" class="space-y-6">
                <div class="p-6 bg-zinc-50 dark:bg-zinc-800/50 rounded-3xl border border-zinc-100 dark:border-zinc-700 shadow-inner">
                    <flux:input 
                        wire:model="depreciationDate" 
                        type="date" 
                        label="Tanggal Eksekusi Jurnal" 
                        required 
                    />
                </div>

                <div class="p-4 bg-amber-50 dark:bg-amber-900/10 rounded-2xl border border-amber-100 dark:border-amber-900/30 text-[10px] text-amber-800 dark:text-amber-400 leading-relaxed flex gap-3">
                    <flux:icon name="information-circle" class="w-5 h-5 shrink-0" variant="solid" />
                    <p>
                        Setiap proses penyusutan akan otomatis menghasilkan <b>Jurnal Umum (GL)</b>: <br>
                        (D) Beban Penyusutan Aset (601.01) <br>
                        (K) Akumulasi Penyusutan Aset (104.02)  
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <flux:button wire:click="$set('showDepreciationModal', false)" variant="ghost" class="flex-1 font-bold py-2 rounded-2xl uppercase text-xs">Batal</flux:button>
                    <flux:button type="submit" variant="danger" class="flex-[2] py-2 text-sm font-black uppercase tracking-widest shadow-xl shadow-red-500/20 border-none transition-all">
                        Eksekusi Penyusutan
                    </flux:button>
                </div>
            </form>
        </div>
    </flux:modal>
</div>