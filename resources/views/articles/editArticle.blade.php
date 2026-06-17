@extends('layouts.adminlte4')
@section('title', 'Edit Article')
@section('sidebar-articles', 'active')
@section('content')

    <div class="app-content-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="mb-0">Edit Article</h1>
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

            <form action="{{ route('articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Article Information</h3>
                    </div>

                    <div class="card-body">

                        {{-- Author --}}
                        <div class="mb-3">
                            <label class="form-label">Author</label>
                            <input type="text" class="form-control" value="{{ $article->author->name }}" readonly>
                        </div>

                        {{-- Title --}}
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control"
                                value="{{ old('title', $article->title) }}">
                        </div>

                        {{-- Content --}}
                        <div class="mb-3">
                            <label class="form-label">Content</label>
                            <textarea name="content" rows="8"
                                class="form-control">{{ old('content', $article->content) }}</textarea>
                        </div>

                        {{-- Current Image --}}
                        @if($article->image)
                            <div class="mb-3">
                                <label class="form-label">Current Image</label>
                                <br>
                                <img src="{{ asset('storage/' . $article->image) }}" width="250" class="img-thumbnail">
                            </div>
                        @endif

                        {{-- Change Image --}}
                        <div class="mb-3">
                            <label class="form-label">Change Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Update Article</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
