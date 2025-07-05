{{-- 

@extends('master.layout')
@section('title', 'My KYC')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-12">

            <h2 class="mb-4 text-center fw-bold text-primary">🧾 My KYC Details</h2>

            @if(session('success'))
                <div class="alert alert-success text-center fw-bold">{{ session('success') }}</div>
            @endif

            <!-- ✅ Registration Data Preview -->
            <div class="card mb-5 shadow-lg border-0">
                <div class="card-header bg-dark text-white fw-semibold">
                    🔒 Registered Information
                </div>
                <div class="card-body row g-3">
                    <div class="col-md-6"><strong>ID:</strong> {{ $user->id }}</div>
                    <div class="col-md-6"><strong>Name:</strong> {{ $user->name }}</div>
                    <div class="col-md-6"><strong>Email:</strong> {{ $user->email }}</div>
                    <div class="col-md-6"><strong>Country:</strong> {{ $user->country }}</div>
                    <div class="col-md-6"><strong>Phone:</strong> {{ $user->phone }}</div>
                    <div class="col-md-6"><strong>UPI:</strong> {{ $user->upi }}</div>
                    <div class="col-md-6"><strong>Epin:</strong> {{ $user->epin }}</div>
                    <div class="col-md-6"><strong>Lcount:</strong> {{ $user->Lcount }}</div>
                    <div class="col-md-6"><strong>Rcount:</strong> {{ $user->Rcount }}</div>
                    <div class="col-md-6"><strong>Joined On:</strong> {{ $user->created_at->format('d-M-Y') }}</div>
                </div>
            </div>

            <!-- ✅ KYC Form -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white fw-semibold">
                    ✍️ Fill or Update Your KYC
                </div>
                <form method="POST" action="{{ route('kyc.update') }}" class="card-body row g-4">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ $user->id }}">

                    <div class="col-md-6">
                        <label class="form-label">Nominee Name</label>
                        <input type="text" name="nominee_name" class="form-control shadow-sm" value="{{ $kyc->nominee_name ?? '' }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Relation</label>
                        <input type="text" name="relation" class="form-control shadow-sm" value="{{ $kyc->relation ?? '' }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Account Holder Name</label>
                        <input type="text" name="account_holder_name" class="form-control shadow-sm" value="{{ $kyc->account_holder_name ?? '' }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Account Number</label>
                        <input type="text" name="account_number" class="form-control shadow-sm" value="{{ $kyc->account_number ?? '' }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">IFSC Code</label>
                        <input type="text" name="ifsc_code" class="form-control shadow-sm" value="{{ $kyc->ifsc_code ?? '' }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Bank Name</label>
                        <input type="text" name="bank_name" class="form-control shadow-sm" value="{{ $kyc->bank_name ?? '' }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Branch Name</label>
                        <input type="text" name="branch_name" class="form-control shadow-sm" value="{{ $kyc->branch_name ?? '' }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Aadhaar Number</label>
                        <input type="text" name="aadhaar_number" class="form-control shadow-sm" value="{{ $kyc->aadhaar_number ?? '' }}">
                    </div>

                    <div class="col-12 text-center mt-3">
                        <button type="submit" class="btn btn-success px-4 py-2 fw-semibold shadow-sm">
                            Update My KYC
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection
 --}}





