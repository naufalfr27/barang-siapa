<x-app-layout>
    
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-8 flex flex-col md:flex-row items-center md:items-start gap-8">
                    
                    <div class="flex-shrink-0">
                        @if($user->profile_picture)
                            <img src="{{ asset('storage/' . $user->profile_picture) }}" 
                                 alt="{{ $user->name }}" 
                                 class="w-32 h-32 rounded-full object-cover border-4 border-gray-100 shadow-sm">
                        @else
                            <div class="w-32 h-32 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-4xl border-4 border-gray-100 shadow-sm">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                        @endif
                    </div>

                    <div class="text-center md:text-left flex-grow">
                        <h1 class="text-3xl font-bold text-gray-900">{{ $user->name }}</h1>
                        <p class="text-gray-500 mt-1">Bergabung sejak {{ $user->created_at->format('d M Y') }}</p>
                        
                        <div class="mt-4 space-y-2">
                            @if($user->phone_number)
                                <div class="flex items-center justify-center md:justify-start text-gray-600">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                    {{ $user->phone_number }}
                                </div>
                            @endif
                            
                            @if($user->address)
                                <div class="flex items-center justify-center md:justify-start text-gray-600">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    {{ $user->address }}
                                </div>
                            @endif
                        </div>

                        @if($isOwner)
                            <div class="mt-6">
                                <a href="{{ route('profile.edit') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Edit Profil
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <h2 class="text-2xl font-bold text-gray-800 mb-6">Barang Jualan {{ $isOwner ? 'Saya' : $user->name }}</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                
                @forelse($user->products as $product)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden flex flex-col">
                        
                        <a href="{{ route('products.show', $product) }}" class="block relative h-48 bg-gray-200">
                            @if ($product->productImages->isNotEmpty())
                                <img src="{{ asset('storage/' . $product->productImages->first()->image_url) }}" 
                                     alt="{{ $product->name }}" 
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                    <svg class="w-12 h-12" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                                </div>
                            @endif

                            @if($isOwner && $product->status != 'approved')
                                <div class="absolute top-2 right-2">
                                    <span class="px-2 py-1 text-xs font-bold rounded {{ $product->status == 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ ucfirst($product->status) }}
                                    </span>
                                </div>
                            @endif
                        </a>

                        <div class="p-4 flex-grow">
                            <h3 class="text-sm font-bold text-gray-900 line-clamp-2 h-10 mb-1">
                                {{ $product->name }}
                            </h3>
                            <p class="text-lg font-bold text-green-600">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="p-4 border-t border-gray-100 bg-gray-50">
                            @if($isOwner)
                                <div class="grid grid-cols-2 gap-2">
                                    <a href="{{ route('products.edit', ['product' => $product, 'source' => 'seller']) }}" class="flex items-center justify-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none">
                                        Edit
                                    </a>

                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="w-full">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Yakin hapus barang ini?')" class="w-full flex items-center justify-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            @else
                                <a href="{{ route('products.show', $product) }}" class="w-full flex items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
                                    Lihat Detail
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 text-gray-500">
                        Belum ada barang yang dijual.
                    </div>
                @endforelse

            </div>

        </div>
    </div>
</x-app-layout>