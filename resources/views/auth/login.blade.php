<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

    <style>
        body {
            background: #f7f7f7;
            font-family: 'Poppins', sans-serif;
            background-image: url('{{ asset('assets/images/register_bg.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .form-container {
            width: 100%;
            max-width: 500px;
            background-color: #ffffff;
            padding: 40px 30px;
            border-top: 7px solid #F52549;
            border-bottom: 7px solid #F52549;
            border-radius: 25px;
            box-shadow: 0 5px 25px #f5254846;
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-title {
            font-weight: 700;
            color: #343a40;
        }

        .form-subtitle {
            font-size: 0.9rem;
            color: #6b7280;
        }

        .form-group {
            position: relative;
            margin-bottom: 25px;
        }

        .form-group .emoji-icon {
            position: absolute;
            top: 10px;
            left: 12px;
        }

        .form-group input {
            padding-left: 36px;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: #6b7280;
            font-size: 0.85rem;
            font-weight: 600;
            padding: 0;
            cursor: pointer;
        }

        .form-group input[name="password"] {
            padding-right: 58px;
        }

        .submit-btn {
            background-color: #F52549;
            color: #fff;
            font-weight: 600;
            padding: 12px;
            border-radius: 8px;
            width: 100%;
            border: none;
        }

        .submit-btn:hover {
            background-color: #a51029;
        }

        .form-footer {
            text-align: left;
            margin-top: 20px;
        }

        .form-footer a {
            color: #F52549;
            font-weight: 500;
            text-decoration: none;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }

        /* ---- Registration Modal ---- */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.6);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .modal-content {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            max-width: 450px;
            width: 90%;
            text-align: center;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.3);
            position: relative;
            animation: fadeInUp 0.4s ease;
        }

        .modal-header h3 {
            font-weight: 700;
            color: #28a745;
        }

        .modal-close-btn {
            position: absolute;
            top: 10px;
            right: 15px;
            border: none;
            background: transparent;
            font-size: 22px;
            cursor: pointer;
        }

        .info-box {
            text-align: left;
            margin-top: 15px;
        }

        .info-label {
            font-weight: 600;
            margin-bottom: 4px;
        }

        .copy-container {
            display: flex;
            align-items: center;
        }

        .copy-input {
            border: 1px solid #ddd;
            padding: 6px 10px;
            border-radius: 6px;
            width: 100%;
            margin-right: 8px;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <div class="form-container" id="formBox">
        <div class="form-header">
            <h2 class="form-title">Login</h2>
            <p class="form-subtitle">Login to your account</p>
        </div>

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf
            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" id="alertBox">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Success Message --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" id="alertBox">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error Message --}}
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" id="alertBox">
                    {{ session('error') }}
                </div>
            @endif


            @if (session('inactive_popup'))
                <script>
                    document.addEventListener("DOMContentLoaded", function() {
                        let memberId = @json(session('inactive_memberId'));
                        let package = @json(session('inactive_package'));
                        showInactivePopup(memberId, package);
                    });

                    function showInactivePopup(memberId, package) {
                        const modalHTML = `
        <div class="modal-overlay" id="inactiveModal" style="
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.6); display: flex; justify-content: center; align-items: center;
            z-index: 9999; padding: 15px;
        ">
            <div class="modal-content" style="
                background: #ffffff;
                border-radius: 15px;
                width: 100%;
                max-width: 500px;
                padding: 30px 25px;
                box-shadow: 0 8px 30px rgba(0,0,0,0.2);
                animation: fadeInUp 0.5s ease;
                overflow: hidden;
            ">
                <!-- Close Button -->
                <button onclick="closeInactiveModal()" style="
                    position: absolute; top: 15px; right: 20px; background: transparent; border: none;
                    font-size: 24px; cursor: pointer; color: #6B7280;
                ">×</button>

                <!-- Header -->
                <div style="text-align: center; margin-bottom: 20px;">
                    <h3 style="color: #EF4444; font-weight: 700; font-size: 22px; margin-bottom: 10px;">⚠️ Account Inactive</h3>
                    <p style="font-size: 15px; color: #374151; line-height: 1.5;">
                        Your account is currently inactive. <br>
                        Please complete payment for <strong style="color:#4F46E5;"> Selected Package </strong> <strong style="color:green;"> ${package}</strong> to activate your account.
                    </p>
                </div>

                <!-- Bank Account Details -->
                <div style="
                    background: #F9FAFB;
                    border: 1px solid #E5E7EB;
                    border-radius: 12px;
                    padding: 20px;
                    display: flex;
                    flex-wrap: wrap;
                    gap: 20px;
                    align-items: center;
                    justify-content: space-between;
                ">
                    <!-- Left Side: Account Details -->
                    <div style="flex: 1 1 250px;">
                        <p style="margin: 6px 0; font-size: 15px; color:#111827;"><strong>Account holder's Name:</strong> HTSE VENTURES PVT LTD</p>
                        <p style="margin: 6px 0; font-size: 15px; color:#111827;"><strong>Account Number:</strong> 603001010050873</p>
                        <p style="margin: 6px 0; font-size: 15px; color:#111827;"><strong>IFSC Code:</strong> UBIN0560308</p>
                    </div>

                    <!-- Right Side: QR Code -->
                    <div style="flex: 1 1 140px; text-align: center; max-width: 180px; margin: 0 auto;">
                        @include('partials.qr_image', ['type' => 'main', 'alt' => 'QR Code', 'style' => 'width:140px;max-width:100%;height:auto;border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,0.1);object-fit:contain;'])
                        <p style="font-size: 13px; color:#6B7280; margin-top:6px;">Scan to Pay</p>
                    </div>
                </div>

                <!-- Close Button -->
                <button onclick="closeInactiveModal()" style="
                    margin-top: 25px;
                    width: 100%;
                    background: #4F46E5;
                    color: #fff;
                    padding: 12px 0;
                    font-size: 16px;
                    font-weight: 600;
                    border: none;
                    border-radius: 10px;
                    cursor: pointer;
                    transition: 0.3s;
                " onmouseover="this.style.background='#4338CA'" onmouseout="this.style.background='#4F46E5'">
                    Login & Pay Now
                </button>
            </div>
        </div>

        <style>
            @keyframes fadeInUp {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }

            /* Responsive adjustments */
            @media (max-width: 480px) {
                .modal-content {
                    padding: 20px 15px !important;
                }
                .modal-content img {
                    width: 120px !important;
                    height: 120px !important;
                }
            }
        </style>
    `;
                        document.body.insertAdjacentHTML('beforeend', modalHTML);
                    }

                    function closeInactiveModal() {
                        document.getElementById('inactiveModal').remove();
                    }
                </script>
            @endif


            <div class="form-group">
                <span class="emoji-icon">👤</span>
                <input type="text" name="memberId" class="form-control" placeholder="Enter Member ID"
                    value="{{ old('memberId') }}" required>
            </div>

            <div class="form-group">
                <span class="emoji-icon">🔒</span>
                <input type="password" name="password" id="loginPassword" class="form-control" placeholder="Enter Password" required>
                <button type="button" class="password-toggle" id="toggleLoginPassword" aria-label="Show password">Show</button>
            </div>

            <div class="form-group form-check d-flex align-items-center">
                <input type="checkbox" class="form-check-input mr-2" name="remember" id="remember"
                    {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label mb-0 d-flex align-items-center" for="remember">
                    Remember me <span style="margin-left: 8px;">🔔</span>
                </label>
            </div>

            <button type="submit" class="submit-btn">Login →</button>
            <script>
                document.getElementById('toggleLoginPassword').addEventListener('click', function () {
                    const input = document.getElementById('loginPassword');
                    const showing = input.type === 'text';
                    input.type = showing ? 'password' : 'text';
                    this.textContent = showing ? 'Show' : 'Hide';
                    this.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
                });
            </script>

            <div class="form-footer mt-3">
                Don’t have an account? <a href="{{ route('register.show') }}">Register here</a>
            </div>
        </form>
    </div>

    <script>
        gsap.from("#formBox", {
            duration: 1.2,
            opacity: 0,
            y: 40,
            ease: "power2.out"
        });
        gsap.from("#formBox .form-group, .submit-btn, .form-footer", {
            duration: 0.8,
            y: 30,
            autoAlpha: 0,
            stagger: 0.2,
            delay: 0.3
        });

        // Auto-hide alert after 5 seconds
        setTimeout(() => {
            const alertBox = document.getElementById('alertBox');
            if (alertBox) {
                gsap.to(alertBox, {
                    duration: 1,
                    opacity: 0,
                    height: 0,
                    margin: 0,
                    padding: 0,
                    onComplete: () => alertBox.remove()
                });
            }
        }, 5000);
    </script>

    {{-- Registration Success Popup --}}
    @if (session('registration_popup'))
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                let name = @json(session('registered_name'));
                let memberId = @json(session('registered_memberId'));
                let password = @json(session('registered_password'));
                showRegistrationModal(name, memberId, password);
            });

            function showRegistrationModal(name, memberId, password) {
                const modalHTML = `
        <div class="modal-overlay" id="registrationModal">
            <div class="modal-content">
                <button class="modal-close-btn" onclick="closeRegistrationModal()">×</button>
                <div class="modal-header">
                    <h3>🎉 Registration Successful!</h3>
                </div>

                <div class="info-box">
                    <div class="info-label">👤 Name</div>
                    <div>${name}</div>
                </div>

                <div class="info-box member-id">
                    <div class="info-label">🆔 Member ID</div>
                    <div class="copy-container">
                        <input type="text" id="memberIdCopy" class="copy-input" value="${memberId}" readonly>
                        <button class="btn btn-sm btn-primary" onclick="copyToClipboard('memberIdCopy')">📋 Copy</button>
                    </div>
                </div>

                <div class="info-box password">
                    <div class="info-label">🔑 Password</div>
                    <div class="copy-container">
                        <input type="text" id="passwordCopy" class="copy-input" value="${password}" readonly>
                        <button class="btn btn-sm btn-warning" onclick="copyToClipboard('passwordCopy')">📋 Copy</button>
                    </div>
                </div>

                <div class="alert alert-warning mt-3 text-left">
                    📸 <strong>Important:</strong> Please save this information securely.<br>
                    You'll need your Member ID and Password to login.
                </div>

                <button onclick="closeRegistrationModal()" class="btn btn-success btn-block mt-3">
                    Continue to Login →
                </button>
            </div>
        </div>
    `;
                document.body.insertAdjacentHTML('beforeend', modalHTML);
            }

            function copyToClipboard(elementId) {
                const element = document.getElementById(elementId);
                element.select();
                element.setSelectionRange(0, 99999);
                document.execCommand('copy');
                let btn = element.nextElementSibling;
                let original = btn.innerHTML;
                btn.innerHTML = "✅ Copied!";
                setTimeout(() => btn.innerHTML = original, 2000);
            }

            function closeRegistrationModal() {
                document.getElementById('registrationModal').remove();
                window.location.href = "{{ route('login.index') }}";
            }
        </script>
    @endif



</body>

</html>
