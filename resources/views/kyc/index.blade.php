@extends('master.layout')
@section('title', 'My KYC')

@section('content')
<div class="container p-0 py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <h2 class="mb-4 text-center fw-bold text-primary">🧾 My KYC Details</h2>

            @if(session('success'))
                <div class="alert alert-success text-center fw-bold">{{ session('success') }}</div>
            @endif

            @if(!$kyc || !$kyc->isComplete())
                <div class="alert alert-warning text-center">
                    KYC is pending. Add Aadhaar, PAN, account holder, account number, IFSC and bank name.
                </div>
            @else
                <div class="alert text-center" style="background:#dcfce7;color:#111">KYC is complete.</div>
            @endif

            <!-- ✅ Registered User Info -->
            <div class="card mb-4 shadow-lg border-0">
                <div class="card-header bg-dark text-white fw-semibold d-flex justify-content-between align-items-center">
                    <div><span style="font-size:1.6rem;">🪪</span> KYC Information</div>
                    <a href="{{ route('kyc.edit') }}" class="btn btn-sm btn-warning fw-semibold shadow-sm">
                        ✍️ Edit KYC
                    </a>
                </div>

                <div class="card-body row g-3">
                    <div class="col-md-6"><strong>Member ID:</strong> {{ $user->memberId }}</div>
                    <div class="col-md-6"><strong>Name:</strong> {{ $user->name ?? '' }}</div>
                    <div class="col-md-6"><strong>Email:</strong> {{ $user->email ?? '' }}</div>
                    <div class="col-md-6"><strong>Country:</strong> {{ $user->country ?? '' }}</div>
                    <div class="col-md-6"><strong>Phone:</strong> {{ $user->phone ?? '' }}</div>
                    <div class="col-md-6"><strong>UPI:</strong> {{ $user->upi ?? '' }}</div>
                    <div class="col-md-6"><strong>Joined On:</strong> {{ $user->created_at->format('d-M-Y') }}</div>
                    <div class="col-md-6"><strong>Updated On:</strong> {{ $user->updated_at->format('d-M-Y') }}</div>
                    <div class="col-md-6"><strong>Epin:</strong> {{ $user->epin ?? '' }}</div>
                    <div class="col-md-6"><strong>Nominee Name:</strong> {{ $kyc->nominee_name ?? '' }}</div>
                    <div class="col-md-6"><strong>Relation:</strong> {{ $kyc->relation ?? '' }}</div>
                    <div class="col-md-6"><strong>Account Holder:</strong> {{ $kyc->account_holder_name ?? '' }}</div>
                    <div class="col-md-6"><strong>Account Number:</strong> {{ $kyc->account_number ?? '' }}</div>
                    <div class="col-md-6"><strong>IFSC Code:</strong> {{ $kyc->ifsc_code ?? '' }}</div>
                    <div class="col-md-6"><strong>Bank Name:</strong> {{ $kyc->bank_name ?? '' }}</div>
                    <div class="col-md-6"><strong>Branch Name:</strong> {{ $kyc->branch_name ?? '' }}</div>
                    <div class="col-md-6"><strong>Aadhaar Number:</strong> {{ $kyc->aadhaar_number ?? '' }}</div>
                    <div class="col-md-6"><strong>PAN Number:</strong> {{ $kyc->pan_number ?? '' }}</div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

