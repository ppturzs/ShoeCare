<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table      = 'transaksi';
    protected $primaryKey = 'id_transaksi';
    protected $guarded    = [];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function pengelola()
    {
        return $this->belongsTo(Pengelola::class, 'id_pengelola', 'id_pengelola');
    }

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'id_transaksi', 'id_transaksi');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'id_transaksi', 'id_transaksi');
    }

    public function proses()
    {
        return $this->hasOne(Proses::class, 'id_transaksi', 'id_transaksi')
                    ->latest();
    }

    // INI YANG DITAMBAHKAN
    public function rating()
    {
        return $this->hasOne(Rating::class, 'id_transaksi', 'id_transaksi');
    }
}