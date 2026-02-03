<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;




class SiswaController extends Controller
{
    public function index(){
        return view("welcome");
    }
    public function tampil(){
        $arrsiswa =["Nurul Cahaya", "Sabrina C.", "Lula Kinanti", "Putra Kusuma", "jamal Hadi","Wiranto"];
       return view('siswa')->with('siswa', $arrsiswa);

    
    }
}
