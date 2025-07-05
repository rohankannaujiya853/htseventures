{{--  @extends('master.layout')

@section('title', 'All Payments')

@section('content')
<div class="container py-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-primary mb-1">📋 All Referral Payments</h2>
        <p class="text-muted">Track and verify payment submissions made by users.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success text-center shadow-sm">{{ session('success') }}</div>
    @endif

    <div class="table-responsive shadow rounded-4 bg-white p-3">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-dark text-center">
                <tr>
                    <th>#</th>
                    <th>Member ID</th>
                    <th>Referral No.</th>
                    <th>UPI</th>
                    <th>Txn ID</th>
                    <th>Amount (₹)</th>
                    <th>Screenshot</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @forelse($payments as $index => $payment)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $payment->member_id }}</strong></td>
                        <td>{{ $payment->referral_number }}</td>
                        <td>{{ $payment->upi_number }}</td>
                        <td>{{ $payment->transaction_id }}</td>
                        <td class="text-success fw-bold">₹{{ number_format($payment->amount, 2) }}</td>
                        <td>
                            @if($payment->screenshot)
                                <a href="{{ asset('storage/' . $payment->screenshot) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $payment->screenshot) }}" class="rounded shadow-sm" width="60" height="60" style="object-fit: cover;">
                                </a>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td>{{ $payment->created_at->format('d M Y, h:i A') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-muted text-center py-4">No payments found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
      --}}

{{--

      @extends('master.layout')

@section('title', 'All Payments')

@section('content')
<div class="container py-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-primary mb-1">📋 All Referral Payments</h2>
        <p class="text-muted">Track, verify, and manage payments submitted by members.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success text-center shadow-sm">{{ session('success') }}</div>
    @endif

    <div class="table-responsive shadow rounded-4 bg-white p-3">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-dark text-center">
                <tr>
                    <th>#</th>
                    <th>Member ID</th>
                    <th>Referral No.</th>
                    <th>UPI</th>
                    <th>Txn ID</th>
                    <th>Amount (₹)</th>
                    <th>Screenshot</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @forelse($payments as $index => $payment)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $payment->member_id }}</strong></td>
                        <td>{{ $payment->referral_number }}</td>
                        <td>{{ $payment->upi_number }}</td>
                        <td>{{ $payment->transaction_id }}</td>
                        <td class="text-success fw-bold">₹{{ number_format($payment->amount, 2) }}</td>
                        <td>
                            @if($payment->screenshot)
                                <a href="{{ asset('storage/' . $payment->screenshot) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $payment->screenshot) }}" width="60" height="60" class="rounded shadow-sm" style="object-fit: cover;">
                                </a>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td>{{ $payment->created_at->format('d M Y, h:i A') }}</td>
                        <td>
                            <div class="btn-group">
                                <button class="btn btn-success btn-sm" onclick="approvePayment({{ $payment->id }})">
                                    <i class="fas fa-check-circle"></i>
                                </button>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">No payments found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- 🔁 Action Scripts -->
<script>
    function approvePayment(id) {
        if (confirm('Are you sure you want to approve this payment?')) {
            window.location.href = '/payment/approve/' + id;
        }
    }


</script>
@endsection  --}}

{{--

@extends('master.layout')

@section('title', 'All Payments')

@section('content')
<div class="container py-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-primary mb-1">📋 All Referral Payments</h2>
        <p class="text-muted">Track, verify, and manage payments submitted by members.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success text-center shadow-sm">{{ session('success') }}</div>
    @endif

    <div class="table-responsive shadow rounded-4 bg-white p-3">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-dark text-center">
                <tr>
                    <th>#</th>
                    <th>Member ID</th>
                    <th>Referral No.</th>
                    <th>UPI</th>
                    <th>Txn ID</th>
                    <th>Amount (₹)</th>
                    <th>Screenshot</th>
                    <th>Date</th>
                    @if(auth()->user()->role === 'admin')
                        <th>Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody class="text-center">
                @forelse($payments as $index => $payment)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $payment->member_id }}</strong></td>
                        <td>{{ $payment->referral_number }}</td>
                        <td>{{ $payment->upi_number }}</td>
                        <td>{{ $payment->transaction_id }}</td>
                        <td class="text-success fw-bold">₹{{ number_format($payment->amount, 2) }}</td>
                        <td>
                            @if($payment->screenshot)
                                <a href="{{ asset('storage/' . $payment->screenshot) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $payment->screenshot) }}" width="60" height="60" class="rounded shadow-sm" style="object-fit: cover;">
                                </a>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td>{{ $payment->created_at->format('d M Y, h:i A') }}</td>

                        @if(auth()->user()->role === 'admin')
                        <td>
                            <div class="btn-group">
                                <button class="btn btn-success btn-sm" onclick="approvePayment({{ $payment->id }})">
                                    <i class="fas fa-check-circle me-1"></i> Approve
                                </button>
                            </div>
                        </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->role === 'admin' ? '9' : '8' }}" class="text-center text-muted py-4">
                            No payments found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- 🔁 Action Script -->
