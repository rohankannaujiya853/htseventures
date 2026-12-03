@extends('master.layout')
@section('title', 'Class Students Exam Results')
@section('content')

<div class="container px-0 mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white">
            <h3 class="mb-0 text-center text-md-start">Class Students Exam Results</h3>
        </div>
        <div class="p-3">
            @if($results->count() == 0)
                <div class="alert alert-warning text-center">No students have attempted this exam yet.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Student ID</th>
                                <th>Exam Name</th>
                                <th>Marks</th>
                                <th>Submitted At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($results as $key => $res)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $res->user_id }}</td>
                                    <td>{{ $res->exam->subject->subject ?? 'N/A' }}</td>
                                    <td><strong>{{ $res->marks_obtained }} / {{ $res->exam->total_marks }}</strong></td>
                                    <td>{{ $res->created_at->format('d/m/Y h:i A') }}</td>
                                    <td>
                                        @if(Auth::user()->role == 'admin')
                                            @if($res->status != 'published')
                                                <button class="btn btn-sm btn-outline-info ms-1 publish-btn " data-id="{{ $res->id }}">
                                                    Publish
                                                </button>
                                            @else
                                                <span class="badge bg-success">Published</span>
                                            @endif
                                            <a href="{{ route('exam.result', [$res->exam_id, $res->id]) }}" class="btn btn-sm btn-outline-success ms-1">
                                                View
                                            </a>
                                        @elseif(Auth::user()->role == 'student' && Auth::id() == $res->user_id)
                                            @if($res->status == 'published')
                                                <a href="{{ route('exam.result', [$res->exam_id, $res->id]) }}" class="btn btn-sm btn-outline-success">
                                                    View Result
                                                </a>
                                            @else
                                                <span class="text-muted">Pending</span>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.publish-btn').forEach(button => {
        button.addEventListener('click', function() {
            const examResultId = this.getAttribute('data-id');
            if (confirm('Are you sure to publish this result?')) {
                fetch('{{ route("admin.publish.student.result") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        exam_result_id: examResultId
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        location.reload();
                    }
                })
                .catch(err => console.error(err));
            }
        });
    });
</script>

<style>
    @media screen and (max-width: 768px) {
        .card-header h3 {
            font-size: 1.2rem;
        }
        table th, table td {
            font-size: 0.85rem;
            padding: 8px;
        }
        .btn {
            font-size: 0.75rem;
            padding: 0.3rem 0.6rem;
        }
    }
</style>
@endsection