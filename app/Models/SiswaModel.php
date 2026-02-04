<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SiswaModel extends Model
{
    use HasFactory;

    protected $table = 'tbl_siswa';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nis',
        'nama',
        'kelas',
        'alamat',
        'hp'
    ];
}