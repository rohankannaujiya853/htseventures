{{-- <!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Create E-Pin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
  <style>
    body {
      background-color: #f0f2f5;
      font-family: 'Poppins', sans-serif;
    }

    .form-container {
      margin-top: 60px;
      background: #fff;
      padding: 40px 30px;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    h2 {
      font-weight: 600;
      margin-bottom: 30px;
      text-align: center;
    }

    label {
      font-weight: 500;
    }

    .btn-primary {
      border-radius: 30px;
      padding: 10px 25px;
      font-weight: 500;
      font-size: 16px;
    }

    .btn-success {
      border-radius: 30px;
      font-weight: 500;
      font-size: 16px;
    }

    #e-pin-table {
      margin-top: 40px;
      display: none;
    }

    .table-responsive {
      max-height: 400px;
      overflow-y: auto;
    }

    .total-row {
      font-weight: bold;
      background-color: #f1f1f1;
    }

    @media (max-width: 576px) {
      .form-container {
        padding: 20px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="col-lg-6 offset-lg-3 col-md-8 offset-md-2 form-container">
      <h2>Create E-Pin</h2>
      <form id="epinForm">
        <!-- @csrf -->
        <div class="row">
          <!-- Member ID Dropdown -->
          <div class="form-group col-md-6">
            <label for="member_id">Select Member ID</label>
            <select class="form-control" id="member_id" name="member_id" required>
              <option value="">-- Select Member ID --</option>
              <option value="1">1 - Ravi</option>
              <option value="2">2 - Pooja</option>
            </select>
          </div>

          <!-- Total Pin Input -->
          <div class="form-group col-md-6">
            <label for="total_pin">Total Pins</label>
            <input type="number" class="form-control" id="total_pin" name="total_pin" min="1" required />
          </div>
        </div>

        <!-- Submit Button -->
        <div class="form-group mb-0">
          <button type="submit" class="btn btn-primary btn-block">Create</button>
        </div>
      </form>
    </div>

    <div class="col-lg-10 offset-lg-1 col-md-12 mt-5" id="e-pin-table">
      <h4 class="text-center mb-3">Generated E-PINs</h4>
      <div class="table-responsive">
        <table class="table table-bordered table-striped mb-0">
          <thead class="thead-light">
            <tr>
              <th>No.</th>
              <th>E-PIN Number</th>
              <th>Price</th>
            </tr>
          </thead>
          <tbody id="epinBody"></tbody>
          <tfoot>
            <tr class="total-row">
              <td colspan="2" class="text-right">Total Price:</td>
              <td id="total_price">₹0</td>
            </tr>
          </tfoot>
        </table>
      </div>
      <div class="text-center mt-4 mb-5">
        <button class="btn btn-success btn-block">Submit</button>
      </div>
    </div>
  </div>

  <!-- JS Code -->
  <script>
    document.getElementById("epinForm").addEventListener("submit", function (e) {
      e.preventDefault();

      const totalPin = parseInt(document.getElementById("total_pin").value);
      const epinBody = document.getElementById("epinBody");
      const totalPriceBox = document.getElementById("total_price");
      epinBody.innerHTML = "";

      if (!totalPin || totalPin < 1) return;

      const pricePerPin = 51;
      const usedPins = new Set();
      let totalPrice = 0;

      function generateUniqueEpin() {
        let pin;
        do {
          pin = Math.floor(100000000000 + Math.random() * 900000000000);
        } while (usedPins.has(pin));
        usedPins.add(pin);
        return pin;
      }

      for (let i = 0; i < totalPin; i++) {
        const pin = generateUniqueEpin();
        const row = document.createElement("tr");
        row.innerHTML = `
          <td>${i + 1}</td>
          <td>${pin}</td>
          <td>₹${pricePerPin}</td>
        `;
        epinBody.appendChild(row);
        totalPrice += pricePerPin;
      }

      totalPriceBox.innerText = `₹${totalPrice}`;
      document.getElementById("e-pin-table").style.display = "block";
    });
  </script>
</body>
</html> --}}









<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-PIN Generator - Professional Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            --danger-gradient: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%);
            --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --dark-gradient: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            --glass-bg: rgba(255, 255, 255, 0.15);
            --glass-border: rgba(255, 255, 255, 0.25);
            --text-primary: #ffffff;
            --text-secondary: rgba(255, 255, 255, 0.85);
            --shadow-light: 0 8px 32px rgba(0, 0, 0, 0.15);
            --shadow-heavy: 0 20px 60px rgba(0, 0, 0, 0.25);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--primary-gradient);
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        /* Animated Background */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
            background: var(--primary-gradient);
        }

        .bg-animation::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background:
                radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(120, 219, 255, 0.3) 0%, transparent 50%);
            animation: bgShift 20s ease-in-out infinite;
        }

        @keyframes bgShift {
            0%, 100% { transform: translateX(0) translateY(0); }
            33% { transform: translateX(-30px) translateY(30px); }
            66% { transform: translateX(30px) translateY(-30px); }
        }

        /* Floating particles */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }

        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 15s infinite linear;
        }

        .particle:nth-child(1) { width: 4px; height: 4px; left: 10%; animation-delay: 0s; }
        .particle:nth-child(2) { width: 6px; height: 6px; left: 20%; animation-delay: 2s; }
        .particle:nth-child(3) { width: 3px; height: 3px; left: 30%; animation-delay: 4s; }
        .particle:nth-child(4) { width: 5px; height: 5px; left: 40%; animation-delay: 6s; }
        .particle:nth-child(5) { width: 4px; height: 4px; left: 50%; animation-delay: 8s; }
        .particle:nth-child(6) { width: 6px; height: 6px; left: 60%; animation-delay: 10s; }
        .particle:nth-child(7) { width: 3px; height: 3px; left: 70%; animation-delay: 12s; }
        .particle:nth-child(8) { width: 5px; height: 5px; left: 80%; animation-delay: 14s; }
        .particle:nth-child(9) { width: 4px; height: 4px; left: 90%; animation-delay: 16s; }

        @keyframes float {
            0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-100px) rotate(360deg); opacity: 0; }
        }

        /* Main Container */
        .main-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
        }

        /* Glass Card */
        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(30px);
            border-radius: 25px;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-heavy);
            padding: 50px;
            width: 100%;
            max-width: 600px;
            position: relative;
            overflow: hidden;
            transform: translateY(50px);
            opacity: 0;
        }

        .glass-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 1.5s;
        }

        .glass-card:hover::before {
            left: 100%;
        }

        /* Header Section */
        .header-section {
            text-align: center;
            margin-bottom: 45px;
            position: relative;
        }

        .header-section .icon-wrapper {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 80px;
            height: 80px;
            background: var(--secondary-gradient);
            border-radius: 50%;
            margin-bottom: 20px;
            box-shadow: var(--shadow-light);
            animation: iconPulse 3s ease-in-out infinite;
        }

        .header-section .icon-wrapper i {
            font-size: 2.5rem;
            color: white;
        }

        @keyframes iconPulse {
            0%, 100% { transform: scale(1); box-shadow: var(--shadow-light); }
            50% { transform: scale(1.1); box-shadow: 0 12px 40px rgba(79, 172, 254, 0.4); }
        }

        .header-section h1 {
            color: var(--text-primary);
            font-weight: 700;
            font-size: 2.8rem;
            margin-bottom: 15px;
            text-shadow: 2px 4px 8px rgba(0, 0, 0, 0.3);
            background: linear-gradient(135deg, #ffffff 0%, #f0f8ff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header-section p {
            color: var(--text-secondary);
            font-size: 1.2rem;
            font-weight: 400;
            line-height: 1.6;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 30px;
            position: relative;
        }

        .form-label {
            color: var(--text-primary);
            font-weight: 600;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1rem;
        }

        .form-label i {
            color: #4facfe;
            font-size: 1.1rem;
        }

        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.12);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            color: var(--text-primary);
            padding: 18px 25px;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            backdrop-filter: blur(10px);
            position: relative;
        }

        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.2);
            border-color: #4facfe;
            box-shadow: 0 0 0 4px rgba(79, 172, 254, 0.2), 0 8px 25px rgba(79, 172, 254, 0.15);
            color: var(--text-primary);
            transform: translateY(-2px);
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.6);
            font-weight: 400;
        }

        .form-select option {
            background: #2c3e50;
            color: white;
            padding: 10px;
        }

        /* Generate Button */
        .btn-generate {
            background: var(--secondary-gradient);
            border: none;
            border-radius: 15px;
            color: white;
            font-weight: 700;
            font-size: 18px;
            padding: 20px 40px;
            width: 100%;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: var(--shadow-light);
        }

        .btn-generate:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(79, 172, 254, 0.4);
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .btn-generate:active {
            transform: translateY(-1px);
        }

        .btn-generate.loading {
            pointer-events: none;
            background: var(--dark-gradient);
        }

        .loading-spinner {
            display: none;
        }

        .loading-spinner.active {
            display: inline-block;
            width: 24px;
            height: 24px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
            margin-right: 10px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Results Section */
        .results-container {
            margin-top: 50px;
            display: none;
        }

        .results-card {
            background: var(--glass-bg);
            backdrop-filter: blur(30px);
            border-radius: 25px;
            border: 1px solid var(--glass-border);
            overflow: hidden;
            box-shadow: var(--shadow-heavy);
        }

        .results-header {
            background: var(--success-gradient);
            color: white;
            padding: 25px;
            text-align: center;
            position: relative;
        }

        .results-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 50%, transparent 70%);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        .results-header h3 {
            margin: 0;
            font-weight: 700;
            font-size: 1.6rem;
            position: relative;
            z-index: 1;
        }

        /* Table Styles */
        .table-container {
            max-height: 450px;
            overflow-y: auto;
            position: relative;
        }

        .table-container::-webkit-scrollbar {
            width: 8px;
        }

        .table-container::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        .table-container::-webkit-scrollbar-thumb {
            background: var(--secondary-gradient);
            border-radius: 10px;
        }

        .table {
            margin: 0;
            color: var(--text-primary);
        }

        .table thead th {
            background: rgba(255, 255, 255, 0.15);
            border: none;
            color: var(--text-primary);
            font-weight: 700;
            padding: 20px 15px;
            text-align: center;
            position: sticky;
            top: 0;
            z-index: 10;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table tbody td {
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 18px 15px;
            text-align: center;
            font-weight: 500;
            font-size: 1rem;
        }

        .table tbody tr {
            transition: all 0.4s ease;
            opacity: 0;
            transform: translateX(-30px);
            background: rgba(255, 255, 255, 0.05);
        }

        .table tbody tr.animate-in {
            opacity: 1;
            transform: translateX(0);
        }

        .table tbody tr:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: scale(1.02);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .epin-number {
            font-family: 'Courier New', monospace;
            font-weight: bold;
            color: #4facfe;
            background: rgba(79, 172, 254, 0.1);
            padding: 8px 12px;
            border-radius: 8px;
            display: inline-block;
        }

        .price-cell {
            color: #38ef7d;
            font-weight: 700;
            font-size: 1.1rem;
        }

        .total-row {
            background: var(--success-gradient) !important;
            font-weight: 700;
        }

        .total-row td {
            border: none !important;
            color: white;
            padding: 25px 15px;
            font-size: 1.2rem;
        }

        /* Submit Button */
        .btn-submit {
            background: var(--warning-gradient);
            border: none;
            border-radius: 15px;
            color: white;
            font-weight: 700;
            font-size: 18px;
            padding: 18px 50px;
            margin: 25px;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: var(--shadow-light);
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(240, 147, 251, 0.4);
        }

        /* Success Message */
        .success-message {
            background: var(--success-gradient);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin: 25px;
            text-align: center;
            font-weight: 600;
            font-size: 1.1rem;
            display: none;
            box-shadow: var(--shadow-light);
        }

        .pulse-effect {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        /* Custom Alert */
        .custom-alert {
            position: fixed;
            top: 30px;
            right: 30px;
            z-index: 2000;
            min-width: 350px;
            padding: 20px 25px;
            border-radius: 15px;
            color: white;
            font-weight: 600;
            font-size: 1rem;
            box-shadow: var(--shadow-heavy);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .custom-alert.error {
            background: var(--danger-gradient);
        }

        .custom-alert.success {
            background: var(--success-gradient);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .glass-card {
                padding: 30px 25px;
                margin: 15px;
                max-width: 100%;
            }

            .header-section h1 {
                font-size: 2.2rem;
            }

            .header-section .icon-wrapper {
                width: 60px;
                height: 60px;
            }

            .header-section .icon-wrapper i {
                font-size: 2rem;
            }

            .main-container {
                padding: 15px;
            }

            .form-control, .form-select {
                padding: 15px 20px;
            }

            .btn-generate {
                padding: 18px 30px;
                font-size: 16px;
            }

            .custom-alert {
                right: 15px;
                top: 15px;
                min-width: 300px;
            }

            .results-container {
                margin-top: 30px;
            }
        }

        @media (max-width: 480px) {
            .glass-card {
                padding: 25px 20px;
            }

            .header-section h1 {
                font-size: 1.8rem;
            }

            .table thead th {
                padding: 15px 10px;
                font-size: 0.9rem;
            }

            .table tbody td {
                padding: 15px 10px;
                font-size: 0.9rem;
            }

            .epin-number {
                padding: 6px 8px;
                font-size: 0.9rem;
            }
        }

        /* Loading States */
        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .slide-up {
            animation: slideUp 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="bg-animation"></div>

    <!-- Floating Particles -->
    <div class="particles">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>

    <div class="main-container">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12">
                    <!-- Main Form Card -->
                    <div class="glass-card" id="mainCard">
                        <div class="header-section">
                            <div class="icon-wrapper">
                                <i class="fas fa-key"></i>
                            </div>
                            <h1>E-PIN Generator</h1>
                            <p>Generate secure electronic PINs for your members with advanced encryption</p>
                        </div>

                        <form id="epinForm">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="member_id" class="form-label">
                                            <i class="fas fa-user-circle"></i> Select Member
                                        </label>
                                        <select class="form-select" id="member_id" name="member_id" required>
                                            <option value="">-- Choose Member --</option>
                                            <option value="1">RAV001 - Ravi Kumar</option>
                                            <option value="2">POO002 - Pooja Sharma</option>
                                            <option value="3">AMI003 - Amit Singh</option>
                                            <option value="4">PRI004 - Priya Patel</option>
                                            <option value="5">SUN005 - Sunil Gupta</option>
                                            <option value="6">NEE006 - Neeta Verma</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="total_pin" class="form-label">
                                            <i class="fas fa-hashtag"></i> Total PINs
                                        </label>
                                        <input type="number" class="form-control" id="total_pin" name="total_pin"
                                               min="1" max="100" placeholder="Enter number of PINs" required>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-generate" id="generateBtn">
                                <span class="btn-text">
                                    <i class="fas fa-magic"></i> Generate E-PINs
                                </span>
                                <div class="loading-spinner" id="loadingSpinner"></div>
                            </button>
                        </form>
                    </div>

                    <!-- Results Section -->
                    <div class="results-container" id="resultsContainer">
                        <div class="results-card">
                            <div class="results-header">
                                <h3><i class="fas fa-check-circle"></i> Generated E-PINs</h3>
                            </div>

                            <div class="table-container">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>E-PIN Number</th>
                                            <th>Price</th>
                                        </tr>
                                    </thead>
                                    <tbody id="epinTableBody">
                                    </tbody>
                                    <tfoot>
                                        <tr class="total-row">
                                            <td colspan="2"><strong><i class="fas fa-calculator"></i> Total Amount</strong></td>
                                            <td id="totalPrice"><strong>₹0</strong></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <div class="text-center">
                                <button class="btn btn-submit" id="submitBtn">
                                    <i class="fas fa-paper-plane"></i> Submit E-PINs
                                </button>
                            </div>

                            <div class="success-message" id="successMessage">
                                <i class="fas fa-check-circle"></i> E-PINs submitted successfully! Your request has been processed.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- GSAP Animation Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

    <script>
        // Initialize GSAP animations on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Create GSAP timeline for entrance animations
            const tl = gsap.timeline();

            // Animate main card entrance
            tl.to("#mainCard", {
                duration: 1.2,
                y: 0,
                opacity: 1,
                ease: "back.out(1.7)"
            })
            .from(".header-section .icon-wrapper", {
                duration: 0.8,
                scale: 0,
                rotation: 360,
                ease: "back.out(2)"
            }, "-=0.8")
            .from(".header-section h1", {
                duration: 0.8,
                y: 30,
                opacity: 0,
                ease: "power3.out"
            }, "-=0.6")
            .from(".header-section p", {
                duration: 0.8,
                y: 20,
                opacity: 0,
                ease: "power3.out"
            }, "-=0.4")
            .from(".form-group", {
                duration: 0.6,
                y: 30,
                opacity: 0,
                stagger: 0.2,
                ease: "power3.out"
            }, "-=0.4")
            .from(".btn-generate", {
                duration: 0.8,
                y: 30,
                opacity: 0,
                ease: "back.out(1.7)"
            }, "-=0.2");

            // Animate particles
            gsap.set(".particle", {y: "100vh"});
            gsap.to(".particle", {
                y: "-100px",
                duration: () => gsap.utils.random(15, 25),
                ease: "none",
                repeat: -1,
                stagger: {
                    amount: 5,
                    repeat: -1
                }
            });
        });

        // Form submission handler with enhanced animations
        document.getElementById('epinForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const memberSelect = document.getElementById('member_id');
            const totalPinInput = document.getElementById('total_pin');
            const generateBtn = document.getElementById('generateBtn');
            const loadingSpinner = document.getElementById('loadingSpinner');
            const btnText = generateBtn.querySelector('.btn-text');

            // Enhanced validation
            if (!memberSelect.value) {
                showAlert('Please select a member first!', 'error');
                memberSelect.focus();
                return;
            }

            if (!totalPinInput.value || totalPinInput.value < 1 || totalPinInput.value > 100) {
                showAlert('Please enter a valid number of PINs (1-100)!', 'error');
                totalPinInput.focus();
                return;
            }

            // Show loading state with animation
            generateBtn.classList.add('loading');
            loadingSpinner.classList.add('active');
            btnText.style.display = 'none';

            // Button loading animation
            gsap.timeline()
                .to(generateBtn, {
                    duration: 0.3,
                    scale: 0.95,
                    ease: "power2.out"
                })
                .to(generateBtn, {
                    duration: 0.3,
                    scale: 1,
                    ease: "back.out(1.7)"
                });

            // Simulate processing time and generate PINs
            setTimeout(() => {
                generateEPins(parseInt(totalPinInput.value));

                // Reset button state
                generateBtn.classList.remove('loading');
                loadingSpinner.classList.remove('active');
                btnText.style.display = 'inline';

                // Success button animation
                gsap.to(generateBtn, {
                    duration: 0.5,
                    scale: 1,
                    ease: "back.out(1.7)"
                });

                showAlert('E-PINs generated successfully!', 'success');
            }, 2500);
        });

        function generateEPins(count) {
            const tableBody = document.getElementById('epinTableBody');
            const totalPriceElement = document.getElementById('totalPrice');
            const resultsContainer = document.getElementById('resultsContainer');

            tableBody.innerHTML = '';

            const pricePerPin = 51;
            const usedPins = new Set();
            let totalPrice = 0;

            function generateUniqueEpin() {
                let pin;
                do {
                    pin = Math.floor(100000000000 + Math.random() * 900000000000).toString();
                } while (usedPins.has(pin));
                usedPins.add(pin);
                return pin;
            }

            // Generate table rows with enhanced styling
            for (let i = 0; i < count; i++) {
                const pin = generateUniqueEpin();
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td><strong>${i + 1}</strong></td>
                    <td><span class="epin-number">${pin}</span></td>
                    <td><span class="price-cell">₹${pricePerPin}</span></td>
                `;
                tableBody.appendChild(row);
                totalPrice += pricePerPin;
            }

            // Update total price with formatting
            totalPriceElement.innerHTML = `<strong>₹${totalPrice.toLocaleString()}</strong>`;

            // Show results with smooth animation
            resultsContainer.style.display = 'block';

            // Results container animation
            gsap.fromTo(resultsContainer, {
                opacity: 0,
                y: 50,
                scale: 0.9
            }, {
                duration: 1,
                opacity: 1,
                y: 0,
                scale: 1,
                ease: "back.out(1.7)"
            });

            // Animate table rows with stagger effect
            const rows = tableBody.querySelectorAll('tr');
            gsap.fromTo(rows, {
                opacity: 0,
                x: -50,
                rotationX: -90
            }, {
                duration: 0.6,
                opacity: 1,
                x: 0,
                rotationX: 0,
                stagger: 0.1,
                ease: "back.out(1.7)",
                onComplete: () => {
                    rows.forEach(row => row.classList.add('animate-in'));
                }
            });

            // Smooth scroll to results
            setTimeout(() => {
                resultsContainer.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }, 800);
        }

        // Enhanced submit button handler
        document.getElementById('submitBtn').addEventListener('click', function() {
            const successMessage = document.getElementById('successMessage');
            const submitBtn = this;

            // Button click animation
            gsap.timeline()
                .to(submitBtn, {
                    duration: 0.1,
                    scale: 0.95
                })
                .to(submitBtn, {
                    duration: 0.3,
                    scale: 1,
                    ease: "back.out(3)"
                })
                .to(successMessage, {
                    duration: 0.8,
                    display: 'block',
                    opacity: 1,
                    y: 0,
                    scale: 1,
                    ease: "back.out(1.7)"
                });

            // Add pulse effect to success message
            successMessage.style.display = 'block';
            successMessage.classList.add('pulse-effect');

            // Hide success message after 4 seconds
            setTimeout(() => {
                gsap.to(successMessage, {
                    duration: 0.6,
                    opacity: 0,
                    y: -20,
                    scale: 0.9,
                    ease: "power3.in",
                    onComplete: () => {
                        successMessage.style.display = 'none';
                        successMessage.classList.remove('pulse-effect');
                    }
                });
            }, 4000);

            showAlert('E-PINs submitted successfully! Processing your request...', 'success');
        });

        // Enhanced alert system
        function showAlert(message, type) {
            // Remove existing alerts
            document.querySelectorAll('.custom-alert').forEach(alert => {
                alert.remove();
            });

            // Create new alert
            const alert = document.createElement('div');
            alert.className = `custom-alert ${type}`;
            alert.innerHTML = `
                <i class="fas fa-${type === 'error' ? 'exclamation-triangle' : 'check-circle'}"></i>
                <span style="margin-left: 10px;">${message}</span>
            `;

            document.body.appendChild(alert);

            // Animate alert entrance
            gsap.fromTo(alert, {
                opacity: 0,
                x: 300,
                scale: 0.8
            }, {
                duration: 0.6,
                opacity: 1,
                x: 0,
                scale: 1,
                ease: "back.out(1.7)"
            });

            // Auto-remove after 4 seconds
            setTimeout(() => {
                gsap.to(alert, {
                    duration: 0.5,
                    opacity: 0,
                    x: 300,
                    scale: 0.8,
                    ease: "back.in(1.7)",
                    onComplete: () => {
                        if (document.body.contains(alert)) {
                            document.body.removeChild(alert);
                        }
                    }
                });
            }, 4000);
        }

        // Enhanced hover effects for all interactive elements
        document.querySelectorAll('.btn, .form-control, .form-select').forEach(element => {
            element.addEventListener('mouseenter', function() {
                gsap.to(this, {
                    duration: 0.3,
                    y: -2,
                    scale: 1.02,
                    ease: "power2.out"
                });
            });

            element.addEventListener('mouseleave', function() {
                gsap.to(this, {
                    duration: 0.3,
                    y: 0,
                    scale: 1,
                    ease: "power2.out"
                });
            });
        });

        // Add focus animations for form elements
        document.querySelectorAll('.form-control, .form-select').forEach(element => {
            element.addEventListener('focus', function() {
                gsap.to(this.parentElement, {
                    duration: 0.3,
                    scale: 1.02,
                    ease: "power2.out"
                });
            });

            element.addEventListener('blur', function() {
                gsap.to(this.parentElement, {
                    duration: 0.3,
                    scale: 1,
                    ease: "power2.out"
                });
            });
        });

        // Add window resize handler for responsive animations
        window.addEventListener('resize', function() {
            gsap.set(".glass-card", {clearProps: "all"});
            gsap.set("#mainCard", {opacity: 1, y: 0});
        });
    </script>
</body>
</html>
