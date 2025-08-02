@extends('layouts.app')

@section('content')
    <div class="max-w-md mx-auto mt-10 bg-white p-6 rounded shadow">
        <h2 class="text-xl font-semibold mb-4">✏️ Edit Buku</h2>

        <form action="{{ route('books.update', $book->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block mb-1">Judul Buku</label>
                <input type="text" name="title" value="{{ $book->title }}" class="w-full border px-3 py-2 rounded"
                    required>
            </div>

            <div class="mb-4">
                <label class="block mb-1">Penulis</label>
                <input type="text" name="author" value="{{ $book->author }}" class="w-full border px-3 py-2 rounded"
                    required>
            </div>

            <div class="mb-4">
                <label class="block mb-1">Kategori</label>
                <input type="text" name="category" value="{{ $book->category }}" class="w-full border px-3 py-2 rounded"
                    required>
            </div>

            <div class="mb-4">
                <label class="block mb-1">Stok</label>
                <input type="number" name="stock" value="{{ $book->stock }}" class="w-full border px-3 py-2 rounded"
                    required>
            </div>

            <div class="flex justify-between items-center">
                <a href="{{ route('books.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
