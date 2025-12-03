<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cantante extends Model
{
    protected $fillable = ['nombre_artistico', 'fecha_de_nacimiento', 'activo'];

    public function canciones(){
        return $this->belongsTo(Cancions::class);
    }
}
