@extends('master.layout')
@section('title', 'MLM Control')
@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">MLM Control</h2>
        <a href="{{ route('admin.plan') }}" class="btn btn-outline-primary">View running plan</a>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

    <form method="POST" action="{{ route('admin.mlm.update') }}">
        @csrf

        <div class="card mb-4">
            <div class="card-header">Money, charges and structure</div>
            <div class="card-body row">
                @foreach($settings as $setting)
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ $setting->label }}</label>
                        <input type="number" step="0.01" name="settings[{{ $setting->key }}]" class="form-control" value="{{ $setting->value }}" required>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between">
                <span>Joining plans: deposit amount and referral rupees</span>
                <button type="button" class="btn btn-sm btn-outline-primary" id="addPackage">Add plan</button>
            </div>
            <div class="card-body" id="packageRows">
                @foreach($packages as $i => $package)
                    <div class="row g-2 mb-2 package-row">
                        <div class="col-md-3"><input name="packages[{{ $i }}][label]" class="form-control" value="{{ $package['label'] }}" placeholder="Plan name" required></div>
                        <div class="col-md-3"><input type="number" step="0.01" name="packages[{{ $i }}][amount]" class="form-control" value="{{ $package['amount'] }}" placeholder="Deposit ₹" required></div>
                        <div class="col-md-3"><input type="number" step="0.01" name="packages[{{ $i }}][referral]" class="form-control" value="{{ $package['referral'] }}" placeholder="Referral ₹" required></div>
                        <div class="col-md-2 d-flex align-items-center">
                            <label class="mb-0"><input type="checkbox" name="packages[{{ $i }}][active]" value="1" {{ !empty($package['active']) ? 'checked' : '' }}> Show on form</label>
                        </div>
                        <div class="col-md-1"><button type="button" class="btn btn-sm btn-danger remove-package">X</button></div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">Level rewards. Perform and scholar are paid in the wallet. Magic is the gift. Medical is the claim cap. Repurchase % goes to that upline level.</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-sm">
                    <tr>
                        <th>Lv</th><th>Members</th><th>Referral ₹</th><th>Perform ₹</th><th>Scholar ₹</th>
                        <th>Magic reward</th><th>Repurchase %</th><th>Medical</th>
                    </tr>
                    @foreach($levels as $level)
                        <tr>
                            <td>{{ $level->level }}</td>
                            <td><input name="levels[{{ $level->id }}][members]" class="form-control form-control-sm" value="{{ $level->members }}"></td>
                            <td><input name="levels[{{ $level->id }}][referral_bonus]" class="form-control form-control-sm" value="{{ $level->referral_bonus }}"></td>
                            <td><input name="levels[{{ $level->id }}][perform_bonus]" class="form-control form-control-sm" value="{{ $level->perform_bonus }}"></td>
                            <td><input name="levels[{{ $level->id }}][scholar_bonus]" class="form-control form-control-sm" value="{{ $level->scholar_bonus }}"></td>
                            <td><input name="levels[{{ $level->id }}][magic_bonus]" class="form-control form-control-sm" value="{{ $level->magic_bonus }}"></td>
                            <td><input name="levels[{{ $level->id }}][repurchase_income]" class="form-control form-control-sm" value="{{ $level->repurchase_income }}"></td>
                            <td><input name="levels[{{ $level->id }}][medical_fund_bonus]" class="form-control form-control-sm" value="{{ $level->medical_fund_bonus }}"></td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>

        <button class="btn btn-success btn-lg">Save plan</button>
    </form>
</div>
<script>
    let packageIndex = {{ count($packages) }};
    document.getElementById('addPackage').addEventListener('click', function () {
        const row = document.createElement('div');
        row.className = 'row g-2 mb-2 package-row';
        row.innerHTML = `
            <div class="col-md-3"><input name="packages[${packageIndex}][label]" class="form-control" placeholder="Plan name" required></div>
            <div class="col-md-3"><input type="number" step="0.01" name="packages[${packageIndex}][amount]" class="form-control" placeholder="Deposit ₹" required></div>
            <div class="col-md-3"><input type="number" step="0.01" name="packages[${packageIndex}][referral]" class="form-control" placeholder="Referral ₹" required></div>
            <div class="col-md-2 d-flex align-items-center"><label class="mb-0"><input type="checkbox" name="packages[${packageIndex}][active]" value="1" checked> Show on form</label></div>
            <div class="col-md-1"><button type="button" class="btn btn-sm btn-danger remove-package">X</button></div>`;
        document.getElementById('packageRows').appendChild(row);
        packageIndex++;
    });
    document.getElementById('packageRows').addEventListener('click', function (event) {
        if (event.target.classList.contains('remove-package')) {
            const rows = document.querySelectorAll('.package-row');
            if (rows.length === 1) return;
            event.target.closest('.package-row').remove();
        }
    });
</script>
@endsection