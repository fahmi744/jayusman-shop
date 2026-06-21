<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class SupervisorController extends Controller
{
    public function dashboard()
    {
        $branchId = Auth::user()->branch_id;

        $todayTransaction = Transaction::where(
            'branch_id',
            $branchId
        )
        ->whereDate('created_at', today())
        ->count();

        $todayRevenue = Transaction::where(
            'branch_id',
            $branchId
        )
        ->whereDate('created_at', today())
        ->sum('total_amount');

        return view(
            'supervisor.dashboard',
            compact(
                'todayTransaction',
                'todayRevenue'
            )
        );
    }

    public function transactions()
    {
        $transactions = Transaction::with('user')
            ->where(
                'branch_id',
                Auth::user()->branch_id
            )
            ->latest()
            ->get();

        return view(
            'supervisor.transactions',
            compact('transactions')
        );
    }
}