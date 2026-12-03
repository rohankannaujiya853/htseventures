@extends('master.layout')
@section('title', 'Medical Fund')
@section('content')
<div class="container py-4">
    <h2>Medical Fund</h2>
    <p>Level 7+: cap ₹1,00,000; Level 10+: ₹5,00,000. Requires 5 active referrals this year.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

    <div class="alert {{ $eligible ? 'alert-success' : 'alert-warning' }}">
        Annual referrals ({{ now()->year }}): {{ $eligible ? 'Eligible (5+)' : 'Not eligible — need 5 active referrals' }}
        @if($level) | Qualified level: {{ $level }} @endif
        @if($cap) | Max claim: ₹{{ number_format($cap, 2) }} @endif
    </div>

    @if($eligible && $cap)
    <form method="POST" action="{{ route('medical.store') }}" enctype="multipart/form-data" class="card p-3 mb-4">
        @csrf
        <input type="number" step="0.01" name="amount_requested" class="form-control mb-2" placeholder="Amount" max="{{ $cap }}" required>
        <textarea name="description" class="form-control mb-2" placeholder="Description"></textarea>
        <input type="file" name="document" class="form-control mb-2" accept="image/*">
        <button class="btn btn-primary">Submit claim</button>
    </form>
    @endif

    <table class="table table-bordered">
        <tr><th>Year</th><th>Requested</th><th>Approved</th><th>Status</th><th></th></tr>
        @foreach($claims as $c)
            <tr>
                <td>{{ $c->claim_year }}</td>
                <td>₹{{ number_format($c->amount_requested,2) }}</td>
                <td>{{ $c->amount_approved ? '₹'.number_format($c->amount_approved,2):'-' }}</td>
                <td>{{ $c->status }}</td>
                <td>
                    <x-view-button :title="'Medical claim '.$c->claim_year" :link="$c->document ? asset('storage/'.$c->document) : null" link-label="Open document" :fields="[
                        'Year' => $c->claim_year,
                        'Level' => $c->qualified_level,
                        'Requested' => '₹'.number_format($c->amount_requested, 2),
                        'Approved' => $c->amount_approved ? '₹'.number_format($c->amount_approved, 2) : null,
                        'Status' => ucfirst((string) $c->status),
                        'Description' => $c->description,
                        'Admin remark' => $c->admin_remark,
                    ]" />
                </td>
            </tr>
        @endforeach
    </table>
</div>
@endsection