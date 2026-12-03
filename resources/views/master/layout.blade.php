<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <!-- Favicon icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ ASSET('assets/images/favicon.png') }}">
    <title>HTSE Ventures Private Limited -</title>
    <!-- Custom CSS -->
    <link href="{{ ASSET('assets/extra-libs/c3/c3.min.css') }}" rel="stylesheet">
    <link href="{{ ASSET('assets/libs/chartist/dist/chartist.min.css') }}" rel="stylesheet">
    <link href="{{ ASSET('assets/extra-libs/jvector/jquery-jvectormap-2.0.2.css') }}" rel="stylesheet" />
    <!-- Custom CSS -->
    <link href="{{ ASSET('dist/css/style.min.css') }}" rel="stylesheet">
    {{--  animation  --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('css/mobile-responsive.css') }}">
    @stack('styles')


</head>


<style>
    .bg-image {
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: scroll;
        min-height: 100vh;
        padding: 16px;
    }

    @media (max-width: 768px) {
        .bg-image {
            padding: 10px;
        }
    }
</style>


<body class="{{ Auth::check() ? 'htse-admin' : '' }}">
@if(Auth::check() && Auth::user()->role === 'admin')
    @include('master.admin_shell')
@elseif(Auth::check())
    @include('master.member_shell')
