@extends('master.layout')
@section('content')
<style>
    .hx-search-page h1 { font-size: 26px; font-weight: 800; margin-bottom: 6px; }
    .hx-search-page p { color: #172033; }
    .hx-result { background: #fff; border-radius: 16px; padding: 16px 18px; margin-top: 14px; box-shadow: 0 8px 20px rgba(20,40,80,.05); }
    .hx-result h2 { font-size: 16px; margin: 0 0 10px; }
    .hx-result a { display: flex; justify-content: space-between; gap: 12px; padding: 10px 0; border-top: 1px solid #eef2f8; color: #172033; text-decoration: none; font-weight: 600; }
    .hx-result a span { color: #172033; font-weight: 500; }
</style>
<div class="hx-search-page">
    <h1>Search</h1>
    <p>{{ $q === '' ? 'Type a student, exam, class, subject or branch in the top search.' : 'Results for “' . $q . '”' }}</p>

    <section class="hx-result">
        <h2>Students</h2>
        @forelse($students as $student)
            <a href="{{ route('members.edit', $student->id) }}">{{ $student->name }} <span>{{ $student->memberId }} · {{ $student->country ?: 'No district' }} · {{ ucfirst($student->status) }}</span></a>
        @empty
            <a href="{{ route('members.view.all') }}">Open all students <span>No match in this search</span></a>
        @endforelse
    </section>
    <section class="hx-result">
        <h2>Branches</h2>
        @forelse($branches as $branch)
            <a href="{{ route('branch.edit', $branch) }}">{{ $branch->branch_name }} <span>{{ $branch->state }}</span></a>
        @empty
            <a href="{{ route('branch.index') }}">Open branches <span>No match in this search</span></a>
        @endforelse
    </section>
    <section class="hx-result">
        <h2>Exams, subjects and classes</h2>
        @foreach($subjects as $subject)
            <a href="{{ route('subject.edit', $subject->id) }}">{{ $subject->subject }} <span>Subject</span></a>
        @endforeach
        @foreach($classes as $class)
            <a href="{{ route('class.edit', $class->id) }}">{{ $class->class }} <span>Class</span></a>
        @endforeach
        @foreach($exams as $exam)
            <a href="{{ route('exam-question.edit', $exam->id) }}">{{ $exam->subject->subject ?? 'Exam' }} · {{ $exam->class->class ?? '' }} <span>Exam</span></a>
        @endforeach
        @if($subjects->isEmpty() && $classes->isEmpty() && $exams->isEmpty())
            <a href="{{ route('exam-question.index') }}">Open exams <span>No match in this search</span></a>
        @endif
    </section>
</div>
@endsection
