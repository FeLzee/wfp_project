@extends("layouts.adminlte4")
@section("title", "Bookings")
@section("sidebar-bookings", "active")
@section("content")

<div class="app-content-header">
    <div class="container-fluid">
        <h1 class="mb-0">Booking List</h1>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Member</th>
                            {{-- Ini biar klo dokter yang login di hide,
                                soalnya kan udah pasti pasien dia --}}
                            @if(auth()->user()->role == 'admin')
                                <th>Doctor</th>
                            @endif
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($bookings as $booking)
                            <tr>
                                <td>{{ $booking->id }}</td>
                                <td>{{ $booking->member->name }}</td>
                                {{-- Ini biar klo orgnya sendiri yg login, ga tampil namanya --}}
                                @if(auth()->user()->role == 'admin')
                                    <td>{{ $booking->doctor->user->name }}</td>
                                @endif
                                <td>{{ $booking->booking_date }}</td>
                                <td>{{ date('H:i', strtotime($booking->booking_time)) }}</td>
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

                                <td>
                                    <a href="{{ route('bookings.show', $booking->id) }}"
                                        class="btn btn-info btn-sm">
                                        Detail
                                    </a>

                                    @if($booking->consultation)
                                        <a href="{{ route('consultations.show', $booking->consultation->id) }}"
                                            class="btn btn-primary btn-sm">
                                            Consultation
                                        </a>
                                    @endif

                                    @can('update', $booking)
                                        <a href="{{ route('bookings.edit', $booking->id) }}"
                                            class="btn btn-warning btn-sm">
                                            Edit Status
                                        </a>
                                    @endcan

                                    @can('delete', $booking)
                                        <form action="{{ route('bookings.destroy', $booking->id) }}"
                                            method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Delete booking #{{ $booking->id }} for {{ $booking->member->name }}?')">
                                                Delete
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->role == 'admin' ? 7 : 6 }}" class="text-center">No booking data available</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
