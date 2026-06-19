<?php

namespace App\Http\Controllers;

use App\Models\Web_Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;


class Web_LayananController extends Controller
{
    public function index()
    {
        $data = Web_Layanan::orderBy('id', 'desc')->get();
        return view('admin.web.layanan', compact('data'));
    }

    public function getData(Request $request)
    {
        $search = $request->query('search');
        $query = Web_Layanan::when($search, function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%");
            })
            ->orderBy('id', 'asc')
            ->paginate(10);

        return response()->json($query);
    }

    public function create()
    {
        return view('admin.web.layanan.tambah');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'konten' => 'required',
            'gambar' => 'nullable|image|max:2048'
        ]);

        $gambar = null;
        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->store('layanan','public');
        }

        Web_Layanan::create([
            'judul' => $request->judul,
            'slug' => Str::slug($request->judul),
            'konten' => $request->konten,
            'gambar' => $gambar,
        ]);

        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $layanan   = Web_Layanan::findOrFail($id);
        return view('admin.web.layanan.edit', compact('layanan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul'       => 'required|string|max:255',
            'konten'      => 'required',
            'gambar'      => 'nullable|image|max:2048',
        ]);

        $layanan = Web_Layanan::findOrFail($id);

        // Upload gambar baru (jika ada)
        if ($request->hasFile('gambar')) {
            if ($layanan->gambar) {
                Storage::disk('public')->delete($layanan->gambar);
            }

            $layanan->gambar = $request->file('gambar')->store('layanan', 'public');
        }

        $layanan->update([
            'judul'        => $request->judul,
            'slug'         => Str::slug($request->judul),
            'konten'       => $request->konten,
        ]);

        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil diperbarui');
    }

    public function destroy($id)
    {
        try {
            $layanan = Web_Layanan::findOrFail($id);

            // Hapus file bukti transaksi jika ada
            if ($layanan->gambar && Storage::disk('public')->exists($layanan->gambar)) {
                Storage::disk('public')->delete($layanan->gambar);
            }

            $layanan->delete();

            // Kembalikan response JSON agar Fetch API bisa tangani tanpa reload
            return response()->json([
                'status' => true,
                'message' => 'Data layanan berhasil dihapus.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal menghapus data: ' . $e->getMessage()
            ]);
        }
    }
}
