<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meja extends Model
{
    use HasFactory;

    protected $fillable = [
        'area_id', 
        'nama_meja', 
        'kode_meja', 
        'kapasitas',
        'is_maintenance' // BARU
    ];

    // BARU
    protected $casts = [
        'is_maintenance' => 'boolean',
    ];

    public function area()
    {
        return $this->belongsTo(Area::class);
    }
}