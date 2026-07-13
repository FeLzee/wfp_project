@extends('layouts.adminlte4')
@section('title', 'Edit Doctor')
@section('sidebar-doctors', 'active')
@section('content')

        <div class="app-content-header">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center">
                    @if(auth()->user()->role == 'doctor')
                        <h1>Edit Profile</h1>
                    @else
                        <h1>Doctor Information</h1>
                    @endif
                    @if(auth()->user()->role == 'doctor')
                        <a href="{{ route('doctor.profile') }}" class="btn btn-secondary">
                            Back
                        </a>
                    @else
                        <a href="{{ route('doctors.index') }}" class="btn btn-secondary">
                            Back
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form id="doctorForm" action="{{ route('doctors.update', $doctor->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card card-primary">
                        <div class="card-header">
                            @if(auth()->user()->role == 'doctor')
                                <h3 class="card-title">My Profile</h3>
                            @else
                                <h3 class="card-title">Doctor Information</h3>
                             @endif
                        </div>

                        <div class="card-body">
                            <div class="row">
                                {{-- Doctor Name --}}
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Doctor Name</label>
                                        <input type="text" name="name" class="form-control"
                                            value="{{ old('name', $doctor->user->name) }}">
                                    </div>
                                </div>

                                {{-- Email --}}
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="text" class="form-control"
                                            value="{{ $doctor->user->email }}" readonly>
                                    </div>
                                </div>

                                {{-- Specialization --}}
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Specialization</label>
                                        <input type="text" name="specialization" class="form-control"
                                            value="{{ old('specialization', $doctor->specialization) }}"
                                            placeholder="Contoh: Dokter Jantung">
                                    </div>
                                </div>

                                {{-- Phone --}}
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Phone Number</label>
                                        <input type="text" name="phone" class="form-control"
                                            value="{{ old('phone', $doctor->phone) }}" placeholder="no telpon">
                                    </div>
                                </div>

                                {{-- Day --}}
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Practice Schedule</label>
                                        <div class="row">
                                            {{-- Kode ini dipake buat mecah data jadwal dokter
                                            yang tersimpan di db biar checkbox hari praktik
                                            sama jam praktik bisa auto tercentang saat page Edit Doctor dibuka. --}}
                                            @php
                                                $schedule = explode('|', $doctor->schedule ?? '');

                                                $selectedDays = isset($schedule[0])
                                                    ? explode(',', trim($schedule[0])) : [];

                                                $time = isset($schedule[1])
                                                    ? explode('-', trim($schedule[1])) : [];

                                                $startTime = $time[0] ?? '';
                                                $endTime = $time[1] ?? '';
                                            @endphp
                                            {{-- Kode dibawah dipake buat bikin checkbox hari praktik dokter secara auto
                                            pake foreach. Fungsi in_array dipake buat ngecek apa hari tersebut
                                            sudah tersimpan pada jadwal dokter, sehingga checkbox akan auto tercentang saat
                                            proses edit data. Dengan kode ini, admin ga perlu ngetik jadwal manual dan
                                            bisa milih lebih dari satu hari praktik. --}}
                                            @foreach([
                                                    'Monday',
                                                    'Tuesday',
                                                    'Wednesday',
                                                    'Thursday',
                                                    'Friday',
                                                    'Saturday',
                                                    'Sunday'
                                                ] as $day)
                                                <div class="col-md-3 mb-2">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            name="practice_days[]"
                                                            value="{{ $day }}"
                                                            id="{{ $day }}"
                                                            {{ in_array($day, $selectedDays) ? 'checked' : '' }}
                                                        >
                                                        <label class="form-check-label" for="{{ $day }}">
                                                            {{ $day }}
                                                        </label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                {{-- Start Time --}}
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Start Time</label>
                                        {{-- Dipake buat nampilin kembali jam mulai praktik dokter
                                        yang ada di db ke dalam input yang tipenya time.
                                        Fungsi trim dipake buat ngilangin spasi yang ga perlu
                                        agar format waktu tetap valid. --}}
                                        <input type="time" id="start_time" class="form-control" value="{{ trim($startTime) }}">
                                    </div>
                                </div>

                                {{-- End Time --}}
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">End Time</label>
                                        <input type="time" id="end_time" class="form-control"value="{{ trim($endTime) }}">
                                    </div>
                                </div>

                                <input type="hidden" name="schedule" id="schedule">

                                {{-- Address --}}
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Address</label>
                                        <textarea name="address" rows="3"
                                            class="form-control">{{ old('address', $doctor->address) }}</textarea>
                                    </div>
                                </div>

                                {{-- Current Photo --}}
                                @if($doctor->photo)
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Current Photo</label>
                                        <br>
                                        <img src="{{ asset('storage/' . $doctor->photo) }}" width="180" class="img-thumbnail">
                                    </div>
                                @endif

                                {{-- Upload New Photo --}}
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Change Photo</label>
                                        <input type="file" name="photo" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Update Doctor</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    @push('scripts')
        <script>
            document.getElementById('doctorForm')

            .addEventListener('submit', function(event){

                let days = [];

                document.querySelectorAll('input[name="practice_days[]"]:checked').forEach(function(item){
                    days.push(item.value);
                });

                const start = document.getElementById('start_time').value;
                const end = document.getElementById('end_time').value;

                if(days.length === 0){
                    alert('Please select at least one practice day.');
                    event.preventDefault();
                    return;
                }

                if(!start || !end){
                    alert('Please select practice time.');
                    event.preventDefault();
                    return;
                }

                document.getElementById('schedule').value =`${days.join(',')}|${start}-${end}`;
            });
        </script>
    @endpush
@endsection
