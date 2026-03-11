<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl text-gray-800">{{ isset($menu) ? 'Edit Menu' : 'Tambah Menu Baru' }}</h2>
                <p class="text-sm text-gray-500 mt-0.5">{{ isset($menu) ? 'Perbarui detail menu' : 'Isi detail menu yang ingin ditambahkan' }}</p>
            </div>
            <a href="{{ route('admin.menus.index') }}"
               class="text-sm text-gray-500 hover:text-gray-700 bg-white border border-gray-200 px-4 py-2 rounded-xl transition">← Kembali</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-5 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ isset($menu) ? route('admin.menus.update', $menu) : route('admin.menus.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  x-data="menuForm()">
                @csrf
                @if(isset($menu)) @method('PUT') @endif

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50 border-b border-gray-100">
                        <p class="text-sm font-semibold text-gray-600">Informasi Menu</p>
                    </div>
                    <div class="p-6 space-y-5">

                        <!-- Category -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kategori <span class="text-red-500">*</span></label>
                            <select name="category_id" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $menu->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Name -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Menu <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $menu->name ?? '') }}"
                                   class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300" required>
                        </div>

                        <!-- Description -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi</label>
                            <textarea name="description" rows="3"
                                      class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300 resize-none">{{ old('description', $menu->description ?? '') }}</textarea>
                        </div>

                        <!-- Price + Stock -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Harga (Rp) <span class="text-red-500">*</span></label>
                                <input type="number" name="price" value="{{ old('price', $menu->price ?? '') }}"
                                       class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300" min="0" required>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Stok <span class="text-red-500">*</span></label>
                                <input type="number" name="stock" value="{{ old('stock', $menu->stock ?? 0) }}"
                                       class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300" min="0" required>
                            </div>
                        </div>

                        <!-- Image Section -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Gambar Menu</label>

                            <!-- Current image preview (edit mode) -->
                            @if(isset($menu) && $menu->image)
                                <div class="mb-3 p-3 bg-gray-50 border border-gray-200 rounded-xl flex items-center gap-3">
                                        <div class="relative w-16 h-16 rounded-lg overflow-hidden border border-gray-200 shrink-0 bg-orange-50">
                                            <img src="{{ $menu->getImageSrc() }}" alt=""
                                                 class="absolute inset-0 w-full h-full object-cover object-center">
                                        </div>
                                    <div class="text-sm">
                                        <p class="font-medium text-gray-700">Gambar saat ini</p>
                                        <p class="text-gray-400 text-xs truncate max-w-xs">{{ $menu->image }}</p>
                                    </div>
                                    <label class="ml-auto flex items-center gap-1.5 text-xs text-red-500 cursor-pointer">
                                        <input type="checkbox" name="remove_image" value="1" x-model="removeImage" class="accent-red-500">
                                        Hapus gambar
                                    </label>
                                </div>
                            @endif

                            <!-- Mode Toggle -->
                            <div x-show="!removeImage" class="space-y-3">
                                <div class="flex rounded-xl border border-gray-200 overflow-hidden text-sm">
                                    <button type="button"
                                            @click="imageMode = 'upload'"
                                            :class="imageMode === 'upload' ? 'bg-orange-500 text-white font-semibold' : 'bg-white text-gray-500 hover:bg-gray-50'"
                                            class="flex-1 py-2 transition text-center">
                                        📁 Upload File
                                    </button>
                                    <button type="button"
                                            @click="imageMode = 'url'"
                                            :class="imageMode === 'url' ? 'bg-orange-500 text-white font-semibold' : 'bg-white text-gray-500 hover:bg-gray-50'"
                                            class="flex-1 py-2 transition text-center">
                                        🔗 Dari URL
                                    </button>
                                </div>

                                <!-- Upload mode -->
                                <div x-show="imageMode === 'upload'" x-cloak>
                                    <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-200 rounded-xl cursor-pointer hover:border-orange-300 hover:bg-orange-50 transition">
                                        <span class="text-3xl mb-1">📷</span>
                                        <span class="text-sm text-gray-500">Klik untuk pilih gambar</span>
                                        <span class="text-xs text-gray-400 mt-0.5">JPG, PNG, GIF, WEBP — maks 4MB</span>
                                        <input type="file" name="image" class="hidden" accept="image/*"
                                               @change="previewFile($event)">
                                    </label>
                                    <div x-show="previewSrc" class="mt-2">
                                        <div class="relative w-full h-40 rounded-xl overflow-hidden border border-gray-200 bg-gray-50">
                                            <img :src="previewSrc" class="absolute inset-0 w-full h-full object-cover object-center">
                                        </div>
                                    </div>
                                </div>

                                <!-- URL mode -->
                                <div x-show="imageMode === 'url'" x-cloak>
                                    <input type="url" name="image_url"
                                           placeholder="https://contoh.com/gambar.jpg"
                                           x-model="imageUrlInput"
                                           class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
                                    <div x-show="imageUrlInput" class="mt-2">
                                        <div class="relative w-full h-40 rounded-xl overflow-hidden border border-gray-200 bg-gray-50">
                                            <img :src="imageUrlInput" class="absolute inset-0 w-full h-full object-cover object-center" @error="previewError = true" @load="previewError = false">
                                        </div>
                                        <p x-show="previewError" class="text-xs text-red-500 mt-1">URL gambar tidak valid atau tidak dapat dimuat</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Available -->
                        <div class="flex items-center justify-between py-3 px-4 bg-gray-50 rounded-xl">
                            <div>
                                <p class="text-sm font-semibold text-gray-700">Tersedia untuk dipesan</p>
                                <p class="text-xs text-gray-400">Nonaktifkan untuk menyembunyikan dari menu user</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_available" value="1"
                                       {{ old('is_available', $menu->is_available ?? true) ? 'checked' : '' }}
                                       class="sr-only peer">
                                <div class="w-11 h-6 bg-gray-200 rounded-full peer peer-checked:bg-orange-500 peer-focus:ring-2 peer-focus:ring-orange-300 transition after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div>
                            </label>
                        </div>

                    </div>
                </div>

                <div class="flex gap-3 mt-5">
                    <button type="submit"
                            class="flex-1 bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-xl shadow transition">
                        {{ isset($menu) ? '💾 Simpan Perubahan' : '+ Tambah Menu' }}
                    </button>
                    <a href="{{ route('admin.menus.index') }}"
                       class="px-6 py-3 bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 font-semibold rounded-xl transition text-center">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function menuForm() {
            return {
                imageMode: 'upload',
                previewSrc: null,
                imageUrlInput: '',
                previewError: false,
                removeImage: false,
                previewFile(event) {
                    const file = event.target.files[0];
                    if (file) {
                        this.previewSrc = URL.createObjectURL(file);
                    }
                }
            }
        }
    </script>
</x-app-layout>
