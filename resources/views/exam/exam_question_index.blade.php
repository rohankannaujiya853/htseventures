{{-- filepath: resources/views/exam/exam_question_index.blade.php --}}
@extends('master.layout')
@section('title', 'Exam Questions')
@section('content')

<div class="container mt-5">
    <h2 class="mb-4 text-center text-md-start fw-bold" style="color:#667eea;">
        Questions for Paper: {{ $exam->subject->subject ?? '' }} - {{ $exam->class->class ?? '' }}
    </h2>

    <div class="row mb-4 g-2">
        <div class="col-12 col-md-2">
            <a href="{{ route('exam.online.paper', $exam->id) }}" class="btn btn-outline-primary w-100 d-flex align-items-center justify-content-center gap-2 py-2 rounded-pill shadow-sm">
                <i class="bi bi-journal-text"></i> MyPaper
            </a>
        </div>

        <div class="col-12 col-md-4">
            <a href="{{ route('exam-question.index',$user->memberId) }}" class="btn btn-outline-primary w-100 d-flex align-items-center justify-content-center gap-2 py-2 rounded-pill shadow-sm">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>

        <div class="col-12 col-md-4 offset-md-2 text-md-end">
                 <a href="{{ route('exam-question.paper.create', $exam->id) }}" class="btn btn-primary mb-3 py-1">
                <i class="fas fa-plus-circle text-success"></i>Add More Question
        </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger text-center">{{ session('error') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light text-center">
                <tr>
                    <th>#</th>
                    <th>Question</th>
                    <th>Option A</th>
                    <th>Option B</th>
                    <th>Option C</th>
                    <th>Option D</th>
                    <th>Correct</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($exam->questions as $q)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $q->question_text }}</td>
                        <td>{{ $q->option_a }}</td>
                        <td>{{ $q->option_b }}</td>
                        <td>{{ $q->option_c }}</td>
                        <td>{{ $q->option_d }}</td>
                        <td class="text-center">{{ $q->correct_option }}</td>
                        <td class="text-center">
                            <x-view-button class="mb-1" :title="'Question '.$loop->iteration" :fields="[
                                'Question' => $q->question_text,
                                'Option A' => $q->option_a,
                                'Option B' => $q->option_b,
                                'Option C' => $q->option_c,
                                'Option D' => $q->option_d,
                                'Correct' => $q->correct_option,
                            ]" />
                            <a href="{{ route('exam-question.paper.edit', [$exam->id, $q->id]) }}" class="btn btn-sm btn-warning mb-1">Edit</a>
                            <form action="{{ route('exam-question.paper.pop', [$exam->id, $q->id]) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Delete this question?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">No questions found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
