@extends('master.layout')
@section('title', 'Classes')
@section('content')

<div class="container mt-5">
    <h2 class="mb-4" style="font-weight:800; color:#667eea;">Classes List</h2>
    <a href="{{ route('class.create') }}" class="btn btn-primary mb-3">Create New Class</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Class</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($classes as $class)
            <tr>
                <td>{{ $class->id }}</td>
                <td>{{ $class->class }}</td>
                <td>{{ ucfirst($class->status) }}</td>
                <td>
                    <x-view-button :title="$class->class" :fields="[
                        'Class' => $class->class,
                        'Status' => ucfirst((string) $class->status),
                    ]" />
                    <a href="{{ route('class.edit', $class->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('class.destroy', $class->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this class?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
</div>

@endsection