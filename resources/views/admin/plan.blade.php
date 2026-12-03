@extends('master.layout')
@section('title', 'Running Plan')
@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">Running Plan</h2>
        <a href="{{ route('admin.mlm') }}" class="btn btn-primary">Edit in MLM Control</a>
    </div>
    <p class="text-muted">Yahi values abhi software ke income, registration, withdrawal aur repurchase logic mein chal rahi hain.</p>

    <div class="row">
        @foreach($settings as $setting)
            @if($setting->key !== 'packages')
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="text-muted small">{{ $setting->label }}</div>
                            <div class="h4 mb-0">{{ $setting->value }}</div>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>

    <h4 class="mt-3">Joining packages</h4>
    <div class="table-responsive bg-white shadow-sm rounded p-3 mb-4">
        <table class="table table-bordered mb-0">
            <tr><th>Plan</th><th>Deposit / joining (₹)</th><th>Referral (₹)</th><th>On registration form</th></tr>
            @foreach($packages as $package)
                <tr>
                    <td>{{ $package['label'] }}</td>
                    <td>{{ number_format($package['amount']) }}</td>
                    <td>{{ number_format($package['referral']) }}</td>
                    <td>{{ !empty($package['active']) ? 'Yes' : 'Hidden, still pays old IDs' }}</td>
                </tr>
            @endforeach
        </table>
    </div>

    <h4>Levels, rewards and repurchase</h4>
    <div class="table-responsive bg-white shadow-sm rounded p-3">
        <table class="table table-bordered table-sm mb-0">
            <tr>
                <th>Level</th><th>Members</th><th>Referral total</th><th>Perform ₹</th><th>Scholar ₹</th>
                <th>Magic reward</th><th>Repurchase %</th><th>Medical</th>
            </tr>
            @foreach($levels as $level)
                <tr>
                    <td>{{ $level->level }}</td>
                    <td>{{ number_format($level->members) }}</td>
                    <td>{{ number_format($level->referral_bonus) }}</td>
                    <td>{{ number_format($level->perform_bonus) }}</td>
                    <td>{{ number_format($level->scholar_bonus) }}</td>
                    <td>{{ $level->magic_bonus }}</td>
                    <td>{{ $level->repurchase_income }}</td>
                    <td>{{ $level->medical_fund_bonus }}</td>
                </tr>
            @endforeach
        </table>
    </div>
</div>
@endsection