@extends('layouts.app')

@section('title', 'Tambah Penerbit')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-semibold">Tambah Data Penerbit</h5>
            </div>

            <div class="card-body">
                <a href="/penerbit" class="btn btn-secondary mb-3">← Kembali</a>

                <form action="/penerbit/penerbittambah_aksi" method="post">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Penerbit</label>
                        <input type="text" name="namapenerbit" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kota</label>
                        <input type="text" name="kota" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">ISBN</label>
                        <input type="text" name="isbn" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Simpan Data
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection
