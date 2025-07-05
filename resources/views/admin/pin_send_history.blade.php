@extends('master.layout')
@section('title', 'PIN Send History')

@section('content')
<div class="container mt-4" id="pinHistoryBox">

    {{-- 🔰 Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 text-center text-md-left gap-2">
        <h2 class="text-success mb-2 mb-md-0">📚 PIN Send History</h2>
        <a href="{{ route('admin.pin.request.list') }}" class="btn btn-outline-secondary btn-sm">
            🔙 Back to Requests
        </a>
    </div>

    {{-- ✅ Table --}}
    <div class="table-responsive shadow-sm rounded" style="overflow-x: auto;">
        <table class="table table-bordered table-hover mb-0 text-nowrap">
            <thead class="thead-dark text-center">
                <tr>
                    <th>🔑 E-PIN</th>
                    <th>🧑‍💼 Member ID</th>
                    <th>📌 Status</th>
                    <th>📅 Sent Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pins as $pin)
                <tr class="text-center">
                    <td class="text-break text-monospace">{{ $pin->epin_number }}</td>
                    <td class="text-break">{{ $pin->user_id }}</td>
                    <td>
                        <span class="badge badge-pill
                            {{ $pin->status == 'un-used' ? 'badge-success' :
                               ($pin->status == 'used' ? 'badge-danger' : 'badge-warning') }}">
                            {{ ucfirst($pin->status) }}
                        </span>
                    </td>
                    <td><i class="fa fa-calendar-alt"></i> {{ $pin->created_at->format('d M Y h:i A') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">🚫 No history found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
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

{{-- ✅ Custom Styles --}}
@push('styles')
<style>
    /* Badge look better on all screens */
    .badge-pill {
        font-size: 0.75rem;
        padding: 0.35em 0.7em;
        white-space: nowrap;
    }

    /* Ensure word wrapping on smaller devices */
    td, th {
        word-break: break-word;
    }

    /* Mobile responsiveness */
    @media (max-width: 576px) {
        h2 {
            font-size: 1.25rem;
            text-align: center;
        }

        .btn-sm {
            font-size: 0.8rem;
            padding: 6px 12px;
        }

        table th, table td {
            font-size: 0.82rem;
            padding: 6px 8px;
        }
    }
</style>
@endpush
