@extends('layout')

@section('title', 'Edit Artikel')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1 class="section-title">Edit Artikel</h1>
            <div class="card p-4 shadow-sm">
                <form action="{{ route('articles.update', $article->id) }}" method="POST" enctype="multipart/form-data" id="article-form">
                    @csrf
                    @method('PUT')

                    {{-- JUDUL --}}
                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $article->title) }}" required>
                        <div class="invalid-feedback" id="title-error"></div>
                    </div>

                    {{-- PILIHAN GAMBAR (URL / UPLOAD) --}}
                    <div class="mb-3">
                        <label class="form-label">Pilihan Gambar</label><br>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="image_type" id="image_type_url" value="url" 
                                {{ filter_var($article->image_url, FILTER_VALIDATE_URL) ? 'checked' : '' }}>
                            <label class="form-check-label" for="image_type_url">URL Gambar</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="image_type" id="image_type_file" value="file" 
                                {{ (!filter_var($article->image_url, FILTER_VALIDATE_URL) && $article->image_url) ? 'checked' : '' }}>
                            <label class="form-check-label" for="image_type_file">Upload File (ganti gambar)</label>
                        </div>
                    </div>

                    {{-- INPUT URL GAMBAR --}}
                    <div class="mb-3" id="url-input-group">
                        <label class="form-label">URL Gambar</label>
                        <input type="url" name="image_url" id="image_url" class="form-control" 
                            value="{{ old('image_url', $article->image_url) }}" placeholder="https://...">
                        <div class="invalid-feedback" id="url-error"></div>
                        @if(filter_var($article->image_url, FILTER_VALIDATE_URL))
                            <small class="text-muted">Gambar saat ini: <a href="{{ $article->image_url }}" target="_blank">Lihat</a></small>
                        @endif
                    </div>

                    {{-- INPUT UPLOAD FILE GAMBAR --}}
                    <div class="mb-3 d-none" id="file-input-group">
                        <label class="form-label">Pilih File Gambar Baru (max 2MB)</label>
                        <input type="file" name="image_file" id="image_file" class="form-control" accept="image/*">
                        <div class="invalid-feedback" id="file-error"></div>
                        @if(!filter_var($article->image_url, FILTER_VALIDATE_URL) && $article->image_url)
                            <small class="text-muted">Gambar saat ini: <img src="{{ $article->image_url }}" width="100" class="img-thumbnail"></small>
                        @endif
                    </div>

                    {{-- RINGKASAN --}}
                    <div class="mb-3">
                        <label class="form-label">Ringkasan</label>
                        <textarea name="summary" id="summary" class="form-control" rows="2" required>{{ old('summary', $article->summary) }}</textarea>
                        <div class="invalid-feedback" id="summary-error"></div>
                    </div>

                    {{-- KONTEN LENGKAP --}}
                    <div class="mb-3">
                        <label class="form-label">Konten Lengkap</label>
                        <textarea name="content" id="content" class="form-control" rows="6" required>{{ old('content', $article->content) }}</textarea>
                        <div class="invalid-feedback" id="content-error"></div>
                    </div>

                    {{-- TANGGAL TERBIT --}}
                    <div class="mb-3">
                        <label class="form-label">Tanggal Terbit</label>
                        <input type="date" name="published_date" id="published_date" class="form-control" 
                            value="{{ old('published_date', $article->published_date) }}" required>
                        <div class="invalid-feedback" id="date-error"></div>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Artikel</button>
                    <a href="{{ route('articles.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- JAVASCRIPT UNTUK TOGGLE INPUT GAMBAR DAN VALIDASI FORM --}}
