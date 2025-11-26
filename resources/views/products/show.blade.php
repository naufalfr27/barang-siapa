<x-app-layout>
    <div class="relative min-h-screen bg-gradient-to-b from-[#121212] via-[#0a0a0a] to-black text-white">

        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-20 left-0 w-[500px] h-[500px] bg-brand-primary/5 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-brand-magenta/5 rounded-full blur-[120px]">
            </div>
        </div>

        <div class="relative z-10 py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

                    <div class="space-y-4">
                        <div
                            class="relative aspect-square w-full rounded-3xl overflow-hidden bg-[#161616] border border-white/10 shadow-2xl group">
                            @if ($product->productImages->isNotEmpty())
                                <img id="mainImage"
                                    src="{{ asset('storage/' . $product->productImages->first()->image_url) }}"
                                    alt="{{ $product->name }}"
                                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            @else
                                <div
                                    class="w-full h-full flex flex-col items-center justify-center bg-[#161616] text-gray-600">
                                    <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    <span class="text-sm mt-2">Tidak ada gambar</span>
                                </div>
                            @endif
                        </div>

                        @if ($product->productImages->count() > 1)
                            <div class="grid grid-cols-4 gap-3">
                                @foreach ($product->productImages as $image)
                                    <button data-img="{{ asset('storage/' . $image->image_url) }}"
                                        onclick="changeImage(this.dataset.img)"
                                        class="aspect-square rounded-xl overflow-hidden border border-white/10 hover:border-brand-violet transition-all focus:outline-none focus:ring-2 focus:ring-brand-violet opacity-70 hover:opacity-100">
                                        <img src="{{ asset('storage/' . $image->image_url) }}"
                                            class="w-full h-full object-cover">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="flex flex-col h-full">

                        <div class="mb-6 border-b border-white/10 pb-6">
                            <div class="text-sm text-brand-violet font-bold uppercase tracking-widest mb-2">
                                {{ $product->category->name ?? 'Kategori Umum' }}
                            </div>

                            <h1 class="text-3xl md:text-4xl font-bold text-white mb-4 leading-tight">
                                {{ $product->name }}
                            </h1>

                            <div
                                class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-brand-violet to-brand-magenta">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </div>
                        </div>

                        <div
                            class="flex items-center gap-4 bg-[#1A1A1A] border border-white/5 p-4 rounded-xl mb-8 hover:bg-[#222] transition-colors group cursor-pointer">
                            <div
                                class="flex-shrink-0 h-12 w-12 rounded-full overflow-hidden bg-gradient-to-br from-brand-primary to-brand-violet flex items-center justify-center border border-white/10 shadow-lg">
                                @if ($product->user->profile_picture)
                                    <img src="{{ asset('storage/' . $product->user->profile_picture) }}"
                                        alt="{{ $product->user->name }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-white font-bold text-lg">
                                        {{ substr($product->user->name, 0, 1) }}
                                    </span>
                                @endif
                            </div>
                            <div class="flex-grow">
                                <p class="text-sm text-gray-400 group-hover:text-brand-lilac transition-colors">Penjual
                                </p>
                                <p class="text-lg font-bold text-white">{{ $product->user->name }}</p>
                                <div class="flex items-center gap-1 text-xs mt-0.5">
                                    <svg class="w-3 h-3 text-yellow-400 fill-current" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                    <span class="font-bold text-gray-700">{{ number_format($product->user->averageRating(), 1) }}</span>
                                    <span class="text-gray-500">({{ $product->user->reviewCount() }} ulasan)</span>
                                </div>
                            </div>
                            <a href="{{ route('seller.show', $product->user) }}"
                                class="text-sm font-medium text-brand-violet hover:text-brand-magenta transition-colors">
                                Lihat Profil &rarr;
                            </a>
                        </div>

                        <div class="mb-8 flex-grow">
                            <h3 class="text-lg font-semibold text-white mb-3">Deskripsi Barang</h3>
                            <div
                                class="prose prose-invert prose-sm max-w-none text-gray-400 leading-relaxed whitespace-pre-line">
                                {{ $product->description ?: 'Tidak ada deskripsi.' }}
                            </div>
                        </div>

                        <div class="mt-auto grid grid-cols-1 md:grid-cols-2 gap-4 pt-6 border-t border-white/10">
                            @if($product->user_id !== Auth::id())
                                <a href="{{ route('chat.start', $product) }}" 
                                class="w-full flex items-center justify-center px-4 py-4 border border-white/10 text-base font-bold rounded-xl text-gray-300 bg-[#222] hover:bg-[#333] hover:text-white hover:border-brand-violet transition-all duration-300 md:col-span-2 lg:col-span-1 decoration-transparent">
                                Chat Penjual
                                </a>
                            @endif

                            <form action="{{ route('carts.store', $product) }}" method="POST"
                                class="w-full md:col-span-2 lg:col-span-1">
                                @csrf
                                <button type="submit"
                                    class="w-full flex items-center justify-center px-4 py-4 border border-transparent text-base font-bold rounded-xl text-white bg-gradient-to-r from-brand-primary to-brand-violet hover:to-brand-magenta shadow-[0_0_20px_rgba(79,8,223,0.4)] hover:shadow-[0_0_30px_rgba(151,71,255,0.6)] transform hover:-translate-y-1 transition-all duration-300">
                                    + Keranjang
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        function changeImage(imageUrl) {
            const mainImage = document.getElementById('mainImage');
            // Efek fade sederhana
            mainImage.style.opacity = '0';
            setTimeout(() => {
                mainImage.src = imageUrl;
                mainImage.style.opacity = '1';
            }, 200);
        }
    </script>
</x-app-layout>