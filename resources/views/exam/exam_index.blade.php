@extends('master.layout')
@section('title', 'Exam Questions')
@section('content')

<style>
    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 15px;
        margin-bottom: 30px;
        box-shadow: 0 8px 32px rgba(102, 126, 234, 0.3);
    }

    .stats-card {
        background: white;
        border-radius: 12px;
        border: 2px solid #e8f5e8;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .stats-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        border-color: #4caf50;
    }

    .table-container {

        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        border: 1px solid #e8f5e8;
    }

    .table thead th {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border: none;
        color: #495057;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 0.5px;
        padding: 18px 15px;
        border-bottom: 2px solid #dee2e6;
    }

    .table tbody tr {
        transition: all 0.2s ease;
        border-bottom: 1px solid #f1f3f4;
    }

    .table tbody tr:hover {
        background-color: #f8f9fa;
        transform: scale(1.01);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .table tbody td {
        padding: 15px;
        vertical-align: middle;
        border: none;
    }

    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-active {
        background: #e8f5e8;
        color: #2e7d32;
        border: 1px solid #c8e6c9;
    }

    .status-inactive {
        background: #fafafa;
        color: #616161;
        border: 1px solid #e0e0e0;
    }

    .action-dropdown .btn {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .action-dropdown .btn:hover {
        border-color: #667eea;
        background: #667eea;
        color: white;
        transform: rotate(90deg);
    }

    .dropdown-menu {
        border: none;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        border-radius: 12px;
        padding: 8px 0;
        min-width: 160px;
        z-index: 999;
        position: absolute;
    }

    .dropdown-item {
        padding: 12px 24px;
        font-size: 14px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        align-items: center;
        gap: 12px;
        border-radius: 0;
        position: relative;
    }

    .dropdown-item::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 4px;
        background: transparent;
        transition: all 0.3s ease;
    }

    .dropdown-item:hover {
        background: #f8f9fa;
        padding-left: 28px;
        transform: translateX(4px);
    }

    .dropdown-item.create-item:hover {
        background: linear-gradient(135deg, #e8f5e8 0%, #f1f8e9 100%);
        color: #2e7d32;
    }

    .dropdown-item.create-item:hover::before {
        background: #4caf50;
    }

    .dropdown-item.edit-item:hover {
        background: linear-gradient(135deg, #e3f2fd 0%, #f0f7ff 100%);
        color: #1976d2;
    }

    .dropdown-item.edit-item:hover::before {
        background: #2196f3;
    }

    .dropdown-item.view-item:hover {
        background: linear-gradient(135deg, #f3e5f5 0%, #faf4fb 100%);
        color: #7b1fa2;
    }

    .dropdown-item.view-item:hover::before {
        background: #9c27b0;
    }

    .dropdown-item.delete-item:hover {
        background: linear-gradient(135deg, #ffebee 0%, #fef7f7 100%);
        color: #d32f2f;
    }

    .dropdown-item.delete-item:hover::before {
        background: #f44336;
    }

    .dropdown-item i {
        font-size: 16px;
        width: 20px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .dropdown-item:hover i {
        transform: scale(1.1);
    }

    .create-btn {
        background: linear-gradient(135deg, #4caf50 0%, #45a049 100%);
        border: none;
        border-radius: 10px;
        padding: 12px 25px;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
        transition: all 0.3s ease;
    }


    .create-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(76, 175, 80, 0.4);
    }

    .alert-success {
        background: #e8f5e8;
        border: 1px solid #c8e6c9;
        color: #2e7d32;
        border-radius: 10px;
        padding: 15px 20px;
    }


    .id-badge {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
    }

    .marks-display {
        background: #f8f9fa;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 600;
        color: #495057;
        border: 1px solid #e9ecef;
    }

    @media (max-width: 768px) {


        .stats-card {
            margin-bottom: 15px;
        }

        .page-header {
            margin: 0 10px 20px;
            padding: 20px;
        }
    }
</style>

<div class="container p-0">
    <!-- Page Header -->
    <div class="page-header text-white p-4 mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2 class="mb-2 fw-bold">
                    <i class="fas fa-clipboard-list me-2"></i>
                    Exam Questions Management
                </h2>
                <p class="mb-0 opacity-90">Manage and organize your examination questions</p>
            </div>
            <div class="col-md-4 text-md-end">
                <div class=" p-3">
                    <h6 class="mb-1">Total Questions Paper</h6>
                    <h4 class="fw-bold fs-2">{{ count($questions) }}</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="stats-card p-3 text-center">
                <div class="text-success mb-2">
                    <i class="fas fa-check-circle fa-2x"></i>
                </div>
                <h5 class="fw-bold mb-1">{{ $questions->where('status', 'active')->count() }}</h5>
                <small class="text-muted">Active Questions</small>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="stats-card p-3 text-center">
                <div class="text-primary mb-2">
                    <i class="fas fa-book fa-2x"></i>
                </div>
                <h5 class="fw-bold mb-1">{{ $questions->pluck('subject.subject')->unique()->count() }}</h5>
                <small class="text-muted">Subjects</small>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="stats-card p-3 text-center">
                <div class="text-info mb-2">
                    <i class="fas fa-graduation-cap fa-2x"></i>
                </div>
                <h5 class="fw-bold mb-1">{{ $questions->pluck('class.class')->unique()->count() }}</h5>
                <small class="text-muted">Classes</small>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="stats-card p-3 text-center">
                <div class="text-warning mb-2">
                    <i class="fas fa-star fa-2x"></i>
                </div>
                <h5 class="fw-bold mb-1">{{ $questions->sum('total_marks') }}</h5>
                <small class="text-muted">Total Marks</small>
            </div>
        </div>
    </div>

    <!-- Action Bar -->
    <div class="row mb-4">
        <div class="col-md-6">
            <a href="{{ route('exam-question.create') }}" class="create-btn text-white text-decoration-none">
                <i class="fas fa-plus me-2"></i>Create New Exam Question
            </a>
        </div>


    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- Main Table -->
    <div class="p-0" style="position: relative;">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th><i class="fas fa-hashtag me-1"></i>ID</th>
                        <th><i class="fas fa-book me-1"></i>Subject</th>
                        <th><i class="fas fa-graduation-cap me-1"></i>Class</th>
                        <th><i class="fas fa-question-circle me-1"></i>Questions</th>
                        <th><i class="fas fa-calculator me-1"></i>Marks/Q</th>
                        <th><i class="fas fa-trophy me-1"></i>Total Marks</th>
                        <th><i class="fas fa-info-circle me-1"></i>Status</th>
                        <th><i class="fas fa-cogs me-1"></i>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($questions as $question)
                    <tr>
                        <td>
                            <span class="id-badge">#{{ $question->id }}</span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-book text-primary me-2"></i>
                                <span class="fw-medium">{{ $question->subject->subject ?? 'N/A' }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-users text-info me-2"></i>
                                <span>{{ $question->class->class ?? 'N/A' }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="marks-display">
                                <i class="fas fa-list-ol me-1"></i>
                                {{ $question->no_of_questions }}

                            </span>
                        </td>
                        <td>
                            <span class="marks-display">
                                <i class="fas fa-star me-1"></i>
                                {{ $question->marks_per_question }}
                            </span>
                        </td>
                        <td>
                            <span class="marks-display fw-bold text-success">
                                <i class="fas fa-trophy me-1"></i>
                                {{ $question->total_marks }}
                            </span>
                        </td>
                        <td>
                            <span class="status-badge {{ $question->status == 'active' ? 'status-active' : 'status-inactive' }}">
                                <i class="fas fa-{{ $question->status == 'active' ? 'check-circle' : 'pause-circle' }} me-1"></i>
                                {{ ucfirst($question->status) }}
                            </span>
                        </td>
                        <td>
                            <x-view-button class="mb-1" :title="'Exam #'.$question->id" :fields="[
                                'Subject' => $question->subject->subject ?? null,
                                'Class' => $question->class->class ?? null,
                                'Questions' => $question->no_of_questions,
                                'Marks per question' => $question->marks_per_question,
                                'Total marks' => $question->total_marks,
                                'Time' => $question->exam_time,
                                'Status' => ucfirst((string) $question->status),
                            ]" />
                            <div class="action-dropdown dropdown">
                                <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu">
 <li>
                                        <a class="dropdown-item create-item" href="{{ route('exam-question.edit', $question->id)  }}">
                                            <i class="fas fa-plus-circle text-success"></i>
                                            Add More Question
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item edit-item" href="{{ route('exam-question.paper.index', $question->id) }}">
                                            <i class="fas fa-edit text-primary"></i>
                                            Edit Question
                                        </a>
                                    </li>
                                            

                                    <li>
                                        <a class="dropdown-item view-item" href="{{ route('exam.online.paper', $question->id) }}">
                                            <i class="fas fa-eye text-info"></i>
                                            View Paper
                                        </a>
                                    </li>




                                       @if($question->status === 'active')
                                        <li>
                                            <form action="{{ route('exam.publish', $question->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to publish this question?')"
                                                class="m-0">
                                                @csrf
                                                <button class="dropdown-item view-item w-100 text-start" type="submit">
                                                    <i class="fas fa-check text-success"></i> Publish
                                                </button>
                                            </form>
                                        </li>
                                    @elseif($question->status === 'published')
                                        <li>
                                            <form action="{{ route('exam.unpublish', $question->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to unpublish this question?')"
                                                class="m-0">
                                                @csrf
                                                <button class="dropdown-item view-item w-100 text-start" type="submit">
                                                    <i class="fas fa-times text-danger"></i> Unpublish
                                                </button>
                                            </form>
                                        </li>
                                    @endif

                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('exam-question.destroy', $question->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this question?')" class="m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button class="dropdown-item delete-item w-100 text-start" type="submit">
                                                <i class="fas fa-trash-alt text-danger"></i>
                                                Delete Paper
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div class="text-muted">
                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                <h5>No exam questions found</h5>
                                <p>Start by creating your first exam question</p>
                                <a href="{{ route('exam-question.create') }}" class="create-btn text-white text-decoration-none">
                                    <i class="fas fa-plus me-1"></i>Create First Question
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination (if needed) -->
        @if(method_exists($questions, 'links'))
        <div class="d-flex justify-content-center mt-4">
            {{ $questions->links() }}
        </div>
        @endif
    </div>
</div>

<script>
    // Enhanced interactive features
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize dropdown behavior
    initializeDropdowns();

    // Add loading state to action buttons
    document.querySelectorAll('.dropdown-item').forEach(function(item) {
        if (!item.querySelector('form')) {
            item.addEventListener('click', function(e) {
                const icon = this.querySelector('i');
                const span = this.querySelector('span');
                if (icon && span) {
                    icon.className = 'fas fa-spinner fa-spin';
                    span.textContent = 'Loading...';
                }
            });
        }
    });

    // Enhanced delete confirmation
    document.querySelectorAll('form[method="POST"]').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            const button = this.querySelector('button[type="submit"]');
            if (button && button.classList.contains('delete-item')) {
                e.preventDefault();

                // Custom confirmation dialog
                const confirmed = showDeleteConfirmation();
                confirmed.then(result => {
                    if (result) {
                        const icon = button.querySelector('i');
                        const span = button.querySelector('span');
                        if (icon && span) {
                            icon.className = 'fas fa-spinner fa-spin text-danger';
                            span.textContent = 'Deleting...';
                        }
                        button.disabled = true;
                        form.submit();
                    }
                });
            }
        });
    });

    // Add smooth animations
    animateElements();
    });
</script>

@endsection
