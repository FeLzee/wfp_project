@extends('layouts.member')
@section('title', 'Doctors')
@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold">Find Your Doctor</h1>
            <p class="text-muted">Choose a doctor based on their specialization.</p>
        </div>
    </div>

    <div class="row g-4">
        @forelse($doctors as $doctor)
            <div class="col-md-4">
                <div class="card border-0 shadow rounded-4 h-100">
                    <div class="card-body text-center">
                        @if($doctor->photo)
                            <img src="{{ asset('storage/' . $doctor->photo) }}" class="rounded-circle mb-3"
                                style="width:120px;height:120px;object-fit:cover;">
                        @else
                            <img src="https://via.placeholder.com/120" class="rounded-circle mb-3">
                        @endif

                        <h4>{{ $doctor->user->name }}</h4>
                        <p class="text-muted">{{ $doctor->specialization }}</p>

                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('member.doctors.show', $doctor->id) }}" class="btn btn-outline-primary rounded-pill">
                                View Profile
                            </a>

                            <a href="{{ route('member.bookings.create', $doctor->id) }}" class="btn btn-primary rounded-pill">
                                Book Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">No doctors available.</div>
            </div>
        @endforelse
    </div>
@endsection
