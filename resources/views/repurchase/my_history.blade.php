@extends('master.layout')
@section('title', 'My Repurchases')
@section('content')

<div class="container py-4">
    <h2 class="mb-3">My Repurchase</h2>
    <p class="text-muted">Self purchase pays <strong>8%</strong> to you. Downline purchase pays your upline <strong>2%</strong> (levels 1–5), <strong>3%</strong> (levels 6–9) or <strong>4%</strong> (levels 10–13).</p>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

    @if(auth()->user()->status === 'active')
    <form method="POST" action="{{ route('repurchase.my.store') }}" class="card p-3 mb-4">
        @csrf
        <div class="row g-2">
            <div class="col-md-4">
                <label class="form-label">Product</label>
                <select name="product_name" class="form-control" required>
                    <option value="Multivitamin">Multivitamin</option>
                    <option value="Tulsi">Tulsi</option>
                    <option value="Herbal Soap">Herbal Soap</option>
                    <option value="Detergent">Detergent</option>
                    <option value="Education Course">Education Course</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Amount (₹)</label>
                <input type="number" step="0.01" min="1" name="amount" class="form-control" required>
            </div>
            <div class="col-md-5">
                <label class="form-label">Remark</label>
                <input type="text" name="remark" class="form-control" placeholder="Optional">
            </div>
        </div>
        <button class="btn btn-primary mt-3">Submit repurchase</button>
    </form>
    @endif

    <h2 class="mb-4">My Repurchase History</h2>

    <div class="table-responsive bg-white shadow-sm rounded p-3">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Amount</th>
                    <th>Package</th>
                    <th>Product</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                @forelse($repurchases as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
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
                        <td>{{ $item->created_at->format('d M Y') }}</td>
                        <td>
                            <x-view-button :title="'Repurchase #'.$item->id" :fields="[
                                'Amount' => '₹'.number_format($item->amount, 2),
                                'Package' => $item->package,
                                'Product' => $item->product_name,
                                'Remark' => $item->remark,
                                'Status' => ucfirst((string) $item->status),
                                'Date' => $item->created_at->format('d M Y, h:i A'),
                                'Distributed' => optional($item->distributed_at)->format('d M Y, h:i A'),
                            ]" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No repurchase history found.</td>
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
