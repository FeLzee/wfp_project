@extends('layouts.adminlte4')
@section('title', 'Booking Detail')
@section('sidebar-bookings', 'active')
@section('content')

<div class="app-content-header">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <h1>Booking Detail</h1>
            <a href="{{ route('bookings.index') }}"
               class="btn btn-secondary">
                Back
            </a>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    Booking #{{ $booking->id }}
                </h3>
            </div>

            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="250">Booking ID</th>
                        <td>{{ $booking->id }}</td>
                    </tr>

                    <tr>
                        <th>Member Name</th>
                        <td>{{ $booking->member->name }}</td>
                    </tr>

                    <tr>
                        <th>Member Email</th>
                        <td>{{ $booking->member->email }}</td>
                    </tr>

                    <tr>
                        <th>Doctor Name</th>
                        <td>{{ $booking->doctor->user->name }}</td>
                    </tr>

                    <tr>
                        <th>Doctor Specialization</th>
                        <td>
                            {{ $booking->doctor->specialization ?: '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Booking Date</th>
                        {{-- Carbon dipake buat menentukan hari dari tanggal yang dipilih,
                        trus dicocokin sama jadwal praktik dokter dan rentang jam praktik. --}}
                        <td>{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}</td>
                    </tr>

                    <tr>
                        <th>Booking Time</th>
                        <td>{{ \Carbon\Carbon::parse($booking->booking_time)->format('H:i') }}</td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>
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
                        </td>
                    </tr>

                    <tr>
                        <th>Created At</th>
                        <td>{{ $booking->created_at->format('d M Y H:i') }}</td>
                    </tr>

                    <tr>
                        <th>Last Updated</th>
                        <td>{{ $booking->updated_at->format('d M Y H:i') }}</td>
                    </tr>
                </table>
            </div>

            <div class="card-footer">
                @if($booking->consultation)
                    <a href="{{ route('consultations.show', $booking->consultation->id) }}"
                       class="btn btn-primary">
                        Open Consultation
                    </a>
                @endif

                @can('update', $booking)
                    <a href="{{ route('bookings.edit', $booking->id) }}" class="btn btn-warning">
                        Edit Status
                    </a>
                @endcan

                @can('delete', $booking)
                    <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="btn btn-danger"
                                onclick="return confirm('Delete booking #{{ $booking->id }} for {{ $booking->member->name }}?')">
                                Delete Booking
                        </button>
                    </form>
                @endcan
            </div>
        </div>
    </div>
</div>
@endsection
