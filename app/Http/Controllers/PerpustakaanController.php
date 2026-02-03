<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PerpustakaanController extends Controller
{
    public function tampil (){
        $buku=["Laskar Pelangi", "Bumi Manusia", "Negeri 5 Menara", "Dilan 1990"];
         return view('perpustakaan')->with('buku', $buku);
    }

}
