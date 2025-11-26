<?php

namespace App\Http\Controllers;

use App\Models\Buku; // Ganti jadi Buku
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
    {
        $books = Buku::latest()->paginate(10);
        $totalBooks = Buku::sum('stok');
        $totalJudul = Buku::count();
        
        return view('dashboard', compact('books', 'totalBooks', 'totalJudul'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'isbn' => 'required|string|unique:buku,isbn', // Ganti jadi buku
            'jumlah_halaman' => 'required|integer|min:1',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Buku::create($validated);

        return redirect()->route('dashboard')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function edit(Buku $buku) // Ganti parameter jadi Buku $buku
    {
        return view('books.edit', compact('buku')); // Ganti jadi buku
    }

    public function update(Request $request, Buku $buku) // Ganti parameter
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'isbn' => 'required|string|unique:buku,isbn,' . $buku->id, // Ganti
            'jumlah_halaman' => 'required|integer|min:1',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('cover')) {
            if ($buku->cover) {
                Storage::disk('public')->delete($buku->cover);
            }
            $validated['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $buku->update($validated);

        return redirect()->route('dashboard')->with('success', 'Buku berhasil diupdate!');
    }

    public function destroy(Buku $buku) // Ganti parameter
    {
        if ($buku->cover) {
            Storage::disk('public')->delete($buku->cover);
        }
        
        $buku->delete();

        return redirect()->route('dashboard')->with('success', 'Buku berhasil dihapus!');
    }
}