<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Pesanan #{{ $order->id }}</h2></x-slot>
    <div class="py-12"><div class="max-w-4xl mx-auto sm:px-6 lg:px-8"><div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
        <div class="mb-4"><p><strong>User:</strong> {{ $order->user->name }}</p><p><strong>Waktu:</strong> {{ $order->created_at->format('d M Y, H:i') }}</p><p><strong>Status:</strong> <span class="px-2 py-1 rounded {{ $order->status == 'completed' ? 'bg-green-200' : ($order->status == 'processing' ? 'bg-blue-200' : 'bg-yellow-200') }}">{{ ucfirst($order->status) }}</span></p></div>
        <table class="w-full border"><thead class="bg-gray-50"><tr><th class="px-4 py-2 text-left">Menu</th><th class="px-4 py-2 text-center">Qty</th><th class="px-4 py-2 text-right">Harga</th><th class="px-4 py-2 text-right">Subtotal</th></tr></thead>
        <tbody>@foreach($order->orderItems as $item)<tr class="border-t"><td class="px-4 py-2">{{ $item->menu->name }}</td><td class="px-4 py-2 text-center">{{ $item->quantity }}</td><td class="px-4 py-2 text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td><td class="px-4 py-2 text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td></tr>@endforeach</tbody>
        <tfoot class="bg-gray-50 font-bold"><tr><td colspan="3" class="px-4 py-2 text-right">Total:</td><td class="px-4 py-2 text-right text-lg">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td></tr></tfoot>
        </table>
        @if($order->notes)<div class="mt-4"><strong>Catatan:</strong> {{ $order->notes }}</div>@endif
        <div class="mt-6"><a href="{{ route('admin.orders.index') }}" class="bg-gray-600 text-white px-6 py-2 rounded hover:bg-gray-700">Kembali</a></div>
    </div></div></div>
</x-app-layout>
