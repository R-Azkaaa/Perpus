<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use App\Models\Kategori;

class BookController extends Controller
{
    // Menampilkan semua buku
public function index(Request $request)
{
    $query = Book::with('kategori');

    if ($request->has('search') && $request->search != '') {
        $search = $request->search;
        $query->where('title', 'like', "%{$search}%")
              ->orWhere('author', 'like', "%{$search}%");
    }

    $books = $query->get();

    return view('books.index', compact('books'));
}




    // Form tambah buku
public function create()
{
    $kategoris = Kategori::all(); // ambil semua kategori
    return view('books.create', compact('kategoris'));
}
    // Simpan data buku baru
public function store(Request $request)
{
    // Validasi input
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'author' => 'required|string|max:255',
        'kategori_id' => 'nullable|exists:kategoris,id',
        'stock' => 'required|integer|min:0',
        'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
    ]);

    // Inisialisasi path file (default null)
    $filePath = null;

    // Cek jika ada file diupload
    if ($request->hasFile('file')) {
        $filePath = $request->file('file')->store('uploads', 'public');
    }

    // Simpan ke database
    Book::create([
        'title' => $request->title,
        'author' => $request->author,
        'kategori_id' => $request->kategori_id,
        'stock' => $request->stock,
        'file_path' => $filePath,
    ]);

    return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan!');
}


    // Form edit buku
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    // Update data buku
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'stock' => 'required|integer|min:0',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('cover_image')) {
            $filename = time() . '.' . $request->cover_image->extension();
            $request->cover_image->move(public_path('covers'), $filename);
            $validated['cover_image'] = $filename;
        }

        $book->update($validated);

        return redirect()->route('books.index')->with('success', 'Data buku berhasil diperbarui.');
    }

    // Hapus buku
    public function destroy(Book $book)
    {
        if ($book->cover_image && file_exists(public_path('covers/' . $book->cover_image))) {
            unlink(public_path('covers/' . $book->cover_image));
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus.');
    }
}
