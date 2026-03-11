<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use App\Models\Transaction;

class SaldoController extends Controller
{
    /**
     * Handle saldo top up request.
     */
    public function topup(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1000',
        ]);

        $user = Auth::user();
        $amount = $request->amount;

        DB::transaction(function () use ($user, $amount) {
            $before = $user->balance;
            $user->balance += $amount;
            $user->save();

            Transaction::create([
                'user_id' => $user->id,
                'type' => 'topup',
                'amount' => $amount,
                'description' => 'Top up saldo',
                'balance_before' => $before,
                'balance_after' => $user->balance,
            ]);
        });

        return Redirect::route('dashboard')->with('success', 'Top up saldo berhasil!');
    }
}
