<x-app-layout>
    <div class="relative min-h-screen bg-gradient-to-b from-[#121212] via-[#0a0a0a] to-black text-white">
        
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-0 left-1/4 w-[600px] h-[600px] bg-brand-primary/5 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-0 right-1/4 w-[600px] h-[600px] bg-brand-magenta/5 rounded-full blur-[120px]"></div>
        </div>

        <div class="relative z-10 py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-1.5 h-8 bg-gradient-to-b from-brand-violet to-brand-magenta rounded-full"></div>
                    <h1 class="text-3xl font-bold text-white tracking-tight">Keranjang Belanja</h1>
                </div>

                <div class="bg-[#161616] border border-white/10 rounded-2xl shadow-2xl overflow-hidden relative">
                    @if (session('error'))
                        <div class="mb-4 p-4 bg-red-500/10 border border-red-500 text-red-500 rounded-lg">
                            {{ session('error') }}
                        </div>
                    @endif
                    @if($carts->isEmpty())
                        <div class="flex flex-col items-center justify-center py-20 px-4 text-center">
                            <div class="w-24 h-24 bg-[#0a0a0a] rounded-full flex items-center justify-center mb-6 shadow-[0_0_20px_rgba(151,71,255,0.1)] border border-white/5">
                                <svg class="w-10 h-10 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-2">Keranjangmu masih kosong</h3>
                            <p class="text-gray-400 mb-8">Yuk isi dengan barang-barang impianmu!</p>
                            <a href="{{ route('home') }}" class="px-8 py-3 bg-white/5 hover:bg-brand-primary text-white rounded-xl font-medium border border-white/10 transition-all duration-300 hover:shadow-lg hover:border-brand-violet">
                                &larr; Lanjut Belanja
                            </a>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-white/10">
                                <thead class="bg-white/5">
                                    <tr>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Produk</th>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Harga</th>
                                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-400 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-transparent divide-y divide-white/5">
                                    @php $total = 0; @endphp
                                    
                                    @foreach($carts as $cart)
                                        @php $total += $cart->product->price; @endphp
                                        <tr class="hover:bg-white/5 transition-colors">
                                            <td class="px-6 py-6 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="flex-shrink-0 h-16 w-16 rounded-xl overflow-hidden border border-white/10 bg-[#0a0a0a]">
                                                        @if($cart->product->productImages->isNotEmpty())
                                                            <img class="h-full w-full object-cover" src="{{ asset('storage/' . $cart->product->productImages->first()->image_url) }}" alt="">
                                                        @else
                                                            <div class="h-full w-full flex items-center justify-center text-gray-600 text-xs font-medium">No Img</div>
                                                        @endif
                                                    </div>
                                                    <div class="ml-5">
                                                        <div class="text-base font-bold text-white mb-1">
                                                            <a href="{{ route('products.show', $cart->product) }}" class="hover:text-brand-violet transition-colors">
                                                                {{ $cart->product->name }}
                                                            </a>
                                                        </div>
                                                        <div class="flex items-center gap-2 text-sm text-gray-500">
                                                            <div class="w-1.5 h-1.5 rounded-full bg-brand-magenta"></div>
                                                            Penjual: <span class="text-gray-400">{{ $cart->product->user->name }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="px-6 py-6 whitespace-nowrap">
                                                <div class="text-sm font-bold text-brand-lilac">
                                                    Rp {{ number_format($cart->product->price, 0, ',', '.') }}
                                                </div>
                                            </td>

                                            <td class="px-6 py-6 whitespace-nowrap text-right text-sm font-medium">
                                                <form action="{{ route('carts.destroy', $cart) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-400 hover:text-red-300 bg-red-500/10 hover:bg-red-500/20 px-4 py-2 rounded-lg transition-all border border-red-500/20" onclick="return confirm('Hapus barang ini dari keranjang?')">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="bg-[#1A1A1A] border-t border-white/10 p-8">
                            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                                <div class="text-gray-400 font-medium">
                                    Total Barang: <span class="text-white font-bold ml-1">{{ $carts->count() }} item</span>
                                </div>
                                
                                <div class="flex flex-col md:flex-row items-center gap-6 w-full md:w-auto">
                                    <div class="text-right">
                                        <p class="text-sm text-gray-500 mb-1">Total Pembayaran</p>
                                        <p class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-brand-violet to-brand-magenta">
                                            Rp {{ number_format($total, 0, ',', '.') }}
                                        </p>
                                    </div>
                                    
                                    <form action="{{ route('checkout.process') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full md:w-auto inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-xl text-white bg-brand-primary hover:bg-brand-violet transition-all duration-300 shadow-lg shadow-brand-primary/25 hover:shadow-brand-violet/40 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-primary focus:ring-offset-[#161616]">
                                            Checkout Sekarang
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>