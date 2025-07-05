@extends('master.layout')
@section('title', 'PIN Requests')

@section('content')
<div class="container mt-4" id="pinRequestContainer">

    {{-- 🔰 Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 text-center text-md-left">
        <h2 class="text-info m-0 mb-2 mb-md-0">📥 PIN Request List</h2>
        <a href="{{ route('admin.pin.history') }}" class="btn btn-warning btn-sm">
            📜 View History
        </a>
    </div>

    {{-- ✅ Session Message --}}
    @if(session('success'))
        <div class="alert alert-success text-center fade-message" id="successMessage">
            {{ session('success') }}
        </div>
    @endif

    {{-- 📋 Table --}}
    <div class="table-responsive rounded shadow-sm">
        <table class="table table-bordered table-hover text-center" id="pinRequestTable">
            <thead class="thead-dark">
                <tr>
                    <th>🆔 Member ID</th>
                    <th>👤 Name</th>
                    <th>🔢 Quantity</th>
                    <th>💸 Amount</th>
                    <th>🔁 Transaction ID</th>
                    <th>🖼 Screenshot</th>
                    <th>💬 Message</th>
                    <th>📌 Status</th>
                    <th>⚙️ Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $req)
                <tr class="table-row">
                    <td>{{ $req->member_id }}</td>
                    <td>{{ $req->name }}</td>
                    <td>{{ $req->quantity }}</td>
                    <td>₹{{ number_format($req->amount, 2) }}</td>
                    <td>{{ $req->transaction_id }}</td>
                    <td>
                        @if($req->screenshot)
                            <a href="{{ asset('public/screenshots/' . $req->screenshot) }}" target="_blank">
                                <img src="{{ asset('public/screenshots/' . $req->screenshot) }}" width="50" height="50" class="img-thumbnail">
                            </a>
                        @else
                            <span class="text-muted">No Image</span>
                        @endif
                    </td>


                  

                    <td>{{ $req->message }}</td>
                    <td>
                        <span class="badge badge-{{ $req->status == 'pending' ? 'warning' : ($req->status == 'sent' ? 'success' : 'danger') }}">
                            {{ ucfirst($req->status) }}
                        </span>
                    </td>
                    <td>
                        @if($req->status == 'pending')
                            <a href="{{ route('e-pin', ['member_id' => $req->member_id, 'name' => $req->name, 'quantity' => $req->quantity]) }}"
                               class="btn btn-success btn-sm mb-2 w-100">
                                ✅Generate
                            </a>

                            <form action="{{ route('admin.pin.request.reject', $req->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm w-100"
                                        onclick="return confirm('Reject this request?')">
                                    ❌ Reject
                                </button>
                            </form>
                        @else
                            <a href="{{ route('pin.transaction.index', $req->id) }}" class="btn btn-info btn-sm w-100">
                                🔍 View
                            </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted">🚫 No pending requests found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

{{-- ✅ Scripts --}}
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

{{-- ✅ Styles --}}
@push('styles')
<style>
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
        h2 {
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
</style>
@endpush
