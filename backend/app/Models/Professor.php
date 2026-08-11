<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Professor extends Model
{
    use HasFactory;

    protected $table = 'professores';

    protected $primaryKey = 'id_professor';

    public $timestamps = false;

    protected $fillable = [
        'nome',
        'cpf',
        'telefone',
        'email',
        'especialidade',
        'ativo',
        'data_cadastro'
    ];

    protected $casts = [
        'ativo' => 'boolean',
        'data_cadastro' => 'datetime'
    ];
}