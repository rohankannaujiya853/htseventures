 {{--  @extends('master.layout')
@section('title', 'Transfer E-PINs')
@section('content')

<div class="container p-0 mt-5">
    <h3 class="mb-4 text-center">Transfer E-PINs from: <span class="text-primary">{{ $userId }}</span></h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('epin.transfer.update', $userId) }}">
        @csrf

        <div class="form-group">
            <label>Receiver Member ID:</label>
            <input type="text" name="receiver_id" class="form-control" placeholder="Enter Member ID" required>
        </div>

        <div class="form-group">
            <label>How many pins to transfer?</label>
            <input type="number" name="transfer_count" class="form-control" max="{{ $availablePins }}" min="1" required>
            <small class="text-muted">Available Pins: {{ $availablePins }}</small>
        </div>



        <button class="btn btn-success">Transfer Now</button>
        <a href="{{ route('pin.transaction.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>

@endsection
  --}}











  @extends('master.layout')
@section('title', 'Transfer E-PINs')

@section('content')
<style>
    :root {
        --primary: #018a7e;
        --primary-dark: #007c71;
        --primary-darker: #006e64;
        --primary-light: #1a958a;
        --primary-lighter: #33a197;
        --tint-light: #cce7e5;
        --tint-lighter: #e5f3f2;
        --shade-dark: #003732;
        --shade-darker: #002925;
    }

    .transfer-container {
        min-height: 100vh;

    }

    .transfer-card {
        background: linear-gradient(135deg, var(--tint-lighter) 0%, #ffffff 100%);
        border-radius: 10px;
        box-shadow: 0 15px 35px rgba(1, 138, 126, 0.1);
        border: 1px solid var(--tint-light);
        overflow: hidden;
        max-width: 600px;
        margin: 0 auto;
        transition: all 0.3s ease;
    }

    .transfer-card:hover {
        box-shadow: 0 20px 40px rgba(1, 138, 126, 0.15);
        transform: translateY(-2px);
    }

    .card-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 2rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .card-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: shimmer 3s ease-in-out infinite;
    }

    @keyframes shimmer {
        0%, 100% { transform: rotate(0deg); }
        50% { transform: rotate(180deg); }
    }

    .card-header h3 {
        margin: 0;
        font-weight: 600;
        font-size: 1.5rem;
        position: relative;
        z-index: 1;
    }

    .user-id-badge {
        display: inline-block;
        background: rgba(255, 255, 255, 0.2);
        padding: 0.5rem 1rem;
        border-radius: 50px;
        margin-top: 0.5rem;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        position: relative;
        z-index: 1;
    }

    .card-body {
        padding: 2.5rem;
    }

    .form-group {
        margin-bottom: 2rem;
        position: relative;
    }

    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: var(--shade-dark);
        font-size: 0.95rem;
    }

    .form-control {
        width: 100%;
        padding: 1rem 1.25rem;
        border: 2px solid var(--tint-light);
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: #ffffff;
        color: var(--shade-darker);
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(1, 138, 126, 0.1);
        transform: translateY(-1px);
    }

    .form-control::placeholder {
        color: #99d0cb;
        opacity: 0.8;
    }

    .available-pins {
        background: var(--tint-lighter);
        border: 1px solid var(--tint-light);
        border-radius: 8px;
        padding: 0.75rem 1rem;
        margin-top: 0.5rem;
        color: var(--primary-dark);
        font-weight: 500;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .pins-count {
        background: var(--primary);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .btn-group {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
        flex-wrap: wrap;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        border: none;
        padding: 1rem 2rem;
        border-radius: 12px;
        color: white;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        flex: 1;
        min-width: 150px;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(1, 138, 126, 0.3);
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-darker) 100%);
    }

    .btn-primary:active {
        transform: translateY(0);
    }

    .btn-secondary {
        background: #ffffff;
        border: 2px solid var(--tint-light);
        padding: 1rem 2rem;
        border-radius: 12px;
        color: var(--shade-dark);
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        text-align: center;
        flex: 1;
        min-width: 150px;
    }

    .btn-secondary:hover {
        background: var(--tint-lighter);
        border-color: var(--primary-light);
        color: var(--primary-dark);
        text-decoration: none;
        transform: translateY(-1px);
    }

    .alert {
        border-radius: 12px;
        padding: 1rem 1.5rem;
        margin-bottom: 1.5rem;
        border: none;
        position: relative;
        overflow: hidden;
    }

    .alert-success {
        background: linear-gradient(135deg, #cce7e5 0%, #e5f3f2 100%);
        color: var(--shade-dark);
        border-left: 4px solid var(--primary);
    }

    .alert-danger {
        background: linear-gradient(135deg, #fee 0%, #fdd 100%);
        color: #721c24;
        border-left: 4px solid #dc3545;
    }

    .alert ul {
        margin: 0;
        padding-left: 1.5rem;
    }

 

    .form-group.has-icon .form-control {
        padding-right: 3rem;
    }

    @media (max-width: 900px) {
        .transfer-container {

        }

        .card-body {
            padding: 1.5rem;
        }

        .btn-group {
            flex-direction: column;
        }

        .btn-primary,
        .btn-secondary {
            min-width: auto;
        }
    }

    .transfer-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        color: rgba(255, 255, 255, 0.9);
    }
</style>

<div class="transfer-container mt-4">
    <div class="container px-0">
        <div class="transfer-card">
            <!-- Header -->
            <div class="card-header">
                {{--  <div class="transfer-icon"></div>  --}}
                <h3>💱 Transfer E-PINs</h3>
                <div class="user-id-badge">
                    From: {{ $userId }}
                </div>
            </div>

            <!-- Body -->
            <div class="card-body">
                <!-- Success Alert -->
                @if(session('success'))
                    <div class="alert alert-success">
                        <strong>✅ Success!</strong> {{ session('success') }}
                    </div>
                @endif

                <!-- Error Alert -->
                @if(session('error'))
                    <div class="alert alert-danger">
                        <strong>❌ Error!</strong> {{ session('error') }}
                    </div>
                @endif

                <!-- Validation Errors -->
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>⚠️ Please fix the following errors:</strong>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Transfer Form -->
                <form method="POST" action="{{ route('epin.transfer.update', $userId) }}">
                    @csrf

                    <!-- Receiver ID Field -->
                    <div class="form-group has-icon">
                        <label class="form-label">👤 Receiver Member ID</label>
                        <input type="text"
                               name="receiver_id"
                               class="form-control"
                               placeholder="Enter the recipient's Member ID"
                               value="{{ old('receiver_id') }}"
                               required>
                    
                    </div>

                    <!-- Transfer Count Field -->
                    <div class="form-group has-icon">
                        <label class="form-label">🔢 Number of PINs to Transfer</label>
                        <input type="number"
                               name="transfer_count"
                               class="form-control"
                               max="{{ $availablePins }}"
                               min="1"
                               placeholder="How many PINs do you want to transfer?"
                               value="{{ old('transfer_count') }}"
                               required>
                        

                        <!-- Available Pins Display -->
                        <div class="available-pins">
                            <span>💰 Available PINs for Transfer</span>
                            <span class="pins-count">{{ $availablePins }}</span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="btn-group">
                        <button type="submit" class="btn-primary py-2">
                            🚀 Transfer Now
                        </button>
                        <a href="{{ route('pin.transaction.index') }}" class="btn-secondary py-2">
                            ↩️ Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Add some interactive feedback
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const submitBtn = document.querySelector('.btn-primary');

    form.addEventListener('submit', function() {
        submitBtn.innerHTML = '⏳ Processing...';
        submitBtn.style.background = 'linear-gradient(135deg, #007c71 0%, #006e64 100%)';
    });

    // Real-time validation for transfer count
    const transferInput = document.querySelector('input[name="transfer_count"]');
    const maxPins = {{ $availablePins }};

    transferInput.addEventListener('input', function() {
        const value = parseInt(this.value);
        if (value > maxPins) {
            this.style.borderColor = '#dc3545';
            this.style.boxShadow = '0 0 0 3px rgba(220, 53, 69, 0.1)';
        } else if (value > 0) {
            this.style.borderColor = '#018a7e';
            this.style.boxShadow = '0 0 0 3px rgba(1, 138, 126, 0.1)';
        }
    });
});
</script>

@endsection
