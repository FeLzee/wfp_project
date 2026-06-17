@extends('layouts.adminlte4')
@section('title', 'Doctor Detail')
@section('sidebar-doctors', 'active')
@section('content')

    <div class="app-content-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <h1>
                    @if(auth()->user()->role == 'doctor')
                        My Profile
                    @else
                        Doctor Information
                    @endif
                </h1>
                @if(auth()->user()->role == 'doctor')
                    <a href="{{ route('doctor.dashboard') }}" class="btn btn-secondary">Back</a>
                @else
                    <a href="{{ route('doctors.index') }}" class="btn btn-secondary">Back</a>
                @endif
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            @if($doctor->photo)
                                <img src="{{ asset('storage/' . $doctor->photo) }}" class="img-fluid rounded shadow"
                                    style="max-height:300px">
                            @else
                                <img src="https://via.placeholder.com/250x300?text=No+Photo" class="img-fluid rounded shadow">
                            @endif
                        </div>

                        <div class="col-md-8">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="200">Doctor Name</th>
                                    <td>{{ $doctor->user->name }}</td>
                                </tr>

                                <tr>
                                    <th>Email</th>
                                    <td>{{ $doctor->user->email }}</td>
                                </tr>

                                <tr>
                                    <th>Specialization</th>
                                    <td>{{ $doctor->specialization }}</td>
                                </tr>

                                <tr>
                                    <th>Phone</th>
                                    <td>{{ $doctor->phone }}</td>
                                </tr>

                                <tr>
                                    <th>Schedule</th>
                                    <td>{{ $doctor->schedule }}</td>
                                </tr>

                                <tr>
                                    <th>Address</th>
                                    <td>{{ $doctor->address }}</td>
                                </tr>
                            </table>
                        </div>
                        @if(auth()->user()->role == 'doctor')
                            <div class="card-footer">
                                <a href="{{ route('doctors.edit', $doctor->id) }}" class="btn btn-warning">
                                    Edit Profile
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
