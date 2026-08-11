<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\JovemController;
use App\Http\Controllers\ProfessorController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\ServicoController;
use App\Http\Controllers\VendaController;
use App\Http\Controllers\ItemVendaController;
use App\Http\Controllers\MovimentacaoFinanceiraController;


/*
|--------------------------------------------------------------------------
| Usuários
|--------------------------------------------------------------------------
*/

// Listar usuários
Route::get('/users', [UserController::class, 'index']);

// Cadastrar usuário
Route::post('/register', [UserController::class, 'register']);

// Exibir usuário
Route::get('/users/{id}', [UserController::class, 'show']);

// Atualizar usuário
Route::put('/users/{id}', [UserController::class, 'update']);

// Excluir usuário
Route::delete('/users/{id}', [UserController::class, 'destroy']);


/*
|--------------------------------------------------------------------------
| Clientes
|--------------------------------------------------------------------------
*/

Route::get('/clientes', [ClienteController::class, 'index']);
Route::post('/clientes', [ClienteController::class, 'store']);
Route::get('/clientes/{id}', [ClienteController::class, 'show']);
Route::put('/clientes/{id}', [ClienteController::class, 'update']);
Route::delete('/clientes/{id}', [ClienteController::class, 'destroy']);


/*
|--------------------------------------------------------------------------
| Jovens
|--------------------------------------------------------------------------
*/

Route::get('/jovens', [JovemController::class, 'index']);
Route::post('/jovens', [JovemController::class, 'store']);
Route::get('/jovens/{id}', [JovemController::class, 'show']);
Route::put('/jovens/{id}', [JovemController::class, 'update']);
Route::delete('/jovens/{id}', [JovemController::class, 'destroy']);


/*
|--------------------------------------------------------------------------
| Professores
|--------------------------------------------------------------------------
*/

Route::get('/professores', [ProfessorController::class, 'index']);
Route::post('/professores', [ProfessorController::class, 'store']);
Route::get('/professores/{id}', [ProfessorController::class, 'show']);
Route::put('/professores/{id}', [ProfessorController::class, 'update']);
Route::delete('/professores/{id}', [ProfessorController::class, 'destroy']);


/*
|--------------------------------------------------------------------------
| Produtos
|--------------------------------------------------------------------------
*/

Route::get('/produtos', [ProdutoController::class, 'index']);
Route::post('/produtos', [ProdutoController::class, 'store']);
Route::get('/produtos/{id}', [ProdutoController::class, 'show']);
Route::put('/produtos/{id}', [ProdutoController::class, 'update']);
Route::delete('/produtos/{id}', [ProdutoController::class, 'destroy']);


/*
|--------------------------------------------------------------------------
| Serviços
|--------------------------------------------------------------------------
*/

Route::get('/servicos', [ServicoController::class, 'index']);
Route::post('/servicos', [ServicoController::class, 'store']);
Route::get('/servicos/{id}', [ServicoController::class, 'show']);
Route::put('/servicos/{id}', [ServicoController::class, 'update']);
Route::delete('/servicos/{id}', [ServicoController::class, 'destroy']);


/*
|--------------------------------------------------------------------------
| Vendas
|--------------------------------------------------------------------------
*/

Route::get('/vendas', [VendaController::class, 'index']);
Route::post('/vendas', [VendaController::class, 'store']);
Route::get('/vendas/{id}', [VendaController::class, 'show']);
Route::put('/vendas/{id}', [VendaController::class, 'update']);
Route::delete('/vendas/{id}', [VendaController::class, 'destroy']);


/*
|--------------------------------------------------------------------------
| Itens de Venda
|--------------------------------------------------------------------------
*/

Route::get('/itens-venda', [ItemVendaController::class, 'index']);
Route::post('/itens-venda', [ItemVendaController::class, 'store']);
Route::get('/itens-venda/{id}', [ItemVendaController::class, 'show']);
Route::put('/itens-venda/{id}', [ItemVendaController::class, 'update']);
Route::delete('/itens-venda/{id}', [ItemVendaController::class, 'destroy']);


/*
|--------------------------------------------------------------------------
| Movimentações Financeiras
|--------------------------------------------------------------------------
*/

Route::get('/movimentacoes-financeiras', [MovimentacaoFinanceiraController::class, 'index']);
Route::post('/movimentacoes-financeiras', [MovimentacaoFinanceiraController::class, 'store']);
Route::get('/movimentacoes-financeiras/{id}', [MovimentacaoFinanceiraController::class, 'show']);
Route::put('/movimentacoes-financeiras/{id}', [MovimentacaoFinanceiraController::class, 'update']);
Route::delete('/movimentacoes-financeiras/{id}', [MovimentacaoFinanceiraController::class, 'destroy']);