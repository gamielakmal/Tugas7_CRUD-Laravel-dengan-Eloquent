@extends('layouts.app')

@section('title', 'Tambah Siswa')

@section('content')
<div class="container-fluid px-4">

    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <div class="card-header bg-white">
            <h5 class="mb-0">Tambah Data Siswa</h5>
        </div>

        <div class="card-body">

            <a href="/siswa" class="btn btn-secondary mb-4">
                ← Kembali
            </a>

            <form action="/siswa/siswatambah_aksi" method="post">
                @csrf

                <div class="mb-3">
                    <label class="form-label">NIS</label>
                    <input type="text" class="form-control" name="nis" required placeholder="Masukkan NIS">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" class="form-control" name="nama" required placeholder="Masukkan Nama">
                </div>

                <div class="mb-3">
                    <label class="form-label">Kelas</label>
                    <input type="text" class="form-control" name="kelas" required placeholder="Contoh: X RPL A">
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea class="form-control" name="alamat" rows="3" required placeholder="Masukkan Alamat"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">HP</label>
                    <input type="text" class="form-control" name="hp" required placeholder="08xxxxxxxxxx">
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Data
                </button>

            </form>

        </div>
    </div>

</div>
@endsection
