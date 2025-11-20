<x-app-layout>

    <div class="relative min-h-screen bg-gradient-to-b from-[#121212] via-[#0a0a0a] to-black text-white">
        
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-0 left-1/4 w-[600px] h-[600px] bg-brand-primary/5 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-0 right-1/4 w-[600px] h-[600px] bg-brand-magenta/5 rounded-full blur-[120px]"></div>
        </div>

        <div class="relative z-10 py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                
                <div class="bg-[#161616] border border-white/10 rounded-2xl shadow-2xl overflow-hidden mb-12 relative">
                    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-violet to-brand-magenta"></div>
                    
                    <div class="p-8 flex flex-col md:flex-row items-center md:items-start gap-8">
                        
                        <div class="flex-shrink-0 relative">
                            <div class="absolute -inset-1 bg-gradient-to-br from-brand-violet to-brand-magenta rounded-full blur opacity-30"></div>
                            @if($user->profile_picture)
                                <img src="{{ asset('storage/' . $user->profile_picture) }}" 
                                     alt="{{ $user->name }}" 
                                     class="relative w-32 h-32 rounded-full object-cover border-4 border-[#161616] shadow-lg">
                            @else
                                <div class="relative w-32 h-32 rounded-full bg-[#0a0a0a] flex items-center justify-center text-brand-lilac font-bold text-4xl border-4 border-[#161616] shadow-lg">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                            @endif
                        </div>

                        <div class="text-center md:text-left flex-grow">
                            <h1 class="text-3xl font-bold text-white tracking-tight">{{ $user->name }}</h1>
                            <p class="text-gray-400 mt-1 text-sm">Bergabung sejak <span class="text-brand-lilac">{{ $user->created_at->format('d M Y') }}</span></p>
                            
                            <div class="mt-6 space-y-3">
                                @if($user->phone_number)
                                    <div class="flex items-center justify-center md:justify-start text-gray-300 bg-white/5 px-4 py-2 rounded-lg w-full md:w-fit border border-white/5">
                                        <svg class="w-5 h-5 mr-3 text-brand-violet" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                        {{ $user->phone_number }}
                                    </div>
                                @endif
                                
                                @if($user->address)
                                    <div class="flex items-center justify-center md:justify-start text-gray-300 bg-white/5 px-4 py-2 rounded-lg w-full md:w-fit border border-white/5">
                                        <svg class="w-5 h-5 mr-3 text-brand-magenta" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                        {{ $user->address }}
                                    </div>
                                @endif
                            </div>

                            @if($isOwner)
                                <div class="mt-6">
                                    <a href="{{ route('profile.edit') }}" class="inline-flex items-center px-6 py-2.5 bg-white/5 border border-white/10 rounded-xl font-semibold text-xs text-white uppercase tracking-widest hover:bg-white/10 hover:border-brand-violet transition ease-in-out duration-300 shadow-lg">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        Edit Profil
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3 mb-8">
                    <div class="w-1.5 h-8 bg-gradient-to-b from-brand-violet to-brand-magenta rounded-full"></div>
                    <h2 class="text-2xl font-bold text-white">Barang Jualan {{ $isOwner ? 'Saya' : $user->name }}</h2>
                    <span class="px-3 py-1 bg-white/5 rounded-full text-xs text-brand-lilac border border-white/10">{{ $user->products->count() }} Items</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                    
                    @forelse($user->products as $product)
                        <div class="bg-[#161616] rounded-2xl border border-white/5 overflow-hidden flex flex-col group hover:border-brand-violet/30 hover:shadow-[0_10px_30px_rgba(151,71,255,0.1)] transition-all duration-300">
                            
                            <a href="{{ route('products.show', $product) }}" class="block relative aspect-[4/5] bg-[#0a0a0a] overflow-hidden">
                                @if ($product->productImages->isNotEmpty())
                                    <img src="{{ asset('storage/' . $product->productImages->first()->image_url) }}" 
                                         alt="{{ $product->name }}" 
                                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                    
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center text-gray-600 bg-[#111]">
                                        <svg class="w-10 h-10 mb-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                                        <span class="text-xs">No Image</span>
                                    </div>
                                @endif

                                @if($isOwner && $product->status != 'approved')
                                    <div class="absolute top-2 right-2">
                                        <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-md shadow-lg border border-white/10
                                            {{ $product->status == 'rejected' ? 'bg-red-500/20 text-red-300 border-red-500/30' : 'bg-yellow-500/20 text-yellow-300 border-yellow-500/30' }}">
                                            {{ ucfirst($product->status) }}
                                        </span>
                                    </div>
                                @endif
                            </a>

                            <div class="p-5 flex-grow flex flex-col justify-between">
                                <div>
                                    <h3 class="text-base font-semibold text-gray-200 group-hover:text-white transition-colors line-clamp-2 mb-2 leading-snug">
                                        {{ $product->name }}
                                    </h3>
                                    <p class="text-lg font-bold text-brand-magenta">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>

                            <div class="p-4 border-t border-white/5 bg-[#0a0a0a]/50">
                                @if($isOwner)
                                    <div class="grid grid-cols-2 gap-3">
                                        <a href="{{ route('products.edit', ['product' => $product, 'source' => 'seller']) }}" 
                                           class="flex items-center justify-center px-3 py-2 border border-white/10 text-sm font-medium rounded-lg text-gray-300 bg-white/5 hover:bg-white/10 hover:text-white hover:border-brand-violet transition-all">
                                            Edit
                                        </a>

                                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="w-full">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Yakin hapus barang ini?')" 
                                                    class="w-full flex items-center justify-center px-3 py-2 border border-red-500/20 text-sm font-medium rounded-lg text-red-400 bg-red-500/10 hover:bg-red-500/20 hover:text-red-300 transition-all">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <a href="{{ route('products.show', $product) }}" 
                                       class="w-full flex items-center justify-center px-4 py-2.5 border border-transparent rounded-lg shadow-lg text-sm font-bold text-white bg-gradient-to-r from-brand-primary to-brand-violet hover:to-brand-magenta hover:shadow-brand-primary/30 transform hover:-translate-y-0.5 transition-all duration-200">
                                        Lihat Detail
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full flex flex-col items-center justify-center py-16 text-center border border-dashed border-white/10 rounded-2xl bg-white/5">
                            <div class="w-16 h-16 bg-[#0a0a0a] rounded-full flex items-center justify-center mb-4">
                                <svg class="w-8 h-8 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            </div>
                            <p class="text-gray-400 font-medium">Belum ada barang yang dijual.</p>
                        </div>
                    @endforelse

                </div>

            </div>
        </div>
    </div>
</x-app-layout>