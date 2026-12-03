@extends('master.layout')
@section('title', 'View Answered Paper')
@section('content')

<style>
    .question-block {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(31, 38, 135, 0.08);
        margin-bottom: 28px;
        padding: 24px 20px;
    }
    .question-title {
        font-weight: 700;
        color: #185a9d;
        margin-bottom: 10px;
    }
    .option-row {
        display: flex;
        align-items: center;
        margin-bottom: 8px;
        padding: 10px 14px;
        border-radius: 8px;
        border: 1.5px solid #e0e0e0;
        background: #f8f9fa;
        font-size: 1.08rem;
        transition: border 0.2s;
        position: relative;
    }
    .option-row.selected {
        border-color: #2196f3;
        background: #e3f2fd;
    }
    .option-row.correct {
        border-color: #43cea2;
        background: #e8fff3;
    }
    .option-row.selected.correct {
        border-width: 2.5px;
        box-shadow: 0 0 0 2px #43cea2;
    }
    .option-row.wrong {
        border-color: #ff6b6b;
        background: #fff0f0;
    }
    .option-label {
        font-weight: 700;
        margin-right: 12px;
        width: 32px;
        text-align: center;
        border-radius: 50%;
        background: #e0e0e0;
        color: #333;
    }
    .option-label.correct {
        background: #43cea2;
        color: #fff;
    }
    .option-label.wrong {
        background: #ff6b6b;
        color: #fff;
    }
    .answer-status {
        font-weight: 700;
        font-size: 1rem;
        margin-left: 10px;
        display: flex;
        align-items: center;
        gap: 3px;
    }
    .answer-status.correct {
        color: #43cea2;
    }
    .answer-status.wrong {
        color: #ff6b6b;
    }
    .answer-status.your {
        color: #2196f3;
    }
    .icon {
        font-size: 1.1em;
        vertical-align: middle;
    }
</style>

<div class="container px-1 py-4 mt-4 " style="background-color: #cdf9ecef; border-radius:10px;" >
    <div class="mb-4 ml-4 ">
        <h2 class="fw-bold mb-2" style="color:#185a9d;">Answered Paper</h2>
        <div>
            <span class="me-3"><strong>Subject:</strong> {{ $exam->subject->subject ?? '' }}</span>
            <span class="me-3"><strong>Class:</strong> {{ $exam->class->class ?? '' }}</span>
            <span><strong>Marks:</strong> {{ $result->marks_obtained }} / {{ $exam->total_marks }}</span>
        </div>
    </div>
    @foreach($exam->questions as $idx => $q)
        @php
            $userAns = $userAnswers[$q->id] ?? null;
            $isCorrect = $userAns && $userAns == $q->correct_option;
        @endphp
        <div class="question-block">
            <div class="question-title">
                Q{{ $idx+1 }}. {{ $q->question_text }}
                @if($userAns)
                    @if($isCorrect)
                        <span class="answer-status correct"><span class="icon">✔</span> Correct</span>
                    @else
                        <span class="answer-status wrong"><span class="icon">✖</span> Wrong</span>
                    @endif
                @else
                    <span class="answer-status" style="color:#888;">Not Attempted</span>
                @endif
            </div>
            @php
                $options = [
                    'A' => $q->option_a,
                    'B' => $q->option_b,
                    'C' => $q->option_c,
                    'D' => $q->option_d,
                ];
            @endphp
            @foreach($options as $key => $option)
                @php
                    $rowClass = '';
                    $labelClass = '';
                    if($key == $q->correct_option) {
                        $rowClass .= ' correct';
                        $labelClass .= ' correct';
                    }
                    if($userAns == $key) {
                        $rowClass .= ' selected';
                        if($userAns != $q->correct_option) $labelClass .= ' wrong';
                    }
                @endphp
                <div class="option-row{{ $rowClass }}">
                    <span class="option-label{{ $labelClass }}">{{ $key }}</span>
                    <span>{{ $option }}</span>
                    @if($userAns == $key)
                        <span class="answer-status your ms-2"><span class="icon"></span> Your Answer</span>
                    @endif
                    @if($key == $q->correct_option)
                        <span class="answer-status correct ms-2"><span class="icon">✔</span>  </span>
                    @endif
                </div>
            @endforeach
        </div>
    @endforeach
</div>
@endsection
