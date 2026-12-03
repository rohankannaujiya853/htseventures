@extends('master.layout')
@section('title', 'Level Details')
@section('content')

<div class="container py-4">
    <h2 class="mb-3">Level {{ $level }} Team — {{ $rootMember->name }} ({{ $rootMember->memberId }})</h2>
    @if($levelConfig)
        <p class="text-muted">Required members: {{ number_format($levelConfig->members) }} | Repurchase: {{ $levelConfig->repurchase_income }}</p>
    @endif

    <div class="table-responsive bg-white shadow-sm rounded p-3">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Member ID</th>
                    <th>Package</th>
                    <th>Status</th>
                    <th>Joined</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $i => $member)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $member->name }}</td>
                        <td>{{ $member->memberId }}</td>
                        <td>₹{{ $member->package }}</td>
                        <td>
                            <span class="badge {{ $member->status === 'active' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ ucfirst($member->status) }}
                            </span>
                        </td>
                        <td>{{ $member->created_at?->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No members found on this level.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
