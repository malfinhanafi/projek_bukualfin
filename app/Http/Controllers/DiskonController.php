<?php

namespace App\Http\Controllers;

use App\Models\Diskon;
use Illuminate\Http\Request;

class DiskonController extends Controller
{
    /**
     * Menampilkan semua data diskon
     */
    public function index()
    {
        $diskons = Diskon::orderBy('tanggal_awal', 'desc')->get();
        return view('home.diskon.index', compact('diskons'));
    }

    /**
     * Tampilkan form tambah diskon
     */
    public function create()
    {
        return view('home.diskon.create');
    }

    /**
     * Simpan data diskon baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_diskon' => 'required|string|max:100',
            'persentase' => 'required|numeric|min:0|max:100',
            'tanggal_awal' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal',
        ]);

        Diskon::create([
            'nama_diskon' => $request->nama_diskon,
            'persentase' => $request->persentase,
            'tanggal_awal' => $request->tanggal_awal,
            'tanggal_akhir' => $request->tanggal_akhir,
        ]);

        return redirect()->route('diskon.index')->with('success', 'Diskon berhasil ditambahkan!');
    }

    /**
     * Tampilkan form edit
     */
    public function edit($id)
    {
        $diskon = Diskon::findOrFail($id);
        return view('home.diskon.edit', compact('diskon'));
    }

    /**
     * Update data diskon
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_diskon' => 'required|string|max:100',
            'persentase' => 'required|numeric|min:0|max:100',
            'tanggal_awal' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal',
        ]);

        $diskon = Diskon::findOrFail($id);
        $diskon->update([
            'nama_diskon' => $request->nama_diskon,
            'persentase' => $request->persentase,
            'tanggal_awal' => $request->tanggal_awal,
            'tanggal_akhir' => $request->tanggal_akhir,
        ]);

        return redirect()->route('diskon.index')->with('success', 'Diskon berhasil diperbarui!');
    }

    /**
     * Hapus data diskon
     */
    public function destroy($id)
    {
        $diskon = Diskon::findOrFail($id);
        $diskon->delete();

        return redirect()->route('diskon.index')->with('success', 'Diskon berhasil dihapus!');
    }
}
