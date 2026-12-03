{{-- resources/views/auth/change-password.blade.php --}}
@extends('master.layout')
@section('title','change-password')
@section('content')

<!-- ✅ Styling -->
<style>
  .form-group {
    position: relative;
    margin-bottom: 2rem;
  }

  .form-group .icon {
    position: absolute;
    left: 10px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 18px;
    color: #495057;
  }

  .form-control {
    width: 100%;
    padding: 10px 10px 10px 35px;
    border-radius: 8px;
    border: 1px solid #ced4da;
    background-color: #fff;
    color: #000;
  }

  {{--  .btn {
    background-color: #28a745;
    color: white;
    padding: 10px;
    font-weight: bold;
    border: none;
    border-radius: 8px;
    cursor: pointer;
  }

  .btn:hover {
    background-color: #218838;
  }  --}}

  .dashboard-link {
    text-align: left;
  }

  .dashboard-link a {
    color: #007bff;
    text-decoration: none;
    font-weight: bold;
  }

  .dashboard-link a:hover {
    text-decoration: underline;
  }
</style>

<div class="container p-0" style="color: #111; padding: 20px; margin-top: 50px; margin-bottom: 50px; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);">
  <div class="form-container" id="formBox">

  <!-- ✅ Back to Dashboard Icon at top-right -->
<div class="dashboard-link">
  <a href="{{ route('dashboard') }}">
    <i class="fas fa-arrow-circle-left" style="font-size: 2rem; color: #1380ed;"></i>
  </a>
</div>


    <!-- ✅ Title -->
    <h1 class="text-center mb-4">🔑 Change Password</h1>

    <!-- ✅ Form Start -->
    <form action="{{ route('password.update') }}" method="POST">
      @csrf

      @if ($errors->any())
        <div class="alert alert-danger"><ul>
          @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul></div>
      @endif

      @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
      @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

      <!-- Current Password -->
      <div class="form-group">
        <span class="icon">🔒</span>
        <input type="password" class="form-control bg-white text-black" name="current_password" placeholder="Current Password" required />
      </div>

      <!-- New Password -->
      <div class="form-group">
        <span class="icon">🔑</span>
        <input type="password" class="form-control bg-white text-black" name="new_password" placeholder="New Password" required />
      </div>

      <!-- Confirm New Password -->
      <div class="form-group">
        <span class="icon">🔑</span>
        <input type="password" class="form-control bg-white text-black" name="new_password_confirmation" placeholder="Confirm New Password" required />
      </div>

      <button type="submit" class="btn btn-block btn-success mb-2" id="submitBtn">Update Password</button>
    </form>
  </div>
</div>

@endsection
