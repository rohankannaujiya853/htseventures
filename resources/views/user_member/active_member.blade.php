@extends('master.layout')
@section('title', 'Active Members')

@section('content')
    <div class="container p-0 mt-5" id="memberListBox">
        <h3 class="mb-4 text-center theme-text fw-bold">✅ Active Members</h3>

        <!-- ✅ Session Alerts -->
        @if (session('success'))
            <div class="alert alert-success text-center">
                {{ session('success') }}
            </div>
        @elseif(session('error'))
            <div class="alert alert-danger text-center">
                {{ session('error') }}
            </div>
        @endif

        <!-- ✅ Members Table -->
        <div class="card-body p-0">
            @if ($members->count())
                <div class="table-responsive">
                    <table class="table align-middle mb-0 theme-table" style="color: #111;">
                        <thead class="theme-table-header text-center">
                            <tr>
                                <th class="border-0 px-4 py-3 fw-semibold theme-text-muted">No.</th>
                                <th class="border-0 px-4 py-3 fw-semibold theme-text-muted">Member Details</th>
                                <th class="border-0 px-4 py-3 fw-semibold theme-text-muted">Email</th>
                                <th class="border-0 px-4 py-3 fw-semibold theme-text-muted">Phone</th>
                                <th class="border-0 px-4 py-3 fw-semibold theme-text-muted">Country</th>
                                <th class="border-0 px-4 py-3 fw-semibold theme-text-muted">Status</th>
                                <th class="border-0 px-4 py-3 fw-semibold theme-text-muted">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($members as $index => $member)
                                <tr class="border-bottom theme-table-row text-center">
                                    <td class="px-4 py-3">
                                        <span class="badge theme-badge-light rounded-pill px-3 py-2"
                                            style="color: #111; font-size: 1.1rem;">{{ $index + 1 }}.</span>
                                    </td>
                                    <td class="px-4 py-3 text-start">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-circle bg-primary bg-opacity-10 rounded-circle me-3 d-flex align-items-center justify-content-center"
                                                style="width: 40px; height: 40px;">
                                                <span class="text-primary fw-bold">{{ substr($member->name, 0, 1) }}</span>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-semibold theme-text">{{ $member->name }}</h6>
                                                <small class="theme-text-muted">ID: {{ $member->memberId }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">{{ $member->email }}</td>
                                    <td class="px-4 py-3">{{ $member->phone }}</td>
                                    <td class="px-4 py-3">{{ $member->country }}</td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3 py-2">
                                            {{ ucfirst($member->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3"><x-member-view :member="$member" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="empty-state">
                        <div class="icon-shape bg-primary bg-opacity-10 rounded-circle mx-auto mb-4"
                            style="width: 80px; height: 80px;">
                            <i data-feather="users" class="text-primary" width="40" height="40"></i>
                        </div>
                        <h5 class="theme-text-muted mb-2">No Active Members Found</h5>
                        <p class="theme-text-muted mb-0">There are currently no active members to display.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('styles')
    <style>
        @media (max-width: 576px) {
            h3 {
                font-size: 1.2rem;
            }

            .form-control-lg {
                font-size: 1rem;
                padding: 0.6rem 0.8rem;
            }

            table th,
            table td {
                font-size: 0.85rem;
                padding: 6px;
            }
        }

        .theme-text-muted {
            color: #6c757d !important;
        }

        .theme-text {
            color: #212529;
        }

        .theme-table-header {
            background-color: #f8f9fa;
        }

        .theme-table-row:hover {
            background-color: #f1f1f1;
        }

        .avatar-circle {
            font-size: 1rem;
            font-weight: bold;
        }

        .badge {
            font-size: 0.75rem;
        }

        .alert {
            font-size: 0.95rem;
        }

        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }

        .empty-state {
            color: #6c757d;
        }
    </style>
@endpush
