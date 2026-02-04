@extends('layouts.app')

@section('title', 'Manajemen Data Peminjaman')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Manajemen Data Peminjaman</h3>
    </div>
    <div class="card-body">

        <a href="/pinjam/pinjamtambah" class="btn btn-primary mb-4">
            + Tambah Peminjaman
        </a>

        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nama Siswa</th>
                    <th>Nama Petugas</th>
                    <th>Waktu Pinjam</th>
                    <th class="text-center" width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($datapinjam as $p)
                <tr>
                    <td>{{ $p->siswa->nama ?? '-' }}</td>
                    <td>{{ $p->petugas->namapetugas ?? '-' }}</td>
                    <td>{{ $p->waktupinjam }}</td>
                    <td class="text-center">
                        <a href="/pinjam/edit/{{ $p->idpinjam }}" class="btn btn-warning btn-sm">Edit</a>
                        <a href="/pinjam/hapus/{{ $p->idpinjam }}"
                           onclick="return confirm('Hapus data?')"
                           class="btn btn-danger btn-sm">Hapus</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>
@endsection
