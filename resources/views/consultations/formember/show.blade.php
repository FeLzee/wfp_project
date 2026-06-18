@extends('layouts.member')
@section('title', 'Consultation')
@section('content')

<div class="mb-4">
    <a href="{{ route('member.bookings') }}" class="btn btn-outline-secondary mb-3">
        Back
    </a>
    <h1 class="fw-bold">Consultation with {{ $consultation->booking->doctor->user->name }}</h1>
    <p class="text-muted mb-0">
        {{ $consultation->booking->booking_date }} {{ date('H:i', strtotime($consultation->booking->booking_time)) }}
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

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card border-0 shadow rounded-4 mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-1">{{ $consultation->booking->doctor->specialization }}</h5>
                <p class="text-muted mb-0">Status: {{ ucfirst($consultation->status) }}</p>
            </div>
            @if($consultation->status == 'active')
                <span class="badge bg-success">Active</span>
            @else
                <span class="badge bg-secondary">Closed</span>
            @endif
        </div>

        @if($consultation->status == 'closed')
            <hr>
            <h6 class="fw-bold">Summary</h6>
            <p class="mb-0">{{ $consultation->summary ?: '-' }}</p>
        @endif
    </div>
</div>

<div class="card border-0 shadow rounded-4 mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0">Conversation</h5>
    </div>
    <div class="card-body">
        @forelse($consultation->messages->sortBy('created_at') as $message)
            <div class="mb-3 {{ $message->sender_id == auth()->id() ? 'text-end' : '' }}">
                <div class="d-inline-block border rounded p-3 {{ $message->sender_id == auth()->id() ? 'bg-primary text-white' : 'bg-light' }}" style="max-width: 75%;">
                    <div class="fw-bold">
                        {{ $message->sender->name }}
                        <small>({{ ucfirst($message->sender->role) }})</small>
                    </div>
                    <div>{{ $message->message }}</div>
                    <small>{{ $message->created_at->format('d M Y H:i') }}</small>
                </div>
            </div>
        @empty
            <div class="alert alert-info mb-0">
                No messages yet.
            </div>
        @endforelse
    </div>
</div>

@if($consultation->status == 'active')
    <div class="card border-0 shadow rounded-4">
        <div class="card-body">
            <form action="{{ route('consultations.messages.store', $consultation->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <textarea name="message" class="form-control" rows="4" placeholder="Write your message here">{{ old('message') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary rounded-pill">Send Message</button>
            </form>
        </div>
    </div>
@endif
@endsection
