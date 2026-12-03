@extends('master.layout')
@section('title', 'Sister Spot Admin')
@section('content')
<div class="container py-4">
    <h2>Sister Spot Claims</h2>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <table class="table table-bordered">
        @foreach($claims as $c)
            <tr>
                <td>{{ $c->user->memberId }} — {{ $c->user->name }}</td>
                <td>₹{{ number_format($c->amount_requested,2) }}</td>
                <td>{{ $c->status }}</td>
                <td>
                    <x-view-button class="mb-1" :title="'Sister spot claim '.$c->id" :link="$c->document ? asset('storage/'.$c->document) : null" link-label="Open document" :fields="[
                        'Member' => ($c->user->memberId ?? '').' — '.($c->user->name ?? ''),
                        'Year' => $c->claim_year,
                        'Requested' => '₹'.number_format($c->amount_requested, 2),
                        'Approved' => $c->amount_approved ? '₹'.number_format($c->amount_approved, 2) : null,
                        'Status' => ucfirst((string) $c->status),
                        'Description' => $c->description,
                        'Admin remark' => $c->admin_remark,
                        'Paid at' => optional($c->paid_at)->format('d M Y, h:i A'),
                    ]" />
                    @if($c->status === 'pending')
                    <form method="POST" action="{{ route('sister_spot.admin.approve', $c->id) }}" class="d-flex gap-1">@csrf<input name="amount_approved" type="number" step="0.01" value="{{ $c->amount_requested }}" class="form-control form-control-sm"><button class="btn btn-sm btn-success">OK</button></form>
                    <form method="POST" action="{{ route('sister_spot.admin.reject', $c->id) }}">@csrf<button class="btn btn-sm btn-danger">Reject</button></form>
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
    {{ $claims->links() }}
</div>
@endsection