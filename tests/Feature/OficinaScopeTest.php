<?php // Abre o arquivo PHP que contém os testes de escopo das oficinas.

namespace Tests\Feature; // Mantém os testes no namespace de testes de funcionalidade do Laravel.

use App\Models\Oficina; // Importa o model Oficina para criar registros de teste.
use App\Models\User; // Importa o model User para criar os donos das oficinas.
use Illuminate\Database\Schema\Blueprint; // Importa a definição de colunas usadas nas tabelas temporárias.
use Illuminate\Support\Facades\Schema; // Importa a API do Laravel para criar o schema SQLite em memória.
use Laravel\Sanctum\Sanctum; // Importa o helper que autentica um usuário nos testes da API.
use Tests\TestCase; // Importa a classe base que fornece os métodos de teste HTTP.

class OficinaScopeTest extends TestCase // Declara os testes de isolamento das oficinas por usuário.
{ // Inicia o corpo da classe de testes.
    protected function setUp(): void // Prepara um schema isolado para cada teste desta classe.
    { // Inicia a preparação do teste.
        parent::setUp(); // Inicializa a aplicação Laravel antes de acessar o banco.

        Schema::create('users', function (Blueprint $table): void { // Cria a tabela mínima de usuários no SQLite em memória.
            $table->id(); // Cria a chave primária usada por user_id.
            $table->string('name'); // Cria o nome necessário pela factory de usuários.
            $table->string('email')->unique(); // Cria o e-mail único necessário pela factory.
            $table->timestamp('email_verified_at')->nullable(); // Cria a coluna de verificação preenchida pela factory.
            $table->string('password'); // Cria a coluna de senha preenchida pela factory.
            $table->rememberToken(); // Cria o token de lembrança esperado pelo model User.
            $table->timestamps(); // Cria created_at e updated_at esperados pelo Eloquent.
        }); // Finaliza a tabela temporária de usuários.

        Schema::create('oficinas', function (Blueprint $table): void { // Cria a tabela mínima usada pelos endpoints de oficina.
            $table->id(); // Cria a chave primária de cada oficina.
            $table->unsignedBigInteger('user_id')->nullable(); // Cria o vínculo da oficina ao usuário dono.
            $table->string('name'); // Cria o nome da oficina validado e retornado pela API.
            $table->string('email')->unique(); // Cria o e-mail único validado pela API.
            $table->string('proprietario')->nullable(); // Cria o proprietário opcional da oficina.
            $table->timestamps(); // Cria created_at e updated_at esperados pelo Eloquent.
        }); // Finaliza a tabela temporária de oficinas.
    } // Finaliza a preparação do schema de teste.

    public function test_usuario_lista_apenas_as_proprias_oficinas(): void // Verifica se a listagem respeita o dono autenticado.
    { // Inicia o teste da listagem isolada.
        $usuario = User::factory()->create(); // Cria o usuário que fará a chamada autenticada.
        $outroUsuario = User::factory()->create(); // Cria um segundo usuário para testar o isolamento.

        Oficina::create([ // Cria a primeira oficina pertencente ao usuário autenticado.
            'user_id' => $usuario->id, // Vincula esta oficina ao usuário que fará a requisição.
            'name' => 'Oficina Central', // Define o nome da primeira oficina própria.
            'email' => 'central@example.com', // Define um e-mail único para a primeira oficina.
            'proprietario' => 'Pessoa A', // Preenche o proprietário da primeira oficina.
        ]); // Finaliza a criação da primeira oficina.

        Oficina::create([ // Cria uma segunda oficina do mesmo usuário.
            'user_id' => $usuario->id, // Vincula a segunda oficina ao mesmo usuário autenticado.
            'name' => 'Oficina Norte', // Define o nome da segunda oficina própria.
            'email' => 'norte@example.com', // Define um e-mail único para a segunda oficina.
            'proprietario' => 'Pessoa A', // Preenche o proprietário da segunda oficina.
        ]); // Finaliza a criação da segunda oficina.

        Oficina::create([ // Cria uma oficina que pertence a outra conta.
            'user_id' => $outroUsuario->id, // Vincula esta oficina ao segundo usuário.
            'name' => 'Oficina Alheia', // Define um nome que não deve aparecer na resposta.
            'email' => 'alheia@example.com', // Define um e-mail único para a oficina alheia.
            'proprietario' => 'Pessoa B', // Preenche o proprietário da oficina alheia.
        ]); // Finaliza a criação da oficina do outro usuário.

        Sanctum::actingAs($usuario); // Autentica o primeiro usuário para a chamada Sanctum.

        $resposta = $this->getJson('/api/oficinas'); // Solicita a lista de oficinas do usuário autenticado.

        $resposta->assertOk() // Confirma que a API respondeu com HTTP 200.
            ->assertJsonCount(2, 'oficinas') // Confirma que só vieram as duas oficinas próprias.
            ->assertJsonFragment(['name' => 'Oficina Central']) // Confirma que a primeira oficina própria está na resposta.
            ->assertJsonFragment(['name' => 'Oficina Norte']) // Confirma que a segunda oficina própria está na resposta.
            ->assertJsonMissing(['name' => 'Oficina Alheia']); // Confirma que a oficina de outra conta ficou oculta.
    } // Finaliza o teste da listagem isolada.

