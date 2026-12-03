@extends('master.layout')
@section('title', 'Edit Exam Question')
@section('content')

<style>
    .exam-form-container {
        max-width: 500px;
        margin: 40px auto;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 8px 32px rgba(31, 38, 135, 0.15);
        padding: 2rem;
    }
    .exam-form-label {
        font-weight: 600;
        margin-bottom: 8px;
        color: #333;
    }
    .exam-form-input, .exam-form-select {
        width: 100%;
        padding: 10px 14px;
        border-radius: 8px;
        border: 1px solid #ccc;
        margin-bottom: 18px;
        font-size: 1rem;
        transition: border-color 0.2s;
    }
    .exam-form-input:focus, .exam-form-select:focus {
        border-color: #667eea;
        outline: none;
    }
    .exam-form-btn {
        width: 100%;
        padding: 12px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 700;
        font-size: 1.1rem;
        cursor: pointer;
        transition: background 0.2s;
    }
    .exam-form-btn:hover {
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    }
    @media (max-width: 600px) {
        .exam-form-container {
            padding: 1rem;
            margin: 20px 8px;
        }
        .exam-form-btn {
            font-size: 1rem;
            padding: 10px;
        }
    }
</style>

<div class="exam-form-container">
    <h2 class="mb-4 text-center" style="font-weight:800; color:#667eea;">Edit Exam Question</h2>
    <form action="{{ route('exam-question.update', $question->id) }}" method="POST" id="exam-question-form">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="subject_id" class="exam-form-label">Subject</label>
            <select id="subject_id" name="subject_id" class="exam-form-select" required>
                <option value="">Select Subject</option>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}" {{ $question->subject_id == $subject->id ? 'selected' : '' }}>{{ $subject->subject }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="class_id" class="exam-form-label">Class</label>
            <select id="class_id" name="class_id" class="exam-form-select" required>
                <option value="">Select Class</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ $question->class_id == $class->id ? 'selected' : '' }}>{{ $class->class }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="no_of_questions" class="exam-form-label">No. of Questions</label>
            <input type="number" id="no_of_questions" name="no_of_questions" class="exam-form-input" required min="1" value="{{ old('no_of_questions', $question->no_of_questions) }}">
        </div>
        <div class="mb-3">
            <label for="marks_per_question" class="exam-form-label">Marks per Question</label>
            <input type="number" id="marks_per_question" name="marks_per_question" class="exam-form-input" required min="1" value="{{ old('marks_per_question', $question->marks_per_question) }}">
        </div>
        <div class="mb-3">
            <label for="total_marks" class="exam-form-label">Total Marks</label>
            <input type="number" id="total_marks" name="total_marks" class="exam-form-input" readonly value="{{ $question->total_marks }}">
        </div>
         <div class="mt-3">
            <label for="exam_time" class="exam-form-label">Exam Time (in minutes)</label>
            <input type="number" id="exam_time" name="exam_time" class="exam-form-input" required min="1" value="{{ $question->exam_time }}">
        </div>
        <div class="mb-3">
            <label for="status" class="exam-form-label">Status</label>
            <select id="status" name="status" class="exam-form-select" required>
                <option value="">Select status</option>
                <option value="active" {{ $question->status == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ $question->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <button type="submit" class="exam-form-btn">Update</button>
    </form>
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