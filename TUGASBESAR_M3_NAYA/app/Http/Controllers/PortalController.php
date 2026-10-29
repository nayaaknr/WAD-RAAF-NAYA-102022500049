<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function index()
    {
        $paketKiloan = [
            ['nama' => 'Setrika Saja', 'reguler' => 5000, 'express' => 8000],
            ['nama' => 'Cuci Saja', 'reguler' => 5000, 'express' => 8000],
            ['nama' => 'Cuci + Setrika', 'reguler' => 6000, 'express' => 9000],
        ];

        $paketSatuan = [
            ['nama' => 'Bantal / Guling', 'reguler' => 15000, 'express' => 18000],
            ['nama' => 'Bed Cover', 'reguler' => 20000, 'express' => 23000],
            ['nama' => 'Sepatu', 'reguler' => 30000, 'express' => 33000],
        ];

        return view('laundry', compact('paketKiloan', 'paketSatuan'));
    }
}