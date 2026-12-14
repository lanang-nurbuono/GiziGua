<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;

class HomeController extends Controller
{
    public function index()
{
    $kategoris = Kategori::whereNotNull('nama_kategori')
        ->orderBy('id')
        ->get();

    return view('Home.home', compact('kategoris'));
}
}
