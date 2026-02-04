@extends('layouts.app')

@section('title', 'Data Petugas')

@section('content')
<div class="container-fluid px-4">

    <div class="card">
        <div class="card-header bg-white">
            <h5 class="mb-0">Manajemen Data Petugas</h5>
        </div>

        <div class="card-body">

            <a href="/petugas/petugastambah" class="btn btn-primary mb-3">
                + Tambah Petugas
            </a>

            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>NIP</th>
                        <th>Nama Petugas</th>
                        <th>HP Petugas</th>
                        <th class="text-center" style="width:150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($datapetugas as $p)
                    <tr>
                        <td>{{ $p->nip }}</td>
                        <td>{{ $p->namapetugas }}</td>
                        <td>{{ $p->hp_petugas }}</td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="/petugas/edit/{{ $p->idpetugas }}"
                                   class="btn btn-sm btn-outline-primary">
                                    Edit
                                </a>
                                <a href="/petugas/hapus/{{ $p->idpetugas }}"
                                   onclick="return confirm('Apakah anda ingin menghapus data ini ?')"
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
