@extends('master.layout')
@section('title', 'View Pin')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
<!-- ✅ Styling -->
<style>
    .modern-alert {
        display: flex;
        align-items: center;
        padding: 15px 20px;
        border-radius: 12px;
        font-family: Arial, sans-serif;
        font-size: 14px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        animation: slideDown 0.5s ease;
        position: relative;
    }

    .modern-alert .alert-icon {
        font-size: 22px;
        margin-right: 12px;
    }

    .modern-alert .alert-content h5 {
        margin: 0;
        font-size: 16px;
        font-weight: bold;
    }

    .modern-alert .alert-content p {
        margin: 2px 0 0;
        font-size: 14px;
    }

    /* Success Style */
    .success-alert {
        background: #e8fdf4;
        border-left: 6px solid #28a745;
        color: #155724;
    }

    .success-alert .alert-icon {
        color: #28a745;
    }

    /* Error Style */
    .error-alert {
        background: #fde8e8;
        border-left: 6px solid #dc3545;
        color: #721c24;
    }

    .error-alert .alert-icon {
        color: #dc3545;
    }

    /* Animation */
    @keyframes slideDown {
        from { transform: translateY(-20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    @keyframes fadeOut {
        from { opacity: 1; }
        to { opacity: 0; }
    }
</style>

<div class="container px-0 py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="header-card">
                <div class="header-content">
                   <div class="d-flex align-items-center">
                        <div class="header-icon me-3">
                            <i class="bi bi-journal-text fs-2"></i>
                        </div>
                        <div>
                            <h1 class="header-title mb-0">Exam Set Requests</h1>
                            <p class="header-subtitle mb-0">Manage and view all student exam requests</p>
                        </div>
                    </div>

                </div>
            <div class="header-stats">
                @php
                    // पहले सिर्फ approved requests की quantity sum करें
                    $totalSets = $requests->where('status', 'approved')->sum('quantity');
                @endphp
                <h2 class="stat-number">{{ auth()->user()->quantity }}</h2>
                <span class="stat-label">Total Sets</span>
            </div>
            </div>
        </div>
    </div>
        <!-- Success Alert -->
        @if(session('success'))
            <div class="row mb-3">
                <div class="col-12">
                    <div class="modern-alert success-alert" id="alert-box">
                        <div class="alert-icon"><i class="bi bi-check-circle-fill"></i></div>
                        <div class="alert-content">
                            <h5>Success!</h5>
                            <p>{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Error Alert -->
        @if(session('error'))
            <div class="row mb-3">
                <div class="col-12">
                    <div class="modern-alert error-alert" id="alert-box">
                        <div class="alert-icon"><i class="bi bi-x-circle-fill"></i></div>
                        <div class="alert-content">
                            <h5>Error!</h5>
                            <p>{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif


    <!-- Table Card -->
    <div class="row">
        <div class="col-12">
            <div class="table-card">
                <!-- Mobile Cards -->
                <div class="mobile-cards d-lg-none">
                    @php $setCounter = 1; @endphp
                    @forelse($requests as $req)
                        @for($i = 1; $i <= $req->quantity; $i++)
                            <div class="mobile-card">
                                <div class="mobile-card-header">
                                    <div>
                                        <span class="student-id">{{ $req->member_id }}</span>
                                        <h5 class="student-name">{{ $req->name }}</h5>
                                        <small class="set-info">Set {{ $i }} of {{ $req->quantity }}</small>
                                    </div>
                                    <div class="request-number">#{{ $setCounter++ }}</div>
                                </div>
                                <div class="mobile-card-body">
                                    <p><strong>Set Number:</strong> <span class="set-number-badge">{{ $i }}</span></p>
                                    <p><strong>Amount:</strong> ₹{{ number_format($req->amount / $req->quantity, 2) }}</p>
                                    <p><strong>Txn ID:</strong> {{ $req->transaction_id }}</p>
                                    <p><strong>Status:</strong> <span class="status-badge unused">Unused</span></p>
                                    <p><strong>Date:</strong> {{ $req->created_at->format('d-M-Y h:i A') }}</p>
                                    @if($req->message)
                                        <p><strong>Message:</strong> {{ $req->message }}</p>
                                    @endif
                                    @if($req->screenshot)
                                        <a href="{{ asset('storage/'.$req->screenshot) }}" target="_blank">
                                            <img src="{{ asset('storage/'.$req->screenshot) }}" alt="screenshot" class="mobile-screenshot">
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endfor
                    @empty
                        <div class="empty-state">
                            <i class="bi bi-inbox bg-warning "></i>
                            <h4>No Requests Found</h4>
                        </div>
                    @endforelse
                </div>

                <!-- Desktop Table -->
                <div class="table-responsive d-none d-lg-block">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student ID</th>
                                <th>Name</th>
                                <th>Set</th>
                                <th>Amount</th>
                                <th>Txn ID</th>
                                <th>Screenshot</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                      <tbody>
                            @php
                                $setCounter = 1;
                            @endphp
                            @forelse($requests as $req)
                                <tr>
                                    <td>{{ $setCounter++ }}</td>
                                    <td><span class="student-id-badge">{{ $req->member_id }}</span></td>
                                    <td>{{ $req->name }}</td>
                                    <td><span class="set-number-badge">{{ $req->quantity }}</span></td>
                                    <td>₹{{ number_format($req->amount, 2) }}</td>
                                    <td>{{ $req->transaction_id }}</td>
                                    <td>
                                        @if($req->screenshot)
                                            <a href="{{ asset('storage/'.$req->screenshot) }}" target="_blank">
                                                <img src="{{ asset('storage/'.$req->screenshot) }}" alt="screenshot" class="screenshot-thumb">
                                            </a>
                                        @else
                                            <small class="text-muted">No Img</small>
                                        @endif
                                    </td>
                                    <td>{{ $req->message ?? '-' }}</td>
                                    <td>
                                        @if($req->status === 'approved')
                                            <span class="status-badge bg-success text-white">Approved</span>
                                        @elseif($req->status === 'rejected')
                                            <span class="status-badge bg-danger text-white">Rejected</span>
                                        @else
                                            <span class="status-badge unused">Pending</span>
                                        @endif
                                    </td>
                                    <td>{{ $req->created_at->format('d-M-Y h:i A') }}</td>
                                    <td>
                                        <x-view-button :title="'Set request '.$req->id" :link="$req->screenshot ? asset('storage/'.$req->screenshot) : null" link-label="Open screenshot" :fields="[
                                            'Name' => $req->name,
                                            'Member ID' => $req->member_id,
                                            'Sets' => $req->quantity,
                                            'Amount' => '₹'.number_format($req->amount, 2),
                                            'Transaction ID' => $req->transaction_id,
                                            'Message' => $req->message,
                                            'Status' => ucfirst((string) $req->status),
                                            'Date' => $req->created_at->format('d M Y, h:i A'),
                                        ]" />
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center">
                                        <div class="d-flex flex-column justify-content-center align-items-center py-5">
                                            <!-- Icon -->
                                            <i class="bi bi-inbox text-secondary" style="font-size: 3rem;"></i>
                                            <!-- Title -->
                                            <h5 class="mt-3 text-muted fw-bold">No Requests Found</h5>
                                            <!-- Subtitle -->
                                            <p class="text-muted mb-0">Exam set requests will appear here once available.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Custom Styles -->
<style>
body{background:#fafafa;font-family:'Inter',sans-serif}
.header-card{background:linear-gradient(135deg,#ffd966,#b29747);border-radius:15px;padding:1.5rem;display:flex;justify-content:space-between;align-items:center;color:#fff;box-shadow:0 4px 10px rgba(0,0,0,.1)}
.header-icon{width:60px;height:60px;border-radius:50%;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:1.5rem}
.header-title{margin:0;font-size:1.8rem;font-weight:700}
.stat-number{font-size:2rem;font-weight:800}
.modern-alert{background:#d4edda;border-radius:12px;padding:1rem;display:flex;align-items:center;gap:1rem}
.table-card{background:#fff;border-radius:15px;box-shadow:0 4px 8px rgba(0,0,0,.05);overflow:hidden}
.table-card-header{background:#ffd966;padding:1rem 1.5rem;display:flex;justify-content:space-between;align-items:center}
.btn-modern{background:#8e7838;color:#fff;border:none;border-radius:8px;padding:0.4rem 0.8rem;cursor:pointer}
.btn-modern:hover{background:#665628}
.modern-table{width:100%;border-collapse:collapse}
.modern-table th{background:#b29747;color:#fff;padding:0.8rem;font-size:0.85rem;text-transform:uppercase}
.modern-table td{padding:0.8rem;border-bottom:1px solid #eee}
.screenshot-thumb{width:50px;height:50px;border-radius:6px;object-fit:cover}
.student-id-badge{background:#8e7838;color:#fff;padding:0.2rem 0.6rem;border-radius:10px;font-size:0.8rem}
.set-number-badge{background:#17a2b8;color:#fff;padding:0.2rem 0.5rem;border-radius:8px;font-size:0.8rem}
.status-badge{padding:0.3rem 0.6rem;border-radius:10px;font-size:0.8rem;font-weight:600}
.status-badge.unused{background:#ffeaa7;color:#2d3436}
.action-buttons{display:flex;gap:0.3rem}
.action-btn{border:none;background:none;cursor:pointer;font-size:1rem}
.mobile-card{background:#fff;border-radius:10px;box-shadow:0 2px 6px rgba(0,0,0,.1)}
.mobile-card-header{background:#ffd966;color:#fff;padding:0.8rem;border-radius:10px 10px 0 0;display:flex;justify-content:space-between}
.mobile-card-body{padding:0.8rem;font-size:0.9rem}
.mobile-screenshot{width:100%;border-radius:10px;margin-top:0.5rem}
.summary-card{background:#fff;border-radius:10px;padding:1rem;text-align:center;box-shadow:0 2px 6px rgba(0,0,0,.1)}
</style>
<!-- ✅ Auto Hide after 5 seconds -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const alertBox = document.getElementById("alert-box");
        if(alertBox){
            setTimeout(() => {
                alertBox.style.animation = "fadeOut 1s forwards";
                setTimeout(() => alertBox.remove(), 1000); // Remove after fade
            }, 5000); // 5 sec
        }
    });
</script>
@endsection

