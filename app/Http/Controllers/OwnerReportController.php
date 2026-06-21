<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Inventory;
use Illuminate\Http\Request;

class OwnerReportController extends Controller
{
    public function index(Request $request)
    {
        $transactions = Transaction::with([
            'branch',
            'user'
        ]);

        if ($request->start_date) {
            $transactions->whereDate(
                'created_at',
                '>=',
                $request->start_date
            );
        }

        if ($request->end_date) {
            $transactions->whereDate(
                'created_at',
                '<=',
                $request->end_date
            );
        }

        $transactions = $transactions
            ->latest()
            ->get();

        $inventories = Inventory::with([
            'branch',
            'product'
        ])->get();

        return view(
            'owner.reports.index',
            compact(
                'transactions',
                'inventories'
            )
        );
    }
}