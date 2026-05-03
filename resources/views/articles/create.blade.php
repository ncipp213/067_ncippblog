@extends('layout')

@section('title', 'Tambah Artikel')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1 class="section-title">Tulis Artikel Baru</h1>
            <div class="card p-4 shadow-sm">
                <form action="{{ route('articles.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Judul</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>URL Gambar (opsional)</label>
                        <input type="url" name="image_url" class="form-control" placeholder="https://...">
                    </div>
                    <div class="mb-3">
                        <label>Ringkasan</label>
                        <textarea name="summary" class="form-control" rows="2" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Konten Lengkap</label>
                        <textarea name="content" class="form-control" rows="6" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Tanggal Terbit</label>
                        <input type="date" name="published_date" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Artikel</button>
                    <a href="{{ route('articles.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection