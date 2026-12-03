@extends('master.layout')
@section('title', 'Edit My KYC')

@section('content')
<div class="container p-0 py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <h2 class="mb-4 text-center fw-bold text-primary">✍️ Edit My KYC</h2>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('kyc.update') }}" class="card shadow-lg border-0 p-4">
                @csrf

                <div class="row g-4">

                    <div class="col-md-6">
                        <label class="form-label">Nominee Name</label>
                        <input type="text" name="nominee_name" class="form-control shadow-sm" value="{{ old('nominee_name', $kyc->nominee_name ?? '') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Relation</label>
                        <input type="text" name="relation" class="form-control shadow-sm" value="{{ old('relation', $kyc->relation ?? '') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Account Holder Name</label>
                        <input type="text" name="account_holder_name" class="form-control shadow-sm" value="{{ old('account_holder_name', $kyc->account_holder_name ?? '') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Account Number</label>
                        <input type="text" name="account_number" class="form-control shadow-sm" value="{{ old('account_number', $kyc->account_number ?? '') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">IFSC Code</label>
                        <input type="text" name="ifsc_code" class="form-control shadow-sm" value="{{ old('ifsc_code', $kyc->ifsc_code ?? '') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Bank Name</label>
                        <input type="text" name="bank_name" class="form-control shadow-sm" value="{{ old('bank_name', $kyc->bank_name ?? '') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Branch Name</label>
                        <input type="text" name="branch_name" class="form-control shadow-sm" value="{{ old('branch_name', $kyc->branch_name ?? '') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Aadhaar Number</label>
                        <input type="text" name="aadhaar_number" class="form-control shadow-sm" value="{{ old('aadhaar_number', $kyc->aadhaar_number ?? '') }}" inputmode="numeric">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">PAN Number</label>
                        <input type="text" name="pan_number" class="form-control shadow-sm" value="{{ old('pan_number', $kyc->pan_number ?? '') }}">
                    </div>

                    <!-- ✅ Editable registration fields -->
                    <div class="col-md-6">
                        <label class="form-label">Country </label>
                        <input type="text" name="country" class="form-control shadow-sm" value="{{ old('country', $user->country) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">UPI </label>
                        <input type="text" name="upi" class="form-control shadow-sm" value="{{ old('upi', $user->upi) }}">
                    </div>

                    <div class="col-12 text-center mt-3">
                        <button type="submit" class="btn btn-success px-4 py-2 fw-semibold shadow-sm">
                            💾 Save Changes
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
