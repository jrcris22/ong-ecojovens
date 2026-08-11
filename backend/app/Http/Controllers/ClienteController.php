<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;

class ClienteController extends Controller
{
    // Listar todos os clientes
    public function index()
    {
        return response()->json(Cliente::all());
    }

    // Cadastrar cliente
    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:100',
            'cpf_cnpj' => 'nullable|string|max:18',
            'telefone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:150',
            'endereco' => 'nullable|string|max:200',
            'cidade' => 'nullable|string|max:100',
            'estado' => 'nullable|string|size:2'
        ]);

        $cliente = Cliente::create($dados);

        return response()->json($cliente, 201);
    }

    // Exibir um cliente específico
    public function show($id)
    {
        $cliente = Cliente::find($id);

        if (!$cliente) {
            return response()->json([
                'erro' => 'Cliente não encontrado.'
            ], 404);
        }

        return response()->json($cliente);
    }

    // Atualizar cliente
    public function update(Request $request, $id)
    {
        $cliente = Cliente::find($id);

        if (!$cliente) {
            return response()->json([
                'erro' => 'Cliente não encontrado.'
            ], 404);
        }

        $dados = $request->validate([
            'nome' => 'sometimes|required|string|max:100',
            'cpf_cnpj' => 'nullable|string|max:18',
            'telefone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:150',
            'endereco' => 'nullable|string|max:200',
            'cidade' => 'nullable|string|max:100',
            'estado' => 'nullable|string|size:2'
        ]);

        $cliente->update($dados);

        return response()->json($cliente);
    }

    // Excluir cliente
    public function destroy($id)
    {
        $cliente = Cliente::find($id);

        if (!$cliente) {
            return response()->json([
                'erro' => 'Cliente não encontrado.'
            ], 404);
        }

        $cliente->delete();

        return response()->json([
            'mensagem' => 'Cliente excluído com sucesso.'
        ]);
    }
}