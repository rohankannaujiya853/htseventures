@extends('master.layout')
@section('title', 'Send PINs')

@section('content')
<div class="container p-0 mt-4" id="sendPinForm">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap:10px;">
        <h2 class="text-primary m-0" style="font-size:clamp(1rem,4vw,1.5rem);">🧾 Send E-PIN to: <strong>{{ $request->member_id }}</strong></h2>
        <a href="{{ route('admin.pin.history', $request->id) }}" class="btn btn-warning btn-sm">
            📜 View History
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.pin.send.store', $request->id) }}">
        @csrf

        <div class="form-group">
            <label class="font-weight-bold">✍️ Enter <strong>{{ $request->quantity }}</strong> PINs <small>(one per line)</small></label>
            <textarea name="epins" rows="6" class="form-control shadow-sm" required placeholder="🔑 Example:\nFSF11223344556677\nFSF77889900112233"></textarea>
        </div>

        <button type="submit" class="btn btn-primary btn-block font-weight-bold">
            🚀 Send Now
        </button>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        gsap.from("#sendPinForm", {
            duration: 1.2,
            opacity: 0,
            y: 40,
            ease: "power3.out"
        });
    });
</script>
@endpush
