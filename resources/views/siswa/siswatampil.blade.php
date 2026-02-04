@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')
<div class="container-fluid px-4">

    <div class="card">
        <div class="card-header bg-white">
            <h5 class="mb-0">Manajemen Data Siswa</h5>
        </div>

        <div class="card-body">

            <a href="/siswa/siswatambah" class="btn btn-primary mb-3">
                + Tambah Siswa
            </a>

            <table class="table table-striped table-fixed">
                <thead class="table-light">
                    <tr>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Alamat</th>
                        <th>HP</th>
                        <th class="text-center" style="width:130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($datasiswa as $s)
                    <tr>
                        <td>{{ $s->nis }}</td>
                        <td>{{ $s->nama }}</td>
                        <td>{{ $s->kelas }}</td>
                        <td>{{ $s->alamat }}</td>
                        <td>{{ $s->hp }}</td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="/siswa/edit/{{ $s->idsiswa }}"
                                class="btn btn-sm btn-outline-primary">
                                    Edit
                                </a>

                                <a href="/siswa/hapus/{{ $s->idsiswa }}"
                                onclick="return confirm('Yakin hapus data?')"
                                class="btn btn-sm btn-outline-danger">
                                    Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
