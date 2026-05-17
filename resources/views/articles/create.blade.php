@extends('layout')

@section('title', 'Tambah Artikel')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1 class="section-title">Tulis Artikel Baru</h1>
            <div class="card p-4 shadow-sm">
                {{-- Penting: tambahkan enctype agar bisa upload file --}}
                <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data" id="article-form">
                    @csrf
                    <div class="mb-3">
                        <label>Judul</label>
                        <input type="text" name="title" id="title" class="form-control" required>
                        <div class="invalid-feedback" id="title-error"></div>
                    </div>

                    <div class="mb-3">
                        <label>Pilihan Gambar</label><br>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="image_type" id="image_type_url" value="url" checked>
                            <label class="form-check-label" for="image_type_url">URL Gambar</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="image_type" id="image_type_file" value="file">
                            <label class="form-check-label" for="image_type_file">Upload File</label>
                        </div>
                    </div>

                    <div class="mb-3" id="url-input-group">
                        <label>URL Gambar (opsional)</label>
                        <input type="url" name="image_url" id="image_url" class="form-control" placeholder="https://...">
                        <div class="invalid-feedback" id="url-error"></div>
                    </div>

                    <div class="mb-3 d-none" id="file-input-group">
                        <label>Pilih File Gambar (opsional, max 2MB)</label>
                        <input type="file" name="image_file" id="image_file" class="form-control" accept="image/*">
                        <div class="invalid-feedback" id="file-error"></div>
                    </div>

                    <div class="mb-3">
                        <label>Ringkasan</label>
                        <textarea name="summary" id="summary" class="form-control" rows="2" required></textarea>
                        <div class="invalid-feedback" id="summary-error"></div>
                    </div>

                    <div class="mb-3">
                        <label>Konten Lengkap</label>
                        <textarea name="content" id="content" class="form-control" rows="6" required></textarea>
                        <div class="invalid-feedback" id="content-error"></div>
                    </div>

                    <div class="mb-3">
                        <label>Tanggal Terbit</label>
                        <input type="date" name="published_date" id="published_date" class="form-control" required>
                        <div class="invalid-feedback" id="date-error"></div>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Artikel</button>
                    <a href="{{ route('articles.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- JavaScript untuk validasi frontend dan toggle input gambar --}}
<script>
    // Toggle tampilan input URL atau file
    const radioUrl = document.getElementById('image_type_url');
    const radioFile = document.getElementById('image_type_file');
    const urlGroup = document.getElementById('url-input-group');
    const fileGroup = document.getElementById('file-input-group');

    function toggleImageInput() {
        if (radioUrl.checked) {
            urlGroup.classList.remove('d-none');
            fileGroup.classList.add('d-none');
        } else {
            urlGroup.classList.add('d-none');
            fileGroup.classList.remove('d-none');
        }
    }

    radioUrl.addEventListener('change', toggleImageInput);
    radioFile.addEventListener('change', toggleImageInput);
    toggleImageInput(); // set awal

    // Fungsi validasi form
    document.getElementById('article-form').addEventListener('submit', function(event) {
        let isValid = true;
        let errors = [];

        // Hapus semua pesan error sebelumnya
        document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        document.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');

        // Ambil nilai input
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
                errors.push('URL gambar tidak valid! (harus diawali http:// atau https://)');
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

        // Jika tidak valid, batalkan submit
        if (!isValid) {
            event.preventDefault();
            // Tampilkan ringkasan error di alert (opsional)
            alert('❌ Error:\n' + errors.join('\n'));
        }
    });
</script>
@endsection