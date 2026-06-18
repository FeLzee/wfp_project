@extends('layouts.adminlte4')
@section('title', 'Consultations')
@section('sidebar-consultations', 'active')
@section('content')

<div class="app-content-header">
    <div class="container-fluid">
        <h1 class="mb-0">Consultation List</h1>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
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

        <div class="card">
            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Member</th>
                            @if(auth()->user()->role == 'admin')
                                <th>Doctor</th>
                            @endif
                            <th>Booking Date</th>
                            <th>Status</th>
                            <th>Started At</th>
                            <th>Ended At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($consultations as $consultation)
                            <tr>
                                <td>{{ $consultation->id }}</td>
                                <td>{{ $consultation->booking->member->name }}</td>
                                @if(auth()->user()->role == 'admin')
                                    <td>{{ $consultation->booking->doctor->user->name }}</td>
                                @endif
                                <td>{{ $consultation->booking->booking_date }}</td>
                                <td>
                                    @if($consultation->status == 'active')
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Closed</span>
                                    @endif
                                </td>
                                <td>{{ $consultation->started_at ?: '-' }}</td>
                                <td>{{ $consultation->ended_at ?: '-' }}</td>
                                <td>
                                    <a href="{{ route('consultations.show', $consultation->id) }}" class="btn btn-info btn-sm">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->role == 'admin' ? 8 : 7 }}" class="text-center">
                                    No consultation data available
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
