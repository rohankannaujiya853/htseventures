@extends('master.layout')
@section('title', 'My Received PINs')

@section('content')
<div class="container p-0 mt-4" id="receivedPinsBox">

    {{-- 🔰 Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <h2 class="text-primary m-0">🎁 My Received PINs</h2>
        <a href="{{ url('/') }}" class="btn btn-dark btn-sm">🏠 Dashboard</a>
    </div>

    {{-- ✅ Table --}}
    <div class="table-responsive">
    <table class="table table-bordered table-hover shadow-sm">
        <thead class="thead-dark">
            <tr>
                <th>🔑 E-PIN</th>
                <th>📌 Status</th>
                <th>📅 Received On</th>
                <th>Details</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pins as $pin)
            <tr>
                <td>{{ $pin->epin_number }}</td>
                <td>
                    <span class="badge badge-{{ $pin->status == 'un-used' ? 'success' : 'danger' }}">
                        {{ ucfirst($pin->status) }}
                    </span>
                </td>
                <td>{{ $pin->created_at->format('d M Y h:i A') }}</td>
                <td>
                    <x-view-button :title="'E-PIN '.$pin->epin_number" :fields="[
                        'E-PIN' => $pin->epin_number,
                        'Status' => ucfirst((string) $pin->status),
                        'Price' => $pin->price,
                        'Received on' => $pin->created_at->format('d M Y, h:i A'),
                    ]" />
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">No E-PINs received yet</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        gsap.from("#receivedPinsBox", {
            duration: 1.2,
            y: 30,
            opacity: 0,
            ease: "power3.out"
        });
    });
</script>
@endpush
