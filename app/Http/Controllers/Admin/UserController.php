<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Display users list.
     */
    public function index(): View
    {
        $users = User::where('role', 'user')
            ->withCount('orders')
            ->latest()
            ->paginate(20);
        
        return view('admin.users.index', compact('users'));
    }

    /**
     * Topup user balance.
     */
    public function topup(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1000',
        ]);

        try {
            DB::beginTransaction();

            $balanceBefore = $user->balance;
            $user->increment('balance', $validated['amount']);

            // Create transaction record
            Transaction::create([
                'user_id' => $user->id,
                'type' => 'topup',
                'amount' => $validated['amount'],
                'description' => 'Balance top up by admin',
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceBefore + $validated['amount'],
            ]);

            DB::commit();

            return back()->with('success', 'Balance topped up successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to top up balance: ' . $e->getMessage());
        }
    }
}
