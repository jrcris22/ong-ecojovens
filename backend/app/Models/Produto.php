<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    protected $table = 'produtos';

    protected $primaryKey = 'id_produto';

    public $timestamps = false;

    protected $fillable = [
        'nome',
        'descricao',
        'categoria',
        'quantidade_estoque',
        'preco',
        'ativo',
    ];

    protected $casts = [
        'quantidade_estoque' => 'integer',
        'preco' => 'decimal:2',
        'ativo' => 'boolean',
        'data_cadastro' => 'datetime',
    ];
}