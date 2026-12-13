<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teknisi extends Model
{
    protected $table      = 'teknisi';
    protected $primaryKey = 'id_teknisi';
    protected $guarded    = [];

    public function proses()
    {
        return $this->hasMany(Proses::class, 'id_teknisi', 'id_teknisi');
    }
}