
@extends('layouts.app')

@section('content')
    <h3>Daftar Kategori</h3>

    {{-- PEMBERITAHUAN: Menampilkan pesan sukses dari Controller --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- PEMBERITAHUAN: Tombol untuk menambah kategori --}}
    <a href="{{ route('categories.create') }}" class="btn btn-primary mb-3">+ Tambah Kategori</a>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            {{-- Loop Data Kategori --}}
            @forelse($categories as $category)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $category->name }}</td>
                    <td>
                        <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        {{-- PEMBERITAHUAN: Form untuk menghapus kategori --}}
                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">Data kategori tidak tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
