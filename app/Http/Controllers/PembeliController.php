<?php

namespace App\Http\Controllers;
use App\Models\Pembeli;
use Illuminate\Http\Request;

class PembeliController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pembeli = Pembeli::all();
        return view('home.pembeli.index', compact('pembeli'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.pembeli.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'nama_pembeli' => 'required|max:45',
                'alamat' => 'required|max:45',
                'no_telp' => 'required|max:30',
            ]
        );

        Pembeli::create([
            'nama_pembeli' => $request->nama_pembeli,
            'alamat' => $request->alamat,
            'no_telp' => $request->no_telp,
        ]);

        return redirect()->route('pembeli.index')->with('success', 'Data anda berhasil di tambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pembeli = Pembeli::find($id);
        return view('home.pembeli.edit', compact('pembeli'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(
            [
                'nama_pembeli' => 'required|max:45',
                'alamat' => 'required|max:45',
                'no_telp' => 'required|max:30',

            ]
        );

        $pembeli = Pembeli::find($id);
        $pembeli->update(
            [
                'nama_pembeli' => $request->nama_pembeli,
                'alamat' => $request->alamat,
                'no_telp' => $request->no_telp,

            ]
        );
        return redirect()->route('pembeli.index')->with('success', 'Data anda berhasil di edit');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pembeli = Pembeli::find($id);
        $pembeli->delete();
        return redirect()->route('pembeli.index')->with('success', 'Data anda berhasil di hapus');
    }
}
