@extends('master.layout')
@section('title', 'Inactive Members')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-warning">⛔ Inactive Members</h2>
    <table class="table table-bordered table-striped">
        <thead class="thead-dark">
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Country</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($members as $member)
                <tr>
                    <td>{{ $member->name }}</td>
                    <td>{{ $member->email }}</td>
                    <td>{{ $member->phone }}</td>
                    <td>{{ $member->country }}</td>
                    <td><span class="badge badge-warning">{{ ucfirst($member->status) }}</span></td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-danger">No inactive members found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
