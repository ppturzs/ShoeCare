<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        $layanans = Layanan::latest()->paginate(10);
        return view('layanan.index', compact('layanans'));
    }

    public function create()
    {
        return view('layanan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_layanan'  => 'required|string|max:100',
            'harga'         => 'required|numeric|min:0',
            'deskripsi'     => 'nullable|string',
            'estimasi_hari' => 'required|integer|min:1',
        ]);

        Layanan::create($request->all());

        return redirect()->route('layanan.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan)
    {
        return view('layanan.edit', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan)
    {
        $request->validate([
            'nama_layanan'  => 'required|string|max:100',
            'harga'         => 'required|numeric|min:0',
            'deskripsi'     => 'nullable|string',
            'estimasi_hari' => 'required|integer|min:1',
        ]);

        $layanan->update($request->all());

        return redirect()->route('layanan.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan)
    {
        if ($layanan->detailTransaksi()->count() > 0) {
            return redirect()->route('layanan.index')
                ->with('error', 'Layanan tidak bisa dihapus karena masih digunakan dalam transaksi!');
        }

        $layanan->delete();

        return redirect()->route('layanan.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}