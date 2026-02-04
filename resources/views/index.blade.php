@extends('layouts.app')

@section('title', 'Dashboard Perpustakaan')

@section('content')
<div class="container-fluid px-4">

    <h4 class="mb-3">Dashboard</h4>

    <div class="row g-3">

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">📚 Buku</h6>
                    <p class="card-text text-muted">
                        Kelola data buku perpustakaan
                    </p>
                    <a href="/buku" class="btn btn-sm btn-outline-primary">
                        Lihat Data
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">🧑‍🎓 Siswa</h6>
                    <p class="card-text text-muted">
                        Kelola data siswa
                    </p>
                    <a href="/siswa" class="btn btn-sm btn-outline-primary">
                        Lihat Data
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">🏢 Penerbit</h6>
                    <p class="card-text text-muted">
                        Kelola data penerbit
                    </p>
                    <a href="/penerbit" class="btn btn-sm btn-outline-primary">
                        Lihat Data
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">✍️ Penulis</h6>
                    <p class="card-text text-muted">
                        Kelola data penulis
                    </p>
                    <a href="/penulis" class="btn btn-sm btn-outline-primary">
                        Lihat Data
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">👮‍♂️ Petugas</h6>
                    <p class="card-text text-muted">
                        Kelola data petugas
                    </p>
                    <a href="/petugas" class="btn btn-sm btn-outline-primary">
                        Lihat Data
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">📁 Peminjaman</h6>
                    <p class="card-text text-muted">
                        Kelola data peminjaman
                    </p>
                    <a href="/pinjam" class="btn btn-sm btn-outline-primary">
                        Lihat Data
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
