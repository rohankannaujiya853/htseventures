{{--  @extends('master.layout')
@section('title', 'Payment History')

@section('content')
<div class="container py-5">
    <h3 class="text-center text-primary mb-4">🧾 Payment History</h3>

    <table class="table table-bordered table-striped">
        <thead class="bg-dark text-white">
            <tr>
                <th>#</th>
                <th>To</th>
                <th>Txn ID</th>
                <th>Amount</th>
                <th>Screenshot</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payments as $payment)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $payment->referral_number }}</td>
                    <td>{{ $payment->transaction_id }}</td>
                    <td>₹{{ $payment->amount }}</td>
                    <td>
                        @if($payment->screenshot)
                            <a href="{{ asset('storage/' . $payment->screenshot) }}" target="_blank">View</a>
                        @else
                            N/A
                        @endif
                    </td>
                    <td>{{ $payment->created_at->format('d-m-Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection  --}}


@extends('master.layout')
@section('title', 'Upline Payment History')

@section('content')
@php
    $user = auth()->user();
@endphp

@if($user->role === 'member')
<div class="container py-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-success">📈 Upline Payment History</h2>
        <p class="text-muted">These are your payments made to your upline.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    <div class="table-responsive shadow-sm rounded-4 overflow-hidden bg-white">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-dark text-center">
                <tr>
                    <th>#</th>
                    <th>To (Upline)</th>
                    <th>Txn ID</th>
                    <th>Amount (₹)</th>
                    <th>Screenshot</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @forelse($payments as $index => $payment)
                    @if($payment->type === 'upline')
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
                        <td colspan="7" class="text-muted text-center py-4">No upline payment history found.</td>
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
