<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Jenis;
use Illuminate\Http\Request;

class BukuController extends Controller
{

    public function index()
    {
        $buku = Buku::all();
        return view('home.buku.index', compact('buku'));
    }


    public function create()
    {
          $jenis = Jenis::all();
        return view('home.buku.create',compact('jenis'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:4096',
            'id_jenis.*' => 'required|exists:jenis,id',
            'judul_buku' => 'required|max:100',
            'pengarang'  => 'required|max:100',
            'penerbit'   => 'required|max:100',
            'harga'      => 'required|numeric',
            'stok'       => 'required|integer',
        ]);

        if ($request->hasFile('gambar')) {
            $fileName = 'gambar-' . uniqid() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('image'), $fileName);
        } else {
            $fileName = 'nophoto.jpg';
        }

        Buku::create([
            'gambar' => $fileName,
           'id_jenis' => $request->id_jenis,
            'judul_buku' => $request->judul_buku,
            'pengarang'  => $request->pengarang,
            'penerbit'   => $request->penerbit,
            'harga'      => $request->harga,
            'stok'       => $request->stok,
        ]);

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil ditambahkan!');
    }

    /**
     * Form edit buku.
     */
    public function edit(string $id)
    {
        $buku = Buku::findOrFail($id);
         $jenis = Jenis::all();
        return view('home.buku.edit', compact('buku','jenis'));
    }

    /**
     * Update data buku.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:4096',
             'id_jenis' => 'required|array',
        'id_jenis.*' => 'exists:jenis,id',
            'judul_buku' => 'required|max:100',
            'pengarang'  => 'required|max:100',
            'penerbit'   => 'required|max:100',
            'harga'      => 'required|numeric',
            'stok'       => 'required|integer',
        ]);

        $buku = Buku::findOrFail($id);

        if ($request->hasFile('gambar')) {
            if ($buku->gambar && $buku->gambar != 'nophoto.jpg' && file_exists(public_path('image/' . $buku->gambar))) {
                unlink(public_path('image/' . $buku->gambar));
            }

            $fileName = 'gambar-' . uniqid() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('image'), $fileName);
        } else {
            $fileName = $buku->gambar;
        }

        $buku->update([
            'gambar' => $fileName,
            'id_jenis' => $request->id_jenis,
            'judul_buku' => $request->judul_buku,
            'pengarang'  => $request->pengarang,
            'penerbit'   => $request->penerbit,
            'harga'      => $request->harga,
            'stok'       => $request->stok,
        ]);

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil diubah!');
    }

    /**
     * Hapus data buku.
     */
    public function destroy(string $id)
    {
        $buku = Buku::findOrFail($id);

        if ($buku->gambar && $buku->gambar != 'nophoto.jpg' && file_exists(public_path('image/' . $buku->gambar))) {
            unlink(public_path('image/' . $buku->gambar));
        }

        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil dihapus!');
    }
}
