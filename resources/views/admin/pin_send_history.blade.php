@extends('master.layout')
@section('title', 'PIN Send History')

@section('content')
<div class="container mt-4" id="pinHistoryBox" >

    {{-- 🔰 Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-success m-0">📚 PIN Send History</h2>
        <a href="{{ route('admin.pin.request.list') }}" class="btn btn-secondary btn-sm">
            🔙 Back to Requests
        </a>
    </div>

    {{-- ✅ Table --}}
    <table class="table table-bordered table-hover shadow-sm">
        <thead class="thead-dark">
            <tr>
                <th>🔑 E-PIN</th>
                <th>🧑‍💼 Member ID</th>
                <th>📌 Status</th>
                <th>📅 Sent Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pins as $pin)
            <tr>
                <td>{{ $pin->epin_number }}</td>
                <td>{{ $pin->user_id }}</td>
                <td>
                    <span class="badge badge-{{ $pin->status == 'un-used' ? 'success' : 'danger' }}">
                        {{ ucfirst($pin->status) }}
                    </span>
                </td>
                <td>{{ $pin->created_at->format('d M Y h:i A') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">🚫 No history found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

{{-- ✅ GSAP Animation --}}
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        gsap.from("#pinHistoryBox", {
            duration: 1.1,
            y: 40,
            opacity: 0,
            ease: "power3.out"
        });
    });
</script>
@endpush
