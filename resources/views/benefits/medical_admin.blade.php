@extends('master.layout')
@section('title', 'Medical Claims Admin')
@section('content')
<div class="container py-4">
    <h2>Medical Claims</h2>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <table class="table table-bordered">
        <tr><th>Member</th><th>Year</th><th>Requested</th><th>Status</th><th>Action</th></tr>
        @foreach($claims as $c)
            <tr>
                <td>{{ $c->user->memberId ?? '' }} — {{ $c->user->name ?? '' }}</td>
                <td>{{ $c->claim_year }}</td>
                <td>₹{{ number_format($c->amount_requested,2) }}</td>
                <td>{{ $c->status }}</td>
                <td>
                    <x-view-button class="mb-1" :title="'Medical claim '.$c->id" :link="$c->document ? asset('storage/'.$c->document) : null" link-label="Open document" :fields="[
                        'Member' => ($c->user->memberId ?? '').' — '.($c->user->name ?? ''),
                        'Year' => $c->claim_year,
                        'Level' => $c->qualified_level,
                        'Requested' => '₹'.number_format($c->amount_requested, 2),
                        'Approved' => $c->amount_approved ? '₹'.number_format($c->amount_approved, 2) : null,
                        'Status' => ucfirst((string) $c->status),
                        'Description' => $c->description,
                        'Admin remark' => $c->admin_remark,
                        'Paid at' => optional($c->paid_at)->format('d M Y, h:i A'),
                    ]" />
                    @if($c->status === 'pending')
                    <form method="POST" action="{{ route('medical.admin.approve', $c->id) }}" class="d-flex gap-1">
                        @csrf
                        <input type="number" step="0.01" name="amount_approved" class="form-control form-control-sm" value="{{ $c->amount_requested }}" required>
                        <button class="btn btn-sm btn-success">Approve</button>
                    </form>
                    <form method="POST" action="{{ route('medical.admin.reject', $c->id) }}" class="mt-1">@csrf<button class="btn btn-sm btn-danger">Reject</button></form>
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
    {{ $claims->links() }}
</div>
@endsection