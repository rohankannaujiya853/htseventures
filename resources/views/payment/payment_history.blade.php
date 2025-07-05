{{--  @extends('master.layout')

@section('title', 'My Payment History')

@section('content')
@php
    $user = auth()->user();
@endphp

@if($user->role === 'member')
<div class="container-fluid px-3 px-md-4 py-4">
    <div class="row justify-content-center">
        <div class="col-lg-12 col-md-11 col-sm-12">

            <div class="text-center mb-4">
                <h2 class="fw-bold text-primary mb-2">💳 My Payment History</h2>
                <p class="text-muted">Here is the list of payments you’ve submitted</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success text-center shadow-sm">{{ session('success') }}</div>
            @endif

            <div class="table-responsive bg-white shadow rounded-4 p-3">
                <table class="table table-bordered table-hover table-striped align-middle mb-0 text-sm">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>#</th>
                            <th>Referral No.</th>
                            <th>UPI</th>
                            <th>Txn ID</th>
                            <th>Amount (₹)</th>
                            <th>Screenshot</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        @forelse($payments as $index => $payment)
                            @if($payment->member_id === $user->memberId)
                            <tr>
                                <td>{{ $index + 1 }}</td>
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
                                    @if($payment->status === 'approved')
                                        <span class="badge bg-success">Approved</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @endif
                                </td>
                                <td>{{ $payment->created_at->format('d M Y, h:i A') }}</td>
                            </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    No payment records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@else
    <!-- ❌ Unauthorized -->
    <div class="container py-5 text-center">
        <h4 class="text-danger fw-semibold">⛔ You are not authorized to view this page.</h4>
    </div>
@endif
@endsection  --}}


@extends('master.layout')
@section('title', 'My Payment History')

@section('content')
@php
    $user = auth()->user();
@endphp

@if($user->role === 'member')
<div class="container py-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-primary">🧾 Referral History</h2>
        <p class="text-muted">Below are all the payments youve made as a member.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    <div class="table-responsive shadow-sm rounded-4 overflow-hidden bg-white">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-dark text-center">
                <tr>
                    <th>#</th>
                    <th>To (Referral)</th>
                    <th>Txn ID</th>
                    <th>Amount (₹)</th>
                    <th>Screenshot</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @forelse($payments as $index => $payment)
                    @if($payment->type === 'referral')
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $payment->referral_number }}</td>
                        <td>{{ $payment->transaction_id }}</td>
                        <td class="fw-bold text-success">₹{{ number_format($payment->amount, 2) }}</td>
                        <td>
                            @if($payment->screenshot)
                                <a href="{{ asset('storage/' . $payment->screenshot) }}" target="_blank">View</a>
                            @else
                                N/A
                            @endif
                        </td>
                        <td>
                            @if($payment->status === 'approved')
                                <span class="badge bg-success">Approved</span>
                            @else
                                <span class="badge bg-warning text-dark">Pending</span>
                            @endif
                        </td>
                        <td>{{ $payment->created_at->format('d M Y, h:i A') }}</td>
                    </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="7" class="text-muted text-center py-4">No referral payment history found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@else
<div class="container py-5 text-center">
    <h4 class="text-danger fw-semibold">⛔ You are not authorized to view this page.</h4>
</div>
@endif
@endsection
