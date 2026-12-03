@extends('master.layout')
@section('title', 'Magic Gifts')
@section('content')
<div class="container py-4">
    <h2>Magic Bonus Gifts</h2>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
  <table class="table table-bordered">
        <tr><th>Level</th><th>Gift</th><th>Status</th><th>Shipping</th></tr>
        @forelse($claims as $g)
            <tr>
                <td>{{ $g->level }}</td>
                <td>{{ $g->gift_name }}</td>
                <td>{{ $g->status }}</td>
                <td>
                    @if(in_array($g->status, ['pending','address_submitted']))
                    <form method="POST" action="{{ route('gifts.shipping', $g->id) }}">@csrf
                        <input name="shipping_address" class="form-control form-control-sm mb-1" value="{{ $g->shipping_address }}" required placeholder="Full address">
                        <button class="btn btn-sm btn-primary">Save address</button>
                    </form>
                    @else
                        {{ $g->shipping_address ?? '—' }}
                    @endif
                    <x-view-button class="mt-1" :title="$g->gift_name" :fields="[
                        'Level' => $g->level,
                        'Gift' => $g->gift_name,
                        'Status' => ucfirst((string) $g->status),
                        'Shipping address' => $g->shipping_address,
                        'Admin remark' => $g->admin_remark,
                        'Dispatched' => optional($g->dispatched_at)->format('d M Y, h:i A'),
                    ]" />
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-muted">Complete level targets to unlock gifts.</td></tr>
        @endforelse
    </table>
</div>
@endsection