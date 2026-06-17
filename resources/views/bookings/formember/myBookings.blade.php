@extends('layouts.member')
@section('title', 'My Bookings')
@section('content')

    <div class="mb-5">
        <h1 class="fw-bold">My Bookings</h1>
        <p class="text-muted">
            Track all your appointments here.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="row g-4">
        @forelse($bookings as $booking)
            <div class="col-md-6">
                <div class="card border-0 shadow rounded-4 h-100">
                    <div class="card-body">
                        <h4>{{ $booking->doctor->user->name }}</h4>
                        <p class="text-muted">{{ $booking->doctor->specialization }}</p>

                        <hr>

                        <p>Date: {{ $booking->booking_date }}</p>
                        <p>Time: {{ date('H:i',strtotime($booking->booking_time)) }}</p>

                        <p>Status:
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

                        @if($booking->consultation)
                            <a href="{{ route('member.consultations.show', $booking->consultation->id) }}"
                                class="btn btn-outline-primary rounded-pill">
                                Open Consultation
                            </a>
                        @elseif($booking->status == 'approved')
                            <form action="{{ route('member.consultations.start', $booking->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary rounded-pill">
                                    Start Consultation
                                </button>
                            </form>
                        @endif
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
