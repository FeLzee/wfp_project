@extends('layouts.adminlte4')
@section('title', 'Article Detail')
@section('sidebar-articles', 'active')
@section('content')

    <div class="app-content-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <h1>Article Information</h1>
                <a href="{{ route('articles.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <div class="row">

                        {{-- Article Image --}}
                        <div class="col-md-4 text-center">
                            @if($article->image)
                                <img src="{{ asset('storage/' . $article->image) }}" class="img-fluid rounded shadow"
                                    style="max-height:350px">
                            @else
                                <img src="https://via.placeholder.com/300x300?text=No+Image" class="img-fluid rounded shadow">
                            @endif
                        </div>

                        {{-- Article Information --}}
                        <div class="col-md-8">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="200">Title</th>
                                    <td>{{ $article->title }}</td>
                                </tr>

                                <tr>
                                    <th>Author</th>
                                    <td>{{ $article->author->name }}</td>
                                </tr>

                                <tr>
                                    <th>Created At</th>
                                    <td>{{ $article->created_at->format('d M Y H:i') }}</td>
                                </tr>

                                <tr>
                                    <th>Content</th>
                                    <td>{{ $article->content }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
