@extends('layouts.app')

@section('title', 'User Information')

@section('content')
<div class="container py-5">

    {{-- Breadcrumb / Header --}}
    <div class="mb-4">
        <h3 class="fw-bold">User Information</h3>
        <hr>
    </div>

    {{-- User Details Card --}}
    <div class="card shadow-sm rounded-4 p-4">
        <p><strong>Name:</strong> {{ $userInfo['first_name'] ?? $userInfo['name'] }} {{ $userInfo['last_name'] ?? '' }}</p>
        <p><strong>Username:</strong> {{ $userInfo['username'] }}</p>

        @if(isset($userInfo['membership_level']))
            <p><strong>Membership Level:</strong> {{ $userInfo['membership_level'] }}</p>
            <p><strong>Points:</strong> {{ $userInfo['membership_point'] }}</p>
            <p><strong>Expires:</strong> {{ $userInfo['expire_date'] }}</p>
        @endif
    </div>

    {{-- Back / Navigation Button --}}
    <div class="mt-4">
        <a href="{{ route('home') }}" class="btn btn-outline-dark rounded-pill px-4">Back to Home</a>
    </div>
</div>
@endsection
