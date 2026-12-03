<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Marcacao extends Model
{
    protected $fillable = ['user_id', 'servico_id', 'matricula_mota', 'data_preferencial', 'observacoes', 'estado'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function servico()
    {
        return $this->belongsTo(Servico::class);
    }
}