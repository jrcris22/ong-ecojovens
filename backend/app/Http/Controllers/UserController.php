<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    // Listar todos os usuários
    public function index()
    {
        return response()->json(User::all());
    }

    // Cadastrar usuário
    public function register(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:100',
            'email' => 'required|email|unique:usuarios,email',
            'senha' => 'required|string|min:6',
            'perfil' => 'required|in:ADMINISTRADOR,FUNCIONARIO,VOLUNTARIO',
            'ativo' => 'nullable|boolean'
        ]);

        $usuario = User::create([
            'nome' => $dados['nome'],
            'email' => $dados['email'],
            'senha' => bcrypt($dados['senha']),
            'perfil' => $dados['perfil'],
            'ativo' => $dados['ativo'] ?? true
        ]);

        return response()->json($usuario, 201);
    }

    // Exibir um usuário
    public function show($id)
    {
        $usuario = User::find($id);

        if (!$usuario) {
            return response()->json([
                'erro' => 'Usuário não encontrado.'
            ], 404);
        }

        return response()->json($usuario);
    }

    // Atualizar usuário
    public function update(Request $request, $id)
    {
        $usuario = User::find($id);

        if (!$usuario) {
            return response()->json([
                'erro' => 'Usuário não encontrado.'
            ], 404);
        }

        $dados = $request->validate([
            'nome' => 'sometimes|required|string|max:100',
            'email' => 'sometimes|required|email|unique:usuarios,email,' . $id . ',id_usuario',
            'senha' => 'nullable|string|min:6',
            'perfil' => 'sometimes|required|in:ADMINISTRADOR,FUNCIONARIO,VOLUNTARIO',
            'ativo' => 'nullable|boolean'
        ]);

        if (isset($dados['senha'])) {
            $dados['senha'] = bcrypt($dados['senha']);
        } else {
            unset($dados['senha']);
        }

        $usuario->update($dados);

        return response()->json($usuario);
    }

    // Excluir usuário
    public function destroy($id)
    {
        $usuario = User::find($id);

        if (!$usuario) {
            return response()->json([
                'erro' => 'Usuário não encontrado.'
            ], 404);
        }

        $usuario->delete();

        return response()->json([
            'mensagem' => 'Usuário excluído com sucesso.'
        ]);
    }
}
