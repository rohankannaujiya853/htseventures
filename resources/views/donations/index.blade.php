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
            border-radius:  15px;
            margin-bottom: 2rem;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .history-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            padding: 0.1rem;
            overflow-x: auto; /* ✅ Table responsive */
        }

        .table thead {
            background-color: var(--army-green);
            color: #fff;
        }

        .table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .table tbody tr:hover {
            background-color: rgba(74,93,35,0.1);
        }

        .alert-success {
            background-color: rgba(74, 93, 35, 0.15);
            border-color: var(--army-green);
            color: var(--army-dark);
            border-radius: 5px;
        }

        /* ✅ Mobile friendly styles */
        @media (max-width: 768px) {
            .table thead {
                display: none; /* Hide header on small screens */
            }

            .table tbody tr {
                display: block;
                margin-bottom: 1rem;
                border: 1px solid #ddd;
                border-radius: 8px;
                padding: 0.5rem;
                box-shadow: 0 2px 6px rgba(0,0,0,0.05);
            }

            .table tbody td {
                display: flex;
                justify-content: space-between;
                text-align: left;
                padding: 0.5rem 0.8rem;
                border: none;
                border-bottom: 1px solid #eee;
            }

            .table tbody td:last-child {
                border-bottom: none;
            }

            .table tbody td::before {
                content: attr(data-label);
                font-weight: bold;
                color: var(--army-dark);
            }
        }
    </style>

    <header class="page-header mt-4">
        <div class="container">
            <h1 class="mb-0"><i class="fas fa-history me-2"></i>Donation History</h1>
            <p class="lead mb-0">Track your contributions to the Army Fund</p>
        </div>
    </header>

    <div class="container px-0">
        {{-- ✅ Success Message --}}
        @if(session('success'))
            <div class="alert alert-success text-center mb-4">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif

        <div class="history-container ">
            <table class="table table-bordered text-center align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Member ID</th>
                        <th>Name</th>
                        <th>Amount</th>
                        <th>Slip/Scanner</th>
                        <th>Date</th>
                        <th>Details</th>
                    </tr>
                </thead>
<tbody>
    @forelse($donations as $donation)
        <tr>
            <td data-label="No.">{{ $loop->iteration }}</td>
            <td data-label="Member ID">{{ $donation->user->memberId }}</td>
            <td data-label="Name">{{ $donation->name }}</td>
            <td data-label="Amount" class="fw-bold text-success">
                ₹{{ number_format($donation->amount,2) }}
            </td>
            <td data-label="Slip/Scanner">
                @if($donation->image)
                    <a href="{{ asset('storage/'.$donation->image) }}" target="_blank">
                        <img src="{{ asset('storage/'.$donation->image) }}" width="50" class="rounded shadow-sm">
                    </a>
                @else
                    <span class="text-muted">-</span>
                @endif
            </td>
            <td data-label="Date">{{ $donation->created_at->format('d M Y h:i A') }}</td>
            <td data-label="Details">
                <x-view-button :title="'Donation by '.$donation->name" :link="$donation->image ? asset('storage/'.$donation->image) : null" link-label="Open slip" :fields="[
                    'Member ID' => $donation->user->memberId ?? null,
                    'Name' => $donation->name,
                    'Amount' => '₹'.number_format($donation->amount, 2),
                    'Date' => $donation->created_at->format('d M Y, h:i A'),
                ]" />
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7" class="text-center py-5">
                <img src="{{ asset('images/no-data.png') }}" alt="No Donations" width="120" class="mb-3 opacity-75">
                <p class="text-muted mb-0">No donations found.</p>
            </td>
        </tr>
    @endforelse
</tbody>
            </table>
        </div>
    </div>
@endsection
