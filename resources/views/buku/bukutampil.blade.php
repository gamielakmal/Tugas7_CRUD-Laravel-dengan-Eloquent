@extends('layouts.app')

@section('title', 'Data Buku')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Manajemen Data Buku</h3>
    </div>

    <div class="card-body">
        <a href="/buku/bukutambah" class="btn btn-primary mb-4">
            + Tambah Buku
        </a>

        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Kode Buku</th>
                    <th>Judul</th>
                    <th>Penerbit</th>
                    <th>Penulis</th>
                    <th>Stok</th>
                    <th class="text-center" width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($databuku as $b)
                <tr>
                    <td>{{ $b->kodebuku }}</td>
                    <td>{{ $b->judul }}</td>
                    <td>{{ $b->penerbit->namapenerbit ?? '-' }}</td>
                    <td>{{ $b->penulis->namapenulis ?? '-' }}</td>
                    <td>{{ $b->stok }}</td>
                    <td class="text-center">
                        <a href="/buku/edit/{{ $b->idbuku }}" class="btn btn-warning btn-sm">Edit</a>
                        <a href="/buku/hapus/{{ $b->idbuku }}" 
                           onclick="return confirm('Yakin hapus data?')" 
                           class="btn btn-danger btn-sm">Hapus</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
