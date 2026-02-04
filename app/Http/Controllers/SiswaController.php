<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SiswaController extends Controller
{
    public function siswatampil(){
        $siswa=DB::table('tbl_siswa')->get();   

        // Mengirim data siswa ke view index
        return view('siswa.siswatampil',['datasiswa'=>$siswa]);
    }

    public function tambah(){
        // Memanggil view tambah
        return view('siswa.siswatambah');
    }

    // method untuk insert data ke table tbl_siswa
    public function aksi(Request $request)
    {
        DB::table('tbl_siswa')->insert([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat,
            'hp' => $request->hp
        ]);

        // alihkan halaman ke halaman siswa
        return redirect('/siswa');
    }

    // method untuk edit data siswa
    public function edit($id)
    { 
        // mengambil data siswa berdasarkan id yang dipilih
        $siswa = DB::table('tbl_siswa')->where('idsiswa',$id)->get(); 
        
        // passing data siswa yang didapat ke view siswaedit.blade.php 
        return view('siswa.siswaedit',['datasiswa' => $siswa]);
    }

    // update data siswa
    public function update(Request $request)
    {
        // update data siswa
        DB::table('tbl_siswa')->where('idsiswa',$request->idsiswa)->update([

            'nis' => $request->nis,
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat,
            'hp' => $request->hp
        ]);

        // alihkan halaman ke halaman siswa
        return redirect('/siswa');
    }

    // method untuk hapus data siswa
    public function hapus($idsiswa)
    {
        // menghapus data siswa berdasarkan id yang dipilih
        DB::table('tbl_siswa')->where('idsiswa',$idsiswa)->delete();
        
        // alihkan halaman ke halaman siswa
        return redirect('/siswa');
    }
}