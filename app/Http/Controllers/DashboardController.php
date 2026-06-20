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

          if ($user->isManager()) {
        return redirect()->route('manager.dashboard');
    }
    
        // Owner: lihat ringkasan SEMUA cabang
        if ($user->isOwner()) {
            $branches = Branch::withCount('transactions')->get();

            $totalRevenue = Transaction::where('status', 'completed')->sum('total_amount');

            $lowStock = Inventory::with(['product', 'branch'])
                ->whereColumn('stock', '<=', 'min_stock')
                ->get();

            return view('dashboard.owner', [
                'role'         => 'owner',
                'branches'     => $branches,
                'totalRevenue' => $totalRevenue,
                'lowStock'     => $lowStock,
            ]);
        }

        // Manager, Supervisor, Cashier, Warehouse: data terbatas cabang sendiri
        $branchId = $user->branch_id;

        $todayRevenue = Transaction::where('branch_id', $branchId)
            ->where('status', 'completed')
            ->whereDate('created_at', today())
            ->sum('total_amount');

        $todayTransactionCount = Transaction::where('branch_id', $branchId)
            ->whereDate('created_at', today())
            ->count();

        $lowStock = Inventory::with('product')
            ->where('branch_id', $branchId)
            ->whereColumn('stock', '<=', 'min_stock')
            ->get();

        return view('dashboard', [
            'role'                   => $user->role,
            'todayRevenue'           => $todayRevenue,
            'todayTransactionCount'  => $todayTransactionCount,
            'lowStock'               => $lowStock,
        ]);
    }
}
