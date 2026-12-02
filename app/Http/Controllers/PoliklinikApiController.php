<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PoliklinikApiController extends Controller
{
    public function index()
    {
        $response = Http::get('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json');
        $json = $response->json();

        $data1  = $json[0]['name'] ?? '-';   // data tunggal
        $daftar = $json;          // data berupa daftar [ ]

        return view('poliklinik.wilayah', compact('data1', 'daftar'));
    }

}
