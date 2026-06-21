<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WarehouseController extends Controller
{
    public function dashboard()
    {
        $branchId = Auth::user()->branch_id;

        $totalStock = Inventory::where(
            'branch_id',
            $branchId
        )->sum('stock');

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

        return view(
            'warehouse.dashboard',
            compact(
                'totalStock',
                'lowStock'
            )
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
            'warehouse.stocks',
            compact('inventories')
        );
    }

    public function stockIn()
    {
        $products = Product::all();

        return view(
            'warehouse.stocks_in',
            compact('products')
        );
    }

    public function stockOut()
    {
        $products = Product::all();

        return view(
            'warehouse.stocks_out',
            compact('products')
        );
    }

    public function storeStockIn(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        $inventory = Inventory::where(
            'product_id',
            $request->product_id
        )
        ->where(
            'branch_id',
            Auth::user()->branch_id
        )
        ->first();

        // Jika produk belum ada di inventory cabang
        if (!$inventory) {

            $inventory = Inventory::create([
                'branch_id' => Auth::user()->branch_id,
                'product_id' => $request->product_id,
                'stock'      => 0,
                'min_stock'  => 10,
            ]);
        }

        $inventory->increment(
            'stock',
            $request->quantity
        );

        return back()->with(
            'success',
            'Stok berhasil ditambah'
        );
    }

    public function storeStockOut(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        $inventory = Inventory::where(
            'product_id',
            $request->product_id
        )
        ->where(
            'branch_id',
            Auth::user()->branch_id
        )
        ->first();

        if (!$inventory) {
            return back()->with(
                'error',
                'Data stok tidak ditemukan'
            );
        }

        if ($inventory->stock < $request->quantity) {
            return back()->with(
                'error',
                'Stok tidak mencukupi'
            );
        }

        $inventory->decrement(
            'stock',
            $request->quantity
        );

        return back()->with(
            'success',
            'Stok berhasil dikurangi'
        );
    }
}