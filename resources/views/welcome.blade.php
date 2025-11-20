<x-app-layout>
    
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <h1 class="text-2xl font-semibold text-gray-800 mb-6 px-4 sm:px-0">
                Katalog Produk
            </h1>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
        
                @forelse ($products as $product)
                    <a href="{{ route('products.show', $product) }}" class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden transition-all duration-200 hover:shadow-lg">
                        
                        @if ($product->productImages->isNotEmpty())
                            <img src="{{ asset('storage/' . $product->productImages->first()->image_url) }}" 
                                 alt="{{ $product->name }}" 
                                 class="w-full h-48 object-cover"> @else
                            <div class="w-full h-48 bg-gray-100 flex items-center justify-center">
                                <svg class="w-12 h-12 text-gray-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                </svg>
                            </div>
                        @endif

                        <div class="p-4">
                            <h3 class="text-sm font-semibold text-gray-900 line-clamp-2 h-10">
                                {{ $product->name }}
                            </h3>

                            <p class="text-xs text-gray-500 uppercase font-bold tracking-wide mb-1">
                                {{ $product->category->name ?? 'Umum' }}
                            </p>
                                                    
                            <p class="text-base font-bold text-green-600 mt-2">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </p>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
                        <p class="text-gray-500">
                            Belum ada produk.
                        </p>
                    </div>
                @endforelse

            </div> </div>
    </div> </x-app-layout>