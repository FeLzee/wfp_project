@extends('layouts.adminlte4')
@section('title', 'Add Article')
@section('sidebar-articles', 'active')
@section('content')

    <div class="app-content-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="mb-0">Add Article</h1>
                <a href="{{ route('articles.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Article Information</h3>
                    </div>

                    <div class="card-body">

                        {{-- Title --}}
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title') }}"
                                placeholder="Enter article title">
                        </div>

                        {{-- Content --}}
                        <div class="mb-3">
                            <label class="form-label">Content</label>
                            <textarea name="content" rows="8" class="form-control"
                                placeholder="Enter article content">{{ old('content') }}</textarea>
                        </div>

                        {{-- Image --}}
                        <div class="mb-3">
                            <label class="form-label">Article Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary"> Save Article</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
