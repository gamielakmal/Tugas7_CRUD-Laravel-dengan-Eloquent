<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PenulisModel;
use Illuminate\Support\Facades\DB;

class PerpustakaanController extends Controller
{
    public function perpustakaan()
    {
        return view('index');
    }
}
