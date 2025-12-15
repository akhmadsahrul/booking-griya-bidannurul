<?php

namespace App\Http\Controllers;

use App\Models\Bidan;
use Illuminate\Http\Request;
use App\Models\Layanan;

class HomeController extends Controller
{
    public function index()
{
    $layanan = Layanan::all(); // ambil semua layanan
    $bidan =Bidan::all();
    return view('index', compact('layanan','bidan'));
}

    public function bidan()
{
    $layanan = Layanan::all(); // ambil semua layanan
    $bidan =Bidan::all();
    return view('doctor', compact('layanan','bidan'));
}

    public function layanan()
{
    $layanan = Layanan::all(); // ambil semua layanan
    $bidan =Bidan::all();
    return view('layanan', compact('layanan','bidan'));
}

}
