<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>401 - Halaman Sedang Rapat SHU</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Noto Sans', 'ui-sans-serif', 'system-ui'],
                    }
                }
            }
        }
    </script>
    <style>
        .glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .animate-float {
            animation: float 5s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(2deg); }
        }
        .dot-pattern {
            background-image: radial-gradient(circle, currentColor 1px, transparent 1px);
            background-size: 30px 30px;
        }
    </style>
</head>
<body class="h-full bg-zinc-50 dark:bg-[#09090b] font-sans antialiased overflow-hidden transition-colors duration-500">
    
    <!-- Background Decor -->
    <div class="absolute inset-0 dot-pattern text-zinc-200 dark:text-zinc-900 opacity-50"></div>
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-blue-500/10 rounded-full blur-[120px]"></div>
    <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-indigo-600/10 rounded-full blur-[120px]"></div>

    <div class="flex min-h-full items-center justify-center p-6 relative">
        <div class="max-w-2xl w-full text-center space-y-10 relative z-10">
            
            <!-- Whimsical Illustration -->
            <div class="relative inline-block group">
                <div class="absolute inset-0 bg-blue-600/20 rounded-full blur-3xl scale-150 opacity-0 group-hover:opacity-100 transition-opacity duration-1000"></div>
                
                <div class="relative animate-float">
                    <!-- Custom Whimsical SVG: A "Searching" Magnifying Glass with a character -->
                    <svg class="w-48 h-48 mx-auto text-zinc-900 dark:text-white" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="100" cy="90" r="50" class="stroke-current" stroke-width="4" />
                        <path d="M135 125L170 160" class="stroke-current" stroke-width="8" stroke-linecap="round" />
                        <!-- Playful "Eyes" on the magnifying glass -->
                        <circle cx="85" cy="85" r="4" fill="currentColor" />
                        <circle cx="115" cy="85" r="4" fill="currentColor" />
                        <path d="M90 105C90 105 95 110 100 110C105 110 110 105 110 105" class="stroke-current" stroke-width="2" stroke-linecap="round" />
                        <!-- Flying "Paper/Invoice" elements -->
                        <rect x="150" y="40" width="15" height="20" rx="2" class="fill-blue-500/20 stroke-blue-500" stroke-width="1" transform="rotate(-15 150 40)" />
                        <rect x="40" y="50" width="12" height="15" rx="2" class="fill-indigo-500/20 stroke-indigo-500" stroke-width="1" transform="rotate(20 40 50)" />
                    </svg>
                </div>
            </div>

            <!-- Copywriting -->
            <div class="space-y-4">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-zinc-100 dark:bg-zinc-800 rounded-full border border-zinc-200 dark:border-zinc-700 mb-2">
                    <span class="flex h-2 w-2 rounded-full bg-red-500 animate-ping"></span>
                    <span class="text-[10px] font-black uppercase tracking-widest text-zinc-500">Error Code: 401</span>
                </div>
                
                <h1 class="text-4xl md:text-5xl font-black tracking-tighter text-zinc-900 dark:text-zinc-100 leading-tight">
                    Waduh! Halaman Ini <br> <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">Sedang Stock Opname.</span>
                </h1>
                
                <p class="text-zinc-500 dark:text-zinc-400 max-w-md mx-auto text-sm font-medium leading-relaxed">
                    Kami sudah cari di gudang, rak depan, sampai bawah meja kasir, tapi halaman yang Anda cari tidak ketemu. Mungkin sedang diretur atau sedang ikut rapat anggota?
                </p>
            </div>

            <!-- Actions -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-6">
                <button onclick="history.back()" class="w-full sm:w-auto h-14 px-8 rounded-2xl glass text-zinc-700 dark:text-zinc-300 font-bold text-sm hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-all flex items-center justify-center gap-2 group">
                    <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali Ke Belakang
                </button>
                <a href="/" class="w-full sm:w-auto h-14 px-10 rounded-2xl bg-zinc-900 dark:bg-white text-white dark:text-zinc-900 font-black uppercase text-xs tracking-widest hover:scale-[1.02] active:scale-95 transition-all shadow-2xl shadow-blue-500/10 flex items-center justify-center gap-2">
                    Pulang Ke Dashboard
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                </a>
            </div>

            <!-- Footer Branding -->
            <div class="pt-16 opacity-30 group">
                <div class="flex items-center justify-center gap-4 grayscale group-hover:grayscale-0 transition-all duration-500">
                    <p class="text-[10px] font-black uppercase tracking-[0.5em]">Maju Bersama ERP • Smart Cooperative</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Script Detect System Theme -->
    <script>
        if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
            document.documentElement.classList.add('dark');
        }
    </script>
</body>
</html>