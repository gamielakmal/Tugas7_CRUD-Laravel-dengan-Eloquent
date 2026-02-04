<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenerbitModel extends Model
{
    protected $table = 'tbl_penerbit';
    protected $primaryKey = 'idpenerbit';
    protected $fillable = ['idpenerbit', 'namapenerbit', 'kota', 'isbn'];
}
