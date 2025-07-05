@extends('master.layout')
@section('title', 'Referral Members')

@section('content')
<div class="container-fluid py-4" id="referralList">
    <div class="row justify-content-center">
        <div class="col-12"> <!-- Full-width column -->

          <!-- 🔗 Header -->
<div class="mb-4 text-center">
    <h2 class="text-primary fw-bold display-8">
        🔗 Referred Members of:
        <span class="text-dark">{{ $referrer->name }} ({{ $referrer->member_id }})</span>
    </h2>
</div>


            <!-- ⚠️ No Referrals -->
            @if($referrals->isEmpty())
                <div class="alert alert-warning text-center shadow-sm">
                    📭 No referrals found for this member.
                </div>
            @else

            <!-- ✅ Referral Table -->
            <div class="table-responsive shadow-sm">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">🆔 Member ID</th>
                            <th scope="col">👤 Name</th>
                            <th scope="col">📞 Mobile</th>
                            <th scope="col">📧 Email</th>
                            <th scope="col">📅 Joined At</th>
                            <th scope="col">🏷️ Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($referrals as $member)
                        <tr>
                            <td>{{ $member->memberId }}</td>
                            <td>{{ $member->name }}</td>
                            <td>{{ $member->phone }}</td>
                            <td>{{ $member->email }}</td>
                            <td>{{ $member->created_at->format('d-m-Y') }}</td>
                            <td>
                                <span class="badge bg-{{ $member->status == 'active' ? 'success' : 'danger' }}">
                                    {{ ucfirst($member->status) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @endif
        </div>
    </div>
</div>
@endsection
