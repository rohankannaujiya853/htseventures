<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="{{ ASSET('assets/libs/jquery/dist/jquery.min.js') }}"></script>
<script src="{{ ASSET('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>

@include('master.panel_style')

<div class="hx-app">
    <div class="hx-backdrop" id="hxBackdrop"></div>
    <aside class="hx-side">
        <a class="hx-brand" href="{{ route('dashboard') }}" style="text-decoration:none">
            <span class="hx-logo">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M3 9.5 12 4l9 5.5-9 5.5L3 9.5Z" stroke="white" stroke-width="1.8"/><path d="M7 12.2V16c0 1.4 2.2 2.8 5 2.8s5-1.4 5-2.8v-3.8" stroke="white" stroke-width="1.8"/></svg>
            </span>
            <span><strong>HTSE</strong><span>Learn • Grow • Excel</span></span>
        </a>
        <nav class="hx-nav">
            <a class="{{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M4 10.5 12 4l8 6.5V20a1 1 0 0 1-1 1h-5v-6H10v6H5a1 1 0 0 1-1-1v-9.5Z" stroke="currentColor" stroke-width="1.8"/></svg>
                Dashboard
            </a>

            <div class="hx-group {{ request()->routeIs('admin.plan','admin.mlm','districts.*','marriage.admin','medical.admin','sister_spot.admin','gifts.admin','income.distribute.form') ? 'open' : '' }}">
                <button class="hx-parent" type="button" data-hx-toggle>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M4 7h16M4 12h16M4 17h10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    Components <i class="hx-caret"></i>
                </button>
                <div class="hx-sub">
                    <a href="{{ route('admin.plan') }}">Running Plan</a>
                    <a href="{{ route('admin.mlm') }}">MLM Control</a>
                    <a href="{{ route('districts.index') }}">Districts</a>
                    <a href="{{ route('marriage.admin') }}">Marriage Fund</a>
                    <a href="{{ route('medical.admin') }}">Medical Claims</a>
                    <a href="{{ route('sister_spot.admin') }}">Sister Spot</a>
                    <a href="{{ route('gifts.admin') }}">Magic Gifts</a>
                    <a href="{{ route('income.distribute.form') }}">Distribute Income</a>
                </div>
            </div>

            <div class="hx-group {{ request()->routeIs('members.*') ? 'open' : '' }}">
                <button class="hx-parent" type="button" data-hx-toggle>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="9" cy="8" r="3" stroke="currentColor" stroke-width="1.8"/><path d="M3.5 19c.6-2.8 2.8-4 5.5-4s4.9 1.2 5.5 4M17 11h4M19 9v4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    User Management <i class="hx-caret"></i>
                </button>
                <div class="hx-sub">
                    <a href="{{ route('members.view.all') }}">All Student</a>
                    <a href="{{ route('members.active') }}">Active Student</a>
                    <a href="{{ route('members.inactive') }}">Inactive Student</a>
                </div>
            </div>

            <div class="hx-group {{ request()->routeIs('admin.pin.*','pin.transaction.index','admin.payment.requests') ? 'open' : '' }}">
                <button class="hx-parent" type="button" data-hx-toggle>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M7 4h10v16l-5-3-5 3V4Z" stroke="currentColor" stroke-width="1.8"/></svg>
                    Manage Sets <i class="hx-caret"></i>
                </button>
                <div class="hx-sub">
                    <a href="{{ route('admin.pin.request.list') }}">Set Requests</a>
                    <a href="{{ route('pin.transaction.index') }}">View All Set</a>
                    <a href="{{ route('admin.payment.requests') }}">Wallet Request</a>
                </div>
            </div>

            <div class="hx-group {{ request()->routeIs('subject.*','class.*','exam-question.*','exam.result.*','exam.publish') ? 'open' : '' }}">
                <button class="hx-parent" type="button" data-hx-toggle>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M5 5h14v14H5V5Z" stroke="currentColor" stroke-width="1.8"/><path d="M8 9h8M8 13h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    Create Exam <i class="hx-caret"></i>
                </button>
                <div class="hx-sub">
                    <a href="{{ route('subject.index') }}">Subject</a>
                    <a href="{{ route('class.index') }}">Class</a>
                    <a href="{{ route('exam-question.index') }}">Exam Question</a>
                    <a href="{{ route('exam.result.class.list') }}">Exam Results List</a>
                </div>
            </div>

            <a class="{{ request()->routeIs('kyc.*') ? 'is-active' : '' }}" href="{{ route('kyc.index') }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M12 3 5 6v6c0 4.2 2.8 7.4 7 9 4.2-1.6 7-4.8 7-9V6l-7-3Z" stroke="currentColor" stroke-width="1.8"/></svg>
                All KYC
            </a>
            <a class="{{ request()->routeIs('branch.*') ? 'is-active' : '' }}" href="{{ route('branch.index') }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M4 20V8l8-4 8 4v12" stroke="currentColor" stroke-width="1.8"/><path d="M9 20v-6h6v6" stroke="currentColor" stroke-width="1.8"/></svg>
                My Branch
            </a>
            <a class="{{ request()->routeIs('donations.index') ? 'is-active' : '' }}" href="{{ route('donations.index') }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M12 21V8M7 12h10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M6 4h12v4H6V4Z" stroke="currentColor" stroke-width="1.8"/></svg>
                Funds
            </a>
            <a class="{{ request()->routeIs('donations.create') ? 'is-active' : '' }}" href="{{ route('donations.create') }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M12 21s-7-4.4-7-10a4 4 0 0 1 7-2 4 4 0 0 1 7 2c0 5.6-7 10-7 10Z" stroke="currentColor" stroke-width="1.8"/></svg>
                Donate
            </a>

            <div class="hx-group {{ request()->routeIs('repurchase.*') ? 'open' : '' }}">
                <button class="hx-parent" type="button" data-hx-toggle>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M4 7h16l-1.2 11H5.2L4 7Z" stroke="currentColor" stroke-width="1.8"/><path d="M9 7a3 3 0 0 1 6 0" stroke="currentColor" stroke-width="1.8"/></svg>
                    Repurchase System <i class="hx-caret"></i>
                </button>
                <div class="hx-sub">
                    <a href="{{ route('repurchase.index') }}">All Repurchases</a>
                    <a href="{{ route('repurchase.create') }}">Add Repurchase</a>
                    <a href="{{ route('repurchase.rates') }}">Income Rates</a>
                </div>
            </div>

            <div class="hx-label">Extra</div>
            <a class="{{ request()->routeIs('change-password') ? 'is-active' : '' }}" href="{{ route('change-password') }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"/><path d="M12 3v2M12 19v2M3 12h2M19 12h2M5.6 5.6l1.4 1.4M17 17l1.4 1.4M18.4 5.6 17 7M7 17l-1.4 1.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                Change Password
            </a>
        </nav>
        <form class="hx-logout" method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M10 7V5a2 2 0 0 1 2-2h7v18h-7a2 2 0 0 1-2-2v-2" stroke="white" stroke-width="1.8"/><path d="M4 12h10M11 8l4 4-4 4" stroke="white" stroke-width="1.8" stroke-linecap="round"/></svg>
                Logout
            </button>
        </form>
    </aside>

    <div class="hx-main">
        <header class="hx-top">
            <button class="hx-icon-btn" id="hxMenuBtn" type="button" aria-label="Toggle navigation">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            </button>
            <form class="hx-search" method="GET" action="{{ route('admin.search') }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.8"/><path d="m16 16 4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search anything... (Students, Exams, Branches)" aria-label="Search anything">
            </form>
            <div class="hx-top-right">
                <details class="hx-drop">
                    <summary>EN <svg width="12" height="12" viewBox="0 0 24 24" fill="none"><path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></summary>
                    <div class="hx-menu">
                        <a href="{{ url()->current() }}">EN · English</a>
                    </div>
                </details>
                <details class="hx-drop hx-bell">
                    <summary class="hx-icon-btn" aria-label="Notifications">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M6 9a6 6 0 1 1 12 0c0 5 2 6 2 6H4s2-1 2-6Z" stroke="currentColor" stroke-width="1.8"/><path d="M10 18a2 2 0 0 0 4 0" stroke="currentColor" stroke-width="1.8"/></svg>
                        @if(($adminNotificationCount ?? 0) > 0)
                            <span class="hx-badge">{{ $adminNotificationCount }}</span>
                        @endif
                    </summary>
                    <div class="hx-menu">
                        @forelse($adminNotifications ?? [] as $note)
                            <a href="{{ $note['url'] }}">{{ $note['text'] }}<small>{{ $note['time'] }}</small></a>
                        @empty
                            <a href="{{ route('kyc.index') }}">No pending alerts<small>KYC, sets and wallet are clear</small></a>
                        @endforelse
                    </div>
                </details>
                <details class="hx-drop">
                    <summary>
                        <span class="hx-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                        <span class="hx-hello">Hello, <b>{{ Auth::user()->name }}!</b></span>
                    </summary>
                    <div class="hx-menu">
                        <a href="{{ route('change-password') }}">Change Password</a>
                        <a href="{{ route('admin.plan') }}">Running Plan</a>
                        <a href="{{ route('admin.mlm') }}">MLM Control</a>
                        <a href="{{ route('districts.index') }}">Districts</a>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" style="width:100%;text-align:left;background:none;border:0;padding:10px 12px;font-weight:600;color:#ff3b30">Logout</button></form>
                    </div>
                </details>
            </div>
        </header>
        <div class="hx-content">
            @yield('content')
        </div>
    </div>
</div>
@include('master.panel_script')
@stack('scripts')
