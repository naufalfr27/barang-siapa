<nav x-data="{ open: false, searchOpen: false }" class="bg-[#0a0a0a] border-b border-white/10 sticky top-0 z-50 w-full transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20 gap-4">
            
            {{-- Logo --}}
            <div class="shrink-0 flex items-center">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('logo.png') }}" alt="Logo" class="block h-10 w-auto object-contain hover:scale-105 transition-transform duration-300" />
                </a>
            </div>

            {{-- Search --}}
            <div class="hidden md:flex flex-1 items-center max-w-3xl mx-6">
                <form action="{{ route('search') }}" method="GET" class="w-full relative group flex shadow-lg">
                    
                    {{-- Dropdown kategori --}}
                    <div class="relative" x-data="{ catOpen: false }">
                        <button type="button" @click="catOpen = !catOpen" @click.away="catOpen = false"
                            class="flex items-center justify-between h-11 px-4 bg-[#1A1A1A] text-gray-300 border border-white/10 border-r-0 rounded-l-full hover:bg-[#252525] hover:text-white transition-colors text-sm font-medium min-w-[120px]">
                            <span>Kategori</span>
                            <svg class="w-4 h-4 ml-2 transform transition-transform duration-200" :class="{'rotate-180': catOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        
                        <div x-show="catOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" style="display: none;" 
                             class="absolute top-full left-0 mt-2 w-56 bg-[#1A1A1A] border border-white/10 rounded-xl shadow-xl py-2 z-50 ring-1 ring-black/50 overflow-hidden">
                            
                            @php
                                $navCategories = \App\Models\Category::limit(8)->get();
                            @endphp
                            
                            @forelse($navCategories as $cat)
                                <a href="{{ route('filter.category', ['category' => $cat->slug]) }}" class="block px-4 py-2.5 text-sm text-gray-300 hover:bg-brand-primary/20 hover:text-white transition-colors border-l-2 border-transparent hover:border-brand-violet">
                                    {{ $cat->name }}
                                </a>
                            @empty
                                <span class="block px-4 py-2 text-sm text-gray-500">Belum ada kategori</span>
                            @endforelse
                            
                            <div class="border-t border-white/10 my-1"></div>
                            <a href="{{ route('home') }}" class="block px-4 py-2 text-sm text-brand-violet hover:text-brand-magenta font-medium text-center">
                                Lihat Semua
                            </a>
                        </div>
                    </div>

                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari barang impianmu..." autocomplete="off"
                        class="w-full h-11 bg-[#1A1A1A] text-white border-white/10 border-l-white/5 focus:border-brand-violet focus:ring-0 text-sm placeholder-gray-500 transition-all"
                    >

                    <button type="submit" class="h-11 px-6 bg-[#1A1A1A] border border-l-0 border-white/10 rounded-r-full text-gray-400 hover:bg-[#252525] hover:text-brand-violet transition-colors flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                </form>
            </div>

            {{-- Right Menu --}}
            <div class="hidden sm:flex sm:items-center gap-3 md:gap-6">

                {{-- Menu Katalog & Jual --}}
                <div class="hidden lg:flex items-center gap-6 mr-2">
                    <a href="{{ route('home') }}" class="text-sm font-medium text-gray-300 hover:text-white transition-colors relative group">
                        Katalog
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-brand-violet transition-all group-hover:w-full"></span>
                    </a>
                    
                    @auth
                        @if(!Auth::user()->isAdmin())
                            <a href="{{ route('products.create') }}" class="text-sm font-medium text-gray-300 hover:text-white transition-colors relative group">
                                Jual Barang
                                <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-brand-magenta transition-all group-hover:w-full"></span>
                            </a>
                        @endif
                    @endauth
                </div>

                <div class="h-6 w-px bg-white/10 hidden lg:block"></div>

                {{-- Cart & Chat (Hanya User Biasa) --}}
                @auth
                    @if(!Auth::user()->isAdmin())
                        <a href="{{ route('chat.index') }}" class="relative p-2 text-gray-300 hover:text-white transition-colors group" title="Chat">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:-translate-y-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                        </a>

                        <a href="{{ route('carts.index') }}" class="relative p-2 text-gray-300 hover:text-white transition-colors group" title="Keranjang">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:-translate-y-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </a>
                    @endif
                @endauth

                {{-- USER LOGIN CHECK --}}
                @if(Auth::check())
                    {{-- Dropdown User --}}
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="flex items-center gap-2 text-sm font-medium text-gray-300 hover:text-white transition-colors">
                                <div class="h-9 w-9 rounded-full bg-gradient-to-br from-brand-violet to-brand-primary flex items-center justify-center text-white font-bold text-sm shadow-lg ring-2 ring-transparent">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <div class="hidden xl:block max-w-[100px] truncate">{{ Auth::user()->name }}</div>
                                <svg class="fill-current h-4 w-4 hidden xl:block text-gray-500 group-hover:text-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="bg-[#1A1A1A] border border-white/10 rounded-md shadow-xl overflow-hidden mt-2 py-1">
                                <div class="px-4 py-3 border-b border-white/10 mb-1 bg-white/5">
                                    <div class="text-xs text-gray-500 uppercase tracking-wider">Signed in as</div>
                                    <div class="text-sm font-bold text-white truncate">{{ Auth::user()->email }}</div>
                                </div>

                                <x-dropdown-link :href="route('profile.edit')" class="text-white hover:bg-white/5 hover:text-white">Profile</x-dropdown-link>
                                
                                @if(!Auth::user()->isAdmin())
                                    <x-dropdown-link :href="route('histories.index')" class="text-white hover:bg-white/5 hover:text-white">Riwayat Belanja</x-dropdown-link>
                                @endif
                                <div class="border-t border-white/10 my-1"></div>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-400 hover:bg-red-500/10 hover:text-red-300">Log Out</x-dropdown-link>
                                </form>
                            </div>
                        </x-slot>
                    </x-dropdown>

                @else
                    {{-- Guest Buttons --}}
                    <a href="{{ route('login') }}" class="text-gray-300 hover:text-white text-sm font-medium">Login</a>
                    <a href="{{ route('register') }}" class="text-sm font-medium px-4 py-2 rounded-full bg-brand-violet text-white hover:bg-brand-primary">Daftar</a>
                @endif
            </div>

            {{-- Mobile --}}
            <div class="flex items-center gap-3 sm:hidden">
                <button @click="searchOpen = !searchOpen" class="p-2 text-gray-300 hover:text-white bg-white/5 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>

                <button @click="open = ! open" class="p-2 rounded-md text-gray-300 hover:text-white hover:bg-white/10">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile search --}}
    <div x-show="searchOpen" x-transition style="display: none;" class="sm:hidden px-4 pb-4 border-b border-white/10 bg-[#0a0a0a]">
        <form action="{{ route('search') }}" method="GET" class="mt-2">
            <input type="text" name="search" placeholder="Cari barang..." class="w-full bg-[#1A1A1A] border-white/10 rounded-lg text-white placeholder-gray-500 focus:border-brand-violet focus:ring-1 focus:ring-brand-violet h-10">
        </form>
    </div>

    {{-- Mobile collapsible --}}
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#0a0a0a] border-t border-white/10">
        <div class="pt-2 pb-3 space-y-1 px-2">
            <x-responsive-nav-link :href="route('home')" class="text-gray-300 hover:text-white hover:bg-white/10 rounded-lg">Belanja</x-responsive-nav-link>
            
            @auth
                @if(!Auth::user()->isAdmin())
                    <x-responsive-nav-link :href="route('products.create')" class="text-gray-300 hover:text-white hover:bg-white/10 rounded-lg">Jual Barang</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('carts.index')" class="text-gray-300 hover:text-white hover:bg-white/10 rounded-lg">Keranjang</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('chat.index')" class="text-gray-300 hover:text-white hover:bg-white/10 rounded-lg">Pesan Masuk</x-responsive-nav-link>
                @endif
            @endauth
        </div>

        {{-- USER MOBILE --}}
        @if(Auth::check())
            <div class="pt-4 pb-4 border-t border-white/10 bg-white/5 px-4">
                <div class="flex items-center gap-3 mb-3">
                    <div class="h-10 w-10 rounded-full bg-brand-violet flex items-center justify-center text-white font-bold">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div>
                        <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                        <div class="font-medium text-sm text-gray-400">{{ Auth::user()->email }}</div>
                    </div>
                </div>

                <div class="space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')" class="text-white hover:text-white">Profile</x-responsive-nav-link>
                    
                    @if(!Auth::user()->isAdmin())
                        <x-responsive-nav-link :href="route('histories.index')" class="text-white hover:text-white">Riwayat Belanja</x-responsive-nav-link>
                    @endif
                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-400 hover:text-red-300">Log Out</x-responsive-nav-link>
                    </form>
                </div>
            </div>
        @else
            <div class="px-4 py-4 border-t border-white/10 bg-white/5 text-center">
                <a href="{{ route('login') }}" class="block mb-2 text-gray-300 hover:text-white">Login</a>
                <a href="{{ route('register') }}" class="block px-4 py-2 bg-brand-violet rounded-full text-white hover:bg-brand-primary">Daftar</a>
            </div>
        @endif
    </div>
</nav>