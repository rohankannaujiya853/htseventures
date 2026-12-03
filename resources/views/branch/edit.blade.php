@extends('master.layout')
@section('title', 'Edit Branch')
@section('content')

<div class="container py-4">
    <h2 class="mb-4">✏️ Edit Branch</h2>

    <form action="{{ route('branch.update', $branch->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Branch Name</label>
            <input type="text" name="branch_name" class="form-control" value="{{ $branch->branch_name }}" required>
        </div>

        <div class="mb-3">
            <label>Address</label>
            <input type="text" name="address" class="form-control" value="{{ $branch->address }}" required>
        </div>

        <div class="mb-3">
            <label>State</label>
            <select name="state" class="form-control" required>
                @foreach($states as $state)
                    <option value="{{ $state }}" {{ $branch->state == $state ? 'selected' : '' }}>{{ $state }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Country</label>
            <select name="country" class="form-control" required>
                @foreach($countries as $country)
                    <option value="{{ $country }}" {{ $branch->country == $country ? 'selected' : '' }}>{{ $country }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">💾 Update</button>
        <a href="{{ route('branch.index') }}" class="btn btn-secondary">↩️ Back</a>
    </form>
</div>
@endsection
