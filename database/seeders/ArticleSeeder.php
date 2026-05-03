<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run()
    {
        $articles = [
            [
                'title' => 'Pengenalan Machine Learning untuk Pemula',
                'summary' => 'Memahami konsep dasar ML dan implementasinya dalam proyek sederhana.',
                'content' => 'Machine Learning adalah cabang dari kecerdasan buatan yang memungkinkan sistem belajar dari data. Artikel ini membahas algoritma dasar seperti regresi linear, klasifikasi, serta contoh menggunakan Python. Cocok untuk mahasiswa TI yang baru mulai.',
                'published_date' => '2025-04-02',
                'image_url' => 'https://picsum.photos/id/0/400/250'
            ],
            [
                'title' => 'Tips Menjaga Produktivitas saat Kuliah Daring',
                'summary' => 'Strategi time management dan tools yang membantu mahasiswa IT.',
                'content' => 'Kuliah daring membutuhkan disiplin tinggi. Gunakan teknik Pomodoro, aplikasi Trello, dan atur workspace yang nyaman. Jangan lupa istirahat dan olahraga ringan untuk menjaga fokus.',
                'published_date' => '2025-03-25',
                'image_url' => 'https://picsum.photos/id/26/400/250'
            ],
            [
                'title' => 'Review Framework Laravel untuk Pemula',
                'summary' => 'Keunggulan Laravel dan pengalaman pertama membuat web.',
                'content' => 'Laravel memiliki fitur bawaan seperti routing, migration, dan blade template. Dalam artikel ini saya bagikan pengalaman membuat blog sederhana hanya dalam 2 jam. Sangat direkomendasikan untuk project akhir semester.',
                'published_date' => '2025-03-18',
                'image_url' => 'https://picsum.photos/id/91/400/250'
            ],
            [
                'title' => 'Membangun Personal Branding sebagai Mahasiswa IT',
                'summary' => 'Pentingnya portofolio dan media sosial profesional.',
                'content' => 'Personal branding membantu Anda dikenal di industri. Mulai dengan membuat LinkedIn, GitHub, dan blog teknis. Tunjukkan proyek-proyek yang pernah dikerjakan serta sertifikasi yang didapat.',
                'published_date' => '2025-04-10',
                'image_url' => 'https://picsum.photos/id/1/400/250'
            ],
            [
                'title' => 'Dasar-Dasar Cyber Security',
                'summary' => 'Melindungi data pribadi di era digital.',
                'content' => 'Keamanan siber penting dipahami oleh setiap mahasiswa IT. Materi mencakup enkripsi, otentikasi dua faktor, dan cara mengenali phishing. Artikel ini juga memberikan rekomendasi tools open source.',
                'published_date' => '2025-04-05',
                'image_url' => 'https://picsum.photos/id/22/400/250'
            ],
            [
                'title' => 'UI/UX Design dengan Figma',
                'summary' => 'Panduan cepat membuat prototipe aplikasi.',
                'content' => 'Figma adalah alat desain kolaboratif yang populer. Belajar membuat wireframe, prototyping, dan design system. Artikel ini ditujukan untuk mahasiswa yang ingin mendalami front-end atau menjadi UI/UX designer.',
                'published_date' => '2025-03-28',
                'image_url' => 'https://picsum.photos/id/169/400/250'
            ]
        ];

        foreach ($articles as $article) {
            Article::create($article);
        }
    }
}