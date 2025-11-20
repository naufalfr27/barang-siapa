<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Antrian Verifikasi Produk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-700 border border-green-200 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

                @forelse($products as $product)
                    <a href="{{ route('admin.products.show', $product) }}" class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden flex flex-col hover:shadow-md transition-shadow duration-200">
                        
                        <div class="px-4 py-3 bg-gray-50 border-b border-gray-100 flex items-center justify-between">
                            <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Penjual</span>
                            <span class="text-sm font-medium text-indigo-600 truncate max-w-[120px]">
                                {{ $product->user->name }}
                            </span>
                        </div>

                        <div class="relative h-48 bg-gray-200">
                            @if ($product->productImages->isNotEmpty())
                                <img src="{{ asset('storage/' . $product->productImages->first()->image_url) }}" 
                                     alt="{{ $product->name }}" 
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                    <svg class="w-12 h-12" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                                </div>
                            @endif
                        </div>

                        <div class="p-4 flex-grow">
                            <p class="text-xs text-gray-500 uppercase font-bold mb-1">
                                {{ $product->category->name ?? 'Umum' }}
                            </p>

                            <h3 class="text-sm font-bold text-gray-900 line-clamp-2 mb-2 h-10">
                                {{ $product->name }}
                            </h3>

                            <p class="text-lg font-bold text-green-600">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </p>
                        </div>
                        
                        <div class="bg-yellow-50 px-4 py-2 border-t border-yellow-100 text-center">
                            <span class="text-xs font-bold text-yellow-700 uppercase">
                                Perlu Verifikasi
                            </span>
                        </div>

                    </a>
                @empty
                    <div class="col-span-full bg-white rounded-lg shadow-sm p-12 text-center">
                        <div class="mx-auto h-12 w-12 text-gray-400">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada antrian</h3>
                        <p class="mt-1 text-sm text-gray-500">Semua produk sudah diverifikasi.</p>
                    </div>
                @endforelse

            </div>

        </div>
    </div>
</x-app-layout>