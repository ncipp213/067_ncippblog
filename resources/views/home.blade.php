@extends('layout')

@section('title', 'Home')

@section('content')
    <!-- Hero Carousel -->
    <div id="homeCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://picsum.photos/id/20/1600/500" class="d-block w-100" style="height: 500px; object-fit: cover; filter: brightness(0.6);" alt="Slide 1">
                <div class="carousel-caption d-none d-md-block">
                    <h1 class="display-5 fw-bold">Selamat Datang di ncippblog</h1>
                    <p class="lead">Platform berbagi pengetahuan dan pengalaman sebagai mahasiswi Teknologi Informasi.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://picsum.photos/id/26/1600/500" class="d-block w-100" style="height: 500px; object-fit: cover; filter: brightness(0.6);" alt="Slide 2">
                <div class="carousel-caption d-none d-md-block">
                    <h1 class="display-5 fw-bold">Eksplorasi Dunia Digital</h1>
                    <p class="lead">Tulisan tentang programming, UI/UX, dan tren teknologi terkini.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://picsum.photos/id/169/1600/500" class="d-block w-100" style="height: 500px; object-fit: cover; filter: brightness(0.6);" alt="Slide 3">
                <div class="carousel-caption d-none d-md-block">
                    <h1 class="display-5 fw-bold">Belajar & Berbagi</h1>
                    <p class="lead">Catatan kuliah, proyek, dan insight dari perkuliahan.</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <!-- Preview Artikel (opsional) -->
    <div class="container py-5">
        <h2 class="section-title">Artikel Unggulan</h2>
        <div class="row g-4">
            @php
                $previewArticles = [
                    (object)['title' => 'Pengenalan Machine Learning untuk Pemula', 'summary' => 'Memahami konsep dasar ML dan implementasinya dalam proyek sederhana.', 'date' => '2 April 2025', 'image' => 'https://picsum.photos/id/0/400/250'],
                    (object)['title' => 'Tips Menjaga Produktivitas saat Kuliah Daring', 'summary' => 'Strategi time management dan tools yang membantu mahasiswa IT.', 'date' => '25 Maret 2025', 'image' => 'https://picsum.photos/id/26/400/250'],
                    (object)['title' => 'Review Framework Laravel untuk Pemula', 'summary' => 'Keunggulan Laravel dan pengalaman pertama membuat web.', 'date' => '18 Maret 2025', 'image' => 'https://picsum.photos/id/91/400/250'],
                ];
            @endphp
            @foreach($previewArticles as $art)
            <div class="col-md-4">
                <div class="card h-100">
                    <img src="{{ $art->image }}" class="card-img-top" style="height: 180px; object-fit: cover;">
                    <div class="card-body">
                        <span class="badge bg-secondary mb-2">{{ $art->date }}</span>
                        <h5 class="card-title">{{ $art->title }}</h5>
                        <p class="card-text text-secondary">{{ $art->summary }}</p>
                        <a href="{{ url('/articles') }}" class="btn btn-sm btn-outline-primary rounded-pill">Baca Selengkapnya →</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-5">
            <a href="{{ url('/articles') }}" class="btn btn-primary">Lihat Semua Artikel</a>
        </div>
    </div>
@endsection