<script>
    // Toggle tampilan antara input URL dan input file
    const radioUrl = document.getElementById('image_type_url');
    const radioFile = document.getElementById('image_type_file');
    const urlGroup = document.getElementById('url-input-group');
    const fileGroup = document.getElementById('file-input-group');

    function toggleImageInput() {
        if (radioUrl.checked) {
            urlGroup.classList.remove('d-none');
            fileGroup.classList.add('d-none');
            // Reset file input saat beralih ke URL
            document.getElementById('image_file').value = '';
        } else {
            urlGroup.classList.add('d-none');
            fileGroup.classList.remove('d-none');
            // Reset URL input saat beralih ke file
            document.getElementById('image_url').value = '';
        }
    }

    radioUrl.addEventListener('change', toggleImageInput);
    radioFile.addEventListener('change', toggleImageInput);
    toggleImageInput(); // set awal sesuai kondisi

    // VALIDASI FORM SEBELUM SUBMIT
    document.getElementById('article-form').addEventListener('submit', function(event) {
        let isValid = true;
        let errors = [];

        // Hapus semua kelas error sebelumnya
        document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        document.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');

        // Ambil nilai
        let title = document.getElementById('title').value.trim();
        let summary = document.getElementById('summary').value.trim();
        let content = document.getElementById('content').value.trim();
        let published_date = document.getElementById('published_date').value;
        let imageType = document.querySelector('input[name="image_type"]:checked').value;
        let imageUrl = document.getElementById('image_url').value.trim();
        let imageFile = document.getElementById('image_file').files[0];

        // Validasi judul
        if (title === '') {
            errors.push('Judul harus diisi!');
            document.getElementById('title').classList.add('is-invalid');
            document.getElementById('title-error').textContent = 'Judul harus diisi!';
            isValid = false;
        } else if (title.length < 5) {
            errors.push('Judul minimal 5 karakter!');
            document.getElementById('title').classList.add('is-invalid');
            document.getElementById('title-error').textContent = 'Judul minimal 5 karakter!';
            isValid = false;
        }

        // Validasi ringkasan
        if (summary === '') {
            errors.push('Ringkasan harus diisi!');
            document.getElementById('summary').classList.add('is-invalid');
            document.getElementById('summary-error').textContent = 'Ringkasan harus diisi!';
            isValid = false;
        } else if (summary.length < 10) {
            errors.push('Ringkasan minimal 10 karakter!');
            document.getElementById('summary').classList.add('is-invalid');
            document.getElementById('summary-error').textContent = 'Ringkasan minimal 10 karakter!';
            isValid = false;
        }

        // Validasi konten
        if (content === '') {
            errors.push('Konten harus diisi!');
            document.getElementById('content').classList.add('is-invalid');
            document.getElementById('content-error').textContent = 'Konten harus diisi!';
            isValid = false;
        } else if (content.length < 20) {
            errors.push('Konten minimal 20 karakter!');
            document.getElementById('content').classList.add('is-invalid');
            document.getElementById('content-error').textContent = 'Konten minimal 20 karakter!';
            isValid = false;
        }

        // Validasi tanggal
        if (published_date === '') {
            errors.push('Tanggal terbit harus diisi!');
            document.getElementById('published_date').classList.add('is-invalid');
            document.getElementById('date-error').textContent = 'Tanggal terbit harus diisi!';
            isValid = false;
        }

        // Validasi gambar berdasarkan pilihan
        if (imageType === 'url') {
            if (imageUrl !== '' && !imageUrl.match(/^https?:\/\/.+\..+/)) {
                errors.push('URL gambar tidak valid! (harus http:// atau https://)');
                document.getElementById('image_url').classList.add('is-invalid');
                document.getElementById('url-error').textContent = 'URL tidak valid!';
                isValid = false;
            }
        } else if (imageType === 'file') {
            if (imageFile) {
                const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
                if (!allowedTypes.includes(imageFile.type)) {
                    errors.push('File harus berupa gambar (JPG, PNG, GIF)');
                    document.getElementById('image_file').classList.add('is-invalid');
                    document.getElementById('file-error').textContent = 'Harus file gambar!';
                    isValid = false;
                } else if (imageFile.size > 2 * 1024 * 1024) {
                    errors.push('Ukuran file maksimal 2MB!');
                    document.getElementById('image_file').classList.add('is-invalid');
                    document.getElementById('file-error').textContent = 'Maksimal 2MB!';
                    isValid = false;
                }
            }
        }

        // Jika tidak valid, batalkan submit dan tampilkan alert
        if (!isValid) {
            event.preventDefault();
            alert('❌ Error:\n' + errors.join('\n'));
        }
    });
</script>
@endsection