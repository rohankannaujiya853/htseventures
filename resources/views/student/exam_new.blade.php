@extends('master.layout')
@section('title', 'New Exam')
@section('content')

<div class="container mt-5">
    <h2>Latest Exam -</h2>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show text-center" role="alert" id="autoDismissAlert">
        <strong>{{ session('success') }}</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show text-center" role="alert" id="autoDismissAlert">
        <strong>{{ session('error') }}</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif



    @if($exam)
        <div class="card shadow p-3">
            <h4>{{ $exam->subject->subject ?? 'No Subject' }} - Class {{ $exam->class->class ?? 'No Class' }}</h4>
            <p><strong>Total Questions:</strong> {{ $exam->no_of_questions }}</p>
            <p><strong>Time Limit:</strong> {{ $exam->exam_time }} minutes</p>
            <p><strong>Total Marks:</strong> {{ $exam->total_marks }}</p>
            <p><strong>Published on:</strong> {{ $exam->created_at->format('d M Y, h:i A') }}</p>

            @if($alreadyAttempted && $resultPublished)
                <a href="{{ route('student.exam.view.result', $exam->id) }}" class="btn btn-success">View Result</a>
            @elseif(!$alreadyAttempted)
                <!-- Attempt Now Button Trigger Modal -->
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#confirmExamModal">
                    Attempt Now
                </button>
            @else
                <span class="text-warning">You have already attempted this exam. Please wait for the result.</span>
            @endif
        </div>
    @else
        <div class="alert alert-info">
            कोई नया exam अभी available नहीं है।
        </div>
    @endif
    </div>
    <!-- Confirm Exam Modal -->
    <div class="modal fade" id="confirmExamModal" tabindex="-1" aria-labelledby="confirmExamModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
        <div class="modal-header">
            <h5 class="modal-title" id="confirmExamModalLabel">Confirm Attempt</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
            <div class="modal-body">
                <p>Do you want to attempt this exam?</p>

                <div class="alert alert-warning text-center fw-bold rounded-3 shadow-sm">
                    ⚠️ <b>NOTE:</b> Once you start the attempt, <span class="text-danger">1 Set</span> will be deducted from your balance.
                </div>

                <div class="mt-3 p-2 bg-light border rounded text-center">
                    <b>Your Current Available Sets:</b>
                    <span class="badge bg-success fs-6">{{ $availableSets }}</span>
                </div>
            </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>

            @if($exam)
                <a href="{{ route('exam.online.paper', $exam->id) }}" class="btn btn-primary">OK, Start Exam</a>
            @else
                <button class="btn btn-danger" disabled>No Exam Available</button>
            @endif
        </div>
        </div>
    </div>
    </div>

<script>
    // Alert GSAP entry animation
    document.addEventListener("DOMContentLoaded", function () {
        let alert = document.getElementById('autoDismissAlert');
        if (alert) {
            // Start hidden
            gsap.set(alert, { opacity: 0, y: -30 });

            // Animate in
            gsap.to(alert, {
                opacity: 1,
                y: 0,
                duration: 0.6,
                ease: "power3.out"
            });

            // Auto dismiss after 5 sec with animation
            setTimeout(function () {
                gsap.to(alert, {
                    opacity: 0,
                    y: -30,
                    duration: 0.6,
                    ease: "power2.in",
                    onComplete: function () {
                        let bsAlert = new bootstrap.Alert(alert);
                        bsAlert.close();
                    }
                });
            }, 3000);
        }
    });
</script>

@endsection




