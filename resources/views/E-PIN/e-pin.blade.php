{{-- @extends('master.layout')
@section('title','e-pin generate')
@section('content')

<style>
/* Existing styles remain same */
body {
  /* background: linear-gradient(135deg, #e0e7ff 0%, #f0f2f5 100%); */
  background-image: url({{ASSET('assets/images/backgrounds/back00.jpg')}});
  font-family: 'Poppins', sans-serif;
  min-height: 100vh;
}
.form-container {
  margin-top: 60px;
  /* background: #fff; */
  padding: 40px 30px;
  border-radius: 20px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
}
h2 {
  font-weight: 700;
  margin-bottom: 30px;
  text-align: center;
  color: #3b3b5c;
}
label { font-weight: 500; color: #3b3b5c; }
.btn-primary, .btn-success {
  border-radius: 30px; padding: 10px 25px;
  font-weight: 600; font-size: 16px;
}
.btn-primary { background: linear-gradient(90deg, #6366f1, #60a5fa); border: none; }
.btn-success { background: linear-gradient(90deg, #10b981, #34d399); border: none; }
#e-pin-table { margin-top: 40px; display: none; animation: fadeIn 0.7s; }
@keyframes fadeIn { from {opacity: 0; transform: translateY(30px);} to {opacity: 1; transform: translateY(0);} }
.status-used { color: #ef4444; font-weight: 600; }
.status-unused { color: #10b981; font-weight: 600; }
.user-badge {
  background: #6366f1; color: #fff;
  border-radius: 12px; padding: 3px 10px;
  font-size: 13px; font-weight: 500;
}
</style>


  <div class="container">
    <div class="col-lg-6 offset-lg-3 form-container">
      <h2><span style="color:#6366f1;">Create</span> E-Pin</h2>

      <form id="epinForm" autocomplete="off">
        @csrf
        <div class="row">
          <!-- ✅ Member ID & Name -->
          <div class="form-group col-md-6">
            <label>Member ID</label>
            <input type="text" class="form-control" id="memberId" name="memberId" placeholder="Enter Member ID" required>
          </div>
          <div class="form-group col-md-6">
            <label>Member Name</label>
            <input type="text" class="form-control" id="memberName" readonly>
            <small id="memberError" class="text-danger"></small>
          </div>
          <div class="form-group col-md-6">
            <label for="total_pin">Total Pins</label>
            <input type="number" class="form-control" id="total_pin" name="total_pin" min="1" required placeholder="Enter number" />
          </div>
        </div>
        <div class="form-group mb-0">
          <button type="submit" class="btn btn-primary btn-block">Generate E-PINs</button>
        </div>
      </form>
    </div>

    <!-- ✅ E-PIN Table -->
    <div class="col-lg-10 offset-lg-1 mt-5" id="e-pin-table">
      <h4 class="text-center mb-3" style="color:#6366f1;">Generated E-PINs</h4>
      <div class="table-responsive">
        <table class="table table-bordered">
          <thead class="thead-light">
            <tr>
    <th>No.</th>
    <th>E-PIN Number</th>
    <th>Price</th>
    <th>Status</th>
    <th>User Id</th>
    <th>Used Member</th>
    <th>Login Member</th>
    <th>Date of Use</th>
            </tr>
          </thead>
          <tbody id="epinBody"></tbody>
          <tfoot>
            <tr class="total-row">
              <td colspan="2" class="text-right">Total Price:</td>
              <td id="total_price">₹0</td>
              <td colspan="2"></td>
            </tr>
          </tfoot>
        </table>
      </div>
      <div class="text-center mt-4 mb-5">
        <button class="btn btn-success btn-block" id="submitPinsBtn">Submit All</button>
      </div>
    </div>
  </div>

  <!-- ✅ Scripts -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    let delayTimer;
    let generatedEpins = []; // Store generated e-pins data

    $('#memberId').on('keypress', function () {
      clearTimeout(delayTimer);
      delayTimer = setTimeout(fetchMemberName, 500);
    });

    function fetchMemberName() {
      const memberId = $('#memberId').val().trim();
      if (memberId !== '') {
        $.ajax({
          url: "{{ route('fetchMemberName') }}",
          type: "GET",
          data: { memberId },
          success: function (response) {
            if (response.status === 'success') {
              $('#memberName').val(response.name);
              $('#memberError').text('');
            } else {
              $('#memberName').val('');
              $('#memberError').text('Member not found');
            }
          },
          error: function () {
            console.error("AJAX Error");
          }
        });
      } else {
        $('#memberName').val('');
        $('#memberError').text('');
      }
    }

    function randomDigits(length) {
      let str = '';
      for (let i = 0; i < length; i++) {
        str += Math.floor(Math.random() * 10);
      }
      return str;
    }

    function generateUniqueEpin(usedPins) {
      let pin;
      do {
        pin = 'FSF' + randomDigits(14);
      } while (usedPins.has(pin));
      usedPins.add(pin);
      return pin;
    }

    // ✅ Form Submit
    document.getElementById("epinForm").addEventListener("submit", function (e) {
      e.preventDefault();
      const totalPin = parseInt(document.getElementById("total_pin").value);
      const memberId = document.getElementById("memberId").value;
      const epinBody = document.getElementById("epinBody");
      const totalPriceBox = document.getElementById("total_price");

      if (!totalPin || totalPin < 1 || !memberId) return;

      const pricePerPin = 51;
      const usedPins = new Set();
      let totalPrice = 0;
      epinBody.innerHTML = "";
      generatedEpins = []; // Reset the array

      for (let i = 0; i < totalPin; i++) {
        const pin = generateUniqueEpin(usedPins);

        // Store the e-pin data
        const epinData = {
          epin_number: pin,
          price: pricePerPin,
          status: 'un-used',
          memberId: memberId
        };
        generatedEpins.push(epinData);

        // Create table row
       const row = document.createElement("tr");
row.innerHTML = `
  <td>${i + 1}</td>
  <td><code>${pin}</code></td>
  <td>₹${pricePerPin}</td>
  <td class="status-unused">un-used</td>
  <td><span class="user-badge">${memberId}</span></td>
  <td>--</td> <!-- used_member_details -->
  <td>--</td> <!-- login_member_details -->
  <td>--</td> <!-- date_of_use -->
`;
        epinBody.appendChild(row);
        totalPrice += pricePerPin;
      }

      totalPriceBox.innerText = `₹${totalPrice}`;
      document.getElementById("e-pin-table").style.display = "block";
      window.scrollTo({ top: document.getElementById("e-pin-table").offsetTop - 40, behavior: "smooth" });
    });

    // ✅ Submit All - Fixed version
    document.getElementById("submitPinsBtn").addEventListener("click", function () {
      if (generatedEpins.length === 0) {
        alert("No E-PINs to submit!");
        return;
      }

      // Disable button to prevent multiple submissions
      $(this).prop('disabled', true).text('Submitting...');

      $.ajax({
        url: "{{ route('epin.store') }}",
        type: "POST",
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        data: { epins: generatedEpins },
        success: function (response) {
          console.log('Response:', response);
          alert(response.message);

          // Reset form and hide table
          document.getElementById("epinForm").reset();
          document.getElementById("epinBody").innerHTML = "";
          document.getElementById("e-pin-table").style.display = "none";
          document.getElementById("memberName").value = "";
          generatedEpins = [];

          // Re-enable button
          $('#submitPinsBtn').prop('disabled', false).text('Submit All');
        },
        error: function (xhr) {
          console.error('Error:', xhr.responseJSON);
          alert("Error saving E-PINs: " + (xhr.responseJSON?.message || 'Unknown error'));

          // Re-enable button
          $('#submitPinsBtn').prop('disabled', false).text('Submit All');
        }
      });
    });
  </script>
</div>
@endsection --}}


@extends('master.layout')
@section('title','e-pin generate')
@section('content')

<style>
body {
  background-image: url({{ asset('assets/images/backgrounds/back00.jpg') }});
  font-family: 'Poppins', sans-serif;
  min-height: 100vh;
}
.form-container {
  margin-top: 60px;
  padding: 40px 30px;
  border-radius: 20px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
}
h2 {
  font-weight: 700;
  margin-bottom: 30px;
  text-align: center;
  color: #3b3b5c;
}
label { font-weight: 500; color: #3b3b5c; }
.btn-primary, .btn-success {
  border-radius: 30px;
  padding: 10px 25px;
  font-weight: 600;
  font-size: 16px;
}
.btn-primary {
  background: linear-gradient(90deg, #6366f1, #60a5fa); border: none;
}
.btn-success {
  background: linear-gradient(90deg, #10b981, #34d399); border: none;
}
#e-pin-table {
  margin-top: 40px; display: none; animation: fadeIn 0.7s;
}
@keyframes fadeIn {
  from {opacity: 0; transform: translateY(30px);}
  to {opacity: 1; transform: translateY(0);}
}
.status-used { color: #ef4444; font-weight: 600; }
.status-unused { color: #10b981; font-weight: 600; }
.user-badge {
  background: #6366f1; color: #fff;
  border-radius: 12px; padding: 3px 10px;
  font-size: 13px; font-weight: 500;
}
</style>

<div class="container">
  <div class="col-lg-6 offset-lg-3 form-container">
    <h2><span style="color:#6366f1;">Create</span> E-Pin</h2>

    <form id="epinForm" autocomplete="off">
      @csrf
      <div class="row">
        <!-- ✅ Member ID & Name -->
        <div class="form-group col-md-6">
          <label>Member ID</label>
          <input type="text" class="form-control" id="memberId" name="memberId"
                 value="{{ request('member_id') }}" placeholder="Enter Member ID" required>
        </div>
        <div class="form-group col-md-6">
          <label>Member Name</label>
          <input type="text" class="form-control" id="memberName"
                 value="{{ request('name') }}" readonly>
          <small id="memberError" class="text-danger"></small>
        </div>
        <div class="form-group col-md-6">
          <label for="total_pin">Total Pins</label>
          <input type="number" class="form-control" id="total_pin" name="total_pin" min="1"
                 value="{{ request('quantity') }}" required placeholder="Enter number" />
        </div>
      </div>
      <div class="form-group mb-0">
        <button type="submit" class="btn btn-primary btn-block">Generate E-PINs</button>
      </div>
    </form>
  </div>

  <!-- ✅ E-PIN Table -->
  <div class="col-lg-10 offset-lg-1 mt-5" id="e-pin-table">
    <h4 class="text-center mb-3" style="color:#6366f1;">Generated E-PINs</h4>
    <div class="table-responsive">
      <table class="table table-bordered">
        <thead class="thead-light">
          <tr>
            <th>No.</th>
            <th>E-PIN Number</th>
            <th>Price</th>
            <th>Status</th>
            <th>User Id</th>
            <th>Used Member</th>
            <th>Login Member</th>
            <th>Date of end </th>
          </tr>
        </thead>
        <tbody id="epinBody"></tbody>
        <tfoot>
          <tr class="total-row">
            <td colspan="2" class="text-right">Total Price:</td>
            <td id="total_price">₹0</td>
            <td colspan="2"></td>
          </tr>
        </tfoot>
      </table>
    </div>
    <div class="text-center mt-4 mb-5">
      <button class="btn btn-success btn-block" id="submitPinsBtn">Submit All</button>
    </div>
  </div>
</div>

<!-- ✅ Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  let delayTimer;
  let generatedEpins = [];

  $('#memberId').on('keypress', function () {
    clearTimeout(delayTimer);
    delayTimer = setTimeout(fetchMemberName, 500);
  });

  function fetchMemberName() {
    const memberId = $('#memberId').val().trim();
    if (memberId !== '') {
      $.ajax({
        url: "{{ route('fetchMemberName') }}",
        type: "GET",
        data: { memberId },
        success: function (response) {
          if (response.status === 'success') {
            $('#memberName').val(response.name);
            $('#memberError').text('');
          } else {
            $('#memberName').val('');
            $('#memberError').text('Member not found');
          }
        },
        error: function () {
          console.error("AJAX Error");
        }
      });
    } else {
      $('#memberName').val('');
      $('#memberError').text('');
    }
  }

  function randomDigits(length) {
    let str = '';
    for (let i = 0; i < length; i++) {
      str += Math.floor(Math.random() * 10);
    }
    return str;
  }

  function generateUniqueEpin(usedPins) {
    let pin;
    do {
      pin = 'FSF' + randomDigits(14);
    } while (usedPins.has(pin));
    usedPins.add(pin);
    return pin;
  }

  document.getElementById("epinForm").addEventListener("submit", function (e) {
    e.preventDefault();
    const totalPin = parseInt(document.getElementById("total_pin").value);
    const memberId = document.getElementById("memberId").value;
    const epinBody = document.getElementById("epinBody");
    const totalPriceBox = document.getElementById("total_price");

    if (!totalPin || totalPin < 1 || !memberId) return;

    const pricePerPin = 51;
    const usedPins = new Set();
    let totalPrice = 0;
    epinBody.innerHTML = "";
    generatedEpins = [];

    for (let i = 0; i < totalPin; i++) {
      const pin = generateUniqueEpin(usedPins);
      const epinData = {
        epin_number: pin,
        price: pricePerPin,
        status: 'un-used',
        memberId: memberId
      };
      generatedEpins.push(epinData);

      const row = document.createElement("tr");
      row.innerHTML = `
        <td>${i + 1}</td>
        <td><code>${pin}</code></td>
        <td>₹${pricePerPin}</td>
        <td class="status-unused">un-used</td>
        <td><span class="user-badge">${memberId}</span></td>
        <td>--</td>
        <td>--</td>
        <td>--</td>
      `;
      epinBody.appendChild(row);
      totalPrice += pricePerPin;
    }

    totalPriceBox.innerText = `₹${totalPrice}`;
    document.getElementById("e-pin-table").style.display = "block";
    window.scrollTo({ top: document.getElementById("e-pin-table").offsetTop - 40, behavior: "smooth" });
  });

  document.getElementById("submitPinsBtn").addEventListener("click", function () {
    if (generatedEpins.length === 0) {
      alert("No E-PINs to submit!");
      return;
    }

    $(this).prop('disabled', true).text('Submitting...');

    $.ajax({
      url: "{{ route('epin.store') }}",
      type: "POST",
      headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
      data: { epins: generatedEpins },
      success: function (response) {
        alert(response.message);
        document.getElementById("epinForm").reset();
        document.getElementById("epinBody").innerHTML = "";
        document.getElementById("e-pin-table").style.display = "none";
        document.getElementById("memberName").value = "";
        generatedEpins = [];
        $('#submitPinsBtn').prop('disabled', false).text('Submit All');
        window.location.href = "{{ route('admin.pin.request.list') }}";//redirect
      },
      error: function (xhr) {
        alert("Error saving E-PINs: " + (xhr.responseJSON?.message || 'Unknown error'));
        $('#submitPinsBtn').prop('disabled', false).text('Submit All');
      }
    });
  });
</script>
@endsection
