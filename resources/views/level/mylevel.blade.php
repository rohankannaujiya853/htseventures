@extends('master.layout')
@section('title', 'Level Bonus Dashboard')
@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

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

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 2rem;
        }

        .header-left {
            flex: 1;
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
            margin-bottom: 0.5rem;
        }

        .member-info {
            background: var(--gray-50);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.25rem;
            min-width: 280px;
        }

        .member-name {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.25rem;
        }

        .member-id {
            font-size: 0.875rem;
            color: var(--gray-600);
            margin-bottom: 0.75rem;
        }

        .member-badges {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.375rem 0.75rem;
            background: var(--light);
            border: 1px solid var(--border);
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--gray-600);
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.25rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--light);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.5rem;
            transition: var(--transition);
        }

        .stat-card:hover {
            box-shadow: var(--shadow-md);
            border-color: var(--gray-200);
        }

        .stat-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 0.75rem;
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .stat-icon.primary { background: var(--primary-50); color: var(--primary); }
        .stat-icon.success { background: var(--success-light); color: var(--success); }
        .stat-icon.warning { background: var(--warning-light); color: var(--warning); }
        .stat-icon.info { background: #ecfeff; color: #0e7490; }

        .stat-content {
            flex: 1;
        }

        .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--dark);
            line-height: 1;
            margin-bottom: 0.25rem;
        }

        .stat-label {
            font-size: 0.875rem;
            color: var(--gray-600);
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .stat-description {
            font-size: 0.75rem;
            color: var(--gray-400);
            line-height: 1.4;
        }

        .stat-progress {
            margin-top: 0.75rem;
        }

        .progress-bar {
            height: 6px;
            background: var(--gray-200);
            border-radius: 3px;
            overflow: hidden;
            margin-bottom: 0.375rem;
        }

        .progress-fill {
            height: 100%;
            border-radius: 3px;
            transition: width 0.5s ease;
        }

        .progress-fill.primary { background: var(--primary); }
        .progress-fill.success { background: var(--success); }
        .progress-fill.warning { background: var(--warning); }

        .progress-text {
            font-size: 0.75rem;
            color: var(--gray-600);
            text-align: right;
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
            font-size: 0.75rem;
        }

        .amount {
            font-weight: 600;
            color: var(--success);
            font-size: 0.875rem;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.375rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-done {
            background: var(--success-light);
            color: var(--success);
        }

        .status-pending {
            background: var(--warning-light);
            color: var(--warning);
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

        /* Responsive Design */
        @media (max-width: 1024px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }

            .header-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .member-info {
                width: 100%;
                min-width: auto;
            }
        }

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

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 0.875rem;
            }

            .stat-card {
                padding: 1.25rem;
            }

            .stat-value {
                font-size: 1.5rem;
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
                font-size: 0.8rem;
            }

            .data-table th,
            .data-table td {
                padding: 0.75rem 0.5rem;
            }
        }

        @media (max-width: 480px) {
            .member-badges {
                flex-direction: column;
                align-items: flex-start;
            }

            .section-header {
                padding: 1rem;
            }

            .donation-card {
                padding: 1.25rem;
            }

            .stat-icon {
                width: 40px;
                height: 40px;
                font-size: 1.125rem;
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

        .stat-card,
        .section-card,
        .donation-card {
            animation: fadeInUp 0.3s ease-out backwards;
        }

        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        .stat-card:nth-child(4) { animation-delay: 0.4s; }
        .section-card { animation-delay: 0.5s; }
        .donation-card { animation-delay: 0.6s; }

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
    <div class="dashboard-header">
        <div class="container ">
            <div class="header-content">
                <div class="header-left">
                    <a href="{{ route('dashboard') }}" class="back-btn">
                        <i class="fas fa-arrow-left"></i>
                        <span>Back to Dashboard</span>
                    </a>
                    <h1 class="page-title">Level Bonus Dashboard</h1>
                </div>

                <div class="member-info">
                    <div class="member-name">{{ $rootMember->name }}</div>
                    <div class="member-id">ID: {{ $rootMember->memberId }}</div>
                    <div class="member-badges">
                        <span class="badge">
                            <i class="fas fa-calendar-alt"></i>
                            Joined {{ $rootMember->created_at->format('M Y') }}
                        </span>
                        <span class="badge bg-success text-white">
                            <i class="fas fa-{{ $rootMember->status === 'active' ? 'check-circle' : 'clock' }}"></i>
                            {{ ucfirst($rootMember->status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container px-0">
        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-content">
                        <div class="stat-value">{{ $totalMembers ?? 0 }}</div>
                        <div class="stat-label">Total Members</div>
                        <div class="stat-description">Across all levels in your network</div>
                    </div>
                    <div class="stat-icon primary">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-content">
                        <div class="stat-value">{{ $activeMembers ?? 0 }}</div>
                        <div class="stat-label">Active Members</div>
                        <div class="stat-description">Currently active in network</div>
                    </div>
                    <div class="stat-icon success">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
                @php
                    $rate = $totalMembers > 0 ? round(($activeMembers / $totalMembers) * 100, 1) : 0;
                @endphp
                <div class="stat-progress">
                    <div class="progress-bar">
                        <div class="progress-fill success" style="width: {{ $rate }}%"></div>
                    </div>
                    <div class="progress-text">{{ $rate }}% active rate</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-content">
                        <div class="stat-value">{{ $inactiveMembers ?? 0 }}</div>
                        <div class="stat-label">Inactive Members</div>
                        <div class="stat-description">Not currently active</div>
                    </div>
                    <div class="stat-icon warning">
                        <i class="fas fa-user-times"></i>
                    </div>
                </div>
                <div class="stat-progress">
                    <div class="progress-bar">
                        <div class="progress-fill warning" style="width: {{ 100 - $rate }}%"></div>
                    </div>
                    <div class="progress-text">{{ 100 - $rate }}% inactive rate</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-content">
                        <div class="stat-value">{{ $directReferrals ?? 0 }}/5</div>
                        <div class="stat-label">Referral Distribution</div>
                        <div class="stat-description">Direct vs overflow members</div>
                    </div>
                    <div class="stat-icon info">
                        <i class="fas fa-sitemap"></i>
                    </div>
                </div>
                <div class="stat-description" style="margin-top: 0.5rem;">Direct: {{ $directReferrals ?? 0 }} | Overflow: {{ $overflowMembers ?? 0 }}</div>
            </div>
        </div>

        <!-- Bonus Levels Table -->
        <div class="section-card">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="fas fa-chart-line"></i>
                    Bonus Levels Breakdown
                </h2>
            </div>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Level</th>
                            <th>Required</th>
                            <th>Total</th>
                            <th>Direct</th>
                            <th>Overflow</th>
                            <th>Active</th>
                            <th>Inactive</th>
                            <th>Referral</th>
                            <th>Perform</th>
                            <th>Scholar</th>
                            <th>Magic</th>
                            <th>Repurchase</th>
                            <th>Medical</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($levels as $row)
                            <tr>
                                <td><span class="level-badge">{{ $row->level }}</span></td>
                                <td>{{ $row->members }}</td>
                                <td><strong>{{ $row->total_members }}</strong></td>
                                <td>{{ $row->direct_referrals ?? 0 }}</td>
                                <td>{{ $row->overflow_members ?? 0 }}</td>
                                <td><strong>{{ $row->current_members }}</strong></td>
                                <td>{{ $row->inactive_members }}</td>
                                <td class="amount">₹{{ number_format(floatval($row->referral_bonus)) }}</td>
                                <td class="amount">₹{{ number_format(floatval($row->perform_bonus)) }}</td>
                                <td class="amount">₹{{ number_format(floatval($row->scholar_bonus)) }}</td>
                                <td class="amount">₹{{ number_format(floatval($row->magic_bonus)) }}</td>
                                <td class="amount">{{ $row->repurchase_income }}</td>
                                <td class="amount">₹{{ number_format(floatval($row->medical_fund_bonus)) }}</td>
                                <td>
                                    <span class="status-badge {{ $row->status === 'Done' ? 'status-done' : 'status-pending' }}">
                                        <i class="fas fa-{{ $row->status === 'Done' ? 'check-circle' : 'clock' }}"></i>
                                        {{ $row->status === 'Done' ? 'Done' : 'Pending' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Donation Section -->
        <div class="donation-card">
            <div class="donation-content">
                <div class="donation-text">
                    <div class="donation-title">Support Indian Army Fund</div>
                    <p class="donation-description">एक कदम अपने देश के रक्षकों के लिए। 2% Donate करें और राष्ट्र निर्माण में भाग लें।</p>
                </div>
                <a href="{{ route('donations.create') }}" class="donate-btn">
                    <i class="fas fa-hand-holding-heart"></i>
                    Donate Now
                </a>
            </div>
        </div>
    </div>

@endsection
