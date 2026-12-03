@extends('master.layout')
@section('title', 'Edit Level Income')
@section('content')

<div class="container py-4">
    <h2 class="mb-4">✏️ Edit Level {{ $level->level }} Income</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('repurchase.rates.update', $level->id) }}" method="POST" class="bg-white shadow-sm rounded p-4">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Members</label>
            <input type="number" name="members" class="form-control" value="{{ old('members', $level->members) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Repurchase Income %</label>
            <input type="text" name="repurchase_income" class="form-control" value="{{ old('repurchase_income', $level->repurchase_income) }}" required placeholder="e.g. 2%">
        </div>

        <div class="mb-3">
            <label class="form-label">Referral Bonus</label>
            <input type="number" step="0.01" name="referral_bonus" class="form-control" value="{{ old('referral_bonus', $level->referral_bonus) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Perform Bonus</label>
            <input type="number" step="0.01" name="perform_bonus" class="form-control" value="{{ old('perform_bonus', $level->perform_bonus) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Scholar Bonus</label>
            <input type="number" step="0.01" name="scholar_bonus" class="form-control" value="{{ old('scholar_bonus', $level->scholar_bonus) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Magic Bonus</label>
            <input type="text" name="magic_bonus" class="form-control" value="{{ old('magic_bonus', $level->magic_bonus) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Sister Spot Bonus</label>
            <input type="number" step="0.01" name="sister_spot_bonus" class="form-control" value="{{ old('sister_spot_bonus', $level->sister_spot_bonus) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Medical Fund Bonus</label>
            <input type="text" name="medical_fund_bonus" class="form-control" value="{{ old('medical_fund_bonus', $level->medical_fund_bonus) }}">
        </div>

        <button type="submit" class="btn btn-success">✅ Update</button>
        <a href="{{ route('repurchase.rates') }}" class="btn btn-secondary">↩️ Back</a>
    </form>
</div>
@endsection
