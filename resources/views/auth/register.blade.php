<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>Registration Form</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" />

  <!-- GSAP -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

  <style>
    /* (Same CSS, unchanged) */
    body {
      background: #f7f7f7;
      font-family: 'Poppins', sans-serif;
    }

    .form-container {
      max-width: 800px;
      margin: auto;
      margin-top: 80px;
      background-color: #ffffff;
      padding: 40px 30px;
      border-top: 5px solid #f97316;
      border-bottom: 5px solid #f97316;
      border-radius: 15px;
      box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
    }

    h1 {
      margin-bottom: 30px;
      font-weight: 700;
      color: #f97316;
    }

    .form-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 1.5rem;
      margin-bottom: 1.5rem;
    }

    @media (max-width: 768px) {
      .form-grid {
        grid-template-columns: 1fr;
      }
    }

    .form-group {
      position: relative;
    }

    .form-group input,
    .form-group select {
      width: 100%;
      padding: 12px 15px 12px 45px;
      font-size: 1rem;
      border: 1px solid #e5e7eb;
      border-radius: 0.5rem;
      font-family: 'Poppins', sans-serif;
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .custom-select-box.active {
      border: 1px solid #f97316 !important;
      box-shadow: 0 0 0 3px rgba(251, 146, 60, 0.2);
    }

    .form-group input:focus,
    .form-group select:focus {
      border-color: #fb923c;
      box-shadow: 0 0 0 3px rgba(251, 146, 60, 0.2);
      outline: none;
    }

    .icon {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      font-size: 1rem;
      color: #f97316;
      z-index: 10;
    }

    .form-group.full-width {
      grid-column: 1 / -1;
    }

    .custom-checkbox {
      margin-bottom: 20px;
      font-size: 0.95rem;
    }

    .custom-checkbox label {
      display: flex;
      align-items: center;
      font-weight: 500;
      color: #374151;
      margin-bottom: 0;
      cursor: pointer;
    }

    .custom-checkbox a {
      color: #f97316;
      font-weight: 600;
      text-decoration: none;
      margin-left: 4px;
    }

    .custom-checkbox a:hover {
      color: #ef4444;
      text-decoration: underline;
    }

    .form-check-input {
      margin-right: 10px;
      transform: scale(1.2);
      accent-color: #22c55e;
      width: 16px;
      height: 16px;
    }

    #submitBtn {
      background-color: #ff9244;
      color: #ffffff;
      font-weight: 600;
      transition: background-color 0.3s ease;
      font-family: 'Poppins', sans-serif;
      border: none;
      border-radius: 8px;
      padding: 12px 0;
      width: 100%;
      font-size: 1rem;
    }

    #submitBtn:hover {
      background-color: #e26e1a;
    }

    .login-link {
      text-align: center;
      margin-top: 15px;
      color: #374151;
    }

    .login-link a {
      color: #f97316;
      font-weight: 500;
      text-decoration: none;
    }

    .login-link a:hover {
      text-decoration: underline;
    }

    select {
      appearance: none;
      background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="%23f97316" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6,9 12,15 18,9"></polyline></svg>');
      background-repeat: no-repeat;
      background-position: right 12px center;
      background-size: 16px;
      background-color: white;
    }

    select option {
      padding: 10px;
    }

    select option:disabled {
      color: #9ca3af;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="form-container" id="formBox">
      <h1 class="text-center">📝 Registration</h1>
      <form action="{{ route('register.store') }}" method="POST">
        @if ($errors->any())
    <div class="alert alert-danger" style=" width: 1000px; overflow:hidden;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
@endif
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
@endif

        @csrf
        <div class="form-grid" >
          <div class="form-group">
            <span class="icon">🎫</span>
            <input type="text" class="form-control" name="sponsorId" placeholder=" Enter sponsorId " required />
          </div>
          <div class="form-group">
            <span class="icon">🪪</span>
            <input type="text" class="form-control" name="SponsorIdname" placeholder="SponsorId name " required />
          </div>
          <div class="form-group">
            <span class="icon">👤</span>
            <input type="text" class="form-control" name="name" placeholder="Full Name" required />
          </div>
          <div class="form-group">
            <span class="icon">✉️</span>
            <input type="email" class="form-control" name="email" placeholder="Email Address" required />
          </div>
          <div class="ff">
            <select class="form-control custom-select-box" name="country" required>
              <option value="" disabled selected>Select country</option>
              <option value="India">India</option>
              <option value="USA">USA</option>
              <option value="UK">UK</option>
              <option value="Canada">Canada</option>
              <option value="Australia">Australia</option>
            </select>
          </div>
          <div class="form-group">
            <span class="icon">📞</span>
            <input type="tel" class="form-control" name="phone" placeholder="Mobile Number" required />
          </div>
          <div class="form-group">
            <span class="icon">🔒</span>
            <input type="password" class="form-control" name="password" placeholder="Create Password" required />
          </div>
          <div class="form-group">
            <span class="icon">💳</span>
            <input type="text" class="form-control" name="upi" placeholder="UPI / Paytm / GPay" required />
          </div>
        </div>

        <div class="form-group full-width">
          <span class="icon">#️⃣</span>
          <input type="text" class="form-control" name="epin" placeholder="E-Pin Code" required />
        </div>

        <div class="custom-checkbox ff" style="margin-left: 1.5rem;">
          <input class="form-check-input" type="checkbox" id="terms" required />
          &nbsp; I agree to the <a href="#">Terms & Conditions</a>
        </div>

        <button type="submit" class="btn btn-block" id="submitBtn">Register Now →</button>

        <div class="login-link">
          Already have an account? <a href="{{ route('login.index') }}">Log in here</a>
        </div>
      </form>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js"></script>

  <!-- GSAP Animation -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      gsap.from("#formBox", {
        duration: 1.5,
        opacity: 0,
        y: 50,
        ease: "power3.out"
      });

      gsap.from(".form-group, .ff,#submitBtn, .login-link, .form-groups", {
        duration: 0.8,
        y: 30,
        autoAlpha: 0,
        stagger: 0.2,
        delay: 0.3,
        ease: "power2.out"
      });

      document.querySelectorAll('.form-control').forEach(input => {
        input.addEventListener('focus', function () {
          gsap.to(this.previousElementSibling, {
            duration: 0.3,
            scale: 1.1,
            ease: "power2.out"
          });
        });

        input.addEventListener('blur', function () {
          gsap.to(this.previousElementSibling, {
            duration: 0.3,
            scale: 1,
            ease: "power2.out"
          });
        });
      });

      const select = document.querySelector('.custom-select-box');
      if (select) {
        select.addEventListener('focus', () => {
          select.parentElement.classList.add('active');
        });
        select.addEventListener('blur', () => {
          select.parentElement.classList.remove('active');
        });
      }
    });
  </script>
<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
<script>

</script>
</body>
</html>
