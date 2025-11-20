<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="w-full"> <header class="mb-6">
                        <h2 class="text-lg font-medium text-gray-900">
                            {{ __('Barang Jualan Saya') }}
                        </h2>
                        <p class="mt-1 text-sm text-gray-600">
                            {{ __("Kelola daftar barang yang sedang Anda jual di sini.") }}
                        </p>
                    </header>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                        @forelse ($user->products as $product)
                            <div class="bg-white rounded-lg border border-gray-200 overflow-hidden flex flex-col relative group">
                                
                                <a href="{{ route('products.show', $product) }}" class="block relative h-48 bg-gray-100">
                                    @if ($product->productImages->isNotEmpty())
                                        <img src="{{ asset('storage/' . $product->productImages->first()->image_url) }}" 
                                             class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </div>
                                    @endif

                                    <div class="absolute top-2 right-2">
                                        @if($product->status == 'approved')
                                            <span class="px-2 py-1 text-xs font-bold rounded bg-green-100 text-green-800 shadow-sm">
                                                Tayang
                                            </span>
                                        @elseif($product->status == 'pending')
                                            <span class="px-2 py-1 text-xs font-bold rounded bg-yellow-100 text-yellow-800 shadow-sm">
                                                Menunggu Verifikasi
                                            </span>
                                        @elseif($product->status == 'rejected')
                                            <span class="px-2 py-1 text-xs font-bold rounded bg-red-100 text-red-800 shadow-sm">
                                                Ditolak
                                            </span>
                                        @elseif($product->status == 'sold')
                                            <span class="px-2 py-1 text-xs font-bold rounded bg-gray-800 text-white shadow-sm">
                                                Terjual
                                            </span>
                                        @endif
                                    </div>
                                </a>

                                <div class="p-4 flex-grow">
                                    <h3 class="text-sm font-bold text-gray-900 truncate mb-1">{{ $product->name }}</h3>
                                    <p class="text-sm font-medium text-green-600">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                </div>

                                <div class="p-3 border-t border-gray-100 bg-gray-50 grid grid-cols-2 gap-2">
                                    <a href="{{ route('products.edit', ['product' => $product, 'source' => 'profile']) }}" class="flex items-center justify-center px-3 py-2 border border-gray-300 text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50 transition">
                                        Edit
                                    </a>
                                    
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="w-full">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Yakin ingin menghapus barang ini?')" class="w-full flex items-center justify-center px-3 py-2 border border-transparent text-xs font-medium rounded text-white bg-red-600 hover:bg-red-700 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full text-center py-12 border-2 border-dashed border-gray-300 rounded-lg">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                <p class="mt-2 text-sm text-gray-500">Anda belum menjual barang apapun.</p>
                                <a href="{{ route('products.create') }}" class="mt-3 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200">
                                    Mulai Jualan Sekarang
                                </a>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>