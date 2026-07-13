@extends("layouts.adminlte4")
@section("title", "Doctors")
@section("sidebar-doctors", "active")
@section("content")

    <div class="app-content-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="mb-0">Doctor List</h1>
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

            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Doctor Name</th>
                                <th>Specialization</th>
                                <th>Phone</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($doctors as $index => $doctor)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $doctor->user->name }}</td>
                                    <td>{{ $doctor->specialization ?: '-' }}</td>
                                    <td>{{ $doctor->phone ?: '-' }}</td>
                                    <td>
                                        <a href="{{ route('doctors.show', $doctor->id) }}" class="btn btn-info btn-sm">
                                            Detail
                                        </a>
                                        <a href="{{ route('doctors.edit', $doctor->id) }}" class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        @if(auth()->user()->role == 'admin')
                                            <form action="{{ route('doctors.destroy', $doctor->id) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Delete {{ $doctor->user->name }} and their account?')">
                                                    Delete
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">
                                        No doctor data available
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
