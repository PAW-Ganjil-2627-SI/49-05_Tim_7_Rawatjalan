<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ReferensiObatController extends Controller
{
    public function index()
{
    $response = Http::get('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json');
    $daftarWilayah = $response->json(); 
    $judulHalaman = 'Data Wilayah Provinsi (Referensi Alamat Pasien Klinik)'; 

    return view('referensi-obat', compact('judulHalaman', 'daftarWilayah'));
}
}