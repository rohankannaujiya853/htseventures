@extends('master.layout')
@section('title', 'Exam Results')
@section('content')

<div class="container mt-5">
    <h3 class="text-center text-primary fw-bold mb-4">My Exam Results</h3>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="bg-primary text-white">
                <tr>
                    <th>#</th>
                    <th>Subject</th>
                    <th>Class</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($results as $i => $result)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $result->exam->subject->subject ?? 'N/A' }}</td>
                        <td>{{ $result->exam->class->class ?? 'N/A' }}</td>
                        <td>
                            @if($result->status == 'published')
                                <span class="badge bg-success">Published</span>
                            @else
                                <span class="badge bg-warning text-dark">Pending</span>
                            @endif
                        </td>
                        <td>
                            @if($result->status == 'published')
                                <a href="{{ route('student.exam.view.result', $result->exam_id) }}" class="btn btn-sm btn-info">
                                    View Result
                                </a>
                            @else
                                <button class="btn btn-sm btn-secondary" disabled>Result Pending</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-danger">No exam results available.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    body {
        background-color: #f0f6ed;
        font-family: 'Arial', sans-serif;
    }
    h3 {
        font-weight: bold;
    }
    .table {
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
    .table th, .table td {
        vertical-align: middle;
        text-align: center;
    }
    .table-striped tbody tr:nth-of-type(odd) {
        background-color: #e9f2f9;
    }
    .btn-info {
        background-color: #3e92d1;
        border: none;
        transition: background-color 0.3s;
    }
    .btn-info:hover {
        background-color: #2478b7;
    }
    .btn-secondary {
        background-color: #c0c0c0;
        border: none;
    }
    .badge {
        font-size: 0.9rem;
    }
</style>
@endsection
