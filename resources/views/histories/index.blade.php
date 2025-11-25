<x-app-layout>
    <div class="relative min-h-screen bg-gradient-to-b from-[#121212] via-[#0a0a0a] to-black text-white">
        
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-0 left-1/4 w-[600px] h-[600px] bg-brand-primary/5 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-0 right-1/4 w-[600px] h-[600px] bg-brand-magenta/5 rounded-full blur-[120px]"></div>
        </div>

        <div class="relative z-10 py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-5xl mx-auto">
                
                <div class="flex items-center gap-4 mb-8 border-b border-white/10 pb-4">
                    <div class="w-1.5 h-8 bg-gradient-to-b from-brand-violet to-brand-magenta rounded-full"></div>
                    <h1 class="text-2xl font-bold text-white tracking-tight">Riwayat Transaksi</h1>
                </div>

                <div class="space-y-6">
                    @forelse($transactions as $transaction)
                        <div class="bg-[#161616] border border-white/10 rounded-2xl overflow-hidden shadow-lg hover:border-brand-violet/30 transition-all duration-300">
                            
                            <div class="bg-[#0a0a0a] px-6 py-4 border-b border-white/5 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                                <div>
                                    <p class="text-xs text-gray-500 uppercase tracking-wider font-bold mb-1">Invoice</p>
                                    <p class="text-lg font-bold text-white font-mono tracking-wide">{{ $transaction->invoice_number }}</p>
                                    <p class="text-xs text-gray-400 mt-1">{{ $transaction->created_at->format('d M Y H:i') }}</p>
                                </div>
                                
                                <div class="text-right">
                                    <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide border
                                        {{ $transaction->payment_status == 'settlement' ? 'bg-green-500/10 text-green-400 border-green-500/20' : 
                                          ($transaction->payment_status == 'pending' ? 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20' : 'bg-red-500/10 text-red-400 border-red-500/20') }}">
                                        {{ $transaction->payment_status }}
                                    </span>
                                    <p class="text-xl font-bold text-brand-magenta mt-2 drop-shadow-md">
                                        Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>

                            <div class="px-6 py-6">
                                <h3 class="text-sm font-bold text-gray-400 mb-4 uppercase tracking-wider">Barang yang dibeli</h3>
                                <div class="space-y-4">
                                    @foreach($transaction->transactionDetails as $detail)
                                        <div class="flex items-start gap-4 p-3 rounded-xl bg-[#0a0a0a] border border-white/5">
                                            <div class="flex-shrink-0 w-16 h-16 rounded-lg overflow-hidden bg-[#111] border border-white/10">
                                                @if($detail->product && $detail->product->productImages->isNotEmpty())
                                                    <img src="{{ asset('storage/' . $detail->product->productImages->first()->image_url) }}" 
                                                         class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center text-xs text-gray-600">No Img</div>
                                                @endif
                                            </div>
                                            
                                            <div class="flex-grow">
                                                <p class="font-bold text-white text-sm md:text-base">{{ $detail->product->name ?? 'Produk telah dihapus' }}</p>
                                                <p class="text-sm text-brand-lilac font-medium mt-1">Rp {{ number_format($detail->price, 0, ',', '.') }}</p>
                                                
                                                @if(!$detail->review)
                                                    <div x-data="{ open: false }" class="mt-3">
                                                        <button @click="open = !open" class="text-xs font-bold text-brand-violet hover:text-white flex items-center transition-colors">
                                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                                                            Beri Ulasan
                                                        </button>

                                                        <div x-show="open" x-transition class="mt-3 bg-[#1A1A1A] p-4 rounded-xl border border-white/10">
                                                            <form action="{{ route('reviews.store', $detail) }}" method="POST">
                                                                @csrf
                                                                <div class="mb-3">
                                                                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Rating</label>
                                                                    <select name="rating" required class="block w-full rounded-lg bg-[#0a0a0a] border-white/10 text-white focus:border-brand-violet focus:ring-brand-violet sm:text-sm">
                                                                        <option value="5">⭐⭐⭐⭐⭐ (Sangat Puas)</option>
                                                                        <option value="4">⭐⭐⭐⭐ (Puas)</option>
                                                                        <option value="3">⭐⭐⭐ (Cukup)</option>
                                                                        <option value="2">⭐⭐ (Kurang)</option>
                                                                        <option value="1">⭐ (Kecewa)</option>
                                                                    </select>
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Komentar</label>
                                                                    <textarea name="comment" rows="2" 
                                                                        class="block w-full rounded-lg bg-[#0a0a0a] border-white/10 text-white placeholder-gray-600 focus:border-brand-violet focus:ring-brand-violet sm:text-sm resize-none" 
                                                                        placeholder="Ceritakan pengalamanmu..."></textarea>
                                                                </div>

                                                                <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-xs font-bold text-white bg-brand-primary hover:bg-brand-violet transition-all">
                                                                    Kirim Ulasan
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="mt-2 p-3 bg-white/5 rounded-lg border border-white/5">
                                                        <div class="flex items-center gap-2 mb-1">
                                                            <span class="text-yellow-400 text-xs">
                                                                {{ str_repeat('★', $detail->review->rating) }}
                                                            </span>
                                                            <span class="text-gray-500 text-[10px] font-bold uppercase">Ulasan Anda</span>
                                                        </div>
                                                        @if($detail->review->comment)
                                                            <p class="text-gray-300 text-xs italic">"{{ $detail->review->comment }}"</p>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            @if($transaction->transaction_hash)
                                <div class="bg-[#050505] px-6 py-3 border-t border-white/5">
                                    <p class="text-[10px] text-gray-500 uppercase font-bold mb-1 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                        Digital Signature (SHA-256)
                                    </p>
                                    <p class="text-[10px] md:text-xs font-mono text-green-500/80 break-all">
                                        {{ $transaction->transaction_hash }}
                                    </p>
                                </div>
                            @endif

                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center py-20 text-center border-2 border-dashed border-white/10 rounded-3xl bg-white/5">
                            <div class="w-20 h-20 bg-[#1A1A1A] rounded-full flex items-center justify-center mb-4 shadow-xl">
                                <svg class="w-10 h-10 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </div>
                            <p class="text-gray-400 font-medium">Belum ada riwayat transaksi.</p>
                            <a href="{{ route('home') }}" class="mt-6 px-6 py-2 bg-white/10 hover:bg-white/20 text-white rounded-full text-sm font-bold transition-all">
                                Mulai Belanja
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>