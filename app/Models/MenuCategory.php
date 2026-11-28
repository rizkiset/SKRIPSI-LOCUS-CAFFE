<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuCategory extends Model
{
    use HasFactory;

    // Tambahkan 'name' ke dalam fillable agar bisa diisi melalui fungsi create()
    protected $fillable = [
        'name',
    ];

    public function menus()
    {
        return $this->hasMany(Menu::class);
    }
}