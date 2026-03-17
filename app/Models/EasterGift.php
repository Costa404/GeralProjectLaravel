<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EasterGift extends Model
{

    protected $fillable = [
        'nome_da_prenda',
        'valor_previsto',
        'valor_gasto',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
