<?php

namespace App\Http\Controllers;

use App\Models\ImageRiwayat;
use Illuminate\Support\Facades\Auth;

class RiwayatController extends Controller
{
    public function index()
    {
        $riwayat = ImageRiwayat::where(
            'user_id',
            Auth::id()
        )
        ->latest()
        ->get();

        return view(
            'landingpage.riwayat',
            compact('riwayat')
        );
    }

    public function destroy($id)
    {
        $history =
        ImageRiwayat::where(
            'user_id',
            Auth::id()
        )
        ->findOrFail($id);

        $history->delete();

        return back()
            ->with(
                'success',
                'Riwayat berhasil dihapus'
            );
    }

    public function destroyAll()
    {
        $items = ImageRiwayat::where(
            'user_id',
            Auth::id()
        )->get();

        foreach($items as $item)
        {
            $resultPath =
                public_path(
                    'uploads/' .
                    $item->result_name
                );

            $originalPath =
                public_path(
                    'uploads/original/' .
                    $item->original_image
                );

            if(file_exists($resultPath))
            {
                unlink($resultPath);
            }

            if(
                !empty($item->original_image)
                &&
                file_exists($originalPath)
            ){
                unlink($originalPath);
            }
        }

        ImageRiwayat::where(
            'user_id',
            Auth::id()
        )->delete();

        return redirect()
            ->route('riwayat')
            ->with(
                'success',
                'Semua riwayat berhasil dihapus'
            );
    }
}
