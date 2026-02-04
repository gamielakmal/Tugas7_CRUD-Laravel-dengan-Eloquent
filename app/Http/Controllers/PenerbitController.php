<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PenerbitModel;
use Illuminate\Support\Facades\DB;

class PenerbitController extends Controller
{
    public function penerbittampil()
    {
        $datapenerbit = PenerbitModel::all();
        return view('penerbit.penerbittampil', compact('datapenerbit'));
    }

    public function tambah(){
        return view('penerbit.penerbittambah');
    }

    public function aksi(Request $request)
    {
        PenerbitModel::create($request->all());
        return redirect('/penerbit');
    }

    // Method untuk edit data penerbit
    public function edit($id)
    { 
        $penerbit = DB::table('tbl_penerbit')->where('idpenerbit', $id)->get(); 
        
        return view('penerbit.penerbitedit', ['datapenerbit' => $penerbit]);
    }

    public function update(Request $request)
    {
        DB::table('tbl_penerbit')->where('idpenerbit', $request->idpenerbit)->update([
            'namapenerbit' => $request->namapenerbit,
            'kota'         => $request->kota,
            'isbn'         => $request->isbn
        ]);

        return redirect('/penerbit');
    }

    // Method untuk hapus data penerbit
    public function hapus($id)
    {
        DB::table('tbl_penerbit')->where('idpenerbit', $id)->delete();
        
        return redirect('/penerbit');
    }
}
