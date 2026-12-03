@extends('master.layout')
@section('title', 'Add Branch')
@section('content')

<div class="container py-4">
    <h2 class="mb-4">➕ Add New Branch</h2>

    <form action="{{ route('branch.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Branch Name</label>
            <input type="text" name="branch_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Address</label>
            <input type="text" name="address" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>State</label>
            <select name="state" class="form-control" required>
                <option value="">-- Select State --</option>
                @foreach($states as $state)
                    <option value="{{ $state }}">{{ $state }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Country</label>
            <select name="country" class="form-control" required>
                <option value="">-- Select Country --</option>
                @foreach($countries as $country)
                    <option value="{{ $country }}">{{ $country }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success">✅ Save</button>
        <a href="{{ route('branch.index') }}" class="btn btn-secondary">↩️ Back</a>
    </form>
</div>
@endsection
