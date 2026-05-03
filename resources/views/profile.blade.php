@extends('layout')

@section('title', 'Profile')

@section('content')
<div class="container py-5">
    <div class="row align-items-center">
        <div class="col-md-4 text-center mb-4">
            <img src="{{ asset('images/foto_ncipp.jpg') }}" alt="Foto Profil" class="img-fluid rounded-circle shadow" style="width: 250px; height: 250px; object-fit: cover;">
        </div>
        <div class="col-md-8">
            <h1 class="display-5 fw-bold">Iqlyma Auliya Nashifa</h1>
            <h4 class="text-primary">Mahasiswi Teknologi Informasi</h4>
            <hr>
            <p class="lead">Selamat datang di blog pribadi saya! Saya adalah mahasiswi semester 4 Program Studi Teknologi Informasi di Universitas Islam Negeri Salatiga. Blog ini saya dedikasikan untuk berbagi catatan kuliah, proyek pemrograman, serta opini mengenai perkembangan teknologi.</p>
            <p>Saya memiliki ketertarikan pada bidang <strong>pengembangan web, Cybersecurity, dan UI/UX design</strong>. Melalui ncippblog, saya ingin menginspirasi teman-teman mahasiswa lain untuk terus belajar dan berkontribusi di dunia digital.</p>
            <div class="mt-4">
                <h5>📌 Pendidikan</h5>
                <ul>
                    <li>S1 Teknologi Informasi - Universitas Islam Negeri Salatiga (2024 - sekarang)</li>
                    <li>IPK 3.94/4.00</li>
                </ul>
                <h5>🏆 Sertifikasi</h5>
                <ul>
                    <li>Belajar Dasar Pemrograman Web - Dicoding</li>
                    <li>Introduction to Cybersecurity - Cisco</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection