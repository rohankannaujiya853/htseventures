@extends('master.layout')
@section('title','dashboard')
@section('content')

<style>
    .page-breadcrumb img {
        object-fit: cover;
        /* border: 2px solid #ccc; */
        scale: 1.5;
        margin-right:1.2rem
    }
    .badge {
        font-size: 0.75rem;
        padding: 5px 10px;
    }

    a.text-primary:hover {
    color: #0a58ca; /* darker blue */
    text-decoration: underline;
}
</style>
{{--
<div class="page-breadcrumb mb-4">
    <div class="row">


<div class="col-md-12 d-flex align-items-center bg-white p-5 shadow-sm rounded-3 mt-4" style="gap: 20px;">
    <!-- 🖼 Profile Picture -->
    <div>
        @if($user->profile_image)
            <img src="{{ asset('storage/profile/'.$user->profile_image) }}" alt="Profile"
                class="rounded-circle shadow" width="70" height="70" style="object-fit: cover;">
        @else
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ4vJ_OWTlIYgn3gct91ug8z51tPL0y_Dhf5Q&s"
                alt="Default User" class="rounded-circle shadow" width="70" height="70" style="object-fit: cover;">
        @endif
    </div>

    <!-- 🧾 User Info -->
    <div>


        <h3 class="text-dark fw-bold mb-1" style="font-size: 1.5rem;">
    @if($user->role == 'admin')
        👋 Welcome Admin, <span style="color: #FF4F70">{{ $user->name }}</span>!
    @else
        👋 Welcome Back, <span style="color: #FF4F70">{{ $user->name }}</span>!
    @endif
</h3>


        @if($user->role == 'member')
        <div class="d-flex flex-wrap mt-1" style="gap: 15px;">
            <span class="badge bg-primary px-3 py-2 rounded-pill fs-6 " style="margin-top:1rem; margin-left:1rem;">
                🆔 Member ID: <strong>{{ $user->memberId }}</strong>
            </span>
            <span class="badge {{ $user->status == 'active' ? 'bg-success' : 'bg-danger' }} px-3 py-2 rounded-pill fs-6"  style="margin-top:1rem; margin-left:1rem;">
                🔐 {{ ucfirst($user->status) }}
            </span>
        </div>
        @endif
         @if($user->status === 'inactive')
          <div class="mt-3 text-end">
    <div class="mb-2">
        <a href="{{ route('payment.form', $user->id) }}" class="text-decoration-none text-primary fw-semibold d-inline-flex align-items-center">
            <i class="fas fa-link me-2"></i> Click here to pay your Referral
        </a>
    </div>

    <div>
        <a href="{{ route('payment.history') }}" class="text-decoration-none text-secondary fw-semibold d-inline-flex align-items-center">
            <i class="fas fa-history me-2"></i> View Payment History
        </a>
    </div>
</div>


        @endif
    </div>
</div>
    </div>
</div>  --}}



{{--  <div class="page-breadcrumb">
    <div class="row">
        <div class="col-md-12 d-flex align-items-center bg-white p-4 shadow-sm rounded-3 mt-4 flex-wrap justify-content-between py-4">

            <!-- 🖼 Profile Picture -->
            <div class="d-flex align-items-center" style="gap: 20px;">
                <div>
                    @if($user->profile_image)
                        <img src="{{ asset('storage/profile/'.$user->profile_image) }}" alt="Profile"
                            class="rounded-circle shadow" width="70" height="70" style="object-fit: cover;">
                    @else
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ4vJ_OWTlIYgn3gct91ug8z51tPL0y_Dhf5Q&s"
                            alt="Default User" class="rounded-circle shadow" width="70" height="70" style="object-fit: cover;">
                    @endif
                </div>

                <!-- 🧾 User Info -->
                <div>
                    <h3 class="text-dark fw-bold mb-1" style="font-size: 1.5rem;">
                        @if($user->role == 'admin')
                            👋 Welcome Admin, <span style="color: #FF4F70">{{ $user->name }}</span>!
                        @else
                            👋 Welcome Back, <span style="color: #FF4F70">{{ $user->name }}</span>!
                        @endif
                    </h3>

                    @if($user->role == 'member')
                        <div class="d-flex flex-wrap mt-1" style="gap: 15px;">
                            <span class="badge bg-primary px-3 py-2 rounded-pill fs-6">
                                🆔 Member ID: <strong>{{ $user->memberId }}</strong>
                            </span>
                            <span class="badge {{ $user->status == 'active' ? 'bg-success' : 'bg-danger' }} px-3 py-2 rounded-pill fs-6">
                                🔐 {{ ucfirst($user->status) }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- 👉 Right-Aligned Links (Only if Inactive) -->
            @if($user->role == 'member' && $user->status === 'inactive')
            <div class="text-end mt-3 mt-md-0">
                <div class="mb-2">
                    <a href="{{ route('payment.form', $user->id) }}"
                       class="text-decoration-none text-primary fw-semibold d-inline-flex align-items-center">
                        <i class="fas fa-link me-2"></i> Click here to pay your Referral
                    </a>
                </div>

                <div>
                    <a href="{{ route('payment.history') }}"
                       class="text-decoration-none text-secondary fw-semibold d-inline-flex align-items-center">
                        <i class="fas fa-history me-2"></i> View Payment History
                    </a>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>  --}}

<div class="page-breadcrumb mb-4">
    <div class="row">
        <div class="col-md-12 d-flex align-items-center bg-white px-4 py-5 shadow-sm rounded-3 mt-4 flex-wrap justify-content-between">

            <!-- 🖼 Profile Picture -->
            <div class="d-flex align-items-center" style="gap: 20px;">
                <div>
                    @if($user->profile_image)
                        <img src="{{ asset('storage/profile/'.$user->profile_image) }}" alt="Profile"
                            class="rounded-circle shadow" width="70" height="70" style="object-fit: cover;">
                    @else
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ4vJ_OWTlIYgn3gct91ug8z51tPL0y_Dhf5Q&s"
                            alt="Default User" class="rounded-circle shadow" width="70" height="70" style="object-fit: cover;">
                    @endif
                </div>

                <!-- 🧾 User Info -->
                <!-- 🧾 User Info -->
<div>
    <h3 class="text-dark fw-bold mb-3" style="font-size: 1.7rem;"> {{-- ✅ mb-3 added for margin --}}
        @if($user->role == 'admin')
            👋 Welcome Admin, <span style="color: #FF4F70">{{ $user->name }}</span>!
        @else
            👋 Welcome Back, <span style="color: #FF4F70">{{ $user->name }}</span>!
        @endif
    </h3>

    @if($user->role == 'member')
        <div class="d-flex flex-wrap" style="gap: 15px;">
            <span class="badge bg-primary px-3 py-2 rounded-pill fs-6">
                🆔 Member ID: <strong>{{ $user->memberId }}</strong>
            </span>
            <span class="badge {{ $user->status == 'active' ? 'bg-success' : 'bg-danger' }} px-3 py-2 rounded-pill fs-6">
                🔐 {{ ucfirst($user->status) }}
            </span>
        </div>
    @endif
</div>

            </div>

            <!-- 👉 Right-Aligned Links (Only if Inactive) -->
            {{--  @if($user->role == 'member' && $user->status === 'inactive')
            <div class="text-end mt-3 mt-md-0">
    <div class="mb-2">
        <a href="{{ route('payment.form', $user->id) }}"
           class="text-decoration-none text-primary fw-semibold d-inline-flex align-items-center fs-5">
            <i class="fas fa-link me-2"></i> Click here to pay your Referral
        </a>
    </div>

    <div>
        <a href="{{ route('payment.history') }}"
           class="text-decoration-none text-secondary fw-semibold d-inline-flex align-items-center fs-5">
            <i class="fas fa-history me-2"></i> View Payment History
        </a>
    </div>
     <!-- ✅ Upline Payment Link -->
        <div class="mb-2">
            <a href="{{ route('upline.payment.form') }}"
               class="text-decoration-none text-success fw-semibold d-inline-flex align-items-center fs-5">
                <i class="fas fa-level-up-alt me-2"></i> Click here to pay your Upline
            </a>
        </div>

        <!-- ✅ Upline Payment History -->
        <div>
            <a href="{{ route('payment.history') }}?type=upline"
               class="text-decoration-none text-secondary fw-semibold d-inline-flex align-items-center fs-5">
                <i class="fas fa-history me-2"></i> View Upline Payment History
            </a>
        </div>
    </div>

            @endif  --}}

            @if($user->role == 'member' && $user->status === 'inactive')
    <div class="text-end mt-3 mt-md-0">

        {{-- ✅ Referral Section --}}
        @if(!$referralPaid)
            <div class="mb-2">
                <a href="{{ route('payment.form', $user->id) }}"
                   class="text-decoration-none text-primary fw-semibold d-inline-flex align-items-center fs-5">
                    <i class="fas fa-link me-2"></i> Click here to pay your Referral
                </a>
            </div>
        @else
            <div class="mb-2">
                <a href="{{ route('payment.history') }}"
                   class="text-decoration-none text-secondary fw-semibold d-inline-flex align-items-center fs-5">
                    <i class="fas fa-history me-2"></i> View Referral Payment History
                </a>
            </div>
        @endif

        {{-- ✅ Upline Section --}}
        @if(!$uplinePaid)
            <div class="mb-2">
                <a href="{{ route('upline.payment.form') }}"
                   class="text-decoration-none text-success fw-semibold d-inline-flex align-items-center fs-5">
                    <i class="fas fa-level-up-alt me-2"></i> Click here to pay your Upline
                </a>
            </div>
        @else
            <div>
                <a href="{{ route('payment.detail.history') }}?type=upline"
                   class="text-decoration-none text-secondary fw-semibold d-inline-flex align-items-center fs-5">
                    <i class="fas fa-history me-2"></i> View Upline Payment History
                </a>
            </div>
        @endif

    </div>
@endif


        </div>
    </div>
</div>






<div class="container-fluid">

   {{-- ✅ Auth Check --}}
@auth
    {{-- ✅ Member View: Show All 4 Cards --}}
    @if (Auth::user()->role == 'member')
    <div class="row">
        {{-- 🔢 Total Pins --}}
        <div class="col-sm-6 col-lg-3">
            <div class="card border-end shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <div class="d-inline-flex align-items-center">
                                <h2 class="text-dark mb-1 font-weight-medium">{{ $noOfPins }}</h2>
                                <span class="badge bg-primary font-12 text-white font-weight-medium rounded-pill ms-2 d-lg-block d-md-none">
                                    +{{ number_format(($noOfPins * 100) / max($noOfPins + 1, 1), 2) }}%
                                </span>
                            </div>
                            <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Total Pins</h6>
                        </div>
                        <div class="ms-auto mt-md-3 mt-lg-0">
                            <span class="opacity-7 text-muted"><i data-feather="credit-card"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 💰 Total Pin Amount --}}
        <div class="col-sm-6 col-lg-3">
            <div class="card border-end shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <h2 class="text-dark mb-1 w-100 text-truncate font-weight-medium">
                                ₹{{ number_format($totalAmount, 2) }}
                            </h2>
                            <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Total Pin Amount</h6>
                        </div>
                        <div class="ms-auto mt-md-3 mt-lg-0">
                            <span class="opacity-7 text-muted"><i data-feather="dollar-sign"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ✅ Used Pins --}}
        <div class="col-sm-6 col-lg-3">
            <div class="card border-end shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <div class="d-inline-flex align-items-center">
                                <h2 class="text-dark mb-1 font-weight-medium">{{ $usedPins }}</h2>
                                <span class="badge bg-danger font-12 text-white font-weight-medium rounded-pill ms-2 d-md-none d-lg-block">
                                    -{{ number_format(($usedPins * 100) / max($noOfPins, 1), 2) }}%
                                </span>
                            </div>
                            <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Used Pins</h6>
                        </div>
                        <div class="ms-auto mt-md-3 mt-lg-0">
                            <span class="opacity-7 text-muted"><i data-feather="file-plus"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 🟢 Unused Pins --}}
        <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <h2 class="text-dark mb-1 font-weight-medium">{{ $unUsedPins }}</h2>
                            <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Un-used Pins</h6>
                        </div>
                        <div class="ms-auto mt-md-3 mt-lg-0">
                            <span class="opacity-7 text-muted"><i data-feather="globe"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>




    {{-- ✅ Admin View: Show Only 2 Cards --}}
