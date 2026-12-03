@extends('master.layout')
@section('title', 'Send Wallet to Admin')

@section('content')
    <!-- Poppins Font & Custom Styles -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #e0f7fa, #ffffff);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.6);
            border-radius: 1.5rem;
            backdrop-filter: blur(14px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .form-control[readonly] {
            background-color: #f8f9fa;
            color: #6c757d;
            font-weight: 500;
        }

        .balance-pill {
            background-color: #d4edda;
            color: #155724;
            font-weight: 600;
            padding: 0.4rem 1rem;
            border-radius: 50px;
            font-size: 0.9rem;
            display: inline-block;
        }

        .submit-btn {
            background: linear-gradient(90deg, #007bff, #00c6ff);
            color: white;
            font-weight: 600;
            padding: 12px;
            width: 100%;
            border: none;
            border-radius: 10px;
            transition: 0.3s ease-in-out;
        }

        .submit-btn:hover {
            background: linear-gradient(90deg, #0056b3, #009acd);
        }

        .wallet-float-icon {
            position: absolute;
            top: -20px;
            right: -20px;
            background-color: #e3f2fd;
            border-radius: 50%;
            padding: 14px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .subtle-bg {
            background: url('https://www.transparenttextures.com/patterns/wavecut.png');
        }

        .back-btn {
            border-radius: 30px;
            border: 1px solid #007bff;
            padding: 6px 16px;
            font-size: 0.9rem;
            margin-left: 5px;
            color: #007bff;
            text-decoration: none;
            transition: all 0.3s ease-in-out;
        }

        .back-btn:hover {
            background-color: #007bff;
            color: white;
        }

        @media (min-width: 768px) {
            .input-row {
                display: flex;
                gap: 20px;
            }

            .input-row .form-group {
                flex: 1;
            }
        }
    </style>

    <div class="container p-0 py-4 subtle-bg">
        <div class="mb-3">
            <a href="{{ route('wallet.index') }}" class="back-btn">
                ← Back to Wallet
            </a>
        </div>

        <div class="position-relative mx-auto" style="max-width: 700px;">
            <!-- Glass Card -->
            <div class="glass-card p-3 mt-4">
                <h3 class="mb-4 fw-bold text-primary">🚀 Send Wallet Balance to Admin</h3>

                <form action="{{ route('wallet.send.to.admin') }}" method="POST">
                    @csrf

                    <div class="input-row">
                        <div class="form-group mb-3">
                            <label>Member ID</label>
                            <input type="text" class="form-control" value="{{ $user->memberId }}" readonly>
                        </div>

                        <div class="form-group mb-3">
                            <label>Member Name</label>
                            <input type="text" class="form-control" value="{{ $user->name }}" readonly>
                        </div>
                    </div>



                     <!-- Bank Account Details -->
                    <div class="form-group">
                        <label style="font-size:18px; font-weight:600; color:#4F46E5; margin-bottom:12px; display:block;">
                            <i class="fas fa-university"></i> Bank Account Details
                        </label>
                        <div
                            style="
                                    background: #F9FAFB;
                                    border: 1px solid #E5E7EB;
                                    border-radius: 10px;
                                    padding: 20px;
                                    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
                                    display: flex;
                                    flex-wrap: wrap;
                                    gap: 20px;
                                ">
                                                        <!-- Left Side: Account Details -->
                            <div style="flex:1 1 250px;">
                                <p style="margin:10px 0; font-size:16px; color:#374151; line-height:1.6;">
                                    <strong>Account holder's Name:</strong><br>
                                    <span style="color:#111827;">HTSE VENTURES PVT LTD</span>
                                </p>
                                <p style="margin:10px 0; font-size:16px; color:#374151; line-height:1.6;">
                                    <strong>Account Number:</strong><br>
                                    <span style="color:#111827;">603001010050873</span>
                                </p>
                                <p style="margin:10px 0; font-size:16px; color:#374151; line-height:1.6;">
                                    <strong>IFSC code:</strong><br>
                                    <span style="color:#111827;">UBIN0560308</span>
                                </p>
                            </div>

                            <!-- Right Side: QR Code -->
                            <div style="flex:1 1 160px; text-align:center; max-width:200px; margin:0 auto;">
                                @include('partials.qr_image', ['type' => 'main', 'alt' => 'QR Code'])
                                <p style="font-size:14px; color:#6B7280; margin-top:8px;">Scan to Pay</p>
                            </div>
                        </div>
                    </div>




                    <div class="form-group mb-3">
                        <label>Amount to Send</label>
                        <input type="number" name="amount" id="withdrawAmount"
                            class="form-control fw-semibold text-success" placeholder="Enter amount to send"
                            max="{{ $wallet->balance ?? 0 }}" min="{{ $minWithdrawal }}" required>
                        <small class="text-muted d-block mt-1">Minimum withdrawal is ₹{{ number_format($minWithdrawal, 2) }}. TDS {{ $tdsPercent }}% and admin charge {{ $adminPercent }}%.</small>
                        <div class="mt-2">
                            <span class="balance-pill">Available Balance: ₹{{ $wallet->balance ?? 0 }}</span>
                        </div>
                    </div>



                    <!-- ✅ Preview Section -->
                    <div id="deductionsPreview" class="mt-3 p-3 border rounded bg-light d-none">
                        <h6 class="fw-bold">Breakdown</h6>
                        <p class="mb-1">TDS (5%): <span id="tdsAmount">₹0</span></p>
                        <p class="mb-1">Admin Charges (5%): <span id="adminCharge">₹0</span></p>
                        <p class="mb-1 fw-bold">Net Payable: <span id="netPayable">₹0</span></p>
                    </div>

                    <button type="submit" class="submit-btn mt-4">
                        Send to Admin
                    </button>
                </form>
            </div>
        </div>
    </div>



    <script>
        document.getElementById('withdrawAmount').addEventListener('input', function() {
            let amount = parseFloat(this.value) || 0;
            let tds = amount * {{ $tdsPercent }} / 100;
            let admin = amount * {{ $adminPercent }} / 100;
            let net = amount - (tds + admin);

            document.getElementById('tdsAmount').textContent = '₹' + tds.toFixed(2);
            document.getElementById('adminCharge').textContent = '₹' + admin.toFixed(2);
            document.getElementById('netPayable').textContent = '₹' + net.toFixed(2);

            document.getElementById('deductionsPreview').classList.remove('d-none');
        });
    </script>


@endsection
