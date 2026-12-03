<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Registration Form</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- ✅ jQuery FULL version (must be above any custom JS using $.ajax) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

    <style>
        body {
            background: #f7f7f7;
            font-family: 'Poppins', sans-serif;
            margin-bottom: 3rem;
            background-image: url('{{ asset('assets/images/register_bg.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .form-container {
            max-width: 800px;
            margin: auto;
            margin-top: 80px;
            background-color: #ffffff;
            padding: 40px 30px;
            border-top: 10px solid #F52549;
            border-bottom: 10px solid #F52549;
            border-radius: 45px;
            box-shadow: 0 5px 25px #f5254846;
        }

        h1 {
            margin-bottom: 30px;
            font-weight: 700;
            color: #F52549;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        .form-group {
            position: relative;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 15px 12px 45px;
            font-size: 1rem;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            font-family: 'Poppins', sans-serif;
        }

        .form-groups {
            position: relative;
        }

        .form-groups input,
        .form-groups select {
            width: 50%;
            padding: 12px 15px 12px 45px;
            font-size: 1rem;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            font-family: 'Poppins', sans-serif;
        }

        .icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1rem;
            color: #F52549;
            z-index: 10;
        }

        #submitBtn {
            background-color: #F52549;
            color: #ffffff;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            padding: 12px 0;
            width: 100%;
            font-size: 1rem;
        }

        #submitBtn:hover {
            background-color: #b81010;
        }

        .login-link {
            text-align: center;
            margin-top: 15px;
            color: #374151;
        }

        .login-link a {
            color: #F52549;
            font-weight: 500;
        }

        .login-link a:hover {
            text-decoration: underline;
        }


        .form-group.full-width input.valid-epin {
            border-color: #22c55e !important;
            box-shadow: 0 0 0 0.2rem rgba(34, 197, 94, .25) !important;
        }

        .form-group.full-width input.invalid-epin {
            border-color: #F52549 !important;
            box-shadow: 0 0 0 0.2rem rgba(239, 68, 68, .25) !important;
        }

        .form-groups.full-width input.valid-epin {
            border-color: #22c55e !important;
            box-shadow: 0 0 0 0.2rem rgba(34, 197, 94, .25) !important;
        }

        .form-groups.full-width input.invalid-epin {
            border-color: #F52549 !important;
            box-shadow: 0 0 0 0.2rem rgba(239, 68, 68, .25) !important;
        }

        #epinMessage {
            display: block;
            margin-top: 5px;
            font-size: 0.95em;
        }

        #epinMessage.success {
            color: #22c55e;
        }

        #epinMessage.error {
            color: #fb2828;
        }
    </style>
</head>

