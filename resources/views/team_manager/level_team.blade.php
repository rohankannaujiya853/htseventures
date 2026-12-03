{{--  @extends('master.layout')
@section('title', 'Level Team')

@section('content')
<div class="container mt-4">
    <!-- 🔰 Header -->
    <div class="mb-4 text-center">
        <h2 class="text-primary fw-bold display-6">
            📚 Level Team of:
            <span class="text-dark">{{ $rootMember->name }} ({{ $rootMember->memberId }})</span>
        </h2>
    </div>

    <!-- 🧾 Table -->
    <div class="table-responsive bg-white shadow rounded-1">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-dark text-center">
                <tr>
                    <th>#</th>
                    <th>Level</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @forelse($levels as $index => $level)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>Level {{ $level['level'] }}</td>
                    <td>{{ $level['total_members'] }}</td>
                    <td>
                        <span class="badge bg-{{ $level['status'] === 'Complete' ? 'success' : 'warning' }}">
                            {{ $level['status'] }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('members.level.details', [$rootMember->memberId, $level['level']]) }}"
                           class="btn btn-sm btn-outline-primary rounded-pill d-inline-flex align-items-center">
                            <i class="fas fa-eye me-1"></i> More
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-muted py-4">🚫 No downline members found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection  --}}



@extends('master.layout')
@section('title', 'Level Team')

@section('content')
<div class="container p-0 mt-4">
    <!-- 🔰 Header -->
    <div class="mb-4 text-center">
        <h2 class="text-primary fw-bold display-8">
            📚 Level Team of:
            <span class="text-dark">{{ $rootMember->name }} ({{ $rootMember->memberId }})</span>
        </h2>
    </div>

    <!-- 🧾 Table -->
    <div class="table-responsive bg-white shadow rounded-1">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-dark text-center">
                <tr>
                    <th>#</th>
                    <th>Level</th>
                    <th>Total Members</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @forelse($levels as $index => $level)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>Level {{ $level['level'] }}</td>
                    <td>{{ $level['total_members'] }}</td>
                    <td>
                        <span class="badge bg-{{ $level['status'] === 'Complete' ? 'success' : 'warning' }}">
                            {{ $level['status'] }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('members.level.details', [$rootMember->memberId, $level['level']]) }}"
                           class="btn btn-sm btn-outline-primary rounded-pill d-inline-flex align-items-center">
                            <i class="fas fa-eye me-1"></i> More
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-muted py-4">🚫 No downline members found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

