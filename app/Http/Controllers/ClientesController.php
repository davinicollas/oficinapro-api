<?php

namespace App\Http\Controllers;

use App\Models\Clientes;
use App\Models\Oficina;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClientesController extends Controller
{
   
    public function clientes()
    {
        return $this->tela('clientes');
    }

    private function tela(string $tela)
    {
        return view('dashboard', ['telaInicial' => $tela]);
    }

    public function index(Request $request)
    {
        $data = $request->validate([
            'oficina_id' => ['required', 'integer'],
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $oficina = $this->oficinaDoUsuario($request, (int) $data['oficina_id']);
        abort_unless($oficina, 404, 'Oficina não encontrada.');

        $clientes = Clientes::withCount('veiculos')->where('oficina_id', $oficina->id)
            ->when($data['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('telefone', 'like', "%{$search}%")
                        ->orWhere('cpf', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate((int) ($data['per_page'] ?? 10));

        return response()->json($clientes);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate(['oficina_id' => ['required', 'integer']]);
        $oficina = $this->oficinaDoUsuario($request, (int) $data['oficina_id']);
        abort_unless($oficina, 404, 'Oficina não encontrada.');
        $clientes = Clientes::where('oficina_id', $oficina->id)->find($id);

        if (!$clientes) {
            return response()->json([
                'message' => 'Nenhum cliente vinculado nessa oficina.',
            ], 404);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('clientes', 'email')->where('oficina_id', $oficina->id)->ignore($clientes->id)],
            'telefone' => ['required', 'string', 'max:20'],
            'cpf' => ['nullable', 'string', 'max:18'],
        ]);

        $clientes->update($data);

        return response()->json([
            'message' => 'Cliente atualizado com sucesso!',
            'cliente' => $clientes->fresh(),
        ]);
    }

    public function insert(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'telefone' => ['required', 'string', 'max:20'],
            'cpf' => ['nullable', 'string', 'max:18'],
            'oficina_id' => ['required', 'integer'],
        ]);
        $oficina = $this->oficinaDoUsuario($request, (int) $data['oficina_id']);
        abort_unless($oficina, 404, 'Oficina não encontrada.');
        $request->validate([
            'email' => ['nullable', Rule::unique('clientes', 'email')->where('oficina_id', $oficina->id)],
        ]);

        $clientes = Clientes::create([
            'oficina_id' => $oficina->id,
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'telefone' => $data['telefone'],
            'cpf' => $data['cpf'] ?? null,
        ]);

        return response()->json([
            'message' => 'Cliente criada com sucesso!',
            'cliente' => $clientes,
        ], 201);
    }

    public function destroy(Request $request, $id)
    {
        $data = $request->validate(['oficina_id' => ['required', 'integer']]);
        $oficina = $this->oficinaDoUsuario($request, (int) $data['oficina_id']);
        abort_unless($oficina, 404, 'Oficina não encontrada.');
        $cliente = Clientes::where('oficina_id', $oficina->id)->findOrFail($id);
        $cliente->delete();

        return response()->json(['message' => 'Cliente excluído com sucesso.']);
    }

    private function oficinaDoUsuario(Request $request, int $oficinaId): ?Oficina
    {
        return Oficina::where('user_id', $request->user()->id)->find($oficinaId);
    }
}
