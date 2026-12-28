<?php

namespace Tests\Feature;

use App\Models\Clientes;
use App\Models\Oficina;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class VeiculosControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_usuario_pode_criar_listar_editar_e_excluir_veiculo_da_propria_oficina(): void
    {
        $user = User::factory()->create();
        $oficina = Oficina::create([
            'user_id' => $user->id,
            'name' => 'Oficina Central',
            'email' => 'central@example.com',
        ]);
        $cliente = Clientes::create([
            'oficina_id' => $oficina->id,
            'name' => 'Maria Santos',
            'telefone' => '31999990000',
            'email' => null,
        ]);
        Sanctum::actingAs($user);

        $payload = [
            'oficina_id' => $oficina->id,
            'cliente_id' => $cliente->id,
            'marca' => 'Chevrolet',
            'modelo' => 'Onix LTZ',
            'placa' => 'ABC1D23',
            'ano' => 2022,
            'cor' => 'Prata',
            'km' => 32000,
        ];

        $created = $this->postJson('/api/veiculos', $payload)
            ->assertCreated()
            ->assertJsonPath('veiculo.cliente.name', 'Maria Santos');
        $id = $created->json('veiculo.id');

        $this->getJson('/api/veiculos?oficina_id=' . $oficina->id)
            ->assertOk()
            ->assertJsonPath('total', 1)
            ->assertJsonPath('data.0.placa', 'ABC1D23');

        $this->putJson('/api/veiculos/' . $id, array_merge($payload, [
            'modelo' => 'Onix Premier',
        ]))->assertOk()->assertJsonPath('veiculo.modelo', 'Onix Premier');

        $this->deleteJson('/api/veiculos/' . $id, ['oficina_id' => $oficina->id])
            ->assertOk();
        $this->assertDatabaseMissing('veiculos', ['id' => $id]);
    }

    public function test_usuario_nao_pode_listar_ou_vincular_veiculo_a_oficina_alheia(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $oficina = Oficina::create([
            'user_id' => $owner->id,
            'name' => 'Oficina Protegida',
            'email' => 'protegida@example.com',
        ]);
        $cliente = Clientes::create([
            'oficina_id' => $oficina->id,
            'name' => 'Cliente Protegido',
            'telefone' => '31999990000',
        ]);
        Sanctum::actingAs($otherUser);

        $this->getJson('/api/veiculos?oficina_id=' . $oficina->id)->assertNotFound();
        $this->postJson('/api/veiculos', [
            'oficina_id' => $oficina->id,
            'cliente_id' => $cliente->id,
            'marca' => 'Fiat',
            'modelo' => 'Argo',
            'placa' => 'XYZ1A23',
            'ano' => 2021,
        ])->assertNotFound();
    }
}
