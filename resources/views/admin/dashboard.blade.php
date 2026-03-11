<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-extrabold text-xl uppercase tracking-wide text-blue-900 dark:text-blue-200">Dashboard Admin</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5 font-medium">Pantau aktivitas dan laporan kantin</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Stats Row -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-gray-400 dark:text-gray-500 text-xs font-medium uppercase tracking-wide">Total Users</span>
                        <span class="text-2xl">👥</span>
                    </div>
                    <p class="text-3xl font-extrabold text-gray-800 dark:text-gray-100">{{ $totalUsers }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-gray-400 dark:text-gray-500 text-xs font-medium uppercase tracking-wide">Total Menu</span>
                        <span class="text-2xl">🍱</span>
                    </div>
                    <p class="text-3xl font-extrabold text-gray-800 dark:text-gray-100">{{ $totalMenus }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-gray-400 dark:text-gray-500 text-xs font-medium uppercase tracking-wide">Pesanan Hari Ini</span>
                        <span class="text-2xl">📋</span>
                    </div>
                    <p class="text-3xl font-extrabold text-gray-800 dark:text-gray-100">{{ $todayOrders }}</p>
                </div>
                <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl shadow-md p-5 text-white">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-green-100 text-xs font-medium uppercase tracking-wide">Revenue Hari Ini</span>
                        <span class="text-2xl">💰</span>
                    </div>
                    <p class="text-2xl font-extrabold">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
                    <p class="text-green-100 text-xs mt-1">Total: Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                </div>
            </div>

            <!-- Status Pills -->
            <div class="grid grid-cols-3 gap-4">
                <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-700 rounded-2xl p-4 text-center">
                    <p class="text-3xl font-extrabold text-yellow-700 dark:text-yellow-400">{{ $pendingOrders }}</p>
                    <p class="text-xs text-yellow-600 dark:text-yellow-500 font-semibold mt-1">Menunggu</p>
                </div>
                <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700 rounded-2xl p-4 text-center">
                    <p class="text-3xl font-extrabold text-green-700 dark:text-green-400">{{ $readyOrders }}</p>
                    <p class="text-xs text-green-600 dark:text-green-500 font-semibold mt-1">Siap Diambil</p>
                </div>
                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-2xl p-4 text-center">
                    <p class="text-3xl font-extrabold text-blue-700 dark:text-blue-400">{{ $totalCategories }}</p>
                    <p class="text-xs text-blue-600 dark:text-blue-500 font-semibold mt-1">Kategori</p>
                </div>
            </div>

            <!-- Low Stock Alert -->
            @if($lowStockMenus->count() > 0)
                <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-700 rounded-2xl p-4">
                    <div class="flex items-start gap-3">
                        <span class="text-xl">⚠️</span>
                        <div>
                            <p class="font-semibold text-amber-800 dark:text-amber-300 text-sm">Stok Menipis!</p>
                            <div class="flex flex-wrap gap-2 mt-2">
                                @foreach($lowStockMenus as $menu)
                                    <span class="bg-amber-100 dark:bg-amber-900/40 text-amber-800 dark:text-amber-300 border border-amber-200 dark:border-amber-700 text-xs px-2.5 py-1 rounded-full font-medium">
                                        {{ $menu->name }} — {{ $menu->stock }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Pickup Panels -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <!-- Break 1 -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-orange-200 dark:border-orange-800 overflow-hidden">
                    <div class="flex items-center justify-between px-5 py-4 bg-orange-50 dark:bg-orange-900/20 border-b border-orange-100 dark:border-orange-800">
                        <div>
                            <h3 class="font-bold text-orange-800 dark:text-orange-300">📍 Istirahat 1</h3>
                            <p class="text-xs text-orange-600 dark:text-orange-400 mt-0.5">09:20 – 09:50</p>
                        </div>
                        <span class="bg-orange-100 dark:bg-orange-900/40 text-orange-700 dark:text-orange-300 border border-orange-200 dark:border-orange-700 px-3 py-1 rounded-full text-sm font-bold">
                            {{ $break1Orders->count() }}
                        </span>
                    </div>
                    <div class="p-3">
                        @if($break1Orders->count() > 0)
                            <div class="space-y-2 max-h-80 overflow-y-auto">
                                @foreach($break1Orders as $order)
                                    <div class="border border-gray-100 dark:border-gray-700 rounded-xl p-3 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                        <div class="flex items-start justify-between gap-2">
                                            <div>
                                                <p class="font-semibold text-sm text-gray-800 dark:text-gray-100">#{{ $order->id }} — {{ $order->user->name }}</p>
                                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">{{ $order->orderItems->count() }} item · Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                                                @if($order->isLate())
                                                    <p class="text-xs text-red-600 font-semibold mt-1">⚠️ Terlambat</p>
                                                @else
                                                    <p class="text-xs text-gray-400 dark:text-gray-500">Deadline: {{ $order->pickup_deadline->format('H:i') }}</p>
                                                @endif
                                            </div>
                                            <div class="flex flex-col items-end gap-1.5 shrink-0">
                                                {!! $order->getStatusBadge() !!}
                                                <div class="flex gap-1.5 mt-1">
                                                    @if(in_array($order->status, ['pending','confirmed']))
                                                        <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                                                            @csrf @method('PATCH')
                                                            <input type="hidden" name="status" value="ready">
                                                            <button class="text-xs bg-green-500 hover:bg-green-600 text-white px-2.5 py-1 rounded-lg transition">Siap</button>
                                                        </form>
                                                    @endif
                                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-xs bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-600 dark:text-gray-300 px-2.5 py-1 rounded-lg transition">Detail</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="flex flex-col items-center justify-center py-12 text-gray-400">
                                <div class="text-4xl mb-2">📭</div>
                                <p class="font-medium text-gray-500">Tidak ada orderan</p>
                                <p class="text-xs mt-1">untuk istirahat 1 hari ini</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Break 2 -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-blue-200 dark:border-blue-800 overflow-hidden">
                    <div class="flex items-center justify-between px-5 py-4 bg-blue-50 dark:bg-blue-900/20 border-b border-blue-100 dark:border-blue-800">
                        <div>
                            <h3 class="font-bold text-blue-800 dark:text-blue-300">📍 Istirahat 2</h3>
                            <p class="text-xs text-blue-600 dark:text-blue-400 mt-0.5">12:00 – 12:30</p>
                        </div>
                        <span class="bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-700 px-3 py-1 rounded-full text-sm font-bold">
                            {{ $break2Orders->count() }}
                        </span>
                    </div>
                    <div class="p-3">
                        @if($break2Orders->count() > 0)
                            <div class="space-y-2 max-h-80 overflow-y-auto">
                                @foreach($break2Orders as $order)
                                    <div class="border border-gray-100 dark:border-gray-700 rounded-xl p-3 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                        <div class="flex items-start justify-between gap-2">
                                            <div>
                                                <p class="font-semibold text-sm text-gray-800 dark:text-gray-100">#{{ $order->id }} — {{ $order->user->name }}</p>
                                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">{{ $order->orderItems->count() }} item · Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                                                @if($order->is_rescheduled)
                                                    <p class="text-xs text-purple-600 font-medium">🔄 Dijadwal ulang</p>
                                                @endif
                                                @if($order->isLate())
                                                    <p class="text-xs text-red-600 font-semibold">⚠️ Akan dibatalkan otomatis</p>
                                                @else
                                                    <p class="text-xs text-gray-400 dark:text-gray-500">Deadline: {{ $order->pickup_deadline->format('H:i') }}</p>
                                                @endif
                                            </div>
                                            <div class="flex flex-col items-end gap-1.5 shrink-0">
                                                {!! $order->getStatusBadge() !!}
                                                <div class="flex gap-1.5 mt-1">
                                                    @if(in_array($order->status, ['pending','confirmed','rescheduled']))
                                                        <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                                                            @csrf @method('PATCH')
                                                            <input type="hidden" name="status" value="ready">
                                                            <button class="text-xs bg-green-500 hover:bg-green-600 text-white px-2.5 py-1 rounded-lg transition">Siap</button>
                                                        </form>
                                                    @endif
                                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-xs bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-600 dark:text-gray-300 px-2.5 py-1 rounded-lg transition">Detail</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="flex flex-col items-center justify-center py-12 text-gray-400">
                                <div class="text-4xl mb-2">📭</div>
                                <p class="font-medium text-gray-500">Tidak ada orderan</p>
                                <p class="text-xs mt-1">untuk istirahat 2 hari ini</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50">
                    <h3 class="font-semibold text-gray-800 dark:text-gray-100">Pesanan Terbaru</h3>
                    <a href="{{ route('admin.orders.index') }}" class="text-orange-600 hover:text-orange-700 text-sm font-medium">Lihat Semua →</a>
                </div>
                @if($recentOrders->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-xs text-gray-400 dark:text-gray-500 uppercase tracking-wide border-b border-gray-100 dark:border-gray-700">
                                    <th class="px-5 py-3 text-left font-semibold">Order</th>
                                    <th class="px-5 py-3 text-left font-semibold">User</th>
                                    <th class="px-5 py-3 text-left font-semibold">Waktu Ambil</th>
                                    <th class="px-5 py-3 text-right font-semibold">Total</th>
                                    <th class="px-5 py-3 text-center font-semibold">Status</th>
                                    <th class="px-5 py-3 text-left font-semibold">Dibuat</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 dark:divide-gray-700">
                                @foreach($recentOrders as $order)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                        <td class="px-5 py-3 font-bold text-gray-800 dark:text-gray-100">#{{ $order->id }}</td>
                                        <td class="px-5 py-3 text-gray-700 dark:text-gray-300">{{ $order->user->name }}</td>
                                        <td class="px-5 py-3">
                                            @if(isset($order->pickup_time))
                                                <span class="text-xs px-2 py-0.5 rounded-full font-medium {{ $order->pickup_time === 'break_1' ? 'bg-orange-100 text-orange-700' : 'bg-blue-100 text-blue-700' }}">
                                                    {{ $order->getPickupTimeLabel() }}
                                                </span>
                                            @else
                                                <span class="text-gray-400">—</span>
                                            @endif
                                        </td>
                                        <td class="px-5 py-3 text-right font-semibold text-gray-800 dark:text-gray-100">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                        <td class="px-5 py-3 text-center">{!! $order->getStatusBadge() !!}</td>
                                        <td class="px-5 py-3 text-gray-400 dark:text-gray-500 text-xs">{{ $order->created_at->diffForHumans() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center py-16 text-gray-400">
                        <div class="text-5xl mb-3">📋</div>
                        <p class="font-medium text-gray-500">Tidak ada orderan</p>
                        <p class="text-sm mt-1">Pesanan dari user akan muncul di sini</p>
                    </div>
                @endif
            </div>

            <!-- Quick Links -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="{{ route('admin.categories.index') }}"
                   class="bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 hover:border-blue-200 hover:shadow-md rounded-2xl p-5 flex flex-col items-center gap-2 transition group">
                    <span class="text-3xl group-hover:scale-110 transition">🏷️</span>
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">Kategori</span>
                </a>
                <a href="{{ route('admin.menus.index') }}"
                   class="bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 hover:border-green-200 hover:shadow-md rounded-2xl p-5 flex flex-col items-center gap-2 transition group">
                    <span class="text-3xl group-hover:scale-110 transition">🍱</span>
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">Menu</span>
                </a>
                <a href="{{ route('admin.users.index') }}"
                   class="bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 hover:border-purple-200 hover:shadow-md rounded-2xl p-5 flex flex-col items-center gap-2 transition group">
                    <span class="text-3xl group-hover:scale-110 transition">👥</span>
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">Users</span>
                </a>
                <a href="{{ route('admin.reports.index') }}"
                   class="bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 hover:border-orange-200 hover:shadow-md rounded-2xl p-5 flex flex-col items-center gap-2 transition group">
                    <span class="text-3xl group-hover:scale-110 transition">📊</span>
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">Laporan</span>
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
