<?php

namespace App\Http\Controllers;

use App\Models\ImageRiwayat;
use Illuminate\Support\Facades\Auth;

class StatisticController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $total = ImageRiwayat::where(
            'user_id',
            $userId
        )->count();

        $basic = ImageRiwayat::where(
            'user_id',
            $userId
        )
        ->where('method', 'BASIC')
        ->count();

        $grabcut = ImageRiwayat::where(
            'user_id',
            $userId
        )
        ->where('method', 'GRABCUT')
        ->count();

        $ai = ImageRiwayat::where(
            'user_id',
            $userId
        )
        ->where('method', 'AI')
        ->count();

        return view(
            'landingpage.statistik',
            compact(
                'total',
                'basic',
                'grabcut',
                'ai'
            )
        );
    }
}
