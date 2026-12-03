@extends('master.layout')
@section('title', 'Referral Members')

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

    body {
        background: var(--light);
        color: var(--dark);
        line-height: 1.5;
    }

    .dashboard-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    /* Header Section */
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
        margin-bottom: 0.25rem;
    }

    .page-subtitle {
        font-size: 0.875rem;
        color: var(--gray-600);
        margin: 0;
    }

    /* Referrer Info Card */
    .referrer-card {
        background: var(--light);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 1.5rem;
        margin-bottom: 2rem;
        transition: var(--transition);
    }

    .referrer-card:hover {
        box-shadow: var(--shadow-md);
        border-color: var(--gray-200);
    }

    .referrer-info {
        display: flex;
        justify-content: space-between;
        align-items: start;
        gap: 1.5rem;
        flex-wrap: wrap;
    }

    .member-info {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        flex: 1;
    }

    .member-name {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--dark);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .member-details {
        display: flex;
        gap: 1.5rem;
        flex-wrap: wrap;
    }

    .member-detail {
        font-size: 0.875rem;
        color: var(--gray-600);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .member-id {
        font-weight: 600;
        color: var(--primary);
    }

    /* Stats Section */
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
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--dark);
        margin: 0;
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
        text-align: left;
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
        text-align: left;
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

    .status-active {
        background: var(--success-light);
        color: var(--success);
    }

    .status-inactive {
        background: var(--danger-light);
        color: var(--danger);
    }

    /* Empty State */
    .empty-state {
        background: var(--warning-light);
        border: 1px solid var(--warning);
        border-radius: var(--radius);
        padding: 2rem;
        text-align: center;
        color: var(--dark);
    }

    .empty-state-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    .empty-state-text {
        font-size: 1rem;
        font-weight: 500;
        margin: 0;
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
    }

    @media (max-width: 768px) {
        .dashboard-container {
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

        .data-table {
            font-size: 0.8rem;
        }

        .data-table th,
        .data-table td {
            padding: 0.75rem 0.5rem;
        }

        .referrer-card {
            padding: 1.25rem;
        }

        .member-details {
            flex-direction: column;
            gap: 0.75rem;
        }
    }

    @media (max-width: 480px) {
        .stat-icon {
            width: 40px;
            height: 40px;
            font-size: 1.125rem;
        }

        .referrer-info {
            flex-direction: column;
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
    .referrer-card {
        animation: fadeInUp 0.3s ease-out backwards;
    }

    .stat-card:nth-child(1) { animation-delay: 0.1s; }
    .stat-card:nth-child(2) { animation-delay: 0.2s; }
    .stat-card:nth-child(3) { animation-delay: 0.3s; }
    .stat-card:nth-child(4) { animation-delay: 0.4s; }
    .referrer-card { animation-delay: 0.5s; }
    .section-card { animation-delay: 0.6s; }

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

<div class="dashboard-container">
    <!-- Header Section -->
    <div class="dashboard-header">
        <div class="header-content px-4">
            <div class="header-left">
                <a href="{{ route('dashboard') }}" class="back-btn">
                    <i class="fas fa-arrow-left"></i>
                    Back to Dashboard
                </a>
                <h1 class="page-title">Referral Network Dashboard</h1>
                <p class="page-subtitle">Track and manage your referral network performance</p>
            </div>
        </div>
    </div>

    <!-- Referrer Info Card -->
    <div class="referrer-card">
        <div class="referrer-info">
            <div class="member-info">
                <div class="member-name">
                    <i class="fas fa-user-circle"></i>
                    Referred by: {{ $referrer->name }}
                </div>
                <div class="member-details">
                    <div class="member-detail">
                        <i class="fas fa-id-card"></i>
                        Member ID: <span class="member-id">{{ $referrer->memberId }}</span>
                    </div>
                    <div class="member-detail">
                        <i class="fas fa-calendar-alt"></i>
                        Joined: {{ $referrer->created_at->format('d M Y') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    @php
        $totalReferrals = $referrals->count();
        $activeMembers = $referrals->where('status', 'active')->count();
        $inactiveMembers = $referrals->where('status', 'inactive')->count();
        $activeRate = $totalReferrals > 0 ? round(($activeMembers / $totalReferrals) * 100) : 0;
    @endphp

    <!-- Stats Section -->
    <div class="stats-grid px-0">
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-content">
                    <div class="stat-value">{{ $totalReferrals }}</div>
                    <div class="stat-label">Total Referrals</div>
                    <div class="stat-description">All referred members</div>
                </div>
                <div class="stat-icon primary">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-content">
                    <div class="stat-value">{{ $activeMembers }}</div>
                    <div class="stat-label">Active Members</div>
                    <div class="stat-description">{{ $activeRate }}% active rate</div>
                </div>
                <div class="stat-icon success">
                    <i class="fas fa-user-check"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-content">
                    <div class="stat-value">{{ $inactiveMembers }}</div>
                    <div class="stat-label">Inactive Members</div>
                    <div class="stat-description">{{ 100 - $activeRate }}% inactive rate</div>
                </div>
                <div class="stat-icon warning">
                    <i class="fas fa-user-times"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-content">
                    <div class="stat-value">{{ $referrals->where('created_at', '>=', now()->startOfMonth())->count() }}</div>
                    <div class="stat-label">This Month</div>
                    <div class="stat-description">New referrals</div>
                </div>
                <div class="stat-icon primary">
                    <i class="fas fa-calendar-plus"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Referrals Table -->
    @if($referrals->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">📭</div>
            <p class="empty-state-text">No referrals found for this member.</p>
        </div>
    @else
        <div class="section-card ">
            <div class="section-header">
                <h2 class="section-title"> <i class="fas fa-users"></i> Referred Members</h2>
            </div>
            <div class="table-container px-2">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Member ID</th>
                            <th>Name</th>
                            <th>Mobile</th>
                            <th>Email</th>
                            <th>Joined At</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($referrals as $member)
                            <tr>
                                <td><span class="member-id">{{ $member->memberId }}</span></td>
                                <td>{{ $member->name }}</td>
                                <td>{{ $member->phone }}</td>
                                <td>{{ $member->email }}</td>
                                <td>{{ $member->created_at->format('d-m-Y') }}</td>
                                <td>
                                    <span class="status-badge status-{{ $member->status == 'active' ? 'active' : 'inactive' }}">
                                        {{ ucfirst($member->status) }}
                                    </span>
                                </td>
                                <td><x-member-view :member="$member" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

@endsection
