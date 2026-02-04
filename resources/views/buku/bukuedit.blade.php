@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
<div class="card" style="max-width:600px;margin:auto;">
    <div class="card-header">
        <h3>Edit Data Buku</h3>
    </div>

    <div class="card-body">
        <a href="/buku" class="btn btn-secondary mb-3">← Kembali</a>

        <form action="/buku/update" method="post">
            @csrf
            <input type="hidden" name="idbuku" value="{{ $buku->idbuku }}">

            <div class="mb-3">
                <label>Kode Buku</label>
                <input type="text" name="kodebuku" class="form-control" value="{{ $buku->kodebuku }}">
            </div>

            <div class="mb-3">
                <label>Judul</label>
                <input type="text" name="judul" class="form-control" value="{{ $buku->judul }}">
            </div>

            <div class="mb-3">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control" value="{{ $buku->stok }}">
            </div>

            <button class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection
