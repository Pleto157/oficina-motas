<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servico extends Model
{
    protected $fillable = [
        'tipo_servico_id',
        'titulo',
        'modelo_mota',
        'descricao',
        'pecas_incluidas',
        'preco',
        'tempo_estimado_horas',
        'imagem_url',
    ];

    // Um Serviço pertence a 1 Tipo de Serviço
    public function tipoServico()
    {
        return $this->belongsTo(TipoServico::class);
    }
}