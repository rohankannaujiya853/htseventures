@extends('master.layout')
@section('title', 'My Level Income')

@section('content')

<style>
    :root {
        --primary: #2563eb;
        --primary-light: #dbeafe;
        --primary-50: #eff6ff;
        --secondary: #7c3aed;
        --success: #10b981;
        --success-light: #d1fae5;
        --warning: #f59e0b;
        --warning-light: #fef3c7;
        --danger: #ef4444;
        --danger-light: #fee2e2;
        --dark: #1f2937;
        --dark-light: #374151;
        --light: #ffffff;
        --gray-50: #f9fafb;
        --gray-100: #f3f4f6;
        --gray-200: #e5e7eb;
        --gray-400: #9ca3af;
        --gray-600: #4b5563;
        --border: #e5e7eb;
        --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.05);
        --shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.05);
        --radius: 8px;
        --radius-lg: 12px;
        --transition: all 0.2s ease;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        background: var(--light);
        color: var(--dark);
        line-height: 1.5;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    /* Header Styles */
    .dashboard-header {
        background: var(--light);
        border-bottom: 1px solid var(--border);
        padding: 1.5rem 0;
        margin-bottom: 2rem;
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background: var(--gray-50);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        color: var(--dark);
        text-decoration: none;
        font-weight: 500;
        font-size: 0.875rem;
        transition: var(--transition);
        margin-bottom: 1rem;
    }

    .back-btn:hover {
        background: var(--gray-100);
        border-color: var(--gray-400);
        color: var(--dark);
    }

    .page-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 0.25rem;
    }

    .page-subtitle {
        font-size: 0.875rem;
        color: var(--gray-600);
    }

    /* Donation Card */
    .donation-card {
        background: var(--gray-50);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 1.5rem;
        margin-bottom: 2rem;
    }

    .donation-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1.5rem;
    }

    .donation-text {
        flex: 1;
    }

    .donation-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 0.5rem;
    }

    .donation-description {
        color: var(--gray-600);
        font-size: 0.875rem;
        margin: 0;
        line-height: 1.5;
    }

    .donate-btn {
        padding: 0.75rem 1.5rem;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: var(--radius);
        font-weight: 600;
        font-size: 0.875rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: var(--transition);
        white-space: nowrap;
    }

    .donate-btn:hover {
        background: #1d4ed8;
        color: white;
    }

    /* Section Card */
    .section-card {
        background: var(--light);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        margin-bottom: 2rem;
        overflow: hidden;
    }

    .section-header {
        background: var(--gray-50);
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--border);
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--dark);
    }

    .table-container {
        overflow-x: auto;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.875rem;
    }

    .data-table th {
        background: var(--gray-50);
        padding: 1rem 0.75rem;
        text-align: center;
        font-weight: 600;
        color: var(--gray-600);
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .data-table td {
        padding: 1rem 0.75rem;
        text-align: center;
        border-bottom: 1px solid var(--border);
        color: var(--dark-light);
        font-weight: 500;
    }

    .data-table tr:last-child td {
        border-bottom: none;
    }

    .data-table tr:hover {
        background: var(--gray-50);
    }

    .level-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        background: var(--primary);
        color: white;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.875rem;
    }

    .amount {
        font-weight: 600;
        color: var(--success);
        font-size: 0.875rem;
    }

    .bonus-detail {
        font-size: 0.75rem;
        color: var(--gray-400);
        margin-top: 0.25rem;
        display: block;
    }

    .gift-item {
        font-weight: 600;
        color: var(--secondary);
        font-size: 0.875rem;
        text-transform: uppercase;
    }

    /* Terms & Conditions */
    .terms-section {
        background: var(--light);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 2rem;
        margin-bottom: 2rem;
    }

    .terms-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--dark);
        text-align: center;
        margin-bottom: 1.5rem;
    }

    .terms-card {
        background: var(--gray-50);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .terms-card:last-child {
        margin-bottom: 0;
    }

    .terms-card-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .terms-list {
        list-style: none;
        padding: 0;
    }

    .terms-list li {
        padding: 0.5rem 0;
        color: var(--gray-600);
        font-size: 0.875rem;
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
        line-height: 1.5;
    }

    .terms-list li:before {
        content: "•";
        color: var(--primary);
        font-weight: bold;
        flex-shrink: 0;
        font-size: 1.2rem;
    }

    .terms-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.875rem;
        margin-top: 1rem;
    }

    .terms-table th {
        background: var(--light);
        padding: 0.75rem;
        text-align: center;
        font-weight: 600;
        color: var(--gray-600);
        border: 1px solid var(--border);
        font-size: 0.75rem;
        text-transform: uppercase;
    }

    .terms-table td {
        padding: 0.75rem;
        text-align: center;
        border: 1px solid var(--border);
        color: var(--dark-light);
    }

    .terms-note {
        font-size: 0.875rem;
        color: var(--gray-600);
        font-style: italic;
        margin-top: 1rem;
        padding-left: 0.5rem;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .container {
            padding: 0 0.75rem;
        }

        .dashboard-header {
            padding: 1rem 0;
            margin-bottom: 1.5rem;
        }

        .page-title {
            font-size: 1.25rem;
        }

        .donation-content {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }

        .donate-btn {
            width: 100%;
            justify-content: center;
        }

        .data-table {
            font-size: 0.75rem;
        }

        .data-table th,
        .data-table td {
            padding: 0.75rem 0.5rem;
        }

        .level-badge {
            width: 28px;
            height: 28px;
            font-size: 0.75rem;
        }

        .bonus-detail {
            font-size: 0.7rem;
        }

        .terms-section {
            padding: 1.5rem;
        }

        .terms-card {
            padding: 1rem;
        }

        .terms-table {
            font-size: 0.75rem;
        }

        .terms-table th,
        .terms-table td {
            padding: 0.5rem 0.25rem;
        }
    }

    @media (max-width: 480px) {
        .section-header {
            padding: 1rem;
        }

        .donation-card {
            padding: 1.25rem;
        }

        .data-table {
            font-size: 0.7rem;
        }

        .data-table th,
        .data-table td {
            padding: 0.5rem 0.25rem;
        }

        .terms-card {
            padding: 1rem;
        }
    }

    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .donation-card,
    .section-card,
    .terms-section {
        animation: fadeInUp 0.3s ease-out backwards;
    }

    .donation-card { animation-delay: 0.1s; }
    .section-card { animation-delay: 0.2s; }
    .terms-section { animation-delay: 0.3s; }

    /* Scrollbar Styling */
    .table-container::-webkit-scrollbar {
        height: 6px;
    }

    .table-container::-webkit-scrollbar-track {
        background: var(--gray-100);
        border-radius: 3px;
    }

    .table-container::-webkit-scrollbar-thumb {
        background: var(--gray-400);
        border-radius: 3px;
    }
