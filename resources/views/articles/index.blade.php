@extends('layouts.adminlte4')
@section('title', 'Articles')
@section('sidebar-articles', 'active')
@section('content')

    <div class="app-content-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <h1>Article List</h1>
                @if(auth()->user()->role == 'admin')
                    <a href="{{ route('articles.create') }}" class="btn btn-primary">
                        Add Article
                    </a>
                @endif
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
                    <form action="{{ route('articles.index') }}" method="GET" class="mb-3">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control"
                                placeholder="Search article title..." value="{{ request('search') }}">

                            <button class="btn btn-primary"  type="submit">Search</button>
                        </div>
                    </form>

                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($articles as $article)
                                <tr>
                                    <td>{{ $article->id }}</td>
                                    <td width="120">
                                        @if($article->image)
                                            <img src="{{ asset('storage/' . $article->image) }}" width="100">
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $article->title }}</td>
                                    <td>{{ $article->author->name }}</td>
                                    @if(auth()->user()->role == 'admin')
                                        <td>
                                            <a href="{{ route('articles.show', $article->id) }}"
                                                class="btn btn-info btn-sm">
                                                Detail
                                            </a>
                                            <a href="{{ route('articles.edit', $article->id) }}"
                                                class="btn btn-warning btn-sm">
                                                Edit
                                            </a>
                                            <form action="{{ route('articles.destroy', $article->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Delete article: {{ $article->title }} ?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">No articles available</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
