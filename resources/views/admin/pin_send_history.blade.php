@extends('master.layout')
@section('title', 'PIN Send History')

@section('content')
    <div class="container p-0 mt-5" id="pinHistoryBox">
        <!-- 🔰 Header -->
        <center>
            <div class="p-2 mb-4" style="background-color: #fce7d2;">
                <h3 class="fw-bold mb-3 mb-md-0" style="color:#b45f06; font-weight:bold; font-size: 1.8rem;">📚 PIN Send
                    History</h3>
            </div>
        </center>

        <div class="row mb-4">
            <div class="col-6 d-flex justify-content-start">
                <a href="{{ route('admin.pin.request.list') }}"
                    class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold p-1">
                    <i class="bi bi-arrow-left"></i> &nbsp;<span style="font-size:1.1rem;">Back</span>
                </a>
            </div>
            <div class="col-6 d-flex justify-content-end">
                <a href="{{ route('dashboard') }}" class="btn btn-success btn-sm rounded-pill px-3 fw-bold p-1">
                    <i class="bi bi-house"></i> &nbsp;<span style="font-size:1.1rem;">Dashboard</span>
                </a>
            </div>
        </div>

        <!-- 📋 Table -->
        <div class="card-body p-0 shadow-sm rounded">
            @if ($pins->count())
                <div class="table-responsive">
                    <table class="table align-middle mb-0 table-border theme-table text-center"
                        style="color: #111; background-color: #fef7f0;">
                        <thead class="theme-table-header" style="background-color: #fce7d2; color:#8a5721;">
                            <tr>
                                <th class="px-3 py-3 theme-text-muted">No.</th>
                                <th class="px-3 py-3 theme-text-muted">🔑 E-PIN</th>
                                <th class="px-3 py-3 theme-text-muted">🧑‍💼 Member ID</th>
                                <th class="px-3 py-3 theme-text-muted">📌 Status</th>
                                <th class="px-3 py-3 theme-text-muted">📅 Sent Date</th>
                                <th class="px-3 py-3 theme-text-muted">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pins as $index => $pin)
                                <tr class="border-bottom theme-table-row text-center table-row">
                                    <td class="px-3 py-3">
                                        <span class="badge theme-badge-light rounded-pill px-3 py-2"
                                            style="color: #111; font-size: 1.1rem;">{{ $index + 1 }}.</span>
                                    </td>
                                    <td class="px-3 py-3">
                                        <span class="text-monospace fw-semibold theme-text">{{ $pin->epin_number }}</span>
                                    </td>
                                    <td class="px-3 py-3">
                                        <div class="d-flex align-items-center justify-content-center">
                                            <div class="avatar-circle bg-orange bg-opacity-10 rounded-circle me-3 d-flex align-items-center justify-content-center"
                                                style="width: 40px; height: 40px; background-color: #f9d0a6 !important;">
                                                <span class="text-orange fw-bold"
                                                    style="color: #b45f06;">{{ substr($pin->user_id, 0, 1) }}</span>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-semibold theme-text">{{ $pin->user_id }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-3">
                                        <span
                                            class="badge bg-{{ $pin->status == 'un-used' ? 'success' : ($pin->status == 'used' ? 'danger' : 'warning') }} bg-opacity-10 text-{{ $pin->status == 'un-used' ? 'success' : ($pin->status == 'used' ? 'danger' : 'warning') }} border border-{{ $pin->status == 'un-used' ? 'success' : ($pin->status == 'used' ? 'danger' : 'warning') }} rounded-pill px-3 py-2">
                                            {{ ucfirst($pin->status) }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3">
                                        <span class="theme-text fw-semibold">
                                            <i class="bi bi-calendar-event me-1"></i>
                                            {{ $pin->created_at->format('d M Y h:i A') }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3">
                                        <x-view-button :title="'E-PIN '.$pin->epin_number" :fields="[
                                            'E-PIN' => $pin->epin_number,
                                            'Member ID' => $pin->user_id,
                                            'Price' => $pin->price,
                                            'Status' => ucfirst((string) $pin->status),
                                            'Used by' => $pin->used_member_details,
                                            'Sent on' => $pin->created_at->format('d M Y, h:i A'),
                                            'Used on' => $pin->date_of_use ? \Carbon\Carbon::parse($pin->date_of_use)->format('d M Y, h:i A') : null,
                                        ]" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="empty-state">
                        <div class="icon-shape bg-orange bg-opacity-10 rounded-circle mx-auto mb-4"
                            style="width: 80px; height: 80px; background-color: #f9d0a6 !important;">
                            <i data-feather="inbox" class="text-orange mt-3" style="color: #b45f06;" width="40"
                                height="40"></i>
                        </div>
                        <h5 class="theme-text-muted mb-2">No History Found</h5>
                        <p class="theme-text-muted mb-0">Currently there are no PIN send history records.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            gsap.from("#pinHistoryBox", {
                duration: 1,
                y: 40,
                opacity: 0,
                ease: "power2.out"
            });

            gsap.from(".table-row", {
                opacity: 0,
                y: 20,
                duration: 0.6,
                stagger: 0.1,
                ease: "power2.out"
            });
        });
    </script>
