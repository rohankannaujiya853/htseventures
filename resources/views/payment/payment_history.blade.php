
@extends('master.layout')
@section('title', 'My Payment History')

@section('content')
@php
    $user = auth()->user();
@endphp

@if($user->role === 'member')
<div class="container p-0 py-5">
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
                    <th>Details</th>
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
                                <a href="{{ asset('storage/' . $payment->screenshot) }}" target="_blank">Slip</a>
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
                        <td>
                            <x-view-button :title="'Payment '.$payment->transaction_id" :link="$payment->screenshot ? asset('storage/'.$payment->screenshot) : null" link-label="Open screenshot" :fields="[
                                'Referral' => $payment->referral_number,
                                'Transaction ID' => $payment->transaction_id,
                                'Amount' => '₹'.number_format($payment->amount, 2),
                                'UPI' => $payment->upi_number,
                                'Status' => ucfirst((string) ($payment->status ?? 'pending')),
                                'Account holder' => $payment->account_holder_name,
                                'Account number' => $payment->account_number,
                                'IFSC' => $payment->ifsc_code,
                                'Bank' => $payment->bank_name,
                                'Date' => $payment->created_at->format('d M Y, h:i A'),
                            ]" />
                        </td>
                    </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="8" class="text-muted text-center py-4">No referral payment history found.</td>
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
