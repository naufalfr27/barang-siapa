<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Verifikasi Produk') }}
            </h2>
            <a href="{{ route('admin.products.index') }}" class="text-sm text-gray-600 hover:text-gray-900">
                &larr; Kembali ke Antrian
            </a>
        </div>
    </x-slot>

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
                                <button data-img="{{ asset('storage/' . $image->image_url) }}"
                                        onclick="changeImage(this.dataset.img)" 
                                        class="aspect-square rounded-md overflow-hidden border border-gray-200 hover:border-indigo-500 focus:outline-none transition">
                                    <img src="{{ asset('storage/' . $image->image_url) }}" 
                                         class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="flex flex-col h-full">
                    
                    <div class="mb-4">
                        <span class="px-3 py-1 text-xs font-bold text-yellow-800 bg-yellow-100 rounded-full uppercase tracking-wide">
                            Status: {{ $product->status }}
                        </span>
                    </div>

                    <div class="text-sm text-indigo-600 font-semibold uppercase tracking-wide">
                        {{ $product->category->name ?? 'Kategori Umum' }}
                    </div>

                    <h1 class="text-3xl font-bold text-gray-900 mt-2">{{ $product->name }}</h1>
                    <div class="text-2xl font-bold text-gray-700 mt-2">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </div>

                    <div class="flex items-center mt-6 p-4 bg-gray-50 rounded-lg border border-gray-100">
                        <div class="flex-shrink-0 h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-bold">
                            {{ substr($product->user->name, 0, 1) }}
                        </div>
                        <div class="ml-3">
                            <p class="text-xs text-gray-500 uppercase font-bold">Dijual Oleh</p>
                            <p class="text-sm font-bold text-gray-800">{{ $product->user->name }}</p>
                            <p class="text-xs text-gray-500">{{ $product->user->email }}</p>
                        </div>
                    </div>

                    <div class="mt-6 flex-grow">
                        <h3 class="text-sm font-bold text-gray-900 uppercase border-b pb-1 mb-2">Deskripsi</h3>
                        <p class="text-gray-600 text-sm leading-relaxed whitespace-pre-line">
                            {{ $product->description ?: 'Tidak ada deskripsi.' }}
                        </p>
                    </div>

                    <div class="mt-8 pt-6 border-t border-gray-100 grid grid-cols-2 gap-4">
                        
                        <form action="{{ route('admin.products.approve', $product) }}" method="POST" class="w-full">
                            @csrf
                            <button type="submit" onclick="return confirm('Yakin ingin menyetujui barang ini? Barang akan langsung tampil di katalog.')"
                                    class="w-full flex items-center justify-center px-4 py-3 border border-transparent text-base font-medium rounded-md text-white bg-green-600 hover:bg-green-700 transition shadow-sm">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Setujui (Approve)
                            </button>
                        </form>

                        <form action="{{ route('admin.products.reject', $product) }}" method="POST" class="w-full">
                            @csrf
                            <button type="submit" onclick="return confirm('Yakin ingin menolak barang ini?')"
                                    class="w-full flex items-center justify-center px-4 py-3 border border-transparent text-base font-medium rounded-md text-white bg-red-600 hover:bg-red-700 transition shadow-sm">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                Tolak (Reject)
                            </button>
                        </form>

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