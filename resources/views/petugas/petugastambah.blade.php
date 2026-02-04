@extends('layouts.app')

@section('title', 'Tambah Petugas')

@section('content')
<div class="container-fluid px-4">

    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <div class="card-header bg-white">
            <h5 class="mb-0">Tambah Data Petugas</h5>
        </div>

        <div class="card-body p-4">

            <a href="/petugas" class="btn btn-secondary mb-4">
                ← Kembali
            </a>

            <form action="/petugas/petugastambah_aksi" method="post">
                @csrf

                <div class="mb-3">
                    <label class="form-label">NIP</label>
                    <input type="text"
                           class="form-control"
                           name="nip"
                           required
                           placeholder="Masukkan NIP Petugas">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Petugas</label>
                    <input type="text"
                           class="form-control"
                           name="namapetugas"
                           required
                           placeholder="Masukkan Nama Petugas">
                </div>

                <div class="mb-3">
                    <label class="form-label">HP Petugas</label>
                    <input type="text"
                           class="form-control"
                           name="hp_petugas"
                           required
                           placeholder="Masukkan Nomor HP Petugas">
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Data
                </button>
            </form>

        </div>
    </div>

</div>
@endsection
