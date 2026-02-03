<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home() {
        return "
        <h1>Halaman Home</h1>
        <p>Belajar Routing Laravel</p>
        ";
        
    }
}