@else

    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>


    <div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6"
        data-sidebartype="full"data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">


        <header class="topbar sm-d-none" data-navbarbg="skin6">
            <nav class="navbar top-navbar navbar-expand-lg">
                <div class="navbar-header" data-logobg="skin6">
                    <!-- This is for the sidebar toggle which is visible on mobile only -->
                    <a class="nav-toggler waves-effect waves-light d-block d-lg-none" href="javascript:void(0)"><i
                            class="ti-menu ti-close"></i></a>
                    <!-- ============================================================== -->
                    <!-- Logo -->
                    <!-- ============================================================== -->
                    <div class="navbar-brand">
                        <!-- Logo icon -->
                        <a href="{{ route('dashboard') }}">
                            {{--  <img src="{{ASSET('assets/images/freedashDark.svg')}}" alt="!!!" class="img-fluid">  --}}
                            <h2 style="font-weight:800">HTSE</h2>
                        </a>
                    </div>
                    <!-- ============================================================== -->
                    <!-- End Logo -->
                    <!-- ============================================================== -->
                    <!-- ============================================================== -->
                    <!-- Toggle which is visible on mobile only -->
                    <!-- ============================================================== -->
                    <a class="topbartoggler d-block d-lg-none waves-effect waves-light" href="javascript:void(0)"
                        data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><i
                            class="ti-more"></i></a>
                </div>
                <!-- ============================================================== -->
                <!-- End Logo -->
                <!-- ============================================================== -->
                <div class="navbar-collapse collapse" id="navbarSupportedContent">
                    <!-- ============================================================== -->
                    <!-- toggle and nav items -->
                    <!-- ============================================================== -->
                    <ul class="navbar-nav float-left me-auto ms-3 ps-1">
                        <!-- Notification -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle pl-md-3 position-relative" href="javascript:void(0)"
                                id="bell" role="button" data-bs-toggle="dropdown" aria-haspopup="true"
                                aria-expanded="false">
                                <span><i data-feather="bell" class="svg-icon"></i></span>
                                <span class="badge text-bg-primary notify-no rounded-circle">5</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-left mailbox animated bounceInDown">
                                <ul class="list-style-none">
                                    <li>
                                        <div class="message-center notifications position-relative">
                                            <!-- Message -->
                                            <a href="javascript:void(0)"
                                                class="message-item d-flex align-items-center border-bottom px-3 py-2">
                                                <div class="btn btn-danger rounded-circle btn-circle"><i
                                                        data-feather="airplay" class="text-white"></i></div>
                                                <div class="w-75 d-inline-block v-middle ps-2">
                                                    <h6 class="message-title mb-0 mt-1">Luanch Admin</h6>
                                                    <span class="font-12 text-nowrap d-block text-muted">Just see
                                                        the my new
                                                        admin!</span>
                                                    <span class="font-12 text-nowrap d-block text-muted">9:30 AM</span>
                                                </div>
                                            </a>
                                            <!-- Message -->
                                            <a href="javascript:void(0)"
                                                class="message-item d-flex align-items-center border-bottom px-3 py-2">
                                                <span class="btn btn-success text-white rounded-circle btn-circle"><i
                                                        data-feather="calendar" class="text-white"></i></span>
                                                <div class="w-75 d-inline-block v-middle ps-2">
                                                    <h6 class="message-title mb-0 mt-1">Event today</h6>
                                                    <span
                                                        class="font-12 text-nowrap d-block text-muted text-truncate">Just
                                                        a reminder that you have event</span>
                                                    <span class="font-12 text-nowrap d-block text-muted">9:10 AM</span>
                                                </div>
                                            </a>
                                            <!-- Message -->
                                            <a href="javascript:void(0)"
                                                class="message-item d-flex align-items-center border-bottom px-3 py-2">
                                                <span class="btn btn-info rounded-circle btn-circle"><i
                                                        data-feather="settings" class="text-white"></i></span>
                                                <div class="w-75 d-inline-block v-middle ps-2">
                                                    <h6 class="message-title mb-0 mt-1">Settings</h6>
                                                    <span
                                                        class="font-12 text-nowrap d-block text-muted text-truncate">You
                                                        can customize this template
                                                        as you want</span>
                                                    <span class="font-12 text-nowrap d-block text-muted">9:08 AM</span>
                                                </div>
                                            </a>
                                            <!-- Message -->
                                            <a href="javascript:void(0)"
                                                class="message-item d-flex align-items-center border-bottom px-3 py-2">
                                                <span class="btn btn-primary rounded-circle btn-circle"><i
                                                        data-feather="box" class="text-white"></i></span>
                                                <div class="w-75 d-inline-block v-middle ps-2">
                                                    <h6 class="message-title mb-0 mt-1">Pavan kumar</h6> <span
                                                        class="font-12 text-nowrap d-block text-muted">Just
                                                        see the my admin!</span>
                                                    <span class="font-12 text-nowrap d-block text-muted">9:02 AM</span>
                                                </div>
                                            </a>
                                        </div>
                                    </li>
                                    <li>
                                        <a class="nav-link pt-3 text-center text-dark" href="javascript:void(0);">
                                            <strong>Check all notifications</strong>
                                            <i class="fa fa-angle-right"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <!-- End Notification -->
                        <!-- ============================================================== -->
                        <!-- create new -->
                        <!-- ============================================================== -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i data-feather="settings" class="svg-icon"></i>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="#">Action</a>
                                <a class="dropdown-item" href="#">Another action</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#">Something else here</a>
                            </div>
                        </li>
                        <li class="nav-item d-none d-md-block">
                            <a class="nav-link" href="javascript:void(0)">
                                <div class="customize-input">
                                    <select
                                        class="custom-select form-control bg-white custom-radius custom-shadow border-0">
                                        <option selected>EN</option>
                                        <option value="1">AB</option>
                                        <option value="2">AK</option>
                                        <option value="3">BE</option>
                                    </select>
                                </div>
                            </a>
                        </li>
                    </ul>
                    <!-- ============================================================== -->
                    <!-- Right side toggle and nav items -->
                    <!-- ============================================================== -->
                    <ul class="navbar-nav float-end">
                        <!-- ============================================================== -->
                        <!-- Search -->
                        <!-- ============================================================== -->
                        <li class="nav-item d-none d-md-block">
                            <a class="nav-link" href="javascript:void(0)">
                                <form>
                                    <div class="customize-input">
                                        <input class="form-control custom-shadow custom-radius border-0 bg-white"
                                            type="search" placeholder="Search" aria-label="Search">
                                        <i class="form-control-icon" data-feather="search"></i>
                                    </div>
                                </form>
                            </a>
                        </li>
                        <!-- ============================================================== -->
                        <!-- User profile and search -->
                        <!-- ============================================================== -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="javascript:void(0)" data-bs-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false">
                                <img src="{{ ASSET('assets/images/users/profile-pic.jpg') }}" alt="user"
                                    class="rounded-circle" width="40">
                                <!-- In your master/layout.blade.php around line 434 -->
                                <span class="ms-2 d-none d-lg-inline-block"><span>Hello,</span>
                                    <span style="color: #FF4F70">{{ Auth::user()->name }}</span>!
                                    <i data-feather="chevron-down" class="svg-icon"></i>
                                </span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end dropdown-menu-right user-dd animated flipInY">
                                <a class="dropdown-item" href="javascript:void(0)"><i data-feather="user"
                                        class="svg-icon me-2 ms-1"></i>
                                    My Profile</a>
                                <a class="dropdown-item" href="javascript:void(0)"><i data-feather="credit-card"
                                        class="svg-icon me-2 ms-1"></i>
                                    My Balance</a>
                                <a class="dropdown-item" href="javascript:void(0)"><i data-feather="mail"
                                        class="svg-icon me-2 ms-1"></i>
                                    Inbox</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="javascript:void(0)"><i data-feather="settings"
                                        class="svg-icon me-2 ms-1"></i>
                                    Account Setting</a>
                                <div class="dropdown-divider"></div>
                                <!-- 🔒 Hidden Logout Form -->
                                <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                    style="display: none;">
                                    @csrf
                                </form>

                                <!-- 👤 Logout Menu Item -->
                                <a class="dropdown-item" href="#"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i data-feather="power" class="svg-icon me-2 ms-1"></i>
                                    Logout
                                </a>

                                <div class="dropdown-divider"></div>
                                <div class="pl-4 p-3"><a href="javascript:void(0)" class="btn btn-sm btn-info">View
                                        Profile</a></div>
                            </div>
                        </li>
                        <!-- ============================================================== -->
                        <!-- User profile and search -->
                        <!-- ============================================================== -->
                    </ul>
                </div>
            </nav>
        </header>


        <aside class="left-sidebar" data-sidebarbg="skin6">
            <div class="scroll-sidebar" data-sidebarbg="skin6">
                <nav class="sidebar-nav">
                    <ul id="sidebarnav">
                        {{-- 🔹 Dashboard --}}
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="{{ route('dashboard') }}" aria-expanded="false">
                                <i data-feather="home" class="feather-icon"></i>
                                <span class="hide-menu">Dashboard</span>
                            </a>
                        </li>
                        <li class="list-divider"></li>
                        <li class="nav-small-cap"><span class="hide-menu">Components</span></li>
                        {{-- 🔹 User Management (Only for Admin) --}}
                        @if (auth()->user()->role == 'admin' || auth()->user()->is_admin == 1)
                            <li class="sidebar-item">
                                <a class="sidebar-link has-arrow" href="javascript:void(0)" aria-expanded="false">
                                    <i data-feather="user" class="feather-icon"></i>
                                    <span class="hide-menu">User Management</span>
                                </a>
                                <ul aria-expanded="false" class="collapse first-level base-level-line">
                                    <li class="sidebar-item">
                                        <a href="{{ route('members.view.all') }}" class="sidebar-link">
                                            <span class="hide-menu"> All Student</span>
                                        </a>
                                    </li>
                                    <li class="sidebar-item">
                                        <a href="{{ route('members.active') }}" class="sidebar-link">
                                            <span class="hide-menu"> Active Student</span>
                                        </a>
                                    </li>
                                    <li class="sidebar-item">
                                        <a href="{{ route('members.inactive') }}" class="sidebar-link">
                                            <span class="hide-menu">Inactive Student</span>
                                        </a>
                                    </li>
                                    {{--  <li class="sidebar-item">
                                                <a href="form-checkbox-radio.html" class="sidebar-link">
                                                    <span class="hide-menu">Block User History</span>
                                                </a>
                                            </li>  --}}
                                </ul>
                            </li>
                        @endif

                        {{-- 🔹 E-Pin Management --}}
                        @php
                            $user = Auth::user();
                        @endphp
                        <li class="sidebar-item">
                            <a class="sidebar-link has-arrow" href="javascript:void(0)" aria-expanded="false">
                                @if($user->role == 'admin')
                                <i data-feather="file-text" class="feather-icon"></i> 
                                <span class="hide-menu">Manage Sets</span>
                                @else
                                <i data-feather="shopping-bag" class="feather-icon"></i>
                                <span class="hide-menu">Buy Sets</span>
                                @endif
                            </a>
                            <ul aria-expanded="false" class="collapse first-level base-level-line">
                                @if ($user->role === 'member')
                                    <li class="sidebar-item">
                                        <a href="{{ route('fetchMemberName') }}" class="sidebar-link">
                                            <span class="hide-menu"> Exam Set Request</span>
                                        </a>
                                    </li>
                                @endif

                                @if ($user->role === 'admin')
                                    <li class="sidebar-item">
                                        <a href="{{ route('admin.pin.request.list') }}" class="sidebar-link">
                                            <span class="hide-menu">Set Requests</span>
                                        </a>
                                    </li>
                                @endif

                                <li class="sidebar-item">
                                    <a href="{{ route('pin.transaction.index') }}" class="sidebar-link">
                                        <span class="hide-menu">View All Set</span>
                                    </a>
                                </li>
                                {{-- 🔸 Payment Details Update --}}
                                @if ($user->role === 'admin')
                                    <li class="sidebar-item">
                                        <a href="{{ route('admin.payment.requests') }}" class="sidebar-link">
                                            <span class="hide-menu">Wallet Request </span>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </li>

                        {{--  Exam (only for all Students) --}}
                        @php
                            $user = Auth::user();
                        @endphp

                        @if ($user && $user->role == 'admin')
                            <li class="sidebar-item">
                                <a class="sidebar-link has-arrow" href="javascript:void(0)" aria-expanded="false">
                                    <i data-feather="book" class="feather-icon"></i> {{-- Replaced icon --}}
                                    <span class="hide-menu">Create Exam</span>
                                </a>
                                <ul aria-expanded="false" class="collapse first-level base-level-line">
                                    <li class="sidebar-item">
                                        <a href="{{ route('subject.index', $user->memberId) }}" class="sidebar-link">
                                            <span class="hide-menu">Subject</span>
                                        </a>
                                    </li>
                                    <li class="sidebar-item">
                                        <a href="{{ route('class.index', $user->memberId) }}" class="sidebar-link">
                                            <span class="hide-menu">Class</span>
                                        </a>
                                    </li>
                                    <li class="sidebar-item">
                                        <a href="{{ route('exam-question.index', $user->memberId) }}"
                                            class="sidebar-link">
                                            <span class="hide-menu">Exam Question</span>
                                        </a>
                                    </li>
                                    <li class="sidebar-item">
                                        <a class="sidebar-link" href="{{ route('exam.result.class.list') }}">
                                            <span class="hide-menu">Exam Results List</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @endif

                        @if ($user && $user->role == 'member')
                            {{-- 🔹 Team Manager --}}
                            <li class="sidebar-item">
                                <a class="sidebar-link has-arrow" href="javascript:void(0)" aria-expanded="false">
                                    <i data-feather="grid" class="feather-icon"></i>
                                    <span class="hide-menu">Team Manager</span>
                                </a>
                                <ul aria-expanded="false" class="collapse first-level base-level-line">
                                    <li class="sidebar-item">
                                        <a href="{{ route('members.referrals', Auth::user()->memberId) }}"
                                            class="sidebar-link">
                                            <span class="hide-menu">My Team</span>
                                        </a>
                                    </li>
                                    <li class="sidebar-item">
                                        <a href="{{ route('level.bonus', Auth::user()->memberId) }}"
                                            class="sidebar-link">
                                            <span class="hide-menu">Level Bonus</span>
                                        </a>
                                    </li>
                                    <li class="sidebar-item">
                                        <a href="{{ route('members.level.team', Auth::user()->memberId) }}"
                                            class="sidebar-link">
                                            <span class="hide-menu">My Level Bonus</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @endif


                        {{-- 🔹My ExamList --}}

                        @php
                            $user = Auth::user();
                        @endphp

                        {{-- Student Exam Menu --}}
                        @if ($user && $user->status == 'active' && $user->role == 'member')
                            <li class="sidebar-item">
                                <a class="sidebar-link has-arrow" href="javascript:void(0)" aria-expanded="false">
                                    <i data-feather="file-text" class="feather-icon"></i>
                                    <span class="hide-menu">My Exam</span>
                                </a>
                                <ul aria-expanded="false" class="collapse first-level base-level-line">
                                    <li class="sidebar-item">
                                        <a href="{{ route('student.exam.new') }}" class="sidebar-link">
                                            <span class="hide-menu">New Exam</span>
                                        </a>
                                    </li>
                                    <li class="sidebar-item">
                                        <a href="{{ route('student.exam.list') }}" class="sidebar-link">
                                            <span class="hide-menu">Exam List</span>
                                        </a>
                                    </li>
                                    {{--  <li class="sidebar-item">
                                            <a href="{{ route('student.exam.result') }}" class="sidebar-link">
                                                <span class="hide-menu">Exam Result</span>
                                            </a>
                                        </li>  --}}
                                </ul>
                            </li>
                        @endif


                        {{-- 🔹 KYC - For Members --}}
                        @if ($user->role === 'member')
                            <li class="sidebar-item">
                                <a class="sidebar-link has-arrow" href="javascript:void(0)" aria-expanded="false">
                                    <i data-feather="credit-card" class="feather-icon"></i>
                                    <span class="hide-menu">Payments</span>
                                </a>
                                <ul aria-expanded="false" class="collapse first-level base-level-line">
                                    <li class="sidebar-item">
                                        <a href="{{ route('payment.form') }}" class="sidebar-link">
                                            <span class="hide-menu">Submit Payment</span>
                                        </a>
                                    </li>
                                    <li class="sidebar-item">
                                        <a href="{{ route('payment.history') }}" class="sidebar-link">
                                            <span class="hide-menu">My Payments</span>
                                        </a>
                                    </li>
                                    <li class="sidebar-item">
                                        <a href="{{ route('payment.detail') }}" class="sidebar-link">
                                            <span class="hide-menu">Received Payments</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="sidebar-item">
                                <a class="sidebar-link" href="{{ route('kyc.index') }}" aria-expanded="false">
                                    <i data-feather="shield" class="feather-icon"></i>
                                    <span class="hide-menu">KYC</span>
                                </a>
                            </li>
                            @if ($user->status === 'active')
                                <li class="sidebar-item">
                                    <a class="sidebar-link" href="{{ route('wallet.index') }}" aria-expanded="false">
                                        <i data-feather="credit-card" class="feather-icon"></i>
                                        <span class="hide-menu">My Wallet</span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a class="sidebar-link has-arrow" href="javascript:void(0)" aria-expanded="false">
                                        <i data-feather="gift" class="feather-icon"></i>
                                        <span class="hide-menu">Plan Benefits</span>
                                    </a>
                                    <ul aria-expanded="false" class="collapse first-level base-level-line">
                                        <li class="sidebar-item"><a href="{{ route('marriage.index') }}" class="sidebar-link"><span class="hide-menu">Marriage Fund</span></a></li>
                                        <li class="sidebar-item"><a href="{{ route('medical.index') }}" class="sidebar-link"><span class="hide-menu">Medical Fund</span></a></li>
                                        <li class="sidebar-item"><a href="{{ route('sister_spot.index') }}" class="sidebar-link"><span class="hide-menu">Sister Spot</span></a></li>
                                        <li class="sidebar-item"><a href="{{ route('gifts.index') }}" class="sidebar-link"><span class="hide-menu">Magic Gifts</span></a></li>
                                    </ul>
                                </li>
                            @endif
                        @endif

                        {{-- 🔹Branch - For Members --}}
                        @if ($user->role === 'admin')
                            <li class="sidebar-item">
                                <a class="sidebar-link" href="{{ route('kyc.index') }}" aria-expanded="false">
                                    <i data-feather="file-text" class="feather-icon"></i>
                                    <span class="hide-menu">All KYC</span>
                                </a>
                            </li>
                            <li class="sidebar-item">
                                <a class="sidebar-link" href="{{ route('admin.plan') }}" aria-expanded="false">
                                    <i data-feather="book-open" class="feather-icon"></i>
                                    <span class="hide-menu">Running Plan</span>
                                </a>
                            </li>
                            <li class="sidebar-item">
                                <a class="sidebar-link" href="{{ route('admin.mlm') }}" aria-expanded="false">
                                    <i data-feather="sliders" class="feather-icon"></i>
                                    <span class="hide-menu">MLM Control</span>
                                </a>
                            </li>
                            <li class="sidebar-item">
                                <a class="sidebar-link" href="{{ route('districts.index') }}" aria-expanded="false">
                                    <i data-feather="map-pin" class="feather-icon"></i>
                                    <span class="hide-menu">Districts</span>
                                </a>
                            </li>
                            <li class="sidebar-item">
                                <a class="sidebar-link" href="{{ route('branch.index') }}" aria-expanded="false">
                                    <i data-feather="shield" class="feather-icon"></i>
                                    <span class="hide-menu">My Branch</span></span>
                                </a>
                            </li>
                            <li class="sidebar-item">
                                <a class="sidebar-link has-arrow" href="javascript:void(0)" aria-expanded="false">
                                    <i data-feather="heart" class="feather-icon"></i>
                                    <span class="hide-menu">Plan Funds (Admin)</span>
                                </a>
                                <ul aria-expanded="false" class="collapse first-level base-level-line">
                                    <li class="sidebar-item"><a href="{{ route('marriage.admin') }}" class="sidebar-link"><span class="hide-menu">Marriage Fund</span></a></li>
                                    <li class="sidebar-item"><a href="{{ route('medical.admin') }}" class="sidebar-link"><span class="hide-menu">Medical Claims</span></a></li>
                                    <li class="sidebar-item"><a href="{{ route('sister_spot.admin') }}" class="sidebar-link"><span class="hide-menu">Sister Spot</span></a></li>
                                    <li class="sidebar-item"><a href="{{ route('gifts.admin') }}" class="sidebar-link"><span class="hide-menu">Magic Gifts</span></a></li>
                                    <li class="sidebar-item"><a href="{{ route('income.distribute.form') }}" class="sidebar-link"><span class="hide-menu">Distribute Income</span></a></li>
                                </ul>
                            </li>
                            <li class="sidebar-item">
                                <a class="sidebar-link has-arrow" href="javascript:void(0)" aria-expanded="false">
                                    <i data-feather="shopping-cart" class="feather-icon"></i>
                                    <span class="hide-menu">Repurchase System</span>
                                </a>
                                <ul aria-expanded="false" class="collapse first-level base-level-line">
                                    <li class="sidebar-item">
                                        <a href="{{ route('repurchase.index') }}" class="sidebar-link">
                                            <span class="hide-menu">All Repurchases</span>
                                        </a>
                                    </li>
                                    <li class="sidebar-item">
                                        <a href="{{ route('repurchase.create') }}" class="sidebar-link">
                                            <span class="hide-menu">Add Repurchase</span>
                                        </a>
                                    </li>
                                    <li class="sidebar-item">
                                        <a href="{{ route('repurchase.rates') }}" class="sidebar-link">
                                            <span class="hide-menu">Income Rates</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @endif

                        @if ($user->role === 'member')
                            <li class="sidebar-item">
                                <a class="sidebar-link" href="{{ route('repurchase.my') }}" aria-expanded="false">
                                    <i data-feather="shopping-bag" class="feather-icon"></i>
                                    <span class="hide-menu">My Repurchases</span>
                                </a>
                            </li>
                        @endif

                        <li class="list-divider"></li>
                        <li class="nav-small-cap"><span class="hide-menu">Extra</span></li>

                        {{-- 🔹 Change Password --}}
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="{{ route('change-password') }}" aria-expanded="false">
                                <i data-feather="key" class="feather-icon me-2"></i>
                                <span class="hide-menu">Change Password</span>
                            </a>
                        </li>

                        {{-- 🔹 Logout --}}
                        <li class="sidebar-item">
                            <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                style="display: none;">
                                @csrf
                            </form>
                            <a class="sidebar-link" href="#"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                aria-expanded="false">
                                <i data-feather="log-out" class="feather-icon"></i>
                                <span class="hide-menu">Logout</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>


        <div class="page-wrapper  bg-image"
            style="background-image: url({{ ASSET('assets/images/background/3433814.jpg') }});">
            @yield('content')
        </div>

    </div>

    <script src="{{ ASSET('assets/libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ ASSET('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <!-- apps -->
    <!-- apps -->
    <script src="{{ ASSET('dist/js/app-style-switcher.js') }}"></script>
    <script src="{{ ASSET('dist/js/feather.min.js') }}"></script>
    <script src="{{ ASSET('assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js') }}"></script>
    <script src="{{ ASSET('dist/js/sidebarmenu.js') }}"></script>
    <!--Custom JavaScript -->
    <script src="{{ ASSET('dist/js/custom.min.js') }}"></script>
    <!--This page JavaScript -->
    <script src="{{ ASSET('assets/extra-libs/c3/d3.min.js') }}"></script>
    <script src="{{ ASSET('assets/extra-libs/c3/c3.min.js') }}"></script>
    <script src="{{ ASSET('assets/libs/chartist/dist/chartist.min.js') }}"></script>
    <script src="{{ ASSET('assets/libs/chartist-plugin-tooltips/dist/chartist-plugin-tooltip.min.js') }}"></script>
    <script src="{{ ASSET('assets/extra-libs/jvector/jquery-jvectormap-2.0.2.min.js') }}"></script>
    <script src="{{ ASSET('assets/extra-libs/jvector/jquery-jvectormap-world-mill-en.js') }}"></script>
    <script src="{{ ASSET('dist/js/pages/dashboards/dashboard1.min.js') }}"></script>
    <script>
        // Wrap any bare tables so they scroll on mobile
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('table').forEach(function (table) {
                if (!table.closest('.table-responsive')) {
                    var wrap = document.createElement('div');
                    wrap.className = 'table-responsive';
                    table.parentNode.insertBefore(wrap, table);
                    wrap.appendChild(table);
                }
            });
        });
    </script>
    @stack('scripts')
