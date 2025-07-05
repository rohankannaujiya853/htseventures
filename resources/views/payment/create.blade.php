{{--  @extends('master.layout')

@section('title', 'Payment Form')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="card shadow border-0 rounded-4">
                <div class="card-header bg-white text-center border-bottom-0">
                    <h3 class="fw-bold text-dark">
                        💸 Make Your Referral Payment
                    </h3>
                    <p class="text-muted mt-1">Please confirm referral details and fill your transaction information.</p>
                </div>

                <div class="card-body bg-white">

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('payment.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-4">

                            <!-- ✅ Member ID (Auto) -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-id-badge me-1"></i> Member ID</label>
                                <input type="text" name="member_id" class="form-control shadow-sm rounded-3" value="{{ auth()->user()->member_id }}" readonly>
                            </div>

                            <!-- ✅ Referral Number -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-user-friends me-1"></i> Referral ID</label>
                                <input type="text" name="referral_number" class="form-control shadow-sm rounded-3" value="{{ $referral->member_id ?? 'N/A' }}" readonly>
                            </div>

                            <!-- ✅ UPI Number -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-university me-1"></i> UPI Number</label>
                                <input type="text" class="form-control shadow-sm rounded-3" value="{{ $referral->upi_number ?? 'N/A' }}" readonly>
                            </div>

                            <!-- ✅ Phone -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-phone me-1"></i> Phone</label>
                                <input type="text" class="form-control shadow-sm rounded-3" value="{{ $referral->phone ?? 'N/A' }}" readonly>
                            </div>

                            <!-- ✅ Account Holder Name -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-user me-1"></i> Account Holder</label>
                                <input type="text" class="form-control shadow-sm rounded-3" value="{{ $referral->account_holder ?? 'N/A' }}" readonly>
                            </div>

                            <!-- ✅ Account Number -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-hashtag me-1"></i> Account Number</label>
                                <input type="text" class="form-control shadow-sm rounded-3" value="{{ $referral->account_number ?? 'N/A' }}" readonly>
                            </div>

                            <!-- ✅ IFSC Code -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-code me-1"></i> IFSC Code</label>
                                <input type="text" class="form-control shadow-sm rounded-3" value="{{ $referral->ifsc_code ?? 'N/A' }}" readonly>
                            </div>

                            <!-- ✅ Bank Name -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-bank me-1"></i> Bank Name</label>
                                <input type="text" class="form-control shadow-sm rounded-3" value="{{ $referral->bank_name ?? 'N/A' }}" readonly>
                            </div>

                            <!-- ✅ Transaction ID -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-exchange-alt me-1"></i> Transaction ID</label>
                                <input type="text" name="transaction_id" class="form-control shadow-sm rounded-3" placeholder="Enter Transaction ID" required>
                            </div>

                            <!-- ✅ Amount -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-rupee-sign me-1"></i> Amount (₹)</label>
                                <input type="number" step="0.01" name="amount" class="form-control shadow-sm rounded-3" placeholder="Enter Amount" required>
                            </div>

                            <!-- ✅ Screenshot Upload -->
                            <div class="col-md-12">
                                <label class="form-label fw-semibold"><i class="fas fa-file-upload me-1"></i> Upload Screenshot</label>
                                <input type="file" name="screenshot" class="form-control shadow-sm rounded-3" accept="image/*" onchange="previewImage(event)" required>
                            </div>

                            <!-- ✅ Preview -->
                            <div class="text-center mt-4">
                                <img id="preview" src="#" alt="Image Preview"
                                    style="max-width: 300px; display: none; border: 1px solid #dee2e6; padding: 6px; border-radius: 10px;">
                            </div>

                            <!-- ✅ Submit -->
                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill shadow">
                                    <i class="fas fa-paper-plane me-1"></i> Submit Payment
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- 🔁 Image Preview -->
<script>
    function previewImage(event) {
        const input = event.target;
        const reader = new FileReader();
        reader.onload = function () {
            const img = document.getElementById('preview');
            img.src = reader.result;
            img.style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    }
</script>
@endsection  --}}

@extends('master.layout')

@section('title', 'Payment Form')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="card shadow border-0 rounded-4">
                <div class="card-header bg-white text-center border-bottom-0">
                    <h3 class="fw-bold text-dark">
                        💸 Make Your Referral Payment
                    </h3>
                    <p class="text-muted mt-1">Please confirm referral details and fill your transaction information.</p>
                </div>

                <div class="card-body bg-white">

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('payment.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-4">

                            <!-- ✅ Member ID (readonly) -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-id-badge me-1"></i> Member ID</label>
                                <input type="text" name="memberId" class="form-control shadow-sm rounded-3" value="{{ $user->memberId}}" readonly>
                            </div>

                            <!-- ✅ Referral ID (readonly) -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-user-friends me-1"></i> Referral ID</label>
                                <input type="text" name="SponsorId" class="form-control shadow-sm rounded-3" value="{{ $user->SponsorId ?? 'N/A' }}" readonly>
                            </div>

                            <!-- ✅ UPI (from referral) -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-university me-1"></i> UPI Number</label>
                                <input type="text" class="form-control shadow-sm rounded-3" value="{{ $referral->upi ?? 'N/A' }}" readonly>
                            </div>

                            <!-- ✅ Phone (from referral) -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-phone me-1"></i> Phone</label>
                                <input type="text" class="form-control shadow-sm rounded-3" value="{{ $referral->phone ?? 'N/A' }}" readonly>
                            </div>

                            <!-- ✅ Account Holder
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-user me-1"></i> Account Holder</label>
                                <input type="text" class="form-control shadow-sm rounded-3" value="{{ $kyc->account_holder_name ?? 'N/A' }}" readonly>
                            </div>

                            <!-- ✅ Account Number -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-hashtag me-1"></i> Account Number</label>
                                <input type="text" class="form-control shadow-sm rounded-3" value="{{ $kyc->account_number ?? 'N/A' }}" readonly>
                            </div>

                            <!-- ✅ IFSC Code -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-code me-1"></i> IFSC Code</label>
                                <input type="text" class="form-control shadow-sm rounded-3" value="{{ $kyc->ifsc_code ?? 'N/A' }}" readonly>
                            </div>

                            <!-- ✅ Bank Name -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-bank me-1"></i> Bank Name</label>
                                <input type="text" class="form-control shadow-sm rounded-3" value="{{ $kyc->bank_name ?? 'N/A' }}" readonly>
                            </div>

                            <!-- ✅ Transaction ID -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-exchange-alt me-1"></i> Transaction ID</label>
                                <input type="text" name="transaction_id" class="form-control shadow-sm rounded-3" placeholder="Enter Transaction ID" required>
                            </div>

                            <!-- ✅ Amount -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-rupee-sign me-1"></i> Amount (₹)</label>
                                <input type="number" step="0.01" name="amount" class="form-control shadow-sm rounded-3" placeholder="Enter Amount" required>
                            </div>

                            <!-- ✅ Screenshot Upload -->
                            <div class="col-md-12">
                                <label class="form-label fw-semibold"><i class="fas fa-file-upload me-1"></i> Upload Screenshot</label>
                                <input type="file" name="screenshot" class="form-control shadow-sm rounded-3" accept="image/*" onchange="previewImage(event)" required>
                            </div>

                            <!-- ✅ Preview -->
                            <div class="text-center mt-4">
                                <img id="preview" src="#" alt="Image Preview"
                                     style="max-width: 300px; display: none; border: 1px solid #dee2e6; padding: 6px; border-radius: 10px;">
                            </div>

                            <!-- ✅ Submit -->
                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill shadow">
                                    <i class="fas fa-paper-plane me-1"></i> Submit Payment
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- 🔁 Image Preview -->
<script>
    function previewImage(event) {
        const input = event.target;
        const reader = new FileReader();
        reader.onload = function () {
            const img = document.getElementById('preview');
            img.src = reader.result;
            img.style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    }
</script>
@endsection

