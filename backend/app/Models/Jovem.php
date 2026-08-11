<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jovem extends Model
{
    use HasFactory;

    protected $table = 'jovens';

    protected $primaryKey = 'id_jovem';

    public $timestamps = false;

    protected $fillable = [
        'nome',
        'cpf',
        'data_nascimento',
        'telefone',
        'email',
        'endereco',
        'cidade',
        'estado',
        'ativo'
    ];

    protected $casts = [
        'data_nascimento' => 'date',
        'ativo' => 'boolean',
        'data_cadastro' => 'datetime'
    ];
}