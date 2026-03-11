<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DummyPaymentController extends Controller
{
    public function qris(Request $request)
    {
        $user = $request->user();
        $amount = $request->input('amount', 10000); // default 10.000
        $balanceBefore = $user->balance;
        $user->increment('balance', $amount);
        // Catat transaksi dummy
        $user->transactions()->create([
            'type' => 'topup',
            'amount' => $amount,
            'description' => 'Top Up Dummy QRIS',
            'balance_before' => $balanceBefore,
            'balance_after' => $balanceBefore + $amount,
        ]);
        return back()->with('success', 'Saldo dummy berhasil ditambah melalui QRIS Dummy!');
    }
}
