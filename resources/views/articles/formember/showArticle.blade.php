@extends('layouts.member')

@section('title', $article->title)

@section('content')

    <div class="mb-4">

        <a href="{{ route('member.articles') }}" class="btn btn-outline-secondary">

            ← Back

        </a>

    </div>

    <div class="card border-0 shadow rounded-4 overflow-hidden">

        {{-- Article Image --}}

        @if($article->image)

            <img src="{{ asset('storage/' . $article->image) }}" class="card-img-top" style="height:400px; object-fit:cover;">

        @endif

        <div class="card-body p-5">

            <h1 class="fw-bold mb-3">

                {{ $article->title }}

            </h1>

            <div class="mb-4 text-muted">

                <i class="fas fa-user me-2"></i>

                {{ $article->author->name }}

                <span class="mx-2">•</span>

                {{ $article->created_at->format('d M Y') }}

            </div>

            <hr>

            <div style="line-height:1.8;">

                {!! nl2br(e($article->content)) !!}

            </div>

        </div>

    </div>

@endsection
