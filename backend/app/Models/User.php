<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /*
    |--------------------------------------------------------------------------
    | Configurações da tabela
    |--------------------------------------------------------------------------
    */

    protected $table = 'usuarios';

    protected $primaryKey = 'id_usuario';

    public $timestamps = false;


    /*
    |--------------------------------------------------------------------------
    | Campos permitidos para cadastro/atualização
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'nome',
        'email',
        'senha',
        'perfil',
        'ativo'
    ];


    /*
    |--------------------------------------------------------------------------
    | Campos ocultos nas respostas da API
    |--------------------------------------------------------------------------
    */

    protected $hidden = [
        'senha'
    ];


    /*
    |--------------------------------------------------------------------------
    | Conversão de tipos
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'ativo' => 'boolean',
    ];


    /*
    |--------------------------------------------------------------------------
    | Laravel utiliza "password" por padrão.
    | Como nosso banco usa "senha", informamos isso aqui.
    |--------------------------------------------------------------------------
    */

    public function getAuthPassword()
    {
        return $this->senha;
    }
}
