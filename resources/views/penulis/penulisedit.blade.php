@extends('layouts.app')

@section('title', 'Edit Penulis')

@section('content')
<div class="card" style="max-width:600px; margin:auto;">
    <div class="card-header">
        <h3>Edit Data Penulis</h3>
    </div>

    <div class="card-body">
        <a href="/penulis" class="btn btn-secondary mb-4">← Kembali</a>

        @foreach($datapenulis as $p)
        <form action="/penulis/update" method="post">
            @csrf
            <input type="hidden" name="idpenulis" value="{{ $p->idpenulis }}">

            <div class="mb-3">
                <label class="form-label">Nama Penulis</label>
                <input type="text" name="namapenulis" class="form-control"
                       value="{{ $p->namapenulis }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">HP Penulis</label>
                <input type="text" name="hppenulis" class="form-control"
                       value="{{ $p->hppenulis }}" required>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>
        </form>
        @endforeach
    </div>
</div>
@endsection
