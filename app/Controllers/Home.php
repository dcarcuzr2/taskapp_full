<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Home extends Controller
{
    public function index()
    {
        // Página principal con bienvenida
        return view('home/index');
    }
}
