<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // Menampilkan daftar pesan (admin)
    public function index()
    {
        $contacts = Contact::latest()->paginate(10);
        return view('contacts.index', compact('contacts'));
    }

    // Menyimpan pesan dari form kontak
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email',
            'subject' => 'nullable|max:200',
            'message' => 'required|min:5',
        ]);

        Contact::create($request->all());

        return redirect()->back()->with('success', 'Pesan Anda telah terkirim. Terima kasih!');
    }

    // Menampilkan detail pesan (admin)
    public function show(string $id)
    {
        $contact = Contact::findOrFail($id);
        // Tandai sudah dibaca
        if (!$contact->is_read) {
            $contact->update(['is_read' => true]);
        }
        return view('contacts.show', compact('contact'));
    }

    // Menghapus pesan
    public function destroy(string $id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();
        return redirect()->route('contacts.index')->with('success', 'Pesan berhasil dihapus.');
    }
}