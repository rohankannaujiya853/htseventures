@extends('master.layout')
@section('title', 'Marriage Fund')
@section('content')
<div class="container py-4">
    <h2>Marriage Fund</h2>
    <p class="text-muted">₹45 per new ID (current year) is pooled for marriages in the next year.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4"><div class="card-body">
                <h5>Apply for marriage benefit</h5>
                <form method="POST" action="{{ route('marriage.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-2"><input type="text" name="applicant_name" class="form-control" placeholder="Applicant name" required value="{{ old('applicant_name', auth()->user()->name) }}"></div>
                    <div class="mb-2"><input type="text" name="spouse_name" class="form-control" placeholder="Spouse name"></div>
                    <div class="mb-2"><input type="number" name="pool_year" class="form-control" value="{{ old('pool_year', $poolYear) }}" required></div>
                    <div class="mb-2"><input type="number" name="distribution_year" class="form-control" value="{{ old('distribution_year', $distributionYear) }}" required></div>
                    <div class="mb-2"><textarea name="notes" class="form-control" rows="2" placeholder="Notes"></textarea></div>
                    <div class="mb-2"><input type="file" name="document" class="form-control" accept="image/*"></div>
                    <button class="btn btn-primary">Submit application</button>
                </form>
            </div></div>
        </div>
        <div class="col-md-6">
            <h5>Recent pools</h5>
            <ul class="list-group mb-3">
                @foreach($pools as $p)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Year {{ $p->year }}</span>
                        <span>₹{{ number_format($p->total_amount, 2) }} ({{ $p->contribution_count }} IDs)</span>
                    </li>
                @endforeach
            </ul>
            <h5>My applications</h5>
            <table class="table table-sm table-bordered">
                <tr><th>Pool</th><th>Dist. year</th><th>Status</th><th>Payout</th><th></th></tr>
                @foreach($applications as $a)
                    <tr>
                        <td>{{ $a->pool_year }}</td>
                        <td>{{ $a->distribution_year }}</td>
                        <td>{{ $a->status }}</td>
                        <td>{{ $a->payout_amount ? '₹'.number_format($a->payout_amount,2) : '-' }}</td>
                        <td>
                            <x-view-button :title="'Marriage application'" :link="$a->document ? asset('storage/'.$a->document) : null" link-label="Open document" :fields="[
                                'Applicant' => $a->applicant_name,
                                'Spouse' => $a->spouse_name,
                                'Pool year' => $a->pool_year,
                                'Distribution year' => $a->distribution_year,
                                'Status' => ucfirst((string) $a->status),
                                'Payout' => $a->payout_amount ? '₹'.number_format($a->payout_amount, 2) : null,
                                'Notes' => $a->notes,
                            ]" />
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>
    </div>
</div>
@endsection