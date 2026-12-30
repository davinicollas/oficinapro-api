<?php

namespace App\Http\Controllers;

use App\Models\Clientes;
use App\Models\Oficina;
use App\Models\OrdemServico;
use App\Models\Veiculos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrdensController extends Controller
{
    public function resumo(Request $request)
    {
        $filters = $request->validate(['oficina_id' => ['required', 'integer']]);
        $oficina = $this->oficinaDoUsuario($request, (int) $filters['oficina_id']);
        abort_unless($oficina, 404, 'Oficina não encontrada.');

        $ordens = OrdemServico::where('oficina_id', $oficina->id);
        $porStatus = (clone $ordens)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return response()->json([
            'total_ordens' => (clone $ordens)->count(),
            'ordens' => [
                'aberta' => (int) ($porStatus['aberta'] ?? 0),
                'andamento' => (int) ($porStatus['andamento'] ?? 0),
                'peca' => (int) ($porStatus['peca'] ?? 0),
                'concluida' => (int) ($porStatus['concluida'] ?? 0),
            ],
            'total_servicos' => DB::table('itens_ordem_servico')
                ->join('ordens_servico', 'ordens_servico.id', '=', 'itens_ordem_servico.ordem_servico_id')
                ->where('ordens_servico.oficina_id', $oficina->id)
                ->where('itens_ordem_servico.tipo', 'mao')
                ->sum('itens_ordem_servico.quantidade'),
        ]);
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'oficina_id' => ['required', 'integer'],
            'status' => ['nullable', Rule::in(['aberta', 'andamento', 'peca', 'concluida'])],
            'search' => ['nullable', 'string', 'max:255'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);
        $oficina = $this->oficinaDoUsuario($request, (int) $filters['oficina_id']);
        abort_unless($oficina, 404, 'Oficina não encontrada.');

        $ordens = OrdemServico::with(['cliente', 'veiculo', 'itens'])
            ->where('oficina_id', $oficina->id)
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['search'] ?? null, function ($query, $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('id', 'like', "%{$search}%")
                        ->orWhere('descricao', 'like', "%{$search}%")
                        ->orWhereHas('cliente', fn ($cliente) => $cliente->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('veiculo', fn ($veiculo) => $veiculo->where('placa', 'like', "%{$search}%"));
                });
            })
            ->latest('id')
            ->paginate((int) ($filters['per_page'] ?? 15));

        $ordens->setCollection($ordens->getCollection()->map(fn (OrdemServico $ordem) => $this->formatar($ordem)));
        return response()->json($ordens);
    }

    public function show(Request $request, int $id)
    {
        $oficina = $this->oficinaSolicitada($request);
        $ordem = OrdemServico::with(['cliente', 'veiculo', 'itens'])
            ->where('oficina_id', $oficina->id)->findOrFail($id);

        return response()->json(['ordem' => $this->formatar($ordem)]);
    }

    public function store(Request $request)
    {
        $data = $this->validar($request);
        $oficina = $this->oficinaDoUsuario($request, (int) $data['oficina_id']);
        abort_unless($oficina, 404, 'Oficina não encontrada.');
        $this->validarVinculos($data, $oficina->id);

        $ordem = DB::transaction(function () use ($data, $oficina) {
            $ordem = OrdemServico::create(array_merge($data, ['oficina_id' => $oficina->id]));
            $ordem->itens()->createMany($data['itens']);
            return $ordem;
        });

        return response()->json([
            'message' => 'Ordem de serviço criada com sucesso.',
            'ordem' => $this->formatar($ordem->load(['cliente', 'veiculo', 'itens'])),
        ], 201);
    }

    public function update(Request $request, int $id)
    {
        $data = $this->validar($request);
        $oficina = $this->oficinaDoUsuario($request, (int) $data['oficina_id']);
        abort_unless($oficina, 404, 'Oficina não encontrada.');
        $this->validarVinculos($data, $oficina->id);
        $ordem = OrdemServico::where('oficina_id', $oficina->id)->findOrFail($id);

        DB::transaction(function () use ($ordem, $data): void {
            $ordem->update(collect($data)->except('itens')->all());
            $ordem->itens()->delete();
            $ordem->itens()->createMany($data['itens']);
        });

        return response()->json([
            'message' => 'Ordem de serviço atualizada com sucesso.',
            'ordem' => $this->formatar($ordem->fresh(['cliente', 'veiculo', 'itens'])),
        ]);
    }

    public function destroy(Request $request, int $id)
    {
        $oficina = $this->oficinaSolicitada($request);
        OrdemServico::where('oficina_id', $oficina->id)->findOrFail($id)->delete();
        return response()->json(['message' => 'Ordem de serviço excluída com sucesso.']);
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'oficina_id' => ['required', 'integer'],
            'cliente_id' => ['required', 'integer'],
            'veiculo_id' => ['required', 'integer'],
            'status' => ['required', Rule::in(['aberta', 'andamento', 'peca', 'concluida'])],
            'data_entrada' => ['required', 'date'],
            'data_previsao' => ['nullable', 'date', 'after_or_equal:data_entrada'],
            'descricao' => ['required', 'string', 'max:5000'],
            'desconto' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'forma_pagamento' => ['nullable', 'string', 'max:40'],
            'observacao' => ['nullable', 'string', 'max:5000'],
            'itens' => ['required', 'array', 'min:1'],
            'itens.*.descricao' => ['required', 'string', 'max:255'],
            'itens.*.tipo' => ['required', Rule::in(['peca', 'mao'])],
            'itens.*.quantidade' => ['required', 'integer', 'min:1', 'max:9999'],
            'itens.*.valor_unitario' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
        ]);
    }

    private function validarVinculos(array $data, int $oficinaId): void
    {
        abort_unless(Clientes::where('oficina_id', $oficinaId)->whereKey($data['cliente_id'])->exists(), 422, 'Selecione um cliente cadastrado nesta oficina.');
        abort_unless(Veiculos::where('oficina_id', $oficinaId)->where('cliente_id', $data['cliente_id'])->whereKey($data['veiculo_id'])->exists(), 422, 'Selecione um veículo deste cliente cadastrado nesta oficina.');
    }

    private function oficinaSolicitada(Request $request): Oficina
    {
        $data = $request->validate(['oficina_id' => ['required', 'integer']]);
        $oficina = $this->oficinaDoUsuario($request, (int) $data['oficina_id']);
        abort_unless($oficina, 404, 'Oficina não encontrada.');
        return $oficina;
    }

    private function oficinaDoUsuario(Request $request, int $oficinaId): ?Oficina
    {
        return Oficina::where('user_id', $request->user()->id)->find($oficinaId);
    }

    private function formatar(OrdemServico $ordem): array
    {
        $subtotal = (float) $ordem->itens->sum(fn ($item) => $item->quantidade * (float) $item->valor_unitario);
        return array_merge($ordem->toArray(), [
            'subtotal' => round($subtotal, 2),
            'total' => round(max($subtotal - (float) $ordem->desconto, 0), 2),
        ]);
    }
}
