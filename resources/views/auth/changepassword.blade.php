@extends('master.layout')
@section('title','change-password')
@section('content')
  <style>
    body {
      background: #f7f7f7;
      font-family: 'Poppins', sans-serif;
    }
    .form-container {
      max-width: 500px;
      margin: auto;
      margin-top: 80px;
      background-color: #ffffff;
      padding: 40px 30px;
      border-top: 5px solid #6376E9; /* updated */
      border-bottom: 5px solid #6376E9; /* updated */
      border-radius: 15px;
      box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
    }
    h1 {
      margin-bottom: 30px;
      font-weight: 700;
      color: #6376E9; /* updated */
    }
    .form-group {
      position: relative;
    }
    .form-group input {
      width: 100%;
      padding: 12px 15px 12px 45px;
      font-size: 1rem;
      border: 1px solid #e5e7eb;
      border-radius: 0.5rem;
      font-family: 'Poppins', sans-serif;
    }
    .icon {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      font-size: 1rem;
      color: #6376E9; /* updated */
      z-index: 10;
    }
    #submitBtn {
      background-color: #6376E9; /* updated */
      color: #ffffff;
      font-weight: 600;
      border: none;
      border-radius: 8px;
      padding: 12px 0;
      width: 100%;
      font-size: 1rem;
    }
    #submitBtn:hover {
      background-color: #4c5ad9; /* darker hover shade */
    }
    .login-link {
      text-align: center;
      margin-top: 15px;
      color: #374151;
    }
    .login-link a {
      color: #6376E9; /* updated */
      font-weight: 500;
    }
    .login-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="form-container" id="formBox">
      <h1 class="text-center">🔑 Change Password</h1>

      {{-- <form action="{{ route('password.update') }}" method="POST"> --}}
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
          <input type="password" class="form-control" name="current_password" placeholder="Current Password" required />
        </div>

        <!-- New Password -->
        <div class="form-group">
          <span class="icon">🔑</span>
          <input type="password" class="form-control" name="new_password" placeholder="New Password" required />
        </div>

        <!-- Confirm New Password -->
        <div class="form-group">
          <span class="icon">🔑</span>
          <input type="password" class="form-control" name="new_password_confirmation" placeholder="Confirm New Password" required />
        </div>

        <button type="submit" class="btn btn-block" id="submitBtn">Update Password</button>

        <div class="login-link">
          <a href="{{ route('dashboard') }}">← Back to Dashboard</a>
        </div>
      </form>
    </div>
  </div>

  <!-- Bootstrap + Popper -->
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js"></script>
@endsection
