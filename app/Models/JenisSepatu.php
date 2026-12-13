<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisSepatu extends Model
{
    protected $table      = 'jenis_sepatu';
    protected $primaryKey = 'id_jenis';
    protected $guarded    = [];

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'id_jenis', 'id_jenis');
    }
}