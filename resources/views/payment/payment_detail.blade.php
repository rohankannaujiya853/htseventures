
@extends('master.layout')
@section('title', 'Received Payments')

@section('content')
@php
    $user = auth()->user();
    $isAdmin = $user->role === 'admin';
@endphp

@if($isAdmin || $user->memberId)
<div class="container p-0 py-4">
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
                            <x-view-button class="mb-1" :title="'Payment '.$payment->member_id" :link="$payment->screenshot ? asset('storage/'.$payment->screenshot) : null" link-label="Open screenshot" :fields="[
                                'Member ID' => $payment->member_id,
                                'Referral' => $payment->referral_number,
                                'UPI' => $payment->upi_number,
                                'Transaction ID' => $payment->transaction_id,
                                'Amount' => '₹'.number_format($payment->amount, 2),
                                'Status' => ucfirst((string) ($payment->status ?? 'pending')),
                                'Account holder' => $payment->account_holder_name,
                                'Account number' => $payment->account_number,
                                'IFSC' => $payment->ifsc_code,
                                'Bank' => $payment->bank_name,
                                'Date' => $payment->created_at->format('d M Y, h:i A'),
                            ]" />
                            @if(($payment->status ?? 'pending') !== 'approved' && ($payment->status ?? '') !== 'rejected' && ($isAdmin || $user->memberId === $payment->referral_number) && $user->memberId !== $payment->member_id)
                                <button type="button" class="btn btn-sm btn-success mb-1" onclick="approvePayment({{ $payment->id }})">Approve</button>
                                <button type="button" class="btn btn-sm btn-danger" onclick="rejectPayment({{ $payment->id }})">Reject</button>
                            @elseif(($payment->status ?? '') === 'approved')
                                <span class="badge bg-success">Approved</span>
                            @elseif(($payment->status ?? '') === 'rejected')
                                <span class="badge bg-danger">Rejected</span>
                            @else
                                <span class="badge bg-warning text-dark">Pending</span>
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
    function rejectPayment(id) {
        if (confirm('Reject this payment?')) {
            window.location.href = '/payment/reject/' + id;
        }
    }
</script>
@else
<div class="container py-5 text-center">
    <h4 class="text-danger fw-semibold">⛔ Unauthorized Access</h4>
</div>
@endif
@endsection





