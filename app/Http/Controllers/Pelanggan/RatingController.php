<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    public function store(Request $request, $id_transaksi)
    {
        $request->validate([
            'bintang' => 'required|integer|min:1|max:5',
        ]);

        $pelanggan = Auth::guard('pelanggan')->user();

        $transaksi = $pelanggan->transaksi()
            ->where('status', 'Selesai')
            ->findOrFail($id_transaksi);

        $sudahRating = Rating::where('id_transaksi', $transaksi->id_transaksi)
            ->where('id_pelanggan', $pelanggan->id_pelanggan)
            ->exists();

        if ($sudahRating) {
            return back()->with('error', 'Anda sudah memberikan rating untuk pesanan ini.');
        }

        Rating::create([
            'id_transaksi' => $transaksi->id_transaksi,
            'id_pelanggan' => $pelanggan->id_pelanggan,
            'bintang'      => $request->bintang,
        ]);

        return back()->with('success', 'Terima kasih atas rating Anda! ⭐');
    }
}