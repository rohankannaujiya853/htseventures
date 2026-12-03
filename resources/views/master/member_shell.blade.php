<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="{{ ASSET('assets/libs/jquery/dist/jquery.min.js') }}"></script>
<script src="{{ ASSET('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>

@include('master.panel_style')

@php
    $member = Auth::user();
    $memberActive = $member->status === 'active';
    $memberNotes = collect();
    if (!$memberActive) {
        $memberNotes->push([
            'text' => 'Account inactive. Submit payment to activate your ID.',
            'url' => route('payment.form'),
            'time' => 'action needed',
        ]);
    }
    if (!$member->kyc || !$member->kyc->isComplete()) {
        $memberNotes->push([
            'text' => 'KYC is still incomplete',
            'url' => route('kyc.edit'),
            'time' => 'open',
        ]);
    }
    $ownPendingPayments = \App\Models\Payment::where('member_id', $member->memberId)->where('status', 'pending')->count();
    if ($ownPendingPayments > 0) {
        $memberNotes->push([
            'text' => $ownPendingPayments . ' payment' . ($ownPendingPayments > 1 ? 's are' : ' is') . ' waiting',
            'url' => route('payment.history'),
            'time' => 'pending',
        ]);
    }
@endphp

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

            <div class="hx-group {{ request()->routeIs('fetchMemberName', 'fetchMemberName.create', 'pin.request.store', 'pin.transaction.index', 'user.pins.received') ? 'open' : '' }}">
                <button class="hx-parent" type="button" data-hx-toggle>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M6 7h12l-1 13H7L6 7Z" stroke="currentColor" stroke-width="1.8"/><path d="M9 7V5a3 3 0 0 1 6 0v2" stroke="currentColor" stroke-width="1.8"/></svg>
                    Buy Sets <i class="hx-caret"></i>
                </button>
                <div class="hx-sub">
                    <a href="{{ route('fetchMemberName') }}">Exam Set Request</a>
                    <a href="{{ route('pin.transaction.index') }}">View All Set</a>
                    <a href="{{ route('user.pins.received') }}">Received Sets</a>
                </div>
            </div>

            <div class="hx-group {{ request()->routeIs('members.referrals', 'level.bonus', 'members.level.team', 'members.level.details') ? 'open' : '' }}">
                <button class="hx-parent" type="button" data-hx-toggle>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="8" cy="8" r="2.4" stroke="currentColor" stroke-width="1.8"/><circle cx="16" cy="8" r="2.4" stroke="currentColor" stroke-width="1.8"/><path d="M3.5 18c.5-2.4 2.3-3.5 4.5-3.5s4 1.1 4.5 3.5M12 14.5c.4-1.6 1.7-2.5 3.5-2.5 2.1 0 3.8 1.1 4.4 3.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    Team Manager <i class="hx-caret"></i>
                </button>
                <div class="hx-sub">
                    <a href="{{ route('members.referrals', $member->memberId) }}">My Team</a>
                    <a href="{{ route('level.bonus') }}">Level Bonus</a>
                    <a href="{{ route('members.level.team', $member->memberId) }}">My Level Bonus</a>
                </div>
            </div>

            @if($memberActive)
                <div class="hx-group {{ request()->routeIs('student.exam.*', 'exam.online.paper', 'exam.start', 'exam.result', 'exam.result.view-paper') ? 'open' : '' }}">
                    <button class="hx-parent" type="button" data-hx-toggle>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M7 3h8l4 4v14H7V3Z" stroke="currentColor" stroke-width="1.8"/><path d="M15 3v4h4M9 12h6M9 16h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                        My Exam <i class="hx-caret"></i>
                    </button>
                    <div class="hx-sub">
                        <a href="{{ route('student.exam.new') }}">New Exam</a>
                        <a href="{{ route('student.exam.list') }}">Exam List</a>
                    </div>
                </div>
            @endif

            <div class="hx-group {{ request()->routeIs('payment.form', 'payment.store', 'payment.history', 'payment.detail', 'payment.detail.history', 'upline.payment.form') ? 'open' : '' }}">
                <button class="hx-parent" type="button" data-hx-toggle>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><rect x="3" y="6" width="18" height="12" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M3 10h18" stroke="currentColor" stroke-width="1.8"/></svg>
                    Payments <i class="hx-caret"></i>
                </button>
                <div class="hx-sub">
                    <a href="{{ route('payment.form') }}">Submit Payment</a>
                    <a href="{{ route('payment.history') }}">My Payments</a>
                    <a href="{{ route('payment.detail') }}">Received Payments</a>
                </div>
            </div>

            <a class="{{ request()->routeIs('kyc.*') ? 'is-active' : '' }}" href="{{ route('kyc.index') }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M12 3 5 6v6c0 4.2 2.8 7.4 7 9 4.2-1.6 7-4.8 7-9V6l-7-3Z" stroke="currentColor" stroke-width="1.8"/></svg>
                KYC
            </a>

            @if($memberActive)
                <a class="{{ request()->routeIs('wallet.*') ? 'is-active' : '' }}" href="{{ route('wallet.index') }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M4 7h16v12H4V7Z" stroke="currentColor" stroke-width="1.8"/><path d="M4 10h16M15 14h3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    My Wallet
                </a>

                <div class="hx-group {{ request()->routeIs('marriage.*', 'medical.*', 'sister_spot.*', 'gifts.*') ? 'open' : '' }}">
                    <button class="hx-parent" type="button" data-hx-toggle>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M12 21s-7-4.4-7-10a4 4 0 0 1 7-2 4 4 0 0 1 7 2c0 5.6-7 10-7 10Z" stroke="currentColor" stroke-width="1.8"/></svg>
                        Plan Benefits <i class="hx-caret"></i>
                    </button>
                    <div class="hx-sub">
                        <a href="{{ route('marriage.index') }}">Marriage Fund</a>
                        <a href="{{ route('medical.index') }}">Medical Fund</a>
                        <a href="{{ route('sister_spot.index') }}">Sister Spot</a>
                        <a href="{{ route('gifts.index') }}">Magic Gifts</a>
                    </div>
                </div>
            @endif

            <a class="{{ request()->routeIs('repurchase.my') ? 'is-active' : '' }}" href="{{ route('repurchase.my') }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M4 7h16l-1.2 11H5.2L4 7Z" stroke="currentColor" stroke-width="1.8"/><path d="M9 7a3 3 0 0 1 6 0" stroke="currentColor" stroke-width="1.8"/></svg>
                My Repurchases
            </a>
            <a class="{{ request()->routeIs('donations.index') ? 'is-active' : '' }}" href="{{ route('donations.index') }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M12 21V8M7 12h10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M6 4h12v4H6V4Z" stroke="currentColor" stroke-width="1.8"/></svg>
                Funds
            </a>
            <a class="{{ request()->routeIs('donations.create') ? 'is-active' : '' }}" href="{{ route('donations.create') }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M12 21s-7-4.4-7-10a4 4 0 0 1 7-2 4 4 0 0 1 7 2c0 5.6-7 10-7 10Z" stroke="currentColor" stroke-width="1.8"/></svg>
                Donate
            </a>

            <div class="hx-label">Extra</div>
            <a class="{{ request()->routeIs('change-password') ? 'is-active' : '' }}" href="{{ route('change-password') }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"/><path d="M12 3v2M12 19v2M3 12h2M19 12h2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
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
            <div class="hx-search">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.8"/><path d="m16 16 4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                <input type="search" id="hxPageSearch" placeholder="Search this page..." aria-label="Search this page">
            </div>
            <div class="hx-top-right">
                <details class="hx-drop">
                    <summary>EN <svg width="12" height="12" viewBox="0 0 24 24" fill="none"><path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></summary>
                    <div class="hx-menu"><a href="{{ url()->current() }}">EN · English</a></div>
                </details>
                <details class="hx-drop hx-bell">
                    <summary class="hx-icon-btn" aria-label="Notifications">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M6 9a6 6 0 1 1 12 0c0 5 2 6 2 6H4s2-1 2-6Z" stroke="currentColor" stroke-width="1.8"/><path d="M10 18a2 2 0 0 0 4 0" stroke="currentColor" stroke-width="1.8"/></svg>
                        @if($memberNotes->count() > 0)
                            <span class="hx-badge">{{ $memberNotes->count() }}</span>
                        @endif
                    </summary>
                    <div class="hx-menu">
                        @forelse($memberNotes as $note)
                            <a href="{{ $note['url'] }}">{{ $note['text'] }}<small>{{ $note['time'] }}</small></a>
                        @empty
                            <a href="{{ route('dashboard') }}">No pending alerts<small>Your account looks clear</small></a>
                        @endforelse
                    </div>
                </details>
                <details class="hx-drop">
                    <summary>
                        <span class="hx-avatar">{{ strtoupper(substr($member->name, 0, 1)) }}</span>
                        <span class="hx-hello">Hello, <b>{{ $member->name }}!</b></span>
                    </summary>
                    <div class="hx-menu">
                        <a href="{{ route('kyc.index') }}">KYC</a>
                        @if($memberActive)
                            <a href="{{ route('wallet.index') }}">My Wallet</a>
                        @endif
                        <a href="{{ route('change-password') }}">Change Password</a>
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
<script>
    var pageSearch = document.getElementById('hxPageSearch');
    if (pageSearch) {
        pageSearch.addEventListener('input', function () {
            var query = pageSearch.value.trim().toLowerCase();
            document.querySelectorAll('.hx-content tbody tr').forEach(function (row) {
                var cells = row.querySelectorAll('td');
                if (!cells.length) return;
                if (cells.length === 1 && cells[0].colSpan >= 2) return;
                row.style.display = !query || row.innerText.toLowerCase().indexOf(query) !== -1 ? '' : 'none';
            });
        });
    }
</script>
@stack('scripts')
