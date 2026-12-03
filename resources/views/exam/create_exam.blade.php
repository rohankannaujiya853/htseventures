@extends('master.layout')
@section('title', 'Create Exam Question')
@section('content')

<style>
    .exam-form-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 8px 32px rgba(31, 38, 135, 0.1);
        padding: 2rem;
        margin-bottom: 2rem;
    }
    .exam-form-label {
        font-weight: 600;
        color: #333;
    }
    .exam-form-input, .exam-form-select {
        width: 100%;
        padding: 10px 14px;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 1rem;
        transition: border-color 0.2s;
    }
    .exam-form-input:focus, .exam-form-select:focus {
        border-color: #667eea;
        outline: none;
    }
</style>

<div class="container-fluid mt-4">
    <div class="exam-form-card">
        <h2 class="mb-4 text-center" style="font-weight:800; color:#667eea;">Create Exam Question</h2>

        <form action="{{ route('exam-question.store') }}" method="POST" id="exam-question-form">
            @csrf

            <div class="row g-4">
                <div class="col-md-6">
                    <label for="subject_id" class="exam-form-label">Subject</label>
                    <select id="subject_id" name="subject_id" class="exam-form-select" required>
                        <option value="">Select Subject</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}">{{ $subject->subject }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="class_id" class="exam-form-label">Class</label>
                    <select id="class_id" name="class_id" class="exam-form-select" required>
                        <option value="">Select Class</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->class }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="no_of_questions" class="exam-form-label">No. of Questions</label>
                    <input type="number" id="no_of_questions" name="no_of_questions" class="exam-form-input" required min="1" value="1">
                </div>

                <div class="col-md-6">
                    <label for="marks_per_question" class="exam-form-label">Marks per Question</label>
                    <input type="number" id="marks_per_question" name="marks_per_question" class="exam-form-input" required min="1" value="1">
                </div>

                <div class="col-md-6">
                    <label for="total_marks" class="exam-form-label">Total Marks</label>
                    <input type="number" id="total_marks" name="total_marks" class="exam-form-input" readonly value="1">
                </div>
                <div class="col-md-6">
                    <label for="exam_time" class="exam-form-label">Exam Time (in minutes)</label>
                    <input type="number" id="exam_time" name="exam_time" class="exam-form-input" required min="1" value="60">
                </div>

                <div class="col-md-6">
                    <label for="status" class="exam-form-label">Status</label>
                    <select id="status" name="status" class="exam-form-select" required>
                        <option value="">Select status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ url()->previous() }}" class="btn btn-outline-secondary px-4">Cancel</a>
                <button type="submit" class="btn btn-primary px-4">Save</button>
            </div>
        </form>
    </div>
</div>

<script>
    function updateTotalMarks() {
        let noq = parseInt(document.getElementById('no_of_questions').value) || 0;
        let mpq = parseInt(document.getElementById('marks_per_question').value) || 0;
        document.getElementById('total_marks').value = noq * mpq;
    }

    document.getElementById('no_of_questions').addEventListener('input', updateTotalMarks);
    document.getElementById('marks_per_question').addEventListener('input', updateTotalMarks);
    window.onload = updateTotalMarks;
</script>

@endsection
