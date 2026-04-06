<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaUsuario extends Model
{
    protected $table = 'sala_usuario';

    protected $fillable = [
        'user_id',
        'sala_id',
        'is_admin',
        'is_activo',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sala()
    {
        return $this->belongsTo(Sala::class);
    }
}
