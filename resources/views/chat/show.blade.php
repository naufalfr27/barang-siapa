<x-app-layout>
    <div class="relative min-h-screen bg-gradient-to-b from-[#121212] via-[#0a0a0a] to-black text-white">
        
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-0 left-1/4 w-[600px] h-[600px] bg-brand-primary/5 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-0 right-1/4 w-[600px] h-[600px] bg-brand-magenta/5 rounded-full blur-[120px]"></div>
        </div>

        <div class="relative z-10 py-8 px-4 sm:px-6 lg:px-8 h-screen flex flex-col">
            <div class="max-w-4xl mx-auto w-full flex-1 flex flex-col">
                
                <div class="flex justify-between items-center mb-6">
                    <div class="flex items-center gap-4">
                        <a href="{{ route('chat.index') }}" class="p-2 rounded-full bg-white/5 hover:bg-white/10 text-gray-400 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        </a>
                        <div>
                            <h2 class="font-bold text-xl text-white leading-tight">
                                {{ $receiver->name }}
                            </h2>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                                <span class="text-xs text-gray-400">Online</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-[#161616] border border-white/10 rounded-2xl shadow-2xl flex flex-col flex-1 overflow-hidden relative">
                    
                    @if($conversation->product)
                        <div class="px-6 py-4 bg-[#0a0a0a] border-b border-white/5 flex items-center justify-between z-10">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-lg overflow-hidden border border-white/10 bg-[#111]">
                                    @if($conversation->product->productImages->isNotEmpty())
                                        <img src="{{ asset('storage/' . $conversation->product->productImages->first()->image_url) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-xs text-gray-500">No Img</div>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-white">{{ $conversation->product->name }}</p>
                                    <p class="text-xs text-brand-magenta font-bold mt-0.5">Rp {{ number_format($conversation->product->price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <a href="{{ route('products.show', $conversation->product) }}" class="text-xs font-bold text-brand-violet hover:text-white transition-colors border border-brand-violet/30 px-3 py-1.5 rounded-full hover:bg-brand-violet/20">
                                Lihat Barang
                            </a>
                        </div>
                    @endif

                    <div id="chat-container" class="flex-1 p-6 overflow-y-auto space-y-6 bg-[#161616] scroll-smooth">
                        @foreach($conversation->messages as $message)
                            <div class="flex {{ $message->sender_id === Auth::id() ? 'justify-end' : 'justify-start' }}">
                                <div class="max-w-[75%] flex flex-col {{ $message->sender_id === Auth::id() ? 'items-end' : 'items-start' }}">
                                    
                                    <div class="px-5 py-3 text-sm shadow-md 
                                        {{ $message->sender_id === Auth::id() 
                                            ? 'bg-gradient-to-br from-brand-primary to-brand-violet text-white rounded-2xl rounded-br-sm' 
                                            : 'bg-[#222] text-gray-200 border border-white/5 rounded-2xl rounded-bl-sm' }}">
                                        <p class="leading-relaxed">{{ $message->body }}</p>
                                    </div>

                                    <span class="text-[10px] text-gray-500 mt-1 px-1">
                                        {{ $message->created_at->format('H:i') }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="p-4 bg-[#0a0a0a] border-t border-white/5">
                        <form action="{{ route('chat.store', $conversation) }}" method="POST" class="flex gap-3 items-center">
                            @csrf
                            
                            <div class="flex-1 relative group">
                                <input type="text" name="body" 
                                       class="w-full bg-[#161616] border border-white/10 text-white rounded-full px-6 py-3.5 focus:border-brand-violet focus:ring-1 focus:ring-brand-violet outline-none placeholder-gray-500 transition-all shadow-inner" 
                                       placeholder="Tulis pesan..." required autocomplete="off">
                            </div>

                            <button type="submit" class="bg-gradient-to-r from-brand-primary to-brand-violet hover:to-brand-magenta text-white p-3.5 rounded-full shadow-lg shadow-brand-primary/30 transform hover:scale-105 transition-all duration-200 flex items-center justify-center">
                                <svg class="w-5 h-5 transform rotate-90 translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        const chatContainer = document.getElementById('chat-container');
        // Scroll otomatis ke bawah saat halaman dimuat
        chatContainer.scrollTop = chatContainer.scrollHeight;
    </script>
</x-app-layout>