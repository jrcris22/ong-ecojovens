<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jovem;

class JovemController extends Controller
{
    // Listar todos os jovens
    public function index()
    {
        return response()->json(Jovem::all());
    }

    // Cadastrar jovem
    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:100',
            'cpf' => 'nullable|string|max:14',
            'data_nascimento' => 'nullable|date',
            'telefone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:150',
            'endereco' => 'nullable|string|max:200',
            'cidade' => 'nullable|string|max:100',
            'estado' => 'nullable|string|size:2',
            'ativo' => 'nullable|boolean'
        ]);

        $jovem = Jovem::create($dados);

        return response()->json($jovem, 201);
    }

    // Exibir um jovem específico
    public function show($id)
    {
        $jovem = Jovem::find($id);

        if (!$jovem) {
            return response()->json([
                'erro' => 'Jovem não encontrado.'
            ], 404);
        }

        return response()->json($jovem);
    }

    // Atualizar jovem
    public function update(Request $request, $id)
    {
        $jovem = Jovem::find($id);

        if (!$jovem) {
            return response()->json([
                'erro' => 'Jovem não encontrado.'
            ], 404);
        }

        $dados = $request->validate([
            'nome' => 'sometimes|required|string|max:100',
            'cpf' => 'nullable|string|max:14',
            'data_nascimento' => 'nullable|date',
            'telefone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:150',
            'endereco' => 'nullable|string|max:200',
            'cidade' => 'nullable|string|max:100',
            'estado' => 'nullable|string|size:2',
            'ativo' => 'nullable|boolean'
        ]);

        $jovem->update($dados);

        return response()->json($jovem);
    }

    // Desativar jovem
    public function destroy($id)
    {
        $jovem = Jovem::find($id);

        if (!$jovem) {
            return response()->json([
                'erro' => 'Jovem não encontrado.'
            ], 404);
        }

        $jovem->update([
            'ativo' => false
        ]);

        return response()->json([
            'mensagem' => 'Jovem desativado com sucesso.'
        ]);
    }
}
