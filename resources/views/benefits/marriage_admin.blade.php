@extends('master.layout')
@section('title', 'Marriage Fund Admin')
@section('content')
<div class="container py-4">
    <h2>Marriage Fund — Admin</h2>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

    <form method="POST" action="{{ route('marriage.distribute') }}" class="card p-3 mb-4">
        @csrf
        <h5>Distribute pool</h5>
        <div class="row g-2">
            <div class="col-md-3"><input type="number" name="pool_year" class="form-control" placeholder="Pool year" required></div>
            <div class="col-md-3"><input type="number" name="distribution_year" class="form-control" placeholder="Marriage year" required></div>
            <div class="col-md-3"><button class="btn btn-success">Run equal distribution</button></div>
        </div>
    </form>

    <h5>Pools</h5>
    <table class="table table-bordered table-sm">
        <tr><th>Year</th><th>Total</th><th>IDs</th><th>Distributed</th></tr>
        @foreach($pools as $p)
            <tr>
                <td>{{ $p->year }}</td>
                <td>₹{{ number_format($p->total_amount,2) }}</td>
                <td>{{ $p->contribution_count }}</td>
                <td>
                    {{ $p->distributed_at ? $p->distributed_at->format('d M Y') : 'Pending' }}
                    <x-view-button class="ms-1" :title="'Marriage pool '.$p->year" :fields="[
                        'Year' => $p->year,
                        'Total' => '₹'.number_format($p->total_amount, 2),
                        'IDs' => $p->contribution_count,
                        'Distribution year' => $p->distribution_year,
                        'Payout per marriage' => $p->payout_per_marriage ? '₹'.number_format($p->payout_per_marriage, 2) : null,
                        'Distributed' => $p->distributed_at ? $p->distributed_at->format('d M Y, h:i A') : 'Pending',
                    ]" />
                </td>
            </tr>
        @endforeach
    </table>

    <h5 class="mt-4">Applications</h5>
    <table class="table table-bordered">
        <tr><th>Member</th><th>Pool</th><th>Dist.year</th><th>Status</th><th>Action</th></tr>
        @foreach($applications as $a)
            <tr>
                <td>{{ $a->member_id }} — {{ $a->user->name ?? '' }}</td>
                <td>{{ $a->pool_year }}</td>
                <td>{{ $a->distribution_year }}</td>
                <td>{{ $a->status }}</td>
                <td>
                    <x-view-button class="mb-1" :title="'Marriage application '.$a->member_id" :link="$a->document ? asset('storage/'.$a->document) : null" link-label="Open document" :fields="[
                        'Member ID' => $a->member_id,
                        'Name' => $a->user->name ?? $a->applicant_name,
                        'Applicant' => $a->applicant_name,
                        'Spouse' => $a->spouse_name,
                        'Pool year' => $a->pool_year,
                        'Distribution year' => $a->distribution_year,
                        'Status' => ucfirst((string) $a->status),
                        'Payout' => $a->payout_amount ? '₹'.number_format($a->payout_amount, 2) : null,
                        'Notes' => $a->notes,
                        'Paid at' => optional($a->paid_at)->format('d M Y'),
                    ]" />
                    @if($a->status === 'pending')
                        <form method="POST" action="{{ route('marriage.application.approve', $a->id) }}" class="d-inline">@csrf<button class="btn btn-sm btn-success">Approve</button></form>
                        <form method="POST" action="{{ route('marriage.application.reject', $a->id) }}" class="d-inline">@csrf<button class="btn btn-sm btn-danger">Reject</button></form>
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
    {{ $applications->links() }}
</div>
@endsection