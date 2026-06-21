<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Inventory;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | Redirect berdasarkan role
        |--------------------------------------------------------------------------
        */

        if ($user->role === 'manager') {
            return redirect()->route('manager.dashboard');
        }

        if ($user->role === 'cashier') {
            return redirect()->route('cashier.dashboard');
        }

        if ($user->role === 'warehouse') {
            return redirect()->route('warehouse.dashboard');
        }

        if ($user->role === 'supervisor') {
            return redirect()->route('supervisor.dashboard');
        }

        /*
        |--------------------------------------------------------------------------
        | Dashboard Owner
        |--------------------------------------------------------------------------
        */

        if ($user->role === 'owner') {

            $branches = Branch::withCount('transactions')->get();

            $totalRevenue = Transaction::where(
                'status',
                'completed'
            )->sum('total_amount');

            $lowStock = Inventory::with([
                'product',
                'branch'
            ])
            ->whereColumn(
                'stock',
                '<=',
                'min_stock'
            )
            ->get();

            return view('owner.dashboard', [
                'role'         => 'owner',
                'branches'     => $branches,
                'totalRevenue' => $totalRevenue,
                'lowStock'     => $lowStock,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Fallback Dashboard
        |--------------------------------------------------------------------------
        */

        $branchId = $user->branch_id;

        $todayRevenue = Transaction::where(
            'branch_id',
            $branchId
        )
        ->where('status', 'completed')
        ->whereDate('created_at', today())
        ->sum('total_amount');

        $todayTransactionCount = Transaction::where(
            'branch_id',
            $branchId
        )
        ->whereDate('created_at', today())
        ->count();

        $lowStock = Inventory::with('product')
            ->where('branch_id', $branchId)
            ->whereColumn(
                'stock',
                '<=',
                'min_stock'
            )
            ->get();

        return view('dashboard', [
            'role'                  => $user->role,
            'todayRevenue'          => $todayRevenue,
            'todayTransactionCount' => $todayTransactionCount,
            'lowStock'              => $lowStock,
        ]);
    }
}