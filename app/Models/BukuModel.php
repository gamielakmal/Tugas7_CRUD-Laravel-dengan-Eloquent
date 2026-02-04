<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BukuModel extends Model
{
    protected $table = 'tbl_buku';
    protected $primaryKey = 'idbuku';
    protected $fillable = [
        'idbuku',
        'kodebuku',
        'judul',
        'stok',
        'idpenerbit',
        'idpenulis'
    ];

    public function penerbit()
    {
        return $this->belongsTo(PenerbitModel::class, 'idpenerbit', 'idpenerbit');
    }

    public function penulis()
    {
        return $this->belongsTo(PenulisModel::class, 'idpenulis', 'idpenulis');
    }
}