<?php

namespace App\Http\Controllers;

use App\Models\Clientes;
use App\Models\Oficina;
use App\Models\Veiculos;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VeiculosController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'oficina_id' => ['required', 'integer'],
            'search' => ['nullable', 'string', 'max:255'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);
        $oficina = $this->oficinaDoUsuario($request, (int) $filters['oficina_id']);
        abort_unless($oficina, 404, 'Oficina não encontrada.');

        $veiculos = Veiculos::with('cliente')
            ->where('oficina_id', $oficina->id)
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('placa', 'like', "%{$search}%")
                        ->orWhere('marca', 'like', "%{$search}%")
                        ->orWhere('modelo', 'like', "%{$search}%")
                        ->orWhereHas('cliente', function ($cliente) use ($search) {
                            $cliente->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('modelo')
            ->paginate((int) ($filters['per_page'] ?? 10));

        return response()->json($veiculos);
    }

    public function store(Request $request)
    {
        $data = $this->validarDados($request);
        $oficina = $this->oficinaDoUsuario($request, (int) $data['oficina_id']);
        abort_unless($oficina, 404, 'Oficina não encontrada.');
        $this->validarClienteDaOficina((int) $data['cliente_id'], $oficina->id);
        $this->validarPlaca($request, $oficina->id);

        $veiculo = Veiculos::create(array_merge($data, ['oficina_id' => $oficina->id]));

        return response()->json([
            'message' => 'Veículo cadastrado com sucesso.',
            'veiculo' => $veiculo->load('cliente'),
        ], 201);
    }

    public function update(Request $request, int $id)
    {
        $data = $this->validarDados($request);
        $oficina = $this->oficinaDoUsuario($request, (int) $data['oficina_id']);
        abort_unless($oficina, 404, 'Oficina não encontrada.');
        $veiculo = Veiculos::where('oficina_id', $oficina->id)->findOrFail($id);
        $this->validarClienteDaOficina((int) $data['cliente_id'], $oficina->id);
        $this->validarPlaca($request, $oficina->id, $veiculo->id);

        $veiculo->update($data);

        return response()->json([
            'message' => 'Veículo atualizado com sucesso.',
            'veiculo' => $veiculo->fresh('cliente'),
        ]);
    }

    public function destroy(Request $request, int $id)
    {
        $data = $request->validate(['oficina_id' => ['required', 'integer']]);
        $oficina = $this->oficinaDoUsuario($request, (int) $data['oficina_id']);
        abort_unless($oficina, 404, 'Oficina não encontrada.');
        Veiculos::where('oficina_id', $oficina->id)->findOrFail($id)->delete();

        return response()->json(['message' => 'Veículo excluído com sucesso.']);
    }

    private function validarDados(Request $request): array
    {
        return $request->validate([
            'oficina_id' => ['required', 'integer'],
            'cliente_id' => ['required', 'integer'],
            'marca' => ['required', 'string', 'max:100'],
            'modelo' => ['required', 'string', 'max:150'],
            'placa' => ['required', 'string', 'max:10'],
            'ano' => ['required', 'integer', 'between:1960,2100'],
            'cor' => ['nullable', 'string', 'max:60'],
            'km' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    private function validarPlaca(Request $request, int $oficinaId, ?int $ignoreId = null): void
    {
        $request->validate([
            'placa' => [Rule::unique('veiculos', 'placa')
                ->where('oficina_id', $oficinaId)
                ->ignore($ignoreId)],
        ]);
    }

    private function validarClienteDaOficina(int $clienteId, int $oficinaId): void
    {
        abort_unless(
            Clientes::where('oficina_id', $oficinaId)->whereKey($clienteId)->exists(),
            422,
            'Selecione um cliente cadastrado nesta oficina.'
        );
    }

    private function oficinaDoUsuario(Request $request, int $oficinaId): ?Oficina
    {
        return Oficina::where('user_id', $request->user()->id)->find($oficinaId);
    }
}
