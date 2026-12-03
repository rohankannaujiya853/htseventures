@extends('master.layout')
@section('title', 'My Wallet')
@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --warning-gradient: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        --danger-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        --glass-border: rgba(255, 255, 255, 0.2);
        --shadow-light: 0 8px 32px rgba(31, 38, 135, 0.37);
        --blur-amount: 40px;
    }



    .maint {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        {{--  background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);  --}}
        min-height: 100vh;
        padding: 20px 0;

    }



    /* Enhanced Header Section */
    .wallet-header {
        background: rgb(190, 254, 190);
        border: .8px solid black;
        border-radius: 24px;
        padding: 2rem;
        margin-bottom: 2rem;
        transition: all 0.3s ease;
        animation: slideInDown 0.6s ease-out;
    }

    .wallet-header:hover {
        box-shadow: var(--shadow-light);
        transform: translateY(-4px);
    }

    .wallet-header-icon {
        width: 60px;
        height: 60px;
        background: var(--warning-gradient);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        animation: pulse 2s infinite;
    }

    .wallet-header-title {
        font-size: 2rem;
        font-weight: 900;
        color: white;
        margin: 0;
        text-shadow: 0 1px 3px rgba(0,0,0,0.3);
    }

    .wallet-header-subtitle {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.95rem;
        margin: 0;
        font-weight: 400;
    }

    .user-info-card {
        background: var(--glass-bg);
        backdrop-filter: blur(var(--blur-amount));
        border: .4px solid rgb(37, 140, 40);
        border-radius: 16px;
        padding: 1.2rem;
        color: white;
    }

    .user-info-item {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }

    .user-info-item:last-child {
        margin-bottom: 0;
    }

    .user-info-label {
        font-weight: 600;
        opacity: 0.9;
    }

    .user-info-value {
        font-weight: 500;
        opacity: 0.8;
    }

    /* Back Button Enhancement */
    .back-btn-enhanced {
        backdrop-filter: blur(var(--blur-amount));
        border: 1px solid rgb(4, 4, 91);
        color: white;
        padding: 12px 24px;
        border-radius: 50px;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        font-size: 0.9rem;

    }

    .back-btn-enhanced:hover {
        box-shadow: var(--shadow-light);
        text-decoration: none;
        transform: translateX(-5px);

    }

    /* Enhanced Stats Cards */
    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stats-card-enhanced {
        backdrop-filter: blur(var(--blur-amount));
        border: .8px solid black;
        border-radius: 20px;
        padding: 2rem;
        text-align: center;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
        animation: slideInUp 0.6s ease-out;
    }

    .stats-card-enhanced::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        transition: left 0.5s;
    }

    .stats-card-enhanced:hover::before {
        left: 100%;
    }

    .stats-card-enhanced:hover {
        transform: translateY(-10px) scale(1.01);
        box-shadow: var(--shadow-light);
    }

    .stats-icon {
        width: 60px;
        height: 60px;
        margin: 0 auto 1rem;
        background: var(--success-gradient);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        box-shadow: 0 8px 16px rgba(0,0,0,0.2);
    }

    .stats-number-enhanced {
        font-size: 2.2rem;
        font-weight: 800;
        color: white;
        margin-bottom: 0.5rem;
        text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        animation: countUp 1s ease-out;
    }

    .stats-label-enhanced {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.95rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* History Button Enhancement */
    .history-btn-enhanced {
        position: absolute;
        top: 15px;
        right: 15px;
        width: 45px;
        height: 45px;
        background: var(--warning-gradient);
        border: none;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 18px;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        z-index: 2;
    }

    .history-btn-enhanced:hover {
        transform: scale(1.1) rotate(15deg);
        box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        color: white;
        text-decoration: none;
    }

    /* Main Wallet Card Enhancement */
    .wallet-main-container {
        background: var(--glass-bg);
        backdrop-filter: blur(var(--blur-amount));
        border: .8px solid rgb(138, 146, 139);
        border-radius: 32px;
        padding: 3rem;
        text-align: center;
        position: relative;
        overflow: hidden;

        animation: slideInUp 0.8s ease-out;
        transition: all 0.4s ease;
    }

    .wallet-main-container:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-light);
    }

    .wallet-main-container::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: conic-gradient(from 0deg, transparent, rgba(255, 255, 255, 0.139), transparent);
        animation: rotate 8s linear infinite;
        z-index: 0;
    }

    .wallet-main-container > * {
        position: relative;
        z-index: 1;
    }

    .wallet-icon-main {
        width: 100px;
        height: 100px;
        background: var(--primary-gradient);
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 2rem;
        font-size: 48px;
        box-shadow: 0 12px 24px rgba(0,0,0,0.3);
        animation: float 3s ease-in-out infinite;
    }

    .wallet-title-main {
        font-size: 2.2rem;
        font-weight: 700;
        color: white;
        margin-bottom: 1.5rem;
        text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        letter-spacing: -0.02em;
    }

    .wallet-balance-main {
        font-size: 4.5rem;
        font-weight: 800;
        margin-bottom: 1.5rem;
        letter-spacing: -0.03em;
    }

    .wallet-updated-main {
        color: rgba(255, 255, 255, 0.7);
        font-size: 1rem;
        margin-bottom: 2.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-weight: 400;
    }

    .send-btn-enhanced {
        background: var(--secondary-gradient);
        border: none;
        color: white;
        padding: 16px 32px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1.1rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 8px 25px rgba(245, 87, 108, 0.4);
        position: relative;
        overflow: hidden;
    }

    .send-btn-enhanced::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }

    .send-btn-enhanced:hover::before {
        left: 100%;
    }

    .send-btn-enhanced:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 15px 40px rgba(245, 87, 108, 0.6);
        color: white;
        text-decoration: none;
    }

    .send-btn-enhanced:active {
        transform: translateY(-1px) scale(1.02);
    }

    /* Animations */
    @keyframes slideInDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
    }

    @keyframes float {
        0%, 100% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-10px);
        }
    }

    @keyframes rotate {
        from {
            transform: rotate(0deg);
        }
        to {
            transform: rotate(360deg);
        }
    }

    @keyframes balanceGlow {
        0% {
            filter: brightness(1) drop-shadow(0 0 10px rgba(67, 252, 123, 0.3));
        }
        100% {
            filter: brightness(1.2) drop-shadow(0 0 20px rgba(67, 252, 123, 0.6));
        }
    }

    @keyframes countUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .wallet-header {
            padding: 1.5rem;
        }

        .wallet-header-title {
            font-size: 1.5rem;
        }

        .wallet-main-container {
            padding: 2rem 1.5rem;
        }

        .wallet-balance-main {
            font-size: 3rem;
        }

        .wallet-title-main {
            font-size: 1.8rem;
        }

        .wallet-icon-main {
            width: 80px;
            height: 80px;
            font-size: 36px;
        }

        .stats-container {
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .stats-card-enhanced {
            padding: 1.5rem;
        }

        .stats-number-enhanced {
            font-size: 1.8rem;
        }
    }

    @media (max-width: 480px) {
        body {
            padding: 10px 0;
        }

        .wallet-balance-main {
            font-size: 2.5rem;
        }

        .send-btn-enhanced {
            padding: 12px 24px;
            font-size: 1rem;
        }
    }

    /* Dark mode support */
    @media (prefers-color-scheme: dark) {
        :root {
            --glass-bg: rgba(0, 0, 0, 0.2);
            --glass-border: rgba(255, 255, 255, 0.1);
        }
    }

    /* Accessibility improvements */
    @media (prefers-reduced-motion: reduce) {
        * {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
        }
    }

    /* Focus states for accessibility */
    .back-btn-enhanced:focus,
    .send-btn-enhanced:focus,
    .history-btn-enhanced:focus {
        outline: 2px solid #fff;
        outline-offset: 2px;
    }
    .back-btn {
        border-radius: 30px;
        border: 1px solid #007bff;
        padding: 6px 16px;
        font-size: 0.9rem;
        margin-left:5px;

        color: #007bff;
        text-decoration: none;
        transition: all 0.3s ease-in-out;
    }

    .back-btn:hover {
        background-color: #007bff;
        color: white;
    }
