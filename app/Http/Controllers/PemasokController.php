<?php

namespace App\Http\Controllers;

use App\Models\Pemasok;
use Illuminate\Http\Request;

class PemasokController extends Controller
{
    public function index(Request $request)
    {
        $pemasok = Pemasok::when($request->cari, function ($query, $cari) {
            $query->where('nama_pemasok', 'like', "%{$cari}%");
        })->latest()->paginate(10)->withQueryString();

        return view('pemasok.index', compact('pemasok'));
    }

    public function create()
    {
        return view('pemasok.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_pemasok' => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
        ]);

        Pemasok::create($data);

        return redirect()->route('pemasok.index')->with('sukses', 'Data pemasok berhasil ditambahkan.');
    }

    public function edit(Pemasok $pemasok)
    {
        return view('pemasok.edit', compact('pemasok'));
    }

    public function update(Request $request, Pemasok $pemasok)
    {
        $data = $request->validate([
            'nama_pemasok' => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
        ]);

        $pemasok->update($data);

        return redirect()->route('pemasok.index')->with('sukses', 'Data pemasok berhasil diperbarui.');
    }

    public function destroy(Pemasok $pemasok)
    {
        $pemasok->delete();

        return redirect()->route('pemasok.index')->with('sukses', 'Data pemasok berhasil dihapus.');
    }
}
