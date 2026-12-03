@extends('master.layout')
@section('title', 'Wallet Transaction History')

@section('content')
<div class="container p-0 py-4">

    {{-- 🔙 Back Button --}}
    <div class="mb-3">
        <a href="{{ route('wallet.index') }}" class="btn btn-outline-primary rounded-pill shadow-sm px-4">
            <i class="fas fa-arrow-left me-2"></i> Back to Wallet
        </a>
    </div>

    {{-- 💰 Wallet Balance Logs --}}
    {{--  <div class="card shadow-lg rounded-4 mb-5 border-0 p-0">
        <div class="p-2">
            <h4 class="mb-4 fw-bold text-primary">
                <i class="fas fa-book-open text-secondary"></i> Wallet Balance Logs
            </h4>

            @if($walletLogs->isEmpty())
                <div class="text-center text-muted py-4">
                    <i class="fas fa-info-circle fa-lg mb-2"></i>
                    <p class="mb-0">No wallet records found.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr class="text-secondary">
                                <th>No.</th>
                                <th><i class="fas fa-rupee-sign"></i> Request Balance</th>
                                <th><i class="fas fa-sticky-note"></i> Note</th>
                                <th><i class="fas fa-sticky-note"></i> Net Balance</th>
                                <th><i class="fas fa-calendar-alt"></i> Date</th>
                            </tr>
                        </thead>
                        <tbody>
                           @foreach($walletLogs as $index => $log)
                                <tr>
                                    <td class="text-muted">{{ $index + 1 }}</td>
                                    <td class="fw-semibold {{ $log->cr > 0 ? 'text-success' : 'text-danger' }}">
                                        ₹{{ number_format($log->cr > 0 ? $log->cr : $log->dr, 2) }}
                                    </td>
                                    <td>{{ $log->remark ?? 'Balance Update' }}</td>
                                    <td>{{ $log->created_at->format('d M Y, h:i A') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>  --}}

    {{-- 🔁 Wallet Sent / Received History --}}
    <div class="card shadow-lg rounded-4 mb-5 border-0">
        <div class="p-2">
            <h4 class="mb-4 fw-bold text-primary">
                <i class="fas fa-sync-alt mt-2 text-secondary"></i> Wallet Sent / Received History
            </h4>

            @if($transactions->isEmpty())
                <div class="text-center text-muted py-4">
                    <i class="fas fa-history fa-lg mb-2"></i>
                    <p class="mb-0">No transaction history found.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr class="text-secondary">
                                <th>#</th>
                                <th>Type</th>
                                <th><i class="fas fa-user-minus"></i> From</th>
                                <th><i class="fas fa-user-plus"></i> To</th>
                                <th><i class="fas fa-rupee-sign"></i> Amount</th>
                                <th>TDS (5%)</th>
                                <th>Admin Charge (5%)</th>
                                <th>Net Amount</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th><i class="fas fa-clock"></i> Date</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody>
                           @foreach($transactions as $index => $txn)
                            @php
                                $type = $txn->from_user_id == auth()->id() ? 'Sent' : 'Received';
                                $typeClass = $type == 'Sent' ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success';
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <span class="badge {{ $typeClass }} px-3 py-1 rounded-pill">
                                        {{ $type }}
                                    </span>
                                </td>
                                <td>{{ $txn->from_user_id == auth()->id() ? 'You' : $txn->fromUser->name ?? '-' }}</td>
                                <td>{{ $txn->to_user_id == auth()->id() ? 'You' : $txn->toUser->name ?? '-' }}</td>
                                <td class="fw-semibold">₹{{ number_format($txn->amount, 2) }}</td>
                                <td class="text-danger">₹{{ number_format($txn->tds, 2) }}</td>
                                <td class="text-warning">₹{{ number_format($txn->admin_charge, 2) }}</td>
                                <td class="text-success fw-bold">₹{{ number_format($txn->net_amount, 2) }}</td>
                                <td>
                                    <span class="badge bg-light text-dark rounded-pill px-3">
                                        {{ $txn->description ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-success">
                                        {{ $txn->status ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>{{ $txn->created_at->format('d M Y, h:i A') }}</td>
                                <td>
                                    <x-view-button :title="'Wallet '.$type" :fields="[
                                        'Type' => $type,
                                        'From' => $txn->fromUser->name ?? ($txn->from_user_id ? 'User '.$txn->from_user_id : 'Admin'),
                                        'To' => $txn->toUser->name ?? ($txn->to_user_id ? 'User '.$txn->to_user_id : 'Admin'),
                                        'Amount' => '₹'.number_format($txn->amount, 2),
                                        'TDS' => '₹'.number_format($txn->tds, 2),
                                        'Admin charge' => '₹'.number_format($txn->admin_charge, 2),
                                        'Net amount' => '₹'.number_format($txn->net_amount, 2),
                                        'Description' => $txn->description,
                                        'Status' => ucfirst((string) ($txn->status ?? '')),
                                        'Date' => $txn->created_at->format('d M Y, h:i A'),
                                    ]" />
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
