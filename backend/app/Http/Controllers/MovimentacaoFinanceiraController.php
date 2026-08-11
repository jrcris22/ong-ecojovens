<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MovimentacaoFinanceira;

class MovimentacaoFinanceiraController extends Controller
{
    // Listar todas as movimentações
    public function index()
    {
        return response()->json(
            MovimentacaoFinanceira::all()
        );
    }

    // Cadastrar movimentação
    public function store(Request $request)
    {
        $dados = $request->validate([
            'id_venda' => 'nullable|integer',
            'id_servico' => 'nullable|integer',
            'id_usuario' => 'nullable|integer',
            'tipo' => 'required|in:ENTRADA,SAIDA',
            'descricao' => 'required|string|max:255',
            'valor' => 'required|numeric|min:0',
            'data_movimentacao' => 'nullable|date',
            'categoria' => 'nullable|string|max:100',
            'observacao' => 'nullable|string'
        ]);

        $movimentacao = MovimentacaoFinanceira::create($dados);

        return response()->json($movimentacao, 201);
    }

    // Exibir uma movimentação específica
    public function show($id)
    {
        $movimentacao = MovimentacaoFinanceira::find($id);

        if (!$movimentacao) {
            return response()->json([
                'erro' => 'Movimentação financeira não encontrada.'
            ], 404);
        }

        return response()->json($movimentacao);
    }

    // Atualizar movimentação
    public function update(Request $request, $id)
    {
        $movimentacao = MovimentacaoFinanceira::find($id);

        if (!$movimentacao) {
            return response()->json([
                'erro' => 'Movimentação financeira não encontrada.'
            ], 404);
        }

        $dados = $request->validate([
            'id_venda' => 'nullable|integer',
            'id_servico' => 'nullable|integer',
            'id_usuario' => 'nullable|integer',
            'tipo' => 'sometimes|required|in:ENTRADA,SAIDA',
            'descricao' => 'sometimes|required|string|max:255',
            'valor' => 'sometimes|required|numeric|min:0',
            'data_movimentacao' => 'nullable|date',
            'categoria' => 'nullable|string|max:100',
            'observacao' => 'nullable|string'
        ]);

        $movimentacao->update($dados);

        return response()->json($movimentacao);
    }

    // Excluir movimentação
    public function destroy($id)
    {
        $movimentacao = MovimentacaoFinanceira::find($id);

        if (!$movimentacao) {
            return response()->json([
                'erro' => 'Movimentação financeira não encontrada.'
            ], 404);
        }

        $movimentacao->delete();

        return response()->json([
            'mensagem' => 'Movimentação financeira excluída com sucesso.'
        ]);
    }
}
