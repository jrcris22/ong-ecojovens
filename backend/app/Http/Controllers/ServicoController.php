<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Servico;

class ServicoController extends Controller
{
    // Listar todos os serviços
    public function index()
    {
        return response()->json(Servico::all());
    }

    // Cadastrar serviço
    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:100',
            'descricao' => 'nullable|string',
            'categoria' => 'nullable|string|max:100',
            'valor' => 'required|numeric|min:0',
            'id_jovem' => 'nullable|integer',
            'id_professor' => 'nullable|integer',
            'status' => 'nullable|in:AGENDADO,EM_ANDAMENTO,CONCLUIDO,CANCELADO',
            'data_servico' => 'nullable|date'
        ]);

        $servico = Servico::create($dados);

        return response()->json($servico, 201);
    }

    // Exibir um serviço específico
    public function show($id)
    {
        $servico = Servico::find($id);

        if (!$servico) {
            return response()->json([
                'erro' => 'Serviço não encontrado.'
            ], 404);
        }

        return response()->json($servico);
    }

    // Atualizar serviço
    public function update(Request $request, $id)
    {
        $servico = Servico::find($id);

        if (!$servico) {
            return response()->json([
                'erro' => 'Serviço não encontrado.'
            ], 404);
        }

        $dados = $request->validate([
            'nome' => 'sometimes|required|string|max:100',
            'descricao' => 'nullable|string',
            'categoria' => 'nullable|string|max:100',
            'valor' => 'sometimes|required|numeric|min:0',
            'id_jovem' => 'nullable|integer',
            'id_professor' => 'nullable|integer',
            'status' => 'nullable|in:AGENDADO,EM_ANDAMENTO,CONCLUIDO,CANCELADO',
            'data_servico' => 'nullable|date'
        ]);

        $servico->update($dados);

        return response()->json($servico);
    }

    // Cancelar serviço
    public function destroy($id)
    {
        $servico = Servico::find($id);

        if (!$servico) {
            return response()->json([
                'erro' => 'Serviço não encontrado.'
            ], 404);
        }

        $servico->update([
            'status' => 'CANCELADO'
        ]);

        return response()->json([
            'mensagem' => 'Serviço cancelado com sucesso.'
        ]);
    }
}