</style>

<!-- Header Section -->
<div class="dashboard-header mt-4">
    <div class="container">
        <a href="{{ route('dashboard') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Back to Dashboard
        </a>
        <h1 class="page-title">Level Bonus Management System</h1>
        <p class="page-subtitle">Complete Level Structure with Bonus Details</p>
    </div>
</div>

<div class="container px-0">
    <!-- Donation Section -->
    <div class="donation-card">
        <div class="donation-content">
            <div class="donation-text">
                <div class="donation-title">Indian Army Fund</div>
                <p class="donation-description">एक कदम अपने देश के रक्षकों के लिए। 2% Donate करें।</p>
            </div>
            <a href="{{ route('donations.create') }}" class="donate-btn">
                <i class="fas fa-hand-holding-heart"></i>
                Donate Now
            </a>
        </div>
    </div>

    <!-- Bonus Levels Table -->
    <div class="section-card">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-trophy"></i>
                Level Bonus Breakdown
            </h2>
        </div>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th rowspan="2">Level</th>
                        <th rowspan="2">Members</th>
                        <th colspan="6">Bonus</th>
                    </tr>
                    <tr>
                        <th>Referral</th>
                        <th>Perform</th>
                        <th>Magic</th>
                        <th>Scholar</th>
                        <th>Repurchase</th>
                        <th>Medical Fund</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($levels as $level)
                        <tr>
                            <td><span class="level-badge">{{ $level->level }}</span></td>
                            <td><strong>{{ number_format($level->members) }}</strong></td>
                            <td>
                                <span class="amount">₹{{ number_format($level->referral_bonus) }}</span>
                                <small class="bonus-detail">Per referral follows the joining plan set by admin</small>
                            </td>
                            <td>
                                <span class="amount">₹{{ number_format($level->perform_bonus) }}</span>
                                <small class="bonus-detail">On Completion</small>
                            </td>
                            <td>
                                <span class="gift-item">{{ $level->magic_bonus }}</span>
                                <small class="bonus-detail">Gift Item</small>
                            </td>
                            <td>
                                <span class="amount">₹{{ number_format($level->scholar_bonus) }}</span>
                            </td>
                            <td>
                                <span class="amount">{{ $level->repurchase_income }}</span>
                                <small class="bonus-detail">Repurchase Income</small>
                            </td>
                            <td>
                                <span class="amount">{{ $level->medical_fund_bonus }}</span>
                                <small class="bonus-detail">Medical Support</small>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

        <div class="terms-section">
            <h3 class="terms-title">Referral count bonus</h3>
            <div class="terms-card">
                <p>Referral rupees come from the joining plan:</p>
                <ul class="terms-list">
                    @foreach($packages as $package)
                        <li>{{ $package['label'] }}: deposit ₹{{ number_format($package['amount']) }}, referral ₹{{ number_format($package['referral']) }}</li>
                    @endforeach
                </ul>
                <div class="table-container">
                    <table class="terms-table">
                        <thead>
                            <tr><th>Referrals</th><th>Bonus</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>1 referral</td><td>₹1,000</td></tr>
                            <tr><td>10 referrals</td><td>₹10,000</td></tr>
                            <tr><td>100 referrals</td><td>₹1,00,000</td></tr>
                            <tr><td>1,000 referrals</td><td>₹10,00,000</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Terms & Conditions -->
        <div class="terms-section">
            <h3 class="terms-title">📜 Terms & Conditions</h3>

            <div class="terms-card">
                <h5 class="terms-card-title">
                    <i class="fas fa-heartbeat"></i>
                    Medical Fund & Sister Spot Fund
                </h5>
                <ul class="terms-list">
                    <li>You can avail the Medical Fund benefit only once a year.</li>
                    <li>To avail Medical Fund and Sister Spot Fund, it is mandatory to do at least 5 referrals every year from your ID.</li>
                    <li>If you do not fulfill this condition, you cannot avail these benefits.</li>
                </ul>
            </div>

            <div class="terms-card">
                <h5 class="terms-card-title">
                    <i class="fas fa-ring"></i>
                    Marriage Fund Distribution Plan
                </h5>
                <ul class="terms-list">
                    <li>The number of IDs generated in one year (₹45 from each ID) will be equally distributed among the number of marriages in the next year.</li>
                </ul>

                <div class="table-container">
                    <table class="terms-table">
                        <thead>
                            <tr>
                                <th>Example</th>
                                <th>Calculation</th>
                                <th>Total Distribution Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>100 IDs generated</td>
                                <td>100 x ₹45 = ₹4500</td>
                                <td>Distributed ₹1500 each to 3 people</td>
                            </tr>
                            <tr>
                                <td>1000 IDs generated</td>
                                <td>1000 x ₹45 = ₹45000</td>
                                <td>Distributed ₹5000 each to 9 people</td>
                            </tr>
                            <tr>
                                <td>5000 IDs generated</td>
                                <td>5000 x ₹45 = ₹225000</td>
                                <td>Distributed ₹11250 each to 20 people</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <p class="terms-note">🔔 This distribution will be applicable for marriages in the <strong>next year</strong>.</p>
            </div>
        </div>
</div>

@endsection
