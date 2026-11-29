@extends('layouts.master')

@section('content')
<h1>Daftar Kategori</h1>
@if (session('message'))
<div class="alert alert-success">{{ session('message') }}</div>
@endif
<div class="card mt-3">
    <div class="card-header">
        Produk Kami
    </div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama Kategori</th>
                    <th scope="col">Deskripsi</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategori as $item)
                <tr>
                    <th scope="row">{{ ($kategori->perPage() * ($kategori->currentPage() - 1)) + $loop->iteration }}</th>
                    <td>{{ $item->category_name }}</td>
                    <td>{{ $item->description }}</td>
                    <td>
                        <a href="/category/{{ $item->id_category }}/edit" class="btn btn-warning">Edit</a>
                        <form action="/category/{{ $item->id_category }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">Data yang anda cari tidak ada</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div>
            Halaman : {{ $kategori->currentPage() }} <br />
            Jumlah Data : {{ $kategori->total() }} <br />
            Data Per Halaman : {{ $kategori->perPage() }} <br />
            {{ $kategori->links() }}
        </div>
    </div>
</div>
@endsection