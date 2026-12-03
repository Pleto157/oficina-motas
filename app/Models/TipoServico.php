<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoServico extends Model
{
    protected $fillable = ['nome', 'descricao', 'imagem_url'];

    // 1 Tipo de Serviço tem Muitos Serviços
    public function servicos()
    {
        return $this->hasMany(Servico::class);
    }
}