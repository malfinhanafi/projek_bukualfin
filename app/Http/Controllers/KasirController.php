<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KasirController extends Controller
{
    public function index()
    {
        $kasir = User::all();
        return view('home.kasir.index', compact('kasir'));
    }

    public function create()
    {
        return view('home.kasir.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email|max:100|unique:kasirs,email',
            'name' => 'required|string|max:50|unique:kasirs,name',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'email' => $request->email,
            'name' => $request->name,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('kasir.index')->with('success', 'Kasir berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $kasir = User::findOrFail($id);
        return view('home.kasir.edit', compact('kasir'));
    }

    public function update(Request $request, string $id)
    {
        $kasir = User::findOrFail($id);

        $request->validate([
            'email' => 'required|string|max:100',
            'name' => 'required|string|max:50|unique:kasirs,name,' . $kasir->id,
            'password' => 'nullable|string|min:6',
        ]);

        $data = [
            'email' => $request->email,
            'name' => $request->name,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $kasir->update($data);

        return redirect()->route('kasir.index')->with('success', 'Kasir berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $kasir = User::findOrFail($id);
        $kasir->delete();
        return redirect()->route('kasir.index')->with('success', 'Kasir berhasil dihapus!');
    }
}
