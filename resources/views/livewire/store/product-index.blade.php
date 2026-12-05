@php
    $isEditMode = $isEditMode ?? false;
    $categories = $categories ?? [];
    $units = $units ?? [];
    $suppliers = $suppliers ?? [];
    $brands = $brands ?? [];
    $importFile = $importFile ?? null;
@endphp
<div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header Page -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white dark:bg-zinc-900 p-8 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                Katalog Produk Toko
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Kelola data barang retail, pantau stok fisik, dan atur harga jual harian.
            </flux:subheading>
        </div>
        <div class="relative z-10 flex flex-wrap gap-2">
            <flux:button wire:click="export" variant="ghost" icon="arrow-down-tray" class="font-bold border border-zinc-200 dark:border-zinc-800">
                Export CSV/Excel
            </flux:button>
            <flux:button wire:click="openImportModal" variant="ghost" icon="arrow-up-tray" class="font-bold border border-zinc-200 dark:border-zinc-800">
                Import Products
            </flux:button>
            <flux:button wire:click="create" variant="primary" icon="plus" class="font-bold bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none shadow-lg">
                Tambah Produk
            </flux:button>
        </div>
    </div>

    <!-- Toolbar: Search & Filter -->
    <div class="flex flex-col md:flex-row gap-4 items-center">
        <div class="w-full md:w-96">
            <flux:input wire:model.live.debounce.300ms="search" placeholder="Cari nama produk atau SKU..." icon="magnifying-glass" />
        </div>
        <flux:spacer />
        <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-zinc-400">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
            </span>
            Inventory Synced
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm relative">
        
        <!-- Loading Overlay -->
        <div wire:loading wire:target="search, gotoPage, next, previous" class="absolute inset-0 bg-white/60 dark:bg-zinc-950/60 backdrop-blur-sm z-20 flex items-center justify-center">
            <div class="flex flex-col items-center gap-3">
                <flux:icon name="arrow-path" class="w-8 h-8 text-blue-600 animate-spin" />
                <span class="text-xs font-bold uppercase tracking-widest text-zinc-500">Memuat Data...</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-zinc-500 dark:text-zinc-400">
                <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] uppercase font-black text-zinc-500 tracking-widest border-b border-zinc-100 dark:border-zinc-800">
                    <tr>
                        <th class="px-6 py-4">Produk</th>
                        <th class="px-6 py-4 text-center">Kategori</th>
                        <th class="px-6 py-4 text-right">Harga Konsumen</th>
                        <th class="px-6 py-4 text-right">Harga Reseller</th>
                        <th class="px-6 py-4 text-center">Stok</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse($products as $product)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition group">
                            <td class="px-6 py-4 flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-zinc-100 dark:bg-zinc-800 flex-shrink-0 overflow-hidden border border-zinc-200 dark:border-zinc-700 shadow-inner group-hover:scale-105 transition-transform">
                                    @if($product->image_path)
                                        <!--<img src="{{ asset('storage/' . $product->image_path) }}" class="w-full h-full object-cover">-->
                                        <img src="{{ asset($product->image_path) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="flex items-center justify-center h-full text-zinc-300 dark:text-zinc-600">
                                            <flux:icon name="photo" class="w-6 h-6" />
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <div class="font-bold text-zinc-900 dark:text-zinc-100 flex items-center gap-2">
                                        {{ $product->name }}
                                        @if($product->ownership_type === 'consignment')
                                            <span class="px-2 py-0.5 rounded-lg text-[9px] font-black bg-amber-50 text-amber-600 border border-amber-100 dark:bg-amber-900/20 dark:text-amber-400 dark:border-amber-900/30 uppercase tracking-tighter">
                                                Konsinyasi
                                            </span>
                                        @endif
                                    </div>
                                    <div class="text-[10px] text-zinc-400 font-mono mt-0.5 uppercase tracking-tighter">SKU: {{ $product->sku }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-2.5 py-1 text-[10px] font-black rounded-full uppercase border border-zinc-200 bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400 dark:border-zinc-700">
                                    {{ $product->category->name }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="font-mono font-black text-zinc-900 dark:text-zinc-100">
                                    Rp {{ number_format($product->price_selling, 0, ',', '.') }}
                                </div>
                                <div class="text-[9px] text-zinc-400 font-medium">Margin: Rp {{ number_format($product->price_selling - $product->price_capital, 0) }}</div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="font-mono font-black text-zinc-900 dark:text-zinc-100">
                                    Rp {{ number_format($product->price_reseller, 0, ',', '.') }}
                                </div>
                                <div class="text-[9px] text-zinc-400 font-medium">Margin: Rp {{ number_format($product->price_reseller - $product->price_capital, 0) }}</div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl font-mono text-xs font-black {{ $product->stock_current <= $product->stock_min_alert ? 'bg-red-50 text-red-600 border border-red-100 animate-pulse' : 'bg-zinc-50 dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 border border-zinc-100 dark:border-zinc-700' }}">
                                    {{ $product->stock_current }}
                                    <span class="text-[9px] font-normal text-zinc-400 uppercase tracking-widest">{{ $product->unit->abbreviation }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($product->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 text-[9px] font-black rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100 dark:bg-emerald-900/20 dark:text-emerald-400 dark:border-emerald-900/30 uppercase">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 text-[9px] font-black rounded-full bg-zinc-100 text-zinc-500 border border-zinc-200 dark:bg-zinc-800 dark:text-zinc-400 dark:border-zinc-700 uppercase">
                                        Non-Aktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <flux:button wire:click="edit({{ $product->id }})" size="xs" variant="ghost" icon="pencil-square" class="text-zinc-400 hover:text-zinc-800 dark:hover:text-zinc-200" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-20 text-center text-zinc-400">
                                <flux:icon name="magnifying-glass" class="w-12 h-12 mx-auto mb-3 opacity-20" />
                                Belum ada data produk toko yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $products->links() }}
    </div>

    <!-- Modal Form (Create / Edit) -->
    <flux:modal name="product-modal" class="w-full max-w-3xl mx-auto p-0 md:p-4">
        <div class="space-y-8 p-4 md:p-2">
            <div>
                <flux:heading size="xl" class="font-black uppercase tracking-tight leading-tight">{{ $isEditMode ? 'Edit Profil Produk' : 'Tambah Produk Baru' }}</flux:heading>
                <flux:subheading class="text-xs font-medium mt-1">Pastikan informasi harga dan tipe kepemilikan sudah benar untuk validitas laporan SHU.</flux:subheading>
            </div>

            <form wire:submit.prevent="save" class="space-y-8">
                <!-- Foto & Identitas Utama -->
                <div class="flex flex-col md:flex-row gap-8 items-start">
                    <div class="w-full md:w-48 shrink-0 space-y-4">
                        <label class="block text-[10px] font-black uppercase text-zinc-400 tracking-[0.2em] px-1">Visual Produk</label>
                        <div class="relative group aspect-square rounded-[2rem] border-2 border-dashed border-zinc-200 dark:border-zinc-700 flex items-center justify-center overflow-hidden bg-zinc-50 dark:bg-zinc-950 transition-all hover:border-blue-400 shadow-inner">
                             @if ($image) 
                                <img src="{{ $image->temporaryUrl() }}" class="w-full h-full object-cover">
                             @elseif ($existingImage) 
                                <img src="{{ asset('storage/' . $existingImage) }}" class="w-full h-full object-cover">
                             @else 
                                <flux:icon name="photo" class="w-10 h-10 text-zinc-300 dark:text-zinc-800" />
                             @endif
                             <input type="file" wire:model="image" class="absolute inset-0 opacity-0 cursor-pointer z-20">
                             <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-[9px] font-black uppercase tracking-widest z-10 backdrop-blur-sm">Ganti Foto</div>
                        </div>
                        <p class="text-[9px] text-zinc-400 text-center leading-tight">Gunakan rasio 1:1<br>Max 2MB (JPG/PNG)</p>
                    </div>
                    
                    <div class="flex-1 w-full space-y-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <flux:input wire:model="name" label="Nama Produk" placeholder="Contoh: Kopi Kapal Api 165g" class="font-bold uppercase tracking-tight" />
                            <flux:input wire:model="sku" label="SKU / Barcode" placeholder="Scan kode unik" class="font-mono" />
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <flux:select wire:model="category_id" label="Kategori">
                                <option value="">Pilih...</option>
                                @foreach($categories as $c) <option value="{{ $c->id }}">{{ $c->name }}</option> @endforeach
                            </flux:select>
                            <flux:select wire:model="unit_id" label="Satuan">
                                <option value="">Pilih...</option>
                                @foreach($units as $u) <option value="{{ $u->id }}">{{ $u->name }}</option> @endforeach
                            </flux:select>
                            <flux:select wire:model="supplier_id" label="Supplier Utama">
                                <option value="">Pilih...</option>
                                @foreach($suppliers as $s) <option value="{{ $s->id }}">{{ $s->name }}</option> @endforeach
                            </flux:select>
                        </div>
                    </div>
                </div>

                <hr class="border-zinc-100 dark:border-zinc-800" />

                <!-- Harga & Keuangan -->
                <div class="space-y-4">
                    <label class="block text-[10px] font-black uppercase text-zinc-400 tracking-[0.2em] px-1">Parameter Finansial</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="p-6 bg-zinc-50 dark:bg-zinc-800/50 rounded-3xl border border-zinc-100 dark:border-zinc-800 space-y-4 shadow-inner">
                            <flux:input wire:model="price_capital" label="Harga Modal (HPP)" type="number" icon="banknotes" prefix="Rp" class="font-mono font-bold" />
                            <flux:input wire:model="price_selling" label="Harga Jual Konsumen" type="number" icon="banknotes" prefix="Rp" class="font-mono font-black text-blue-600 dark:text-blue-400" />
                            <flux:input wire:model="price_reseller" label="Harga Jual Reseller" type="number" icon="banknotes" prefix="Rp" class="font-mono font-black text-blue-600 dark:text-blue-400" />
                        </div>
                        
                        <div class="p-6 bg-zinc-50 dark:bg-zinc-800/50 rounded-3xl border border-zinc-100 dark:border-zinc-800 space-y-4 shadow-inner">
                            <flux:input wire:model="stock_min_alert" label="Batas Minimum Stok (Alert)" type="number" icon="bell" />
                            <flux:select wire:model="ownership_type" label="Tipe Kepemilikan Barang">
                                <flux:select.option value="owned">Milik Sendiri (Owned)</flux:select.option>
                                <flux:select.option value="consignment">Titipan (Consignment)</flux:select.option>
                            </flux:select>
                        </div>
                    </div>
                </div>

                <div class="p-4 bg-blue-50 dark:bg-blue-900/10 rounded-2xl border border-blue-100 dark:border-blue-900/30">
                    <flux:checkbox wire:model="is_active" label="Aktifkan produk dan tampilkan di menu Kasir POS" />
                </div>

                <div class="flex flex-col sm:flex-row gap-3 pt-6 border-t border-zinc-100 dark:border-zinc-800">
                    <flux:modal.close>
                        <flux:button variant="ghost" class="flex-1 font-bold py-2 rounded-2xl uppercase text-xs w-full">Batal</flux:button>
                    </flux:modal.close>
                    <flux:button type="submit" wire:loading.attr="disabled" wire:target="save" variant="primary" class="flex-[2] py-2 font-black uppercase tracking-widest shadow-xl shadow-blue-500/20 bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none transition-all disabled:opacity-50 disabled:cursor-wait" icon="check-badge">
                        <span wire:loading.remove wire:target="save">Simpan Data Produk</span>
                        <span wire:loading wire:target="save">Menyimpan...</span>
                    </flux:button>
                </div>
            </form>
        </div>
    </flux:modal>

    <!-- MODAL IMPORT PRODUK CSV -->
    <flux:modal name="import-modal" class="max-w-xl">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg" class="font-black uppercase tracking-tight">Import Data Produk / Sparepart</flux:heading>
                <flux:subheading class="text-zinc-500">Unggah file CSV untuk menambahkan produk baru secara massal atau memperbarui data produk yang sudah ada.</flux:subheading>
            </div>

            <!-- Download Template Box -->
            <div class="p-5 bg-blue-50/60 dark:bg-blue-950/30 rounded-2xl border border-blue-100 dark:border-blue-900/40 space-y-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2 text-xs font-black uppercase tracking-wider text-blue-700 dark:text-blue-300">
                        <flux:icon name="arrow-down-tray" class="w-4 h-4 text-blue-500" />
                        Template CSV Standar Excel
                    </div>
                    <flux:button wire:click="downloadTemplate" variant="ghost" size="xs" icon="arrow-down-tray" class="font-bold text-blue-600 dark:text-blue-400 hover:underline">
                        Download Template
                    </flux:button>
                </div>
                <p class="text-xs text-zinc-600 dark:text-zinc-400">
                    Gunakan template standar agar format kolom (SKU, Nama, Kategori, Satuan, Harga, dll.) sesuai dan dapat terbaca otomatis oleh Excel dan sistem.
                </p>
            </div>

            <!-- Upload File Input -->
            <div class="space-y-3">
                <label class="block text-[10px] font-black uppercase text-zinc-400 tracking-[0.2em]">Upload File CSV (.csv / .txt)</label>
                <div class="p-6 border-2 border-dashed border-zinc-200 dark:border-zinc-800 rounded-2xl text-center bg-zinc-50 dark:bg-zinc-950 hover:border-blue-400 transition-colors">
                    <input type="file" wire:model="importFile" accept=".csv,.txt" class="hidden" id="csvFileInput" />
                    <label for="csvFileInput" class="cursor-pointer flex flex-col items-center gap-2">
                        <div class="w-12 h-12 rounded-2xl bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center text-zinc-400">
                            <flux:icon name="arrow-up-tray" class="w-6 h-6 text-blue-500" />
                        </div>
                        <div class="text-xs font-bold text-zinc-800 dark:text-zinc-200">
                            @if($importFile)
                                <span class="text-blue-600 dark:text-blue-400 font-mono">{{ $importFile->getClientOriginalName() }}</span>
                            @else
                                Klik di sini untuk memilih file CSV
                            @endif
                        </div>
                        <div class="text-[10px] text-zinc-400 uppercase tracking-wider font-mono">Format .csv atau .txt (Maksimal 5MB)</div>
                    </label>
                </div>

                @error('importFile')
                    <p class="text-xs text-red-500 font-bold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Info Otomatisasi Master Data -->
            <div class="p-4 bg-emerald-50/60 dark:bg-emerald-950/30 rounded-2xl border border-emerald-100 dark:border-emerald-900/40 text-xs text-emerald-800 dark:text-emerald-300 space-y-1">
                <div class="font-black uppercase tracking-wider text-[10px] flex items-center gap-1.5 text-emerald-700 dark:text-emerald-400">
                    <flux:icon name="sparkles" class="w-3.5 h-3.5" />
                    Fitur Cerdas Import:
                </div>
                <ul class="list-disc pl-4 space-y-0.5 text-[11px] text-zinc-600 dark:text-zinc-400 font-medium">
                    <li>Jika SKU sudah ada, data produk akan diperbarui secara otomatis.</li>
                    <li>Kategori, Satuan, & Merek baru yang belum ada di database akan dibuatkan otomatis.</li>
                    <li>Mendukung delimiter koma (<code>,</code>) dan titik koma (<code>;</code>) standar Excel Indonesia.</li>
                </ul>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end gap-3 pt-4 border-t border-zinc-100 dark:border-zinc-800">
                <flux:modal.close>
                    <flux:button variant="ghost" class="font-bold">Batal</flux:button>
                </flux:modal.close>
                <flux:button wire:click="processImport" wire:loading.attr="disabled" wire:target="processImport, importFile" variant="primary" icon="arrow-up-tray" class="font-black uppercase tracking-widest text-xs">
                    <span wire:loading.remove wire:target="processImport">Proses Import Sekarang</span>
                    <span wire:loading wire:target="processImport">Mengimpor Data...</span>
                </flux:button>
            </div>
        </div>
    </flux:modal>
</div>