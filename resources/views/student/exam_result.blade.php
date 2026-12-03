@extends('master.layout')
@section('title', 'Exam Results')
@section('content')

<div class="container mt-5">
    <h3>My Exam Results</h3>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Subject</th>
                    <th>Class</th>
                    <th>Marks</th>
                    <th>Attempted</th>
                    <th>Correct</th>
                    <th>Wrong</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($results as $i => $result)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $result->exam->subject->subject ?? 'N/A' }}</td>
                        <td>{{ $result->exam->class->class ?? 'N/A' }}</td>
                        <td>{{ $result->marks_obtained }} / {{ $result->exam->total_marks ?? 'N/A' }}</td>
                        <td>{{ $result->attempted }}</td>
                        <td class="text-success">{{ $result->correct }}</td>
                        <td class="text-danger">{{ $result->wrong }}</td>
                        <td>{{ \Carbon\Carbon::parse($result->created_at)->format('d M Y, h:i A') }}</td>
                        <td>
                            <a href="{{ route('student.exam.view.result', $result->exam_id) }}" class="btn btn-sm btn-info">View Result</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">No results found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
