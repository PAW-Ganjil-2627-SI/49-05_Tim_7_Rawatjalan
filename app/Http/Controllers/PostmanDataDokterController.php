<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PostmanDataDokterController extends Controller
{
    //
    public function index()
{
    $response = Http::get('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json');

    $json = $response->json();

    $daftarWilayah  = "Daftar Wilayah Dokter";   // data tunggal
    $data = $json;          // data berupa daftar [ ]

    return view('dokter.wilayah', compact('data', 'daftarWilayah'));

}


}
