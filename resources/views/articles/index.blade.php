@extends('layout')

@section('title', 'All Articles')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="section-title m-0">Manajemen Artikel</h1>

        {{-- Tombol Tambah Artikel hanya untuk user yang login --}}
        @auth
            <a href="{{ route('articles.create') }}" class="btn btn-primary">+ Tambah Artikel</a>
        @endauth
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

                            {{-- Tombol Edit dan Hapus hanya untuk user yang login --}}
                            @auth
                                <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                <form action="{{ route('articles.destroy', $article->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                </form>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <p>Belum ada artikel. 
            @auth
                <a href="{{ route('articles.create') }}">Buat artikel pertama</a>
            @else
                Silakan login untuk menulis artikel.
            @endauth
            </p>
        </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $articles->links() }}
    </div>
</div>
@endsection