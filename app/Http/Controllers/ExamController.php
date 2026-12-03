<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\ClassModel;
use App\Models\Exam;

class ExamController extends Controller
{
    public function index()
    {
        // $questions = Exam::with(['subject', 'class'])->latest()->get();
        $questions = Exam::all();
        return view('exam.exam_index', compact('questions'));
    }

 public function create()
{
    // केवल active subjects को ही fetch करो
    $subjects = Subject::where('status', 'active')->get();

    // केवल active classes को ही fetch करो
    $classes = ClassModel::where('status', 'active')->get();

    // View को return करो
    return view('exam.create_exam', compact('subjects', 'classes'));
}


    public function store(Request $request)
    {

        $request->validate([
            'subject_id' => 'required|exists:subject,id',
            'class_id' => 'required|exists:class,id',
            'no_of_questions' => 'required|integer|min:1',
            'marks_per_question' => 'required|integer|min:1',
            'status' => 'required|in:active,inactive,published',
            'exam_time' => 'required|integer|min:1',
        ]);


        $total_marks = $request->no_of_questions * $request->marks_per_question;
        //  dd($total_marks);

        Exam::create([
            'subject_id' => $request->subject_id,
            'class_id' => $request->class_id,
            'no_of_questions' => $request->no_of_questions,
            'marks_per_question' => $request->marks_per_question,
            'total_marks' => $total_marks,
            'status' => $request->status,
            'exam_time' => $request->exam_time,
        ]);

        return redirect()->route('exam-question.index')->with('success', 'Exam Question created successfully.');
    }

    public function edit($id)
    {
        $question = Exam::findOrFail($id);
        $subjects = Subject::all();
        $classes = ClassModel::all();
        return view('exam.edit_exam', compact('question', 'subjects', 'classes'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'subject_id' => 'required|exists:subject,id',
            'class_id' => 'required|exists:class,id',
            'no_of_questions' => 'required|integer|min:1',
            'marks_per_question' => 'required|integer|min:1',
            'status' => 'required|in:active,inactive,published',
            'exam_time' => 'required|integer|min:1',
        ]);

        $total_marks = $request->no_of_questions * $request->marks_per_question;

        $question = Exam::findOrFail($id);
        $question->update([
            'subject_id' => $request->subject_id,
            'class_id' => $request->class_id,
            'no_of_questions' => $request->no_of_questions,
            'marks_per_question' => $request->marks_per_question,
            'total_marks' => $total_marks,
            'status' => $request->status,
            'exam_time' => $request->exam_time,
        ]);

        return redirect()->route('exam-question.index')->with('success', 'Exam Question updated successfully.');
    }

    public function publish($exam_id)
    {
        $exam = Exam::findOrFail($exam_id);
        if ($exam->status == 'active') {
            $exam->status = 'published';
            $exam->save();
            return redirect()->back()->with('success', 'Exam published successfully!');
        }
        return redirect()->back()->with('error', 'Only active exams can be published.');
    }

    public function unpublish($exam_id)
{
    $exam = Exam::findOrFail($exam_id);
    if ($exam->status == 'published') {
        $exam->status = 'active'; // वापस active कर दिया
        $exam->save();
        return redirect()->back()->with('success', 'Exam unpublished successfully!');
    }
    return redirect()->back()->with('error', 'Only published exams can be unpublished.');
}


    public function destroy($id)
    {
        $question = Exam::findOrFail($id);
        $question->delete();

        return redirect()->route('exam-question.index')->with('success', 'Exam Question deleted successfully.');
    }
}
