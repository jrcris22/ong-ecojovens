<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemVenda extends Model
{
    protected $table = 'itens_venda';

    protected $primaryKey = 'id_item';

    public $timestamps = false;

    protected $fillable = [
        'id_venda',
        'id_produto',
        'quantidade',
        'preco_unitario',
        'subtotal',
    ];

    protected $casts = [
        'id_venda' => 'integer',
        'id_produto' => 'integer',
        'quantidade' => 'integer',
        'preco_unitario' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];
}