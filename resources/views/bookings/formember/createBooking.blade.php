@extends('layouts.member')
@section('title', 'Book Doctor')
@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold">Book Doctor 📅</h1>
            <p class="text-muted">
                Schedule an appointment with your doctor.
            </p>
        </div>

        <a href="{{ route('member.doctors.show', $doctor->id) }}" class="btn btn-outline-secondary">
            Back
        </a>
    </div>

    <div class="card border-0 shadow rounded-4">
        <div class="card-body p-4">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('member.bookings.store') }}" method="POST">
                @csrf
                <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">
                @php
                    $schedule = explode('|', $doctor->schedule);
                    $days = trim($schedule[0]);
                    $time = trim($schedule[1]);
                    $practiceTime = explode('-', $time);
                    $startTime = trim($practiceTime[0]);
                    $endTime = trim($practiceTime[1]);
                @endphp

                {{-- Doctor --}}
                <div class="mb-3">
                    <label class="form-label"> Doctor</label>
                    <input type="text" class="form-control" value="{{ $doctor->user->name }}" readonly>
                </div>

                {{-- Specialization --}}
                <div class="mb-3">
                    <label class="form-label">Specialization</label>
                    <input type="text" class="form-control" value="{{ $doctor->specialization }}" readonly>
                </div>

                {{-- Practice Days --}}
                <div class="mb-3">
                    <label class="form-label">Practice Days</label>
                    <input type="text" class="form-control" value="{{ $days }}" readonly>
                </div>

                {{-- Practice Time --}}
                <div class="mb-3">
                    <label class="form-label">Practice Time</label>
                    <input type="text" class="form-control" value="{{ $time }}" readonly>
                </div>

                {{-- Booking --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Booking Date</label>
                        <input type="date" name="booking_date" min="{{ date('Y-m-d') }}"
                            class="form-control" value="{{ old('booking_date') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Booking Time</label>
                        <select name="booking_time" class="form-select" required>
                            <option value="">Select Time</option>
                            @for(
                                    // Ubah jam mulai praktik jadi timestamp
                                    $i = strtotime($startTime);
                                    // Loop jalan sampe jam praktik kelar
                                    $i <= strtotime($endTime);
                                    // Nambahin per 30 menit (jadi ga ada, cnth: 11.01)
                                    $i += 1800
                                )
                                <option value="{{ date('H:i', $i) }}"> {{-- Value yang dikirim ke database --}}
                                    {{ date('H:i', $i) }} {{-- Jam yang ditampilkan ke user --}}
                                </option>
                            @endfor
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Create Booking</button>
            </form>
        </div>
    </div>
@endsection
