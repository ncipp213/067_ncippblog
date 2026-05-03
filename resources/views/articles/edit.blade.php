@extends('layout')

@section('title', 'Edit Artikel')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1 class="section-title">Edit Artikel</h1>
            <div class="card p-4 shadow-sm">
                <form action="{{ route('articles.update', $article->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label>Judul</label>
                        <input type="text" name="title" class="form-control" value="{{ $article->title }}" required>
                    </div>
                    <div class="mb-3">
                        <label>URL Gambar</label>
                        <input type="url" name="image_url" class="form-control" value="{{ $article->image_url }}">
                    </div>
                    <div class="mb-3">
                        <label>Ringkasan</label>
                        <textarea name="summary" class="form-control" rows="2" required>{{ $article->summary }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label>Konten Lengkap</label>
                        <textarea name="content" class="form-control" rows="6" required>{{ $article->content }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label>Tanggal Terbit</label>
                        <input type="date" name="published_date" class="form-control" value="{{ $article->published_date }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Artikel</button>
                    <a href="{{ route('articles.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection