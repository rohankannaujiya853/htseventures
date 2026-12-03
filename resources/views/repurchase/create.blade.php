@extends('master.layout')
@section('title', 'Add Repurchase')
@section('content')

<div class="container py-4">
    <h2 class="mb-4">➕ Add Repurchase</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('repurchase.store') }}" method="POST" class="bg-white shadow-sm rounded p-4">
        @csrf

        <div class="mb-3">
            <label class="form-label">Member ID</label>
            <input type="text" name="member_id" class="form-control" value="{{ old('member_id') }}" required placeholder="Enter Member ID">
        </div>

        <div class="mb-3">
            <label class="form-label">Amount (₹)</label>
            <input type="number" step="0.01" min="1" name="amount" class="form-control" value="{{ old('amount') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Package</label>
            <select name="package" class="form-control">
                <option value="">-- Select Package --</option>
                <option value="749" {{ old('package') == '749' ? 'selected' : '' }}>BASIC PACKAGE - 749</option>
                <option value="1499" {{ old('package') == '1499' ? 'selected' : '' }}>STANDARD PACKAGE - 1499</option>
                <option value="3499" {{ old('package') == '3499' ? 'selected' : '' }}>LUXURY PACKAGE - 3499</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="product_name" class="form-control" value="{{ old('product_name') }}" placeholder="Optional">
        </div>

        <div class="mb-3">
            <label class="form-label">Remark</label>
            <textarea name="remark" class="form-control" rows="3">{{ old('remark') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control" required>
                <option value="pending" {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>Approved (distribute income now)</option>
                <option value="rejected" {{ old('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">✅ Save</button>
        <a href="{{ route('repurchase.index') }}" class="btn btn-secondary">↩️ Back</a>
    </form>
</div>
@endsection
