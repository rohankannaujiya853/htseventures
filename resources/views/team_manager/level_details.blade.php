@extends('master.layout')
@section('title', 'Level {{ $level }} Members')

@section('content')
<div class="container p-0 mt-4">
    <!-- 🔰 Header -->
    <div class="mb-4 text-center">
        <h2 class="text-primary fw-bold display-8">
            🧾 Members in Level {{ $level }} of:
            <span class="text-dark">{{ $rootMember->name }} ({{ $rootMember->memberId }})</span>
        </h2>

        <p class="text-muted fs-5">
            👥 Total Members in this Level: <strong>{{ count($membersInLevel) }}</strong>
        </p>
    </div>

    <!-- 📋 Table -->
    <div class="table-responsive bg-white shadow rounded-1">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-dark text-center">
                <tr>
                    <th>#</th>
                    <th>Member ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @forelse($membersInLevel as $index => $member)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $member->memberId }}</td>
                    <td>{{ $member->name }}</td>
                    <td>{{ $member->email }}</td>
                    <td>{{ $member->phone }}</td>
                    <td>
                        <span class="badge bg-{{ $member->status == 'active' ? 'success' : 'danger' }}">
                            {{ ucfirst($member->status) }}
                        </span>
                    </td>
                    <td><x-member-view :member="$member" /></td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-muted py-4">No members found at this level.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- 🔙 Back Button -->
    <div class="text-center mt-4">
        <a href="{{ route('members.level.team', $rootMember->memberId) }}" class="btn btn-secondary">
            ← Back to Level Overview
        </a>
    </div>
</div>
@endsection
