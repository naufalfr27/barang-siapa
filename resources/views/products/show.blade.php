<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="space-y-4">
                    <div class="aspect-square w-full rounded-lg overflow-hidden bg-gray-100 border border-gray-200 relative">
                        @if ($product->productImages->isNotEmpty())
                            <img src="{{ asset('storage/' . $product->productImages->first()->image_url) }}" 
                                 alt="{{ $product->name }}" 
                                 class="w-full h-full object-cover"
                                 id="mainImage">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        @endif
                    </div>

                    @if ($product->productImages->count() > 1)
                        <div class="grid grid-cols-4 gap-2">
                            @foreach ($product->productImages as $image)
                                <button 
                                    data-img="{{ asset('storage/' . $image->image_url) }}"
                                    onclick="changeImage(this.dataset.img)" 
                                    class="aspect-square rounded-md overflow-hidden border border-gray-200 hover:border-indigo-500 focus:outline-none transition">
                                    
                                    <img src="{{ asset('storage/' . $image->image_url) }}" class="w-full h-full object-cover">

                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="flex flex-col h-full">
                    <div class="text-sm text-indigo-600 font-semibold uppercase tracking-wide">
                        {{ $product->category->name ?? 'Kategori Umum' }}
                    </div>

                    <h1 class="text-3xl font-bold text-gray-900 mt-2">{{ $product->name }}</h1>

                    <div class="text-2xl font-bold text-green-600 mt-4">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </div>

                    <div class="flex items-center mt-6 p-4 bg-gray-50 rounded-lg border border-gray-100">
                        <div class="flex-shrink-0 h-12 w-12 rounded-full overflow-hidden bg-gray-300 flex items-center justify-center border border-gray-200">
                            @if ($product->user->profile_picture)
                                <img src="{{ asset('storage/' . $product->user->profile_picture) }}" 
                                    alt="{{ $product->user->name }}" 
                                    class="w-full h-full object-cover">
                            @else
                                <span class="text-gray-600 font-bold text-xl">
                                    {{ substr($product->user->name, 0, 1) }}
                                </span>
                            @endif
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-900">Penjual:</p>
                            <p class="text-lg font-semibold text-gray-800">{{ $product->user->name }}</p>
                            <a href="{{ route('seller.show', $product->user) }}" class="text-sm text-indigo-600 hover:text-indigo-800">Lihat Profil</a>
                        </div>
                    </div>

                    <div class="mt-6 flex-grow">
                        <h3 class="text-lg font-semibold text-gray-900">Deskripsi Barang</h3>
                        <p class="mt-2 text-gray-600 leading-relaxed whitespace-pre-line">
                            {{ $product->description ?: 'Tidak ada deskripsi.' }}
                        </p>
                    </div>

                    <div class="mt-8 grid grid-cols-2 gap-4 border-t pt-6">
                        <button class="w-full flex items-center justify-center px-4 py-3 border border-gray-300 text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 md:py-4 md:text-lg md:px-10">
                            Chat Penjual
                        </button>
                        <form action="{{ route('carts.store', $product) }}" method="POST" class="w-full">
                            @csrf
                            <button type="submit" class="w-full flex items-center justify-center px-4 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 md:py-4 md:text-lg md:px-10">
                                + Keranjang
                            </button>
                        </form>
                        <button class="w-full flex items-center justify-center px-4 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 md:py-4 md:text-lg md:px-10">
                            Beli Sekarang
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        function changeImage(imageUrl) {
            document.getElementById('mainImage').src = imageUrl;
        }
    </script>
</x-app-layout>