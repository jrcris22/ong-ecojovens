<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ItemVenda;

class ItemVendaController extends Controller
{
    // Listar todos os itens de venda
    public function index()
    {
        return response()->json(ItemVenda::all());
    }

    // Cadastrar item de venda
    public function store(Request $request)
    {
        $dados = $request->validate([
            'id_venda' => 'required|integer',
            'id_produto' => 'required|integer',
            'quantidade' => 'required|integer|min:1',
            'preco_unitario' => 'required|numeric|min:0',
            'subtotal' => 'required|numeric|min:0'
        ]);

        $itemVenda = ItemVenda::create($dados);

        return response()->json($itemVenda, 201);
    }

    // Exibir um item específico
    public function show($id)
    {
        $itemVenda = ItemVenda::find($id);

        if (!$itemVenda) {
            return response()->json([
                'erro' => 'Item de venda não encontrado.'
            ], 404);
        }

        return response()->json($itemVenda);
    }

    // Atualizar item de venda
    public function update(Request $request, $id)
    {
        $itemVenda = ItemVenda::find($id);

        if (!$itemVenda) {
            return response()->json([
                'erro' => 'Item de venda não encontrado.'
            ], 404);
        }

        $dados = $request->validate([
            'id_venda' => 'sometimes|required|integer',
            'id_produto' => 'sometimes|required|integer',
            'quantidade' => 'sometimes|required|integer|min:1',
            'preco_unitario' => 'sometimes|required|numeric|min:0',
            'subtotal' => 'sometimes|required|numeric|min:0'
        ]);

        $itemVenda->update($dados);

        return response()->json($itemVenda);
    }

    // Excluir item de venda
    public function destroy($id)
    {
        $itemVenda = ItemVenda::find($id);

        if (!$itemVenda) {
            return response()->json([
                'erro' => 'Item de venda não encontrado.'
            ], 404);
        }

        $itemVenda->delete();

        return response()->json([
            'mensagem' => 'Item de venda excluído com sucesso.'
        ]);
    }
}