@elseif(Auth::user()->role == 'admin')
<div class="row">

    {{-- 👥 Total Members --}}
    <div class="col-12 col-lg-6 col-sm-6 mb-4">
        <div class="card border-end shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <h2 class="text-dark mb-1 font-weight-medium">{{ $totalMembers }}</h2>
                        <h6 class="text-muted font-weight-normal mb-0 text-truncate">
                            Total Members
                            <br>
                            <small class="text-success">+{{ $newMembersThisWeek ?? 0 }} joined this week</small>
                        </h6>
                    </div>
                    <div class="ms-auto">
                        <span class="opacity-7 text-muted"><i data-feather="users"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ✅ Active Members --}}
    <div class="col-12 col-lg-6 col-sm-6 mb-4">
        <div class="card border-end shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <h2 class="text-dark mb-1 font-weight-medium">{{ $activeMembers }}</h2>
                        <h6 class="text-muted font-weight-normal mb-0 text-truncate">
                            Active Members
                            <br>
                            <small class="text-success">
                                {{ number_format(($activeMembers / max($totalMembers, 1)) * 100, 1) }}% of total
                            </small>
                        </h6>
                    </div>
                    <div class="ms-auto">
                        <span class="opacity-7 text-muted"><i data-feather="user-check"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ❌ Inactive Members --}}
    <div class="col-12 col-lg-6 col-sm-6 mb-4">
        <div class="card border-end shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <h2 class="text-dark mb-1 font-weight-medium">{{ $inactiveMembers }}</h2>
                        <h6 class="text-muted font-weight-normal mb-0 text-truncate">
                            Inactive Members
                            <br>
                            <small class="text-danger">
                                {{ number_format(($inactiveMembers / max($totalMembers, 1)) * 100, 1) }}% of total
                            </small>
                        </h6>
                    </div>
                    <div class="ms-auto">
                        <span class="opacity-7 text-muted"><i data-feather="user-x"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 📨 Member Requests --}}
    {{--  <div class="col-12 col-lg-6 col-sm-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <h2 class="text-dark mb-1 font-weight-medium">{{ $memberRequests }}</h2>
                        <h6 class="text-muted font-weight-normal mb-0 text-truncate">
                            Member Requests
                            <br>
                            <small class="text-warning">{{ $memberRequests }} pending approvals</small>
                        </h6>
                    </div>
                    <div class="ms-auto">
                        <span class="opacity-7 text-muted"><i data-feather="inbox"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>  --}}
    {{-- 📨 Member Requests --}}
