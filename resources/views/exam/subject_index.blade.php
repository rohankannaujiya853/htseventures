@extends('master.layout')
@section('title', 'Subjects')
@section('content')


<style>
 <style>
    .custom-blue { color: #007bff; }        /* Bootstrap $blue */
    .custom-indigo { color: #6610f2; }      /* Bootstrap $indigo */
    .custom-purple { color: #6f42c1; }      /* Bootstrap $purple */
    .custom-pink { color: #e83e8c; }        /* Bootstrap $pink */
    .custom-red { color: #dc3545; }         /* Bootstrap $red */
    .custom-orange { color: #fd7e14; }      /* Bootstrap $orange */
    .custom-yellow { color: #ffc107; }      /* Bootstrap $yellow */
    .custom-green { color: #28a745; }       /* Bootstrap $green */
    .custom-teal { color: #20c997; }        /* Bootstrap $teal */
    .custom-cyan { color: #17a2b8; }        /* Bootstrap $cyan */
    .custom-black { color: #000; }
    .custom-white { color: #fff; }
    .custom-gray { color: #6c757d; }        /* $gray-600 */
    .custom-gray-dark { color: #343a40; }   /* $gray-800 */

    .custom-bg-gray { background-color: #ffffff; }
    .custom-bg-indigo { background-color: #6610f2; }
    .custom-bg-green { background-color: #28a745; }
</style>

</style>

<div class="container mt-5 custom-bg-gray py-5">
    <h2 class="mb-4" style="font-weight:800; color:#667eea;">Subjects List</h2>
    <a href="{{ route('subject.create') }}" class="btn btn-primary mb-3">Create New Subject</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="table-responsive">
    <table class="table table-bordered custom-cyan ">
        <thead>
            <tr>
                <th>ID</th>
                <th>Subject</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($subjects as $subject)
            <tr>
                <td>{{ $subject->id }}</td>
                <td>{{ $subject->subject }}</td>
                <td>{{ ucfirst($subject->status) }}</td>
                <td>
                    <x-view-button :title="$subject->subject" :fields="[
                        'Subject' => $subject->subject,
                        'Status' => ucfirst((string) $subject->status),
                    ]" />
                    <a href="{{ route('subject.edit', $subject->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('subject.destroy', $subject->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this subject?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
</div>

@endsection
