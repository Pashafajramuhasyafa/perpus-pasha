<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Perpustakaan Pasha | Modern Library</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600;700&display=swap" rel="stylesheet">

        <!-- Styles / Scripts -->
        {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}

        <style>
            body {
                font-family: 'Instrument Sans', sans-serif;
                background-color: #030305;
                color: #ffffff;
                overflow-x: hidden;
                margin: 0;
            }

            .mesh-background {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                z-index: -1;
                background: 
                    radial-gradient(circle at 10% 20%, rgba(37, 99, 235, 0.15) 0%, transparent 40%),
                    radial-gradient(circle at 90% 10%, rgba(139, 92, 246, 0.1) 0%, transparent 40%),
                    radial-gradient(circle at 50% 50%, rgba(0, 0, 0, 1) 0%, transparent 100%),
                    #030305;
            }

            .mesh-background::after {
                content: "";
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)'/%3E%3C/svg%3E");
                opacity: 0.03;
                pointer-events: none;
            }

            .glass {
                background: rgba(255, 255, 255, 0.03);
                backdrop-filter: blur(24px);
                -webkit-backdrop-filter: blur(24px);
                border: 1px solid rgba(255, 255, 255, 0.08);
                box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            }

            .glass-hover:hover {
                background: rgba(255, 255, 255, 0.06);
                border-color: rgba(255, 255, 255, 0.15);
            }

            .btn-primary {
                background: linear-gradient(135deg, #3b82f6, #8b5cf6);
                color: white;
                position: relative;
                overflow: hidden;
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .btn-primary::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
                transition: 0.6s;
            }

            .btn-primary:hover::before {
                left: 100%;
            }

            .btn-primary:hover {
                transform: translateY(-2px) scale(1.02);
                box-shadow: 0 10px 40px -10px rgba(59, 130, 246, 0.6);
            }

            .text-gradient {
                background: linear-gradient(135deg, #60a5fa 0%, #a78bfa 50%, #f472b6 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                display: inline-block;
            }

            .card-3d {
                transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.4s ease;
                transform-style: preserve-3d;
            }

            .card-3d:hover {
                transform: translateY(-12px) rotateX(4deg) rotateY(-2deg);
                box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.6);
            }

            .glow {
                box-shadow: 0 0 20px rgba(59, 130, 246, 0.3);
            }

            .glow-purple {
                box-shadow: 0 0 20px rgba(139, 92, 246, 0.3);
            }

            @keyframes float {
                0% { transform: translateY(0px) rotate(0deg); }
                50% { transform: translateY(-20px) rotate(2deg); }
                100% { transform: translateY(0px) rotate(0deg); }
            }

            .animate-float {
                animation: float 10s ease-in-out infinite;
            }

            /* Search Bar Focus Animation */
            .search-container:focus-within {
                border-color: rgba(59, 130, 246, 0.5);
                box-shadow: 0 0 30px rgba(59, 130, 246, 0.2);
                transform: scale(1.01);
            }

            /* Custom scrollbar */
            ::-webkit-scrollbar { width: 8px; }
            ::-webkit-scrollbar-track { background: #030305; }
            ::-webkit-scrollbar-thumb { background: #222; border-radius: 10px; }
            ::-webkit-scrollbar-thumb:hover { background: #333; }

            /* Book Realism Effects */
            .book-container {
                perspective: 1000px;
                display: flex;
                justify-content: center;
                padding: 2rem 0;
            }

            .book-cover {
                width: 160px;
                height: 240px;
                background: #1e1e24;
                border-radius: 4px 12px 12px 4px;
                position: relative;
                transform-style: preserve-3d;
                transition: transform 0.6s cubic-bezier(0.23, 1, 0.32, 1);
                box-shadow: 
                    5px 5px 15px rgba(0,0,0,0.5),
                    -2px 0 5px rgba(255,255,255,0.05);
            }

            .book-spine {
                position: absolute;
                left: 0;
                top: 0;
                width: 25px;
                height: 100%;
                background: rgba(0,0,0,0.3);
                border-radius: 4px 0 0 4px;
                box-shadow: inset -2px 0 5px rgba(0,0,0,0.2);
            }

            .book-container:hover .book-cover {
                transform: rotateY(-25deg) translateX(10px);
            }

            /* Dashboard Tabs */
            .tab-btn {
                padding: 0.75rem 1.5rem;
                border-radius: 1rem;
                font-size: 0.875rem;
                font-weight: 600;
                color: rgba(255,255,255,0.4);
                transition: all 0.3s;
                cursor: pointer;
                border: 1px solid transparent;
            }

            .tab-btn.active {
                background: rgba(59, 130, 246, 0.1);
                color: #60a5fa;
                border-color: rgba(59, 130, 246, 0.3);
            }

            /* Horizontal Scroll Navigation */
            .horizontal-scroll {
                display: flex;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                gap: 1.5rem;
                padding-bottom: 2rem;
                -ms-overflow-style: none;
                scrollbar-width: none;
            }

            .horizontal-scroll::-webkit-scrollbar {
                display: none;
            }

            .scroll-item {
                flex: 0 0 calc(50% - 1.5rem);
                scroll-snap-align: start;
            }

            @media (min-width: 1024px) {
                .scroll-item { flex: 0 0 calc(25% - 1.5rem); }
            }

            /* Quick View Overlay */
            .quick-view {
                position: absolute;
                inset: 0;
                background: rgba(0,0,0,0.8);
                backdrop-filter: blur(8px);
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                opacity: 0;
                transition: opacity 0.3s;
                border-radius: 12px;
                padding: 1.5rem;
                text-align: center;
            }

            .book-container:hover .quick-view {
                opacity: 1;
            }

            /* Utility classes */
            .flex { display: flex; }
            .flex-col { flex-direction: column; }
            .items-center { align-items: center; }
            .justify-between { justify-content: space-between; }
            .justify-center { justify-content: center; }
            .max-w-7xl { max-width: 80rem; margin-left: auto; margin-right: auto; }
            .p-4 { padding: 1rem; }
            .p-6 { padding: 1.5rem; }
            .p-8 { padding: 2rem; }
            .py-4 { padding-top: 1rem; padding-bottom: 1rem; }
            .py-12 { padding-top: 3rem; padding-bottom: 3rem; }
            .py-20 { padding-top: 5rem; padding-bottom: 5rem; }
            .px-6 { padding-left: 1.5rem; padding-right: 1.5rem; }
            .pt-32 { padding-top: 8rem; }
            .pb-20 { padding-bottom: 5rem; }
            .mt-8 { margin-top: 2rem; }
            .mb-4 { margin-bottom: 1rem; }
            .mb-8 { margin-bottom: 2rem; }
            .mb-12 { margin-bottom: 3.5rem; }
            .space-x-4 > * + * { margin-left: 1rem; }
            .space-x-8 > * + * { margin-left: 2rem; }
            .space-y-4 > * + * { margin-top: 1rem; }
            .rounded-xl { border-radius: 0.75rem; }
            .rounded-2xl { border-radius: 1rem; }
            .rounded-3xl { border-radius: 1.5rem; }
            .rounded-full { border-radius: 9999px; }
            .font-bold { font-weight: 700; }
            .font-semibold { font-weight: 600; }
            .text-sm { font-size: 0.875rem; }
            .text-lg { font-size: 1.125rem; }
            .text-xl { font-size: 1.25rem; }
            .text-4xl { font-size: 2.25rem; }
            .text-5xl { font-size: 3rem; }
            .text-center { text-align: center; }
            .text-white\/40 { color: rgba(255, 255, 255, 0.4); }
            .text-white\/50 { color: rgba(255, 255, 255, 0.5); }
            .text-white\/60 { color: rgba(255, 255, 255, 0.6); }
            .text-blue-400 { color: #60a5fa; }
            .grid { display: grid; }
            .gap-8 { gap: 2rem; }
            .w-full { width: 100%; }
            .relative { position: relative; }
            .absolute { position: absolute; }
            .overflow-hidden { overflow: hidden; }
            .uppercase { text-transform: uppercase; }
            .tracking-widest { letter-spacing: 0.1em; }
            
            @media (min-width: 768px) {
                .md\:grid-cols-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
                .md\:grid-cols-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
                .md\:grid-cols-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
                .md\:flex-row { flex-direction: row; }
            }
        </style>
    </head>
    <body class="antialiased">
        <div class="mesh-background"></div>

        <!-- Navigation -->
        <nav class="fixed top-0 left-0 w-full z-50 glass border-b border-white/5 px-6 py-4">
            <div class="max-w-7xl mx-auto flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center glow">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <span class="text-xl font-bold tracking-tight">Perpus Pasha</span>
                </div>
                
                <div class="hidden md:flex items-center space-x-8 text-sm font-medium text-white/70">
                    <a href="#" class="hover:text-white transition-colors">Beranda</a>
                    <a href="#" class="hover:text-white transition-colors">Koleksi</a>
                    <a href="#" class="hover:text-white transition-colors">Layanan</a>
                    <a href="#" class="hover:text-white transition-colors">Tentang</a>
                </div>

                <div class="flex items-center space-x-4">
                    <button class="px-5 py-2 rounded-full text-sm font-semibold glass hover:bg-white/10 transition-all">Masuk</button>
                    <button class="px-5 py-2 rounded-full text-sm font-semibold bg-blue-600 hover:bg-blue-500 transition-all glow">Daftar</button>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <header class="relative pt-32 pb-20 px-6 overflow-hidden">
            <div class="max-w-7xl mx-auto flex flex-col items-center text-center">
                <div class="inline-flex items-center px-4 py-1.5 rounded-full glass border border-white/10 text-xs font-semibold text-blue-400 mb-8 animate-float">
                    <span class="mr-2">✨</span> Memperkenalkan Katalog Digital 2.0
                </div>
                <h1 class="text-5xl md:text-7xl font-bold leading-tight mb-8">
                    Temukan Pengetahuan <br>
                    di <span class="text-gradient">Ujung Jari Anda</span>
                </h1>
                <p class="max-w-2xl text-lg text-white/50 mb-10 leading-relaxed">
                    Akses koleksi buku terbaik, riset terbaru, dan materi pembelajaran interaktif. Dirancang untuk pembaca modern yang menghargai kualitas.
                </p>
                
                <!-- Advanced Search Bar -->
                <div class="w-full max-w-2xl relative group mb-12">
                    <div class="absolute -inset-1 bg-gradient-to-r from-blue-600/30 to-purple-600/30 rounded-2xl blur opacity-25 group-hover:opacity-100 transition duration-1000"></div>
                    <div class="relative flex items-center glass search-container rounded-2xl p-2 transition-all duration-300">
                        <div class="pl-4 pr-2">
                            <svg class="w-6 h-6 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" placeholder="Cari buku, penulis, atau genre..." class="w-full bg-transparent border-none text-white focus:outline-none py-3 px-2 placeholder:text-white/20">
                        <button class="btn-primary px-8 py-3 rounded-xl font-bold text-sm hidden sm:block">
                            Cari
                        </button>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row items-center space-y-4 sm:space-y-0 sm:space-x-6">
                    <button class="btn-primary px-8 py-4 rounded-full font-bold">
                        Jelajahi Koleksi
                    </button>
                    <button class="px-8 py-4 glass glass-hover text-white font-semibold rounded-full transition-all">
                        Cara Bergabung
                    </button>
                </div>
            </div>
        </header>

        <!-- Stats Section -->
        <section class="py-12 px-6">
            <div class="max-w-7xl mx-auto">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8">
                    <div class="glass p-8 rounded-3xl text-center">
                        <div class="text-3xl font-bold text-gradient mb-1">15K+</div>
                        <div class="text-xs uppercase tracking-widest text-white/40">Koleksi Buku</div>
                    </div>
                    <div class="glass p-8 rounded-3xl text-center">
                        <div class="text-3xl font-bold text-gradient mb-1">8K+</div>
                        <div class="text-xs uppercase tracking-widest text-white/40">Anggota Aktif</div>
                    </div>
                    <div class="glass p-8 rounded-3xl text-center">
                        <div class="text-3xl font-bold text-gradient mb-1">200+</div>
                        <div class="text-xs uppercase tracking-widest text-white/40">Penulis</div>
                    </div>
                    <div class="glass p-8 rounded-3xl text-center">
                        <div class="text-3xl font-bold text-gradient mb-1">24/7</div>
                        <div class="text-xs uppercase tracking-widest text-white/40">Akses Digital</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Categories Section -->
        <section class="py-20 px-6">
            <div class="max-w-7xl mx-auto">
                <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
                    <div class="text-left">
                        <h2 class="text-4xl font-bold mb-4">Kategori Populer</h2>
                        <p class="text-white/50">Pilih topik yang paling Anda minati</p>
                    </div>
                    <a href="#" class="text-blue-400 font-semibold flex items-center hover:underline">
                        Lihat Semua <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
                
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach (['Teknologi', 'Sains', 'Sejarah', 'Fiksi'] as $cat)
                    <div class="glass glass-hover p-6 rounded-3xl flex items-center space-x-4 cursor-pointer group transition-all">
                        <div class="w-12 h-12 bg-white/5 rounded-2xl flex items-center justify-center group-hover:bg-blue-600/20 transition-all">
                            <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253" />
                            </svg>
                        </div>
                        <span class="font-bold">{{ $cat }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Dashboard Book Selection -->
        <section class="py-20 px-6">
            <div class="max-w-7xl mx-auto">
                <!-- Header & Tabs -->
                <div class="flex flex-col md:flex-row justify-between items-center mb-12 gap-8">
                    <div class="text-left">
                        <h2 class="text-4xl font-bold mb-2">Koleksi Digital</h2>
                        <p class="text-white/50">Jelajahi perpustakaan pribadi Anda</p>
                    </div>
                    
                    <div class="flex glass p-1 rounded-2xl overflow-hidden">
                        <button class="tab-btn active">Semua</button>
                        <button class="tab-btn">Populer</button>
                        <button class="tab-btn">Terbaru</button>
                        <button class="tab-btn">Favorit</button>
                    </div>
                </div>

                <!-- New Arrivals Horizontal Scroll -->
                <div class="mb-20">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-xl font-bold flex items-center">
                            <span class="w-2 h-8 bg-blue-600 rounded-full mr-4"></span>
                            Buku Terbaru Minggu Ini
                        </h3>
                        <div class="flex space-x-2">
                            <button class="w-10 h-10 glass rounded-full flex items-center justify-center hover:bg-white/10 transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button class="w-10 h-10 glass rounded-full flex items-center justify-center hover:bg-white/10 transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                    
                    <div class="horizontal-scroll">
                        @foreach ([
                            ['title' => 'Beyond Earth', 'color' => '#1e3a8a'],
                            ['title' => 'Code Zen', 'color' => '#312e81'],
                            ['title' => 'Future Minds', 'color' => '#4c1d95'],
                            ['title' => 'Deep Logic', 'color' => '#5b21b6'],
                            ['title' => 'Cyber Era', 'color' => '#1e40af']
                        ] as $new)
                        <div class="scroll-item">
                            <div class="glass p-6 rounded-[2.5rem] flex flex-col items-center">
                                <div class="book-container">
                                    <div class="book-cover" style="background: {{ $new['color'] }}">
                                        <div class="book-spine"></div>
                                        <div class="absolute inset-0 flex items-center justify-center p-4">
                                            <div class="text-[10px] uppercase tracking-tighter font-bold text-center text-white/40">
                                                {{ $new['title'] }}
                                            </div>
                                        </div>
                                        <div class="quick-view">
                                            <div class="text-xs font-bold mb-2">320 Halaman</div>
                                            <div class="text-[10px] text-white/60 mb-4">Ringkasan singkat tentang eksplorasi masa depan...</div>
                                            <button class="btn-primary px-4 py-2 rounded-lg text-[10px] font-bold">Detail</button>
                                        </div>
                                    </div>
                                </div>
                                <h4 class="font-bold text-sm mt-4 text-center">{{ $new['title'] }}</h4>
                                <p class="text-[10px] text-white/40">Oleh V. Marshall</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Featured Grid -->
                <div class="text-center mb-12">
                    <h3 class="text-2xl font-bold mb-2">Rekomendasi Utama</h3>
                    <div class="w-20 h-1 bg-gradient-to-r from-blue-600 to-purple-600 mx-auto rounded-full"></div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @php
                        $books = [
                            ['title' => 'Digital Frontier', 'author' => 'Alex Rivera', 'cat' => 'Teknologi', 'color' => '#172554'],
                            ['title' => 'Modern Stoic', 'author' => 'Marcus Chen', 'cat' => 'Filosofi', 'color' => '#1e1b4b'],
                            ['title' => 'Quantum World', 'author' => 'Sarah Vane', 'cat' => 'Sains', 'color' => '#2e1065'],
                            ['title' => 'Lost Empires', 'author' => 'Ahmad Pasha', 'cat' => 'Sejarah', 'color' => '#4c1d95']
                        ];
                    @endphp
                    @foreach ($books as $index => $book)
                    <div class="glass glass-hover rounded-[3rem] p-4 flex flex-col group transition-all duration-500">
                        <div class="book-container bg-white/[0.02] rounded-[2.5rem] mb-6">
                            <div class="book-cover" style="background: {{ $book['color'] }}">
                                <div class="book-spine"></div>
                                <div class="absolute inset-0 flex items-center justify-center p-6">
                                     <svg class="w-12 h-12 text-white/5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/></svg>
                                </div>
                                <div class="quick-view">
                                    <h5 class="text-xs font-bold mb-1">{{ $book['title'] }}</h5>
                                    <div class="flex items-center space-x-1 mb-4">
                                        @for($i=0;$i<5;$i++)
                                        <svg class="w-2 h-2 text-yellow-500 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @endfor
                                    </div>
                                    <button class="btn-primary w-full py-2 rounded-xl text-[10px] font-bold">Buka Buku</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="px-4 pb-4">
                            <div class="text-[10px] font-bold text-blue-400 uppercase tracking-widest mb-1">{{ $book['cat'] }}</div>
                            <h4 class="font-bold text-lg leading-tight mb-2">{{ $book['title'] }}</h4>
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-white/30">{{ $book['author'] }}</span>
                                <button class="w-8 h-8 glass rounded-lg flex items-center justify-center group-hover:bg-blue-600 transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 px-6">
            <div class="max-w-5xl mx-auto relative">
                <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-purple-600 rounded-[3rem] blur opacity-20"></div>
                <div class="relative glass rounded-[3.5rem] p-12 md:p-20 text-center overflow-hidden">
                    <div class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/4 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl"></div>
                    <h2 class="text-4xl md:text-5xl font-bold mb-6">Siap untuk Membaca?</h2>
                    <p class="text-lg text-white/50 mb-10 max-w-xl mx-auto">
                        Bergabunglah dengan komunitas pembaca kami dan nikmati akses tanpa batas ke portal pengetahuan tercanggih.
                    </p>
                    <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                        <button class="btn-primary px-12 py-4 rounded-full font-bold">Daftar Sekarang</button>
                        <button class="px-12 py-4 glass glass-hover text-white font-semibold rounded-full">Hubungi Admin</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="py-12 border-t border-white/5 px-6">
            <div class="max-w-7xl mx-auto flex flex-col md:row justify-between items-center space-y-6 md:space-y-0">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <span class="font-bold">Perpus Pasha</span>
                </div>
                <div class="flex space-x-6 text-sm text-white/40">
                    <a href="#" class="hover:text-white">Kebijakan Privasi</a>
                    <a href="#" class="hover:text-white">Syarat & Ketentuan</a>
                    <a href="#" class="hover:text-white">Hubungi Kami</a>
                </div>
                <div class="text-sm text-white/30">
                    &copy; {{ date('Y') }} Perpustakaan Pasha. All rights reserved.
                </div>
            </div>
        </footer>
    </body>
</html>
