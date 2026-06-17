@extends('layouts.member')
@section('title', 'Health Articles')
@section('content')

    <div class="mb-5">
        <h1 class="fw-bold"> Health Articles</h1>
        <p class="text-muted">
            Read useful health information from our doctors.
        </p>

    </div>
    {{-- Search Bar --}}
    <form action="{{ route('member.articles') }}" method="GET" class="mb-4">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search article title..."
                value="{{ request('search') }}">

            <button class="btn btn-primary" type="submit">Search</button>
        </div>
    </form>

    {{-- Article Cards --}}
    <div class="row g-4">
        @forelse($articles as $article)
            <div class="col-md-4">
                <div class="card border-0 shadow rounded-4 h-100">
                    @if($article->image)
                        <img src="{{ asset('storage/' . $article->image) }}" class="card-img-top"
                            style="height:220px; object-fit:cover;">
                    @else
                        <img src="https://via.placeholder.com/600x400?text=No+Image" class="card-img-top"
                            style="height:220px; object-fit:cover;">
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h5 class="fw-bold">{{ $article->title }}</h5>
                        <p class="text-muted mb-4">By {{ $article->author->name }}</p>
                        <div class="mt-auto">
                            <a href="{{ route('member.articles.show', $article->id) }}" class="btn btn-primary w-100 rounded-pill">
                                Read More
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    No articles found.
                </div>
            </div>
        @endforelse
    </div>
@endsection
