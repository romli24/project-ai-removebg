<?php

namespace App\Http\Controllers;
use App\Models\Web_Layanan;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class Web_BerandaController extends Controller
{
    public function index()
    {
        $layanan = Web_Layanan::orderBy('created_at', 'desc')->get();

        return view('landingpage.beranda', compact('layanan'));
    }


}
