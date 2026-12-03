@php
    $repurchaseTotal = $repurchaseTotal ?? 0;
    $pct = function ($count) use ($repurchaseTotal) {
        return $repurchaseTotal > 0 ? (int) round(($count / $repurchaseTotal) * 100) : 0;
    };
    $trendText = function ($value) {
        $sign = $value > 0 ? '+' : '';
        return $sign . rtrim(rtrim(number_format($value, 1), '0'), '.') . '%';
    };
@endphp
<style>
    .hx-dash { display: flex; flex-direction: column; gap: 18px; }
    .hx-head { display: flex; justify-content: space-between; gap: 16px; align-items: flex-start; flex-wrap: wrap; }
    .hx-title { display: flex; gap: 12px; align-items: flex-start; }
    .hx-title i { width: 4px; height: 28px; border-radius: 4px; background: #2f6bff; display: block; margin-top: 4px; }
    .hx-title h1 { font-size: 28px; margin: 0; font-weight: 800; }
    .hx-title p { margin: 4px 0 0; color: #172033; }
    .hx-head-actions { display: flex; gap: 10px; align-items: center; }
    .hx-date, .hx-download { border-radius: 12px; padding: 10px 14px; font-weight: 600; text-decoration: none; }
    .hx-date { background: linear-gradient(135deg, #fff7ed, #ffedd5); color: #111; border: 1px solid #fdba74; box-shadow: none; }
    .hx-download { background: linear-gradient(135deg, #2563eb, #7c3aed); color: #fff; display: inline-flex; align-items: center; gap: 8px; }
    .hx-stats { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 14px; }
    .hx-stat { border-radius: 18px; padding: 16px; text-decoration: none; color: #111; display: flex; gap: 12px; align-items: center; border: 1px solid transparent; box-shadow: 0 10px 24px rgba(20,40,80,.08); }
    .hx-stat:hover { transform: translateY(-3px); }
    .hx-stat.c1 { background: linear-gradient(145deg, #dbeafe, #fff); border-color: #93c5fd; }
    .hx-stat.c2 { background: linear-gradient(145deg, #dcfce7, #fff); border-color: #86efac; }
    .hx-stat.c3 { background: linear-gradient(145deg, #ffedd5, #fff); border-color: #fdba74; }
    .hx-stat.c4 { background: linear-gradient(145deg, #ede9fe, #fff); border-color: #c4b5fd; }
    .hx-stat.c5 { background: linear-gradient(145deg, #ccfbf1, #fff); border-color: #5eead4; }
    .hx-stat b { font-size: 26px; display: block; line-height: 1.1; color: #111; }
    .hx-stat span { color: #111; font-size: 13px; }
    .hx-stat em { font-style: normal; font-size: 12px; font-weight: 800; color: #111; }
    .hx-bubble { width: 48px; height: 48px; border-radius: 16px; display: grid; place-items: center; flex: none; color: #fff; }
    .hx-card { background: #fff; border-radius: 18px; box-shadow: 0 10px 24px rgba(20,40,80,.06); padding: 16px 18px; overflow: hidden; }
    .hx-card.tone-blue { border-top: 5px solid #2563eb; }
    .hx-card.tone-violet { border-top: 5px solid #7c3aed; }
    .hx-card.tone-amber { border-top: 5px solid #f59e0b; }
    .hx-tabs { background: #eef2ff; border-radius: 999px; padding: 4px; display: flex; gap: 4px; }
    .hx-tabs button { border: 0; background: transparent; border-radius: 999px; padding: 6px 12px; font-weight: 700; color: #111; font-size: 13px; }
    .hx-tabs button.is-on { background: linear-gradient(135deg, #2563eb, #7c3aed); color: #fff; }
    .hx-table th { text-align: left; font-size: 12px; color: #111; font-weight: 800; padding: 10px 8px; background: #e0e7ff; }
    .hx-person span { width: 32px; height: 32px; border-radius: 50%; display: grid; place-items: center; font-size: 12px; color: #111; font-weight: 800; }
    .av0 { background: #bfdbfe; } .av1 { background: #bbf7d0; } .av2 { background: #fde68a; } .av3 { background: #ddd6fe; } .av4 { background: #99f6e4; }
    .hx-pill.on { background: #157a3a; color: #fff; }
    .hx-pill.off { background: #fb7185; color: #111; }
    .hx-quick .hx-card-head { background: linear-gradient(90deg, #1d4ed8, #7c3aed); }
    .hx-activity .hx-card-head { background: linear-gradient(90deg, #0f766e, #2563eb); }
    .hx-actions a { border-radius: 14px; min-height: 78px; text-decoration: none; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; font-size: 12px; font-weight: 800; text-align: center; color: #fff; }
    .hx-actions a:nth-child(1) { background: linear-gradient(160deg, #3b82f6, #1d4ed8); }
    .hx-actions a:nth-child(2) { background: linear-gradient(160deg, #1f9d4a, #0f5c2b); }
    .hx-actions a:nth-child(3) { background: linear-gradient(160deg, #f59e0b, #ea580c); }
    .hx-actions a:nth-child(4) { background: linear-gradient(160deg, #a855f7, #6d28d9); }
    .hx-actions a:nth-child(5) { background: linear-gradient(160deg, #14b8a6, #0f766e); }
    .hx-actions a:nth-child(6) { background: linear-gradient(160deg, #f43f5e, #be123c); }
    .hx-actions a:hover { filter: brightness(1.08); transform: translateY(-2px); }
    .hx-grid { display: grid; grid-template-columns: 1.4fr .8fr; gap: 14px; }
    .hx-card h3 { margin: 0; font-size: 16px; font-weight: 800; color: #111; }
    .hx-card-head { display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 8px; }
    .hx-donut { display: grid; grid-template-columns: 180px 1fr; gap: 8px; align-items: center; }
    .hx-donut-wrap { position: relative; width: 170px; height: 170px; }
    .hx-donut-center { position: absolute; inset: 42px; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; pointer-events: none; }
    .hx-donut-center strong { font-size: 22px; color: #111; }
    .hx-donut-center span { color: #111; font-size: 11px; }
    .hx-legend a { display: flex; align-items: center; gap: 8px; text-decoration: none; color: #111; padding: 6px 0; font-weight: 700; }
    .hx-legend i { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }
    .hx-bottom { display: grid; grid-template-columns: 1.15fr .85fr; gap: 14px; }
    .hx-table { width: 100%; border-collapse: collapse; min-width: 640px; }
    .hx-table-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    .hx-table td { padding: 10px 8px; border-top: 1px solid #eef2f8; font-size: 14px; color: #111; }
    .hx-person { display: flex; align-items: center; gap: 8px; font-weight: 700; color: #111; }
    .hx-pill { border-radius: 999px; padding: 4px 10px; font-size: 12px; font-weight: 800; }
    .hx-link { color: #1d4ed8; font-weight: 800; text-decoration: none; }
    .hx-side-col { display: flex; flex-direction: column; gap: 14px; }
    .hx-quick h3, .hx-activity h3 { color: #fff; }
    .hx-quick .hx-card-head, .hx-activity .hx-card-head { margin: -16px -18px 14px; padding: 14px 18px; border-radius: 18px 18px 0 0; }
    .hx-actions { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
    .hx-activity a.row-link { display: flex; gap: 10px; align-items: flex-start; text-decoration: none; color: #111; padding: 8px 0; border-top: 1px solid #eef2f8; }
    .hx-activity a.row-link:first-of-type { border-top: 0; }
    .hx-dot { width: 10px; height: 10px; border-radius: 50%; margin-top: 5px; flex: none; }
    .hx-dot.green { background: #16a34a; } .hx-dot.blue { background: #2563eb; } .hx-dot.orange { background: #ea580c; }
    .hx-activity small { color: #111; }
    @media (max-width: 1200px) {
        .hx-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .hx-grid, .hx-bottom { grid-template-columns: 1fr; }
        .hx-title h1 { font-size: 24px; }
    }
    @media (max-width: 860px) {
        .hx-donut { grid-template-columns: 1fr; justify-items: center; }
        .hx-actions { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .hx-head-actions { width: 100%; }
        .hx-download, .hx-date { flex: 1; justify-content: center; text-align: center; }
    }
    @media (max-width: 560px) {
        .hx-stats, .hx-actions { grid-template-columns: 1fr; }
    }
</style>

<div class="hx-dash">
    <div class="hx-head">
        <div class="hx-title">
            <i></i>
            <div>
                <h1>Dashboard Overview</h1>
                <p>Welcome back, {{ Auth::user()->name }}. Here's what's happening today.</p>
            </div>
        </div>
        <div class="hx-head-actions">
            <span class="hx-date">{{ now()->format('d M Y') }}</span>
            <a class="hx-download" href="{{ route('admin.report') }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M12 4v10m0 0 4-4m-4 4-4-4M5 19h14" stroke="white" stroke-width="1.8" stroke-linecap="round"/></svg>
                Download Report
            </a>
        </div>
    </div>

    <div class="hx-stats">
        <a class="hx-stat c1" href="{{ route('members.view.all') }}">
            <span class="hx-bubble" style="background:#2563eb">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M3 10 12 4l9 6v2H3v-2Z" stroke="currentColor" stroke-width="1.8"/><path d="M6 12v7h12v-7" stroke="currentColor" stroke-width="1.8"/></svg>
            </span>
            <span><span>Total Students</span><b>{{ number_format($totalMembers) }}</b><em class="{{ $studentTrend >= 0 ? 'up' : 'down' }}">{{ $trendText($studentTrend) }}</em></span>
        </a>
        <a class="hx-stat c2" href="{{ route('members.active') }}">
            <span class="hx-bubble" style="background:#157a3a">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="3" stroke="currentColor" stroke-width="1.8"/><path d="M6 19c1-3 3-4 6-4s5 1 6 4" stroke="currentColor" stroke-width="1.8"/></svg>
            </span>
            <span><span>Active Students</span><b>{{ number_format($activeMembers) }}</b><em class="{{ $activeTrend >= 0 ? 'up' : 'down' }}">{{ $trendText($activeTrend) }}</em></span>
        </a>
        <a class="hx-stat c3" href="{{ route('members.inactive') }}">
            <span class="hx-bubble" style="background:#ea580c">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="1.8"/><path d="m9 9 6 6M15 9l-6 6" stroke="currentColor" stroke-width="1.8"/></svg>
            </span>
            <span><span>Inactive Students</span><b>{{ number_format($inactiveMembers) }}</b></span>
        </a>
        <a class="hx-stat c4" href="{{ route('branch.index') }}">
            <span class="hx-bubble" style="background:#7c3aed">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M4 20V9l8-5 8 5v11" stroke="currentColor" stroke-width="1.8"/><path d="M10 20v-5h4v5" stroke="currentColor" stroke-width="1.8"/></svg>
            </span>
            <span><span>Total Branches</span><b>{{ number_format($totalBranches) }}</b></span>
        </a>
        <a class="hx-stat c5" href="{{ route('kyc.index', ['status' => 'pending']) }}">
            <span class="hx-bubble" style="background:#0f766e">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 3 5 6v6c0 4 3 7 7 9 4-2 7-5 7-9V6l-7-3Z" stroke="currentColor" stroke-width="1.8"/></svg>
            </span>
            <span><span>Pending KYC</span><b>{{ number_format($pendingKyc) }}</b></span>
        </a>
    </div>

    <div class="hx-grid">
        <section class="hx-card tone-blue">
            <div class="hx-card-head">
                <h3>Student Enrollment</h3>
                <div class="hx-tabs">
                    <button type="button" class="is-on" data-range="monthly">Monthly</button>
                    <button type="button" data-range="quarterly">Quarterly</button>
                    <button type="button" data-range="yearly">Yearly</button>
                </div>
            </div>
            <canvas id="enrollmentChart" height="110"></canvas>
        </section>
        <section class="hx-card tone-violet">
            <div class="hx-card-head"><h3>Repurchase Overview</h3></div>
            <div class="hx-donut">
                <div class="hx-donut-wrap">
                    <canvas id="repurchaseChart"></canvas>
                    <div class="hx-donut-center"><strong>{{ number_format($repurchaseTotal) }}</strong><span>Total<br>Repurchases</span></div>
                </div>
                <div class="hx-legend">
                    <a href="{{ route('repurchase.index', ['status' => 'approved']) }}"><i style="background:#2f6bff"></i> Completed <b>{{ $pct($repurchaseCompleted) }}%</b></a>
                    <a href="{{ route('repurchase.index', ['status' => 'pending']) }}"><i style="background:#12b76a"></i> Pending <b>{{ $pct($repurchasePending) }}%</b></a>
                    <a href="{{ route('repurchase.index', ['status' => 'rejected']) }}"><i style="background:#f79009"></i> Cancelled <b>{{ $pct($repurchaseCancelled) }}%</b></a>
                </div>
            </div>
        </section>
    </div>

    <div class="hx-bottom">
        <section class="hx-card tone-amber">
            <div class="hx-card-head">
                <h3>Recent Student Registrations</h3>
                <a class="hx-link" href="{{ route('members.view.all') }}">View All →</a>
            </div>
            <div class="hx-table-scroll">
            <table class="hx-table">
                <thead><tr><th>Student</th><th>Student ID</th><th>Branch</th><th>Joined On</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                @forelse($recentMembers as $member)
                    <tr>
                        <td><div class="hx-person"><span class="av{{ $loop->index % 5 }}">{{ strtoupper(substr($member->name, 0, 1)) }}</span>{{ $member->name }}</div></td>
                        <td>{{ $member->memberId }}</td>
                        <td>{{ $member->country ?: '—' }}</td>
                        <td>{{ optional($member->created_at)->format('d M Y') }}</td>
                        <td><span class="hx-pill {{ $member->status === 'active' ? 'on' : 'off' }}">{{ ucfirst($member->status) }}</span></td>
                        <td>
                            <x-member-view :member="$member" class="hx-link" style="background:none;border:0;padding:0;cursor:pointer" />
                            <a class="hx-link" href="{{ route('members.edit', $member->id) }}">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">No students yet.</td></tr>
                @endforelse
                </tbody>
            </table>
            </div>
        </section>
        <div class="hx-side-col">
            <section class="hx-card hx-quick">
                <div class="hx-card-head"><h3>Quick Actions</h3></div>
                <div class="hx-actions">
                    <a href="{{ route('donations.create') }}">Donate</a>
                    <a href="{{ route('register.show') }}">Add Student</a>
                    <a href="{{ route('exam-question.create') }}">Create Exam</a>
                    <a href="{{ route('admin.pin.request.list') }}">Manage Sets</a>
                    <a href="{{ route('repurchase.create') }}">Add Repurchase</a>
                    <a href="{{ route('kyc.index', ['status' => 'pending']) }}">Review KYC</a>
                    <a href="{{ route('repurchase.rates') }}">Income Rates</a>
                </div>
            </section>
            <section class="hx-card hx-activity">
                <div class="hx-card-head">
                    <h3>Recent Activities</h3>
                    <a class="hx-link" href="{{ route('members.view.all') }}" style="color:#9ec1ff">View All →</a>
                </div>
                @forelse($activities as $activity)
                    <a class="row-link" href="{{ $activity['url'] }}">
                        <i class="hx-dot {{ $activity['tone'] }}"></i>
                        <span>{{ $activity['text'] }}<br><small>{{ $activity['time'] }}</small></span>
                    </a>
                @empty
                    <p style="color:#172033;margin:0">No recent activity yet.</p>
                @endforelse
            </section>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const enrollment = @json($enrollment);
    const enrollmentCanvas = document.getElementById('enrollmentChart');
    const enrollmentChart = new Chart(enrollmentCanvas, {
        type: 'line',
        data: {
            labels: enrollment.monthly.labels,
            datasets: [
                { label: 'New Students', data: enrollment.monthly.new, borderColor: '#2f6bff', backgroundColor: 'rgba(47,107,255,.08)', fill: true, tension: .35, pointRadius: 3 },
                { label: 'Active Students', data: enrollment.monthly.active, borderColor: '#12b76a', backgroundColor: 'rgba(18,183,106,.05)', fill: false, tension: .35, pointRadius: 3 }
            ]
        },
        options: { responsive: true, plugins: { legend: { position: 'top', align: 'end' } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
    document.querySelectorAll('.hx-tabs button').forEach(function (button) {
        button.addEventListener('click', function () {
            document.querySelectorAll('.hx-tabs button').forEach(function (item) { item.classList.remove('is-on'); });
            button.classList.add('is-on');
            const range = enrollment[button.dataset.range];
            enrollmentChart.data.labels = range.labels;
            enrollmentChart.data.datasets[0].data = range.new;
            enrollmentChart.data.datasets[1].data = range.active;
            enrollmentChart.update();
        });
    });
    const completed = {{ (int) $repurchaseCompleted }};
    const pending = {{ (int) $repurchasePending }};
    const cancelled = {{ (int) $repurchaseCancelled }};
    const empty = completed + pending + cancelled === 0;
    new Chart(document.getElementById('repurchaseChart'), {
        type: 'doughnut',
        data: {
            labels: empty ? ['None'] : ['Completed', 'Pending', 'Cancelled'],
            datasets: [{ data: empty ? [1] : [completed, pending, cancelled], backgroundColor: empty ? ['#e6edf7'] : ['#2f6bff', '#12b76a', '#f79009'], borderWidth: 0 }]
        },
        options: { cutout: '72%', plugins: { legend: { display: false }, tooltip: { enabled: !empty } } }
    });
</script>
@endpush
