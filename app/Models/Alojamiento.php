<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alojamiento extends Model
{
    protected $fillable = ['nombre', 'descripcion', 'precio', 'cantidad'];

    public function users() {
        return $this->belongsToMany(User::class);
    }
}
