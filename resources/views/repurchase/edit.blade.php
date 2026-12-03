@extends('master.layout')
@section('title', 'Edit Repurchase')
@section('content')

<div class="container py-4">
    <h2 class="mb-4">✏️ Edit Repurchase #{{ $repurchase->id }}</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('repurchase.update', $repurchase->id) }}" method="POST" class="bg-white shadow-sm rounded p-4">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Member ID</label>
            <input type="text" name="member_id" class="form-control" value="{{ old('member_id', $repurchase->member_id) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Amount (₹)</label>
            <input type="number" step="0.01" min="1" name="amount" class="form-control" value="{{ old('amount', $repurchase->amount) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Package</label>
            <select name="package" class="form-control">
                <option value="">-- Select Package --</option>
                <option value="749" {{ old('package', $repurchase->package) == '749' ? 'selected' : '' }}>BASIC PACKAGE - 749</option>
                <option value="1499" {{ old('package', $repurchase->package) == '1499' ? 'selected' : '' }}>STANDARD PACKAGE - 1499</option>
                <option value="3499" {{ old('package', $repurchase->package) == '3499' ? 'selected' : '' }}>LUXURY PACKAGE - 3499</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="product_name" class="form-control" value="{{ old('product_name', $repurchase->product_name) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Remark</label>
            <textarea name="remark" class="form-control" rows="3">{{ old('remark', $repurchase->remark) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control" required>
                <option value="pending" {{ old('status', $repurchase->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ old('status', $repurchase->status) == 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="rejected" {{ old('status', $repurchase->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
            @if($repurchase->distributed_at)
                <small class="text-muted">Income already distributed on {{ $repurchase->distributed_at->format('d M Y H:i') }}</small>
            @endif
        </div>

        <button type="submit" class="btn btn-success">✅ Update</button>
        <a href="{{ route('repurchase.index') }}" class="btn btn-secondary">↩️ Back</a>
    </form>
</div>
@endsection
