<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venda;

class VendaController extends Controller
{
    // Listar todas as vendas
    public function index()
    {
        return response()->json(Venda::all());
    }

    // Cadastrar venda
    public function store(Request $request)
    {
        $dados = $request->validate([
            'id_cliente' => 'nullable|integer',
            'id_usuario' => 'nullable|integer',
            'valor_total' => 'required|numeric|min:0',
            'forma_pagamento' => 'required|in:DINHEIRO,PIX,CARTAO_CREDITO,CARTAO_DEBITO',
            'status' => 'nullable|in:PENDENTE,PAGA,CANCELADA'
        ]);

        $venda = Venda::create($dados);

        return response()->json($venda, 201);
    }

    // Exibir uma venda específica
    public function show($id)
    {
        $venda = Venda::find($id);

        if (!$venda) {
            return response()->json([
                'erro' => 'Venda não encontrada.'
            ], 404);
        }

        return response()->json($venda);
    }

    // Atualizar venda
    public function update(Request $request, $id)
    {
        $venda = Venda::find($id);

        if (!$venda) {
            return response()->json([
                'erro' => 'Venda não encontrada.'
            ], 404);
        }

        $dados = $request->validate([
            'id_cliente' => 'nullable|integer',
            'id_usuario' => 'nullable|integer',
            'valor_total' => 'sometimes|required|numeric|min:0',
            'forma_pagamento' => 'sometimes|required|in:DINHEIRO,PIX,CARTAO_CREDITO,CARTAO_DEBITO',
            'status' => 'nullable|in:PENDENTE,PAGA,CANCELADA'
        ]);

        $venda->update($dados);

        return response()->json($venda);
    }

    // Cancelar venda
    public function destroy($id)
    {
        $venda = Venda::find($id);

        if (!$venda) {
            return response()->json([
                'erro' => 'Venda não encontrada.'
            ], 404);
        }

        $venda->update([
            'status' => 'CANCELADA'
        ]);

        return response()->json([
            'mensagem' => 'Venda cancelada com sucesso.'
        ]);
    }
}