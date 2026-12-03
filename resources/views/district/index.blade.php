@extends('master.layout')
@section('title', 'Districts')
@section('content')
<div class="container py-4">
    <h2 class="mb-3">Registration Districts</h2>
    <p class="text-muted">Jo district yahan active hai, wahi registration form ke dropdown mein aata hai.</p>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('districts.store') }}" class="card p-3 mb-4">
        @csrf
        <div class="row g-2 align-items-end">
            <div class="col-md-8">
                <label class="form-label">New district</label>
                <input type="text" name="name" class="form-control" placeholder="District name" value="{{ old('name') }}" required>
            </div>
            <div class="col-md-4">
                <button class="btn btn-primary">Add district</button>
            </div>
        </div>
    </form>

    <input type="search" id="districtFilter" class="form-control mb-3" placeholder="Search district">

    <div class="table-responsive bg-white shadow-sm rounded p-3">
        <table class="table table-bordered align-middle" id="districtTable">
            <thead>
                <tr>
                    <th>District</th>
                    <th>Status</th>
                    <th>Save</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($districts as $district)
                    <tr>
                        <td colspan="3">
                            <form method="POST" action="{{ route('districts.update', $district->id) }}" class="row g-2 align-items-center">
                                @csrf
                                @method('PUT')
                                <div class="col-md-6">
                                    <input type="text" name="name" class="form-control" value="{{ $district->name }}" required>
                                </div>
                                <div class="col-md-3">
                                    <select name="status" class="form-control">
                                        <option value="active" {{ $district->status === 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ $district->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <button class="btn btn-success btn-sm">Save</button>
                                </div>
                            </form>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('districts.destroy', $district->id) }}" onsubmit="return confirm('Remove this district?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<script>
    document.getElementById('districtFilter').addEventListener('input', function () {
        const q = this.value.toLowerCase();
        document.querySelectorAll('#districtTable tbody tr').forEach(function (row) {
            row.style.display = row.innerText.toLowerCase().includes(q) ? '' : 'none';
        });
    });
</script>
@endsection