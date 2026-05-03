@extends('layout')

@section('title', 'Articles')

@section('content')
<div class="container py-5">
    <h1 class="section-title">Semua Artikel</h1>
    <div class="row g-4">
        <!-- Artikel 1 -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <img src="https://picsum.photos/id/0/400/250" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Machine Learning">
                <div class="card-body">
                    <span class="badge bg-secondary mb-2">2 April 2025</span>
                    <h5 class="card-title">Pengenalan Machine Learning untuk Pemula</h5>
                    <p class="card-text">Memahami konsep dasar Machine Learning, jenis-jenis algoritma, dan bagaimana memulai belajar ML sebagai mahasiswa TI.</p>
                    <a href="#" class="btn btn-outline-primary rounded-pill">Read More →</a>
                </div>
            </div>
        </div>
        <!-- Artikel 2 -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <img src="https://picsum.photos/id/26/400/250" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Produktivitas">
                <div class="card-body">
                    <span class="badge bg-secondary mb-2">25 Maret 2025</span>
                    <h5 class="card-title">Tips Menjaga Produktivitas saat Kuliah Daring</h5>
                    <p class="card-text">Strategi manajemen waktu, aplikasi yang membantu, dan cara mengatasi burnout untuk mahasiswa IT.</p>
                    <a href="#" class="btn btn-outline-primary rounded-pill">Read More →</a>
                </div>
            </div>
        </div>
        <!-- Artikel 3 -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <img src="https://picsum.photos/id/91/400/250" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Laravel">
                <div class="card-body">
                    <span class="badge bg-secondary mb-2">18 Maret 2025</span>
                    <h5 class="card-title">Review Framework Laravel untuk Pemula</h5>
                    <p class="card-text">Keunggulan Laravel dibandingkan framework PHP lain, dan pengalaman pertama membuat web dengan Laravel.</p>
                    <a href="#" class="btn btn-outline-primary rounded-pill">Read More →</a>
                </div>
            </div>
        </div>
        <!-- Artikel 4 -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <img src="https://picsum.photos/id/1/400/250" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Personal Branding">
                <div class="card-body">
                    <span class="badge bg-secondary mb-2">10 April 2025</span>
                    <h5 class="card-title">Membangun Personal Branding sebagai Mahasiswa IT</h5>
                    <p class="card-text">Pentingnya portofolio, media sosial profesional, dan cara menonjol di dunia kerja digital.</p>
                    <a href="#" class="btn btn-outline-primary rounded-pill">Read More →</a>
                </div>
            </div>
        </div>
        <!-- Artikel 5 -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <img src="https://picsum.photos/id/22/400/250" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Cyber Security">
                <div class="card-body">
                    <span class="badge bg-secondary mb-2">5 April 2025</span>
                    <h5 class="card-title">Dasar-Dasar Cyber Security untuk Pemula</h5>
                    <p class="card-text">Melindungi data pribadi, mengenali ancaman siber, dan praktik keamanan sederhana untuk mahasiswa.</p>
                    <a href="#" class="btn btn-outline-primary rounded-pill">Read More →</a>
                </div>
            </div>
        </div>
        <!-- Artikel 6 -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <img src="https://picsum.photos/id/169/400/250" class="card-img-top" style="height: 200px; object-fit: cover;" alt="UI/UX">
                <div class="card-body">
                    <span class="badge bg-secondary mb-2">28 Maret 2025</span>
                    <h5 class="card-title">UI/UX Design dengan Figma</h5>
                    <p class="card-text">Panduan cepat membuat prototipe aplikasi, prinsip desain, dan studi kasus proyek tugas kuliah.</p>
                    <a href="#" class="btn btn-outline-primary rounded-pill">Read More →</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection