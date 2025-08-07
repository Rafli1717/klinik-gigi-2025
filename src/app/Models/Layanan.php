<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $fillable = [
        'nama_layanan',
        'harga',
    ];

    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }
}
