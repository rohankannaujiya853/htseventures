<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Branch;

class BranchController extends Controller
{
    // ✅ List branches
    public function index()
    {
        $branches = Branch::all();
        return view('branch.index', compact('branches'));
    }

    // ✅ Show create form
    public function create()
    {
        $states = ['Uttar Pradesh', 'Bihar', 'Maharashtra', 'Delhi', 'Punjab'];
        $countries = ['India', 'Nepal', 'Bangladesh', 'Sri Lanka'];
        return view('branch.create', compact('states', 'countries'));
    }

    // ✅ Store branch
    public function store(Request $request)
    {
        $request->validate([
            'branch_name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'state' => 'required|string',
            'country' => 'required|string',
        ]);

        Branch::create($request->all());
        return redirect()->route('branch.index')->with('success', 'Branch created successfully!');
    }

    // ✅ Show edit form
    public function edit($id)
    {
        $branch = Branch::findOrFail($id);
        $states = ['Uttar Pradesh', 'Bihar', 'Maharashtra', 'Delhi', 'Punjab'];
        $countries = ['India', 'Nepal', 'Bangladesh', 'Sri Lanka'];
        return view('branch.edit', compact('branch', 'states', 'countries'));
    }

    // ✅ Update branch
    public function update(Request $request, $id)
    {
        $request->validate([
            'branch_name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'state' => 'required|string',
            'country' => 'required|string',
        ]);

        $branch = Branch::findOrFail($id);
        $branch->update($request->all());

        return redirect()->route('branch.index')->with('success', 'Branch updated successfully!');
    }

    // ✅ Delete branch
    public function destroy($id)
    {
        $branch = Branch::findOrFail($id);
        $branch->delete();

        return redirect()->route('branch.index')->with('success', 'Branch deleted successfully!');
    }

}
