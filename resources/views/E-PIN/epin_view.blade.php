@extends('master.layout')
@section('title', 'User E-PINs')
@section('content')

<div class="container p-0 mt-5">
    <h2 class="text-center mb-4 p-2" style="color: rgb(114, 36, 187); font-weight: bold; background-color : rgba(224, 191, 255, 0.898);">E-PINs for User: {{ $epins->first()->user_id ?? 'Unknown' }}</h2>
    
    <div class="table-responsive"  style="border-radius: .4rem;">

        <table class="table table-borderless table-hover text-center">
            <thead class="thead"  style="background-color:#9374b0; color:white; font-size: 18px; font-weight: bold; font-family: 'Segoe UI'; border-bottom: 2px solid #000000;">
                <tr>
                    <th>No.</th>
                    <th>E-PIN Number</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>User ID</th>
                    <th>Used Member</th>
                    <th>Member</th>
                    <th>Date of Use </th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody style="background-color: #f7f4fb;">
                @forelse($epins as $key => $epin)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td><code>{{ $epin->epin_number }}</code></td>
                        <td>₹{{ $epin->price }}</td>
                        <td>
                            @if($epin->status === 'un-used')
                                <span class="badge badge-success">Un-used</span>
                            @else
                                <span class="badge badge-danger">Used</span>
                            @endif
                        </td>
                        <td>{{ $epin->user_id }}</td>
                        <td>{{ $epin->used_member_details ?? '--' }}</td>
                        <td>{{ $epin->login_member_details ?? '--' }}</td>
                        <td>
                            {{ $epin->date_of_use ? \Carbon\Carbon::parse($epin->date_of_use)->format('d M Y, h:i A') : '--' }}
                        </td>
                        <td>
                            <x-view-button :title="'E-PIN '.$epin->epin_number" :fields="[
                                'E-PIN' => $epin->epin_number,
                                'Price' => '₹'.$epin->price,
                                'Status' => ucfirst((string) $epin->status),
                                'User ID' => $epin->user_id,
                                'Used member' => $epin->used_member_details,
                                'Member' => $epin->login_member_details,
                                'Date of use' => $epin->date_of_use ? \Carbon\Carbon::parse($epin->date_of_use)->format('d M Y, h:i A') : null,
                            ]" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9">No E-PINs available for this user.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
