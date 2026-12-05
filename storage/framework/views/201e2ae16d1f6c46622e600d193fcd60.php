<!-- resources/views/components/login-card.blade.php -->

<div class="mb-12 animate-[fadeInUp_0.6s_ease-out]">
    <div class="inline-flex items-center gap-3 px-4 py-2 mb-6 bg-black dark:bg-[#EA580C]/10 rounded-full shadow-lg">
        <span class="w-2 h-2 rounded-full bg-[#EA580C] animate-pulse"></span>
        <span class="text-[9px] font-black text-[#EA580C] uppercase tracking-[0.3em]">Bengkel Access</span>
    </div>
    <h1 class="text-4xl md:text-5xl font-black text-black dark:text-white mb-4 tracking-tighter uppercase leading-[0.9]">
        Masuk <br><span class="text-[#EA580C]">Bengkel</span> .
    </h1>
    <p class="text-xs text-gray-500 dark:text-gray-400 font-bold uppercase tracking-widest leading-relaxed">
        Akses dashboard Bengkel Onderdil – stok, kasir & laporan.
    </p>
</div>


<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
    <div class="mb-8 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-900/50 rounded-2xl animate-[fadeIn_0.3s_ease-in]">
        <div class="flex items-start gap-4">
            <div class="w-8 h-8 rounded-full bg-red-100 dark:bg-red-900/50 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
            </div>
            <ul class="space-y-1 mt-1.5">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <li class="text-[11px] font-bold text-red-600 dark:text-red-400 uppercase tracking-wide"><?php echo e($error); ?></li>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </ul>
        </div>
    </div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('status')): ?>
    <div class="mb-8 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-900/50 rounded-2xl animate-[fadeIn_0.3s_ease-in]">
        <p class="text-[11px] font-bold text-green-600 dark:text-green-400 uppercase tracking-wide"><?php echo e(session('status')); ?></p>
    </div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


<form method="POST" action="<?php echo e(route('login.store')); ?>" class="space-y-6">
    <?php echo csrf_field(); ?>

    <div class="animate-[fadeInUp_0.7s_ease-out]">
        <label class="block text-[10px] font-black text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-3 ml-2">Email Address</label>
        <div class="relative group">
            <div class="absolute left-5 top-1/2 -translate-y-1/2 z-10 text-gray-400 group-focus-within:text-[#EA580C] transition-colors duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <input type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus
                placeholder="bengkel@email.com"
                class="w-full h-14 bg-gray-100 dark:bg-white/5 border-2 border-transparent dark:border-transparent rounded-2xl pl-14 pr-5 text-sm font-bold text-black dark:text-white placeholder:text-gray-400 focus:border-[#EA580C] dark:focus:border-[#EA580C] focus:bg-white dark:focus:bg-black transition-all duration-300 focus:ring-4 focus:ring-[#EA580C]/20 shadow-sm outline-none">
        </div>
    </div>

    <div class="animate-[fadeInUp_0.8s_ease-out]">
        <div class="flex justify-between items-center mb-3 ml-2">
            <label class="block text-[10px] font-black text-gray-500 dark:text-gray-400 uppercase tracking-widest">Password</label>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('password.request')): ?>
                <a href="<?php echo e(route('password.request')); ?>" class="text-[9px] font-black text-gray-500 hover:text-[#EA580C] uppercase tracking-widest transition-colors mr-2">Lupa?</a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <div class="relative group">
            <div class="absolute left-5 top-1/2 -translate-y-1/2 z-10 text-gray-400 group-focus-within:text-[#EA580C] transition-colors duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </div>
            <input type="password" name="password" required
                placeholder="••••••••"
                class="w-full h-14 bg-gray-100 dark:bg-white/5 border-2 border-transparent dark:border-transparent rounded-2xl pl-14 pr-5 text-sm font-bold text-black dark:text-white placeholder:text-gray-400 focus:border-[#EA580C] dark:focus:border-[#EA580C] focus:bg-white dark:focus:bg-black transition-all duration-300 focus:ring-4 focus:ring-[#EA580C]/20 shadow-sm outline-none">
        </div>
    </div>

    <div class="pt-4 animate-[fadeInUp_0.9s_ease-out]">
        <button type="submit"
            class="w-full h-14 bg-[#EA580C] dark:bg-[#EA580C] text-white dark:text-white rounded-2xl text-[11px] font-black uppercase tracking-[0.2em] hover:bg-[#C2410C] dark:hover:bg-[#C2410C] hover:text-white dark:hover:text-white transition-all duration-300 shadow-[0_10px_40px_-10px_rgba(234,88,12,0.5)] flex items-center justify-center gap-3 hover:-translate-y-1 active:translate-y-0 border-2 border-[#EA580C]">
            Masuk Bengkel
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </button>
    </div>
</form>


<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('register')): ?>
    <div class="mt-12 animate-[fadeInUp_1s_ease-out]">
        <div class="relative flex items-center py-5">
            <div class="flex-grow border-t border-gray-200 dark:border-white/10"></div>
            <span class="flex-shrink-0 mx-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">New User?</span>
            <div class="flex-grow border-t border-gray-200 dark:border-white/10"></div>
        </div>
        <a href="<?php echo e(route('register')); ?>" class="w-full flex items-center justify-center h-14 bg-white dark:bg-[#141414] border-2 border-gray-200 dark:border-white/10 text-black dark:text-white rounded-2xl text-[11px] font-black hover:border-black dark:hover:border-[#EA580C] hover:text-[#EA580C] transition-all duration-300 uppercase tracking-[0.2em]">
            Daftar Akun Bengkel
        </a>
    </div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH C:\Users\Admin 3\Herd\bengkel\resources\views/components/login-card.blade.php ENDPATH**/ ?>