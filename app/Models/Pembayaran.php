<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table      = 'pembayaran';
    protected $primaryKey = 'id_bayar';
    protected $guarded    = [];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi', 'id_transaksi');
    }

    public function pengelola()
    {
        return $this->belongsTo(Pengelola::class, 'id_pengelola', 'id_pengelola');
    }
}