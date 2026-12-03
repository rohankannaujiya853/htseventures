@extends('master.layout')
@section('title', 'All KYC')
@section('content')

<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <h2 class="mb-0">All Member KYC</h2>
        <div class="d-flex gap-2">
            <span class="badge" style="background:#fde68a;color:#111">Pending {{ $counts['pending'] }}</span>
            <span class="badge" style="background:#157a3a;color:#fff">Complete {{ $counts['complete'] }}</span>
        </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="btn-group">
            <a class="btn btn-sm {{ $status === 'all' ? 'btn-dark' : 'btn-outline-dark' }}" href="{{ route('kyc.index', ['q' => $q]) }}">All</a>
            <a class="btn btn-sm {{ $status === 'pending' ? 'btn-dark' : 'btn-outline-dark' }}" href="{{ route('kyc.index', ['status' => 'pending', 'q' => $q]) }}">Pending</a>
            <a class="btn btn-sm {{ $status === 'complete' ? 'btn-dark' : 'btn-outline-dark' }}" href="{{ route('kyc.index', ['status' => 'complete', 'q' => $q]) }}">Complete</a>
        </div>
        <form method="GET" action="{{ route('kyc.index') }}" class="d-flex gap-2">
            @if($status !== 'all')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Name, ID or phone" style="min-width:220px">
            <button class="btn btn-sm btn-dark" type="submit">Search</button>
        </form>
    </div>

    <div class="table-responsive bg-white shadow-sm rounded p-3">
        <table class="table table-bordered align-middle mb-0">
            <thead>
                <tr>
                    <th>Member</th>
                    <th>Phone</th>
                    <th>Aadhaar</th>
                    <th>PAN</th>
                    <th>Bank</th>
                    <th>Account</th>
                    <th>IFSC</th>
                    <th>Nominee</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $member)
                    @php $kyc = $member->kyc; @endphp
                    <tr>
                        <td>
                            <strong>{{ $member->name }}</strong><br>
                            <small>{{ $member->memberId }}</small>
                        </td>
                        <td>{{ $member->phone ?: '-' }}</td>
                        <td>{{ $kyc->aadhaar_number ?? '-' }}</td>
                        <td>{{ $kyc->pan_number ?? '-' }}</td>
                        <td>{{ $kyc->bank_name ?? '-' }}</td>
                        <td>{{ $kyc->account_number ?? '-' }}</td>
                        <td>{{ $kyc->ifsc_code ?? '-' }}</td>
                        <td>{{ $kyc->nominee_name ?? '-' }}@if($kyc && $kyc->relation) ({{ $kyc->relation }})@endif</td>
                        <td>
                            @if($kyc && $kyc->isComplete())
                                <span class="badge" style="background:#157a3a;color:#fff">Complete</span>
                            @else
                                <span class="badge" style="background:#fde68a;color:#111">Pending</span>
                            @endif
                        </td>
                        <td>
                            <x-member-view :member="$member" />
                            <a class="btn btn-sm btn-dark" href="{{ route('members.edit', $member->id) }}">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center">No members in this list.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
