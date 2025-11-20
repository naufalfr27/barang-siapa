<section>
    <header>
        <h2 class="text-lg font-medium text-white">
            {{ __('Informasi Profil') }}
        </h2>

        <p class="mt-1 text-sm text-gray-400">
            {{ __("Perbarui informasi profil akun dan alamat email Anda.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="profile_picture" :value="__('Foto Profil')" class="text-gray-300" />
            
            <div class="flex items-center gap-6 mt-2">
                @if ($user->profile_picture)
                    <div class="relative group">
                        <div class="absolute -inset-0.5 bg-gradient-to-br from-brand-violet to-brand-magenta rounded-full blur opacity-50 group-hover:opacity-100 transition duration-500"></div>
                        <img src="{{ asset('storage/' . $user->profile_picture) }}" 
                             alt="Foto Profil" 
                             class="relative w-20 h-20 rounded-full object-cover border-2 border-[#161616]">
                    </div>
                @else
                    <div class="w-20 h-20 rounded-full bg-[#0a0a0a] border border-white/10 flex items-center justify-center text-brand-lilac font-bold text-2xl">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                @endif

                <input id="profile_picture" name="profile_picture" type="file" 
                       class="block w-full text-sm text-gray-400 
                              file:mr-4 file:py-2 file:px-4
                              file:rounded-full file:border-0
                              file:text-sm file:font-semibold
                              file:bg-brand-primary/10 file:text-brand-violet
                              hover:file:bg-brand-primary/20
                              cursor-pointer focus:outline-none" />
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('profile_picture')" />
        </div>

        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" class="text-gray-300" />
            <x-text-input id="name" name="name" type="text" 
                class="mt-1 block w-full bg-[#0a0a0a] border-white/10 text-white placeholder-gray-600 focus:border-brand-violet focus:ring-brand-violet transition-all shadow-inner" 
                :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" class="text-gray-300" />
            <x-text-input id="email" name="email" type="email" 
                class="mt-1 block w-full bg-[#0a0a0a] border-white/10 text-white placeholder-gray-600 focus:border-brand-violet focus:ring-brand-violet transition-all shadow-inner" 
                :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2 p-3 rounded-lg bg-yellow-500/10 border border-yellow-500/20">
                    <p class="text-sm text-yellow-200">
                        {{ __('Alamat email Anda belum diverifikasi.') }}

                        <button form="send-verification" class="underline text-sm text-yellow-400 hover:text-yellow-300 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 focus:ring-offset-gray-900">
                            {{ __('Klik di sini untuk mengirim ulang email verifikasi.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-400">
                            {{ __('Link verifikasi baru telah dikirim ke email Anda.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div>
            <x-input-label for="phone_number" :value="__('Nomor HP')" class="text-gray-300" />
            <x-text-input id="phone_number" name="phone_number" type="text" 
                class="mt-1 block w-full bg-[#0a0a0a] border-white/10 text-white placeholder-gray-600 focus:border-brand-violet focus:ring-brand-violet transition-all shadow-inner" 
                :value="old('phone_number', $user->phone_number)" placeholder="Contoh: 08123456789" />
            <x-input-error class="mt-2" :messages="$errors->get('phone_number')" />
        </div>

        <div>
            <x-input-label for="address" :value="__('Alamat Lengkap')" class="text-gray-300" />
            <textarea id="address" name="address" rows="3" 
                class="mt-1 block w-full bg-[#0a0a0a] border-white/10 text-white placeholder-gray-600 focus:border-brand-violet focus:ring-brand-violet rounded-md shadow-sm transition-all resize-none">{{ old('address', $user->address) }}</textarea>
            <x-input-error class="mt-2" :messages="$errors->get('address')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button class="bg-gradient-to-r from-brand-primary to-brand-violet hover:to-brand-magenta border-none shadow-lg shadow-brand-primary/30 transition-all duration-300 transform hover:-translate-y-0.5">
                {{ __('Save') }}
            </x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-brand-violet font-medium"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>

