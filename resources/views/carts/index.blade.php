<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Keranjang Belanja</h1>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if($carts->isEmpty())
                    <div class="text-center py-12">
                        <div class="text-gray-400 mb-4">
                            <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <p class="text-lg text-gray-600">Keranjangmu masih kosong.</p>
                        <a href="{{ route('home') }}" class="mt-4 inline-block text-indigo-600 hover:text-indigo-800 font-medium">
                            &larr; Lanjut Belanja
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @php $total = 0; @endphp
                                
                                @foreach($carts as $cart)
                                    @php $total += $cart->product->price; @endphp
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-12 w-12 rounded-md overflow-hidden border border-gray-200">
                                                    @if($cart->product->productImages->isNotEmpty())
                                                        <img class="h-12 w-12 object-cover" src="{{ asset('storage/' . $cart->product->productImages->first()->image_url) }}" alt="">
                                                    @else
                                                        <div class="h-full w-full bg-gray-100 flex items-center justify-center text-gray-400 text-xs">No Img</div>
                                                    @endif
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">
                                                        <a href="{{ route('products.show', $cart->product) }}" class="hover:text-indigo-600">
                                                            {{ $cart->product->name }}
                                                        </a>
                                                    </div>
                                                    <div class="text-sm text-gray-500">
                                                        Penjual: {{ $cart->product->user->name }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">Rp {{ number_format($cart->product->price, 0, ',', '.') }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <form action="{{ route('carts.destroy', $cart) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Hapus barang ini?')">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-8 border-t pt-6 flex justify-between items-center">
                        <div class="text-gray-600">
                            Total Barang: <span class="font-bold">{{ $carts->count() }}</span>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-600">Total Pembayaran</p>
                            <p class="text-3xl font-bold text-indigo-600">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </p>
                            
                            <button class="mt-4 inline-flex justify-center py-3 px-6 border border-transparent shadow-sm text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Checkout Sekarang
                            </button>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>