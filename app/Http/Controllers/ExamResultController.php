<?php

namespace App\Http\Controllers;

use App\Models\ClassModel;
use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ExamResultController extends Controller
{
    // Show the online paper
    public function show($exam_id)
    {
        $exam = Exam::with('questions', 'subject', 'class')->findOrFail($exam_id);
        $user = Auth::user();

        $examResult = ExamResult::where('exam_id', $exam_id)
            ->where('user_id', $user->id)
            ->first();

        if ($examResult && $examResult->status !== 'pending') {
            return redirect()->route('student.exam.new')
                ->with('error', 'You have already attempted this exam. Please wait for the result.');
        }

        if (!$examResult) {
            if ($user->quantity <= 0) {
                return redirect()->route('student.exam.new')
                    ->with('error', 'Your subscription ended. Please buy more sets to attempt new exams.');
            }

            $user->decrement('quantity', 1);
            ExamResult::create([
                'exam_id' => $exam->id,
                'user_id' => $user->id,
                'total_questions' => $exam->questions->count(),
                'attempted' => 0,
                'correct' => 0,
                'wrong' => 0,
                'marks_obtained' => 0,
                'answers' => json_encode([]),
                'status' => 'pending',
            ]);
        }

        return view('exam.online_paper', compact('exam'));
    }

    public function startExam($id)
    {
        return $this->show($id);
    }


    // Handle submission and result calculation


    //     public function submit(Request $request, $exam_id)
    // {
    //     $exam = Exam::with('questions')->findOrFail($exam_id);
    //     $answers = $request->input('answer', []);
    //     $userId = Auth::id() ?? 1; // Replace with actual user id logic

    //     $totalQuestions = $exam->questions->count();
    //     $attempted = 0;
    //     $correct = 0;
    //     $wrong = 0;

    //     foreach ($exam->questions as $question) {
    //         $qid = $question->id;
    //         if (isset($answers[$qid])) {
    //             $attempted++;
    //             if ($answers[$qid] == $question->correct_option) {
    //                 $correct++;
    //             } else {
    //                 $wrong++;
    //             }
    //         }
    //     }

    //     $marksObtained = $correct * $exam->marks_per_question;

    //     // Save result
    //     $result = ExamResult::create([
    //         'exam_id' => $exam->id,
    //         'user_id' => $userId,
    //         'total_questions' => $totalQuestions,
    //         'attempted' => $attempted,
    //         'correct' => $correct,
    //         'wrong' => $wrong,
    //         'marks_obtained' => $marksObtained,
    //         'answers' => json_encode($answers), // ✅ here!


    //     ]);

    //     $user = \App\Models\User::find($userId);
    //     if ($user && $user->quantity > 0) {
    //         $user->decrement('quantity', 1);
    //     }

    //     return redirect()->route('dashboard', [$exam->id, $result->id]);
    // }

    public function submit(Request $request, $exam_id)
    {
        $exam = Exam::with('questions')->findOrFail($exam_id);
        $answers = $request->input('answer', []);
        $userId = Auth::id();
        if (!$userId) {
            return redirect()->route('login.index');
        }

        $existing = ExamResult::where('exam_id', $exam_id)->where('user_id', $userId)->first();
        if ($existing && $existing->status !== 'pending') {
            return redirect()->route('student.exam.list')->with('info', 'You have already submitted this exam.');
        }

        $totalQuestions = $exam->questions->count();
        $attempted = 0;
        $correct = 0;
        $wrong = 0;

        foreach ($exam->questions as $question) {
            $qid = $question->id;
            if (isset($answers[$qid])) {
                $attempted++;
                if ($answers[$qid] == $question->correct_option) {
                    $correct++;
                } else {
                    $wrong++;
                }
            }
        }

        // ✅ Normal marks for correct answers
        $marksObtained = $correct * $exam->marks_per_question;

        // ✅ Minus marking: हर 4 गलत answer पर 1 mark कटेगा
        // $minusMarks = floor($wrong / 4) * 1;


        // ✅ Minus marking: हर 3 गलत answer पर 1 mark कटेगा
        $minusMarks = floor($wrong / 3) * 1;

        // Final marks after negative marking
        $marksObtained = $marksObtained - $minusMarks;
        if ($marksObtained < 0) {
            $marksObtained = 0; // marks कभी negative नहीं जाने देंगे
        }

        $payload = [
            'exam_id' => $exam->id,
            'user_id' => $userId,
            'total_questions' => $totalQuestions,
            'attempted' => $attempted,
            'correct' => $correct,
            'wrong' => $wrong,
            'marks_obtained' => $marksObtained,
            'answers' => json_encode($answers),
            'status' => 'submitted',
        ];

        if ($existing) {
            $existing->update($payload);
        } else {
            ExamResult::create($payload);
        }

        return redirect()->route('student.exam.list')->with('success', 'Exam submitted successfully. Please wait for result publication.');
    }



    // Show result page
    public function result($exam_id, $result_id)
    {
        $exam = Exam::with('subject', 'class')->findOrFail($exam_id);
        $result = ExamResult::findOrFail($result_id);
        return view('exam.result', compact('exam', 'result'));
    }


    public function viewPaper($exam_id, $result_id)
    {
        $exam = Exam::with('questions')->findOrFail($exam_id);
        $result = ExamResult::findOrFail($result_id);

        // Suppose you store user answers as JSON in a column 'answers' in ExamResult
        // If not, you need to store answers in ExamResult or a separate table
        $userAnswers = $result->answers ? json_decode($result->answers, true) : [];

        return view('exam.view_paper', compact('exam', 'result', 'userAnswers'));
    }


    public function resultList($exam_id)
    {
        $exam = Exam::with('subject', 'class')->findOrFail($exam_id);
        $results = ExamResult::where('exam_id', $exam_id)
            ->with(['user', 'exam.subject'])
            ->orderByDesc('created_at')
            ->get();

        return view('exam.result_class_students', [
            'class' => $exam->class,
            'results' => $results,
        ]);
    }

    // 1. List all classes that have exams
    public function classList()
    {
        $classes = ClassModel::whereHas('exams')->with('exams')->get();
        return view('exam.result_class_list', compact('classes'));
    }


    public function classStudentResults($class_id)
    {
        $class = ClassModel::findOrFail($class_id);
        $exams = Exam::where('class_id', $class_id)->pluck('id');
        // Get all results for all exams in this class, flat collection!
        $results = ExamResult::whereIn('exam_id', $exams)
            ->with(['exam.subject'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('exam.result_class_students', compact('class', 'results'));
    }

    // 3. Show individual student result (already exists)
    public function showResult($exam_id, $result_id)
    {
        $exam = Exam::with('subject', 'class')->findOrFail($exam_id);
        $result = ExamResult::findOrFail($result_id);
        return view('exam.result', compact('exam', 'result'));
    }
    // ExamResultController.php या जहाँ भी तुम्हारा logic है
    public function publishStudentResult(Request $request)
    {
        $request->validate([
            'exam_result_id' => 'required|exists:exam_results,id',
        ]);

        $examResult = ExamResult::findOrFail($request->exam_result_id);
        $examResult->status = 'published';
        $examResult->save();

        return response()->json(['success' => true, 'message' => 'Student result published successfully.']);
    }
}
