<?php

namespace App\Http\Controllers;

use App\Models\JenisSepatu;
use Illuminate\Http\Request;

class JenisSepatuController extends Controller
{
    public function index()
    {
        $jenis = JenisSepatu::latest()->paginate(10);
        return view('jenis_sepatu.index', compact('jenis'));
    }

    public function create()
    {
        return view('jenis_sepatu.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jenis' => 'required|string|max:100',
            'deskripsi'  => 'nullable|string',
        ]);

        JenisSepatu::create($request->all());

        return redirect()->route('jenis-sepatu.index')
            ->with('success', 'Jenis sepatu berhasil ditambahkan.');
    }

    public function edit(JenisSepatu $jenisSepatu)
    {
        return view('jenis_sepatu.edit', compact('jenisSepatu'));
    }

    public function update(Request $request, JenisSepatu $jenisSepatu)
    {
        $request->validate([
            'nama_jenis' => 'required|string|max:100',
            'deskripsi'  => 'nullable|string',
        ]);

        $jenisSepatu->update($request->all());

        return redirect()->route('jenis-sepatu.index')
            ->with('success', 'Jenis sepatu berhasil diperbarui.');
    }

    public function destroy(JenisSepatu $jenisSepatu)
    {
        $jenisSepatu->delete();

        return redirect()->route('jenis-sepatu.index')
            ->with('success', 'Jenis sepatu berhasil dihapus.');
    }
}