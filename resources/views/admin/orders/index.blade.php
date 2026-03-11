<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-xl uppercase tracking-wide text-blue-900 dark:text-blue-200 leading-tight">Kelola Pesanan</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Filter Status -->
            <div class="bg-white shadow-sm sm:rounded-lg p-4 mb-4">
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.orders.index') }}"
                       class="px-4 py-2 rounded text-sm font-medium {{ !request('status') ? 'bg-gray-800 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        Semua
                    </a>
                    @foreach([
                        'pending'        => ['label' => 'Pending',           'color' => 'yellow'],
                        'confirmed'      => ['label' => 'Dikonfirmasi',      'color' => 'blue'],
                        'ready'          => ['label' => 'Siap Diambil',      'color' => 'green'],
                        'picked_up'      => ['label' => 'Sudah Diambil',     'color' => 'gray'],
                        'late'           => ['label' => 'Terlambat',         'color' => 'orange'],
                        'rescheduled'    => ['label' => 'Dijadwal Ulang',    'color' => 'purple'],
                        'cancelled'      => ['label' => 'Dibatalkan',        'color' => 'red'],
                        'auto_cancelled' => ['label' => 'Batal Otomatis',    'color' => 'red'],
                    ] as $value => $info)
                        <a href="{{ route('admin.orders.index', ['status' => $value]) }}"
                           class="px-4 py-2 rounded text-sm font-medium {{ request('status') === $value ? 'bg-gray-800 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            {{ $info['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($orders->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Order ID</th>
                                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">User</th>
                                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Waktu Ambil</th>
                                        <th class="px-4 py-2 text-right text-sm font-semibold text-gray-700">Total</th>
                                        <th class="px-4 py-2 text-center text-sm font-semibold text-gray-700">Status</th>
                                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Dipesan</th>
                                        <th class="px-4 py-2 text-center text-sm font-semibold text-gray-700">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orders as $order)
                                        <tr class="border-t hover:bg-gray-50">
                                            <td class="px-4 py-3 font-medium">#{{ $order->id }}</td>
                                            <td class="px-4 py-3">{{ $order->user->name }}</td>
                                            <td class="px-4 py-3 text-sm">
                                                @if($order->pickup_time)
                                                    <span class="font-medium">{{ $order->getPickupTimeLabel() }}</span>
                                                    <br><span class="text-gray-500 text-xs">Deadline: {{ $order->pickup_deadline ? $order->pickup_deadline->format('H:i') : '-' }}</span>
                                                @else
                                                    <span class="text-gray-400">-</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 text-right">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                            <td class="px-4 py-3 text-center">
                                                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="status" onchange="this.form.submit()"
                                                        class="px-2 py-1 text-xs rounded border border-gray-300 bg-white cursor-pointer">
                                                        <option value="pending"        {{ $order->status == 'pending'        ? 'selected' : '' }}>Pending</option>
                                                        <option value="confirmed"      {{ $order->status == 'confirmed'      ? 'selected' : '' }}>Dikonfirmasi</option>
                                                        <option value="ready"          {{ $order->status == 'ready'          ? 'selected' : '' }}>Siap Diambil</option>
                                                        <option value="picked_up"      {{ $order->status == 'picked_up'      ? 'selected' : '' }}>Sudah Diambil</option>
                                                        <option value="late"           {{ $order->status == 'late'           ? 'selected' : '' }}>Terlambat</option>
                                                        <option value="rescheduled"    {{ $order->status == 'rescheduled'    ? 'selected' : '' }}>Dijadwal Ulang</option>
                                                        <option value="cancelled"      {{ $order->status == 'cancelled'      ? 'selected' : '' }}>Dibatalkan</option>
                                                        <option value="auto_cancelled" {{ $order->status == 'auto_cancelled' ? 'selected' : '' }}>Batal Otomatis</option>
                                                    </select>
                                                </form>
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-600">{{ $order->created_at->format('d M Y, H:i') }}</td>
                                            <td class="px-4 py-3 text-center">
                                                <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:underline text-sm">Detail</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4">
                            {{ $orders->links() }}
                        </div>
                    @else
                        <div class="text-center py-16">
                            <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <p class="mt-3 text-gray-500 font-medium">Tidak ada orderan</p>
                            <p class="text-sm text-gray-400 mt-1">Pesanan dari user akan muncul di sini</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
