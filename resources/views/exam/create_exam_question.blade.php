@extends('master.layout')
@section('title', 'Create Exam Question')
@section('content')

<style>
    .question-form-container {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 8px 32px rgba(31, 38, 135, 0.15);
        padding: 2rem;
    }
    .alert {
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-weight: 600;
        font-size: 0.95rem;
    }
    .alert-success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    .alert-danger {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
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
        padding: 8px;
        margin-top: 6px;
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
        }
        .question-form-btn {
            font-size: 1rem;
            padding: 10px;
        }
    }
</style>


<div class=" row question-form-container mt-4">
<div class="mt-4">
    {{-- Back Button --}}
@if($currentCount > 0)
  <a href="{{ route('exam-question.paper.index', $exam->id) }}"
       class="btn btn-sm btn-outline-primary rounded-pill d-inline-block align-items-center gap-2 px-3 py-2" >
        <i class="bi bi-box-arrow-left"></i>
        <span  style="font-weight:800; font-size: 1.1rem;">
            Save & Exit
        </span>
    </a>
@endif
</div>


    <div class="col-12" >
        <h2 class="mb-4 text-center" style="font-weight:800; color:#667eea;">
            Create Question ({{ $currentCount + 1 }} / {{ $exam->no_of_questions }})
        </h2>



  {{-- 🔔 Session Messages --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" id="autoDismissAlert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert" id="autoDismissAlert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif


    {{-- 🌐 Form --}}
    <form action="{{ route('exam-question.paper.store', $exam->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="question_text" class="question-form-label">Question</label>
            <textarea id="question_text" name="question_text" class="question-form-input" required rows="3" placeholder="Enter question"></textarea>
        </div>
    <div class="row">
        <div class="mb-3 col-lg-6">
            <label class="question-form-label">Option A</label>
            <input type="text" name="option_a" class="question-form-input" required placeholder="Option A">
        </div>
        <div class="mb-3 col-lg-6">
            <label class="question-form-label">Option B</label>
            <input type="text" name="option_b" class="question-form-input" required placeholder="Option B">
        </div>
        <div class="mb-3 col-lg-6">
            <label class="question-form-label">Option C</label>
            <input type="text" name="option_c" class="question-form-input" required placeholder="Option C">
        </div>
        <div class="mb-3 col-lg-6">
            <label class="question-form-label">Option D</label>
            <input type="text" name="option_d" class="question-form-input" required placeholder="Option D">
        </div>
        <div class="mb-3 col-lg-6">
            <label for="correct_option" class="question-form-label">Correct Option</label>
            <select id="correct_option" name="correct_option" class="question-form-select" required>
                <option value="">Select Correct Option</option>
                <option value="A">Option A</option>
                <option value="B">Option B</option>
                <option value="C">Option C</option>
                <option value="D">Option D</option>
            </select>
        </div>
        <div class="mt-4 col-lg-6">
            <button type="submit" class="question-form-btn ">Save</button>
        </divca>
    </div>
    </form>
</div>
</div>

<script>
    // 5 second ke baad auto dismiss
    setTimeout(function () {
        let alert = document.getElementById('autoDismissAlert');
        if (alert) {
            let bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    }, 3000);
</script>

@endsection
