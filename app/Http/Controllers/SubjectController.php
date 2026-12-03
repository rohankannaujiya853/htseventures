<?php

namespace App\Http\Controllers;


use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
     public function index()
    {
        $subjects = Subject::latest()->get();
        return view('exam.subject_index', compact('subjects'));
    }

    public function create(){
        return view('exam.create_subject');
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);


        Subject::create([
            'subject' => $request->subject,
            'status' => $request->status,
        ]);

        return redirect()->route('subject.index')->with('success', 'Subject created successfully.');
    }
     public function edit($id)
    {
        $subject = Subject::findOrFail($id);
        return view('exam.edit_subject', compact('subject'));
    }


     public function update(Request $request, $id)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        $subject = Subject::findOrFail($id);
        $subject->update([
            'subject' => $request->subject,
            'status' => $request->status,
        ]);

        return redirect()->route('subject.index')->with('success', 'Subject updated successfully.');
    }

    public function destroy($id)
    {
        $subject = Subject::findOrFail($id);
        $subject->delete();

        return redirect()->route('subject.index')->with('success', 'Subject deleted successfully.');
    }
}
