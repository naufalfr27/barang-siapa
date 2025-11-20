<x-app-layout>
    <div class="relative min-h-screen bg-gradient-to-b from-[#121212] via-[#0a0a0a] to-black">
        
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-0 left-1/4 w-[600px] h-[600px] bg-brand-primary/5 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-0 right-1/4 w-[600px] h-[600px] bg-brand-magenta/5 rounded-full blur-[120px]"></div>
        </div>

        <div class="relative z-10 py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto">
                
                <div class="text-center mb-10">
                    <h1 class="text-3xl font-bold text-white tracking-tight mb-2">Edit Barang</h1>
                    <p class="text-gray-400">Perbarui informasi atau kelola foto produk Anda.</p>
                </div>

                <div class="bg-[#161616] border border-white/10 rounded-2xl p-8 shadow-2xl relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-violet to-brand-magenta"></div>

                    <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <input type="hidden" name="source" value="{{ $source }}">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="category_id" class="block text-sm font-medium text-gray-300 mb-2">Kategori</label>
                                <div class="relative">
                                    <select name="category_id" id="category_id" required
                                        class="w-full bg-[#0a0a0a] border border-white/10 rounded-xl px-4 py-3 text-white focus:border-brand-violet focus:ring-1 focus:ring-brand-violet outline-none transition-all appearance-none cursor-pointer">
                                        <option value="" disabled>Pilih Kategori</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}" 
                                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }} 
                                                class="bg-[#1A1A1A]">
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                    </div>
                                </div>
                                <x-input-error :messages="$errors->get('category_id')" class="mt-2 text-red-400" />
                            </div>

                            <div>
                                <label for="price" class="block text-sm font-medium text-gray-300 mb-2">Harga (Rp)</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500 font-bold">Rp</span>
                                    <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" required
                                        class="w-full bg-[#0a0a0a] border border-white/10 rounded-xl pl-12 pr-4 py-3 text-white placeholder-gray-600 focus:border-brand-magenta focus:ring-1 focus:ring-brand-magenta outline-none transition-all shadow-inner">
                                </div>
                                <x-input-error :messages="$errors->get('price')" class="mt-2 text-red-400" />
                            </div>
                        </div>

                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Nama Barang</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required
                                class="w-full bg-[#0a0a0a] border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:border-brand-violet focus:ring-1 focus:ring-brand-violet outline-none transition-all shadow-inner">
                            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-400" />
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-300 mb-2">Deskripsi</label>
                            <textarea name="description" id="description" rows="5" required
                                class="w-full bg-[#0a0a0a] border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:border-brand-violet focus:ring-1 focus:ring-brand-violet outline-none transition-all shadow-inner resize-none">{{ old('description', $product->description) }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2 text-red-400" />
                        </div>

                        @if($product->productImages->isNotEmpty())
                            <div class="space-y-3">
                                <label class="block text-sm font-medium text-gray-300">Foto Saat Ini</label>
                                <div class="bg-[#0a0a0a] rounded-xl p-4 border border-white/5">
                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                        @foreach($product->productImages as $image)
                                            <div class="relative group aspect-square">
                                                <img src="{{ asset('storage/' . $image->image_url) }}" 
                                                     class="w-full h-full object-cover rounded-lg border border-white/10 group-hover:border-brand-violet transition-colors">
                                                
                                                </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Tambah Foto Baru (Opsional)</label>
                            <div class="relative border-2 border-dashed border-white/20 bg-white/5 rounded-xl p-6 text-center hover:border-brand-violet/50 hover:bg-white/10 transition-all group cursor-pointer">
                                <input type="file" name="images[]" id="images" multiple 
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                       onchange="previewImages(event)">
                                <div class="space-y-2 pointer-events-none">
                                    <div class="w-10 h-10 mx-auto bg-[#1A1A1A] rounded-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                        <svg class="w-5 h-5 text-brand-lilac" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                    <p class="text-sm text-gray-300 font-medium"><span class="text-brand-violet">Upload Foto</span></p>
                                </div>
                            </div>
                            <div id="preview-container" class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4"></div>
                            <x-input-error :messages="$errors->get('images')" class="mt-2 text-red-400" />
                            <x-input-error :messages="$errors->get('images.*')" class="mt-2 text-red-400" />
                        </div>

                        <div class="flex items-center justify-end gap-4 pt-6 border-t border-white/10 mt-6">
                            <a href="{{ url()->previous() }}" class="px-6 py-2.5 rounded-lg text-sm font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-colors">Batal</a>
                            <button type="submit" class="px-8 py-2.5 bg-gradient-to-r from-brand-primary to-brand-violet hover:to-brand-magenta text-white rounded-lg text-sm font-bold shadow-lg shadow-brand-primary/30 transform hover:-translate-y-0.5 transition-all duration-200">
                                {{ __('Update Barang') }}
                            </button>
                        </div>
                    </form> </div> 
                @if($product->productImages->isNotEmpty())
                <div class="mt-8 bg-[#161616] border border-white/10 rounded-2xl p-8 shadow-2xl">
                    <h3 class="text-lg font-bold text-white mb-4">Kelola Foto Saat Ini</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach($product->productImages as $image)
                            <div class="relative group aspect-square rounded-xl overflow-hidden border border-white/10">
                                <img src="{{ asset('storage/' . $image->image_url) }}" class="w-full h-full object-cover">
                                
                                <form action="{{ route('product-images.destroy', $image->id) }}" method="POST" class="absolute top-2 right-2 z-10">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            onclick="return confirm('Hapus foto ini?')"
                                            class="bg-red-600/90 text-white p-2 rounded-full hover:bg-red-500 transition shadow-lg backdrop-blur-sm flex items-center justify-center"
                                            title="Hapus Foto">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                </form>
                                
                                <div class="absolute inset-0 bg-black/20 pointer-events-none"></div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

            </div>
        </div>
    </div>

    <script>
        function previewImages(event) {
            const previewContainer = document.getElementById('preview-container');
            previewContainer.innerHTML = ''; 
            const files = event.target.files;
            if (files) {
                Array.from(files).forEach(file => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const imgWrapper = document.createElement('div');
                        imgWrapper.className = 'relative aspect-square rounded-xl overflow-hidden border border-white/10 group';
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'w-full h-full object-cover transition-transform duration-300 group-hover:scale-110';
                        imgWrapper.appendChild(img);
                        previewContainer.appendChild(imgWrapper);
                    }
                    reader.readAsDataURL(file);
                });
            }
        }
    </script>
</x-app-layout>