<div class="col-12 col-lg-6 col-sm-6 mb-4">
    <div class="card shadow-sm h-100">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div>
                    <h2 class="text-dark mb-1 font-weight-medium">{{ $pendingRequests }}</h2>
                    <h6 class="text-muted font-weight-normal mb-0 text-truncate">
                        Member Requests
                        <br>
                        <small class="text-warning">{{ $pendingRequests }} pending approvals</small>
                    </h6>
                </div>
                <div class="ms-auto">
                    <span class="opacity-7 text-muted"><i data-feather="inbox"></i></span>
                </div>
            </div>
        </div>
    </div>
</div>


</div>
@endif


@endauth


                @if (auth()->user()->role == 'admin')
                {{-- <div class="row">
                    <div class="col-lg-4 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Total Sales</h4>
                                <div id="campaign-v2" class="mt-2" style="height:283px; width:100%;"></div>
                                <ul class="list-style-none mb-0">
                                    <li>
                                        <i class="fas fa-circle text-primary font-10 me-2"></i>
                                        <span class="text-muted">Direct Sales</span>
                                        <span class="text-dark float-end font-weight-medium">$2346</span>
                                    </li>
                                    <li class="mt-3">
                                        <i class="fas fa-circle text-danger font-10 me-2"></i>
                                        <span class="text-muted">Referral Sales</span>
                                        <span class="text-dark float-end font-weight-medium">$2108</span>
                                    </li>
                                    <li class="mt-3">
                                        <i class="fas fa-circle text-cyan font-10 me-2"></i>
                                        <span class="text-muted">Affiliate Sales</span>
                                        <span class="text-dark float-end font-weight-medium">$1204</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Net Income</h4>
                                <div class="net-income mt-4 position-relative" style="height:294px;"></div>
                                <ul class="list-inline text-center mt-5 mb-2">
                                    <li class="list-inline-item text-muted fst-italic">Sales for this month</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-4">Earning by Location</h4>
                                <div class="" style="height:180px">
                                    <div id="visitbylocate" style="height:100%"></div>
                                </div>
                                <div class="row mb-3 align-items-center mt-1 mt-5">
                                    <div class="col-4 text-end">
                                        <span class="text-muted font-14">India</span>
                                    </div>
                                    <div class="col-5">
                                        <div class="progress" style="height: 5px;">
                                            <div class="progress-bar bg-primary" role="progressbar" style="width: 100%"
                                                aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                    <div class="col-3 text-end">
                                        <span class="mb-0 font-14 text-dark font-weight-medium">28%</span>
                                    </div>
                                </div>
                                <div class="row mb-3 align-items-center">
                                    <div class="col-4 text-end">
                                        <span class="text-muted font-14">UK</span>
                                    </div>
                                    <div class="col-5">
                                        <div class="progress" style="height: 5px;">
                                            <div class="progress-bar bg-danger" role="progressbar" style="width: 74%"
                                                aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                    <div class="col-3 text-end">
                                        <span class="mb-0 font-14 text-dark font-weight-medium">21%</span>
                                    </div>
                                </div>
                                <div class="row mb-3 align-items-center">
                                    <div class="col-4 text-end">
                                        <span class="text-muted font-14">USA</span>
                                    </div>
                                    <div class="col-5">
                                        <div class="progress" style="height: 5px;">
                                            <div class="progress-bar bg-cyan" role="progressbar" style="width: 60%"
                                                aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                    <div class="col-3 text-end">
                                        <span class="mb-0 font-14 text-dark font-weight-medium">18%</span>
                                    </div>
                                </div>
                                <div class="row align-items-center">
                                    <div class="col-4 text-end">
                                        <span class="text-muted font-14">China</span>
                                    </div>
                                    <div class="col-5">
                                        <div class="progress" style="height: 5px;">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: 50%"
                                                aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                    <div class="col-3 text-end">
                                        <span class="mb-0 font-14 text-dark font-weight-medium">12%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 col-lg-8">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-start">
                                    <h4 class="card-title mb-0">Earning Statistics</h4>
                                    <div class="ms-auto">
                                        <div class="dropdown sub-dropdown">
                                            <button class="btn btn-link text-muted dropdown-toggle" type="button"
                                                id="dd1" data-bs-toggle="dropdown" aria-haspopup="true"
                                                aria-expanded="false">
                                                <i data-feather="more-vertical"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dd1">
                                                <a class="dropdown-item" href="#">Insert</a>
                                                <a class="dropdown-item" href="#">Update</a>
                                                <a class="dropdown-item" href="#">Delete</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="pl-4 mb-5">
                                    <div class="stats ct-charts position-relative" style="height: 315px;"></div>
                                </div>
                                <ul class="list-inline text-center mt-4 mb-0">
                                    <li class="list-inline-item text-muted fst-italic">Earnings for this month</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Recent Activity</h4>
                                <div class="mt-4 activity">
                                    <div class="d-flex align-items-start border-left-line pb-3">
                                        <div>
                                            <a href="javascript:void(0)" class="btn btn-info btn-circle mb-2 btn-item">
                                                <i data-feather="shopping-cart"></i>
                                            </a>
                                        </div>
                                        <div class="ms-3 mt-2">
                                            <h5 class="text-dark font-weight-medium mb-2">New Product Sold!</h5>
                                            <p class="font-14 mb-2 text-muted">John Musa just purchased <br> Cannon 5M
                                                Camera.
                                            </p>
                                            <span class="font-weight-light font-14 text-muted">10 Minutes Ago</span>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-start border-left-line pb-3">
                                        <div>
                                            <a href="javascript:void(0)"
                                                class="btn btn-danger btn-circle mb-2 btn-item">
                                                <i data-feather="message-square"></i>
                                            </a>
                                        </div>
                                        <div class="ms-3 mt-2">
                                            <h5 class="text-dark font-weight-medium mb-2">New Support Ticket</h5>
                                            <p class="font-14 mb-2 text-muted">Richardson just create support <br>
                                                ticket</p>
                                            <span class="font-weight-light font-14 text-muted">25 Minutes Ago</span>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-start border-left-line">
                                        <div>
                                            <a href="javascript:void(0)" class="btn btn-cyan btn-circle mb-2 btn-item">
                                                <i data-feather="bell"></i>
                                            </a>
                                        </div>
                                        <div class="ms-3 mt-2">
                                            <h5 class="text-dark font-weight-medium mb-2">Notification Pending Order!
                                            </h5>
                                            <p class="font-14 mb-2 text-muted">One Pending order from Ryne <br> Doe</p>
                                            <span class="font-weight-light font-14 mb-1 d-block text-muted">2 Hours
                                                Ago</span>
                                            <a href="javascript:void(0)"
                                                class="font-14 border-bottom pb-1 border-info">Load More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-4">
                                    <h4 class="card-title">Top Leaders</h4>
                                    <div class="ms-auto">
                                        <div class="dropdown sub-dropdown">
                                            <button class="btn btn-link text-muted dropdown-toggle" type="button"
                                                id="dd1" data-bs-toggle="dropdown" aria-haspopup="true"
                                                aria-expanded="false">
                                                <i data-feather="more-vertical"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dd1">
                                                <a class="dropdown-item" href="#">Insert</a>
                                                <a class="dropdown-item" href="#">Update</a>
                                                <a class="dropdown-item" href="#">Delete</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table no-wrap v-middle mb-0">
                                        <thead>
                                            <tr class="border-0">
                                                <th class="border-0 font-14 font-weight-medium text-muted">Team Lead
                                                </th>
                                                <th class="border-0 font-14 font-weight-medium text-muted px-2">Project
                                                </th>
                                                <th class="border-0 font-14 font-weight-medium text-muted">Team</th>
                                                <th class="border-0 font-14 font-weight-medium text-muted text-center">
                                                    Status
                                                </th>
                                                <th class="border-0 font-14 font-weight-medium text-muted text-center">
                                                    Weeks
                                                </th>
                                                <th class="border-0 font-14 font-weight-medium text-muted">Budget</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="border-top-0 px-2 py-4">
                                                    <div class="d-flex no-block align-items-center">
                                                        <div class="me-3"><img
                                                                src="{{ asset('asset/assets/images/users/widget-table-pic1.jpg')}}"
                                                                alt="user" class="rounded-circle" width="45"
                                                                height="45" /></div>
                                                        <div class="">
                                                            <h5 class="text-dark mb-0 font-16 font-weight-medium">Hanna
                                                                Gover</h5>
                                                            <span class="text-muted font-14">hgover@gmail.com</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="border-top-0 text-muted px-2 py-4 font-14">Elite Admin</td>
                                                <td class="border-top-0 px-2 py-4">
                                                    <div class="popover-icon">
                                                        <a class="btn btn-primary rounded-circle btn-circle font-12"
                                                            href="javascript:void(0)">DS</a>
                                                        <a class="btn btn-danger rounded-circle btn-circle font-12 popover-item"
                                                            href="javascript:void(0)">SS</a>
                                                        <a class="btn btn-cyan rounded-circle btn-circle font-12 popover-item"
                                                            href="javascript:void(0)">RP</a>
                                                        <a class="btn btn-success text-white rounded-circle btn-circle font-20"
                                                            href="javascript:void(0)">+</a>
                                                    </div>
                                                </td>
                                                <td class="border-top-0 text-center px-2 py-4"><i
                                                        class="fa fa-circle text-primary font-12"
                                                        data-bs-toggle="tooltip" data-placement="top"
                                                        title="In Testing"></i></td>
                                                <td
                                                    class="border-top-0 text-center font-weight-medium text-muted px-2 py-4">
                                                    35
                                                </td>
                                                <td class="font-weight-medium text-dark border-top-0 px-2 py-4">$96K
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="px-2 py-4">
                                                    <div class="d-flex no-block align-items-center">
                                                        <div class="me-3"><img
                                                                src="{{ asset('asset/assets/images/users/widget-table-pic2.jpg')}}"
                                                                alt="user" class="rounded-circle" width="45"
                                                                height="45" /></div>
                                                        <div class="">
                                                            <h5 class="text-dark mb-0 font-16 font-weight-medium">Daniel
                                                                Kristeen
                                                            </h5>
                                                            <span class="text-muted font-14">Kristeen@gmail.com</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-muted px-2 py-4 font-14">Real Homes WP Theme</td>
                                                <td class="px-2 py-4">
                                                    <div class="popover-icon">
                                                        <a class="btn btn-primary rounded-circle btn-circle font-12"
                                                            href="javascript:void(0)">DS</a>
                                                        <a class="btn btn-danger rounded-circle btn-circle font-12 popover-item"
                                                            href="javascript:void(0)">SS</a>
                                                        <a class="btn btn-success text-white rounded-circle btn-circle font-20"
                                                            href="javascript:void(0)">+</a>
                                                    </div>
                                                </td>
                                                <td class="text-center px-2 py-4"><i
                                                        class="fa fa-circle text-success font-12"
                                                        data-bs-toggle="tooltip" data-placement="top" title="Done"></i>
                                                </td>
                                                <td class="text-center text-muted font-weight-medium px-2 py-4">32</td>
                                                <td class="font-weight-medium text-dark px-2 py-4">$85K</td>
                                            </tr>
                                            <tr>
                                                <td class="px-2 py-4">
                                                    <div class="d-flex no-block align-items-center">
                                                        <div class="me-3"><img
                                                                src="{{ asset('asset/assets/images/users/widget-table-pic3.jpg')}}"
                                                                alt="user" class="rounded-circle" width="45"
                                                                height="45" /></div>
                                                        <div class="">
                                                            <h5 class="text-dark mb-0 font-16 font-weight-medium">Julian
                                                                Josephs
                                                            </h5>
                                                            <span class="text-muted font-14">Josephs@gmail.com</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-muted px-2 py-4 font-14">MedicalPro WP Theme</td>
                                                <td class="px-2 py-4">
                                                    <div class="popover-icon">
                                                        <a class="btn btn-primary rounded-circle btn-circle font-12"
                                                            href="javascript:void(0)">DS</a>
                                                        <a class="btn btn-danger rounded-circle btn-circle font-12 popover-item"
                                                            href="javascript:void(0)">SS</a>
                                                        <a class="btn btn-cyan rounded-circle btn-circle font-12 popover-item"
                                                            href="javascript:void(0)">RP</a>
                                                        <a class="btn btn-success text-white rounded-circle btn-circle font-20"
                                                            href="javascript:void(0)">+</a>
                                                    </div>
                                                </td>
                                                <td class="text-center px-2 py-4"><i
                                                        class="fa fa-circle text-primary font-12"
                                                        data-bs-toggle="tooltip" data-placement="top" title="Done"></i>
                                                </td>
                                                <td class="text-center text-muted font-weight-medium px-2 py-4">29</td>
                                                <td class="font-weight-medium text-dark px-2 py-4">$81K</td>
                                            </tr>
                                            <tr>
                                                <td class="border-bottom-0 px-2 py-4">
                                                    <div class="d-flex no-block align-items-center">
                                                        <div class="me-3"><img
                                                                src="{{ asset('asset/assets/images/users/widget-table-pic4.jpg')}}"
                                                                alt="user" class="rounded-circle" width="45"
                                                                height="45" /></div>
                                                        <div class="">
                                                            <h5 class="text-dark mb-0 font-16 font-weight-medium">Jan
                                                                Petrovic
                                                            </h5>
                                                            <span class="text-muted font-14">hgover@gmail.com</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="border-bottom-0 text-muted px-2 py-4 font-14">Hosting Press
                                                    HTML</td>
                                                <td class="border-bottom-0 px-2 py-4">
                                                    <div class="popover-icon">
                                                        <a class="btn btn-primary rounded-circle btn-circle font-12"
                                                            href="javascript:void(0)">DS</a>
                                                        <a class="btn btn-success text-white font-20 rounded-circle btn-circle"
                                                            href="javascript:void(0)">+</a>
                                                    </div>
                                                </td>
                                                <td class="border-bottom-0 text-center px-2 py-4"><i
                                                        class="fa fa-circle text-danger font-12"
                                                        data-bs-toggle="tooltip" data-placement="top"
                                                        title="In Progress"></i></td>
                                                <td
                                                    class="border-bottom-0 text-center text-muted font-weight-medium px-2 py-4">
                                                    23</td>
                                                <td class="border-bottom-0 font-weight-medium text-dark px-2 py-4">$80K
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
               @endif
            </div>
            <!-- ============================================================== -->
            <!-- End Container fluid  -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- footer -->
            <!-- ============================================================== -->
            <footer class="footer text-center text-muted">
                All Rights Reserved by Freedash. Designed and Developed by <a
                    href="https://adminmart.com/">Adminmart</a>.
            </footer>
            <!-- ============================================================== -->
            <!-- End footer -->
            <!-- ============================================================== -->
        </div>

<script>
    gsap.from("#main_name", {
         x: 50,            // 50px niche se aayega
        opacity: 0,
        duration: 1.2,
        ease: "power4.out",
        delay: 0.5        // agar thoda delay chahiye
    });
</script>

@endsection


