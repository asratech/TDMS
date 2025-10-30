<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::latest()->paginate(15);
        return view('master.branches.index', compact('branches'));
    }

    public function create()
    {
        return view('master.branches.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:10|unique:branches',
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'manager_name' => 'nullable|string|max:255',
        ]);

        Branch::create($request->all());

        return redirect()->route('master.branches.index')->with('success', 'Cabang berhasil ditambahkan.');
    }

    public function show(Branch $branch)
    {
        return view('master.branches.show', compact('branch'));
    }

    public function edit(Branch $branch)
    {
        return view('master.branches.edit', compact('branch'));
    }

    public function update(Request $request, Branch $branch)
    {
        $request->validate([
            'code' => 'required|string|max:10|unique:branches,code,' . $branch->id,
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'manager_name' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $branch->update($request->all());

        return redirect()->route('master.branches.index')->with('success', 'Cabang berhasil diupdate.');
    }

    public function destroy(Branch $branch)
    {
        // Check if branch has users or vehicles
        if ($branch->users()->count() > 0 || $branch->vehicles()->count() > 0) {
            return redirect()->route('master.branches.index')
                ->with('error', 'Cabang tidak dapat dihapus karena masih memiliki user atau kendaraan.');
        }

        $branch->delete();

        return redirect()->route('master.branches.index')->with('success', 'Cabang berhasil dihapus.');
    }
}
