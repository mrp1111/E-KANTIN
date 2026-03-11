<x-app-layout>
    <x-slot name="header">
        <div>
                <h2 class="font-bold text-xl text-gray-800 dark:text-gray-100">Menu Kantin</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Pilih makananmu dan tentukan waktu pengambilan</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="flex items-center gap-3 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-700 text-green-800 dark:text-green-300 px-4 py-3 rounded-xl mb-5">
                    <span class="text-green-500">✓</span> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="flex items-center gap-3 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 text-red-800 dark:text-red-300 px-4 py-3 rounded-xl mb-5">
                    <span class="text-red-500">✕</span> {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('orders.store') }}" method="POST" id="orderForm">
                @csrf
                <input type="hidden" name="notes" id="notesInput">

                <div class="flex flex-col lg:flex-row gap-6">
                    <!-- Left: Menu Items -->
                    <div class="flex-1 space-y-6">
                        @foreach($categories as $category)
                            @if($category->menus->count() > 0)
                                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                                    <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50">
                                        <h3 class="font-bold text-gray-800 dark:text-gray-100 text-lg">{{ $category->name }}</h3>
                                        @if($category->description)
                                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">{{ $category->description }}</p>
                                        @endif
                                    </div>
                                    <div class="p-4 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                                        @foreach($category->menus as $menu)
                                            <div class="border border-gray-100 dark:border-gray-700 rounded-xl p-4 hover:shadow-md hover:border-orange-200 dark:hover:border-orange-700 transition group {{ $menu->stock <= 0 ? 'opacity-60' : '' }}">
                                                <!-- Image -->
                                                <div class="relative w-full h-28 rounded-lg overflow-hidden mb-3 bg-gradient-to-br from-orange-50 to-amber-100 shrink-0">
                                                    @if($menu->image)
                                                        <img src="{{ $menu->getImageSrc() }}" alt="{{ $menu->name }}"
                                                             class="absolute inset-0 w-full h-full object-cover object-center group-hover:scale-105 transition duration-300"
                                                             onerror="this.remove(); document.getElementById('fb_{{ $menu->id }}').style.display='flex'">
                                                        <div id="fb_{{ $menu->id }}" class="absolute inset-0 hidden items-center justify-center text-4xl">🍱</div>
                                                    @else
                                                        <div class="absolute inset-0 flex items-center justify-center text-4xl">🍱</div>
                                                    @endif
                                                </div>
                                                <h4 class="font-semibold text-gray-800 dark:text-gray-100">{{ $menu->name }}</h4>
                                                @if($menu->description)
                                                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5 line-clamp-2">{{ $menu->description }}</p>
                                                @endif
                                                <div class="flex items-center justify-between mt-2">
                                                    <p class="text-orange-600 font-bold">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                                                    <span class="text-xs {{ $menu->stock > 5 ? 'text-green-600' : ($menu->stock > 0 ? 'text-yellow-600' : 'text-red-500') }} font-medium">
                                                        Stok: {{ $menu->stock }}
                                                    </span>
                                                </div>

                                                @if($menu->stock > 0)
                                                    <div class="flex items-center gap-2 mt-3">
                                                        <button type="button"
                                                                onclick="changeQty('{{ $menu->id }}', -1)"
                                                                class="w-8 h-8 rounded-full bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 font-bold text-lg flex items-center justify-center transition">−</button>
                                                        <input type="number"
                                                               id="qty_{{ $menu->id }}"
                                                               name="items[{{ $menu->id }}][quantity]"
                                                               min="0"
                                                               max="{{ $menu->stock }}"
                                                               value="0"
                                                               class="w-12 text-center border border-gray-200 dark:border-gray-600 rounded-lg py-1 text-sm font-semibold bg-white dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-300"
                                                               data-price="{{ $menu->price }}"
                                                               data-menu-id="{{ $menu->id }}">
                                                        <button type="button"
                                                                onclick="changeQty('{{ $menu->id }}', 1, {{ $menu->stock }})"
                                                                class="w-8 h-8 rounded-full bg-orange-500 hover:bg-orange-600 text-white font-bold text-lg flex items-center justify-center transition">+</button>
                                                        <input type="hidden" name="items[{{ $menu->id }}][menu_id]" value="{{ $menu->id }}">
                                                    </div>
                                                @else
                                                    <div class="mt-3">
                                                        <span class="inline-block px-3 py-1 bg-red-50 text-red-500 text-xs font-semibold rounded-full border border-red-100">Habis</span>
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <!-- Right: Order Summary (sticky) -->
                    <div class="lg:w-80 shrink-0">
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 sticky top-20">
                            <!-- Header -->
                            <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50 rounded-t-2xl">
                                <h3 class="font-bold text-gray-800 dark:text-gray-100">🛒 Ringkasan Pesanan</h3>
                            </div>

                            <div class="p-5 space-y-4">
                                <!-- Operating Hours -->
                                @if(env('DUMMY_MODE'))
                                    <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700 rounded-xl p-3 text-sm">
                                        <p class="font-semibold text-green-800 dark:text-green-300">Mode Dummy Aktif: Pemesanan bisa kapan saja</p>
                                    </div>
                                @else
                                    <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-700 rounded-xl p-3 text-sm">
                                        <p class="font-semibold text-amber-800 dark:text-amber-300">⏰ Jam Pemesanan: 08:00 – 13:00</p>
                                        <p class="text-amber-600 dark:text-amber-400 text-xs mt-0.5">Di luar jam ini pesanan ditolak</p>
                                    </div>
                                @endif

                                <!-- Total -->
                                <div class="flex items-center justify-between py-2 border-b border-gray-100 dark:border-gray-700">
                                    <span class="text-gray-600 dark:text-gray-300 font-medium">Total</span>
                                    <span class="text-xl font-extrabold text-orange-600" id="totalPrice">Rp 0</span>
                                </div>

                                <!-- Pickup Time -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">Waktu Pengambilan <span class="text-red-500">*</span></label>
                                    <div class="space-y-2">
                                        <label class="flex items-start gap-3 p-3 border border-gray-200 dark:border-gray-600 rounded-xl cursor-pointer hover:border-orange-300 hover:bg-orange-50 dark:hover:bg-orange-900/20 transition has-[:checked]:border-orange-400 has-[:checked]:bg-orange-50 dark:has-[:checked]:bg-orange-900/20">
                                            <input type="radio" name="pickup_time" value="break_1" class="mt-0.5 accent-orange-500" required>
                                            <div>
                                                <p class="font-semibold text-sm text-gray-800 dark:text-gray-100">Istirahat 1 — 09:20</p>
                                                <p class="text-xs text-gray-500 dark:text-gray-400">Ambil jam 09:20 – 09:50</p>
                                                <p class="text-xs text-orange-500 mt-0.5">⚠️ Telat? Bisa pindah ke Break 2 atau batal</p>
                                            </div>
                                        </label>
                                        <label class="flex items-start gap-3 p-3 border border-gray-200 dark:border-gray-600 rounded-xl cursor-pointer hover:border-blue-300 hover:bg-blue-50 dark:hover:bg-blue-900/20 transition has-[:checked]:border-blue-400 has-[:checked]:bg-blue-50 dark:has-[:checked]:bg-blue-900/20">
                                            <input type="radio" name="pickup_time" value="break_2" class="mt-0.5 accent-blue-500" required>
                                            <div>
                                                <p class="font-semibold text-sm text-gray-800 dark:text-gray-100">Istirahat 2 — 12:00</p>
                                                <p class="text-xs text-gray-500 dark:text-gray-400">Ambil jam 12:00 – 12:30</p>
                                                <p class="text-xs text-red-500 mt-0.5">⚠️ Telat &gt; 12:30 → otomatis dibatalkan</p>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <!-- Notes -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-1.5">Catatan <span class="text-gray-400 font-normal">(opsional)</span></label>
                                    <textarea id="orderNotes" class="w-full border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300 resize-none" rows="2" placeholder="Contoh: sambal banyak, tanpa timun..."></textarea>
                                </div>

                                <button type="submit"
                                        class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-xl shadow transition text-sm">
                                    Pesan Sekarang →
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function changeQty(menuId, delta, max) {
            const input = document.getElementById('qty_' + menuId);
            let val = parseInt(input.value) || 0;
            val = val + delta;
            if (val < 0) val = 0;
            if (max !== undefined && val > max) val = max;
            input.value = val;
            input.dispatchEvent(new Event('input'));
        }

        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('orderForm');
            const inputs = form.querySelectorAll('input[type="number"]');
            const totalPriceEl = document.getElementById('totalPrice');
            const notesTextarea = document.getElementById('orderNotes');
            const notesInput = document.getElementById('notesInput');
            const break1Radio = form.querySelector('input[value="break_1"]');
            const break2Radio = form.querySelector('input[value="break_2"]');

            // Check time and disable break_1 if past 09:20 (kecuali dummy mode)
            @if(!env('DUMMY_MODE'))
            function checkPickupTimeAvailability() {
                const now = new Date();
                const hours = now.getHours();
                const minutes = now.getMinutes();
                const currentMinutes = hours * 60 + minutes;
                const break1Time = 9 * 60 + 20; // 09:20
                
                if (currentMinutes >= break1Time) {
                    if (break1Radio) {
                        break1Radio.disabled = true;
                        break1Radio.parentElement.classList.add('opacity-50');
                        break1Radio.parentElement.classList.remove('cursor-pointer');
                        const warningText = break1Radio.parentElement.querySelector('.text-xs');
                        if (warningText) {
                            warningText.textContent = '❌ Sudah melewati jam istirahat 1';
                        }
                    }
                    if (break2Radio) {
                        break2Radio.checked = true;
                    }
                }
            }
            checkPickupTimeAvailability();
            @endif

            function updateTotal() {
                let total = 0;
                inputs.forEach(input => {
                    const quantity = parseInt(input.value) || 0;
                    const price = parseFloat(input.dataset.price) || 0;
                    total += quantity * price;
                });
                
                totalPriceEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
            }

            inputs.forEach(input => {
                input.addEventListener('input', updateTotal);
            });

            form.addEventListener('submit', function(e) {
                // Check ordering time (08:00 - 13:00) hanya jika bukan dummy mode
                @if(!env('DUMMY_MODE'))
                const now = new Date();
                const hours = now.getHours();
                const minutes = now.getMinutes();
                const currentMinutes = hours * 60 + minutes;
                const orderStart = 8 * 60; // 08:00
                const orderEnd = 13 * 60;  // 13:00

                if (currentMinutes < orderStart || currentMinutes >= orderEnd) {
                    e.preventDefault();
                    alert('Pemesanan hanya dapat dilakukan antara jam 08:00 - 13:00!');
                    return false;
                }
                @endif

                // Remove items with 0 quantity
                inputs.forEach(input => {
                    if (parseInt(input.value) === 0 || !input.value) {
                        const menuId = input.dataset.menuId;
                        const quantityInput = input;
                        const menuIdInput = form.querySelector(`input[name="items[${menuId}][menu_id]"]`);
                        if (quantityInput) quantityInput.remove();
                        if (menuIdInput) menuIdInput.remove();
                    }
                });

                // Set notes
                notesInput.value = notesTextarea.value;

                // Check if any items selected
                const remainingInputs = form.querySelectorAll('input[name*="[quantity]"]');
                if (remainingInputs.length === 0) {
                    e.preventDefault();
                    alert('Pilih minimal 1 menu!');
                    return false;
                }

                // Check if pickup time is selected
                const pickupTime = form.querySelector('input[name="pickup_time"]:checked');
                if (!pickupTime) {
                    e.preventDefault();
                    alert('Pilih waktu pengambilan pesanan!');
                    return false;
                }
            });
        });
    </script>
</x-app-layout>
