@extends('master.layout')
@section('title', 'My Branches')
@section('content')

<div class="container py-4">
    <h2 class="mb-4">🏢 Branch List</h2>

    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    <a href="{{ route('branch.create') }}" class="btn btn-primary mb-3">➕ Add New Branch</a>

    <div class="table-responsive bg-white shadow-sm rounded p-3">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Branch Name</th>
                    <th>Address</th>
                    <th>State</th>
                    <th>Country</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($branches as $branch)
                    <tr>
                        <td>{{ $branch->branch_name }}</td>
                        <td>{{ $branch->address }}</td>
                        <td>{{ $branch->state }}</td>
                        <td>{{ $branch->country }}</td>
                        <td>
                            <x-view-button :title="$branch->branch_name" :fields="[
                                'Branch' => $branch->branch_name,
                                'Address' => $branch->address,
                                'State' => $branch->state,
                                'Country' => $branch->country,
                            ]" />
                            <a href="{{ route('branch.edit', $branch->id) }}" class="btn btn-sm btn-warning">✏️ Edit</a>
                            <form action="{{ route('branch.destroy', $branch->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this branch?')">🗑️ Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No branches found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
