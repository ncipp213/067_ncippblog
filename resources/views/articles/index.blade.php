@extends('layout')

@section('title', 'All Articles')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="section-title m-0">Manajemen Artikel</h1>
        <a href="{{ route('articles.create') }}" class="btn btn-primary">+ Tambah Artikel</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        @forelse($articles as $article)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                @if($article->image_url)
                <img src="{{ $article->image_url }}" class="card-img-top" style="height: 180px; object-fit: cover;">
                @else
                <img src="https://picsum.photos/id/1/400/200" class="card-img-top" style="height: 180px; object-fit: cover;">
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $article->title }}</h5>
                    <p class="card-text text-secondary">{{ Str::limit($article->summary, 100) }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">{{ \Carbon\Carbon::parse($article->published_date)->format('d M Y') }}</small>
                        <div>
                            <a href="{{ route('articles.show', $article->id) }}" class="btn btn-sm btn-outline-info">Detail</a>
                            <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                            <form action="{{ route('articles.destroy', $article->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <p>Belum ada artikel. <a href="{{ route('articles.create') }}">Buat artikel pertama</a></p>
        </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $articles->links() }}
    </div>
</div>
@endsection