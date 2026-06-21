<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::all();

        return view('owner.branches.index', compact('branches'));
    }

    public function create()
    {
        return view('owner.branches.create');
    }

public function store(Request $request)
{
    $validated = $request->validate([
        'name'      => 'required',
        'code'      => 'required|unique:branches,code',
        'city'      => 'required',
        'address'   => 'required',
        'phone'     => 'required',
        'is_active' => 'nullable|boolean',
    ]);

    Branch::create($validated);

    return redirect()
        ->route('branches.index')
        ->with('success', 'Cabang berhasil ditambahkan');
}

    public function edit(Branch $branch)
    {
        return view('owner.branches.edit', compact('branch'));
    }

public function update(Request $request, Branch $branch)
{
    $validated = $request->validate([
        'name'      => 'required',
        'code'      => 'required|unique:branches,code,' . $branch->id,
        'city'      => 'required',
        'address'   => 'required',
        'phone'     => 'required',
        'is_active' => 'nullable|boolean',
    ]);

    $branch->update($validated);

    return redirect()
        ->route('branches.index')
        ->with('success', 'Cabang berhasil diperbarui');
}

    public function destroy(Branch $branch)
    {
        $branch->delete();

        return redirect()
            ->route('branches.index')
            ->with('success', 'Cabang berhasil dihapus');
    }
}