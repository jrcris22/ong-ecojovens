<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovimentacaoFinanceira extends Model
{
    protected $table = 'movimentacoes_financeiras';

    protected $primaryKey = 'id_movimentacao';

    public $timestamps = false;

    protected $fillable = [
        'id_venda',
        'id_servico',
        'id_usuario',
        'tipo',
        'descricao',
        'valor',
        'data_movimentacao',
        'categoria',
        'observacao'
    ];

    protected $casts = [
        'valor' => 'decimal:2',
        'data_movimentacao' => 'datetime',
    ];
}