@extends('layouts.app')

@section('title', 'Edit Peminjaman')

@section('content')
<div class="card" style="max-width:600px;margin:auto">
    <div class="card-header">
        <h3>Edit Data Peminjaman</h3>
    </div>
    <div class="card-body">

        <a href="/pinjam" class="btn btn-secondary mb-4">← Kembali</a>

        <form action="/pinjam/update" method="post">
            @csrf

            <input type="hidden" name="idpinjam" value="{{ $pinjam->idpinjam }}">

            <div class="mb-3">
                <label class="form-label">Nama Siswa</label>
                <select class="form-control" name="idsiswa" required>
                    @foreach($datasiswa as $s)
                        <option value="{{ $s->idsiswa }}"
                            {{ $pinjam->idsiswa == $s->idsiswa ? 'selected' : '' }}>
                            {{ $s->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Petugas</label>
                <select class="form-control" name="idpetugas" required>
                    @foreach($datapetugas as $pt)
                        <option value="{{ $pt->idpetugas }}"
                            {{ $pinjam->idpetugas == $pt->idpetugas ? 'selected' : '' }}>
                            {{ $pt->namapetugas }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Waktu Pinjam</label>
                <input type="datetime-local" class="form-control" name="waktupinjam"
                    value="{{ \Carbon\Carbon::parse($pinjam->waktupinjam)->format('Y-m-d\TH:i') }}" required>
            </div>

            <button class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection
