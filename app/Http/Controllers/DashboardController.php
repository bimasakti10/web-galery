<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gallery;

class DashboardController extends Controller
{
    public function index()
    {
        $totalGalleries = Gallery::count();
        $galleries = Gallery::latest()->get(); // ambil semua foto, urut dari terbaru

        return view('dashboard', compact('totalGalleries', 'galleries'));
    }
}
