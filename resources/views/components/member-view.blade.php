@props(['member'])
@php
    $kyc = $member->kyc;
@endphp
<x-view-button {{ $attributes }} :title="$member->name . ' details'" :fields="[
    'Name' => $member->name,
    'Member ID' => $member->memberId,
    'Email' => $member->email,
    'Phone' => $member->phone,
    'District' => $member->country,
    'UPI' => $member->upi,
    'Package' => $member->package,
    'Category' => $member->category_name,
    'Sponsor ID' => $member->SponsorId,
    'Introducer ID' => $member->IntroducerId,
    'Status' => ucfirst((string) $member->status),
    'Joined' => optional($member->created_at)->format('d M Y, h:i A'),
    'Nominee' => $kyc->nominee_name ?? null,
    'Relation' => $kyc->relation ?? null,
    'Account holder' => $kyc->account_holder_name ?? null,
    'Account number' => $kyc->account_number ?? null,
    'IFSC' => $kyc->ifsc_code ?? null,
    'Bank' => $kyc->bank_name ?? null,
    'Bank branch' => $kyc->branch_name ?? null,
    'Aadhaar' => $kyc->aadhaar_number ?? null,
    'PAN' => $kyc->pan_number ?? null,
]" />
