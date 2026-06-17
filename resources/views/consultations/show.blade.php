@extends('layouts.adminlte4')
@section('title', 'Consultation Detail')
@section('sidebar-consultations', 'active')
@section('content')

<div class="app-content-header">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <h1>Consultation Detail</h1>
            <a href="{{ route('consultations.index') }}" class="btn btn-secondary">
                Back
            </a>
        </div>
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

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">Consultation #{{ $consultation->id }}</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered mb-0">
                    <tr>
                        <th width="220">Member</th>
                        <td>{{ $consultation->booking->member->name }}</td>
                    </tr>
                    <tr>
                        <th>Doctor</th>
                        <td>{{ $consultation->booking->doctor->user->name }}</td>
                    </tr>
                    <tr>
                        <th>Booking Schedule</th>
                        <td>{{ $consultation->booking->booking_date }} {{ date('H:i', strtotime($consultation->booking->booking_time)) }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($consultation->status == 'active')
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Closed</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Summary</th>
                        <td>{{ $consultation->summary ?: '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">Conversation</h3>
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

        @if(auth()->user()->role == 'doctor' && $consultation->status == 'active')
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">Reply Message</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('consultations.messages.store', $consultation->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <textarea name="message" class="form-control" rows="4" placeholder="Write your reply here">{{ old('message') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Close Consultation</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('consultations.close', $consultation->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <label class="form-label">Consultation Summary</label>
                            <textarea name="summary" class="form-control" rows="4" placeholder="Write consultation summary">{{ old('summary') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Close this consultation?')">
                            Close Consultation
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
