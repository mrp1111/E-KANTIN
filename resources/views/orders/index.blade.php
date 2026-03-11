<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl text-gray-800 dark:text-gray-100">Riwayat Pesanan</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Semua pesananmu ada di sini</p>
            </div>
            <a href="{{ route('menu.index') }}"
               class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-semibold px-5 py-2.5 rounded-xl shadow transition text-sm">
                🛒 Pesan Lagi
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
            @if(session('error'))
                <div class="flex items-center gap-3 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 text-red-800 dark:text-red-300 px-4 py-3 rounded-xl mb-5">
                    <span class="text-red-500">✕</span> {{ session('error') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Menampilkan semua pesanan • urutkan terbaru</p>
                </div>
                <div class="p-4">
                    @if($orders->count() > 0)
                        <div class="space-y-3">
                            @foreach($orders as $order)
                                @php
                                    $borderMap = [
                                        'pending'       => 'border-yellow-300 bg-yellow-50',
                                        'confirmed'     => 'border-blue-300 bg-blue-50',
                                        'ready'         => 'border-green-300 bg-green-50',
                                        'picked_up'     => 'border-gray-200 bg-gray-50',
                                        'late'          => 'border-red-300 bg-red-50',
                                        'rescheduled'   => 'border-purple-300 bg-purple-50',
                                        'cancelled'     => 'border-gray-200 bg-gray-50',
                                        'auto_cancelled'=> 'border-gray-200 bg-gray-50',
                                    ];
                                    $cardClass = $borderMap[$order->status] ?? 'border-gray-200 bg-white';
                                @endphp
                                <div class="border rounded-xl p-4 {{ $cardClass }} transition">
                                    <!-- Header row -->
                                    <div class="flex items-start justify-between gap-3 mb-3">
                                        <div>
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <span class="font-bold text-gray-800 dark:text-gray-100">#{{ $order->id }}</span>
                                                @if(isset($order->pickup_time))
                                                    <span class="text-xs px-2 py-0.5 rounded-full font-semibold {{ $order->pickup_time === 'break_1' ? 'bg-orange-100 text-orange-700' : 'bg-blue-100 text-blue-700' }}">
                                                        📍 {{ $order->getPickupTimeLabel() }}
                                                    </span>
                                                @endif
                                                @if(isset($order->pickup_time))
                                                    <span class="text-xs text-gray-400">Deadline: {{ $order->getPickupWindowEnd() }}</span>
                                                @endif
                                            </div>
                                            <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">{{ $order->created_at->format('d M Y, H:i') }}</p>
                                            @if($order->picked_up_at)
                                                <p class="text-xs text-green-600 mt-0.5">✓ Diambil: {{ $order->picked_up_at->format('d M H:i') }}</p>
                                            @endif
                                        </div>
                                        <div class="text-right shrink-0">
                                            <p class="font-bold text-gray-800 dark:text-gray-100">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                                            <div class="mt-1">{!! $order->getStatusBadge() !!}</div>
                                        </div>
                                    </div>

                                    <!-- Items -->
                                    <div class="border-t border-white/60 pt-2 mb-3">
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($order->orderItems as $item)
                                                <span class="text-xs bg-white/70 dark:bg-gray-700/70 border border-gray-200 dark:border-gray-600 text-gray-700 dark:text-gray-300 px-2 py-1 rounded-lg">
                                                    {{ $item->menu->name }} <span class="font-semibold">×{{ $item->quantity }}</span>
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>

                                    @if($order->notes)
                                        <p class="text-xs text-gray-500 italic mb-3">📝 {{ $order->notes }}</p>
                                    @endif

                                    <!-- Actions -->
                                    <div class="flex items-center justify-between gap-2 pt-2 border-t border-white/60">
                                        <a href="{{ route('orders.show', $order) }}"
                                           class="text-xs px-3 py-1.5 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600 rounded-lg transition font-medium">
                                            Lihat Detail →
                                        </a>
                                        <div class="flex gap-2">
                                            @if(isset($order->pickup_time) && $order->canReschedule())
                                                <form action="{{ route('orders.reschedule', $order) }}" method="POST">
                                                    @csrf
                                                    <button onclick="return confirm('Pindahkan pesanan ke Istirahat 2 (12:00)?')"
                                                            class="text-xs px-3 py-1.5 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg transition font-medium">
                                                        🔄 Pindahkan
                                                    </button>
                                                </form>
                                            @endif
                                            @if(isset($order->pickup_time) && in_array($order->status, ['ready','late','rescheduled']) && !$order->picked_up_at)
                                                <form action="{{ route('orders.confirmPickup', $order) }}" method="POST">
                                                    @csrf
                                                    <button onclick="return confirm('Konfirmasi pesanan sudah diambil?')"
                                                            class="text-xs px-3 py-1.5 bg-green-500 hover:bg-green-600 text-white rounded-lg transition font-medium">
                                                        ✓ Ambil
                                                    </button>
                                                </form>
                                            @endif
                                            @if($order->status == 'pending')
                                                <form action="{{ route('orders.destroy', $order) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button onclick="return confirm('Yakin ingin membatalkan? Saldo akan dikembalikan.')"
                                                            class="text-xs px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 rounded-lg transition font-medium">
                                                        ✕ Batalkan
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-6">{{ $orders->links() }}</div>
                    @else
                        <div class="flex flex-col items-center justify-center py-20 text-gray-400 dark:text-gray-600">
                            <div class="text-6xl mb-4">📋</div>
                            <p class="text-lg font-semibold text-gray-500 dark:text-gray-400">Belum ada pesanan</p>
                            <p class="text-sm mt-1">Yuk pesan makananmu di kantin!</p>
                            <a href="{{ route('menu.index') }}"
                               class="mt-6 inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-semibold px-6 py-3 rounded-xl shadow transition">
                                🛒 Pesan Sekarang
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
