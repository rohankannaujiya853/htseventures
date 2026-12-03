@extends('master.layout')
@section('title', 'PIN Requests')

@section('content')
<div class="container p-0 mt-5" id="pinRequestContainer">
    <!-- 🔰 Header -->
    <center>
            <div class="p-2 mb-4" style="background-color: #d1e8faeb;">
                <h3 class=" fw-bold mb-3 mb-md-0" style="color:#1d5d8de0; fonr-weight:bold; font-size: 1.8rem;">📥 Exam Set Requests List </h3>
            </div>
    </center>

    <div class="row mb-4">
        <div class="col-6  d-flex justify-content-start">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-primary    btn-sm rounded-pill px-3 fw-bold p-1" >
            <i class="bi bi-arrow-left"></i> &nbsp;<span style="font-size:1.1rem;">Back</span>
        </a>
        </div>
        <div class="col-6  d-flex justify-content-end ">
            <a href="{{ route('admin.pin.history') }}" class="btn btn-success btn-sm rounded-pill px-3 fw-bold p-1" >
            <i class="bi bi-clock-history"></i> &nbsp;<span style="font-size:1.1rem;">History</span>
        </a>
        </div>

    </div>

    <!-- ✅ Session Message -->
    @if(session('success'))
        <div class="alert alert-success text-center fade-message" id="successMessage">
            {{ session('success') }}
        </div>
    @endif

    <!-- 📋 Table -->
    <div class="card-body p-0 shadow-sm rounded">
        @if($requests->count())
            <div class="table-responsive">
                <table class="table align-middle mb-0 table-border theme-table text-center" style="color: #111; background-color: #f0f8fed5;">
                    <thead class="theme-table-header" style="background-color: #d1e8faeb; color:#154c76;">
                        <tr>
                            <th class="px-3 py-3 theme-text-muted">No.</th>
                            <th class="px-3 py-3 theme-text-muted">👤 Member</th>
                            <th class="px-3 py-3 theme-text-muted"> Quantity</th>
                            <th class="px-3 py-3 theme-text-muted"> Amount</th>
                            <th class="px-3 py-3 theme-text-muted"> TransferID</th>
                            <th class="px-3 py-3 theme-text-muted">Screenshot</th>
                            <th class="px-3 py-3 theme-text-muted">💬 Message</th>
                            <th class="px-3 py-3 theme-text-muted">📌 Status</th>
                            <th class="px-3 py-3 theme-text-muted">⚙️ Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $req)
                            <tr class="border-bottom theme-table-row text-center table-row">
                                <td class="px-3 py-3">
                                    <span class="badge theme-badge-light rounded-pill px-3 py-2"  style="color: #111; font-size: 1.1rem;">{{ $req->id}}.</span>
                                </td>
                                <td class="px-3 py-3 text-start">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle bg-primary bg-opacity-10 rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <span class="text-primary fw-bold">{{ substr($req->name, 0, 1) }}</span>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-semibold theme-text">{{ $req->name }}</h6>
                                            <small class="theme-text-muted">ID: {{ $req->memberId }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-3">{{ $req->quantity }}</td>
                                <td class="px-3 py-3">₹{{ number_format($req->amount, 2) }}</td>
                                <td class="px-3 py-3">{{ $req->transaction_id }}</td>
                                <td class="px-3 py-3">
                                    @if($req->screenshot)
                                        <a href="{{ asset('public/screenshots/' . $req->screenshot) }}" target="_blank">
                                            <img src="{{ asset('public/screenshots/' . $req->screenshot) }}" width="50" height="50" class="img-thumbnail">
                                        </a>
                                    @else
                                        <span class="theme-text-muted">No Image</span>
                                    @endif
                                </td>
                                <td class="px-3 py-3">{{ $req->message }}</td>
                                <td class="px-3 py-3">
                                    <span class="badge bg-{{ $req->status == 'pending' ? 'warning' : ($req->status == 'approved' ? 'success' : 'danger') }} bg-opacity-10 text-{{ $req->status == 'pending' ? 'warning' : ($req->status == 'approved' ? 'success' : 'danger') }} border border-{{ $req->status == 'pending' ? 'warning' : ($req->status == 'approved' ? 'success' : 'danger') }} rounded-pill px-3 py-2">
                                        {{ ucfirst($req->status) }}
                                    </span>
                                </td>
                                <td class="px-3 py-3">
                                    <x-view-button class="mb-2" :title="'Set request '.$req->id" :link="$req->screenshot ? asset('public/screenshots/'.$req->screenshot) : null" link-label="Open screenshot" :fields="[
                                        'Name' => $req->name,
                                        'Member ID' => $req->memberId ?? $req->member_id,
                                        'Quantity' => $req->quantity,
                                        'Amount' => '₹'.number_format($req->amount, 2),
                                        'Transfer ID' => $req->transaction_id,
                                        'Message' => $req->message,
                                        'Status' => ucfirst((string) $req->status),
                                        'Date' => optional($req->created_at)->format('d M Y, h:i A'),
                                    ]" />
                                    @if($req->status == 'pending')
                                     <form action="{{ route('admin.pin.request.accept', $req->id) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="btn btn-outline-success btn-sm rounded-pill px-3 mb-2 w-100"
                                            onclick="return confirm('Are you sure you want to accept this request?');">
                                            Accept
                                        </button>
                                    </form>

                                        <form action="{{ route('admin.pin.request.reject', $req->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3 w-100"
                                                    onclick="return confirm('Are you sure you want to Reject this request?')">
                                                Reject
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('pin.transaction.index', $req->id) }}"
                                           class="btn btn-outline-info btn-sm rounded-pill px-3 w-100">
                                             View
                                        </a>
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
                    <div class="icon-shape bg-primary bg-opacity-10 rounded-circle mx-auto mb-4" style="width: 80px; height: 80px;">
                        <i data-feather="inbox" class="text-primary" width="40" height="40"></i>
                    </div>
                    <h5 class="theme-text-muted mb-2">No Requests Found</h5>
                    <p class="theme-text-muted mb-0">Currently there are no PIN requests.</p>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        gsap.from("#pinRequestContainer", {
            duration: 1,
            y: 40,
            opacity: 0,
            ease: "power2.out"
        });

        gsap.from(".table-row", {
            opacity: 0,
            y: 20,
            duration: 0.6,
            stagger: 0.1,
            ease: "power2.out"
        });

        setTimeout(() => {
            let msg = document.getElementById('successMessage');
            if (msg) {
                msg.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                msg.style.opacity = '0';
                msg.style.transform = 'translateY(-20px)';
                setTimeout(() => msg.remove(), 500);
            }
        }, 3000);
    });
