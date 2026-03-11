<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-extrabold text-xl uppercase tracking-wide text-blue-900 dark:text-blue-200">Kelola Menu</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5 font-medium">Manajemen data menu kantin</p>
            </div>
            <a href="{{ route('admin.menus.create') }}"
               class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-semibold px-5 py-2.5 rounded-xl shadow transition text-sm">
                + Tambah Menu
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="flex items-center gap-3 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-700 text-green-800 dark:text-green-300 px-4 py-3 rounded-xl mb-5">
                    <span class="text-green-500">✓</span> {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                @if($menus->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-xs text-gray-400 dark:text-gray-500 uppercase tracking-wide border-b border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50">
                                    <th class="px-5 py-3 text-left">Gambar</th>
                                    <th class="px-5 py-3 text-left">Nama</th>
                                    <th class="px-5 py-3 text-left">Kategori</th>
                                    <th class="px-5 py-3 text-right">Harga</th>
                                    <th class="px-5 py-3 text-center">Stok</th>
                                    <th class="px-5 py-3 text-center">Status</th>
                                    <th class="px-5 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 dark:divide-gray-700">
                                @foreach($menus as $menu)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                        <td class="px-5 py-3">
                                            <div class="relative w-12 h-12 rounded-xl overflow-hidden border border-gray-100 dark:border-gray-700 shrink-0 bg-orange-50 dark:bg-gray-700">
                                                @if($menu->image)
                                                    <img src="{{ $menu->getImageSrc() }}" alt="{{ $menu->name }}"
                                                         class="absolute inset-0 w-full h-full object-cover object-center"
                                                         onerror="this.remove(); this.parentElement.innerHTML='<span class=\'absolute inset-0 flex items-center justify-center text-2xl\'>🍱</span>'">
                                                @else
                                                    <span class="absolute inset-0 flex items-center justify-center text-2xl">🍱</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-5 py-3 font-semibold text-gray-800 dark:text-gray-100">{{ $menu->name }}</td>
                                        <td class="px-5 py-3 text-gray-500 dark:text-gray-400">{{ $menu->category->name }}</td>
                                        <td class="px-5 py-3 text-right font-semibold dark:text-gray-200">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                                        <td class="px-5 py-3 text-center">
                                            <span class="font-bold {{ $menu->stock > 5 ? 'text-green-700' : ($menu->stock > 0 ? 'text-yellow-600' : 'text-red-500') }}">
                                                {{ $menu->stock }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-3 text-center">
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $menu->is_available ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                                                {{ $menu->is_available ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-3 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <a href="{{ route('admin.menus.edit', $menu) }}"
                                                   class="text-xs bg-blue-50 hover:bg-blue-100 text-blue-600 px-3 py-1.5 rounded-lg transition font-medium">Edit</a>
                                                <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST">
                                                    @csrf @method('DELETE')
                                                    <button onclick="return confirm('Yakin hapus menu ini?')"
                                                            class="text-xs bg-red-50 hover:bg-red-100 text-red-500 px-3 py-1.5 rounded-lg transition font-medium">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="px-5 py-4 border-t border-gray-100 dark:border-gray-700">{{ $menus->links() }}</div>
                @else
                    <div class="flex flex-col items-center justify-center py-20 text-gray-400">
                        <div class="text-5xl mb-3">🍱</div>
                        <p class="font-medium text-gray-500">Belum ada menu</p>
                        <a href="{{ route('admin.menus.create') }}"
                           class="mt-4 bg-orange-500 hover:bg-orange-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition">+ Tambah Menu</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
