@extends('master.layout')
@section('title', 'All Exam Results')
@section('content')

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">All Exam Results</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Student ID</th>
                        {{-- <th>Name</th> --}} {{-- Uncomment if needed --}}
                        <th>Exam</th>
                        <th>Attempted</th>
                        <th>Correct</th>
                        <th>Wrong</th>
                        <th>Marks</th>
                        <th>Submitted At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($results as $i => $res)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $res->user_id }}</td>
                            {{-- <td>{{ $res->user->name ?? '' }}</td> --}}
                            <td>
                                {{ $res->exam->subject->subject ?? 'N/A' }} 
                                (Class: {{ $res->exam->class->class ?? 'N/A' }})
                            </td>
                            <td>{{ $res->attempted }}</td>
                            <td class="text-success">{{ $res->correct }}</td>
                            <td class="text-danger">{{ $res->wrong }}</td>
                            <td>
                                <strong>{{ $res->marks_obtained }} / {{ $res->exam->total_marks ?? 'N/A' }}</strong>
                            </td>
                            <td>{{ $res->created_at->format('d M Y, h:i A') }}</td>
                            <td>
                                <a href="{{ route('exam.result', [$res->exam->id, $res->id]) }}" class="btn btn-sm btn-outline-primary">
                                    View Result
                                </a>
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
    </div>
</div>

@endsection
