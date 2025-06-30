@extends('master.layout')
@section('title', 'PIN Request')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-info">📩 Request for E-PIN</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('pin.request.store') }}">
        @csrf

        <div class="form-group">
            <label>Member ID</label>
            <input type="text" name="member_id" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Member Name (Optional)</label>
            <input type="text" name="name" class="form-control">
        </div>

        <div class="form-group">
            <label>Quantity (How many PINs?)</label>
            <input type="number" name="quantity" class="form-control" required min="1">
        </div>

        <div class="form-group">
            <label>Message (Optional)</label>
            <textarea name="message" class="form-control" rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Submit PIN Request</button>
        {{-- <a href="{{ route('user.pins.received') }}" class="btn btn-primary mt-4 d-flex justify-content-center align-items-center">🎁 My Received PINs</a> --}}

    </form>
</div>
@endsection
