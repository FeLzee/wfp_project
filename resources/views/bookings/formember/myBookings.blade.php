@extends('layouts.member')
@section('title', 'My Bookings')
@section('content')

    <div class="mb-5">
        <h1 class="fw-bold">My Bookings 📅</h1>
        <p class="text-muted">
            Track all your appointments here.
        </p>
    </div>

    <div class="row g-4">
        @forelse($bookings as $booking)
            <div class="col-md-6">
                <div class="card border-0 shadow rounded-4 h-100">
                    <div class="card-body">
                        <h4>{{ $booking->doctor->user->name }}</h4>
                        <p class="text-muted">{{ $booking->doctor->specialization }}</p>

                        <hr>

                        <p>📅 {{ $booking->booking_date }}</p>
                        <p>🕒 {{ date('H:i',strtotime($booking->booking_time)) }}</p>

                        <p>Status :
                            @switch($booking->status)
                                @case('pending')
                                    <span class="badge bg-warning">Pending</span>
                                @break
                                @case('approved')
                                    <span class="badge bg-primary">Approved</span>
                                @break
                                @case('completed')
                                    <span class="badge bg-success">Completed</span>
                                @break
                                @case('cancelled')
                                    <span class="badge bg-danger">Cancelled</span>
                                @break
                            @endswitch
                        </p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                        No bookings found.
                </div>
            </div>
        @endforelse
    </div>
@endsection
