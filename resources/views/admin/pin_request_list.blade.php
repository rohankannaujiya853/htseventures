@extends('master.layout')
@section('title', 'PIN Requests')

@section('content')
<div class="container mt-4" id="pinRequestContainer">

    {{-- 🔰 Heading + Button --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-info m-0">📥 PIN Request List</h2>
        <a href="{{ route('admin.pin.history') }}" class="btn btn-warning btn-sm">
            📜 View History
        </a>
    </div>

    {{-- ✅ Flash Message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- 📋 Table --}}
    <table class="table table-bordered table-hover shadow-sm">
        <thead class="thead-dark">
            <tr>
                <th>🆔 Member ID</th>
                <th>👤 Name</th>
                <th>🔢 Quantity</th>
                <th>💬 Message</th>
                <th>📌 Status</th>
                <th>⚙️ Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($requests as $req)
            <tr>
                <td>{{ $req->member_id }}</td>
                <td>{{ $req->name }}</td>
                <td>{{ $req->quantity }}</td>
                <td>{{ $req->message }}</td>
                <td>
                    <span class="badge badge-{{ $req->status == 'pending' ? 'warning' : ($req->status == 'sent' ? 'success' : 'danger') }}">
                        {{ ucfirst($req->status) }}
                    </span>
                </td>
                <td>
                    @if($req->status == 'pending')
                        <a href="{{ route('e-pin', ['member_id' => $req->member_id, 'name' => $req->name, 'quantity' => $req->quantity]) }}" class="btn btn-success btn-sm mb-1">
                            ✅ E-PIN Generate
                        </a>

                        <form action="{{ route('admin.pin.request.reject', $req->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Reject this request?')">
                                ❌ Reject
                            </button>
                        </form>
                    @else
                        <a href="{{ route('pin.transaction.index', $req->id) }}" class="btn btn-info btn-sm">
                            🔍 View
                        </a>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">🚫 No pending requests</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        gsap.from("#pinRequestContainer", {
            duration: 1.2,
            y: 30,
            opacity: 0,
            ease: "power3.out"
        });
    });
</script>
@endpush
