@extends('master.layout')
@section('title', 'dashboard')
@section('content')
@if(Auth::user()->role === 'admin')
    @include('home.admin_dashboard')
@else
    @include('home.member_dashboard')
@endif
@endsection
