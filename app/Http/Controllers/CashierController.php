<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Inventory;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CashierController extends Controller
{
    public function dashboard()
    {
        $todayTransaction = Transaction::where(
            'user_id',
            Auth::id()
        )
        ->whereDate(
            'created_at',
            today()
        )
        ->count();

        $todayRevenue = Transaction::where(
            'user_id',
            Auth::id()
        )
        ->whereDate(
            'created_at',
            today()
        )
        ->sum('total_amount');

        return view(
            'cashier.dashboard',
            compact(
                'todayTransaction',
                'todayRevenue'
            )
        );
    }

    public function create()
    {
        $products = Product::all();

        $transactions = Transaction::where(
            'user_id',
            Auth::id()
        )
        ->latest()
        ->take(10)
        ->get();

        return view(
            'cashier.transaction',
            compact(
                'products',
                'transactions'
            )
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail(
            $request->product_id
        );

        $inventory = Inventory::where(
            'product_id',
            $product->id
        )
        ->where(
            'branch_id',
            Auth::user()->branch_id
        )
        ->first();

        if (!$inventory) {
            return back()->with(
                'error',
                'Produk tidak tersedia di cabang ini'
            );
        }

        if ($inventory->stock < $request->quantity) {
            return back()->with(
                'error',
                'Stok tidak mencukupi'
            );
        }

        $subtotal =
            $product->selling_price *
            $request->quantity;

        $transaction = Transaction::create([
            'invoice_number' =>
                'INV-' . now()->format('YmdHis'),

            'branch_id' =>
                Auth::user()->branch_id,

            'user_id' =>
                Auth::id(),

            'total_amount' =>
                $subtotal,

            'payment_method' =>
                'cash',

            'status' =>
                'completed',
        ]);

        TransactionItem::create([
            'transaction_id' =>
                $transaction->id,

            'product_id' =>
                $product->id,

            'quantity' =>
                $request->quantity,

            'price' =>
                $product->selling_price,

            'subtotal' =>
                $subtotal,
        ]);

        $inventory->decrement(
            'stock',
            $request->quantity
        );

        return redirect()
            ->route('cashier.transaction')
            ->with(
                'success',
                'Transaksi berhasil disimpan'
            );
    }
}