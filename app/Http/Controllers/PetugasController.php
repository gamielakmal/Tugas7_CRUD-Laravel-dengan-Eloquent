<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PetugasModel;
use Illuminate\Support\Facades\DB;

class PetugasController extends Controller
{
    public function petugastampil()
    {
        $datapetugas = PetugasModel::all();
        return view('petugas.petugastampil', compact('datapetugas'));
    }

    public function tambah(){
        return view('petugas.petugastambah');
    }

    public function aksi(Request $request)
    {
        PetugasModel::create($request->all());
        return redirect('/petugas');
    }

    // Method untuk edit data petugas
    public function edit($id)
    { 
        $datapetugas = DB::table('tbl_petugas')->where('idpetugas', $id)->get(); 
        
        return view('petugas.petugasedit', ['datapetugas' => $datapetugas]);
    }

    public function update(Request $request)
    {
        DB::table('tbl_petugas')->where('idpetugas', $request->idpetugas)->update([
            'nip'         => $request->nip,
            'namapetugas' => $request->namapetugas,
            'hp_petugas'         => $request->hp_petugas
        ]);

        return redirect('/petugas');
    }

    // Method untuk hapus data petugas
    public function hapus($id)
    {
        DB::table('tbl_petugas')->where('idpetugas', $id)->delete();
        
        return redirect('/petugas');
    }
}
