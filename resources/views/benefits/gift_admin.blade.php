@extends('master.layout')
@section('title', 'Gift Claims Admin')
@section('content')
<div class="container py-4">
    <h2>Magic Gift Fulfillment</h2>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <table class="table table-bordered">
        @foreach($claims as $g)
            <tr>
                <td>{{ $g->user->memberId }} — {{ $g->user->name }}</td>
                <td>L{{ $g->level }} — {{ $g->gift_name }}</td>
                <td>{{ $g->status }}</td>
                <td>{{ \Illuminate\Support\Str::limit($g->shipping_address ?? '', 40) }}</td>
                <td>
                    <x-view-button class="mb-1" :title="$g->gift_name" :fields="[
                        'Member' => ($g->user->memberId ?? '').' — '.($g->user->name ?? ''),
                        'Level' => $g->level,
                        'Gift' => $g->gift_name,
                        'Status' => ucfirst((string) $g->status),
                        'Shipping address' => $g->shipping_address,
                        'Admin remark' => $g->admin_remark,
                        'Dispatched' => optional($g->dispatched_at)->format('d M Y, h:i A'),
                    ]" />
                    @if($g->status !== 'dispatched')
                    <form method="POST" action="{{ route('gifts.admin.dispatch', $g->id) }}">@csrf<button class="btn btn-sm btn-success">Mark dispatched</button></form>
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
    {{ $claims->links() }}
</div>
@endsection