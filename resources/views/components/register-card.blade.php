<!-- resources/views/components/register-card.blade.php -->
{{-- Header --}}
<div class="mb-12 animate-[fadeInUp_0.6s_ease-out]">
    <div class="inline-flex items-center gap-3 px-4 py-2 mb-6 bg-black dark:bg-[#3B82F6]/10 rounded-full shadow-lg">
        <span class="w-2 h-2 rounded-full bg-[#3B82F6] animate-pulse"></span>
        <span class="text-[9px] font-black text-[#3B82F6] uppercase tracking-[0.3em]">New Account</span>
    </div>
    <h1 class="text-4xl md:text-5xl font-black text-black dark:text-white mb-4 tracking-tighter uppercase leading-[0.9]">
        Daftar <br><span class="text-[#3B82F6]">Sistem</span> .
    </h1>
    <p class="text-xs text-gray-500 dark:text-gray-400 font-bold uppercase tracking-widest leading-relaxed">
        Buat akun baru untuk akses sistem.
    </p>
</div>

{{-- Errors --}}
@if ($errors->any())
    <div class="mb-8 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-900/50 rounded-2xl animate-[fadeIn_0.3s_ease-in]">
        <div class="flex items-start gap-4">
            <div class="w-8 h-8 rounded-full bg-red-100 dark:bg-red-900/50 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
            </div>
            <ul class="space-y-1 mt-1.5">
                @foreach ($errors->all() as $error)
                    <li class="text-[11px] font-bold text-red-600 dark:text-red-400 uppercase tracking-wide">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

{{-- Status --}}
@if (session('status'))
    <div class="mb-8 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-900/50 rounded-2xl animate-[fadeIn_0.3s_ease-in]">
        <p class="text-[11px] font-bold text-green-600 dark:text-green-400 uppercase tracking-wide">{{ session('status') }}</p>
    </div>
@endif

{{-- Form --}}
<form method="POST" action="{{ route('register.store') }}" class="space-y-6">
    @csrf

    {{-- Name Field --}}
    <div class="animate-[fadeInUp_0.7s_ease-out]">
        <label class="block text-[10px] font-black text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-3 ml-2">Full Name</label>
        <div class="relative group">
            <div class="absolute left-5 top-1/2 -translate-y-1/2 z-10 text-gray-400 group-focus-within:text-[#3B82F6] transition-colors duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
            <input type="text" name="name" value="{{ old('name') }}" required autofocus
                placeholder="Nama Lengkap"
                class="w-full h-14 bg-gray-100 dark:bg-white/5 border-2 border-transparent dark:border-transparent rounded-2xl pl-14 pr-5 text-sm font-bold text-black dark:text-white placeholder:text-gray-400 focus:border-[#3B82F6] dark:focus:border-[#3B82F6] focus:bg-white dark:focus:bg-black transition-all duration-300 focus:ring-4 focus:ring-[#3B82F6]/20 shadow-sm outline-none">
        </div>
    </div>

    {{-- Email Field --}}
    <div class="animate-[fadeInUp_0.8s_ease-out]">
        <label class="block text-[10px] font-black text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-3 ml-2">Email Address</label>
        <div class="relative group">
            <div class="absolute left-5 top-1/2 -translate-y-1/2 z-10 text-gray-400 group-focus-within:text-[#3B82F6] transition-colors duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <input type="email" name="email" value="{{ old('email') }}" required
                placeholder="nama@email.com"
                class="w-full h-14 bg-gray-100 dark:bg-white/5 border-2 border-transparent dark:border-transparent rounded-2xl pl-14 pr-5 text-sm font-bold text-black dark:text-white placeholder:text-gray-400 focus:border-[#3B82F6] dark:focus:border-[#3B82F6] focus:bg-white dark:focus:bg-black transition-all duration-300 focus:ring-4 focus:ring-[#3B82F6]/20 shadow-sm outline-none">
        </div>
    </div>

    {{-- Password Field --}}
    <div class="animate-[fadeInUp_0.9s_ease-out]">
        <label class="block text-[10px] font-black text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-3 ml-2">Password</label>
        <div class="relative group">
            <div class="absolute left-5 top-1/2 -translate-y-1/2 z-10 text-gray-400 group-focus-within:text-[#3B82F6] transition-colors duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </div>
            <input type="password" name="password" required
                placeholder="••••••••"
                class="w-full h-14 bg-gray-100 dark:bg-white/5 border-2 border-transparent dark:border-transparent rounded-2xl pl-14 pr-5 text-sm font-bold text-black dark:text-white placeholder:text-gray-400 focus:border-[#3B82F6] dark:focus:border-[#3B82F6] focus:bg-white dark:focus:bg-black transition-all duration-300 focus:ring-4 focus:ring-[#3B82F6]/20 shadow-sm outline-none">
        </div>
    </div>

    {{-- Confirm Password Field --}}
    <div class="animate-[fadeInUp_1.0s_ease-out]">
        <label class="block text-[10px] font-black text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-3 ml-2">Confirm Password</label>
        <div class="relative group">
            <div class="absolute left-5 top-1/2 -translate-y-1/2 z-10 text-gray-400 group-focus-within:text-[#3B82F6] transition-colors duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </div>
            <input type="password" name="password_confirmation" required
                placeholder="••••••••"
                class="w-full h-14 bg-gray-100 dark:bg-white/5 border-2 border-transparent dark:border-transparent rounded-2xl pl-14 pr-5 text-sm font-bold text-black dark:text-white placeholder:text-gray-400 focus:border-[#3B82F6] dark:focus:border-[#3B82F6] focus:bg-white dark:focus:bg-black transition-all duration-300 focus:ring-4 focus:ring-[#3B82F6]/20 shadow-sm outline-none">
        </div>
    </div>

    {{-- Submit Button --}}
    <div class="pt-4 animate-[fadeInUp_1.1s_ease-out]">
        <button type="submit"
            class="w-full h-14 bg-black dark:bg-[#3B82F6] text-[#3B82F6] dark:text-black rounded-2xl text-[11px] font-black uppercase tracking-[0.2em] hover:bg-gray-900 dark:hover:bg-white hover:text-[#3B82F6] dark:hover:text-black transition-all duration-300 shadow-[0_10px_40px_-10px_rgba(0,0,0,0.5)] dark:shadow-[0_10px_40px_-10px_rgba(59,130,246,0.3)] flex items-center justify-center gap-3 hover:-translate-y-1 active:translate-y-0">
            Create Account
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </button>
    </div>
</form>

{{-- Login Link --}}
@if (Route::has('login'))
    <div class="mt-12 animate-[fadeInUp_1.2s_ease-out]">
        <div class="relative flex items-center py-5">
            <div class="flex-grow border-t border-gray-200 dark:border-white/10"></div>
            <span class="flex-shrink-0 mx-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Already Registered?</span>
            <div class="flex-grow border-t border-gray-200 dark:border-white/10"></div>
        </div>
        <a href="{{ route('login') }}" class="w-full flex items-center justify-center h-14 bg-white dark:bg-[#141414] border-2 border-gray-200 dark:border-white/10 text-black dark:text-white rounded-2xl text-[11px] font-black hover:border-black dark:hover:border-[#3B82F6] hover:text-[#3B82F6] transition-all duration-300 uppercase tracking-[0.2em]">
            Kembali ke Login
        </a>
    </div>
@endif
