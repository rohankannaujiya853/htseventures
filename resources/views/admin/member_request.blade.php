@extends('master.layout')

@section('content')
    <div class="container px-0 py-4" id="main-content">
        {{-- 🎨 Modern Header Section --}}
        <div class="row mb-4">
            <div class="col-12 col-lg-12">
                <div
                    class="card border-0 shadow-lg bg-gradient-primary text-white overflow-hidden position-relative theme-card">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="icon-shape bg-secondary bg-opacity-20 rounded-circle p-3 me-3">
                                        <i data-feather="credit-card" class="text-white" width="24" height="24"></i>
                                    </div>
                                    <div>
                                        <h2 class="mb-0 fw-bold">Manage Requests</h2>
                                        <p class="mb-0 opacity-75">Manage member withdrawal requests</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <span class="badge bg-white text-primary px-3 py-2 rounded-pill fs-6">
                                    <i data-feather="calendar" width="16" height="16" class="me-1"></i>
                                    {{ now()->format('M d, Y') }}
                                </span>
                            </div>
                        </div>
                    </div>
                    {{-- Decorative Elements --}}
                    <div class="position-absolute top-0 end-0 opacity-10">
                    </div>
                </div>
            </div>
        </div>

        {{-- 📊 Statistics Cards --}}
        <div class="row mb-4 g-3">
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 text-white bg-gradient-info theme-stat-card">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="mt-4">
                                <h3 class="mb-0 fw-bold" style="color: white; font-size: 1.8rem;">{{ $requests->count() }}
                                </h3>
                                <h6 class="text-white mb-1">Total Requests</h6>
                            </div>
                            <div class="icon-shape bg-white bg-opacity-20 rounded-circle p-2">
                                <i data-feather="list" width="24" height="24" class="text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 bg-gradient-warning text-white theme-stat-card">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="mt-4">
                                <h3 class="mb-0 fw-bold" style="color: white; font-size: 1.8rem;">
                                    {{ $requests->where('status', 'pending')->count() }}</h3>
                                <h6 class="text-white mb-1">Pending</h6>
                            </div>
                            <div class="icon-shape bg-white bg-opacity-20 rounded-circle p-2">
                                <i data-feather="clock" width="24" height="24" class="text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 bg-gradient-success text-white theme-stat-card">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="mt-4">
                                <h3 class="mb-0 fw-bold" style="color: white; font-size: 1.8rem;">
                                    {{ $requests->where('status', 'approved')->count() }}</h3>
                                <h6 class="text-white mb-1">Approved</h6>
                            </div>
                            <div class="icon-shape bg-white bg-opacity-20 rounded-circle p-2">
                                <i data-feather="check-circle" width="24" height="24" class="text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 bg-gradient-danger text-white theme-stat-card">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="mt-4">
                                <h3 class="mb-0 fw-bold" style="color: white; font-size: 1.8rem;">
                                    {{ $requests->where('status', 'rejected')->count() }}</h3>
                                <h6 class="text-white mb-1">Rejected</h6>
                            </div>
                            <div class="icon-shape bg-white bg-opacity-20 rounded-circle p-2">
                                <i data-feather="x-circle" width="24" height="24" class="text-danger"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 🔔 Alert Messages --}}
        @if (session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-3 alert-dismissible fade show mb-4 theme-alert"
                role="alert">
                <div class="d-flex align-items-center">
                    <i data-feather="check-circle" class="text-success me-2" width="20" height="20"></i>
                    <div class="flex-grow-1">{{ session('success') }}</div>
                    <button type="button" class="btn-close theme-btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @elseif(session('info'))
            <div class="alert alert-info border-0 shadow-sm rounded-3 alert-dismissible fade show mb-4 theme-alert"
                role="alert">
                <div class="d-flex align-items-center">
                    <i data-feather="info" class="text-info me-2" width="20" height="20"></i>
                    <div class="flex-grow-1">{{ session('info') }}</div>
                    <button type="button" class="btn-close theme-btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        {{-- 📋 Main Content Card --}}
        <div class="card border-0 shadow-lg rounded-4 theme-main-card">
            <div class="card-header border-0 p-4 theme-card-header">
                <div class="d-flex align-items-center justify-content-between flex-wrap">
                    <div class="d-flex align-items-center">
                        <div class="icon-shape bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                            <i data-feather="users" class="text-primary" width="20" height="20"></i>
                        </div>
                        <div>
                            <h4 class="mb-0 fw-semibold " style="color:rgba(26, 26, 165, 0.851);">Payment Requests
                                Management</h4>
                            <small class="text-muted theme-text-muted">Review and process member withdrawal
                                requests</small>
                        </div>
                    </div>
                    {{-- 🌙 Theme Toggle Button --}}
                    <div class="theme-toggle-container data-feather">
                        <button id="themeToggle" class="btn btn-theme-toggle shadow-lg rounded-pill p-3"
                            title="Toggle Theme">
                            <i id="theme-icon" data-feather="sun" width="20" height="20"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                @if ($requests->count())
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 theme-table">
                            <thead class="theme-table-header">
                                <tr>
                                    <th class="border-0 px-4 py-3 fw-semibold theme-text-muted">#</th>
                                    <th class="border-0 px-4 py-3 fw-semibold theme-text-muted">Member Details</th>
                                    <th class="border-0 px-4 py-3 fw-semibold theme-text-muted">Request Amount</th>
                                    <th class="border-0 px-4 py-3  fw-semibold theme-text-muted">TDS</th>
                                    <th class="border-0 px-4 py-3  fw-semibold theme-text-muted">Admin Charge</th>
                                    <th class="border-0 px-4 py-3  fw-semibold theme-text-muted">Net Amount</th>
                                    <th class="border-0 px-4 py-3 fw-semibold theme-text-muted">Request Date</th>
                                    <th class="border-0 px-4 py-3 fw-semibold theme-text-muted">Status</th>
                                    <th class="border-0 px-4 py-3 fw-semibold theme-text-muted"
                                        style="padding: 0px 10px 0px 10px;">Bank Details</th>
                                    <th class="border-0 px-4 py-3 fw-semibold theme-text-muted text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($requests as $key => $req)
                                    @php
                                        $user = $req->fromUser;
                                        $kyc = $user->kyc ?? null;
                                    @endphp
                                    <tr class="border-bottom theme-table-row">
                                        <td class="px-4 py-3">
                                            <span
                                                class="badge theme-badge-light rounded-pill px-3 py-2">{{ $key + 1 }}</span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-circle bg-primary bg-opacity-10 rounded-circle me-3 d-flex align-items-center justify-content-center"
                                                    style="width: 40px; height: 40px;">
                                                    <span
                                                        class="text-primary fw-bold">{{ substr($user->name, 0, 1) }}</span>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0 fw-semibold theme-text">{{ $user->name }}</h6>
                                                    <small class="theme-text-muted">ID: {{ $user->memberId }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <i class="text-success me-1" width="16" height="16"></i>
                                                <span
                                                    class="fw-bold text-danger">₹{{ number_format($req->amount, 2) }}</span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <i class="text-success me-1" width="16" height="16"></i>
                                                <span
                                                    class="text-warning">₹{{ number_format($req->admin_charge, 2) }}</span>

                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <i class="text-success me-1" width="16" height="16"></i>
                                                <span class="text-danger">₹{{ number_format($req->tds, 2) }}</span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">

                                            <div class="d-flex flex-column">
                                                <div>
                                                    <small class="text-muted">Net:</small>
                                                    <span
                                                        class="fw-bold text-success">₹{{ number_format($req->net_amount, 2) }}</span>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="px-4 py-3">
                                            <div>
                                                <span
                                                    class="fw-medium theme-text">{{ $req->created_at->format('d M Y') }}</span><br>
                                                <small
                                                    class="theme-text-muted">{{ $req->created_at->format('h:i A') }}</small>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            @if ($req->status === 'pending')
                                                <span
                                                    class="badge bg-warning bg-opacity-10 text-warning border border-warning rounded-pill px-3 py-2">
                                                    <i data-feather="clock" width="14" height="14"
                                                        class="me-1"></i>
                                                    Pending
                                                </span>
                                            @elseif($req->status === 'approved')
                                                <span
                                                    class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3 py-2">
                                                    <i data-feather="check-circle" width="14" height="14"
                                                        class="me-1"></i>
                                                    Approved
                                                </span>
                                            @elseif($req->status === 'rejected')
                                                <span
                                                    class="badge bg-danger bg-opacity-10 text-danger border border-danger rounded-pill px-3 py-2">
                                                    <i data-feather="x-circle" width="14" height="14"
                                                        class="me-1"></i>
                                                    Rejected
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            <button class="btn theme-btn-outline-secondary btn-sm rounded-pill"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#bankDetails{{ $req->id }}">
                                                {{--  <i data-feather="eye" width="14" height="14" class="me-1"></i>  --}}
                                                View
                                            </button>
                                            <div class="collapse mt-2" id="bankDetails{{ $req->id }}">
                                                <div class="card card-body theme-details-card border-0 shadow-sm rounded-3 p-3"
                                                    style="font-size: 0.85rem;">
                                                    <div class="row g-2">
                                                        <div class="col-12">
                                                            <div class="d-flex align-items-center mb-1">
                                                                <i data-feather="phone" width="12" height="12"
                                                                    class="theme-text-muted me-1"></i>
                                                                <strong class="theme-text-muted">Phone:</strong>&nbsp;<span
                                                                    class="theme-text">{{ $user->phone ?? 'N/A' }}</span>
                                                            </div>
                                                            <div class="d-flex align-items-center mb-1">
                                                                <i data-feather="smartphone" width="12"
                                                                    height="12" class="theme-text-muted me-1"></i>
                                                                <strong class="theme-text-muted">UPI:</strong>&nbsp;<span
                                                                    class="theme-text">{{ $user->upi ?? 'N/A' }}</span>
                                                            </div>
                                                            <div class="d-flex align-items-center mb-1">
                                                                <i data-feather="credit-card" width="12"
                                                                    height="12" class="theme-text-muted me-1"></i>
                                                                <strong
                                                                    class="theme-text-muted">Account:</strong>&nbsp;<span
                                                                    class="theme-text">{{ optional($kyc)->account_number ?? 'N/A' }}</span>
                                                            </div>
                                                            <div class="d-flex align-items-center mb-1">
                                                                <i data-feather="hash" width="12" height="12"
                                                                    class="theme-text-muted me-1"></i>
                                                                <strong class="theme-text-muted">IFSC:</strong>&nbsp;<span
                                                                    class="theme-text">{{ optional($kyc)->ifsc_code ?? 'N/A' }}</span>
                                                            </div>
                                                            <div class="d-flex align-items-center mb-1">
                                                                <i data-feather="home" width="12" height="12"
                                                                    class="theme-text-muted me-1"></i>
                                                                <strong class="theme-text-muted">Bank:</strong>&nbsp;<span
                                                                    class="theme-text">{{ optional($kyc)->bank_name ?? 'N/A' }}</span>
                                                            </div>
                                                            <div class="d-flex align-items-center mb-1">
                                                                <i data-feather="user" width="12" height="12"
                                                                    class="theme-text-muted me-1"></i>
                                                                <strong
                                                                    class="theme-text-muted">Aadhaar:</strong>&nbsp;<span
                                                                    class="theme-text">{{ optional($kyc)->aadhaar_number ?? 'N/A' }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                    </div>
                    </td>
                    <td class="px-4 py-3 text-center">
                        @if ($req->status === 'pending')
                            <div class="btn-group" role="group">
                                <form method="POST" action="{{ route('admin.payment.requests.approve', $req->id) }}"
                                    class="d-inline">
                                    @csrf
                                    <button class="btn btn-success btn-sm rounded-start-pill" type="submit"
                                        data-bs-toggle="tooltip" title="Approve Request"
                                        onclick="return confirm('Are you sure you want to approve this payment request?')">
                                        <i data-feather="check" width="16" height="16"></i>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.payment.reject', $req->id) }}"
                                    class="d-inline">
                                    @csrf
                                    <button class="btn btn-danger btn-sm rounded-end-pill" type="submit"
                                        data-bs-toggle="tooltip" title="Reject Request"
                                        onclick="return confirm('Are you sure you want to reject this payment request?')">
                                        <i data-feather="x" width="16" height="16"></i>
                                    </button>
                                </form>
                            </div>
                        @elseif($req->status === 'approved')
                            <div class="d-flex align-items-center justify-content-center text-success">
                                <i data-feather="check-circle" width="16" height="16" class="me-1"></i>
                                <small class="fw-medium">Approved</small>
                            </div>
                        @elseif($req->status === 'rejected')
                            <div class="d-flex align-items-center justify-content-center text-danger">
                                <i data-feather="x-circle" width="16" height="16" class="me-1"></i>
                                <small class="fw-medium">Rejected</small>
                            </div>
                        @endif
                    </td>
                    </tr>
                @endforeach
                </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <div class="empty-state">
                    <div class="icon-shape bg-primary bg-opacity-10 rounded-circle mx-auto mb-4"
                        style="width: 80px; height: 80px;">
                        <i data-feather="inbox" class="text-primary" width="40" height="40"></i>
                    </div>
                    <h5 class="theme-text-muted mb-2">No Payment Requests Found</h5>
                    <p class="theme-text-muted mb-0">There are currently no payment requests to display.</p>
                </div>
            </div>
            @endif
        </div>
    </div>
    </div>
@endsection
{{-- Enhanced Custom Styles with Dark Theme --}}
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --info-gradient: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
        --warning-gradient: linear-gradient(135deg, #fdcb6e 0%, #e17055 100%);
        --success-gradient: linear-gradient(135deg, #00b894 0%, #00a085 100%);
        --danger-gradient: linear-gradient(135deg, #fd79a8 0%, #e84393 100%);

        /* Light Theme Variables */
        --bg-color: #ffffff;
        --text-color: #212529;
        --text-muted: #6c757d;
        --card-bg: #ffffff;
        --table-bg: #ffffff;
        --table-hover: #f8f9fa;
        --border-color: #dee2e6;
        --shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        --shadow-lg: 0 1rem 3rem rgba(0, 0, 0, 0.175);
    }

    [data-theme="dark"] {
        /* Dark Theme Variables */
        --bg-color: #1a1d23;
        --text-color: #ffffff;
        --text-muted: #adb5bd;
        --card-bg: #2d3748;
        --table-bg: #2d3748;
        --table-hover: #374151;
        --border-color: #4a5568;
        --shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.3);
        --shadow-lg: 0 1rem 3rem rgba(0, 0, 0, 0.4);
    }

    body {
        background-color: var(--bg-color);
        color: var(--text-color);
        transition: all 0.3s ease;
    }

    /* Theme Toggle Button */
    .theme-toggle-container {
        position: relative;
    }

    .btn-theme-toggle {
        background: rgba(248, 248, 43, 0.844);
        border: 2px solid rgba(206, 179, 5, 0.908);
        color: dark;
        transition: all 0.3s ease;
        animation: pulse 2s infinite;
    }

    .btn-theme-toggle:hover {
        background: rgba(4, 3, 3, 0.808);
        color: white;
        transform: scale(1.1);
    }

    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.4);
        }

        70% {
            box-shadow: 0 0 0 10px rgba(102, 126, 234, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(102, 126, 234, 0);
        }
    }

    /* Gradient Backgrounds */
    .bg-gradient-primary {
        background: var(--primary-gradient);
    }

    .bg-gradient-info {
        background: var(--info-gradient);
    }

    .bg-gradient-warning {
        background: var(--warning-gradient);
    }

    .bg-gradient-success {
        background: var(--success-gradient);
    }

    .bg-gradient-danger {
        background: var(--danger-gradient);
    }

    /* Theme-aware Components */
    .theme-main-card {
        background-color: var(--card-bg);
        border-color: var(--border-color);
        box-shadow: var(--shadow-lg);
        transition: all 0.3s ease;
    }

    .theme-card-header {
        background-color: var(--card-bg);
        border-bottom: 1px solid var(--border-color);
    }

    .theme-text {
        color: var(--text-color) !important;
    }

    .theme-text-muted {
        color: var(--text-muted) !important;
    }

    .theme-table {
        background-color: var(--table-bg);
        color: var(--text-color);
    }

    .theme-table-header {
        background-color: var(--table-hover);
        border-bottom: 1px solid var(--border-color);
    }

    .theme-table-row {
        border-bottom-color: var(--border-color) !important;
        transition: all 0.2s ease;
    }

    .theme-table-row:hover {
        background-color: var(--table-hover) !important;
        transform: scale(1.01);
        box-shadow: var(--shadow);
    }

    .theme-badge-light {
        background-color: var(--table-hover) !important;
        color: var(--text-color) !important;
        border: 1px solid var(--border-color);
    }

    .theme-details-card {
        background-color: var(--table-hover) !important;
        border-color: var(--border-color) !important;
    }

    .theme-btn-outline {
        border-color: var(--border-color);
        color: var(--text-color);
    }

    .theme-btn-outline:hover {
        background-color: var(--primary-gradient);
        border-color: transparent;
        color: white;
    }

    .theme-btn-primary {
        background: var(--primary-gradient);
        border-color: transparent;
    }

    .theme-btn-outline-secondary {
        border-color: var(--border-color);
        color: var(--text-muted);
        background-color: transparent;
    }

    .theme-btn-outline-secondary:hover {
        background-color: var(--text-muted);
        color: white;
        border-color: var(--text-muted);
    }

    .theme-alert {
        background-color: var(--card-bg);
        border-color: var(--border-color);
        color: var(--text-color);
    }

    .theme-btn-close {
        filter: var(--text-color)==#ffffff ? invert(1): invert(0);
    }

    [data-theme="dark"] .theme-btn-close {
        filter: invert(1);
    }

    /* Enhanced Animations */
    .icon-shape {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .card {
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }

    .btn {
        transition: all 0.2s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
    }

    .badge {
        transition: all 0.2s ease;
    }

    .avatar-circle {
        transition: all 0.2s ease;
    }

    .avatar-circle:hover {
        transform: scale(1.15);
    }

    .empty-state .icon-shape {
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0px);
        }

        50% {
            transform: translateY(-15px);
        }
    }

    .alert {
        border-left: 4px solid;
        animation: slideIn 0.5s ease-out;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .collapse {
        transition: all 0.3s ease;
    }

    /* Theme Transition Effects */
    * {
        transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .theme-toggle-container {
            {{--  position: relative;  --}} margin-bottom: 1rem;
        }

        .table-responsive {
            font-size: 0.875rem;
        }

        .btn-group {
            flex-direction: column;
        }

        .btn-group .btn {
            border-radius: 0.375rem !important;
            margin-bottom: 0.25rem;
        }

        .card:hover {
            transform: none;
        }
    }

    /* Custom Scrollbar for Dark Theme */
    [data-theme="dark"] ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    [data-theme="dark"] ::-webkit-scrollbar-track {
        background: var(--card-bg);
    }

    [data-theme="dark"] ::-webkit-scrollbar-thumb {
        background: var(--text-muted);
        border-radius: 4px;
    }

    [data-theme="dark"] ::-webkit-scrollbar-thumb:hover {
        background: var(--text-color);
    }

    /* Loading Animation */
    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }

    .loading-overlay.show {
        opacity: 1;
        visibility: visible;
    }

    .loading-spinner {
        width: 40px;
        height: 40px;
        border: 4px solid #f3f3f3;
        border-top: 4px solid #667eea;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }
</style>

{{-- Enhanced JavaScript with Theme Toggle --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('theme-icon');

        // Default theme
        const savedTheme = localStorage.getItem('theme') || 'light';

        function applyTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            themeIcon.setAttribute('data-feather', theme === 'dark' ? 'moon' : 'sun');
            // Replace icons after updating attribute
            feather.replace();
        }

        applyTheme(savedTheme); // Apply saved theme on load

        themeToggle.addEventListener('click', function() {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            localStorage.setItem('theme', newTheme);
            applyTheme(newTheme);
        });

        // Initial feather icon replace (if theme already applied)
        feather.replace();
    });
</script>
