<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servico extends Model
{
    protected $table = 'servicos';

    protected $primaryKey = 'id_servico';

    public $timestamps = false;

    protected $fillable = [
        'nome',
        'descricao',
        'categoria',
        'valor',
        'id_jovem',
        'id_professor',
        'status',
        'data_servico',
    ];

    protected $casts = [
        'valor' => 'decimal:2',
        'id_jovem' => 'integer',
        'id_professor' => 'integer',
        'data_servico' => 'datetime',
        'data_cadastro' => 'datetime',
    ];
}