<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center gap-3 flex-wrap">
                    <h2 class="font-bold text-xl text-gray-800 dark:text-gray-100">Detail Pesanan #{{ $order->id }}</h2>
                    {!! $order->getStatusBadge() !!}
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">{{ $order->created_at->format('d M Y, H:i') }}</p>
            </div>
            <a href="{{ route('orders.index') }}"
               class="inline-flex items-center gap-1.5 text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 px-4 py-2 rounded-xl transition">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            @if(session('success'))
                <div class="flex items-center gap-3 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-700 text-green-800 dark:text-green-300 px-4 py-3 rounded-xl">
                    <span class="text-green-500">✓</span> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="flex items-center gap-3 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 text-red-800 dark:text-red-300 px-4 py-3 rounded-xl">
                    <span class="text-red-500">✕</span> {{ session('error') }}
                </div>
            @endif

            <!-- Pickup Time Box -->
            @if(isset($order->pickup_time))
                @php
                    $isLate = $order->isLate();
                    $boxClass = $isLate ? 'border-red-300 bg-red-50 dark:bg-red-900/20 dark:border-red-700' : 'border-orange-200 bg-orange-50 dark:bg-orange-900/20 dark:border-orange-700';
                    $iconClass = $order->pickup_time === 'break_1' ? 'bg-orange-500' : 'bg-blue-500';
                @endphp
                <div class="border {{ $boxClass }} rounded-2xl p-5">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 {{ $iconClass }} rounded-full flex items-center justify-center text-white text-lg shrink-0">📍</div>
                        <div class="flex-1">
                            <p class="font-semibold text-gray-800 dark:text-gray-100">{{ $order->getPickupTimeLabel() }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-300 mt-0.5">Batas pengambilan: <strong>{{ $order->getPickupWindowEnd() }}</strong></p>
                            @if($order->picked_up_at)
                                <p class="text-sm text-green-700 font-semibold mt-1">✓ Sudah diambil pada {{ $order->picked_up_at->format('d M Y, H:i') }}</p>
                            @elseif($isLate)
                                <p class="text-sm text-red-700 font-semibold mt-1">⚠️ Terlambat! Segera ambil atau pindahkan ke Istirahat 2.</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <!-- Items Card -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50 flex items-center justify-between">
                    <h3 class="font-semibold text-gray-700 dark:text-gray-200">Item Pesanan</h3>
                    <span class="text-sm text-gray-400 dark:text-gray-500">{{ $order->orderItems->count() }} item</span>
                </div>
                <div class="divide-y divide-gray-50 dark:divide-gray-700">
                    @foreach($order->orderItems as $item)
                        <div class="flex items-center gap-4 px-6 py-4">
                            <div class="w-10 h-10 rounded-xl bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center text-orange-600 dark:text-orange-400 font-bold text-sm shrink-0">
                                ×{{ $item->quantity }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-gray-800 dark:text-gray-100">{{ $item->menu->name }}</p>
                                @if($item->menu->description)
                                    <p class="text-xs text-gray-400 dark:text-gray-500 truncate">{{ $item->menu->description }}</p>
                                @endif
                            </div>
                            <div class="text-right shrink-0">
                                <p class="font-bold text-gray-800 dark:text-gray-100">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                                <p class="text-xs text-gray-400 dark:text-gray-500">@ Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700/50 flex items-center justify-between border-t border-gray-100 dark:border-gray-700">
                    <span class="font-semibold text-gray-700 dark:text-gray-200">Total</span>
                    <span class="text-xl font-extrabold text-gray-800 dark:text-gray-100">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
            </div>

            @if($order->notes)
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 px-6 py-4">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">📝 Catatan</p>
                    <p class="text-gray-700 dark:text-gray-300">{{ $order->notes }}</p>
                </div>
            @endif

            <!-- Actions -->
            <div class="flex flex-wrap gap-3">
                @if(isset($order->pickup_time) && $order->canReschedule())
                    <form action="{{ route('orders.reschedule', $order) }}" method="POST">
                        @csrf
                        <button onclick="return confirm('Pindahkan pesanan ke Istirahat 2 (12:00)? Harus diambil sebelum 12:30.')"
                                class="inline-flex items-center gap-2 px-5 py-2.5 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold rounded-xl shadow transition text-sm">
                            🔄 Pindahkan ke Istirahat 2
                        </button>
                    </form>
                @endif

                @if(isset($order->pickup_time) && in_array($order->status, ['ready','late','rescheduled']) && !$order->picked_up_at)
                    <form action="{{ route('orders.confirmPickup', $order) }}" method="POST">
                        @csrf
                        <button onclick="return confirm('Konfirmasi pesanan sudah diambil?')"
                                class="inline-flex items-center gap-2 px-5 py-2.5 bg-green-500 hover:bg-green-600 text-white font-semibold rounded-xl shadow transition text-sm">
                            ✓ Konfirmasi Sudah Diambil
                        </button>
                    </form>
                @endif

                @if($order->status == 'pending')
                    <form action="{{ route('orders.destroy', $order) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin ingin membatalkan pesanan ini? Saldo akan dikembalikan.')"
                                class="inline-flex items-center gap-2 px-5 py-2.5 bg-red-50 dark:bg-red-900/20 hover:bg-red-100 dark:hover:bg-red-900/40 text-red-600 dark:text-red-400 border border-red-200 dark:border-red-700 font-semibold rounded-xl transition text-sm">
                            ✕ Batalkan Pesanan
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
