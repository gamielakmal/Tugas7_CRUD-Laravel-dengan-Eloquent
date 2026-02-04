@extends('layouts.app')

@section('title', 'Data Penerbit')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>Manajemen Data Penerbit</h5>
    </div>

    <div class="card-body">
        <a href="/penerbit/penerbittambah" class="btn btn-primary mb-3">
            + Tambah Penerbit
        </a>

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nama Penerbit</th>
                    <th>Kota</th>
                    <th>ISBN</th>
                    <th class="text-center" style="width:160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($datapenerbit as $p)
                <tr>
                    <td>{{ $p->namapenerbit }}</td>
                    <td>{{ $p->kota }}</td>
                    <td>{{ $p->isbn }}</td>
                    <td class="text-center">
                        <a href="/penerbit/edit/{{ $p->idpenerbit }}" class="btn btn-sm btn-outline-primary">
                            Edit
                        </a>
                        <a href="/penerbit/hapus/{{ $p->idpenerbit }}"
                           onclick="return confirm('Yakin hapus data?')"
                           class="btn btn-sm btn-outline-danger">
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
