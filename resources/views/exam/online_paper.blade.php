@extends('master.layout')

@section('title', 'Online Paper')

@section('content')
    <style>
        .timer-box {
            background: #ceffb7;
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(177, 188, 239, 0.3);
            color: #2f7310;
        }

        .exam-header {
            background: #ffe1c2;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(245, 87, 108, 0.2);
            color: #774615;
        }



        .question-number {
            color: black;
            width: 35px;

            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
        }

        .option-item {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 12px 15px;
            margin: 8px 0;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .option-item:hover {

            background: #fbfde3;
            border-color: #f3c621;

        }

        .option-item.selected {
            background: #e3f2fd;
            border-color: #2196f3;
            box-shadow: 0 2px 8px rgba(76, 175, 80, 0.2);
        }

        .form-check-input:checked {
            background-color: #2196f3;
            border-color: #2196f3;

        }
        .form-check-input{
            border: 2px solid black;
        }

        .submit-btn {
            background: linear-gradient(135deg, #4caf50 0%, #45a049 100%);
            border: none;
            border-radius: 25px;
            padding: 15px 40px;
            font-size: 18px;
            font-weight: 600;
            box-shadow: 0 8px 25px rgba(76, 175, 80, 0.3);
            transition: all 0.3s ease;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(76, 175, 80, 0.4);
        }

        .progress-bar {
            height: 8px;
            border-radius: 10px;
            background: linear-gradient(90deg, #4caf50 0%, #81c784 100%);
        }

        .navigation-buttons {
            position: sticky;
            bottom: 20px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 15px;
            box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 768px) {
            .timer-box {
                margin-bottom: 20px;
            }

            .question-card {
                margin-bottom: 20px;
            }
        }
    </style>
    <!-- Header Section -->
    <div class="container p-0 mb-4">
        <div class="container p-0">
            <div class="row align-items-center">
                <div class="col-lg-8 col-md-12">
                    <div class="exam-header p-4 mt-4 ">
                        <div class="row">
                            <div class="col-md-8">
                                <h3 class="fw-bold mb-2">📝 Web Technology MCQs [Set-1]</h3>
                                <h6 class="mb-2 opacity-90">Chapter: Website Design</h6>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <small><strong>Subject:</strong>
                                            {{ $exam->subject->subject ?? 'Web Technology' }}</small>
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <div class="bg-opacity-20 rounded-3 p-3">
                                    <span class="mb-1 fw-bold ">Total Marks :</span>
                                    <span class="fw-bold">{{ $exam->total_marks ?? '100' }}</span>
                                    <div class="mt-2">
                                        <span><strong>Class:</strong> {{ $exam->class->class ?? 'XII' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mt-4 col-md-12">
                    <div class="timer-box p-3 text-center">

                        <h6 class="mb-2"> <i class="fas fa-clock me-1"></i> Time Remaining</h6>
                        <h2 class="fw-bold mb-2" id="timer">{{ $exam->exam_time ?? '60' }}min</h2>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar" role="progressbar" style="width: 100%" id="timeProgress"></div>
                        </div>
                        <small class="opacity-75 mt-2 d-block">Auto-submit when time ends</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container p-0">
        <form action="{{ route('exam.online-paper.submit', $exam->id) }}" method="POST" id="examForm">
            @csrf
            <input type="hidden" name="auto_submit" id="auto_submit" value="0">
            <!-- Progress Section -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold mb-0">
                                    <i class="fas fa-chart-line me-2"></i>
                                    Progress
                                </h6>
                                <span id="progressText">0 of {{ count($exam->questions ?? []) }} answered</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar" role="progressbar" style="width: 0%" id="examProgress"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Questions Section -->
            <div class="row bg-white">
                @foreach ($exam->questions ?? [] as $index => $q)
                    <div class="col-lg-6 col-md-12 mb-4">
                        <div class="question-card px-2 py-4 h-100">
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1 ">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="question-number fs-4">{{ $index + 1 }} .</div>
                                        <h6 class="fw-semibold fs-4 text-dark">
                                            {{ $q->question_text ?? 'What is the correct syntax for creating a hyperlink in HTML?' }}
                                        </h6>
                                    </div>

                                    <div class="options-container p-0">
                                        @php
                                            $options = [
                                                'A' => $q->option_a ?? '<a href="url">Link text</a>',
                                                'B' => $q->option_b ?? '<link href="url">Link text</link>',
                                                'C' => $q->option_c ?? '<a url="link">Link text</a>',
                                                'D' => $q->option_d ?? '<href="url">Link text</href>',
                                            ];
                                        @endphp

                                        @foreach ($options as $key => $option)
                                            <div class="option-item"
                                                onclick="selectOption(this, '{{ $q->id ?? $index }}', '{{ $key }}')">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio"
                                                        name="answer[{{ $q->id ?? $index }}]" value="{{ $key }}"
                                                        id="q{{ $q->id ?? $index }}{{ strtolower($key) }}">
                                                    <label class="form-check-label fw-medium"
                                                        for="q{{ $q->id ?? $index }}{{ strtolower($key) }}">
                                                        <span
                                                            class="badge bg-secondary me-2">{{ $key }}</span>{{ $option }}
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Navigation & Submit Section -->
            <div class="navigation-buttons">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-secondary" onclick="clearAllAnswers()">
                                <i class="fas fa-eraser me-1"></i> Clear All
                            </button>
                            <button type="button" class="btn btn-outline-primary" onclick="reviewAnswers()">
                                <i class="fas fa-eye me-1"></i> Review
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6 text-md-end mt-3 mt-md-0">
                        <button type="submit" class="submit-btn text-white" onclick="return confirmSubmit()">
                            <i class="fas fa-paper-plane me-2"></i>Submit Paper
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

{{--  <script>
     // Timer functionality
    let timeLeft = {{ $exam->exam_time * 60 }};
    const timer = document.getElementById('timer');
    const timeProgress = document.getElementById('timeProgress');
    let autoSubmitted = false;
    let timerInterval = setInterval(updateTimer, 1000);

    function updateTimer() {
        if (timeLeft < 0) {
            timeLeft = 0;
        }
        const minutes = Math.floor(timeLeft / 60);
        const seconds = timeLeft % 60;
        timer.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

        const progressPercent = (timeLeft / ({{ $exam->exam_time * 60 }})) * 100;
        timeProgress.style.width = progressPercent + '%';

        if (timeLeft <= 300) {
            timer.style.color = '#ff4444';
            timeProgress.style.background = 'linear-gradient(90deg, #ff4444 0%, #ff6b6b 100%)';
        }

        if (timeLeft <= 0 && !autoSubmitted) {
            autoSubmitted = true;
            clearInterval(timerInterval);
            alert('⏱️ Time is up! Submitting your paper automatically.');
            document.getElementById('auto_submit').value = 1;
            document.getElementById('examForm').submit();
            return;
        }

        timeLeft--;
    }

    setInterval(updateTimer, 1000);

    // Option selection functionality
    function selectOption(element, questionId, option) {
        // Remove selected class from all options in this question
        const questionCard = element.closest('.question-card');
        questionCard.querySelectorAll('.option-item').forEach(opt => opt.classList.remove('selected'));

        // Add selected class to clicked option
        element.classList.add('selected');

        // Check the radio button
        const radio = element.querySelector('input[type="radio"]');
        radio.checked = true;

        updateProgress();
    }

    // Progress tracking
    function updateProgress() {
        const totalQuestions = document.querySelectorAll('input[type="radio"]').length / 4;
        const answeredQuestions = new Set();

        document.querySelectorAll('input[type="radio"]:checked').forEach(radio => {
            const name = radio.getAttribute('name');
            answeredQuestions.add(name);
        });

        const progress = (answeredQuestions.size / totalQuestions) * 100;
        document.getElementById('examProgress').style.width = progress + '%';
        document.getElementById('progressText').textContent = `${answeredQuestions.size} of ${totalQuestions} answered`;
    }

    // Clear all answers
    function clearAllAnswers() {
        if (confirm('Are you sure you want to clear all answers?')) {
            document.querySelectorAll('input[type="radio"]').forEach(radio => radio.checked = false);
            document.querySelectorAll('.option-item').forEach(opt => opt.classList.remove('selected'));
            updateProgress();
        }
    }

    // Review answers
    function reviewAnswers() {
        const unanswered = [];
        const totalQuestions = document.querySelectorAll('.question-card').length;
        const answeredQuestions = new Set();

        document.querySelectorAll('input[type="radio"]:checked').forEach(radio => {
            const name = radio.getAttribute('name');
            answeredQuestions.add(name);
        });

        for (let i = 1; i <= totalQuestions; i++) {
            if (!Array.from(answeredQuestions).some(name => name.includes(i))) {
                unanswered.push(i);
            }
        }

        if (unanswered.length > 0) {
            alert(`You have ${unanswered.length} unanswered questions: ${unanswered.join(', ')}`);
        } else {
            alert('All questions have been answered!');
        }
    }

    // Confirm submit
    function confirmSubmit() {
        const totalQuestions = document.querySelectorAll('.question-card').length;
        const answeredQuestions = new Set();

        document.querySelectorAll('input[type="radio"]:checked').forEach(radio => {
            const name = radio.getAttribute('name');
            answeredQuestions.add(name);
        });

        const unansweredCount = totalQuestions - answeredQuestions.size;

        if (unansweredCount > 0) {
            return confirm(`You have ${unansweredCount} unanswered questions. Do you want to submit anyway?`);
        }

        return confirm('Are you sure you want to submit your paper?');
    }

    // Prevent form resubmission
    window.addEventListener('beforeunload', function(e) {
        e.preventDefault();
        e.returnValue = 'Are you sure you want to leave? Your progress will be lost.';
    });

    // Auto-save functionality (optional)
    setInterval(function() {
        const formData = new FormData(document.getElementById('examForm'));
        // You can implement auto-save to server here
        console.log('Auto-saving progress...');
    }, 30000); // Save every 30 seconds

</script>  --}}



// in this script me new exam publish hone per old remove ho rhaha i
{{--  <script>
    // Timer functionality
    let timeLeft = {{ $exam->exam_time * 60 }};
    const timer = document.getElementById('timer');
    const timeProgress = document.getElementById('timeProgress');
    let autoSubmitted = false;

    // Persist timer on reload
    if (sessionStorage.getItem("timeLeft")) {
        timeLeft = parseInt(sessionStorage.getItem("timeLeft"));
    }

    function updateTimer() {
        if (timeLeft < 0) timeLeft = 0;

        const minutes = Math.floor(timeLeft / 60);
        const seconds = timeLeft % 60;
        timer.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

        const progressPercent = (timeLeft / ({{ $exam->exam_time * 60 }})) * 100;
        timeProgress.style.width = progressPercent + '%';

        if (timeLeft <= 300) {
            timer.style.color = '#ff4444';
            timeProgress.style.background = 'linear-gradient(90deg, #ff4444 0%, #ff6b6b 100%)';
        }

        if (timeLeft <= 0 && !autoSubmitted) {
            autoSubmitted = true;
            clearInterval(timerInterval);
            alert('⏱️ Time is up! Submitting your paper automatically.');
            document.getElementById('auto_submit').value = 1;
            sessionStorage.removeItem("timeLeft");
            document.getElementById('examForm').submit();
        }

        // save current time to sessionStorage
        sessionStorage.setItem("timeLeft", timeLeft);

        timeLeft--;
    }

    let timerInterval = setInterval(updateTimer, 1000);

    // ==============================
    // 🚫 Back / Reload handling
    // ==============================
    window.addEventListener("beforeunload", function (e) {
        if (!autoSubmitted) {
            e.preventDefault();
            // Most browsers ignore the custom message now
            e.returnValue = '';
        }
    });

    // On successful submit, clear timer from storage
    document.getElementById('examForm').addEventListener('submit', function() {
        sessionStorage.removeItem("timeLeft");
    });
</script>  --}}



<script>
    // ==============================
    // Exam Unique Identifier
    // ==============================
    const currentExamId = {{ $exam->id }}; // Current exam id (Laravel se aayega)

    // Agar koi purana exam ID stored hai aur wo current se alag hai → clear kar do
    if (sessionStorage.getItem("examId") && sessionStorage.getItem("examId") != currentExamId) {
        sessionStorage.removeItem("timeLeft");
    }

    // Naya examId store karo
    sessionStorage.setItem("examId", currentExamId);

    // ==============================
    // ⏱ Timer functionality with persist
    // ==============================
    let timeLeft = {{ $exam->exam_time * 60 }};
    const timer = document.getElementById('timer');
    const timeProgress = document.getElementById('timeProgress');
    let autoSubmitted = false;

    // Persist timer on reload (same exam ke liye hi)
    if (sessionStorage.getItem("timeLeft")) {
        timeLeft = parseInt(sessionStorage.getItem("timeLeft"));
    }

    function updateTimer() {
        if (timeLeft < 0) timeLeft = 0;

        const minutes = Math.floor(timeLeft / 60);
        const seconds = timeLeft % 60;
        timer.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

        const progressPercent = (timeLeft / ({{ $exam->exam_time * 60 }})) * 100;
        timeProgress.style.width = progressPercent + '%';

        if (timeLeft <= 300) {
            timer.style.color = '#ff4444';
            timeProgress.style.background = 'linear-gradient(90deg, #ff4444 0%, #ff6b6b 100%)';
        }

        if (timeLeft <= 0 && !autoSubmitted) {
            autoSubmitted = true;
            clearInterval(timerInterval);
            alert('⏱️ Time is up! Submitting your paper automatically.');
            document.getElementById('auto_submit').value = 1;
            sessionStorage.removeItem("timeLeft");
            document.getElementById('examForm').submit();
        }

        // save current time to sessionStorage
        sessionStorage.setItem("timeLeft", timeLeft);

        timeLeft--;
    }

    let timerInterval = setInterval(updateTimer, 1000);

    // ==============================
    // 🚫 Back / Reload handling
    // ==============================
    window.addEventListener("beforeunload", function (e) {
        if (!autoSubmitted) {
            e.preventDefault();
            e.returnValue = '';
        }
    });

    // On successful submit, clear timer from storage
    document.getElementById('examForm').addEventListener('submit', function() {
        sessionStorage.removeItem("timeLeft");
        sessionStorage.removeItem("examId");
    });

    // ==============================
    // ✅ Option selection functionality
    // ==============================
    function selectOption(element, questionId, option) {
        // Remove selected class from all options in this question
        const questionCard = element.closest('.question-card');
        questionCard.querySelectorAll('.option-item').forEach(opt => opt.classList.remove('selected'));

        // Add selected class to clicked option
        element.classList.add('selected');

        // Check the radio button
        const radio = element.querySelector('input[type="radio"]');
        if (radio) {
            radio.checked = true;
        }

        updateProgress();
    }

    // ✅ Progress tracking
    function updateProgress() {
        const totalQuestions = document.querySelectorAll('.question-card').length;
        const answeredQuestions = new Set();

        document.querySelectorAll('input[type="radio"]:checked').forEach(radio => {
            const name = radio.getAttribute('name');
            answeredQuestions.add(name);
        });

        const progress = (answeredQuestions.size / totalQuestions) * 100;
        document.getElementById('examProgress').style.width = progress + '%';
        document.getElementById('progressText').textContent = `${answeredQuestions.size} of ${totalQuestions} answered`;
    }

    // ✅ Clear all answers
    function clearAllAnswers() {
        if (confirm('Are you sure you want to clear all answers?')) {
            document.querySelectorAll('input[type="radio"]').forEach(radio => radio.checked = false);
            document.querySelectorAll('.option-item').forEach(opt => opt.classList.remove('selected'));
            updateProgress();
        }
    }

    // ✅ Review answers
    function reviewAnswers() {
        const unanswered = [];
        const totalQuestions = document.querySelectorAll('.question-card').length;
        const answeredQuestions = new Set();

        document.querySelectorAll('input[type="radio"]:checked').forEach(radio => {
            const name = radio.getAttribute('name');
            answeredQuestions.add(name);
        });

        for (let i = 1; i <= totalQuestions; i++) {
            if (!Array.from(answeredQuestions).some(name => name.includes(i))) {
                unanswered.push(i);
            }
        }

        if (unanswered.length > 0) {
            alert(`You have ${unanswered.length} unanswered questions: ${unanswered.join(', ')}`);
        } else {
            alert('All questions have been answered!');
        }
    }

    // ✅ Confirm submit
    function confirmSubmit() {
        const totalQuestions = document.querySelectorAll('.question-card').length;
        const answeredQuestions = new Set();

        document.querySelectorAll('input[type="radio"]:checked').forEach(radio => {
            const name = radio.getAttribute('name');
            answeredQuestions.add(name);
        });

        const unansweredCount = totalQuestions - answeredQuestions.size;

        if (unansweredCount > 0) {
            return confirm(`You have ${unansweredCount} unanswered questions. Do you want to submit anyway?`);
        }

        return confirm('Are you sure you want to submit your paper?');
    }
</script>


@endsection
