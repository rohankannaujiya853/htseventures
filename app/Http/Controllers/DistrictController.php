<?php

namespace App\Http\Controllers;

use App\Models\District;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DistrictController extends Controller
{
    public function index()
    {
        $this->ensureAdmin();
        $districts = District::orderBy('name')->get();

        return view('district.index', compact('districts'));
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'name' => 'required|string|max:100|unique:districts,name',
        ]);

        District::create([
            'name' => trim($request->name),
            'status' => 'active',
        ]);

        return back()->with('success', 'District added. It will show in the registration dropdown.');
    }

    public function update(Request $request, $id)
    {
        $this->ensureAdmin();
        $district = District::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:100|unique:districts,name,' . $district->id,
            'status' => 'required|in:active,inactive',
        ]);

        $district->update([
            'name' => trim($request->name),
            'status' => $request->status,
        ]);

        return back()->with('success', 'District updated.');
    }

    public function destroy($id)
    {
        $this->ensureAdmin();
        District::findOrFail($id)->delete();

        return back()->with('success', 'District removed from the registration list.');
    }

    private function ensureAdmin(): void
    {
        if (!Auth::user() || Auth::user()->role !== 'admin') {
            abort(403);
        }
    }
}