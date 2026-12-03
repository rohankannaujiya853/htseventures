<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClassModel;

class ClassController extends Controller
{
    public function index()
    {
        $classes = ClassModel::latest()->get();
        return view('exam.class_index', compact('classes'));
    }

    public function create()
    {
        return view('exam.create_class');
    }

    public function store(Request $request)
    {
        $request->validate([
            'class' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        ClassModel::create([
            'class' => $request->class,
            'status' => $request->status,
        ]);

        return redirect()->route('class.index')->with('success', 'Class created successfully.');
    }

    public function edit($id)
    {
        $class = ClassModel::findOrFail($id);
        return view('exam.edit_class', compact('class'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'class' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        $class = ClassModel::findOrFail($id);
        $class->update([
            'class' => $request->class,
            'status' => $request->status,
        ]);

        return redirect()->route('class.index')->with('success', 'Class updated successfully.');
    }

    public function destroy($id)
    {
        $class = ClassModel::findOrFail($id);
        $class->delete();

        return redirect()->route('class.index')->with('success', 'Class deleted successfully.');
    }
}
