<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function buku($judul,$nama,$tahun){
        return "<center>
                <h1>artikel :$judul</h1>
                <h1>Detail Penulis<h1>
                <p>penulis: $nama</p>
                <p>tahun terbit: $tahun</p>
                </center>";
    }

    
}
