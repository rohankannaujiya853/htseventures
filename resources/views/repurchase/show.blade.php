@extends('master.layout')
@section('title', 'View Repurchase')
@section('content')

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">👁 Repurchase #{{ $repurchase->id }}</h2>
        <div>
            <a href="{{ route('repurchase.edit', $repurchase->id) }}" class="btn btn-warning">✏️ Edit</a>
            <a href="{{ route('repurchase.index') }}" class="btn btn-secondary">↩️ Back</a>
        </div>
    </div>

    <div class="bg-white shadow-sm rounded p-4 mb-4">
        <div class="row g-3">
            <div class="col-md-6"><strong>Member:</strong> {{ $repurchase->user->name ?? '-' }} ({{ $repurchase->member_id }})</div>
            <div class="col-md-6"><strong>Amount:</strong> ₹{{ number_format($repurchase->amount, 2) }}</div>
            <div class="col-md-6"><strong>Package:</strong> {{ $repurchase->package ?? '-' }}</div>
            <div class="col-md-6"><strong>Product:</strong> {{ $repurchase->product_name ?? '-' }}</div>
            <div class="col-md-6"><strong>Status:</strong> {{ ucfirst($repurchase->status) }}</div>
            <div class="col-md-6"><strong>Distributed At:</strong> {{ $repurchase->distributed_at ? $repurchase->distributed_at->format('d M Y H:i') : '-' }}</div>
            <div class="col-md-6"><strong>Created By:</strong> {{ $repurchase->creator->name ?? 'Admin' }}</div>
            <div class="col-md-6"><strong>Date:</strong> {{ $repurchase->created_at->format('d M Y H:i') }}</div>
            <div class="col-12"><strong>Remark:</strong> {{ $repurchase->remark ?? '-' }}</div>
        </div>
    </div>

    <h4 class="mb-3">Distributed Repurchase Income</h4>
    <div class="table-responsive bg-white shadow-sm rounded p-3">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Member</th>
                    <th>Amount (₹)</th>
                    <th>Remark</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($incomes as $income)
                    <tr>
                        <td>{{ $income->user->name ?? '-' }} ({{ $income->user->memberId ?? '-' }})</td>
                        <td class="text-success fw-bold">₹{{ number_format($income->cr, 2) }}</td>
                        <td>{{ $income->remark }}</td>
                        <td>{{ $income->created_at->format('d M Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">No income distributed yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
