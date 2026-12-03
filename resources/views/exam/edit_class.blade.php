@extends('master.layout')
@section('title', 'Edit Class')
@section('content')

<style>
    .class-form-container {
        max-width: 500px;
        margin: 40px auto;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 8px 32px rgba(31, 38, 135, 0.15);
        padding: 2rem;
    }
    .class-form-label {
        font-weight: 600;
        margin-bottom: 8px;
        color: #333;
    }
    .class-form-input, .class-form-select {
        width: 100%;
        padding: 10px 14px;
        border-radius: 8px;
        border: 1px solid #ccc;
        margin-bottom: 18px;
        font-size: 1rem;
        transition: border-color 0.2s;
    }
    .class-form-input:focus, .class-form-select:focus {
        border-color: #667eea;
        outline: none;
    }
    .class-form-btn {
        width: 100%;
        padding: 12px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 700;
        font-size: 1.1rem;
        cursor: pointer;
        transition: background 0.2s;
    }
    .class-form-btn:hover {
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    }
    @media (max-width: 600px) {
        .class-form-container {
            padding: 1rem;
            margin: 20px 8px;
        }
        .class-form-btn {
            font-size: 1rem;
            padding: 10px;
        }
    }
</style>

<div class="class-form-container">
    <h2 class="mb-4 text-center" style="font-weight:800; color:#667eea;">Edit Class</h2>
    <form action="{{ route('class.update', $class->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="class" class="class-form-label">Class Name</label>
            <input type="text" id="class" name="class" class="class-form-input" required placeholder="Enter class name" value="{{ old('class', $class->class) }}">
        </div>
        <div class="mb-3">
            <label for="status" class="class-form-label">Status</label>
            <select id="status" name="status" class="class-form-select" required>
                <option value="">Select status</option>
                <option value="active" {{ $class->status == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ $class->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <button type="submit" class="class-form-btn">Update</button>
    </form>
</div>

@endsection