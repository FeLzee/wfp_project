@extends('layouts.member')
@section('title', 'Doctor Profile')
@section('content')

    <div class="card border-0 shadow rounded-4">
        <div class="card-body p-5 text-center">
            @if($doctor->photo)
                <img src="{{ asset('storage/' . $doctor->photo) }}" class="rounded-circle mb-4"
                    style="width:180px;height:180px;object-fit:cover;">
            @endif

            <h2>{{ $doctor->user->name }}</h2>
            <p class="text-muted">{{ $doctor->specialization }}</p>
            <hr>
            <p>📞 {{ $doctor->phone }}</p>
            <p>📅 {{ $doctor->schedule }}</p>
            <p>📍 {{ $doctor->address }}</p>
            <a href="{{ route('member.bookings.create', $doctor->id) }}" class="btn btn-primary rounded-pill mt-3">
                Book Appointment
            </a>
        </div>
    </div>
@endsection