</script>
@endpush

@push('styles')
<style>
    .theme-text-muted {
        color: #6c757d !important;
    }

    .theme-text {
        color: #212529;
    }

    .theme-table-header {
        background-color: #f8f9fa;
    }

    .theme-table-row:hover {
        background-color: #f1f1f1;
    }

    .avatar-circle {
        font-size: 1rem;
        font-weight: bold;
    }

    .badge {
        font-size: 0.75rem;
    }

    .alert {
        font-size: 0.95rem;
    }

    .btn-primary {
        background-color: #0d6efd;
        border-color: #0d6efd;
    }

    table.table-hover tbody tr:hover {
        background-color: #f0f9ff;
        transform: scale(1.01);
        transition: all 0.2s ease-in-out;
    }

    .fade-message {
        transition: opacity 0.5s ease;
    }

    img.img-thumbnail {
        border-radius: 0.5rem;
        object-fit: cover;
    }

    @media (max-width: 576px) {
        h2, h3 {
            font-size: 1.3rem;
        }

        .btn-sm {
            font-size: 0.8rem;
            padding: 6px 10px;
        }

        table th, table td {
            font-size: 0.75rem;
            padding: 6px;
        }

        img.img-thumbnail {
            width: 40px;
            height: 40px;
        }
    }

    .empty-state {
        color: #6c757d;
    }
</style>
@endpush
