{{-- filepath: resources/views/exam/edit_exam_question.blade.php --}}
@extends('master.layout')
@section('title', 'Edit Exam Question')
@section('content')

<style>
    .question-form-container {
        max-width: 600px;
        margin: 40px auto;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 8px 32px rgba(31, 38, 135, 0.15);
        padding: 2rem;
    }
    .question-form-label {
        font-weight: 600;
        margin-bottom: 8px;
        color: #333;
    }
    .question-form-input, .question-form-select {
        width: 100%;
        padding: 10px 14px;
        border-radius: 8px;
        border: 1px solid #ccc;
        margin-bottom: 18px;
        font-size: 1rem;
        transition: border-color 0.2s;
    }
    .question-form-input:focus, .question-form-select:focus {
        border-color: #667eea;
        outline: none;
    }
    .question-form-btn {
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
    .question-form-btn:hover {
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    }
    @media (max-width: 600px) {
        .question-form-container {
            padding: 1rem;
            margin: 20px 8px;
        }
        .question-form-btn {
            font-size: 1rem;
            padding: 10px;
        }
    }
</style>

<div class="question-form-container">
    <h2 class="mb-4 text-center" style="font-weight:800; color:#667eea;">
        Edit Question
    </h2>
    <form action="{{ route('exam-question.paper.update',['exam_id' => $exam->id, 'id' => $question->id]) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="question_text" class="question-form-label">Question</label>
            <textarea id="question_text" name="question_text" class="question-form-input" required rows="3">{{ old('question_text', $question->question_text) }}</textarea>
        </div>
        <div class="mb-3">
            <label class="question-form-label">Option A</label>
            <input type="text" name="option_a" class="question-form-input" required value="{{ old('option_a', $question->option_a) }}">
        </div>
        <div class="mb-3">
            <label class="question-form-label">Option B</label>
            <input type="text" name="option_b" class="question-form-input" required value="{{ old('option_b', $question->option_b) }}">
        </div>
        <div class="mb-3">
            <label class="question-form-label">Option C</label>
            <input type="text" name="option_c" class="question-form-input" required value="{{ old('option_c', $question->option_c) }}">
        </div>
        <div class="mb-3">
            <label class="question-form-label">Option D</label>
            <input type="text" name="option_d" class="question-form-input" required value="{{ old('option_d', $question->option_d) }}">
        </div>
        <div class="mb-3">
            <label for="correct_option" class="question-form-label">Correct Option</label>
            <select id="correct_option" name="correct_option" class="question-form-select" required>
                <option value="">Select Correct Option</option>
                <option value="A" {{ $question->correct_option == 'A' ? 'selected' : '' }}>Option A</option>
                <option value="B" {{ $question->correct_option == 'B' ? 'selected' : '' }}>Option B</option>
                <option value="C" {{ $question->correct_option == 'C' ? 'selected' : '' }}>Option C</option>
                <option value="D" {{ $question->correct_option == 'D' ? 'selected' : '' }}>Option D</option>
            </select>
        </div>
        <button type="submit" class="question-form-btn">Update</button>
    </form>
</div>

@endsection
