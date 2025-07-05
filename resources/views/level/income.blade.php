{{--  @extends('master.layout')
@section('title', 'My Level Income')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-center text-primary fw-bold">
        📊 My Level Income Summary: <strong>{{ $user->name }} ({{ $user->memberId }})</strong>
    </h2>

    @if(count($levels) > 0)
    <div class="table-responsive shadow-sm rounded-1 border">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-dark text-center">
                <tr>
                    <th>S.N.</th>
                    <th>Members</th>
                    <th>Amount (₹)</th>
                    <th>Received (₹)</th>
                    <th>Upgrade</th>
                    <th>Sponsor (₹)</th>
                    <th>Profit (₹)</th>
                    <th>Rank</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @php
                    $totalMembers = 0;
                    $totalAmount = 0;
                    $totalReceived = 0;
                    $totalSponsor = 0;
                    $totalProfit = 0;
                @endphp

                @foreach($levels as $key => $level)
                <tr class="hover-row">
                    <td>{{ $level['level'] }}</td>
                    <td>{{ $level['members'] }}</td>
                    <td>₹{{ number_format($level['amount']) }}</td>
                    <td class="text-success fw-semibold">₹{{ number_format($level['received']) }}</td>
                    <td class="text-primary">{{ $level['upgrade'] }}</td>
                    <td>₹{{ number_format($level['sponsor']) }}</td>
                    <td class="fw-bold text-secondary">₹{{ number_format($level['profit']) }}</td>
                    <td class="fw-semibold text-uppercase">{{ $level['rank'] }}</td>
                </tr>
                @php
                    $totalMembers += $level['members'];
                    $totalAmount += $level['amount'];
                    $totalReceived += $level['received'];
                    $totalSponsor += $level['sponsor'];
                    $totalProfit += $level['profit'];
                @endphp
                @endforeach

                <tr class="table-secondary  fw-bold ">
                    <td>TOTAL</td>
                    <td>{{ $totalMembers }}</td>
                    <td>₹{{ number_format($totalAmount) }}</td>
                    <td>₹{{ number_format($totalReceived) }}</td>
                    <td>--</td>
                    <td>₹{{ number_format($totalSponsor) }}</td>
                    <td>₹{{ number_format($totalProfit) }}</td>
                    <td>--</td>
                </tr>
            </tbody>
        </table>
    </div>
    @else
        <div class="alert alert-info text-center mt-5">
            🚫 No level data found for your account.
        </div>
    @endif
</div>

<!-- ✅ Styling -->
<style>
    .hover-row:hover {
        background-color: #f0f8ff !important; /* light secondary hover */
        transition: background-color 0.3s ease;
    }

    table td, table th {
        vertical-align: middle !important;
    }
</style>
@endsection  --}}
@extends('master.layout')
@section('title', 'My Level Income')

@section('content')
<div class="container py-5">
    <h2 class="text-center mb-4 text-primary fw-bold">
        📊 My Level Income Summary: <span class="text-dark">{{ $user->name }} ({{ $user->memberId }})</span>
    </h2>

    @if(count($levels) > 0)
    <div class="table-responsive shadow-sm rounded-1 overflow-hidden">
        <table class="table table-bordered table-hover align-middle mb-0" style="background-color: transparent;">
            <thead class="bg-dark text-white text-center">
                <tr>
                    <th>S.N.</th>
                    <th>Member</th>
                    <th>Amount (₹)</th>
                    <th>Received (₹)</th>
                    <th>Upgrade (₹)</th>
                    <th>Sponsor (₹)</th>
                    <th>Profit (₹)</th>
                    <th>Rank</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @php
                    $totalMembers = 0;
                    $totalAmount = 0;
                    $totalReceived = 0;
                    $totalSponsor = 0;
                    $totalProfit = 0;
                @endphp

                @foreach($levels as $level)
                <tr class="hover-table-row" style="background-color: transparent;">
                    <td>{{ $level['level'] }}</td>
                    <td>{{ $level['members'] }}</td>
                    <td>{{ number_format($level['amount']) }}</td>
                    <td>{{ number_format($level['received']) }}</td>
                    <td>{{ $level['upgrade'] }}</td>
                    <td>{{ number_format($level['sponsor']) }}</td>
                    <td>{{ number_format($level['profit']) }}</td>
                    <td><strong>{{ strtoupper($level['rank']) }}</strong></td>
                </tr>
                @php
                    $totalMembers += $level['members'];
                    $totalAmount += $level['amount'];
                    $totalReceived += $level['received'];
                    $totalSponsor += $level['sponsor'];
                    $totalProfit += $level['profit'];
                @endphp
                @endforeach

                <tr class="table-secondary fw-bold" style="background-color: rgba(255,255,255,0.1);">
                    <td>Total</td>
                    <td>{{ $totalMembers }}</td>
                    <td>{{ number_format($totalAmount) }}</td>
                    <td>{{ number_format($totalReceived) }}</td>
                    <td>--</td>
                    <td>{{ number_format($totalSponsor) }}</td>
                    <td>{{ number_format($totalProfit) }}</td>
                    <td>--</td>
                </tr>
            </tbody>
        </table>
    </div>
    @else
    <div class="alert alert-warning text-center mt-5">
        🚫 कोई एक्टिव लेवल इनकम नहीं है।
    </div>
    @endif
</div>

<style>
    .hover-table-row:hover {
        background-color: rgba(255, 255, 255, 0.05) !important;
        transition: background-color 0.3s ease-in-out;
    }
</style>
@endsection

