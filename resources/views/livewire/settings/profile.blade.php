<section class="w-full animate-in fade-in duration-500" x-data="{ activeTab: 'info' }">
    @include('partials.settings-heading')

    <x-settings.layout :heading="__('Informasi Akun')" :subheading="__('Kelola identitas profil dan pengaturan privasi Anda.')">
        
        <!-- Navigation Tabs (Manual Segmented Style for Maximum Stability) -->
        <div class="mt-6 mb-8 w-full sm:w-fit p-1 bg-zinc-100 dark:bg-zinc-800 rounded-2xl border border-zinc-200 dark:border-zinc-700 shadow-inner flex gap-1">
            <button 
                @click="activeTab = 'info'"
                type="button"
                :class="activeTab === 'info' ? 'bg-white dark:bg-zinc-700 shadow-sm text-blue-600 dark:text-blue-400 ring-1 ring-zinc-200 dark:ring-zinc-600' : 'text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300'"
                class="flex items-center gap-2 px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-wide transition-all">
                <flux:icon name="user-circle" variant="mini" class="w-4 h-4" />
                {{ __('Profil Saya') }}
            </button>
            <button 
                @click="activeTab = 'danger'"
                type="button"
                :class="activeTab === 'danger' ? 'bg-white dark:bg-zinc-700 shadow-sm text-red-600 dark:text-red-400 ring-1 ring-zinc-200 dark:ring-zinc-600' : 'text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300'"
                class="flex items-center gap-2 px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-wide transition-all">
                <flux:icon name="exclamation-triangle" variant="mini" class="w-4 h-4" />
                {{ __('Zona Bahaya') }}
            </button>
        </div>

        <!-- Panel 1: Profile Information -->
        <div x-show="activeTab === 'info'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-8">
            <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 p-8 shadow-sm relative overflow-hidden group">
                <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
                
                <form wire:submit="updateProfileInformation" class="relative z-10 space-y-8">
                    <!-- Avatar Visual Placeholder (UX Focus) -->
                    <div class="flex items-center gap-6 pb-6 border-b border-zinc-100 dark:border-zinc-800">
                        <div class="w-20 h-20 rounded-3xl bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center text-white text-3xl font-black shadow-xl shadow-blue-500/20 uppercase">
                            {{ auth()->user()->initials() }}
                        </div>
                        <div>
                            <h3 class="text-lg font-black uppercase tracking-tight">{{ auth()->user()->name }}</h3>
                            <p class="text-xs text-zinc-500 font-medium uppercase tracking-widest">{{ auth()->user()->role ?? 'Member' }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <flux:input 
                            wire:model="name" 
                            :label="__('Nama Lengkap')" 
                            type="text" 
                            required 
                            autofocus 
                            autocomplete="name" 
                            class="font-bold uppercase tracking-tight"
                        />

                        <div class="space-y-4">
                            <flux:input 
                                wire:model="email" 
                                :label="__('Alamat Email')" 
                                type="email" 
                                required 
                                autocomplete="email" 
                                class="font-medium"
                            />

                            @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                                <div class="p-4 bg-amber-50 dark:bg-amber-900/10 rounded-2xl border border-amber-100 dark:border-amber-900/30 flex items-center gap-3 animate-pulse">
                                    <flux:icon name="exclamation-circle" variant="mini" class="text-amber-600" />
                                    <div class="text-[10px] font-bold text-amber-700 dark:text-amber-400 uppercase tracking-tighter">
                                        {{ __('Email belum terverifikasi.') }}
                                        <button wire:click.prevent="resendVerificationNotification" class="underline ml-1 hover:text-amber-900">
                                            {{ __('Kirim Ulang Link') }}
                                        </button>
                                    </div>
                                </div>
                                @if (session('status') === 'verification-link-sent')
                                    <p class="text-[10px] font-black text-emerald-600 uppercase mt-2 px-1 tracking-widest">
                                        {{ __('Link verifikasi baru telah dikirim.') }}
                                    </p>
                                @endif
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-4 pt-6 border-t border-zinc-100 dark:border-zinc-800">
                        <flux:button variant="primary" type="submit" class="w-full sm:w-48 h-12 font-black uppercase tracking-widest bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none shadow-lg transition-transform active:scale-95">
                            {{ __('Simpan Profil') }}
                        </flux:button>

                        <x-action-message class="text-emerald-600 dark:text-emerald-400 font-black text-xs uppercase" on="profile-updated">
                            {{ __('Berhasil Diperbarui.') }}
                        </x-action-message>
                    </div>
                </form>
            </div>
        </div>

        <!-- Panel 2: Danger Zone -->
        <div x-show="activeTab === 'danger'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" style="display: none;">
            <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-red-100 dark:border-red-900/30 p-8 shadow-sm relative overflow-hidden group">
                <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-red-500/5 rounded-full blur-3xl"></div>
                
                <div class="relative z-10">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-12 h-12 rounded-2xl bg-red-50 dark:bg-red-900/20 flex items-center justify-center text-red-600 shadow-inner">
                            <flux:icon name="exclamation-triangle" variant="mini" />
                        </div>
                        <div>
                            <h3 class="text-lg font-black uppercase tracking-tight text-red-600 dark:text-red-400">Penghapusan Akun</h3>
                            <p class="text-[10px] text-zinc-400 font-bold uppercase tracking-widest mt-0.5">Tindakan ini tidak dapat dibatalkan</p>
                        </div>
                    </div>

                    <div class="p-6 bg-red-50 dark:bg-red-950/20 rounded-3xl border border-red-100 dark:border-red-900/30 mb-8">
                        <p class="text-xs text-red-800 dark:text-red-400 leading-relaxed font-medium">
                            Seluruh data pribadi, riwayat login, dan preferensi akun Anda akan dihapus secara permanen dari database. Data transaksi keuangan tetap akan disimpan dalam catatan koperasi demi keperluan audit hukum namun identitas profil Anda akan disamarkan.
                        </p>
                    </div>

                    <livewire:settings.delete-user-form />
                </div>
            </div>
        </div>
    </x-settings.layout>
</section>