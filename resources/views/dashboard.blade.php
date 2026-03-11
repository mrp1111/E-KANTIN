<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl text-orange-600 dark:text-orange-400">Halo, {{ Auth::user()->name }}!</h2>
                <p class="text-sm text-orange-500 dark:text-orange-300 mt-0.5">Selamat datang di Kantin — pesan makananmu sekarang</p>
            </div>
            <a href="{{ route('menu.index') }}"
               class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-semibold px-5 py-2.5 rounded-xl shadow transition text-sm">
                Pesan Sekarang
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Flash Message -->
            @if(session('success'))
                <div class="flex items-center gap-3 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-700 text-green-800 dark:text-green-300 px-4 py-3 rounded-xl">
                    <span class="text-green-500 text-lg">✓</span>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="flex items-center gap-3 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 text-red-800 dark:text-red-300 px-4 py-3 rounded-xl">
                    <span class="text-red-500 text-lg">✕</span>
                    {{ session('error') }}
                </div>
            @endif

            <!-- Top Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <!-- Balance -->
                <div class="sm:col-span-1 bg-gradient-to-br from-green-500 to-emerald-600 text-white rounded-2xl shadow-md p-6 relative">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-green-100 text-sm font-medium">Saldo Kamu</span>
                        <span class="text-2xl">💰</span>
                    </div>
                    <p class="text-3xl font-extrabold tracking-tight">
                        Rp {{ number_format($user->balance, 0, ',', '.') }}
                    </p>
                    <p class="text-green-100 text-xs mt-2">Digunakan untuk membayar pesanan</p>
                    <button @click="openTopup = true" class="absolute top-4 right-20 bg-white/20 hover:bg-white/40 text-white font-bold px-3 py-1.5 rounded-lg text-xs shadow transition flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        Top Up
                    </button>
                    <button @click="openDummyQris = true" class="absolute top-4 right-4 bg-orange-400 hover:bg-orange-600 text-white font-bold px-3 py-1.5 rounded-lg text-xs shadow transition flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a5 5 0 00-10 0v2a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2v-6a2 2 0 00-2-2z" /></svg>
                        Dummy QRIS
                    </button>
                </div>
            <!-- Transaction History -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 mt-6">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 dark:border-gray-700">
                    <h3 class="font-semibold text-gray-800 dark:text-gray-100">Riwayat Saldo</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-gray-700/30">
                                <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Tanggal</th>
                                <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Tipe</th>
                                <th class="px-6 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Deskripsi</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Nominal</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Saldo Akhir</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($user->transactions()->latest()->limit(5)->get() as $trx)
                            <tr>
                                <td class="px-6 py-2 whitespace-nowrap">{{ $trx->created_at->format('d M Y H:i') }}</td>
                                <td class="px-6 py-2 whitespace-nowrap capitalize">
                                    @if($trx->type === 'topup')
                                        <span class="text-green-600 font-bold">Top Up</span>
                                    @elseif($trx->type === 'order')
                                        <span class="text-orange-600 font-bold">Pembayaran</span>
                                    @elseif($trx->type === 'refund')
                                        <span class="text-blue-600 font-bold">Refund</span>
                                    @endif
                                </td>
                                <td class="px-6 py-2 whitespace-nowrap">{{ $trx->description ?? '-' }}</td>
                                <td class="px-6 py-2 whitespace-nowrap text-right">
                                    @if($trx->type === 'topup' || $trx->type === 'refund')
                                        <span class="text-green-600 font-bold">+Rp {{ number_format($trx->amount, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-red-600 font-bold">-Rp {{ number_format($trx->amount, 0, ',', '.') }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-2 whitespace-nowrap text-right">Rp {{ number_format($trx->balance_after, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-400 dark:text-gray-500">Belum ada transaksi saldo</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Top Up Modal (Alpine.js) -->
            <div x-data="{ openTopup: false, openDummyQris: false }">
                <!-- Modal Top Up Biasa -->
                <div x-show="openTopup" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
                <div @click.away="openTopup = false" class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 w-full max-w-md">
                    <h2 class="text-lg font-bold mb-4 text-gray-800 dark:text-gray-100">Top Up Saldo</h2>
                    <form action="{{ route('saldo.topup') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="amount" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nominal Top Up</label>
                            <input type="number" min="1000" step="1000" name="amount" id="amount" required class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-orange-500 focus:border-orange-500">
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" @click="openTopup = false" class="px-4 py-2 rounded-lg bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200">Batal</button>
                            <button type="submit" class="px-4 py-2 rounded-lg bg-orange-500 hover:bg-orange-600 text-white font-semibold">Top Up</button>
                        </div>
                        <p class="text-xs text-gray-400 mt-2">Pembayaran QRIS/transfer akan tersedia setelah submit.</p>
                    </form>
                </div>

                <!-- Modal Dummy QRIS -->
                <div x-show="openDummyQris" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
                    <div @click.away="openDummyQris = false" class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 w-full max-w-md">
                        <h2 class="text-lg font-bold mb-4 text-gray-800 dark:text-gray-100">Top Up Dummy QRIS</h2>
                        <form action="{{ route('saldo.dummyqris') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label for="dummy_amount" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nominal Top Up Dummy</label>
                                <input type="number" min="1000" step="1000" name="amount" id="dummy_amount" value="10000" required class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-orange-500 focus:border-orange-500">
                            </div>
                            <div class="flex justify-end gap-2">
                                <button type="button" @click="openDummyQris = false" class="px-4 py-2 rounded-lg bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200">Batal</button>
                                <button type="submit" class="px-4 py-2 rounded-lg bg-orange-500 hover:bg-orange-600 text-white font-semibold">Top Up Dummy</button>
                            </div>
                            <p class="text-xs text-gray-400 mt-2">Saldo akan langsung bertambah secara dummy (simulasi QRIS).</p>
                        </form>
                    </div>
                </div>
            </div>

                <!-- Jam Pemesanan -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-gray-500 dark:text-gray-400 text-sm font-medium">Jam Pemesanan</span>
                        <span class="text-2xl">🕗</span>
                    </div>
                    <p class="text-2xl font-bold text-gray-800 dark:text-gray-100">08:00 – 13:00</p>
                    <p class="text-gray-400 dark:text-gray-500 text-xs mt-2">Di luar jam ini pesanan ditolak</p>
                </div>

                <!-- Slot Ambil -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-gray-500 dark:text-gray-400 text-sm font-medium">Slot Pengambilan</span>
                        <span class="text-2xl">📍</span>
                    </div>
                    <div class="space-y-2 mt-1">
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-semibold text-gray-700 dark:text-gray-300">Istirahat 1</span>
                            <span class="text-orange-600 font-bold">09:20 – 09:50</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-semibold text-gray-700 dark:text-gray-300">Istirahat 2</span>
                            <span class="text-blue-600 font-bold">12:00 – 12:30</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 dark:border-gray-700">
                    <h3 class="font-semibold text-gray-800 dark:text-gray-100">Pesanan Terakhir</h3>
                    <a href="{{ route('orders.index') }}" class="text-orange-600 hover:text-orange-700 text-sm font-medium">Lihat Semua →</a>
                </div>

                @if($recentOrders->count() > 0)
                    <div class="divide-y divide-gray-50">
                        @foreach($recentOrders as $order)
                            @php
                                $statusColors = [
                                    'pending'       => 'bg-yellow-50 border-yellow-200 dark:bg-yellow-900/20 dark:border-yellow-700',
                                    'confirmed'     => 'bg-blue-50 border-blue-200 dark:bg-blue-900/20 dark:border-blue-700',
                                    'ready'         => 'bg-green-50 border-green-200 dark:bg-green-900/20 dark:border-green-700',
                                    'picked_up'     => 'bg-gray-50 border-gray-200 dark:bg-gray-700/30 dark:border-gray-600',
                                    'late'          => 'bg-red-50 border-red-200 dark:bg-red-900/20 dark:border-red-700',
                                    'rescheduled'   => 'bg-purple-50 border-purple-200 dark:bg-purple-900/20 dark:border-purple-700',
                                    'cancelled'     => 'bg-gray-50 border-gray-200 dark:bg-gray-700/30 dark:border-gray-600',
                                    'auto_cancelled'=> 'bg-gray-50 border-gray-200 dark:bg-gray-700/30 dark:border-gray-600',
                                ];
                                $cardClass = $statusColors[$order->status] ?? 'bg-white border-gray-100';
                            @endphp
                            <div class="mx-4 my-3 border rounded-xl p-4 {{ $cardClass }}">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                                <span class="font-semibold text-gray-800 dark:text-gray-100">#{{ $order->id }}</span>
                                            @if(isset($order->pickup_time))
                                                <span class="text-xs px-2 py-0.5 rounded-full {{ $order->pickup_time === 'break_1' ? 'bg-orange-100 text-orange-700' : 'bg-blue-100 text-blue-700' }} font-medium">
                                                    {{ $order->getPickupTimeLabel() }}
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">{{ $order->created_at->format('d M Y, H:i') }}</p>
                                        @if($order->orderItems->count())
                                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1 truncate">
                                                {{ $order->orderItems->map(fn($i) => $i->menu->name . ' x' . $i->quantity)->join(', ') }}
                                            </p>
                                        @endif
                                    </div>
                                    <div class="text-right shrink-0">
                                        <p class="font-bold text-gray-800 dark:text-gray-100">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                                        <div class="mt-1">{!! $order->getStatusBadge() !!}</div>
                                    </div>
                                </div>
                                <div class="mt-3 flex justify-end gap-2">
                                    <a href="{{ route('orders.show', $order) }}"
                                       class="text-xs px-3 py-1.5 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600 rounded-lg transition">Detail</a>
                                    @if($order->canReschedule())
                                        <form action="{{ route('orders.reschedule', $order) }}" method="POST">
                                            @csrf
                                            <button onclick="return confirm('Pindahkan ke Istirahat 2?')"
                                                    class="text-xs px-3 py-1.5 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg transition">Pindahkan</button>
                                        </form>
                                    @endif
                                    @if(in_array($order->status, ['ready','late','rescheduled']) && !$order->picked_up_at)
                                        <form action="{{ route('orders.confirmPickup', $order) }}" method="POST">
                                            @csrf
                                            <button onclick="return confirm('Konfirmasi sudah diambil?')"
                                                    class="text-xs px-3 py-1.5 bg-green-500 hover:bg-green-600 text-white rounded-lg transition">✓ Ambil</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center py-16 text-gray-400 dark:text-gray-600">
                        <div class="text-5xl mb-3">🍽️</div>
                        <p class="font-medium text-gray-500 dark:text-gray-400">Belum ada pesanan</p>
                        <p class="text-sm mt-1">Yuk pesan makanan favoritmu!</p>
                        <a href="{{ route('menu.index') }}"
                           class="mt-5 inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-semibold px-5 py-2.5 rounded-xl shadow text-sm transition">
                            Lihat Menu
                        </a>
                    </div>
                @endif
            </div>

            <!-- Info Banner -->
            <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-700 rounded-2xl p-5">
                <div class="flex gap-3">
                    <span class="text-xl shrink-0">⚠️</span>
                    <div class="text-sm text-amber-800 dark:text-amber-300 space-y-1">
                        <p class="font-semibold">Perhatian! Aturan Pengambilan</p>
                        <p>• Istirahat 1 (09:20): ambil sebelum 09:50. Jika telat, bisa dipindah ke Istirahat 2 atau dibatalkan (saldo kembali).</p>
                        <p>• Istirahat 2 (12:00): ambil sebelum 12:30. Jika telat, pesanan <strong>otomatis dibatalkan</strong> dan saldo dikembalikan.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
