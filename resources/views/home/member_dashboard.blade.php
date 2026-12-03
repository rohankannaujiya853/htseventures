@php
    $active = $user->status === 'active';
    $walletBalance = optional($user->wallet)->balance ?? 0;
    $donated = \App\Models\Donation::where('user_id', $user->id)->sum('amount');
    $sets = [
        ['name' => 'Mathematics Set', 'price' => 199, 'marks' => 100, 'questions' => 50, 'time' => '60 min', 'class' => 'c1'],
        ['name' => 'Science Set', 'price' => 249, 'marks' => 120, 'questions' => 60, 'time' => '75 min', 'class' => 'c2'],
        ['name' => 'English Set', 'price' => 179, 'marks' => 80, 'questions' => 40, 'time' => '50 min', 'class' => 'c3'],
        ['name' => 'GK Set', 'price' => 149, 'marks' => 70, 'questions' => 35, 'time' => '45 min', 'class' => 'c4'],
    ];
@endphp
<style>
    .hx-dash { display: flex; flex-direction: column; gap: 18px; }
    .hx-head { display: flex; justify-content: space-between; gap: 16px; align-items: flex-start; flex-wrap: wrap; }
    .hx-title { display: flex; gap: 12px; align-items: flex-start; }
    .hx-title i { width: 4px; height: 28px; border-radius: 4px; background: #2f6bff; display: block; margin-top: 4px; }
    .hx-title h1 { font-size: 28px; margin: 0; font-weight: 800; color: #111; }
    .hx-title p { margin: 4px 0 0; color: #111; }
    .hx-head-actions { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
    .hx-date, .hx-download { border-radius: 12px; padding: 10px 14px; font-weight: 700; text-decoration: none; }
    .hx-date { background: linear-gradient(135deg, #fff7ed, #ffedd5); color: #111; border: 1px solid #fdba74; }
    .hx-download { background: linear-gradient(135deg, #2563eb, #7c3aed); color: #fff; border: 0; cursor: pointer; }
    .hx-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
    .hx-stat { border-radius: 18px; padding: 16px; text-decoration: none; color: #111; display: flex; gap: 12px; align-items: center; border: 1px solid transparent; box-shadow: 0 10px 24px rgba(20,40,80,.08); }
    .hx-stat:hover { transform: translateY(-3px); }
    .hx-stat.c1 { background: linear-gradient(145deg, #dbeafe, #fff); border-color: #93c5fd; }
    .hx-stat.c2 { background: linear-gradient(145deg, #dcfce7, #fff); border-color: #86efac; }
    .hx-stat.c3 { background: linear-gradient(145deg, #ffedd5, #fff); border-color: #fdba74; }
    .hx-stat.c4 { background: linear-gradient(145deg, #ede9fe, #fff); border-color: #c4b5fd; }
    .hx-stat b { font-size: 26px; display: block; line-height: 1.1; color: #111; }
    .hx-stat span, .hx-stat em { color: #111; font-style: normal; }
    .hx-stat span { font-size: 13px; font-weight: 700; }
    .hx-stat em { font-size: 12px; font-weight: 700; }
    .hx-bubble { width: 48px; height: 48px; border-radius: 16px; display: grid; place-items: center; flex: none; color: #fff; }
    .hx-card { background: #fff; border-radius: 18px; box-shadow: 0 10px 24px rgba(20,40,80,.06); padding: 16px 18px; }
    .hx-card h3 { margin: 0; font-size: 16px; font-weight: 800; color: #111; }
    .hx-card-head { display: flex; justify-content: space-between; align-items: center; gap: 10px; margin: -16px -18px 14px; padding: 14px 18px; border-radius: 18px 18px 0 0; color: #fff; }
    .hx-card-head h3 { color: #fff; }
    .hx-sets .hx-card-head { background: linear-gradient(90deg, #1d4ed8, #7c3aed); }
    .hx-branch .hx-card-head { background: linear-gradient(90deg, #0f766e, #2563eb); }
    .hx-army .hx-card-head { background: linear-gradient(90deg, #157a3a, #0f5c2b); }
    .hx-actions { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
    .hx-actions a { border-radius: 14px; min-height: 74px; text-decoration: none; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; font-size: 12px; font-weight: 800; text-align: center; color: #fff; }
    .hx-actions a:nth-child(1) { background: linear-gradient(160deg, #3b82f6, #1d4ed8); }
    .hx-actions a:nth-child(2) { background: linear-gradient(160deg, #1f9d4a, #0f5c2b); }
    .hx-actions a:nth-child(3) { background: linear-gradient(160deg, #f59e0b, #ea580c); }
    .hx-actions a:nth-child(4) { background: linear-gradient(160deg, #a855f7, #6d28d9); }
    .hx-actions a:nth-child(5) { background: linear-gradient(160deg, #14b8a6, #0f766e); }
    .hx-actions a:nth-child(6) { background: linear-gradient(160deg, #f43f5e, #be123c); }
    .hx-actions a:hover { filter: brightness(1.08); transform: translateY(-2px); }
    .hx-set-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
    .hx-set { border-radius: 18px; padding: 16px; color: #111; border: 1px solid transparent; box-shadow: 0 10px 24px rgba(20,40,80,.08); display: flex; flex-direction: column; gap: 8px; min-height: 230px; }
    .hx-set h3 { margin: 0; font-size: 18px; color: #111; }
    .hx-set p { margin: 0; color: #111; font-weight: 600; }
    .hx-set a { margin-top: auto; border-radius: 12px; padding: 10px 12px; text-align: center; text-decoration: none; font-weight: 800; color: #fff; background: #1d4ed8; }
    .hx-set.c2 a { background: #157a3a; }
    .hx-set.c3 a { background: #ea580c; }
    .hx-set.c4 a { background: #6d28d9; }
    .hx-split { display: grid; grid-template-columns: 1.1fr .9fr; gap: 14px; }
    .hx-alert { background: #fff1f2; border: 1px solid #fecdd3; color: #111; border-radius: 16px; padding: 14px 16px; display: flex; justify-content: space-between; gap: 12px; align-items: center; flex-wrap: wrap; }
    .hx-alert a { background: #be123c; color: #fff; text-decoration: none; border-radius: 12px; padding: 8px 14px; font-weight: 800; }
    .hx-meta { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 8px; }
    .hx-chip { background: #e0e7ff; color: #111; border-radius: 999px; padding: 4px 10px; font-size: 12px; font-weight: 800; }
    .hx-chip.on { background: #157a3a; color: #fff; }
    .hx-chip.off { background: #fb7185; color: #111; }
    @media (max-width: 1100px) {
        .hx-stats, .hx-set-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .hx-split { grid-template-columns: 1fr; }
        .hx-title h1 { font-size: 24px; }
    }
    @media (max-width: 640px) {
        .hx-stats, .hx-set-grid, .hx-actions { grid-template-columns: 1fr; }
    }
</style>

<div class="hx-dash">
    @if(!$active)
        <div class="hx-alert">
            <div><strong>Account inactive.</strong> Package ₹{{ number_format($user->package) }} — submit payment to activate your ID and start earning.</div>
            <a href="{{ route('payment.form') }}">Pay Now</a>
        </div>
    @endif

    <div class="hx-head">
        <div class="hx-title">
            <i></i>
            <div>
                <h1>Welcome back, {{ $user->name }}</h1>
                <p>Your member desk for sets, team, wallet and plan benefits.</p>
                <div class="hx-meta">
                    <span class="hx-chip">ID {{ $user->memberId }}</span>
                    <span class="hx-chip {{ $active ? 'on' : 'off' }}">{{ ucfirst($user->status) }}</span>
                    <span class="hx-chip">Package ₹{{ number_format($user->package) }}</span>
                </div>
            </div>
        </div>
        <div class="hx-head-actions">
            <span class="hx-date">{{ now()->format('d M Y') }}</span>
            @if($active && $user->memberId)
                <button class="hx-download" type="button" id="shareRefer">Share referral</button>
            @endif
        </div>
    </div>

    <div class="hx-stats">
        <a class="hx-stat c1" href="{{ $active ? route('wallet.index') : route('payment.form') }}">
            <span class="hx-bubble" style="background:#2563eb">₹</span>
            <span>Wallet<b>₹{{ number_format($walletBalance, 2) }}</b><em>{{ $active ? 'Available balance' : 'Activates after payment' }}</em></span>
        </a>
        <a class="hx-stat c2" href="{{ route('pin.transaction.index') }}">
            <span class="hx-bubble" style="background:#157a3a">#</span>
            <span>Exam sets<b>{{ $unUsedPins }}</b><em>{{ $usedPins }} used of {{ $noOfPins }}</em></span>
        </a>
        <a class="hx-stat c3" href="{{ route('members.referrals', $user->memberId) }}">
            <span class="hx-bubble" style="background:#ea580c">T</span>
            <span>Sponsor<b>{{ $user->SponsorId ?: '—' }}</b><em>Open my team</em></span>
        </a>
        <a class="hx-stat c4" href="{{ route('donations.index') }}">
            <span class="hx-bubble" style="background:#7c3aed">₹</span>
            <span>Army donation<b>₹{{ number_format($donated) }}</b><em>Your contribution</em></span>
        </a>
    </div>

    <div class="hx-card">
        <div class="hx-card-head" style="background:linear-gradient(90deg,#1d4ed8,#7c3aed)">
            <h3>Quick actions</h3>
        </div>
        <div class="hx-actions">
            <a href="{{ route('payment.form') }}">Submit payment</a>
            <a href="{{ route('kyc.index') }}">KYC</a>
            <a href="{{ route('fetchMemberName') }}">Buy a set</a>
            <a href="{{ route('members.referrals', $user->memberId) }}">My team</a>
            @if($active)
                <a href="{{ route('student.exam.new') }}">New exam</a>
                <a href="{{ route('marriage.index') }}">Plan benefits</a>
            @else
                <a href="{{ route('repurchase.my') }}">Repurchases</a>
                <a href="{{ route('donations.create') }}">Donate</a>
            @endif
        </div>
    </div>

    <div class="hx-card hx-sets">
        <div class="hx-card-head">
            <h3>Daily sets</h3>
        </div>
        <div class="hx-set-grid">
            @foreach($sets as $set)
                <div class="hx-set {{ $set['class'] }}">
                    <h3>{{ $set['name'] }}</h3>
                    <p>Price: ₹{{ $set['price'] }}</p>
                    <p>Marks: {{ $set['marks'] }}</p>
                    <p>Questions: {{ $set['questions'] }}</p>
                    <p>Time: {{ $set['time'] }}</p>
                    <a href="{{ route('fetchMemberName') }}">Buy now</a>
                </div>
            @endforeach
        </div>
    </div>

    <div class="hx-split">
        <div class="hx-card hx-branch">
            <div class="hx-card-head">
                <h3>My branch</h3>
            </div>
            @if($branch)
                <p style="margin:0 0 8px;color:#111"><strong>Name:</strong> {{ $branch->branch_name }}</p>
                <p style="margin:0 0 8px;color:#111"><strong>Address:</strong> {{ $branch->address }}</p>
                <p style="margin:0 0 8px;color:#111"><strong>State:</strong> {{ $branch->state }}</p>
                <p style="margin:0;color:#111"><strong>Country:</strong> {{ $branch->country }}</p>
            @else
                <p style="margin:0;color:#111">No active branch is published yet.</p>
            @endif
        </div>
        <div class="hx-card hx-army">
            <div class="hx-card-head">
                <h3>Support Indian Army</h3>
            </div>
            <p style="margin:0 0 8px;color:#111">Contribute to the Army Donation Fund.</p>
            <p style="margin:0 0 14px;font-size:28px;font-weight:800;color:#111">₹{{ number_format($donated) }}</p>
            <div class="hx-actions">
                <a href="{{ route('donations.create') }}">Donate now</a>
                <a href="{{ route('donations.index') }}">View history</a>
            </div>
        </div>
    </div>
</div>

@if($active && $user->memberId)
<script>
    document.getElementById('shareRefer').addEventListener('click', async function () {
        var referId = @json($user->memberId);
        var url = window.location.origin + '/register?ref=' + referId;
        var text = 'Join me on HTSE using my referral ID: ' + referId;
        if (navigator.share) {
            try { await navigator.share({ title: 'Join HTSE', text: text, url: url }); return; } catch (e) {}
        }
        if (navigator.clipboard) await navigator.clipboard.writeText(text + '\n' + url);
        alert('Referral link copied.');
    });
</script>
@endif
