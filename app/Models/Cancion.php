<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cancion extends Model
{
    protected $table = 'canciones';

    protected $fillable = ['nombre', 'cantante_id', 'segundos', 'activo'];

    public function cantantes(){
        return $this->hasMany(Cantantes::class);
    }
}
