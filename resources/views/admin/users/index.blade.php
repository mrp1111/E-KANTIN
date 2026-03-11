<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola User</h2></x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>@endif
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            @if($users->count() > 0)
                <table class="w-full"><thead class="bg-gray-50"><tr><th class="px-4 py-2 text-left">Nama</th><th class="px-4 py-2 text-left">Email</th><th class="px-4 py-2 text-right">Saldo</th><th class="px-4 py-2 text-center">Jumlah Order</th><th class="px-4 py-2 text-center">Aksi</th></tr></thead>
                <tbody>
                    @foreach($users as $user)
                        <tr class="border-t"><td class="px-4 py-3">{{ $user->name }}</td><td class="px-4 py-3">{{ $user->email }}</td><td class="px-4 py-3 text-right font-bold">Rp {{ number_format($user->balance, 0, ',', '.') }}</td><td class="px-4 py-3 text-center">{{ $user->orders_count }}</td><td class="px-4 py-3 text-center">
                            <button onclick="document.getElementById('topup-{{ $user->id }}').classList.toggle('hidden')" class="text-blue-600 hover:underline">Topup</button>
                            <form id="topup-{{ $user->id }}" action="{{ route('admin.users.topup', $user) }}" method="POST" class="hidden mt-2">@csrf<div class="flex gap-2"><input type="number" name="amount" placeholder="Jumlah" class="border rounded px-2 py-1 w-32" min="1000" required><button type="submit" class="bg-green-600 text-white px-3 py-1 rounded text-sm">Topup</button></div></form>
                        </td></tr>
                    @endforeach
                </tbody></table>
                <div class="mt-4">{{ $users->links() }}</div>
            @else
                <p class="text-gray-500 text-center py-8">Belum ada user</p>
            @endif
        </div>
    </div></div>
</x-app-layout>
