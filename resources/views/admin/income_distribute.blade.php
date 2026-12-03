@extends('master.layout')
@section('title', 'Distribute Income')
@section('content')
<div class="container py-4">
    <h2>Distribute Income (TDS + Admin + Army 2%)</h2>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    <form method="POST" action="{{ route('income.distribute.post') }}" class="card p-4 shadow-sm">
        @csrf
        <div class="mb-3">
            <label class="form-label">Member</label>
            <select name="member_id" class="form-control" required>
                <option value="">Select member</option>
                @foreach($members as $m)
                    <option value="{{ $m->memberId }}">{{ $m->memberId }} — {{ $m->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Gross earning amount (₹)</label>
            <input type="number" step="0.01" name="amount" class="form-control" required min="1">
        </div>
        <button type="submit" class="btn btn-primary">Distribute</button>
    </form>
</div>
@endsection