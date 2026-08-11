<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produto;

class ProdutoController extends Controller
{
    // Listar todos os produtos
    public function index()
    {
        return response()->json(Produto::all());
    }

    // Cadastrar produto
    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:100',
            'descricao' => 'nullable|string',
            'categoria' => 'nullable|string|max:100',
            'quantidade_estoque' => 'required|integer|min:0',
            'preco' => 'required|numeric|min:0',
            'ativo' => 'nullable|boolean'
        ]);

        $produto = Produto::create($dados);

        return response()->json($produto, 201);
    }

    // Exibir um produto específico
    public function show($id)
    {
        $produto = Produto::find($id);

        if (!$produto) {
            return response()->json([
                'erro' => 'Produto não encontrado.'
            ], 404);
        }

        return response()->json($produto);
    }

    // Atualizar produto
    public function update(Request $request, $id)
    {
        $produto = Produto::find($id);

        if (!$produto) {
            return response()->json([
                'erro' => 'Produto não encontrado.'
            ], 404);
        }

        $dados = $request->validate([
            'nome' => 'sometimes|required|string|max:100',
            'descricao' => 'nullable|string',
            'categoria' => 'nullable|string|max:100',
            'quantidade_estoque' => 'sometimes|required|integer|min:0',
            'preco' => 'sometimes|required|numeric|min:0',
            'ativo' => 'nullable|boolean'
        ]);

        $produto->update($dados);

        return response()->json($produto);
    }

    // Desativar produto
    public function destroy($id)
    {
        $produto = Produto::find($id);

        if (!$produto) {
            return response()->json([
                'erro' => 'Produto não encontrado.'
            ], 404);
        }

        $produto->update([
            'ativo' => false
        ]);

        return response()->json([
            'mensagem' => 'Produto desativado com sucesso.'
        ]);
    }
}