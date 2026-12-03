@extends('master.layout')
@section('title', 'Sister Spot Fund')
@section('content')
<div class="container py-4">
    <h2>Sister Spot Fund</h2>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    <div class="alert {{ $eligible ? 'alert-success' : 'alert-warning' }}">
        {{ $eligible ? 'This year you have 5 or more active referrals, so you can apply.' : 'Sister Spot needs at least 5 active referrals from your ID this year.' }}
    </div>
    <div class="card p-3 mb-4">
        <p class="mb-2">Every new ID adds <strong>₹45</strong> to this year's pool. Next year that pool is split equally among the marriages.</p>
        <p class="mb-2">Example: 100 IDs × ₹45 = ₹4,500. If 3 marriages happen, each receives ₹1,500.</p>
        <a href="{{ route('marriage.index') }}" class="btn btn-primary">Apply for Sister Spot / Marriage distribution</a>
    </div>
    <table class="table table-bordered">
        @foreach($claims as $c)
            <tr>
                <td>{{ $c->claim_year }}</td>
                <td>₹{{ number_format($c->amount_requested,2) }}</td>
                <td>{{ $c->status }}</td>
                <td>
                    <x-view-button :title="'Sister spot '.$c->claim_year" :link="$c->document ? asset('storage/'.$c->document) : null" link-label="Open document" :fields="[
                        'Year' => $c->claim_year,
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