    public function test_usuario_nao_pode_editar_oficina_de_outro_usuario(): void // Verifica se a edição impede acesso a oficina alheia.
    { // Inicia o teste de bloqueio da edição.
        $usuario = User::factory()->create(); // Cria o usuário que tentará editar a oficina.
        $outroUsuario = User::factory()->create(); // Cria o usuário dono da oficina alvo.

        $oficinaAlheia = Oficina::create([ // Cria a oficina que não pertence ao usuário autenticado.
            'user_id' => $outroUsuario->id, // Associa a oficina somente ao outro usuário.
            'name' => 'Oficina Protegida', // Define o nome original que deve permanecer inalterado.
            'email' => 'protegida@example.com', // Define um e-mail único para a oficina protegida.
            'proprietario' => 'Dona Original', // Define o proprietário original da oficina.
        ]); // Finaliza a criação da oficina protegida.

        Sanctum::actingAs($usuario); // Autentica o usuário que não é dono da oficina.

        $resposta = $this->putJson('/api/oficinas/' . $oficinaAlheia->id, [ // Tenta editar a oficina pertencente a outra conta.
            'name' => 'Nome Alterado', // Envia um novo nome que não deve ser salvo.
            'email' => 'alterada@example.com', // Envia um novo e-mail que não deve ser salvo.
            'proprietario' => 'Intruso', // Envia um proprietário que não deve ser salvo.
        ]); // Finaliza a requisição de edição não autorizada.

        $resposta->assertNotFound(); // Confirma que a API não revela nem permite acessar a oficina alheia.

        $this->assertDatabaseHas('oficinas', [ // Confirma diretamente no banco que os dados originais continuam presentes.
            'id' => $oficinaAlheia->id, // Seleciona a mesma oficina usada na tentativa de edição.
            'user_id' => $outroUsuario->id, // Confirma que a oficina continua vinculada ao dono original.
            'name' => 'Oficina Protegida', // Confirma que o nome não foi alterado.
            'email' => 'protegida@example.com', // Confirma que o e-mail não foi alterado.
            'proprietario' => 'Dona Original', // Confirma que o proprietário não foi alterado.
        ]); // Finaliza a verificação de integridade dos dados.
    } // Finaliza o teste de bloqueio da edição.

    public function test_nome_com_script_e_retornado_como_dado_nao_executavel(): void // Confirma que um nome com marcação é mantido como texto na API.
    { // Inicia o teste do nome contendo uma tag script.
        $usuario = User::factory()->create(); // Cria o usuário autenticado que possui a oficina.
        $nomeComScript = '<script>alert("xss")</script>'; // Define um nome que seria perigoso se fosse interpretado como HTML.

        Oficina::create([ // Cria uma oficina com o nome de teste potencialmente malicioso.
            'user_id' => $usuario->id, // Associa a oficina ao usuário autenticado.
            'name' => $nomeComScript, // Salva a tag script como parte literal do nome.
            'email' => 'script@example.com', // Define um e-mail único para esta oficina.
            'proprietario' => 'Pessoa Teste', // Preenche o proprietário da oficina.
        ]); // Finaliza a criação da oficina de teste.

        Sanctum::actingAs($usuario); // Autentica o dono da oficina na API.

        $this->getJson('/api/oficinas') // Solicita as oficinas vinculadas ao usuário autenticado.
            ->assertOk() // Confirma que a API respondeu com HTTP 200.
            ->assertJsonPath('oficinas.0.name', $nomeComScript); // Confirma que a API retorna o conteúdo literal sem transformá-lo em HTML.
    } // Finaliza o teste de nome com conteúdo que parece script.

