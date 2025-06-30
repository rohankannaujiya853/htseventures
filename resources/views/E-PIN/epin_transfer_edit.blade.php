 @extends('master.layout')
@section('title', 'Transfer E-PINs')
@section('content')

<div class="container mt-5">
    <h3 class="mb-4 text-center">Transfer E-PINs from: <span class="text-primary">{{ $userId }}</span></h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('epin.transfer.update', $userId) }}">
        @csrf

        <div class="form-group">
            <label>Receiver Member ID:</label>
            <input type="text" name="receiver_id" class="form-control" placeholder="Enter Member ID" required>
        </div>

        <div class="form-group">
            <label>How many pins to transfer?</label>
            <input type="number" name="transfer_count" class="form-control" max="{{ $availablePins }}" min="1" required>
            <small class="text-muted">Available Pins: {{ $availablePins }}</small>
        </div>

        

        <button class="btn btn-success">Transfer Now</button>
        <a href="{{ route('pin.transaction.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>

@endsection 

