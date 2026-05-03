@extends('layout')

@section('title', 'Detail Pesan')

@section('content')
<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4>Pesan dari {{ $contact->name }}</h4>
        </div>
        <div class="card-body">
            <p><strong>Email:</strong> {{ $contact->email }}</p>
            <p><strong>Subjek:</strong> {{ $contact->subject ?? 'Tidak ada subjek' }}</p>
            <p><strong>Tanggal:</strong> {{ $contact->created_at->format('d F Y H:i') }}</p>
            <hr>
            <p><strong>Isi Pesan:</strong></p>
            <div class="p-3 bg-light rounded">
                {!! nl2br(e($contact->message)) !!}
            </div>
        </div>
        <div class="card-footer">
            <a href="{{ route('contacts.index') }}" class="btn btn-secondary">Kembali ke daftar</a>
            <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
            </form>
        </div>
    </div>
</div>
@endsection