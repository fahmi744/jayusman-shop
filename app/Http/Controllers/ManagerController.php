<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Inventory;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class ManagerController extends Controller
{
    public function dashboard()
    {
        $branchId = Auth::user()->branch_id;

        $todayRevenue = Transaction::where(
            'branch_id',
            $branchId
        )
        ->whereDate('created_at', today())
        ->sum('total_amount');

        $transactionCount = Transaction::where(
            'branch_id',
            $branchId
        )
        ->whereDate('created_at', today())
        ->count();

        $lowStock = Inventory::where(
            'branch_id',
            $branchId
        )
        ->whereColumn(
            'stock',
            '<=',
            'min_stock'
        )
        ->count();

        $employeeCount = User::where(
            'branch_id',
            $branchId
        )->count();

        return view(
            'manager.dashboard',
            compact(
                'todayRevenue',
                'transactionCount',
                'lowStock',
                'employeeCount'
            )
        );
    }

    public function transactions()
    {
        $transactions = Transaction::with([
            'user',
            'branch'
        ])
        ->where(
            'branch_id',
            Auth::user()->branch_id
        )
        ->latest()
        ->get();

        return view(
            'manager.transactions',
            compact('transactions')
        );
    }

    public function stocks()
    {
        $inventories = Inventory::with('product')
            ->where(
                'branch_id',
                Auth::user()->branch_id
            )
            ->get();

        return view(
            'manager.stocks',
            compact('inventories')
        );
    }

    public function employees()
    {
        $employees = User::where(
            'branch_id',
            Auth::user()->branch_id
        )->get();

        return view(
            'manager.employees',
            compact('employees')
        );
    }

    public function reports()
    {
        $transactions = Transaction::with([
            'user',
            'branch'
        ])
        ->where(
            'branch_id',
            Auth::user()->branch_id
        )
        ->latest()
        ->get();

        return view(
            'manager.reports',
            compact('transactions')
        );
    }
}