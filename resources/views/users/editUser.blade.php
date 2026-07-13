@extends('layouts.adminlte4')
@section('title', 'Edit User')
@section('sidebar-users', 'active')
@section('content')

    <div class="app-content-header">
        <div class="container-fluid">
            <h1>Edit User</h1>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('users.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" value="{{ $user->name }}">
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="{{ $user->email }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label>Role</label>
                            <select name="role" class="form-control">
                                <option value="doctor" {{ $user->role == 'doctor' ? 'selected' : '' }}>
                                    Doctor
                                </option>
                                <option value="member" {{ $user->role == 'member' ? 'selected' : '' }}>
                                    Member
                                </option>
                            </select>
                        </div>

                        <button class="btn btn-success">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
