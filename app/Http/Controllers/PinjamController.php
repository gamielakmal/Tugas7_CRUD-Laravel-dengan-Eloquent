<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PinjamModel;       
use App\Models\SiswaModel;   
use App\Models\PetugasModel;  
use Illuminate\Support\Facades\DB;

class PinjamController extends Controller
{
    public function pinjamtampil()
    {
        $datapinjam = PinjamModel::with(['siswa', 'petugas'])->get();
        return view('pinjam.pinjamtampil', compact('datapinjam'));
    }

    public function tambah()
    {
        $datasiswa = SiswaModel::all();
        $datapetugas = PetugasModel::all();

        return view('pinjam.pinjamtambah', compact('datasiswa', 'datapetugas'));
    }

    public function aksi(Request $request)
    {
        PinjamModel::create([
            'idsiswa'     => $request->idsiswa,
            'idpetugas'   => $request->idpetugas,
            'waktupinjam' => $request->waktupinjam,
        ]);

        return redirect('/pinjam');
    }

    // method edit
    public function edit($id)
    {
        $pinjam = PinjamModel::findOrFail($id); 
        $datasiswa = SiswaModel::all();
        $datapetugas = PetugasModel::all();

        return view('pinjam.pinjamedit', compact('pinjam', 'datasiswa', 'datapetugas'));
    }

    public function update(Request $request)
    {
        $pinjam = PinjamModel::findOrFail($request->idpinjam);

        $pinjam->update([
            'idsiswa'     => $request->idsiswa,
            'idpetugas'   => $request->idpetugas,
            'waktupinjam' => $request->waktupinjam,
        ]);

        return redirect('/pinjam');
    }

    public function hapus($id)
    {
        DB::table('tbl_pinjam')->where('idpinjam', $id)->delete();
        return redirect('/pinjam');
    }

}
