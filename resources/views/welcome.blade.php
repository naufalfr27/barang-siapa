<x-app-layout>
    <div class="relative min-h-screen bg-gradient-to-b from-[#121212] via-[#0a0a0a] to-black text-white">
        
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-[-10%] right-[-5%] w-[600px] h-[600px] bg-brand-primary/10 rounded-full blur-[120px]"></div>
            <div class="absolute top-[30%] left-[-10%] w-[500px] h-[500px] bg-brand-magenta/5 rounded-full blur-[100px]"></div>
            <div class="absolute bottom-0 right-0 w-[800px] h-[400px] bg-brand-violet/5 rounded-full blur-[120px]"></div>
        </div>

        <div class="relative z-10">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

                <div class="pt-20 pb-24 lg:pt-32 lg:pb-40 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center px-4 sm:px-0">
                    
                    <div class="relative z-10">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/5 border border-white/10 text-brand-lilac text-xs font-bold uppercase tracking-wider mb-6 animate-pulse">
                            <span class="w-2 h-2 rounded-full bg-brand-magenta"></span>
                            Marketplace Terpercaya
                        </div>
                        
                        <h1 class="text-5xl lg:text-7xl font-extrabold text-white leading-tight mb-6">
                            Barang Bekas, <br>
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-violet to-brand-magenta">
                                Kualitas Emas.
                            </span>
                        </h1>
                        
                        <p class="text-lg text-gray-400 mb-8 max-w-xl leading-relaxed">
                            Temukan barang impian dengan harga miring atau jual barang tak terpakai jadi uang tunai. Aman, Cepat, dan Transparan.
                        </p>
                        
                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="#katalog" class="px-8 py-4 bg-gradient-to-r from-brand-primary to-brand-violet hover:to-brand-magenta text-white rounded-xl font-bold shadow-lg shadow-brand-primary/30 transition-all transform hover:-translate-y-1 text-center">
                                Mulai Belanja
                            </a>
                            @auth
                                <a href="{{ route('products.create') }}" class="px-8 py-4 bg-[#1A1A1A] hover:bg-[#222] text-white border border-white/10 hover:border-brand-violet rounded-xl font-bold transition-all text-center">
                                    Jual Barang
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="px-8 py-4 bg-[#1A1A1A] hover:bg-[#222] text-white border border-white/10 hover:border-brand-violet rounded-xl font-bold transition-all text-center">
                                    Daftar Sekarang
                                </a>
                            @endauth
                        </div>
                    </div>

                    <div class="relative hidden lg:block">
                        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[400px] h-[400px] bg-gradient-to-tr from-brand-violet to-brand-magenta rounded-full blur-[80px] opacity-40 animate-pulse"></div>
                        
                        <div class="absolute top-0 right-0 bg-[#161616]/80 backdrop-blur-xl border border-white/10 p-4 rounded-2xl shadow-2xl transform rotate-6 hover:rotate-0 transition-all duration-500 z-10 w-64">
                            <div class="h-32 bg-gradient-to-br from-gray-800 to-black rounded-lg mb-3 flex items-center justify-center">
                                <svg class="w-12 h-12 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div class="h-2 w-2/3 bg-white/10 rounded-full mb-2"></div>
                            <div class="h-2 w-1/2 bg-brand-magenta/50 rounded-full"></div>
                        </div>

                        <div class="relative bg-[#1A1A1A] border border-white/20 p-5 rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.5)] z-20 w-72 mx-auto">
                            <div class="flex justify-between items-center mb-4">
                                <div class="flex gap-2">
                                    <div class="w-3 h-3 rounded-full bg-red-500"></div>
                                    <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                                    <div class="w-3 h-3 rounded-full bg-green-500"></div>
                                </div>
                            </div>
                            <div class="h-40 bg-gradient-to-b from-[#222] to-black rounded-xl mb-4 flex items-center justify-center border border-white/5">
                                <span class="text-brand-lilac font-bold text-xl">Barang Siapa?</span>
                            </div>
                            <div class="space-y-2">
                                <div class="h-3 w-3/4 bg-white/20 rounded-full"></div>
                                <div class="h-3 w-1/2 bg-white/10 rounded-full"></div>
                                <div class="flex justify-between items-center mt-4">
                                    <div class="h-4 w-1/3 bg-brand-violet/40 rounded-full"></div>
                                    <div class="px-3 py-1 bg-brand-primary rounded-lg text-xs font-bold">Beli</div>
                                </div>
                            </div>
                        </div>

                        <div class="absolute bottom-[-20px] left-0 bg-[#161616]/80 backdrop-blur-xl border border-white/10 p-4 rounded-2xl shadow-2xl transform -rotate-6 hover:rotate-0 transition-all duration-500 z-30 w-64">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-8 h-8 rounded-full bg-white/10"></div>
                                <div>
                                    <div class="h-2 w-20 bg-white/20 rounded-full mb-1"></div>
                                    <div class="h-2 w-12 bg-white/10 rounded-full"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div id="katalog" class="flex items-center justify-between mb-10 px-4 sm:px-0 border-b border-white/5 pb-6 scroll-mt-24">
                    <div class="flex items-center gap-4">
                        <div class="w-1.5 h-10 bg-gradient-to-b from-brand-violet to-brand-magenta rounded-full shadow-[0_0_15px_rgba(210,45,194,0.5)]"></div>
                        <div>
                            <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">
                                Katalog Produk
                            </h1>
                            <p class="text-gray-400 text-sm mt-1">Temukan barang impianmu disini</p>
                        </div>
                    </div>
                    <div class="px-4 py-2 bg-white/5 rounded-full border border-white/10 backdrop-blur-sm">
                        <span class="text-sm text-brand-lilac font-medium">{{ $products->count() }} Barang Tersedia</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6 px-4 sm:px-0 pb-32">
                    @forelse ($products as $product)
                        <a href="{{ route('products.show', $product) }}" 
                           class="group relative flex flex-col bg-[#161616] rounded-2xl border border-white/5 overflow-hidden transition-all duration-300 hover:-translate-y-2 hover:shadow-[0_10px_40px_-10px_rgba(151,71,255,0.2)] hover:border-brand-violet/40">
                            <div class="relative aspect-[4/5] overflow-hidden bg-[#0a0a0a]">
                                @if ($product->productImages->isNotEmpty())
                                    <img src="{{ asset('storage/' . $product->productImages->first()->image_url) }}" 
                                         alt="{{ $product->name }}" 
                                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center bg-[#111] group-hover:bg-[#151515] transition-colors">
                                        <div class="p-4 rounded-full bg-white/5 mb-2">
                                            <svg class="w-8 h-8 text-gray-600 group-hover:text-brand-lilac transition-colors" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                            </svg>
                                        </div>
                                        <span class="text-xs text-gray-600 font-medium">No Image</span>
                                    </div>
                                @endif
                                <div class="absolute top-3 left-3">
                                    <span class="px-2.5 py-1 rounded-md bg-black/60 backdrop-blur-md border border-white/10 text-[10px] font-bold uppercase tracking-wider text-white shadow-lg">
                                        {{ $product->category->name ?? 'UMUM' }}
                                    </span>
                                </div>
                            </div>
                            <div class="p-5 flex flex-col flex-1 justify-between relative z-10 bg-[#161616]">
                                <div>
                                    <h3 class="text-base font-semibold text-gray-200 line-clamp-2 mb-2 group-hover:text-white transition-colors leading-snug">
                                        {{ $product->name }}
                                    </h3>
                                </div>
                                <div class="flex items-center justify-between mt-2 pt-3 border-t border-white/5">
                                    <p class="text-lg font-bold text-brand-magenta drop-shadow-[0_0_5px_rgba(210,45,194,0.3)]">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </p>
                                    <div class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center text-gray-400 group-hover:bg-brand-primary group-hover:text-white transition-all duration-300">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="col-span-full flex flex-col items-center justify-center py-20 px-4 text-center border-2 border-dashed border-white/10 rounded-3xl bg-white/5">
                            <div class="w-20 h-20 bg-[#1A1A1A] rounded-full flex items-center justify-center mb-4 shadow-xl ring-1 ring-white/10">
                                <svg class="w-10 h-10 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-2">Belum ada produk</h3>
                            <p class="text-gray-400 max-w-md mx-auto mb-6">
                                Sepertinya belum ada barang yang dipajang saat ini. Jadilah yang pertama menjual barang!
                            </p>
                            @auth
                            <a href="{{ route('products.create') }}" class="px-6 py-2.5 bg-brand-primary hover:bg-brand-violet text-white rounded-full font-medium transition-all shadow-lg shadow-brand-primary/30">
                                + Jual Barang
                            </a>
                            @endauth
                        </div>
                    @endforelse
                </div> 

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 py-16 border-t border-white/10 mb-20">
                    <div class="bg-[#161616] p-8 rounded-2xl border border-white/5 hover:border-brand-violet/30 transition-all group">
                        <div class="w-14 h-14 bg-[#0a0a0a] rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg border border-white/5">
                            <svg class="w-7 h-7 text-brand-violet" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">Terverifikasi</h3>
                        <p class="text-gray-400 leading-relaxed">Setiap barang yang masuk akan diverifikasi oleh tim kami untuk memastikan kualitas dan keamanan transaksi.</p>
                    </div>
                    
                    <div class="bg-[#161616] p-8 rounded-2xl border border-white/5 hover:border-brand-magenta/30 transition-all group">
                        <div class="w-14 h-14 bg-[#0a0a0a] rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg border border-white/5">
                            <svg class="w-7 h-7 text-brand-magenta" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">Proses Cepat</h3>
                        <p class="text-gray-400 leading-relaxed">Upload barang hitungan detik, dan temukan pembeli potensial dengan fitur pencarian yang optimal.</p>
                    </div>

                    <div class="bg-[#161616] p-8 rounded-2xl border border-white/5 hover:border-brand-primary/30 transition-all group">
                        <div class="w-14 h-14 bg-[#0a0a0a] rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg border border-white/5">
                            <svg class="w-7 h-7 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">Dukung Lokal</h3>
                        <p class="text-gray-400 leading-relaxed">Mendukung perputaran ekonomi barang bekas di komunitas sekitar dengan platform yang mudah digunakan.</p>
                    </div>
                </div>

            </div>
        </div> 

        <footer class="relative z-10 border-t border-white/10 bg-[#050505]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                    <div class="col-span-1 md:col-span-2">
                        <a href="/" class="flex items-center gap-2 mb-4">
                            <img src="{{ asset('logo.png') }}" alt="Logo" class="h-8 w-auto">
                        </a>
                        <p class="text-gray-500 max-w-sm leading-relaxed">
                            Platform jual beli barang bekas terpercaya dengan antarmuka modern. Jual barang tak terpakai, temukan harta karun baru.
                        </p>
                    </div>

                    <div>
                        <h4 class="text-white font-bold mb-4 uppercase tracking-wider text-sm">Navigasi</h4>
                        <ul class="space-y-3 text-gray-400">
                            <li><a href="{{ route('home') }}" class="hover:text-brand-violet transition-colors">Beranda</a></li>
                            <li><a href="#katalog" class="hover:text-brand-violet transition-colors">Katalog</a></li>
                            <li><a href="{{ route('products.create') }}" class="hover:text-brand-violet transition-colors">Jual Barang</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="text-white font-bold mb-4 uppercase tracking-wider text-sm">Akun</h4>
                        <ul class="space-y-3 text-gray-400">
                            @auth
                                <li><a href="{{ route('profile.edit') }}" class="hover:text-brand-magenta transition-colors">Pengaturan Profil</a></li>
                            @else
                                <li><a href="{{ route('login') }}" class="hover:text-brand-magenta transition-colors">Masuk</a></li>
                                <li><a href="{{ route('register') }}" class="hover:text-brand-magenta transition-colors">Daftar</a></li>
                            @endauth
                        </ul>
                    </div>
                </div>

                <div class="border-t border-white/5 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                    <p class="text-gray-600 text-sm">
                        &copy; {{ date('Y') }} BarangSiapa. All rights reserved.
                    </p>
                    <div class="flex gap-6 text-sm text-gray-600">
                        <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
                        <a href="#" class="hover:text-white transition-colors">Terms of Service</a>
                    </div>
                </div>
            </div>
        </footer>

    </div>
</x-app-layout>