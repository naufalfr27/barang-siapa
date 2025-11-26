<x-app-layout>
    <div class="relative min-h-screen bg-gradient-to-b from-[#121212] via-[#0a0a0a] to-black text-white">
        
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-0 left-1/4 w-[600px] h-[600px] bg-brand-primary/5 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-0 right-1/4 w-[600px] h-[600px] bg-brand-magenta/5 rounded-full blur-[120px]"></div>
        </div>

        <div class="relative z-10 py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl mx-auto">
                
                <div class="flex items-center gap-4 mb-8 border-b border-white/10 pb-4">
                    <div class="w-1.5 h-8 bg-gradient-to-b from-brand-violet to-brand-magenta rounded-full"></div>
                    <h1 class="text-2xl font-bold text-white tracking-tight">Pesan Masuk</h1>
                </div>

                <div class="bg-[#161616] border border-white/10 rounded-2xl shadow-2xl overflow-hidden">
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                            <svg class="w-5 h-5 text-brand-lilac" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                            Percakapan Terbaru
                        </h3>

                        <div class="space-y-3">
                            @forelse($conversations as $chat)
                                @php
                                    $otherUser = ($chat->user_one_id === Auth::id()) ? $chat->userTwo : $chat->userOne;
                                    $lastMessage = $chat->messages->first();
                                @endphp

                                <a href="{{ route('chat.show', $chat) }}" class="block bg-[#0a0a0a] hover:bg-[#111] transition-all duration-300 rounded-xl border border-white/5 hover:border-brand-violet/30 p-4 group relative overflow-hidden">
                                    <div class="absolute left-0 top-0 bottom-0 w-1 bg-brand-violet scale-y-0 group-hover:scale-y-100 transition-transform origin-bottom duration-300"></div>

                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-4">
                                            <div class="h-12 w-12 rounded-full bg-gradient-to-br from-brand-primary to-brand-violet flex items-center justify-center text-white font-bold text-lg flex-shrink-0 shadow-lg border border-white/10">
                                                {{ substr($otherUser->name, 0, 1) }}
                                            </div>

                                            <div>
                                                <h4 class="font-bold text-gray-200 group-hover:text-white transition-colors">
                                                    {{ $otherUser->name }}
                                                </h4>
                                                
                                                <p class="text-sm text-gray-500 line-clamp-1 mt-0.5 group-hover:text-gray-400 transition-colors">
                                                    @if($lastMessage)
                                                        <span class="{{ $lastMessage->sender_id === Auth::id() ? 'text-gray-500 italic' : 'text-brand-lilac font-medium' }}">
                                                            {{ $lastMessage->sender_id === Auth::id() ? 'Anda: ' : '' }}{{ $lastMessage->body }}
                                                        </span>
                                                    @else
                                                        <span class="italic text-gray-600">Belum ada pesan</span>
                                                    @endif
                                                </p>
                                                
                                                @if($chat->product)
                                                    <div class="mt-2 inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-white/5 border border-white/10">
                                                        <svg class="w-3 h-3 text-brand-magenta" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                                        <span class="text-[10px] text-gray-400">Topik: <span class="text-brand-magenta font-bold">{{ $chat->product->name }}</span></span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="text-right flex flex-col items-end justify-between h-full min-h-[3rem]">
                                            @if($lastMessage)
                                                <span class="text-xs text-gray-500 block mb-2 group-hover:text-brand-lilac transition-colors">
                                                    {{ $lastMessage->created_at->diffForHumans() }}
                                                </span>
                                            @endif
                                            <div class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center group-hover:bg-brand-primary/20 transition-colors">
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand-violet" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="text-center py-16 border-2 border-dashed border-white/10 rounded-xl bg-white/5">
                                    <div class="w-16 h-16 bg-[#0a0a0a] rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                                        <svg class="w-8 h-8 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                    </div>
                                    <p class="text-gray-400 font-medium">Belum ada percakapan.</p>
                                    <p class="text-xs text-gray-600 mt-1">Mulai chat dari halaman detail produk.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>