</style>

<!-- Enhanced Wallet Header Section -->
<div class= " maint container py-2 px-0 mt-4">
    <div class="wallet-header">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center gap-3">
                    <div class="wallet-header-icon">💼</div>
                    <div>
                        <h1 class="wallet-header-title" style="color:rgb(4, 124, 4); text-shadow: 1px 1px 2px rgb(255, 183, 14)">My Digital Wallet</h1>
                        <p class="wallet-header-subtitle text-dark">Secure • Fast • Reliable financial management</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3 mt-md-0">
                <div class="user-info-card">
                    <div class="user-info-item">
                        <span>👤</span>
                        <span class="user-info-label" style="color:black; font-weight:400;">Holder:</span>
                        <span class="user-info-value" style="color:#8d5e2d; font-weight:800;">{{ Auth::user()->name }}</span>
                    </div>
                    <div class="user-info-item">
                        <span>🆔</span>
                        <span class="user-info-label" style="color:black; font-weight:400;">ID:</span>
                        <span class="user-info-value" style="color:#8d5e2d; font-weight:800;">{{ Auth::user()->memberId ?? 'N/A' }}</span>
                    </div>
                    <div class="user-info-item">
                        <span>🪪</span>
                        <span class="user-info-label" style="color:black; font-weight:400;">Role:</span>
                        <span class="user-info-value" style="color:#8d5e2d; font-weight:800;">{{ ucfirst(Auth::user()->role ?? 'member') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Back Button -->
    <div class="mb-4">
        <a href="{{ route('dashboard') }}" class="back-btn">
            ← Back to Dashboard
        </a>
    </div>


    <!-- Enhanced Stats Section -->
    <div class="stats-container">
        <div class="stats-card-enhanced" style=" background:#ffe7bdd3;  ">
            <div class="stats-icon">📊</div>
            <div class="stats-number-enhanced" style="color:#64310d;">{{ $totalTransactions }}</div>
            <div class="stats-label-enhanced " style="color:#904612; font-weight:800;">Total Transactions</div>
            <a href="{{ route('wallet.history') }}" class="history-btn-enhanced" title="View Transaction History">
                <i class="fas fa-history"></i>
            </a>
        </div>

        <div class="stats-card-enhanced"  style=" background:#c6e1fa;  ">
            <div class="stats-icon">📈</div>
            <div class="stats-number-enhanced" style="color:#0f477c;">₹{{ number_format($thisMonthTotal, 2) }}</div>
            <div class="stats-label-enhanced"  style="color:#306597; font-weight:800;">This Month</div>
        </div>

        <div class="stats-card-enhanced"  style=" background:#e7c4fed3;  ">
            <div class="stats-icon">💳</div>
            <div class="stats-number-enhanced" style="color:#68169ee1;">
                ₹{{ $lastTransaction ? number_format($lastTransaction->amount, 2) : '0.00' }}
            </div>
            <div class="stats-label-enhanced" style="color:#782aace1; font-weight:800;">Last Transaction</div>
        </div>
    </div>

    <!-- Main Wallet Balance Card -->
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8 col-xl-6">
            <div class="wallet-main-container" style="background-color:#fcfdd1; font-weight:800;">
                <!-- Wallet Icon -->
                <div class="wallet-icon-main">💰</div>

                <!-- Wallet Title -->
                <h2 class="wallet-title-main" style="color:#7d7e49; font-weight:800;text-shadow:1.4px 1.6px 2px rgba(225, 186, 71, 0.799);">Current Balance</h2>

                <!-- Balance Display -->
                <div class="wallet-balance-main" style="color:rgb(235, 239, 20);text-shadow:1.4px 1.6px 2px rgba(157, 25, 25, 0.799);">
                    ₹{{ number_format($wallet?->total_amount, 2) }}
                </div>

                <!-- Last Updated -->
                <div class="wallet-updated-main" style="color:#65663acf; font-weight:600;">
                    <i class="fas fa-clock"></i>
                    @if(isset($wallet->updated_at))
                        {{ \Carbon\Carbon::parse($wallet->updated_at)->format('d M Y, h:i A') }}
                    @else
                        Not Available
                    @endif                </div>

                <!-- Enhanced Action Button -->
                <a href="{{ route('wallet.send.form') }}" class="send-btn-enhanced">
                    <i class="fas fa-paper-plane"></i>
                    Send to Admin
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Add Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

@endsection
