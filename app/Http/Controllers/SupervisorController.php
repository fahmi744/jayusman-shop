<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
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

    public function reports(Request $request)
{
    $query = Transaction::with('user')
        ->where(
            'branch_id',
            Auth::user()->branch_id
        );

    if ($request->filled('start_date')) {

        $query->whereDate(
            'created_at',
            '>=',
            $request->start_date
        );
    }

    if ($request->filled('end_date')) {

        $query->whereDate(
            'created_at',
            '<=',
            $request->end_date
        );
    }

    $transactions = $query
        ->latest()
        ->get();

    return view(
        'supervisor.reports',
        compact('transactions')
    );
}
}