<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TentangController extends Controller
{
    public function tentang(){
        return "
        <h1>Tentang Laravel </h1>
        <p>Laravel adalah framework aplikasi web berbasis PHP yang open-source, 
        dirancang dengan sintaksis elegan dan ekspresif untuk mempercepat pengembangan web. 
        Menggunakan pola arsitektur MVC (Model-View-Controller), 
        Laravel menyederhanakan tugas umum seperti routing, autentikasi, dan caching, 
        menjadikannya populer untuk membangun aplikasi web modern, dinamis, dan aman </p>
         ";

    }
}
