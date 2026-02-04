@extends('layouts.app')

@section('title', 'Tambah Penulis')

@section('content')
<div class="container-fluid px-4">

    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <div class="card-header bg-white">
            <h5 class="mb-0">Tambah Data Penulis</h5>
        </div>

        <div class="card-body p-4">

            <a href="/penulis" class="btn btn-secondary mb-4">
                ← Kembali
            </a>

            <form action="/penulis/penulistambah_aksi" method="post">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Penulis</label>
                    <input type="text"
                           class="form-control"
                           name="namapenulis"
                           required
                           placeholder="Masukkan Nama Penulis">
                </div>

                <div class="mb-3">
                    <label class="form-label">HP Penulis</label>
                    <input type="text"
                           class="form-control"
                           name="hppenulis"
                           required
                           placeholder="Masukkan Nomor HP Penulis">
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Data
                </button>
            </form>

        </div>
    </div>

</div>
@endsection