    public function test_post_cria_oficina_vinculada_ao_usuario_e_permite_varias(): void // Verifica o cadastro autenticado e o vínculo do dono.
    { // Inicia o teste de criação de oficina pela API.
        $usuario = User::factory()->create(); // Cria o usuário que fará o cadastro.
        Sanctum::actingAs($usuario); // Autentica o usuário no endpoint protegido.

        $this->postJson('/api/cadastrarOficina', [ // Envia os dados válidos da primeira oficina.
            'name' => 'Oficina Um', // Envia um nome válido para a primeira oficina.
            'email' => 'um@example.com', // Envia um e-mail válido e ainda não cadastrado.
            'proprietario' => 'Pessoa Dono', // Envia o proprietário opcional.
        ])->assertCreated() // Confirma que a API respondeu HTTP 201.
            ->assertJsonPath('oficina.user_id', $usuario->id); // Confirma que a oficina foi associada ao usuário autenticado.

        $this->postJson('/api/cadastrarOficina', [ // Envia um segundo cadastro para a mesma conta.
            'name' => 'Oficina Dois', // Envia um nome válido para a segunda oficina.
            'email' => 'dois@example.com', // Envia outro e-mail único.
            'proprietario' => 'Pessoa Dono', // Reutiliza o proprietário sem restringir a quantidade de oficinas.
        ])->assertCreated(); // Confirma que o usuário pode cadastrar várias oficinas.

        $this->assertDatabaseCount('oficinas', 2); // Confirma que os dois cadastros foram persistidos.
    } // Finaliza o teste de cadastro autenticado e múltiplo.

    public function test_post_rejeita_campos_invalidos_e_email_duplicado(): void // Verifica as regras de validação do cadastro.
    { // Inicia o teste de validação do POST.
        $usuario = User::factory()->create(); // Cria o usuário que fará as tentativas de cadastro.
        Sanctum::actingAs($usuario); // Autentica o usuário no endpoint protegido.

        $this->postJson('/api/cadastrarOficina', [ // Envia dados incompletos e com formato de e-mail inválido.
            'name' => '', // Envia nome vazio para acionar a regra required.
            'email' => 'email-invalido', // Envia e-mail fora do formato válido.
        ])->assertUnprocessable() // Confirma que a API respondeu HTTP 422.
            ->assertJsonValidationErrors(['name', 'email']); // Confirma que a resposta aponta os dois campos inválidos.

        Oficina::create([ // Cria uma oficina para testar a regra de e-mail único.
            'user_id' => $usuario->id, // Vincula o e-mail existente à conta autenticada.
            'name' => 'Oficina Existente', // Define o nome do registro que já existe.
            'email' => 'existente@example.com', // Reserva o e-mail usado na próxima tentativa.
            'proprietario' => null, // Mantém o proprietário opcional sem valor.
        ]); // Finaliza a criação da oficina com e-mail duplicado.

        $this->postJson('/api/cadastrarOficina', [ // Tenta cadastrar outra oficina usando o mesmo e-mail.
            'name' => 'Outra Oficina', // Envia um nome válido para isolar a falha no e-mail.
            'email' => 'existente@example.com', // Reutiliza o e-mail que já está cadastrado.
        ])->assertUnprocessable() // Confirma que a duplicidade é rejeitada com HTTP 422.
            ->assertJsonValidationErrors(['email']); // Confirma que a validação identifica o campo de e-mail.
    } // Finaliza o teste das validações do POST.
} // Finaliza a classe de testes.
