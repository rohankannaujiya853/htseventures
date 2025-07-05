@extends('master.layout')
@section('title', 'Upline Payment')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="card shadow border-0 rounded-4">
                <div class="card-header text-center bg-white border-bottom-0">
                    <h3 class="fw-bold text-dark">💸 Pay Your Upline</h3>
                    <p class="text-muted">Please verify upline details and submit your transaction below.</p>
                </div>

                <div class="card-body">

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    {{--  <form action="{{ route('upline.payment.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label">Member ID</label>
                                <input type="text" name="memberId" value="{{ $user->memberId }}" class="form-control" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Upline ID</label>
                                <input type="text" name="uplineId" value="{{ $user->upline ?? 'N/A' }}" class="form-control" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Upline UPI</label>
                                <input type="text" class="form-control" value="{{ $upline->upi ?? 'N/A' }}" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Transaction ID</label>
                                <input type="text" name="transaction_id" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Amount</label>
                                <input type="number" name="amount" class="form-control" required>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Upload Screenshot</label>
                                <input type="file" name="screenshot" class="form-control" required>
                            </div>

                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-success px-5 rounded-pill">Submit Upline Payment</button>
                            </div>
                        </div>
                    </form>  --}}

                     <form action="{{ route('upline.payment.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-4">

                            <!-- ✅ Member ID -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-id-badge me-1"></i> Member ID</label>
                                <input type="text" name="memberId" class="form-control shadow-sm" value="{{ $user->memberId }}" readonly>
                            </div>

                            <!-- ✅ Upline ID -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-user-alt me-1"></i> Upline ID</label>
                                <input type="text" name="uplineId" class="form-control shadow-sm" value="{{ $user->upline ?? 'N/A' }}" readonly>
                            </div>

                            <!-- ✅ UPI Number -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-university me-1"></i> UPI Number</label>
                                <input type="text" class="form-control shadow-sm" value="{{ $upline->upi ?? 'N/A' }}" readonly>
                            </div>

                            <!-- ✅ Phone -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-phone me-1"></i> Phone</label>
                                <input type="text" class="form-control shadow-sm" value="{{ $upline->phone ?? 'N/A' }}" readonly>
                            </div>

                            <!-- ✅ Account Holder Name -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-user me-1"></i> Account Holder</label>
                                <input type="text" class="form-control shadow-sm" value="{{ $kyc->account_holder_name ?? 'N/A' }}" readonly>
                            </div>

                            <!-- ✅ Account Number -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-hashtag me-1"></i> Account Number</label>
                                <input type="text" class="form-control shadow-sm" value="{{ $kyc->account_number ?? 'N/A' }}" readonly>
                            </div>

                            <!-- ✅ IFSC Code -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-code me-1"></i> IFSC Code</label>
                                <input type="text" class="form-control shadow-sm" value="{{ $kyc->ifsc_code ?? 'N/A' }}" readonly>
                            </div>

                            <!-- ✅ Bank Name -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-bank me-1"></i> Bank Name</label>
                                <input type="text" class="form-control shadow-sm" value="{{ $kyc->bank_name ?? 'N/A' }}" readonly>
                            </div>

                            <!-- ✅ Transaction ID -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-exchange-alt me-1"></i> Transaction ID</label>
                                <input type="text" name="transaction_id" class="form-control shadow-sm" placeholder="Enter Transaction ID" required>
                            </div>

                            <!-- ✅ Amount -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"><i class="fas fa-rupee-sign me-1"></i> Amount (₹)</label>
                                <input type="number" name="amount" class="form-control shadow-sm" placeholder="Enter Amount" required>
                            </div>

                            <!-- ✅ Screenshot Upload -->
                            <div class="col-md-12">
                                <label class="form-label fw-semibold"><i class="fas fa-file-upload me-1"></i> Upload Screenshot</label>
                                <input type="file" name="screenshot" class="form-control shadow-sm" accept="image/*" onchange="previewImage(event)" required>
                            </div>

                            <!-- ✅ Image Preview -->
                            <div class="text-center mt-4">
                                <img id="preview" src="#" alt="Image Preview"
                                     style="max-width: 300px; display: none; border: 1px solid #ccc; padding: 6px; border-radius: 10px;">
                            </div>

                            <!-- ✅ Submit -->
                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-success px-5 rounded-pill">
                                    <i class="fas fa-paper-plane me-1"></i> Submit Upline Payment
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
