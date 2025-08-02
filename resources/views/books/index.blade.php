@extends('layouts.app')

@section('content')
    <form method="GET" action="{{ route('books.index') }}" class="mb-4">
        <div class="flex items-center space-x-2">
            <input type="text" name="search" placeholder="Cari buku..." value="{{ request('search') }}"
                class="border border-gray-300 rounded px-4 py-2 w-full max-w-sm focus:outline-none focus:ring focus:border-blue-300">
            <button type="submit" class="bg-blue-600 text-black px-4 py-2 rounded hover:bg-blue-700">
                🔍 Cari
            </button>
        </div>
    </form>


    <div class="max-w-6xl mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">📚 Daftar Buku</h1>
            <a href="{{ route('books.create') }}" class="bg-blue-600 text-black px-4 py-2 rounded hover:bg-blue-700">
                ➕ Tambah Buku
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <table class="w-full table-auto border">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-4 py-2">Judul</th>
                    <th class="px-4 py-2">Penulis</th>
                    <th class="px-4 py-2">Kategori</th>
                    <th class="px-4 py-2">Stok</th>
                    <th class="px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    <tr class="text-center border-t">
                        <td class="px-4 py-2">{{ $book->title }}</td>
                        <td class="px-4 py-2">{{ $book->author }}</td>
                        <td class="px-4 py-2">{{ $book->kategori ? $book->kategori->nama : '-' }}</td>
                        <td class="px-4 py-2">{{ $book->stock }}</td>
                        <td class="px-4 py-2">
                            <div class="flex justify-center space-x-2">
                                <a href="{{ route('books.edit', $book->id) }}"
                                    class="bg-yellow-400 text-black px-3 py-1 rounded text-sm hover:bg-yellow-500">
                                    ✏️ Edit
                                </a>

                                <form action="{{ route('books.destroy', $book->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="bg-red-500 text-black px-3 py-1 rounded text-sm hover:bg-red-600">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">Tidak ada buku.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
