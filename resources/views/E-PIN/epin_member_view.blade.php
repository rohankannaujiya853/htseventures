{{-- @extends('master.layout')
@section('title', 'View Pin')
@section('content')

<div class="container mt-4">
    <h3 class="mb-3 text-center">View Pin</h3>

    <div class="mb-3">
        <button class="btn btn-primary">Copy</button>
        <button class="btn btn-primary">CSV</button>
        <button class="btn btn-primary">Excel</button>
        <button class="btn btn-primary">PDF</button>
        <button class="btn btn-primary">Print</button>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover text-center">
            <thead style="background-color:#f4f6f9;">
                <tr>
                    <th>#</th>
                    <th>UserId</th>
                    <th>Name</th>
                    <th>NoOfPins</th>
                    <th>Amount</th>
                    <th>Transaction Date</th>
                    <th>Remark</th>
                    <th>Pin Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($epin as $index => $txn)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $txn->user_id }}</td>
                        <td>{{ $memberId}}</td>
                        <td>{{ $txn->no_of_pins }}</td>
                        <td><span class="badge badge-success">₹ {{ number_format($txn->amount, 2) }}</span></td>
                        <td>
                            <i class="fa fa-clock"></i>
                            {{ \Carbon\Carbon::parse($txn->transaction_date)->format('d-m-Y h:i:s') }}
                        </td>
                        <td>{!! $txn->remark !!}</td>
                        <td>
                            Used: {{ $txn->used_count ?? 0 }} <br>
                            Un-used: {{ $txn->unused_count ?? 0 }} <br>
                            Flushed: {{ $txn->flushed_count ?? 0 }} <br>
                            Transferred: {{ $txn->transferred_count ?? 0 }}
                        </td>
                        <td>
                            <button class="btn btn-success">More</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9">No transactions found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection --}}


{{-- 2 --}}

{{-- @extends('master.layout')
@section('title', 'View Pin')
@section('content')

<div class="container mt-4">
    <h3 class="mb-3 text-center">View Pin</h3>

    <div class="mb-3">
        <button class="btn btn-primary">Copy</button>
        <button class="btn btn-primary">CSV</button>
        <button class="btn btn-primary">Excel</button>
        <button class="btn btn-primary">PDF</button>
        <button class="btn btn-primary">Print</button>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover text-center">
            <thead style="background-color:#f4f6f9;">
                <tr>
                    <th>#</th>
                    <th>UserId</th>
                    <th>Name</th>
                    <th>NoOfPins</th>
                    <th>Amount</th>
                    <th>Transaction Date</th>
                    <th>Remark</th>
                    <th>Pin Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($epins as $index => $txn)
                    @php
                        $user = $users->firstWhere('user_id', $txn->user_id);
                    @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $txn->user_id }}</td>
                        <td>{{ $txt->memberId ?? 'N/A' }}</td>
                        <td>{{ $txn->total_pin ?? 1 }}</td>
                        <td><span class="badge badge-success">₹ {{ number_format($txn->price ?? 0, 2) }}</span></td>
                        <td>
                            <i class="fa fa-clock"></i>
                            {{ \Carbon\Carbon::parse($txn->created_at)->format('d-m-Y h:i:s') }}
                        </td>
                        <td>
                            {{ $txn->remark ?? 'Pin Transferred from (User ID: '.$txn->user_id.')' }}
                        </td>
                        <td>
                            Used: {{ $txn->used_count ?? 0 }} <br>
                            Un-used: {{ $txn->unused_count ?? 1 }} <br>
                            Flushed: {{ $txn->flushed_count ?? 0 }} <br>
                            Transferred: {{ $txn->transferred_count ?? 0 }}
                        </td>
                        <td>
                        <a href="{{ route('epin.index') }}">
                            <button class="btn btn-success">More</button>
                        </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9">No transactions found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection --}}


{{-- 3 --}}


