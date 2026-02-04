@extends('layouts.app')

@section('title', 'Data Penulis')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Manajemen Data Penulis</h3>
    </div>

    <div class="card-body">
        <a href="/penulis/penulistambah" class="btn btn-primary mb-4">
            + Tambah Penulis
        </a>

        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nama Penulis</th>
                    <th>HP Penulis</th>
                    <th class="text-center" width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($datapenulis as $p)
                <tr>
                    <td>{{ $p->namapenulis }}</td>
                    <td>{{ $p->hppenulis }}</td>
                    <td class="text-center">
                        <a href="/penulis/edit/{{ $p->idpenulis }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>
                        <a href="/penulis/hapus/{{ $p->idpenulis }}"
                           onclick="return confirm('Yakin hapus data?')"
                           class="btn btn-danger btn-sm">
                            Hapus
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
