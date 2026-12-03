@extends('master.layout')
@section('title', 'Exam Results - Classes')
@section('content')

<div class="container px-0 mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Exam Results List (Class Wise)</h3>
        </div>
        <div class=" border border-primary">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Class Name</th>
                            <th>Total Exams</th>
                            <th>Submitted Time</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($classes as $i => $class)
                            <tr>
                                <td>{{ $i+1 }}</td>
                                <td>{{ $class->class }}</td>
                                <td>{{ $class->exams->count() }}</td>
                                <td>{{ $class->created_at->format('d/m/y') }}</td>
                                <td>
                                    <a href="{{ route('exam.result.class.students', $class->id) }}" class="btn btn-sm btn-outline-primary">
                                       Students Results
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No classes found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
