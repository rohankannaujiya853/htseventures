<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamQuestion;
use Illuminate\Http\Request;

class ExamQuestionController extends Controller
{
    // public function index($exam_id)
    // {

    //     $user = auth()->user(); 
    
    //     $question = ExamQuestion::findOrFail($exam_id);
    //     $currentCount = ExamQuestion::where('exam_id', $exam_id)->count();
    //     $exam = Exam::with('questions')->findOrFail($exam_id);

    //     return view('exam.exam_question_index', compact('exam','question','currentCount','user'));
    //     // return view('exam.exam_index', compact('exam','question','currentCount','user'));
    // }
    
    public function index($exam_id)
{
    $user = auth()->user(); 

    $exam = Exam::with('questions')->findOrFail($exam_id);

    $currentCount = $exam->questions->count();
    $question = $exam->questions->first(); // optional, केवल first question दिखाने के लिए

    return view('exam.exam_question_index', compact('exam', 'question', 'currentCount', 'user'));
}


    public function create($exam_id, Request $request)
    {
        
   
//   return 'hello';
        $exam = Exam::findOrFail($exam_id);
        $currentCount = ExamQuestion::where('exam_id', $exam_id)->count();
        if ($currentCount >= $exam->no_of_questions) {
            return redirect()->route('exam-question.paper.index', $exam_id)
                ->with('error', 'All questions for this exam have been created. For more To Add Question No');
        }
         $lastQuestion = ExamQuestion::where('exam_id', $exam_id)
        ->orderBy('id', 'desc')
        ->first();
        return view('exam.create_exam_question', compact('exam', 'currentCount'));
            //   return view()->exists('exam.create_exam_question') ? 'Found' : 'Not Found';  // debug view files 

        
       

    }


    // public function store($exam_id, Request $request)
    // {

    //     $exam = Exam::findOrFail($exam_id);

    //     $request->validate([
    //         'question_text' => 'required|string',
    //         'option_a' => 'required|string',
    //         'option_b' => 'required|string',
    //         'option_c' => 'required|string',
    //         'option_d' => 'required|string',
    //         'correct_option' => 'required|in:A,B,C,D',
    //     ]);



    //     $exam->questions()->create([
    //     'question_text' => $request->question_text,
    //     'option_a' => $request->option_a,
    //     'option_b' => $request->option_b,
    //     'option_c' => $request->option_c,
    //     'option_d' => $request->option_d,
    //     'correct_option' => $request->correct_option,
    //     ]);

    //     $currentCount = ExamQuestion::where('exam_id', $exam_id)->count();
    //     if ($currentCount < $exam->no_of_questions) {
    //         return redirect()->route('exam-question.paper.create', $exam_id)
    //             ->with('success', 'Question saved! Add next question.');
    //     }
    //     return redirect()->route('exam-question.paper.index', $exam_id)
    //         ->with('success', 'All questions saved!');
    // }


    public function store($exam_id, Request $request)
    {
        $exam = Exam::findOrFail($exam_id);

        // ❌ अगर सारे questions पहले से भर चुके हैं, तो आगे allow न करो
        $currentCount = ExamQuestion::where('exam_id', $exam_id)->count();
        if ($currentCount >= $exam->no_of_questions) {
            return redirect()->route('exam-question.paper.index', $exam_id)
                ->with('error', 'Maximum number of questions already added. Cannot add more.');
        }

        // ✅ Validation
        $request->validate([
            'question_text' => 'required|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'required|string',
            'option_d' => 'required|string',
            'correct_option' => 'required|in:A,B,C,D',
        ]);

        // ✅ Question Create
        $exam->questions()->create([
            'question_text' => $request->question_text,
            'option_a' => $request->option_a,
            'option_b' => $request->option_b,
            'option_c' => $request->option_c,
            'option_d' => $request->option_d,
            'correct_option' => $request->correct_option,
        ]);

        // 🔄 फिर से count करके check करो
        $currentCount++;

        if ($currentCount < $exam->no_of_questions) {
            return redirect()->route('exam-question.paper.create', $exam_id)
                ->with('success', 'Question saved! Add next question.');
        }

        return redirect()->route('exam-question.paper.index', $exam_id)
            ->with('success', 'All questions saved!');
    }



    // public function edit($exam_id, $id)
    // {
    //     $exam = Exam::findOrFail($exam_id);
    //     $question = ExamQuestion::findOrFail($id);
    //     $currentCount = ExamQuestion::where('exam_id', $exam_id)->count();

    //     $lastQuestion = null;
    //     if ($currentCount > 0) {
    //         $lastQuestion = ExamQuestion::where('exam_id', $exam_id)->orderBy('id', 'desc')->first();
    //     }

    //     return view('exam.edit_exam_question', compact('exam', 'question','currentCount','lastQuestion'));
    // }

    public function edit($exam_id, $id)
    {
        $exam = Exam::findOrFail($exam_id);
        $question = ExamQuestion::findOrFail($id);
        $currentCount = ExamQuestion::where('exam_id', $exam_id)->count();

        // 🔙 पिछला question ढूंढो (जिसकी ID current से छोटी हो)
        $lastQuestion = ExamQuestion::where('exam_id', $exam_id)
                            ->where('id', '<', $id)
                            ->orderBy('id', 'desc')
                            ->first();

        return view('exam.edit_exam_question', compact('exam', 'question', 'currentCount', 'lastQuestion'));
    }

    public function update($exam_id, Request $request, $id)
    {
        $request->validate([
            'question_text' => 'required|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'required|string',
            'option_d' => 'required|string',
            'correct_option' => 'required|in:A,B,C,D',
        ]);


        $question = ExamQuestion::findOrFail($id);

        $question->update([
            'question_text' => $request->question_text,
            'option_a' => $request->option_a,
            'option_b' => $request->option_b,
            'option_c' => $request->option_c,
            'option_d' => $request->option_d,
            'correct_option' => $request->correct_option,
        ]);

        return redirect()->route('exam-question.paper.index', $exam_id)
            ->with('success', 'Question updated!');
    }

    public function destroy($exam_id, $id)
    {
        $question = ExamQuestion::findOrFail($id);
        $question->delete();

        return redirect()->route('exam-question.paper.index', $exam_id)
            ->with('success', 'Question deleted!');
    }

    public function onlinePaper($exam_id)
    {
        $exam = Exam::with('questions', 'subject', 'class')->findOrFail($exam_id);
        return view('exam.online_paper', compact('exam'));
    }
}
