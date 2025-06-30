{{-- @extends('master.layout')
@section('title', 'User E-PINs')
@section('content')

<div class="container mt-5">
    <h2 class="text-center mb-4">E-PINs for User: {{ $epins->first()->user_id ?? 'Unknown' }}</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-hover text-center">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>E-PIN Number</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>User ID</th>
                    <th>Used Member</th>
                    <th>Login Member</th>
                    <th>Date of Use</th>
                </tr>
            </thead>
            <tbody>
                @forelse($epins as $key => $epin)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td><code>{{ $epin->epin_number }}</code></td>
                        <td>₹{{ $epin->price }}</td>
                        <td>
                            @if($epin->status === 'un-used')
                                <span class="badge badge-success">Un-used</span>
                            @else
                                <span class="badge badge-danger">Used</span>
                            @endif
                        </td>
                        <td>{{ $epin->user_id }}</td>
                        <td>{{ $epin->used_member_details ?? '--' }}</td>
                        <td>{{ $epin->login_member_details ?? '--' }}</td>
                        <td>
                            {{ $epin->date_of_use ? \Carbon\Carbon::parse($epin->date_of_use)->format('d M Y, h:i A') : '--' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">No E-PINs available for this user.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection --}}

@extends('master.layout')
@section('title', 'User E-PINs')
@section('content')

<div class="container mt-5">
    @if(auth()->user()->role == 'admin' || auth()->user()->is_admin == 1)
        <h2 class="text-center mb-4">E-PINs for User: {{ $epins->first()->user_id ?? 'Unknown' }}</h2>

        <div class="row mb-4">
            <div class="col-md-6">
                <form method="GET" action="{{ route('pin.transaction.index') }}">
                    <div class="input-group">
                        <input type="text" name="user_id" class="form-control"
                               placeholder="Search by User ID"
                               value="{{ request('user_id') }}">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit">Search</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-md-6 text-right">
                <a href="{{ route('pin.transaction.index') }}" class="btn btn-secondary">View All E-PINs</a>
            </div>
        </div>
    @else
        <h2 class="text-center mb-4">My E-PINs</h2>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover text-center">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>E-PIN Number</th>
                    <th>Price</th>
                    <th>Status</th>
                    @if(auth()->user()->role == 'admin' || auth()->user()->is_admin == 1)
                        <th>User ID</th>
                    @endif
                    <th>Used Member</th>
                    <th>Login Member</th>
                    <th>Date of Use</th>
                    @if(auth()->user()->role == 'admin' || auth()->user()->is_admin == 1)
                        <th>Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($epins as $key => $epin)
                    @if(auth()->user()->role == 'admin' || auth()->user()->is_admin == 1 || $epin->user_id == auth()->user()->id)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td><code>{{ $epin->epin_number }}</code></td>
                            <td>₹{{ $epin->price }}</td>
                            <td>
                                @if($epin->status === 'un-used')
                                    <span class="badge badge-success">Un-used</span>
                                @else
                                    <span class="badge badge-danger">Used</span>
                                @endif
                            </td>
                            @if(auth()->user()->role == 'admin' || auth()->user()->is_admin == 1)
                                <td>{{ $epin->user_id }}</td>
                            @endif
                            <td>{{ $epin->used_member_details ?? '--' }}</td>
                            <td>{{ $epin->login_member_details ?? '--' }}</td>
                            <td>
                                {{ $epin->date_of_use ? \Carbon\Carbon::parse($epin->date_of_use)->format('d M Y, h:i A') : '--' }}
                            </td>
                            @if(auth()->user()->role == 'admin' || auth()->user()->is_admin == 1)
                                <td>
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-sm btn-info" data-toggle="tooltip" title="View Details">
                                            <i class="fa fa-eye"></i>
                                        </button>
                                        @if($epin->status === 'un-used')
                                            <button type="button" class="btn btn-sm btn-warning" data-toggle="tooltip" title="Mark as Used">
                                                <i class="fa fa-edit"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="{{ (auth()->user()->role == 'admin' || auth()->user()->is_admin == 1) ? '9' : '7' }}">
                            @if(auth()->user()->role == 'admin' || auth()->user()->is_admin == 1)
                                No E-PINs available for this user.
                            @else
                                You don't have any E-PINs yet.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>


    @if($epins->hasPages())
        <div class="d-flex justify-content-center">
            {{ $epins->links() }}
        </div>
    @endif


    @if(auth()->user()->role == 'admin' || auth()->user()->is_admin == 1)
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="card text-center bg-primary text-white">
                    <div class="card-body">
                        <h5 class="card-title">Total E-PINs</h5>
                        <h3>{{ $epins->total() ?? $epins->count() }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center bg-success text-white">
                    <div class="card-body">
                        <h5 class="card-title">Un-used</h5>
                        <h3>{{ $epins->where('status', 'un-used')->count() }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center bg-danger text-white">
                    <div class="card-body">
                        <h5 class="card-title">Used</h5>
                        <h3>{{ $epins->where('status', 'used')->count() }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center bg-info text-white">
                    <div class="card-body">
                        <h5 class="card-title">Total Value</h5>
                        <h3>₹{{ $epins->sum('price') }}</h3>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);
});
</script>
@endpush
