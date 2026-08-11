<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venda extends Model
{
    protected $table = 'vendas';

    protected $primaryKey = 'id_venda';

    public $timestamps = false;

    protected $fillable = [
        'id_cliente',
        'id_usuario',
        'data_venda',
        'valor_total',
        'forma_pagamento',
        'status',
    ];

    protected $casts = [
        'id_cliente' => 'integer',
        'id_usuario' => 'integer',
        'data_venda' => 'datetime',
        'valor_total' => 'decimal:2',
    ];
}