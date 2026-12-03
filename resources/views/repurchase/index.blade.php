@extends('master.layout')
@section('title', 'Repurchase System')
@section('content')

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h2 class="mb-0">🛒 Repurchase System</h2>
        <div>
            <a href="{{ route('repurchase.rates') }}" class="btn btn-outline-primary">📊 Income Rates</a>
            <a href="{{ route('repurchase.create') }}" class="btn btn-primary">➕ Add Repurchase</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="table-responsive bg-white shadow-sm rounded p-3">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Member</th>
                    <th>Amount</th>
                    <th>Package</th>
                    <th>Product</th>
                    <th>Status</th>
                    <th>Distributed</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($repurchases as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>
                            <strong>{{ $item->user->name ?? '-' }}</strong><br>
                            <small>{{ $item->member_id }}</small>
                        </td>
                        <td class="fw-bold text-success">₹{{ number_format($item->amount, 2) }}</td>
                        <td>{{ $item->package ?? '-' }}</td>
                        <td>{{ $item->product_name ?? '-' }}</td>
                        <td>
                            @if($item->status === 'approved')
                                <span class="badge bg-success">Approved</span>
                            @elseif($item->status === 'rejected')
                                <span class="badge bg-danger">Rejected</span>
                            @else
                                <span class="badge bg-warning text-dark">Pending</span>
                            @endif
                        </td>
                        <td>{{ $item->distributed_at ? $item->distributed_at->format('d M Y H:i') : '-' }}</td>
                        <td>{{ $item->created_at->format('d M Y') }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('repurchase.show', $item->id) }}" class="btn btn-sm btn-info">👁 View</a>
                            <a href="{{ route('repurchase.edit', $item->id) }}" class="btn btn-sm btn-warning">✏️ Edit</a>
                            @if($item->status !== 'approved')
                                <form action="{{ route('repurchase.approve', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-success" onclick="return confirm('Approve & distribute income?')">✔ Approve</button>
                                </form>
                            @endif
                            <form action="{{ route('repurchase.destroy', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this repurchase? Income will be reversed if already distributed.')">🗑 Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">No repurchase records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $repurchases->links() }}
    </div>
</div>
@endsection
