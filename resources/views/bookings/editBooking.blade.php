@extends('layouts.adminlte4')
@section('title', 'Edit Booking Status')
@section('sidebar-bookings', 'active')
@section('content')

    <div class="app-content-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <h1>Edit Booking Status</h1>
                <a href="{{ route('bookings.index') }}" class="btn btn-secondary">
                    Back
                </a>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('bookings.update', $booking->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            Booking #{{ $booking->id }}
                        </h3>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            {{-- Member --}}
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Member</label>
                                    <input type="text" class="form-control" value="{{ $booking->member->name }}" readonly>
                                </div>
                            </div>

                            {{-- Doctor --}}
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Doctor</label>
                                    <input type="text" class="form-control" value="{{ $booking->doctor->user->name }}"readonly>
                                </div>
                            </div>

                            {{-- Booking Date --}}
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Booking Date</label>
                                    {{-- Carbon dipake buat menentukan hari dari tanggal yang dipilih,
                                    trus dicocokin sama jadwal praktik dokter dan rentang jam praktik. --}}
                                    <input type="text" class="form-control"
                                        value="{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}"
                                        readonly>
                                </div>
                            </div>

                            {{-- Booking Time --}}
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Booking Time</label>
                                    {{-- Carbon dipake buat menentukan hari dari tanggal yang dipilih,
                                    trus dicocokin sama jadwal praktik dokter dan rentang jam praktik. --}}
                                    <input type="text" class="form-control"
                                        value="{{ \Carbon\Carbon::parse($booking->booking_time)->format('H:i') }}" readonly>
                                </div>
                            </div>

                            {{-- Status --}}
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Booking Status</label>
                                    <select name="status" class="form-select">
                                        <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>
                                            Pending
                                        </option>
                                        <option value="approved" {{ $booking->status == 'approved' ? 'selected' : '' }}>
                                            Approved
                                        </option>
                                        <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>
                                            Completed
                                        </option>
                                        <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>
                                            Cancelled
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Update Status</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