{{-- 
 @extends('master.layout')
@section('title', 'My KYC')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <h2 class="mb-4 text-center fw-bold text-primary">🧾 My KYC Details</h2>

            @if(session('success'))
                <div class="alert alert-success text-center fw-bold">{{ session('success') }}</div>
            @endif

            <!-- ✅ Registration Data Preview -->
            <div class="card mb-5 shadow-lg border-0">
                <div class="card-header bg-dark text-white fw-semibold">
                    🔒 Registered Information
                </div>
                <div class="card-body row g-3">
                    <div class="col-md-6"><strong>ID:</strong> {{ $user->id }}</div>
                    <div class="col-md-6"><strong>Name:</strong> {{ $user->name ?? '' }}</div>
                    <div class="col-md-6"><strong>Email:</strong> {{ $user->email ?? '' }}</div>
                    <div class="col-md-6"><strong>Country:</strong> {{ $user->country ?? '' }}</div>
                    <div class="col-md-6"><strong>Phone:</strong> {{ $user->phone ?? '' }}</div>
                    <div class="col-md-6"><strong>UPI:</strong> {{ $user->upi ?? '' }}</div>
                    <div class="col-md-6"><strong>Epin:</strong> {{ $user->epin ?? '' }}</div>
                    <div class="col-md-6"><strong>Lcount:</strong> {{ $user->Lcount ?? '' }}</div>
                    <div class="col-md-6"><strong>Rcount:</strong> {{ $user->Rcount ?? '' }}</div>
                    <div class="col-md-6"><strong>Joined On:</strong> {{ $user->created_at->format('d-M-Y') }}</div>
                </div>
            </div>

            <!-- ✅ Edit Button -->
            <div class="text-center">
                <a href="{{ route('kyc.edit') }}" class="btn btn-primary px-4 py-2 fw-semibold shadow-sm">
                    ✍️ Edit KYC
                </a>
            </div>

        </div>
    </div>
</div>
@endsection --}}

{{-- 

@extends('master.layout')
@section('title', 'My KYC')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <h2 class="mb-4 text-center fw-bold text-primary">🧾 My KYC Details</h2>

            @if(session('success'))
                <div class="alert alert-success text-center fw-bold">{{ session('success') }}</div>
            @endif

            <!-- ✅ Registered User Info -->
            <div class="card mb-4 shadow-lg border-0">
<div class="card-header bg-dark text-white fw-semibold">
    <span style="font-size:1.6rem;">🪪</span> KYC Information
</div>

                <div class="card-body row g-3">
                    <div class="col-md-6"><strong>Member ID:</strong> {{ $user->memberId }}</div>
                    <div class="col-md-6"><strong>Name:</strong> {{ $user->name ?? '' }}</div>
                    <div class="col-md-6"><strong>Email:</strong> {{ $user->email ?? '' }}</div>
                    <div class="col-md-6"><strong>Country:</strong> {{ $user->country ?? '' }}</div>
                    <div class="col-md-6"><strong>Phone:</strong> {{ $user->phone ?? '' }}</div>
                    <div class="col-md-6"><strong>UPI:</strong> {{ $user->upi ?? '' }}</div>
                    <div class="col-md-6"><strong>Epin:</strong> {{ $user->epin ?? '' }}</div>
                    <div class="col-md-6"><strong>Joined On:</strong> {{ $user->created_at->format('d-M-Y') }}</div>
                    <div class="col-md-6"><strong>Nominee Name:</strong> {{ $kyc->nominee_name ?? '' }}</div>
                    <div class="col-md-6"><strong>Relation:</strong> {{ $kyc->relation ?? '' }}</div>
                    <div class="col-md-6"><strong>Account Holder:</strong> {{ $kyc->account_holder_name ?? '' }}</div>
                    <div class="col-md-6"><strong>Account Number:</strong> {{ $kyc->account_number ?? '' }}</div>
                    <div class="col-md-6"><strong>IFSC Code:</strong> {{ $kyc->ifsc_code ?? '' }}</div>
                    <div class="col-md-6"><strong>Bank Name:</strong> {{ $kyc->bank_name ?? '' }}</div>
                    <div class="col-md-6"><strong>Branch Name:</strong> {{ $kyc->branch_name ?? '' }}</div>
                    <div class="col-md-6"><strong>Aadhaar Number:</strong> {{ $kyc->aadhaar_number ?? '' }}</div>
                </div>
            </div>

         

            <!-- ✅ Edit Button -->
            <div class="text-center">
                <a href="{{ route('kyc.edit') }}" class="btn btn-primary px-4 py-2 fw-semibold shadow-sm">
                    ✍️ Edit KYC
                </a>
            </div>

        </div>
    </div>
</div>
@endsection --}}



@extends('master.layout')
@section('title', 'My KYC')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <h2 class="mb-4 text-center fw-bold text-primary">🧾 My KYC Details</h2>

            @if(session('success'))
                <div class="alert alert-success text-center fw-bold">{{ session('success') }}</div>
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
                    <div class="col-md-6"><strong>Pan Cart Number:</strong> {{ $kyc->pan_number ?? '' }}</div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