@endif
<div class="modal fade" id="recordDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="recordDetailTitle" style="color:#111">Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="recordDetailBody"></div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('click', function (event) {
        var button = event.target.closest('.js-view-detail');
        if (!button || typeof bootstrap === 'undefined') return;
        var fields = {};
        try { fields = JSON.parse(button.getAttribute('data-fields') || '{}'); } catch (e) { fields = {}; }
        document.getElementById('recordDetailTitle').textContent = button.getAttribute('data-title') || 'Details';
        var body = document.getElementById('recordDetailBody');
        body.replaceChildren();
        var row = document.createElement('div');
        row.className = 'row g-3';
        Object.keys(fields).forEach(function (label) {
            var col = document.createElement('div');
            col.className = 'col-md-6';
            var name = document.createElement('div');
            name.textContent = label;
            name.style.cssText = 'color:#111;font-weight:700';
            var value = document.createElement('div');
            value.textContent = fields[label];
            value.style.cssText = 'color:#111;word-break:break-word';
            col.appendChild(name);
            col.appendChild(value);
            row.appendChild(col);
        });
        body.appendChild(row);
        var file = button.getAttribute('data-link');
        if (file) {
            var link = document.createElement('a');
            link.href = file;
            link.target = '_blank';
            link.className = 'btn btn-sm btn-dark mt-3';
            link.textContent = button.getAttribute('data-link-label') || 'Open file';
            body.appendChild(link);
        }
        bootstrap.Modal.getOrCreateInstance(document.getElementById('recordDetailModal')).show();
    });
</script>
</body>

</html>
