<?php

namespace App\Http\Controllers;

use App\Models\Oficina;
use Illuminate\Http\Request;

class OficinaController extends Controller
{
    public function dashboard()
    {
        return $this->tela('dashboard');
    }

    public function ordens()
    {
        return $this->tela('ordens');
    }

    public function detalheOrdem()
    {
        return $this->tela('os-detalhe');
    }

    public function clientes()
    {
        return $this->tela('clientes');
    }

    public function veiculos()
    {
        return $this->tela('veiculos');
    }

    public function oficina()
    {
        return $this->tela('oficina');
    }

    private function tela(string $tela)
    {
        return view('dashboard', ['telaInicial' => $tela]);
    }

    public function index(Request $request)
    {
        return response()->json([
            'oficinas' => Oficina::where('user_id', $request->user()->id)
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $oficina = Oficina::where('user_id', $request->user()->id)->find($id);

        if (!$oficina) {
            return response()->json([
                'message' => 'Nenhuma oficina vinculada a este usuario.',
            ], 404);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:oficinas,email,' . $oficina->id],
            'proprietario' => ['nullable', 'string', 'max:255'],
            'tel'     => ['nullable', 'string', 'max:20'],
            'cnpj'    => ['nullable', 'string', 'max:18'],
            'horario' => ['nullable', 'string', 'max:255'],
            'end'     => ['nullable', 'string', 'max:255'],
            'cidade'  => ['nullable', 'string', 'max:100'],
            'uf'      => ['nullable', 'string', 'size:2'],
            'cep'     => ['nullable', 'string', 'max:9']
          
        ]);

        $oficina->update($data);

        return response()->json([
            'message' => 'Oficina atualizada com sucesso!',
            'oficina' => $oficina->fresh(),
        ]);
    }


    public function insert(Request $request){
        $data = $request->validate([
            
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:oficinas,email,'],
            'proprietario' => ['nullable', 'string', 'max:255'],
            'tel'     => ['nullable', 'string', 'max:20'],
            'cnpj'    => ['nullable', 'string', 'max:18'],
            'horario' => ['nullable', 'string', 'max:255'],
            'end'     => ['nullable', 'string', 'max:255'],
            'cidade'  => ['nullable', 'string', 'max:100'],
            'uf'      => ['nullable', 'string', 'size:2'],
            'cep'     => ['nullable', 'string', 'max:9']
        ]);

        $oficina = Oficina::create([
            'user_id' => $request->user()->id,
            'name' => $data['name'],
            'email' => $data['email'],
            'proprietario' => $data['proprietario'] ?? null,
            'tel'    => $data['tel'] ?? null,
            'cnpj'    => $data['cnpj'] ?? null,
            'horario'    => $data['horario'] ?? null,
            'end'    => $data['end'] ?? null,
            'cidade'    => $data['cidade'] ?? null,
            'uf'    => $data['uf'] ?? null,
            'cep'    => $data['cep'] ?? null,

        ]);

        return response()->json([
            'message' => 'Oficina criada com sucesso!',
            'oficina' => $oficina,
        ], 201);
    }
}
