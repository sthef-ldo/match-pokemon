<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaPokemon extends Model
{
    protected $table = 'sala_pokemon';
    
    protected $fillable = [
        'sala_id',
        'pokemon_id',
        'orden',
        'creado_por_user_id',
        'estado',
    ];

}
