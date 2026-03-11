<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan Penjualan</h2></x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-4">
            <form method="GET" class="flex gap-4 items-end"><div><label class="block text-sm font-medium mb-1">Dari Tanggal</label><input type="date" name="start_date" value="{{ $startDate }}" class="border rounded px-3 py-2"></div><div><label class="block text-sm font-medium mb-1">Sampai Tanggal</label><input type="date" name="end_date" value="{{ $endDate }}" class="border rounded px-3 py-2"></div><button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Filter</button></form>
        </div>
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-4">
            <h3 class="text-lg font-semibold mb-4">Total Revenue</h3><p class="text-3xl font-bold text-green-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4">Top 10 Menu Terlaris</h3>
            @if($topMenus->count() > 0)
                <table class="w-full"><thead class="bg-gray-50"><tr><th class="px-4 py-2 text-left">Menu</th><th class="px-4 py-2 text-right">Total Terjual</th><th class="px-4 py-2 text-right">Harga</th></tr></thead>
                <tbody>@foreach($topMenus as $menu)<tr class="border-t"><td class="px-4 py-3">{{ $menu->name }}</td><td class="px-4 py-3 text-right font-bold">{{ $menu->total_sold }}</td><td class="px-4 py-3 text-right">Rp {{ number_format($menu->price, 0, ',', '.') }}</td></tr>@endforeach</tbody></table>
            @else
                <p class="text-gray-500">Belum ada data</p>
            @endif
        </div>
    </div></div>
</x-app-layout>
