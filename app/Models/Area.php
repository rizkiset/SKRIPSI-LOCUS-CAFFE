<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_area', 
        'kode_area',
        'gambar',
        'fasilitas_1',
        'fasilitas_2',
        'fasilitas_3'
    ];

    public function mejas()
    {
        return $this->hasMany(Meja::class);
    }
}