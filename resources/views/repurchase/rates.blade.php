@extends('master.layout')
@section('title', 'Repurchase Income Rates')
@section('content')

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">📊 Repurchase Income Rates</h2>
        <a href="{{ route('repurchase.index') }}" class="btn btn-secondary">↩️ Back to Repurchases</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive bg-white shadow-sm rounded p-3">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Level</th>
                    <th>Members</th>
                    <th>Repurchase %</th>
                    <th>Referral Bonus</th>
                    <th>Perform Bonus</th>
                    <th>Scholar Bonus</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($levels as $level)
                    <tr>
                        <td><strong>{{ $level->level }}</strong></td>
                        <td>{{ number_format($level->members) }}</td>
                        <td class="fw-bold text-primary">{{ $level->repurchase_income }}</td>
                        <td>₹{{ number_format($level->referral_bonus) }}</td>
                        <td>₹{{ number_format($level->perform_bonus) }}</td>
                        <td>₹{{ number_format($level->scholar_bonus) }}</td>
                        <td>
                            <a href="{{ route('repurchase.rates.edit', $level->id) }}" class="btn btn-sm btn-warning">✏️ Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No level income data found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
