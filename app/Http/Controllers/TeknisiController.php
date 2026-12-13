<?php

namespace App\Http\Controllers;

use App\Models\Teknisi;
use Illuminate\Http\Request;

class TeknisiController extends Controller
{
    public function index()
    {
        $teknisis = Teknisi::latest()->paginate(10);
        return view('teknisi.index', compact('teknisis'));
    }

    public function create()
    {
        return view('teknisi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'  => 'required|string|max:100',
            'no_hp' => 'required|string|max:15',
        ]);

        Teknisi::create($request->all());

        return redirect()->route('teknisi.index')
            ->with('success', 'Teknisi berhasil ditambahkan.');
    }

    public function edit(Teknisi $teknisi)
    {
        return view('teknisi.edit', compact('teknisi'));
    }

    public function update(Request $request, Teknisi $teknisi)
    {
        $request->validate([
            'nama'  => 'required|string|max:100',
            'no_hp' => 'required|string|max:15',
        ]);

        $teknisi->update($request->all());

        return redirect()->route('teknisi.index')
            ->with('success', 'Teknisi berhasil diperbarui.');
    }

    public function destroy(Teknisi $teknisi)
    {
        $teknisi->delete();

        return redirect()->route('teknisi.index')
            ->with('success', 'Teknisi berhasil dihapus.');
    }
}