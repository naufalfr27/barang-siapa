<section class="space-y-6">
    <header>
        <h2 class="text-lg font-medium text-white">
            {{ __('Hapus Akun') }}
        </h2>

        <p class="mt-1 text-sm text-gray-400">
            {{ __('Setelah akun Anda dihapus, semua sumber daya dan data akan dihapus secara permanen. Sebelum menghapus akun Anda, harap unduh data atau informasi apa pun yang ingin Anda simpan.') }}
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="bg-red-600 hover:bg-red-700 border-none shadow-[0_0_15px_rgba(220,38,38,0.4)] transition-all"
    >{{ __('Hapus Akun') }}</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 bg-[#161616] text-white border border-white/10">
            @csrf
            @method('delete')

            <h2 class="text-lg font-medium text-white">
                {{ __('Apakah Anda yakin ingin menghapus akun?') }}
            </h2>

            <p class="mt-1 text-sm text-gray-400">
                {{ __('Setelah akun dihapus, data tidak dapat dikembalikan. Silakan masukkan password Anda untuk mengonfirmasi penghapusan akun ini secara permanen.') }}
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="{{ __('Password') }}" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-3/4 bg-[#0a0a0a] border border-white/10 text-white placeholder-gray-500 focus:border-red-500 focus:ring-red-500"
                    placeholder="{{ __('Password') }}"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <x-secondary-button x-on:click="$dispatch('close')" class="bg-[#222] text-gray-300 hover:bg-[#333] hover:text-white border-white/10">
                    {{ __('Batal') }}
                </x-secondary-button>

                <x-danger-button class="ms-3 bg-red-600 hover:bg-red-700 border-none shadow-[0_0_15px_rgba(220,38,38,0.4)]">
                    {{ __('Hapus Akun') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>

