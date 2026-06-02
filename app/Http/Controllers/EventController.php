<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Wajib dipanggil untuk mengelola file gambar

class EventController extends Controller
{
    // [Fungsi P8] Menampilkan halaman utama Manajemen Acara
    public function index()
    {
        $events = Event::with('category')->latest()->get();
        return view('event_index', compact('events'));
    }

    // [Fungsi P8] Menampilkan halaman form tambah
    public function create()
    {
        $categories = Category::all();
        return view('event_create', compact('categories'));
    }

    // FUNGSI STORE: Penyimpanan Data + Media Baru
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'title' => 'required',
            'event_date' => 'required',
            'location' => 'required',
            'quota' => 'required|integer|min:1|max:99999',
            'description' => 'required',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png|max:2048' // Validasi keamanan file
        ]);

        $data = $request->all();

        // Jika user melampirkan file gambar, simpan aset fisik ke hardisk public
        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        Event::create($data);
        return redirect('/events')->with('success', 'Acara dan Poster berhasil dipublikasi!');
    }

    // FUNGSI EDIT: Menampilkan form edit dengan data lama
    public function edit(Event $event)
    {
        $categories = Category::all(); // Membawa data relasi untuk dropdown
        return view('event_edit', compact('event', 'categories'));
    }

    // FUNGSI UPDATE: Menyimpan Perubahan & Algoritma Garbage Collection
    public function update(Request $request, Event $event)
    {
        $request->validate([
            'category_id' => 'required',
            'title' => 'required',
            'event_date' => 'required',
            'location' => 'required',
            'quota' => 'required|integer|min:1|max:99999',
            'description' => 'required',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->all();

        // Jika panitia memilih file poster yang baru...
        if ($request->hasFile('poster')) {
            // [GARBAGE COLLECTION] Hancurkan fisik poster lama jika ada!
            if ($event->poster) {
                Storage::disk('public')->delete($event->poster);
            }
            // Setelah yang lama hancur, barulah simpan poster barunya
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        $event->update($data);
        return redirect('/events')->with('success', 'Data Acara sukses diperbarui!');
    }

    // FUNGSI DELETE: Pemusnahan Data Total & Garbage Collection
    public function destroy(Event $event)
    {
        // [GARBAGE COLLECTION] Hancurkan fisik poster terlebih dahulu!
        if ($event->poster) {
            Storage::disk('public')->delete($event->poster);
        }

        // Setelah fisiknya musnah dari server, barulah hapus datanya dari Database
        $event->delete();
        return redirect('/events')->with('success', 'Acara dan fisik posternya telah dimusnahkan!');
    }
}