@endpush

@push('styles')
    <style>
        /* Orange/Brown Theme Colors */
        :root {
            --orange-primary: #e69138;
            --orange-dark: #b45f06;
            --orange-light: #f6b26b;
            --orange-lighter: #f9d0a6;
            --orange-lightest: #fce7d2;
            --orange-bg: #fef7f0;
        }

        .theme-text-muted {
            color: #8a5721 !important;
        }

        .theme-text {
            color: #2e1d0b;
        }

        .theme-table-header {
            background-color: #fce7d2;
        }

        .theme-table-row:hover {
            background-color: #f9d0a6;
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
            background-color: #e69138;
            border-color: #e69138;
        }

        .btn-primary:hover {
            background-color: #cf8232;
            border-color: #cf8232;
        }

        .btn-outline-primary {
            color: #e69138;
            border-color: #e69138;
        }

        .btn-outline-primary:hover {
            background-color: #e69138;
            border-color: #e69138;
        }

        table.table-hover tbody tr:hover {
            background-color: #f9d0a6;
            transform: scale(1.01);
            transition: all 0.2s ease-in-out;
        }

        .fade-message {
            transition: opacity 0.5s ease;
        }

        img.img-thumbnail {
            border-radius: 0.5rem;
            object-fit: cover;
        }

        @media (max-width: 576px) {

            h2,
            h3 {
                font-size: 1.3rem;
            }

            .btn-sm {
                font-size: 0.8rem;
                padding: 6px 10px;
            }

            table th,
            table td {
                font-size: 0.75rem;
                padding: 6px;
            }

            img.img-thumbnail {
                width: 40px;
                height: 40px;
            }

            .avatar-circle {
                width: 30px !important;
                height: 30px !important;
                font-size: 0.8rem;
            }
        }

        .empty-state {
            color: #8a5721;
        }

        /* Additional styles for consistency */
        .text-monospace {
            font-family: 'Courier New', monospace;
        }

        .theme-badge-light {
            background-color: #f2c89b;
            color: #2e1d0b;
        }

        /* Orange theme specific styles */
        .text-orange {
            color: #b45f06 !important;
        }

        .bg-orange {
            background-color: #f9d0a6 !important;
        }

        .border-orange {
            border-color: #e69138 !important;
        }

        /* Enhanced hover effects with orange theme */
        .table-row:hover {
            background: linear-gradient(135deg, #fef7f0 0%, #f9d0a6 100%);
            box-shadow: 0 2px 8px rgba(230, 145, 56, 0.15);
        }

        /* Custom scrollbar for orange theme */
        .table-responsive::-webkit-scrollbar {
            height: 8px;
        }

        .table-responsive::-webkit-scrollbar-track {
            background: #fef7f0;
            border-radius: 4px;
        }

        .table-responsive::-webkit-scrollbar-thumb {
            background: #e69138;
            border-radius: 4px;
        }

        .table-responsive::-webkit-scrollbar-thumb:hover {
            background: #cf8232;
        }
    </style>
@endpush
