<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\ExamResult;
use Illuminate\Support\Facades\Auth;

class StudentExamController extends Controller
{
    // 1. Show only the latest active exam for "New Exam"

public function newExam()
{
    $user = Auth::user();

    // 1. Get latest published exam
    $exam = Exam::where('status', 'published')->latest()->first();

    $alreadyAttempted = false;
    $resultPublished = false;

    if ($exam) {
        $examResult = ExamResult::where('exam_id', $exam->id)
                        ->where('user_id', $user->id)
                        ->first();

        if ($examResult) {
            $alreadyAttempted = true;
            if ($examResult->status === 'published') {
                $resultPublished = true;
            }
        }
    }

    $availableSets = $user->quantity ?? 0;

    // Exam exist kare ya na kare, blade me safe check ke liye pass karna jaruri hai
    return view('student.exam_new', [
        'exam' => $exam,
        'alreadyAttempted' => $alreadyAttempted,
        'resultPublished' => $resultPublished,
        'availableSets' => $availableSets,
    ]);
}

// public function newExam()
// {
//     $user = Auth::user();

//     // 1. Get latest published exam
//     $exam = Exam::where('status', 'published')->latest()->first();

//     $alreadyAttempted = false;
//     $resultPublished = false;
//     $inProgress = false; // <-- new flag

//     if ($exam) {
//         $examResult = ExamResult::where('exam_id', $exam->id)
//                         ->where('user_id', $user->id)
//                         ->first();

//         if ($examResult) {
//             if ($examResult->status === 'pending') {
//                 // timer check karo
//                 $examStart = $examResult->created_at;
//                 $examDuration = $exam->exam_time * 60; // minutes -> seconds
//                 $elapsed = now()->diffInSeconds($examStart);

//                 if ($elapsed < $examDuration) {
//                     $inProgress = true; // student ka paper abhi chal raha hai
//                 }
//             }

//             if ($examResult->status === 'submitted') {
//                 $alreadyAttempted = true;
//                 if ($examResult->result_status === 'published') {
//                     $resultPublished = true;
//                 }
//             }
//         }
//     }

//     $availableSets = $user->quantity ?? 0;

//     return view('student.exam_new', [
//         'exam' => $exam,
//         'alreadyAttempted' => $alreadyAttempted,
//         'resultPublished' => $resultPublished,
//         'availableSets' => $availableSets,
//         'inProgress' => $inProgress, // pass to blade
//     ]);
// }


    public function examList()
    {
        // ✅ Session timeout check (30 min = 1800 sec)
        if (session()->has('lastActivityTime') && (time() - session('lastActivityTime') > 1800)) {
            Auth::logout();
            session()->flush();
            return redirect()->route('login.index')->with('error', 'Session timed out due to inactivity.');
        }
        session(['lastActivityTime' => time()]);

        // ✅ Get only exams attempted by user with exam relation
        $results = ExamResult::where('user_id', Auth::id())
            ->with('exam.subject', 'exam.class') // exam ke subject & class bhi load ho jaye
            ->orderBy('created_at', 'desc')

            ->get();

        return view('student.exam_list', compact('results'));
    }


    public function attendExam($exam_id)
    {
        $exam = Exam::where('status', 'published')->findOrFail($exam_id);
        $user = Auth::user();

        // Check quantity
        if ($user->quantity <= 0) {
            return redirect()->back()->with('error', 'Your subscription ended. Please buy more sets to attempt new exams.');
        }

        // Check if already attempted
        $alreadyAttempted = ExamResult::where('exam_id', $exam_id)
            ->where('user_id', $user->id)
            ->exists();

        if ($alreadyAttempted) {
            return redirect()->route('student.exam.view.result', $exam_id)
                ->with('info', 'You have already attempted this exam.');
        }

        return redirect()->route('exam.online.paper', $exam_id);
    }

    public function examResult()
    {
        $results = ExamResult::where('user_id', Auth::id())
            ->where('status', 'published')
            ->with('exam.subject', 'exam.class')
            ->orderByDesc('created_at')
            ->get();

        return view('student.exam_result', compact('results'));
    }

        // 5. Submit Exam
    public function submitExam(Request $request, $exam_id)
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

        $marksObtained = max(0, $correct * $exam->marks_per_question - floor($wrong / 3));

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

        // 6. View Result for a specific exam
        public function viewResult($exam_id)
        {
            $exam = Exam::with('subject', 'class')->findOrFail($exam_id);
            $result = ExamResult::where('exam_id', $exam_id)
                ->where('user_id', Auth::id())
                ->where('status', 'published') // Only show if published
                ->firstOrFail();
            return view('exam.result', compact('exam', 'result'));
        }
}
