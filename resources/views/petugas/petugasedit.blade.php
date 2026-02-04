@extends('layouts.app')

@section('title', 'Edit Petugas')

@section('content')
<div class="container-fluid px-4">

    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <div class="card-header bg-white">
            <h5 class="mb-0">Edit Data Petugas</h5>
        </div>

        <div class="card-body p-4">

            <a href="/petugas" class="btn btn-secondary mb-4">
                ← Kembali
            </a>

            @foreach($datapetugas as $p)
            <form action="/petugas/update" method="post">
                @csrf

                <input type="hidden" name="idpetugas" value="{{ $p->idpetugas }}">

                <div class="mb-3">
                    <label class="form-label">NIP</label>
                    <input type="text"
                           class="form-control"
                           name="nip"
                           required
                           value="{{ $p->nip }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Petugas</label>
                    <input type="text"
                           class="form-control"
                           name="namapetugas"
                           required
                           value="{{ $p->namapetugas }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">HP Petugas</label>
                    <input type="text"
                           class="form-control"
                           name="hp_petugas"
                           required
                           value="{{ $p->hp_petugas }}">
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>
            </form>
            @endforeach

        </div>
    </div>

</div>
@endsection
