<x-app-layout>
    
    <div class="relative min-h-screen bg-gradient-to-b from-[#121212] via-[#0a0a0a] to-black text-white pt-6">
        
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-0 left-1/4 w-[600px] h-[600px] bg-brand-primary/5 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-0 right-1/4 w-[600px] h-[600px] bg-brand-magenta/5 rounded-full blur-[120px]"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8">
            <div class="pb-6 border-b border-white/10">
                <h2 class="font-bold text-2xl text-white leading-tight tracking-tight">
                    {{ __('Pengaturan Profil') }}
                </h2>
            </div>
        </div>

        <div class="relative z-10 pb-20">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">
                
                <div class="p-8 bg-[#161616] border border-white/10 shadow-2xl rounded-2xl relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-1 h-full bg-gradient-to-b from-brand-violet to-brand-magenta"></div>
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="p-8 bg-[#161616] border border-white/10 shadow-2xl rounded-2xl relative overflow-hidden">
                     <div class="absolute top-0 left-0 w-1 h-full bg-gradient-to-b from-brand-violet to-brand-magenta"></div>
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <div class="p-8 bg-[#161616] border border-white/10 shadow-2xl rounded-2xl relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-violet to-brand-magenta"></div>
                    
                    <div class="w-full">
                        <header class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <h2 class="text-xl font-bold text-white">
                                    {{ __('Barang Jualan Saya') }}
                                </h2>
                                <p class="mt-1 text-sm text-gray-400">
                                    {{ __("Kelola daftar barang yang sedang Anda jual di sini.") }}
                                </p>
                            </div>
                            <span class="px-4 py-1.5 bg-white/5 rounded-full text-sm font-medium text-brand-lilac border border-white/10 w-fit">
                                {{ $user->products->count() }} Barang Aktif
                            </span>
                        </header>

                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                            @forelse ($user->products as $product)
                                <div class="bg-[#0a0a0a] rounded-xl border border-white/5 overflow-hidden flex flex-col group hover:border-brand-violet/30 transition-all duration-300 shadow-lg">
                                    
                                    <a href="{{ route('products.show', $product) }}" class="block relative h-48 bg-[#111] overflow-hidden">
                                        @if ($product->productImages->isNotEmpty())
                                            <img src="{{ asset('storage/' . $product->productImages->first()->image_url) }}" 
                                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-600">
                                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            </div>
                                        @endif

                                        <div class="absolute top-2 right-2">
                                            @if($product->status == 'approved')
                                                <span class="px-2 py-1 text-[10px] font-bold rounded bg-green-500/20 text-green-400 border border-green-500/30 backdrop-blur-sm">Tayang</span>
                                            @elseif($product->status == 'pending')
                                                <span class="px-2 py-1 text-[10px] font-bold rounded bg-yellow-500/20 text-yellow-400 border border-yellow-500/30 backdrop-blur-sm">Verifikasi</span>
                                            @elseif($product->status == 'rejected')
                                                <span class="px-2 py-1 text-[10px] font-bold rounded bg-red-500/20 text-red-400 border border-red-500/30 backdrop-blur-sm">Ditolak</span>
                                            @elseif($product->status == 'sold')
                                                <span class="px-2 py-1 text-[10px] font-bold rounded bg-gray-700 text-gray-300 border border-gray-600 backdrop-blur-sm">Terjual</span>
                                            @endif
                                        </div>
                                    </a>

                                    <div class="p-4 flex-grow">
                                        <h3 class="text-sm font-bold text-gray-200 truncate mb-1 group-hover:text-white transition-colors">
                                            {{ $product->name }}
                                        </h3>
                                        <p class="text-sm font-bold text-brand-magenta">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    <div class="p-3 border-t border-white/10 bg-[#111] grid grid-cols-2 gap-2">
                                        <a href="{{ route('products.edit', ['product' => $product, 'source' => 'profile']) }}" 
                                           class="flex items-center justify-center px-3 py-2 border border-white/10 text-xs font-medium rounded-lg text-gray-300 bg-white/5 hover:bg-white/10 hover:text-white transition-all">
                                            Edit
                                        </a>
                                        
                                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="w-full">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Yakin ingin menghapus barang ini?')" 
                                                    class="w-full flex items-center justify-center px-3 py-2 border border-red-500/20 text-xs font-medium rounded-lg text-red-400 bg-red-500/10 hover:bg-red-500/20 hover:text-red-300 transition-all">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-full text-center py-16 border-2 border-dashed border-white/10 rounded-xl bg-white/5">
                                    <div class="w-16 h-16 bg-[#0a0a0a] rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg border border-white/5">
                                        <svg class="h-8 w-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                    </div>
                                    <p class="mt-2 text-sm text-gray-400 font-medium">Anda belum menjual barang apapun.</p>
                                    <a href="{{ route('products.create') }}" class="mt-5 inline-flex items-center px-6 py-2.5 border border-transparent text-sm font-bold rounded-full text-white bg-gradient-to-r from-brand-primary to-brand-violet hover:to-brand-magenta transition-all shadow-lg shadow-brand-primary/30 transform hover:-translate-y-0.5">
                                        + Mulai Jualan
                                    </a>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="p-8 bg-[#161616] border border-white/10 shadow-2xl rounded-2xl relative overflow-hidden">
                     <div class="absolute top-0 left-0 w-1 h-full bg-red-600 shadow-[0_0_10px_rgba(220,38,38,0.5)]"></div>
                    <div class="max-w-xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>