@extends('layout')

@section('title', $article->title)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('articles.index') }}">Articles</a></li>
                    <li class="breadcrumb-item active">{{ $article->title }}</li>
                </ol>
            </nav>
            <h1 class="display-6 fw-bold">{{ $article->title }}</h1>
            <p class="text-muted">{{ \Carbon\Carbon::parse($article->published_date)->format('d F Y') }}</p>
            @if($article->image_url)
            <img src="{{ $article->image_url }}" class="img-fluid rounded my-3" alt="...">
            @endif
            <div class="mt-4 fs-5">
                {!! nl2br(e($article->content)) !!}
            </div>
            <div class="mt-5">
                <a href="{{ route('articles.index') }}" class="btn btn-secondary">← Kembali ke daftar</a>
                <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-warning">Edit</a>
            </div>
        </div>
    </div>
</div>
@endsection