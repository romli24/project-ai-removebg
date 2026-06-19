<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\ImageRiwayat;

class ImageController extends Controller
{
    public function index()
    {
        return view('landingpage.remove_bg_ai');
    }

    public function removeBgAi(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:4096'
        ]);

        try {

            $mode = trim(
                $request->input(
                    'mode',
                    'ai'
                )
            );

            $file =
                $request->file('image');

            /*
            |--------------------------------------------------------------------------
            | Simpan isi file untuk dikirim ke Python
            |--------------------------------------------------------------------------
            */
            $fileContent =
                file_get_contents(
                    $file->getRealPath()
                );

            /*
            |--------------------------------------------------------------------------
            | Simpan gambar asli
            |--------------------------------------------------------------------------
            */
            $originalFilename =
                time() .
                '_original_' .
                $file->getClientOriginalName();

            if (
                !file_exists(
                    public_path('uploads/original')
                )
            ) {
                mkdir(
                    public_path('uploads/original'),
                    0777,
                    true
                );
            }

            $file->move(
                public_path('uploads/original'),
                $originalFilename
            );

            /*
            |--------------------------------------------------------------------------
            | Tentukan metode Python
            |--------------------------------------------------------------------------
            */
            if ($mode === 'basic') {

                $url =
                    'http://127.0.0.1:8001/remove-bg-basic';

            } elseif ($mode === 'grabcut') {

                $url =
                    'http://127.0.0.1:8001/remove-bg-grabcut';

            } else {

                $url =
                    'http://127.0.0.1:8001/remove-bg';
            }

            /*
            |--------------------------------------------------------------------------
            | Kirim gambar ke Python API
            |--------------------------------------------------------------------------
            */
            $response = Http::timeout(120)
                ->attach(
                    'file',
                    $fileContent,
                    $file->getClientOriginalName()
                )
                ->post($url);

            if (!$response->successful()) {

                return response()->json([
                    'error' =>
                        'Gagal proses AI',
                    'detail' =>
                        $response->body()
                ], 500);
            }

            if (
                empty(
                    $response->body()
                )
            ) {

                return response()->json([
                    'error' =>
                        'Response kosong dari AI'
                ], 500);
            }

            /*
            |--------------------------------------------------------------------------
            | Nama file hasil
            |--------------------------------------------------------------------------
            */
            $originalName =
                pathinfo(
                    $file->getClientOriginalName(),
                    PATHINFO_FILENAME
                );

            $filename =
                $originalName .
                '-removebg-' .
                time() .
                '.png';

            /*
            |--------------------------------------------------------------------------
            | Simpan hasil remove background
            |--------------------------------------------------------------------------
            */
            if (
                !file_exists(
                    public_path('uploads')
                )
            ) {
                mkdir(
                    public_path('uploads'),
                    0777,
                    true
                );
            }

            file_put_contents(
                public_path(
                    'uploads/' .
                    $filename
                ),
                $response->body()
            );

            /*
            |--------------------------------------------------------------------------
            | Simpan Riwayat Jika Login
            |--------------------------------------------------------------------------
            */
            if (Auth::check()) {

                ImageRiwayat::create([

                    'user_id' =>
                        Auth::id(),

                    'original_name' =>
                        $file->getClientOriginalName(),

                    'original_image' =>
                        $originalFilename,

                    'result_name' =>
                        $filename,

                    'method' =>
                        strtoupper($mode)

                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Return JSON ke Frontend
            |--------------------------------------------------------------------------
            */
            return response()->json([

                'image' =>
                    asset(
                        'uploads/' .
                        $filename
                    ),

                'filename' =>
                    $filename

            ]);

        } catch (\Exception $e) {

            return response()->json([

                'error' =>
                    'Server error',

                'message' =>
                    $e->getMessage()

            ], 500);
        }
    }
}
