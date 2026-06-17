@extends('layouts.member')
@section('title', 'Consultation History')
@section('content')

<div class="mb-5">
    <h1 class="fw-bold">Consultation History</h1>
    <p class="text-muted">
        Review your completed consultations and previous conversations.
    </p>
</div>

<div class="row g-4">
    @forelse($consultations as $consultation)
        <div class="col-md-6">
            <div class="card border-0 shadow rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h4 class="mb-1">{{ $consultation->booking->doctor->user->name }}</h4>
                            <p class="text-muted mb-0">{{ $consultation->booking->doctor->specialization }}</p>
                        </div>
                        <span class="badge bg-secondary">Closed</span>
                    </div>

                    <p class="mb-2">
                        Date:
                        {{ $consultation->booking->booking_date }}
                        {{ date('H:i', strtotime($consultation->booking->booking_time)) }}
                    </p>

                    <p class="mb-3">
                        Summary: {{ $consultation->summary ?: '-' }}
                    </p>

                    <a href="{{ route('member.consultations.show', $consultation->id) }}"
                       class="btn btn-outline-primary rounded-pill">
                        View Conversation
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">
                No consultation history found.
            </div>
        </div>
    @endforelse
</div>
@endsection
