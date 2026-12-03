@extends('master.layout')
@section('title', 'PIN Request')

@section('content')
    <style>
        .pin-request-page {
            max-width: 900px;
            width: 100%;
            margin: 0 auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .pin-request-page .form-container {
            padding: 24px;
        }

        .pin-request-page .form-section {
            margin-bottom: 24px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }

        .pin-request-page .section-title {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 16px;
            color: #4F46E5;
            font-weight: 600;
            font-size: 18px;
        }

        .pin-request-page .section-title i {
            margin-right: 6px;
            font-size: 18px;
        }

        .pin-request-page .pin-row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -10px;
        }

        .pin-request-page .pin-col {
            flex: 1 1 260px;
            padding: 0 10px;
            min-width: 0;
            margin-bottom: 16px;
        }

        .pin-request-page .form-group {
            margin-bottom: 16px;
        }

        .pin-request-page label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #374151;
        }

        .pin-request-page .form-control {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #D1D5DB;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .pin-request-page .form-control:focus {
            outline: none;
            border-color: #4F46E5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
        }

        .pin-request-page .form-control:read-only {
            background-color: #F9FAFB;
            color: #6B7280;
        }

        .pin-request-page .price-info {
            background: #F3F4F6;
            padding: 12px 16px;
            border-radius: 8px;
            margin-top: 10px;
            font-size: 14px;
            color: #4B5563;
        }

        .pin-request-page .file-upload {
            border: 2px dashed #D1D5DB;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .pin-request-page .file-upload:hover {
            border-color: #4F46E5;
            background: #F5F7FF;
        }

        .pin-request-page .upload-icon {
            font-size: 36px;
            color: #4F46E5;
            margin-bottom: 12px;
        }

        .pin-request-page .file-input {
            display: none;
        }

        .pin-request-page .preview-container {
            display: none;
            margin-top: 20px;
            text-align: center;
        }

        .pin-request-page .preview-image {
            max-width: 100%;
            max-height: 300px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-bottom: 15px;
        }

        .pin-request-page .btn {
            padding: 14px 28px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .pin-request-page .btn-primary {
            background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
            width: 100%;
        }

        .pin-request-page .btn-outline {
            background: transparent;
            border: 2px solid #4F46E5;
            color: #4F46E5;
            margin-right: 10px;
            margin-bottom: 8px;
        }

        .pin-request-page .btn-remove {
            background: #EF4444;
            color: white;
        }

        .pin-request-page .calculation-display {
            background: #4F46E5;
            color: white;
            padding: 12px 16px;
            border-radius: 8px;
            margin-top: 10px;
            font-weight: 500;
            display: none;
        }

        .pin-request-page .alert-success {
            background: #ECFDF5;
            color: #065F46;
            border-left: 4px solid #10B981;
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-weight: 500;
        }

        .pin-request-page textarea {
            resize: vertical;
            min-height: 120px;
        }

        .pin-request-page .bank-box {
            background: #F9FAFB;
            border: 1px solid #E5E7EB;
            border-radius: 10px;
            padding: 16px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            align-items: center;
        }

        .pin-request-page .bank-box .bank-details {
            flex: 1 1 220px;
            min-width: 0;
        }

        .pin-request-page .bank-box .bank-qr {
            flex: 0 1 180px;
            text-align: center;
            width: 100%;
            max-width: 200px;
            margin: 0 auto;
        }

        .pin-request-page .bank-box .bank-qr img {
            width: 160px;
            max-width: 100%;
            height: auto;
        }

        @media (max-width: 768px) {
            .pin-request-page .form-container {
                padding: 16px;
            }

            .pin-request-page .pin-col {
                flex: 1 1 100%;
            }

            .pin-request-page .section-title {
                font-size: 16px;
            }

            .pin-request-page .bank-box {
                flex-direction: column;
                text-align: left;
            }
        }
    </style>

    <div class="pin-request-page">

        <!-- Header Section -->
        <div
            style="
                position: relative;
                background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 100%);
                color: white;
                padding: 30px 20px;
                border-radius: 16px 16px 0 0;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                overflow: hidden;
            ">

            <!-- Decorative Pattern SVG -->
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 400" preserveAspectRatio="xMidYMid slice"
                style="position:absolute;top:0;left:0;width:100%;height:100%;opacity:0.3;">
                <defs>
                    <linearGradient id="patternGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" style="stop-color:#4F46E5; stop-opacity:0" />
                        <stop offset="100%" style="stop-color:#ffffff; stop-opacity:0.5" />
                    </linearGradient>
                    <filter id="glow">
                        <feGaussianBlur stdDeviation="8.5" result="coloredBlur" />
                        <feMerge>
                            <feMergeNode in="coloredBlur" />
                            <feMergeNode in="SourceGraphic" />
                        </feMerge>
                    </filter>
                </defs>

                <!-- Circles, Ovals, Rectangles -->
                <circle cx="100" cy="200" r="80" fill="url(#patternGrad)" filter="url(#glow)" />
                <circle cx="250" cy="120" r="60" fill="url(#patternGrad)" filter="url(#glow)" />
                <circle cx="400" cy="250" r="50" fill="url(#patternGrad)" filter="url(#glow)" />
                <ellipse cx="200" cy="300" rx="70" ry="30" fill="url(#patternGrad)"
                    filter="url(#glow)" />
                <ellipse cx="500" cy="100" rx="50" ry="25" fill="url(#patternGrad)"
                    filter="url(#glow)" />
                <rect x="350" y="50" width="80" height="40" rx="12" ry="12" fill="url(#patternGrad)"
                    filter="url(#glow)" />
                <rect x="600" y="200" width="100" height="50" rx="20" ry="20" fill="url(#patternGrad)"
                    filter="url(#glow)" />

                <!-- Rings -->
                <circle cx="650" cy="100" r="40" fill="none" stroke="white" stroke-width="2"
                    opacity="0.2" />
                <circle cx="700" cy="250" r="30" fill="none" stroke="white" stroke-width="2"
                    opacity="0.2" />

                <!-- Abstract Wave -->
                <path d="M0,200 C150,100 400,300 800,150 L800,400 L0,400 Z" fill="url(#patternGrad)" opacity="0.3" />

                <!-- Polygon shapes for abstract UI -->
                <polygon points="150,50 200,80 180,120" fill="url(#patternGrad)" opacity="0.2" filter="url(#glow)" />
                <polygon points="600,50 650,90 620,130" fill="url(#patternGrad)" opacity="0.2" filter="url(#glow)" />

                <!-- Floating particles -->
                <g fill="white" opacity="0.15">
                    <circle cx="50" cy="50" r="2" />
                    <circle cx="150" cy="100" r="3" />
                    <circle cx="300" cy="50" r="1.5" />
                    <circle cx="500" cy="200" r="2.5" />
                    <circle cx="700" cy="100" r="2" />
                </g>

                <!-- Diagonal glow streak -->
                <line x1="0" y1="0" x2="800" y2="400" stroke="white" stroke-width="1.5"
                    opacity="0.1" />
                <line x1="0" y1="50" x2="800" y2="450" stroke="white" stroke-width="1.5"
                    opacity="0.1" />
            </svg>

            <!-- Content Row -->
            <div
                style="
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 20px;
        flex-wrap: wrap;
        position: relative;
        z-index: 1;
    ">
                <!-- Left Side: Logo -->
                <div
                    style="
            flex: 0 0 90px;
            display: flex;
            justify-content: center;
            align-items: center;
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        ">
                    <!-- SVG Book Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24"
                        fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                        <path d="M4 4.5A2.5 2.5 0 0 1 6.5 7H20v13H6.5A2.5 2.5 0 0 0 4 22z" />
                    </svg>
                </div>

                <!-- Right Side: Text -->
                <div style="flex: 1; min-width: 0;">
                    <h1
                        style="font-weight: 700; font-size: clamp(20px, 5vw, 28px); margin: 0 0 8px; letter-spacing: 0.5px; text-shadow:0 2px 6px rgba(0,0,0,0.3);">
                        Request Exam Set
                    </h1>
                    <p
                        style="opacity: 0.95; font-size: 16px; font-weight: 400; letter-spacing: 0.3px; margin: 0; text-shadow:0 1px 4px rgba(0,0,0,0.2);">
                        Submit your request for new Exam Set
                    </p>
                </div>
            </div>
        </div>


        <div class="form-container">
            <!-- Success Message -->
            @if (session('success'))
                <div class="alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('pin.request.store') }}" enctype="multipart/form-data"
                id="pinRequestForm">
                @csrf

                <!-- Student Information Section -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-user-graduate"></i> Student Information
                    </div>

                    <div class="pin-row">
                        <div class="pin-col">
                            <div class="form-group">
                                <label>Student ID</label>
                                <input type="text" name="member_id" class="form-control"
                                    value="{{ auth()->user()->memberId }}" readonly>
                            </div>
                        </div>
                        <div class="pin-col">
                            <div class="form-group">
                                <label>Student Name</label>
                                <input type="text" name="name" class="form-control"
                                    value="{{ auth()->user()->name }}" readonly>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Exam Details -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-book"></i> Exam Details
                    </div>
                    <div class="pin-row">
                        <div class="pin-col">
                            <div class="form-group">
                                <label>Number of Sets</label>
                                <input type="number" name="quantity" id="quantity" class="form-control"
                                    min="1" max="100" required>
                                <div class="price-info"><i class="fas fa-tag"></i> Price per set: ₹20</div>
                            </div>
                        </div>
                        <div class="pin-col">
                            <div class="form-group">
                                <label>Total Amount</label>
                                <input type="text" id="amount" class="form-control" readonly>
                                <div id="calculationDisplay" class="calculation-display">
                                    <span id="calculationText"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Payment Information -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-credit-card"></i> Payment && Bank Information
                    </div>
                    <!-- Bank Account Details -->
                    <div class="form-group">
                        <div class="bank-box">
                            <div class="bank-details">
                                <p style="margin:10px 0; font-size:15px; color:#374151; line-height:1.6;">
                                    <strong>Account holder's Name:</strong><br>
                                    <span style="color:#111827;">HTSE VENTURES PVT LTD</span>
                                </p>
                                <p style="margin:10px 0; font-size:15px; color:#374151; line-height:1.6;">
                                    <strong>Account Number:</strong><br>
                                    <span style="color:#111827;">603001010050873</span>
                                </p>
                                <p style="margin:10px 0; font-size:15px; color:#374151; line-height:1.6;">
                                    <strong>IFSC code:</strong><br>
                                    <span style="color:#111827;">UBIN0560308</span>
                                </p>
                            </div>
                            <div class="bank-qr">
                                @include('partials.qr_image', ['type' => 'main', 'alt' => 'QR Code'])
                                <p style="font-size:14px; color:#6B7280; margin-top:8px;">Scan to Pay</p>
                            </div>
                        </div>
                    </div>


                    <div class="form-group">
                        <label>Transaction ID</label>
                        <input type="text" name="transaction_id" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Payment Screenshot</label>
                        <div class="file-upload" id="fileUploadArea">
                            <div class="upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <h3>Click or drag to upload screenshot</h3>
                            <p>Supports: JPG, PNG, GIF (Max: 5MB)</p>
                            <input type="file" name="screenshot" id="screenshot" class="file-input" accept="image/*"
                                required>
                        </div>

                        <div class="preview-container" id="previewContainer">
                            <img id="screenshotPreview" class="preview-image" src="#" alt="Payment Screenshot">
                            <div class="preview-actions">
                                <button type="button" class="btn btn-outline" id="viewFullImage"><i
                                        class="fas fa-search"></i> View Full Size</button>
                                <button type="button" class="btn btn-remove" id="removeImage"><i
                                        class="fas fa-trash"></i> Remove</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Info -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-info-circle"></i> Additional Information
                    </div>

                    <div class="form-group">
                        <label>Message (Optional)</label>
                        <textarea name="message" class="form-control"></textarea>
                    </div>
                </div>

                <!-- Submit -->
                <div class="text-center">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Submit PIN
                        Request</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const quantityInput = document.getElementById('quantity');
            const amountInput = document.getElementById('amount');
            const calculationDisplay = document.getElementById('calculationDisplay');
            const calculationText = document.getElementById('calculationText');
            const pinPrice = 20;

            quantityInput.addEventListener('input', function() {
                const quantity = parseInt(this.value);
                if (!isNaN(quantity) && quantity > 0) {
                    const total = quantity * pinPrice;
                    amountInput.value = `₹${total.toFixed(2)}`;
                    calculationText.textContent =
                        `${quantity} SETs × ₹${pinPrice} = ₹${total.toLocaleString()}`;
                    calculationDisplay.style.display = 'block';
                } else {
                    amountInput.value = '';
                    calculationDisplay.style.display = 'none';
                }
            });

            const fileInput = document.getElementById('screenshot');
            const fileUploadArea = document.getElementById('fileUploadArea');
            const previewContainer = document.getElementById('previewContainer');
            const screenshotPreview = document.getElementById('screenshotPreview');
            const removeImageBtn = document.getElementById('removeImage');

            fileUploadArea.addEventListener('click', function() {
                fileInput.click();
            });

            fileInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    if (!file.type.startsWith('image/')) {
                        alert('Please select an image file!');
                        return;
                    }
                    if (file.size > 5 * 1024 * 1024) {
                        alert('File must be < 5MB!');
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        screenshotPreview.src = e.target.result;
                        previewContainer.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                }
            });

            removeImageBtn.addEventListener('click', function() {
                fileInput.value = '';
                previewContainer.style.display = 'none';
                screenshotPreview.src = '#';
            });
        });
    </script>
@endsection
