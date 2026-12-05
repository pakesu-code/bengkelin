<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="h-full" translate="no">
    <head>
        <?php echo $__env->make('partials.head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php if (isset($component)) { $__componentOriginal103f614934efd83207b28be25fed64f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal103f614934efd83207b28be25fed64f6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pwa-head','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pwa-head'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal103f614934efd83207b28be25fed64f6)): ?>
<?php $attributes = $__attributesOriginal103f614934efd83207b28be25fed64f6; ?>
<?php unset($__attributesOriginal103f614934efd83207b28be25fed64f6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal103f614934efd83207b28be25fed64f6)): ?>
<?php $component = $__componentOriginal103f614934efd83207b28be25fed64f6; ?>
<?php unset($__componentOriginal103f614934efd83207b28be25fed64f6); ?>
<?php endif; ?>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <link rel="preconnect" href="https://images.unsplash.com" crossorigin>
        <link rel="dns-prefetch" href="https://images.unsplash.com">
        <link rel="preload" as="image" href="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?q=60&w=1200&auto=format&fit=crop">
        <style>
            body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
            @keyframes fadeInUp {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            @keyframes fadeIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }
            .custom-scrollbar::-webkit-scrollbar {
                width: 6px;
            }
            .custom-scrollbar::-webkit-scrollbar-track {
                background: transparent;
            }
            .custom-scrollbar::-webkit-scrollbar-thumb {
                background-color: rgba(156, 163, 175, 0.3);
                border-radius: 20px;
            }
            .dark .custom-scrollbar::-webkit-scrollbar-thumb {
                background-color: rgba(75, 85, 99, 0.4);
            }
        </style>
    </head>
    <body class="h-full overflow-hidden bg-white dark:bg-black antialiased">
        <div class="flex h-screen">

            
            <div class="hidden lg:flex lg:w-1/2 bg-zinc-900 relative items-center justify-center overflow-hidden">
                
                <div class="absolute inset-0 opacity-[0.03] select-none pointer-events-none flex items-center justify-center transform -rotate-12 scale-150">
                    <span class="text-[28rem] font-black text-white leading-none uppercase tracking-tighter">BKL</span>
                </div>

                
                <div class="absolute inset-0">
                    <img src="https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?q=80&w=1200&auto=format&fit=crop" alt="Bengkel Onderdil" class="w-full h-full object-cover opacity-50 mix-blend-luminosity scale-105 hover:scale-110 transition-transform duration-[5000ms]" fetchpriority="high" loading="eager" decoding="async">
                    <div class="absolute inset-0 bg-gradient-to-tr from-zinc-900 via-zinc-900/80 to-orange-900/40"></div>
                    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-black/20 to-black"></div>
                </div>

                <div class="relative z-10 text-left px-20 max-w-2xl w-full">
                    <div class="mb-12 inline-flex">
                        <div class="p-4 bg-white/10 backdrop-blur-2xl rounded-3xl border border-white/20 shadow-2xl">
                            <?php if (isset($component)) { $__componentOriginal159d6670770cb479b1921cea6416c26c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal159d6670770cb479b1921cea6416c26c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-logo-icon','data' => ['class' => 'h-14 w-auto fill-current text-white']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-logo-icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-14 w-auto fill-current text-white']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal159d6670770cb479b1921cea6416c26c)): ?>
<?php $attributes = $__attributesOriginal159d6670770cb479b1921cea6416c26c; ?>
<?php unset($__attributesOriginal159d6670770cb479b1921cea6416c26c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal159d6670770cb479b1921cea6416c26c)): ?>
<?php $component = $__componentOriginal159d6670770cb479b1921cea6416c26c; ?>
<?php unset($__componentOriginal159d6670770cb479b1921cea6416c26c); ?>
<?php endif; ?>
                        </div>
                    </div>
                    <h2 class="text-5xl lg:text-7xl font-black text-white mb-6 tracking-tighter uppercase leading-[0.85] drop-shadow-2xl">
                        Bengkel <br><span class="text-[#EA580C]">Onderdil</span> .
                    </h2>
                    <p class="text-lg text-gray-400 font-bold leading-relaxed max-w-md uppercase tracking-wide border-l-4 border-[#EA580C] pl-6">
                        Manajemen Stok Sparepart, Kasir POS & Laporan Bengkel Terintegrasi.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <span class="px-3 py-1.5 bg-white/10 backdrop-blur rounded-full text-[10px] font-black uppercase tracking-widest text-white border border-white/20">Stok Onderdil</span>
                        <span class="px-3 py-1.5 bg-[#EA580C] rounded-full text-[10px] font-black uppercase tracking-widest text-white">Kasir Bengkel</span>
                        <span class="px-3 py-1.5 bg-white/10 backdrop-blur rounded-full text-[10px] font-black uppercase tracking-widest text-white border border-white/20">Laporan</span>
                    </div>
                </div>

                
                <div class="absolute -bottom-40 -left-40 w-[500px] h-[500px] bg-[#EA580C] rounded-full blur-[150px] opacity-20 mix-blend-screen animate-pulse"></div>
            </div>

            
            <div class="w-full lg:w-1/2 bg-white dark:bg-[#0c0c0d] flex flex-col h-screen relative">
                
                <div class="absolute top-0 right-0 w-[300px] h-[300px] bg-[#EA580C]/5 rounded-full blur-[100px] pointer-events-none"></div>

                <div class="px-6 md:px-16 lg:px-24 pt-8 pb-4 shrink-0 flex items-center justify-between z-20">
                    <a href="<?php echo e(url('/')); ?>" class="inline-flex items-center gap-3 px-5 py-2.5 bg-gray-100 dark:bg-white/5 hover:bg-zinc-900 dark:hover:bg-[#EA580C] text-gray-500 hover:text-[#EA580C] dark:hover:text-white rounded-full transition-all duration-300 group shadow-sm hover:shadow-xl">
                        <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        <span class="text-[10px] font-black uppercase tracking-widest">Kembali</span>
                    </a>
                </div>

                
                <div class="flex-grow overflow-y-auto px-6 md:px-16 lg:px-24 flex flex-col z-10 custom-scrollbar">
                    <div class="m-auto w-full max-w-md py-8">
                        <?php echo e($slot); ?>

                    </div>
                </div>

                <div class="px-6 md:px-16 lg:px-24 pb-6 pt-4 shrink-0 flex flex-col sm:flex-row justify-between items-center gap-4 z-20">
                    <p class="text-[9px] text-gray-400 font-black uppercase tracking-widest">&copy; <?php echo e(date('Y')); ?> Bengkel Onderdil</p>
                    <div class="flex gap-6">
                        <a href="#" class="text-[9px] text-gray-400 font-black hover:text-[#EA580C] uppercase tracking-widest transition-colors">Stok</a>
                        <a href="#" class="text-[9px] text-gray-400 font-black hover:text-[#EA580C] uppercase tracking-widest transition-colors">Bengkel</a>
                    </div>
                </div>
            </div>
        </div>
        <?php app('livewire')->forceAssetInjection(); ?>
<?php echo app('flux')->scripts(); ?>

    </body>
</html>
<?php /**PATH C:\Users\Admin 3\Herd\bengkel\resources\views/components/layouts/auth/split.blade.php ENDPATH**/ ?>