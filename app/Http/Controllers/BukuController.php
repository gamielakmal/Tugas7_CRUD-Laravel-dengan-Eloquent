<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BukuModel;       
use App\Models\PenerbitModel;   
use App\Models\PenulisModel;    
use Illuminate\Support\Facades\DB;

class BukuController extends Controller
{
    public function bukutampil()
    {
        $databuku = BukuModel::with(['penerbit', 'penulis'])->get();
        return view('buku.bukutampil', compact('databuku'));
    }

    public function tambah()
    {
        $datapenerbit = PenerbitModel::all();
        $datapenulis  = PenulisModel::all();

        return view('buku.bukutambah', compact('datapenerbit', 'datapenulis'));
    }

    public function aksi(Request $request)
    {
        BukuModel::create([
            'kodebuku'   => $request->kodebuku,
            'judul'      => $request->judul,
            'stok'       => $request->stok,
            'idpenerbit' => $request->idpenerbit,
            'idpenulis'  => $request->idpenulis,
        ]);

        return redirect('/buku');
    }

    // Method untuk edit data buku
    public function edit($id)
    {
        $buku = BukuModel::findOrFail($id);
        $datapenerbit = PenerbitModel::all();
        $datapenulis  = PenulisModel::all();

        return view('buku.bukuedit', compact('buku', 'datapenerbit', 'datapenulis'));
    }

    // Method untuk update data buku
    public function update(Request $request)
    {
        $buku = BukuModel::findOrFail($request->idbuku);

        $buku->update([
            'kodebuku'   => $request->kodebuku,
            'judul'      => $request->judul,
            'stok'       => $request->stok,
            'idpenerbit' => $request->idpenerbit,
            'idpenulis'  => $request->idpenulis,
        ]);

        return redirect('/buku');
    }

    // Method untuk hapus data penerbit
    public function hapus($id)
    {
        DB::table('tbl_buku')->where('idbuku', $id)->delete();
        
        return redirect('/buku');
    }
}