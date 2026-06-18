@extends('layouts.adminlte4')
@section('title', 'Consultation History')
@section('sidebar-consultation-history', 'active')
@section('content')

<div class="app-content-header">
    <div class="container-fluid">
        <h1 class="mb-0">Consultation History</h1>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Patient</th>
                            <th>Consultation Date</th>
                            <th>Summary</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($consultations as $consultation)
                            <tr>
                                <td>{{ $consultation->id }}</td>
                                <td>{{ $consultation->booking->member->name }}</td>
                                <td>
                                    {{ $consultation->booking->booking_date }}
                                    {{ date('H:i', strtotime($consultation->booking->booking_time)) }}
                                </td>
                                <td>{{ $consultation->summary ?: '-' }}</td>
                                <td>
                                    <a href="{{ route('consultations.show', $consultation->id) }}"
                                       class="btn btn-info btn-sm">
                                        View Conversation
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No consultation history available</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
