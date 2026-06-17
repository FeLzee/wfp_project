@extends('layouts.adminlte4')
@section('title', 'Doctor Dashboard')
@section('content')

    <div class="app-content-header">
        <div class="container-fluid">
            <h1> Dashboard</h1>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-primary">
                        <div class="inner">
                            <h3>{{ $bookingCount }}</h3>
                            <p>Total Bookings</p>
                            <i class="bi bi-calendar-check"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>{{ $pendingCount }}</h3>
                            <p>Pending Bookings</p>
                            <i class="bi bi-clock"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ $completedCount }}</h3>
                            <p>Completed Bookings</p>
                            <i class="bi bi-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
