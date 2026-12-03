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

        .fund-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin: 0 0 16px; }
        .fund-card { display: block; text-decoration: none; border-radius: 18px; padding: 14px 16px; color: #111; box-shadow: 0 10px 22px rgba(20,40,80,.08); min-height: 132px; }
        .fund-card b { display: block; font-size: 26px; line-height: 1.1; margin: 6px 0 2px; color: #111; }
        .fund-card span, .fund-card small, .fund-card strong { color: #111; }
        .fund-card strong { font-size: 13px; }
        .fund-card small { display: block; font-weight: 600; }
        .fund-card em { display: inline-block; margin-top: 8px; font-style: normal; font-weight: 800; font-size: 12px; color: #111; }
        .fund-card:nth-child(1) { background: linear-gradient(145deg, #dcfce7, #f0fdf4); }
        .fund-card:nth-child(2) { background: linear-gradient(145deg, #ffedd5, #fff7ed); }
        .fund-card:nth-child(3) { background: linear-gradient(145deg, #ede9fe, #f5f3ff); }
        .fund-card:nth-child(4) { background: linear-gradient(145deg, #dbeafe, #eff6ff); }
        .fund-card:hover { transform: translateY(-2px); }
        @media (max-width: 900px) { .fund-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 560px) { .fund-grid { grid-template-columns: 1fr; } }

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

    <h1>Funds</h1>
    <div class="fund-grid">
        @foreach($funds as $fund)
            <a class="fund-card" href="{{ $fund['url'] }}">
                <strong>{{ $fund['title'] }}</strong>
                <b>{{ $fund['value'] }}</b>
                <small>{{ $fund['text'] }}</small>
                <small>{{ $fund['note'] }}</small>
                <em>{{ $fund['action'] }}</em>
            </a>
        @endforeach
    </div>
    <h2>Army donation slips</h2>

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
