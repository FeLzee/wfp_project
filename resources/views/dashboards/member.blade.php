@extends('layouts.member')
@section('title', 'Member Dashboard')
@section('content')

    {{-- Hero Section --}}
    <div class="p-5 mb-5 rounded-4 text-white" style="background:linear-gradient(135deg,#0d6efd,#20c997);">
        <h1 class="fw-bold">
            Welcome Back, {{ auth()->user()->name }} 👋
        </h1>

        <p class="mt-3">
            Book consultations with trusted doctors and stay informed with health articles.
        </p>

        <div class="mt-4">
            <a href="{{ route('member.doctors') }}" class="btn btn-light me-2">Book Doctor</a>
            <a href="{{ route('member.articles') }}" class="btn btn-outline-light">Read Articles</a>
        </div>
    </div>

    {{-- Statistics --}}
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow border-0 rounded-4">
                <div class="card-body text-center">
                    <i class="fas fa-user-md fa-3x text-primary mb-3">

                    </i>
                    <h2>{{ $doctorCount }}</h2>
                    <p>Available Doctors</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow border-0 rounded-4">
                <div class="card-body text-center">
                    <i class="fas fa-newspaper fa-3x text-success mb-3">

                    </i>
                    <h2>{{ $articleCount }}</h2>
                    <p>Health Articles</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow border-0 rounded-4">
                <div class="card-body text-center">
                    <i class="fas fa-calendar-check fa-3x text-warning mb-3">

                    </i>
                    <h2>{{ $myBookingCount }} </h2>
                    <p>My Bookings</p>
                </div>
            </div>
        </div>
    </div>
@endsection
