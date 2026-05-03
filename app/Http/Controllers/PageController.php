<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        // Data untuk carousel
        $slides = [
            (object)['title' => 'Selamat Datang di ncippblog', 'desc' => 'Platform berbagi pengetahuan dan pengalaman sebagai mahasiswi Teknologi Informasi.', 'image' => 'https://picsum.photos/id/20/1600/500'],
            (object)['title' => 'Eksplorasi Dunia Digital', 'desc' => 'Tulisan tentang programming, UI/UX, dan tren teknologi terkini.', 'image' => 'https://picsum.photos/id/26/1600/500'],
            (object)['title' => 'Belajar & Berbagi', 'desc' => 'Catatan kuliah, proyek, dan insight dari perkuliahan.', 'image' => 'https://picsum.photos/id/169/1600/500'],
        ];

        // Data artikel (berita/card)
        $articles = [
            (object)['title' => 'Pengenalan Machine Learning untuk Pemula', 'summary' => 'Memahami konsep dasar ML dan implementasinya dalam proyek sederhana.', 'date' => '2 April 2025', 'image' => 'https://picsum.photos/id/0/400/250'],
            (object)['title' => 'Tips Menjaga Produktivitas saat Kuliah Daring', 'summary' => 'Strategi time management dan tools yang membantu mahasiswa IT.', 'date' => '25 Maret 2025', 'image' => 'https://picsum.photos/id/26/400/250'],
            (object)['title' => 'Review Framework Laravel untuk Pemula', 'summary' => 'Keunggulan Laravel dan pengalaman pertama membuat web.', 'date' => '18 Maret 2025', 'image' => 'https://picsum.photos/id/91/400/250'],
        ];

        return view('home', compact('slides', 'articles'));
    }

    public function profile()
    {
        return view('profile');
    }

    public function articles()
    {
        $articles = [
            (object)['title' => 'Membangun Personal Branding sebagai Mahasiswa IT', 'summary' => 'Pentingnya portofolio dan media sosial profesional.', 'date' => '10 April 2025', 'image' => 'https://picsum.photos/id/1/400/250'],
            (object)['title' => 'Dasar-Dasar Cyber Security', 'summary' => 'Melindungi data pribadi di era digital.', 'date' => '5 April 2025', 'image' => 'https://picsum.photos/id/22/400/250'],
            (object)['title' => 'UI/UX Design dengan Figma', 'summary' => 'Panduan cepat membuat prototipe aplikasi.', 'date' => '28 Maret 2025', 'image' => 'https://picsum.photos/id/169/400/250'],
        ];
        return view('articles', compact('articles'));
    }

    public function contact()
    {
        return view('contact');
    }
}