<script>
    function approvePayment(id) {
        if (confirm('Are you sure you want to approve this payment?')) {
            window.location.href = '/payment/approve/' + id;
        }
    }
</script>
@endsection  --}}





{{--
@extends('master.layout')

@section('title', 'All Payments')

@section('content')
<div class="container py-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-primary mb-1">📋 All Referral Payments</h2>
        <p class="text-muted">Track, verify, and manage payments submitted by members.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success text-center shadow-sm">{{ session('success') }}</div>
    @endif

    <div class="table-responsive shadow rounded-4 bg-white p-3">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-dark text-center">
                <tr>
                    <th>#</th>
                    <th>Member ID</th>
                    <th>Referral No.</th>
                    <th>UPI</th>
                    <th>Txn ID</th>
                    <th>Amount (₹)</th>
                    <th>Screenshot</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @forelse($payments as $index => $payment)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $payment->member_id }}</strong></td>
                        <td>{{ $payment->referral_number }}</td>
                        <td>{{ $payment->upi_number }}</td>
                        <td>{{ $payment->transaction_id }}</td>
                        <td class="text-success fw-bold">₹{{ number_format($payment->amount, 2) }}</td>
                        <td>
                            @if($payment->screenshot)
                                <a href="{{ asset('storage/' . $payment->screenshot) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $payment->screenshot) }}" width="60" height="60" class="rounded shadow-sm" style="object-fit: cover;">
                                </a>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td>{{ $payment->created_at->format('d M Y, h:i A') }}</td>

                        {{--  <!-- ✅ Action Buttons -->
                        <td>
                            @if(auth()->user()->role === 'admin' || auth()->user()->memberId === $payment->referral_number)
                                @if($payment->status !== 'approved')
                                    <button class="btn btn-success btn-sm" onclick="approvePayment({{ $payment->id }})">
                                        <i class="fas fa-check-circle me-1"></i> Approve
                                    </button>
                                @else
                                    <span class="badge bg-success">Approved</span>
                                @endif
                            @else
                                <span class="text-muted">N/A</span>
                            @endif

                        <!-- ✅ Action Buttons -->
                        <td>
                            @php
                                $currentUser = auth()->user();
                                $isAdmin = $currentUser->role === 'admin';
                                $isReferral = $currentUser->memberId === $payment->referral_number;
                            @endphp

                            @if(($isAdmin || $isReferral) && $currentUser->memberId !== $payment->member_id)
                                @if($payment->status !== 'approved')
                                    <button class="btn btn-success btn-sm" onclick="approvePayment({{ $payment->id }})">
                                        <i class="fas fa-check-circle me-1"></i> Approve
                                    </button>
                                @else
                                    <span class="badge bg-success">Approved</span>
                                @endif
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            No payments found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- 🔁 Action Script -->
<script>
    function approvePayment(id) {
        if (confirm('Are you sure you want to approve this payment?')) {
            window.location.href = '/payment/approve/' + id;
        }
    }
</script>
@endsection  --}}







{{--  @extends('master.layout')

@section('title', 'Received Payments')

@section('content')
@php
    $user = auth()->user();
    $isAdmin = $user->role === 'admin';
@endphp

@if($isAdmin || $user->memberId)
<div class="container-fluid px-3 px-md-4 py-4">
    <div class="row justify-content-center">
        <div class="col-lg-12 col-md-11 col-sm-12">

            <div class="text-center mb-4">
                <h2 class="fw-bold text-success mb-2">📥 Payments Received via Referral</h2>
                <p class="text-muted">Only visible to Admin and Referral users</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success text-center shadow-sm">{{ session('success') }}</div>
            @endif

            <div class="table-responsive bg-white shadow rounded-4 p-3">
                <table class="table table-bordered table-hover table-striped align-middle mb-0 text-sm">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>#</th>
                            <th>Member ID</th>
                            <th>Referral No.</th>
                            <th>UPI</th>
                            <th>Txn ID</th>
                            <th>Amount (₹)</th>
                            <th>Screenshot</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        @forelse($payments as $index => $payment)
                            @php
                                $isReferral = $user->memberId === $payment->referral_number;
                            @endphp

                            @if($isAdmin || $isReferral)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $payment->member_id }}</strong></td>
                                <td>{{ $payment->referral_number }}</td>
                                <td>{{ $payment->upi_number }}</td>
                                <td>{{ $payment->transaction_id }}</td>
                                <td class="text-success fw-bold">₹{{ number_format($payment->amount, 2) }}</td>
                                <td>
                                    @if($payment->screenshot)
                                        <a href="{{ asset('storage/' . $payment->screenshot) }}" target="_blank">
                                            <img src="{{ asset('storage/' . $payment->screenshot) }}" width="60" height="60" class="rounded shadow-sm" style="object-fit: cover;">
                                        </a>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @if(($isAdmin || $isReferral) && $user->memberId !== $payment->member_id)
                                        @if($payment->status !== 'approved')
                                          <button class="btn btn-sm btn-success d-inline-flex align-items-center gap-1" onclick="approvePayment({{ $payment->id }})">
                                                <i class="fas fa-check-circle"></i> <span>Approve</span>
                                            </button>

                                        @else
                                            <span class="badge bg-success">Approved</span>
                                        @endif
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>{{ $payment->created_at->format('d M Y, h:i A') }}</td>
                            </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    No received payments found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<!-- ✅ Approve Script -->
<script>
    function approvePayment(id) {
        if (confirm('Are you sure you want to approve this payment?')) {
            window.location.href = '/payment/approve/' + id;
        }
    }
</script>
@else
    <!-- ❌ Unauthorized Member -->
    <div class="container py-5 text-center">
        <h4 class="text-danger fw-semibold">⛔ You are not authorized to view this page.</h4>
    </div>
@endif
@endsection  --}}



@extends('master.layout')
@section('title', 'Received Payments')

@section('content')
@php
    $user = auth()->user();
    $isAdmin = $user->role === 'admin';
@endphp

@if($isAdmin || $user->memberId)
<div class="container-fluid py-4">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-success">📥 Referral Payments Received</h2>
        <p class="text-muted">Only Admin & Referral Users can view</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    <div class="table-responsive bg-white shadow-sm rounded-4 p-3">
        <table class="table table-bordered text-center align-middle text-sm mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Member ID</th>
                    <th>Referral No.</th>
                    <th>UPI</th>
                    <th>Txn ID</th>
                    <th>Amount (₹)</th>
                    <th>Screenshot</th>
                    <th>Action</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $index => $payment)
                    @php $canView = $isAdmin || $user->memberId === $payment->referral_number; @endphp
                    @if($canView)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $payment->member_id }}</strong></td>
                        <td>{{ $payment->referral_number }}</td>
                        <td>{{ $payment->upi_number }}</td>
                        <td>{{ $payment->transaction_id }}</td>
                        <td class="fw-bold text-success">₹{{ number_format($payment->amount, 2) }}</td>
                        <td>
                            @if($payment->screenshot)
                                <a href="{{ asset('storage/' . $payment->screenshot) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $payment->screenshot) }}" width="60" height="60" class="rounded shadow-sm" style="object-fit: cover;">
                                </a>
                            @else <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td>
                            @if($payment->status !== 'approved' && $user->memberId !== $payment->member_id)
                              <button class="btn btn-sm btn-success d-flex align-items-center gap-1" onclick="approvePayment({{ $payment->id }})">
                                    <i class="fas fa-check-circle"></i>
                                    <span class="text-white">Approve</span>
                                </button>

                            @else
                                <span class="badge bg-success">{{ $payment->status === 'approved' ? 'Approved' : 'N/A' }}</span>
                            @endif
                        </td>
                        <td>{{ $payment->created_at->format('d M Y, h:i A') }}</td>
                    </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="9" class="text-muted py-4">No referral payments received.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    function approvePayment(id) {
        if (confirm('Approve this payment?')) {
            window.location.href = '/payment/approve/' + id;
        }
    }
</script>
@else
<div class="container py-5 text-center">
    <h4 class="text-danger fw-semibold">⛔ Unauthorized Access</h4>
</div>
@endif
@endsection





