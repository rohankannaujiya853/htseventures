<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\ClassModel;
use App\Models\Exam;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminDashboardController extends Controller
{
    public function search(Request $request)
    {
        $this->ensureAdmin();
        $q = trim((string) $request->query('q', ''));

        $students = collect();
        $branches = collect();
        $subjects = collect();
        $classes = collect();
        $exams = collect();

        if ($q !== '') {
            $like = '%' . $q . '%';
            $students = User::where('role', 'member')
                ->where(function ($query) use ($like) {
                    $query->where('name', 'like', $like)
                        ->orWhere('memberId', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('phone', 'like', $like)
                        ->orWhere('country', 'like', $like);
                })
                ->latest()
                ->take(20)
                ->get();

            $branches = Branch::where('branch_name', 'like', $like)
                ->orWhere('address', 'like', $like)
                ->orWhere('state', 'like', $like)
                ->latest()
                ->take(10)
                ->get();

            $subjects = Subject::where('subject', 'like', $like)->take(10)->get();
            $classes = ClassModel::where('class', 'like', $like)->take(10)->get();
            $exams = Exam::with(['subject', 'class'])
                ->whereHas('subject', fn ($query) => $query->where('subject', 'like', $like))
                ->orWhereHas('class', fn ($query) => $query->where('class', 'like', $like))
                ->latest()
                ->take(10)
                ->get();
        }

        return view('admin.search', compact('q', 'students', 'branches', 'subjects', 'classes', 'exams'));
    }

    public function report(): StreamedResponse
    {
        $this->ensureAdmin();

        $filename = 'htse-students-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Name', 'Student ID', 'District', 'Package', 'Status', 'Joined']);
            User::where('role', 'member')->orderByDesc('id')->chunk(200, function ($users) use ($out) {
                foreach ($users as $user) {
                    fputcsv($out, [
                        $user->name,
                        $user->memberId,
                        $user->country,
                        $user->package,
                        $user->status,
                        optional($user->created_at)->format('d M Y'),
                    ]);
                }
            });
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    private function ensureAdmin(): void
    {
        $user = auth()->user();
        if (!$user || $user->role !== 'admin') {
            abort(403, 'Unauthorized');
        }
    }
}
