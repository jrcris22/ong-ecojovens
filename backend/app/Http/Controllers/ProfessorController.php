<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Professor;

class ProfessorController extends Controller
{
    // Listar todos os professores
    public function index()
    {
        return response()->json(Professor::all());
    }

    // Cadastrar professor
    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:100',
            'cpf' => 'nullable|string|max:14',
            'telefone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:150',
            'especialidade' => 'nullable|string|max:100',
            'ativo' => 'nullable|boolean'
        ]);

        $professor = Professor::create($dados);

        return response()->json($professor, 201);
    }

    // Exibir um professor específico
    public function show($id)
    {
        $professor = Professor::find($id);

        if (!$professor) {
            return response()->json([
                'erro' => 'Professor não encontrado.'
            ], 404);
        }

        return response()->json($professor);
    }

    // Atualizar professor
    public function update(Request $request, $id)
    {
        $professor = Professor::find($id);

        if (!$professor) {
            return response()->json([
                'erro' => 'Professor não encontrado.'
            ], 404);
        }

        $dados = $request->validate([
            'nome' => 'sometimes|required|string|max:100',
            'cpf' => 'nullable|string|max:14',
            'telefone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:150',
            'especialidade' => 'nullable|string|max:100',
            'ativo' => 'nullable|boolean'
        ]);

        $professor->update($dados);

        return response()->json($professor);
    }

    // Desativar professor
    public function destroy($id)
    {
        $professor = Professor::find($id);

        if (!$professor) {
            return response()->json([
                'erro' => 'Professor não encontrado.'
            ], 404);
        }

        $professor->update([
            'ativo' => false
        ]);

        return response()->json([
            'mensagem' => 'Professor desativado com sucesso.'
        ]);
    }
    
}