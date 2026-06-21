<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = User::with('branch')->get();

        return view(
            'owner.employees.index',
            compact('employees')
        );
    }

    public function create()
    {
        $branches = Branch::all();

        return view(
            'owner.employees.create',
            compact('branches')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required',
            'email'     => 'required|email|unique:users,email',
            'role'      => 'required',
            'branch_id' => 'nullable',
        ]);

        User::create([
            'name'      => $validated['name'],
            'email'     => $validated['email'],
            'password'  => Hash::make('password'),
            'role'      => $validated['role'],
            'branch_id' => $validated['branch_id'],
            'is_active' => true,
        ]);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Karyawan berhasil ditambahkan');
    }

    public function edit(User $employee)
    {
        $branches = Branch::all();

        return view(
            'owner.employees.edit',
            compact('employee', 'branches')
        );
    }

    public function update(Request $request, User $employee)
    {
        $validated = $request->validate([
            'name'      => 'required',
            'email'     => 'required|email|unique:users,email,' . $employee->id,
            'role'      => 'required',
            'branch_id' => 'nullable',
        ]);

        $employee->update($validated);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Karyawan berhasil diperbarui');
    }

    public function destroy(User $employee)
    {
        $employee->delete();

        return redirect()
            ->route('employees.index')
            ->with('success', 'Karyawan berhasil dihapus');
    }
}