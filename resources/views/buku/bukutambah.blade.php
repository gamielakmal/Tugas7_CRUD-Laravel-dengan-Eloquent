@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
<div class="card" style="max-width:600px;margin:auto;">
    <div class="card-header">
        <h3>Tambah Data Buku</h3>
    </div>

    <div class="card-body">
        <a href="/buku" class="btn btn-secondary mb-3">← Kembali</a>

        <form action="/buku/bukutambah_aksi" method="post">
            @csrf

            <div class="mb-3">
                <label>Kode Buku</label>
                <input type="text" name="kodebuku" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Judul</label>
                <input type="text" name="judul" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Penerbit</label>
                <select name="idpenerbit" class="form-control" required>
                    <option value="">-- Pilih Penerbit --</option>
                    @foreach($datapenerbit as $p)
                        <option value="{{ $p->idpenerbit }}">{{ $p->namapenerbit }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Penulis</label>
                <select name="idpenulis" class="form-control" required>
                    <option value="">-- Pilih Penulis --</option>
                    @foreach($datapenulis as $pn)
                        <option value="{{ $pn->idpenulis }}">{{ $pn->namapenulis }}</option>
                    @endforeach
                </select>
            </div>

            <button class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection
