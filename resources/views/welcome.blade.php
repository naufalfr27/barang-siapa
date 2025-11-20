<x-app-layout>
    <div class="relative min-h-screen bg-gradient-to-b from-[#121212] via-[#0a0a0a] to-black">
        
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-[20%] -right-[10%] w-[700px] h-[700px] bg-brand-primary/10 rounded-full blur-[120px]"></div>
            <div class="absolute -bottom-[20%] -left-[10%] w-[700px] h-[700px] bg-brand-magenta/5 rounded-full blur-[120px]"></div>
        </div>

        <div class="relative z-10 py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <div class="flex items-center justify-between mb-10 px-4 sm:px-0 border-b border-white/5 pb-6">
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

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6 px-4 sm:px-0 pb-20">
            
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
                                    
                                    <div class="flex items-center gap-2 mb-3">
                                        <span class="relative flex h-2 w-2">
                                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                          <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                                        </span>
                                        <span class="text-xs text-gray-500 truncate">Stok Tersedia</span>
                                    </div>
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
            </div>
        </div> 
    </div>
</x-app-layout>