<body>
    <div class="container p-0">
        <div class="form-container" id="formBox">
            <h1 class="text-center">📝 Registration</h1>

            <form action="{{ route('register.store') }}" method="POST">
                @csrf

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="form-grid">

                    <!-- 🎫 Referral ID -->
                    <div class="form-group">
                        <span class="icon">🎫</span>
                        <input type="text" class="form-control" id="sponsorId" name="sponsorId"
                            placeholder="Enter Referral ID"  value="{{ $ref ?? '' }}" {{ $ref ? 'readonly' : '' }} required />
                    </div>

                    <!-- 🪪 Sponsor Name -->
                    <div class="form-group">
                        <span class="icon">🪪</span>
                        <input type="text" class="form-control" id="SponsorIdname" name="SponsorIdname"
                            placeholder="Referal Name"  value="{{ $sponsor->name ?? '' }}" readonly />
                        <small id="sponsorError"  style="color:red;"></small>
                    </div>

                    <!-- 👤 Full Name -->
                    <div class="form-group">
                        <span class="icon">👤</span>
                        <input type="text" class="form-control" name="name" placeholder="Full Name" required />
                    </div>

                    <!-- ✉️ Email -->
                    <div class="form-group">
                        <span class="icon">✉️</span>
                        <input type="email" class="form-control" name="email" placeholder="Email Address"
                            required />
                    </div>
                      <!-- 📞 Phone -->
                    <div class="form-group">
                        <span class="icon">📞</span>
                        <input type="tel" class="form-control" name="phone" placeholder="Mobile Number"
                            required />
                    </div>

                    <!-- 📍 UP District -->
                    <div class="">
                        <select class="form-control" name="country" id="districtSelect" required>
                            <option value=""></option>
                            @foreach($districts as $district)
                                <option value="{{ $district->name }}" {{ old('country') === $district->name ? 'selected' : '' }}>{{ $district->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group full-width">
                        <span class="icon">🎫</span>
                        <input type="text" class="form-control" name="epin" id="epinInput" placeholder="E-PIN (required)" required />
                        <div id="epinMessage" class="mt-1 small"></div>
                    </div>

                    <div class="">
                        <select class="form-control" name="package" required>
                            <option value="" disabled selected>Select Package</option>
                            @foreach($packages as $package)
                                <option value="{{ $package['amount'] }}" {{ old('package') == $package['amount'] ? 'selected' : '' }}>
                                    {{ $package['label'] }} - ₹{{ number_format($package['amount']) }} (Referral ₹{{ number_format($package['referral']) }})
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted d-block mt-1">ID activation purchase of ₹3499 includes Multivitamin, Tulsi, Herbal Soap and Detergent. Referral income is ₹150, ₹300 or ₹1,000.</small>
                    </div>

                    <div class="">
                        <select class="form-control" name="category_name" id="category_name" required>
                            <option value="" disabled selected>Select Category</option>
                            <option value="EDUCATION">Education</option>
                            <option value="BUSINESS">Business</option>
                        </select>
                    </div>

                    <div class="" id="subCategoryWrap" style="display: none;">
                        <select class="form-control" name="sub_category" id="sub_category">
                            <option value="" disabled selected>Select Sub Category</option>
                        </select>
                    </div>



                    <!-- 🔒 Password -->
                    <div class="form-group">
                        <span class="icon">🔒</span>
                        <input type="password" class="form-control" name="password" placeholder="Create Password"
                            required />
                    </div>

                    <!-- 💳 UPI -->
                    {{--  <div class="form-group">
            <span class="icon">💳</span>
            <input type="text" class="form-control" name="upi" placeholder="UPI / Paytm / GPay" required />
          </div>  --}}
                </div>

                <div class="form-check mb-3" style="margin-left:1rem;">
                    <input class="form-check-input" type="checkbox" id="terms" required />
                    <label for="terms">I agree to the
                        <a href="#" style="color: #F52549">Terms & Conditions</a>
                    </label>
                </div>

                {{-- <button type="submit" class="btn btn-block" id="submitBtn">Register Now →</button> --}}
                <button type="submit" class="btn btn-block" id="submitBtn">Register Now →</button>
                <div class="login-link fw-bold">Already have an account? <a href="{{ route('login.index') }}">Log in
                        here</a></div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $('#districtSelect').select2({
            placeholder: 'Search and select district',
            width: '100%'
        });
    </script>
    <!-- ✅ AJAX for Sponsor Name -->
    <script>
        function fetchSponsorName() {
            let sponsorId = $('#sponsorId').val();

            if (sponsorId.length > 0) {
                $.ajax({
                    url: "{{ route('get.referal.name') }}",
                    type: "GET",
                    data: {
                        sponsorId: sponsorId
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            $('#SponsorIdname').val(response.name);
                            $('#sponsorError').text('');
                        } else {
                            $('#SponsorIdname').val('');
                            $('#sponsorError').text('Referral not found');
                        }
                    },
                    error: function() {
                        $('#SponsorIdname').val('');
                        $('#sponsorError').text('Error occurred');
                    }
                });
            } else {
                $('#SponsorIdname').val('');
                $('#sponsorError').text('');
            }
        }

        {{--  $(document).ready(function() {
            $('#sponsorId').on('keyup', fetchSponsorName);
        });  --}}
        $(document).ready(function() {
    // Sirf jab readonly nahi hai tab AJAX call hoga
    if (!$('#sponsorId').prop('readonly')) {
        $('#sponsorId').on('keyup', fetchSponsorName);
    }

    const subCategories = {
        EDUCATION: [
            { value: 'SPOKEN CLASS', label: 'Spoken Class' },
            { value: 'COMPETITIVE CLASS', label: 'Competitive Class' },
            { value: 'ONLINE SET', label: 'Online Set' },
            { value: 'OTHER', label: 'Other' }
        ],
        BUSINESS: [
            { value: 'HEALTH CARE', label: 'Health Care' },
            { value: 'PERSONAL CARE', label: 'Personal Care' },
            { value: 'FMCG', label: 'FMCG' },
            { value: 'OTHER', label: 'Other' }
        ]
    };

    $('#category_name').on('change', function() {
        const category = $(this).val();
        const $sub = $('#sub_category');
        const $wrap = $('#subCategoryWrap');
        const options = subCategories[category] || [];

        $sub.html('<option value="" disabled selected>Select Sub Category</option>');

        if (options.length) {
            options.forEach(function(item) {
                $sub.append(`<option value="${item.value}">${item.label}</option>`);
            });
            $sub.prop('required', true);
            $wrap.show();
        } else {
            $sub.prop('required', false);
            $wrap.hide();
        }
    });
});
    </script>

    <!-- ✅ Bootstrap + Popper -->
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js"></script>

    <!-- ✅ GSAP Animation -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            gsap.from("#formBox", {
                duration: 1.5,
                opacity: 0,
                y: 50,
                ease: "power3.out"
            });
        });
    </script>


    <script>
        $('#epinInput').on('input', function() {
            let epin = $(this).val();
            let $input = $(this);
            let $msg = $('#epinMessage');
            let $submitBtn = $('#submitBtn');

            if (epin.length >= 8) {
                $.ajax({
                    url: "{{ route('epin.check') }}",
                    type: "GET",
                    data: {
                        epin: epin
                    },
                    success: function(response) {
                        if (response.status === 'un-used') {
                            $input.removeClass('invalid-epin').addClass('valid-epin');
                            $msg.text(response.message).removeClass('error').addClass('success');
                            $submitBtn.prop('disabled', false); // ✅ Enable button
                        } else {
                            $input.removeClass('valid-epin').addClass('invalid-epin');
                            $msg.text(response.message).removeClass('success').addClass('error');
                            $submitBtn.prop('disabled', true); // ❌ Disable button
                        }
                    },
                    error: function() {
                        $input.removeClass('valid-epin').addClass('invalid-epin');
                        $msg.text('Error checking E-Pin.').removeClass('success').addClass('error');
                        $submitBtn.prop('disabled', true); // ❌ Disable button
                    }
                });
            } else {
                $input.removeClass('valid-epin invalid-epin');
                $msg.text('');
                $submitBtn.prop('disabled', true); // ❌ Disable button
            }
        });
    </script>


</body>

</html>
