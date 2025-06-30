@extends('master.layout')
@section('title', 'All Members')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-center font-weight-bold">🔍 All Members</h2>

    <!-- ✅ Search Box -->
    <div class="form-inline justify-content-center mb-4">
        <div class="form-group mx-sm-3 mb-2 w-100">
            <input type="text" id="liveSearch" class="form-control w-100" placeholder="Search by Name / Email / Phone / ID">
        </div>
    </div>

    <!-- ✅ Members Table -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped">
            <thead class="thead-dark text-center">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Member ID</th>
                    <th>Country</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="membersTable" class="text-center">
                @foreach ($members as $member)
                    <tr>
                        <td>{{ $member->name }}</td>
                        <td>{{ $member->email }}</td>
                        <td>{{ $member->phone }}</td>
                        <td>{{ $member->memberId }}</td>
                        <td>{{ $member->country }}</td>
                        <td>
                            @if($member->status == 'active')
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-danger">Inactive</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- ✅ Pagination (optional, only used initially) -->
    <div class="d-flex justify-content-center" id="paginationLinks">
        {{ $members->links() }}
    </div>
</div>

<!-- ✅ jQuery for AJAX -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $('#liveSearch').on('keyup', function () {
        let searchText = $(this).val();

        $.ajax({
            url: '{{ route("members.live.search") }}',
            method: 'GET',
            data: { search: searchText },
            success: function (res) {
                $('#paginationLinks').hide(); // hide pagination during live search

                let html = '';
                if (res.length > 0) {
                    res.forEach(function (member) {
                        html += `<tr>
                            <td>${member.name}</td>
                            <td>${member.email}</td>
                            <td>${member.phone}</td>
                            <td>${member.memberId}</td>
                            <td>${member.country}</td>
                            <td>
                                <span class="badge badge-${member.status === 'active' ? 'success' : 'danger'}">${member.status.charAt(0).toUpperCase() + member.status.slice(1)}</span>
                            </td>
                        </tr>`;
                    });
                } else {
                    html = `<tr><td colspan="6" class="text-center text-danger">No members found.</td></tr>`;
                }

                $('#membersTable').html(html);
            }
        });
    });
</script>
@endsection
