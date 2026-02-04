<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PinjamModel extends Model
{
    protected $table = 'tbl_pinjam';
    protected $primaryKey = 'idpinjam';
    protected $fillable = [
        'idpinjam',
        'idsiswa',
        'idpetugas',
        'waktupinjam'
    ];

    public function siswa()
    {
        return $this->belongsTo(SiswaModel::class, 'idsiswa', 'idsiswa');
    }

    public function petugas()
    {
        return $this->belongsTo(PetugasModel::class, 'idpetugas', 'idpetugas');
    }
}
