@extends('master.layout')
@section('title', 'All Members')

@section('content')
    <div class="container p-0 mt-5" id="memberListBox">
        <h3 class="mb-4 text-center theme-text fw-bold">🔍 All Members</h3>

        <!-- ✅ Session Alerts -->
        @if (session('success'))
            <div class="alert alert-success text-center">
                {{ session('success') }}
            </div>
        @elseif(session('error'))
            <div class="alert alert-danger text-center">
                {{ session('error') }}
            </div>
        @endif

        <!-- ✅ Search Box (Bootstrap styled) -->
        <div class="form-inline justify-content-center mb-4">
            <div class="form-group w-100">
                <input type="text" id="tableSearch" class="form-control form-control-lg w-100"
                    placeholder="Search by any detail...">
            </div>
        </div>

        <!-- ✅ Members Table -->
        <div class="card-body p-0">
            @if ($members->count())
                <div class="table-responsive">
                    <table class="table align-middle mb-0 theme-table" id="membersTable" style="color: #111;">
                        <thead class="theme-table-header text-center">
                            <tr>
                                <th>No.</th>
                                <th>Member Details</th>
                                <th>Password</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Country</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($members as $index => $member)
                                <tr class="border-bottom theme-table-row text-center">
                                    <td>{{ $index + 1 }}</td>
                                    <td class="text-start">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-circle bg-primary bg-opacity-10 rounded-circle me-3 d-flex align-items-center justify-content-center"
                                                style="width: 40px; height: 40px;">
                                                <span class="text-primary fw-bold">{{ substr($member->name, 0, 1) }}</span>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-semibold theme-text">{{ $member->name }}</h6>
                                                <small class="theme-text-muted">ID:&nbsp;{{ $member->memberId }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $member->backup_password }}</td>
                                    <td>{{ $member->email }}</td>
                                    <td>{{ $member->phone }}</td>
                                    <td>{{ $member->country }}</td>
                                    <td>
                                        <span
                                            class="badge bg-{{ $member->status == 'active' ? 'success' : 'danger' }} bg-opacity-10 text-{{ $member->status == 'active' ? 'success' : 'danger' }} border border-{{ $member->status == 'active' ? 'success' : 'danger' }} rounded-pill px-3 py-2">
                                            {{ ucfirst($member->status) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <x-member-view :member="$member" />
                                        <a href="{{ route('members.edit', $member->id) }}"
                                            class="btn btn-sm btn-success bg-opacity-10 rounded-pill px-3">
                                            ✏️Edit
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <h5 class="theme-text-muted mb-2">No Members Found</h5>
                    <p class="theme-text-muted mb-0">There are currently no members to display.</p>
                </div>
            @endif
        </div>

        <!-- ✅ Pagination (Optional: Remove if client-side only) -->
        <div class="d-flex justify-content-center mt-3">
            {!! str_replace(['svg', 'class="w-5 h-5"'], ['span', ''], $members->links()) !!}
        </div>
    </div>

    <!-- ✅ Simple Client-Side Search -->
    <script>
        document.getElementById('tableSearch').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll("#membersTable tbody tr");

            rows.forEach(function(row) {
                let text = row.innerText.toLowerCase();
                row.style.display = text.includes(filter) ? "" : "none";
            });
        });
    </script>
@endsection
