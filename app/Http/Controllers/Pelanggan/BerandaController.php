<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Layanan;

class BerandaController extends Controller
{
    public function index()
    {
        $layanans = Layanan::all();
        return view('user.beranda', compact('layanans'));
    }
}