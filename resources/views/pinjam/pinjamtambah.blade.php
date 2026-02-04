@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@section('content')
<div class="card" style="max-width:600px;margin:auto">
    <div class="card-header">
        <h3>Tambah Data Peminjaman</h3>
    </div>
    <div class="card-body">

        <a href="/pinjam" class="btn btn-secondary mb-4">← Kembali</a>

        <form action="/pinjam/pinjamtambah_aksi" method="post">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Siswa</label>
                <select class="form-control" name="idsiswa" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($datasiswa as $s)
                        <option value="{{ $s->idsiswa }}">{{ $s->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Petugas</label>
                <select class="form-control" name="idpetugas" required>
                    <option value="">-- Pilih Petugas --</option>
                    @foreach($datapetugas as $pt)
                        <option value="{{ $pt->idpetugas }}">{{ $pt->namapetugas }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Waktu Pinjam</label>
                <input type="datetime-local" class="form-control" name="waktupinjam" required>
            </div>

            <button class="btn btn-primary">Simpan Data</button>
        </form>
    </div>
</div>
@endsection