{{-- @extends('master.layout')
@section('title', 'View Pin')
@section('content')

<div class="container mt-4">
    <h3 class="mb-3 text-center">View Pin</h3>

    <div class="mb-3">
        <button class="btn btn-primary">Copy</button>
        <button class="btn btn-primary">CSV</button>
        <button class="btn btn-primary">Excel</button>
        <button class="btn btn-primary">PDF</button>
        <button class="btn btn-primary">Print</button>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover text-center">
            <thead style="background-color:#f4f6f9;">
                <tr>
                    <th>#</th>
                    <th>UserId</th>

                    <th>NoOfPins</th>
                    <th>Amount</th>
                    <th>Transaction Date</th>
                    <th>Remark</th>
                    <th>Pin Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($epins as $index => $txn)
                    @php
                        $user = $users->firstWhere('user_id', $txn['user_id']);
                    @endphp
                    <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $txn['user_id'] }}</td>

                        <td>{{ $txn['total_pin'] }}</td>
                        <td><span class="badge badge-success">₹ {{ number_format($txn['price'], 2) }}</span></td>
                        <td>
                            <i class="fa fa-clock"></i>
                            {{ \Carbon\Carbon::parse($txn['created_at'])->format('d-m-Y h:i:s') }}
                        </td>
                        <td>
                            
                           
                             <a href="{{ route('epin.transfer.edit', $txn['user_id']) }}">
                                <button class="btn btn-info btn-sm">Transfer Pin</button>
                            </a>
                            
          

                        </td>
                        <td>
                            Used: {{ $txn['used_count'] ?? 0 }} <br>
                            Un-used: {{ $txn['unused_count'] ?? 0 }} <br>
                            Flushed: {{ $txn['flushed_count'] ?? 0 }} <br>
                            Transferred: {{ $txn['transferred_count'] ?? 0 }}
                        </td>
                        <td>
                            <a href="{{ route('epin.viewByUser', $txn["user_id"]) }}">
                                <button class="btn btn-success">More</button>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9">No transactions found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection --}}


{{-- 4 --}}
@extends('master.layout')
@section('title', 'View Pin')
@section('content')

<div class="container mt-4">
    <h3 class="mb-3 text-center">View Pin</h3>

    {{-- ✅ Session Messages --}}
    @if(session('success'))
        <div class="alert alert-success text-center fade-message" id="successMsg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger text-center fade-message" id="errorMsg">
            {{ session('error') }}
        </div>
    @endif

    <div class="mb-3">
        <button class="btn btn-primary">Copy</button>
        <button class="btn btn-primary">CSV</button>
        <button class="btn btn-primary">Excel</button>
        <button class="btn btn-primary">PDF</button>
        <button class="btn btn-primary">Print</button>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover text-center">
            <thead style="background-color:#f4f6f9;">
                <tr>
                    <th>#</th>
                    <th>UserId</th>
                    <th>NoOfPins</th>
                    <th>Amount</th>
                    <th>Transaction Date</th>
                    <th>Remark</th>
                    <th>Pin Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($epins as $index => $txn)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $txn['user_id'] }}</td>
                        <td>{{ $txn['total_pin'] }}</td>
                        <td><span class="badge badge-success">₹ {{ number_format($txn['price'], 2) }}</span></td>
                        <td><i class="fa fa-clock"></i> {{ \Carbon\Carbon::parse($txn['created_at'])->format('d-m-Y h:i:s') }}</td>
                        <td>
                            <form action="{{ route('epin.transfer.edit', $txn['user_id']) }}">
                                @csrf
                               
                                <button class="btn btn-info btn-sm">Transfer Pin</button>
                            
                            </form>
                        </td>
                        <td>
                            Used: {{ $txn['used_count'] ?? 0 }}<br>
                            Un-used: {{ $txn['unused_count'] ?? 0 }}<br>
                            Flushed: {{ $txn['flushed_count'] ?? 0 }}<br>
                            Transferred: {{ $txn['transferred_count'] ?? 0 }}
                        </td>
                        <td>
                            <a href="{{ route('epin.viewByUser', $txn['user_id']) }}">
                                <button class="btn btn-success">More</button>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9">No transactions found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ✅ Auto-Hide Message Script --}}
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const alerts = document.querySelectorAll('.fade-message');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-20px)';
                setTimeout(() => alert.remove(), 500);
            }, 2000); // 2 seconds delay
        });
    });
</script>

@endsection











