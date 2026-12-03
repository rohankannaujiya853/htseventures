@extends('master.layout')

@section('content')
    <style>
        :root {
            --army-green: #627b31;
            --army-dark: #3b531c;
            --army-tan: #a68a64;
            --army-light: #d6dbd2;
            --army-brown: #7e5c48;
        }

        .page-header {
            background: linear-gradient(135deg, var(--army-dark), var(--army-green));
            color: white;
            padding: 1.5rem 0;
            border-radius: 15px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
            text-align: center;

        }

        .form-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            margin-bottom: 2rem;
            {{--  border-left: 4px solid var(--army-green);  --}}
        }

        .form-label {
            font-weight: 600;
            color: var(--army-dark);
        }

        .form-control:focus {
            border-color: var(--army-tan);
            box-shadow: 0 0 0 0.25rem rgba(166, 138, 100, 0.25);
        }

        .btn-primary {
            background: linear-gradient(to bottom, var(--army-green), var(--army-dark));
            border: none;
            padding: 0.75rem;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background: linear-gradient(to bottom, var(--army-dark), var(--army-green));
            transform: translateY(-2px);
        }

        .qr-container {
            background-color: var(--army-light);
            padding: 1.5rem;
            border-radius: 10px;
            text-align: center;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            border: 1px dashed var(--army-brown);
        }

        .alert-success,
        .alert-danger {
            border-radius: 5px;
        }

        .qr-container img {
            max-width: 220px;
            width: 100%;
            height: auto;
        }

        @media (max-width: 768px) {
            .form-container {
                padding: 1.25rem;
            }

            .qr-container {
                margin-top: 1.5rem;
                width: 100%;
            }

            .qr-container img {
                max-width: 180px;
            }
        }
    </style>

    <header class="page-header mt-4">
        <div class="container">
            <h1 class="mb-0"><i class="fas fa-donate me-2"></i>Army Donation Form</h1>
            <p class="lead mb-0">Support our brave soldiers with your contribution</p>
        </div>
    </header>

    <div class="container ">
        {{-- ✅ Success & Error Messages --}}
        @if (session('success'))
            <div class="alert alert-success text-center mb-4">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger text-center mb-4">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ implode(', ', $errors->all()) }}
            </div>
        @endif

        <div class="form-container">
            <form action="{{ route('donations.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">

                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3 ">
                            <label class="form-label">Member ID</label>
                            <input type="text" class="form-control" value="{{ Auth::user()->memberId }}" readonly>
                        </div>

                        <div class="mb-3 ">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" value="{{ Auth::user()->name }}"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Amount (₹)</label>
                            <input type="number" name="amount" class="form-control" placeholder="Enter amount" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Upload Scanner/Slip</label>
                            <input type="file" name="image" class="form-control">
                            <div class="form-text">Upload proof of your donation (image)</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="qr-container">
                            <label class="form-label fw-bold mb-3">Scan QR Code to Donate</label>
                            @include('partials.qr_image', ['type' => 'donate', 'alt' => 'QR Code', 'class' => 'img-fluid rounded shadow', 'style' => 'max-width:200px;width:100%;height:auto;'])
                            <p class="mt-3 text-muted"><i class="fas fa-qrcode me-2"></i>Scan this QR code to complete your
                                donation</p>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 mt-4">
                    <i class="fas fa-hand-holding-heart me-2"></i>Donate Now
                </button>
            </form>
        </div>
    </div>
@endsection
