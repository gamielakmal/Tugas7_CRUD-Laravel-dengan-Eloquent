<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PenulisModel;
use Illuminate\Support\Facades\DB;

class PenulisController extends Controller
{
    public function penulistampil()
    {
        $datapenulis = penulisModel::all();
        return view('penulis.penulistampil', compact('datapenulis'));
    }

    public function tambah(){
        return view('penulis.penulistambah');
    }

    public function aksi(Request $request)
    {
        penulisModel::create($request->all());
        return redirect('/penulis');
    }

    // Method untuk edit data penulis
    public function edit($id)
    { 
        $penulis = DB::table('tbl_penulis')->where('idpenulis', $id)->get(); 
        
        return view('penulis.penulisedit', ['datapenulis' => $penulis]);
    }

    public function update(Request $request)
    {
        DB::table('tbl_penulis')->where('idpenulis', $request->idpenulis)->update([
            'namapenulis' => $request->namapenulis,
            'hppenulis'         => $request->hppenulis
        ]);

        return redirect('/penulis');
    }

    // Method untuk hapus data penulis
    public function hapus($id)
    {
        DB::table('tbl_penulis')->where('idpenulis', $id)->delete();
        
        return redirect('/penulis');
    }
}
