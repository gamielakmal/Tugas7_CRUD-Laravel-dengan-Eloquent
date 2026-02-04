@extends('layouts.app')

@section('title', 'Edit Data Siswa')

@section('content')
<div class="container">
    <div class="card mx-auto" style="max-width: 600px;">
        <div class="card-header bg-white border-bottom">
            <h5 class="mb-0 fw-semibold">Edit Data Siswa</h5>
        </div>

        <div class="card-body p-4">
            <a href="/siswa" class="btn btn-secondary mb-4">← Kembali</a>

            @foreach($datasiswa as $s)
            <form action="/siswa/update" method="post">
                @csrf
                <input type="hidden" name="idsiswa" value="{{ $s->idsiswa }}">

                <div class="mb-3">
                    <label class="form-label">NIS</label>
                    <input type="text" class="form-control" name="nis" value="{{ $s->nis }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" class="form-control" name="nama" value="{{ $s->nama }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kelas</label>
                    <input type="text" class="form-control" name="kelas" value="{{ $s->kelas }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea class="form-control" name="alamat" rows="3" required>{{ $s->alamat }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">HP</label>
                    <input type="number" class="form-control" name="hp" value="{{ $s->hp }}" required>
                </div>

                <button type="submit" class="btn btn-primary px-4">
                    Simpan Data
                </button>
            </form>
            @endforeach
        </div>
    </div>
</div>
@endsection
