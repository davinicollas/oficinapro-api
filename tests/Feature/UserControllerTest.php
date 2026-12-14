<?php // Abre o arquivo de testes do cadastro de usuários.

namespace Tests\Feature; // Define o namespace usado pelos testes de funcionalidade.

use App\Models\User; // Importa o model User para conferir os registros criados.
use Illuminate\Database\Schema\Blueprint; // Importa a definição de colunas do schema temporário.
use Illuminate\Support\Facades\Hash; // Importa o serviço de hash para conferir a senha salva.
use Illuminate\Support\Facades\Schema; // Importa a API para criar as tabelas SQLite em memória.
use Tests\TestCase; // Importa a classe base dos testes HTTP do Laravel.

class UserControllerTest extends TestCase // Declara os testes do controller de usuários.
{ // Inicia a classe de testes.
    protected function setUp(): void // Prepara o banco temporário para cada teste.
    { // Inicia a preparação do ambiente de teste.
        parent::setUp(); // Inicializa a aplicação antes de configurar o banco.

        Schema::create('users', function (Blueprint $table): void { // Cria a tabela de usuários usada pela factory e pelo cadastro.
            $table->id(); // Cria a chave primária do usuário.
            $table->string('name'); // Cria o campo de nome obrigatório.
            $table->string('email')->unique(); // Cria o e-mail único exigido pelo cadastro.
            $table->timestamp('email_verified_at')->nullable(); // Cria o campo opcional de verificação de e-mail.
            $table->string('password'); // Cria o campo que receberá a senha com hash.
            $table->rememberToken(); // Cria o campo de lembrança de sessão do model.
            $table->timestamps(); // Cria as datas de criação e atualização.
        }); // Finaliza a tabela de usuários.

        Schema::create('personal_access_tokens', function (Blueprint $table): void { // Cria a tabela usada pelo Sanctum para tokens.
            $table->id(); // Cria a chave primária do token.
            $table->morphs('tokenable'); // Cria as colunas polimórficas que associam o token ao usuário.
            $table->string('name'); // Cria o nome do token.
            $table->string('token', 64)->unique(); // Cria o hash único do token.
            $table->text('abilities')->nullable(); // Cria as permissões opcionais do token.
            $table->timestamp('last_used_at')->nullable(); // Cria a data opcional do último uso.
            $table->timestamp('expires_at')->nullable(); // Cria a data opcional de expiração.
            $table->timestamps(); // Cria as datas de criação e atualização.
        }); // Finaliza a tabela de tokens.
    } // Finaliza a preparação do banco temporário.

    public function test_cadastro_publico_cria_usuario_com_senha_hash_e_token(): void // Verifica o cadastro sem autenticação prévia.
    { // Inicia o teste de cadastro bem-sucedido.
        $resposta = $this->postJson('/api/register', [ // Envia a requisição pública de cadastro.
            'name' => 'Ana Usuária', // Envia o nome obrigatório do usuário.
            'email' => 'ana@example.com', // Envia um e-mail válido ainda não cadastrado.
            'password' => 'senha-segura-123', // Envia uma senha com o tamanho mínimo exigido.
            'password_confirmation' => 'senha-segura-123', // Confirma a senha para satisfazer a regra confirmed.
        ]); // Finaliza a requisição sem token de autenticação.

        $resposta->assertCreated() // Confirma que o cadastro respondeu HTTP 201.
            ->assertJsonPath('user.name', 'Ana Usuária') // Confirma que o nome retornou no objeto user.
            ->assertJsonPath('user.email', 'ana@example.com') // Confirma que o e-mail retornou no objeto user.
            ->assertJsonStructure(['token']); // Confirma que a API retornou um token Sanctum.

        $usuario = User::where('email', 'ana@example.com')->firstOrFail(); // Busca o usuário persistido no banco.
        $this->assertTrue(Hash::check('senha-segura-123', $usuario->password)); // Confirma que a senha salva está protegida por hash.
        $this->assertDatabaseHas('personal_access_tokens', ['tokenable_id' => $usuario->id]); // Confirma que o token foi associado ao usuário.
    } // Finaliza o teste de cadastro público.

    public function test_cadastro_rejeita_senha_nao_confirmada_e_email_duplicado(): void // Verifica as regras de confirmação e unicidade.
    { // Inicia o teste das validações do cadastro.
        $this->postJson('/api/register', [ // Envia uma senha e uma confirmação diferentes.
            'name' => 'Bruno Usuário', // Envia um nome válido.
            'email' => 'bruno@example.com', // Envia um e-mail ainda não utilizado.
            'password' => 'senha-segura-123', // Envia a senha original.
            'password_confirmation' => 'senha-diferente-123', // Envia uma confirmação que não corresponde à senha.
        ])->assertUnprocessable() // Confirma que a tentativa inválida respondeu HTTP 422.
            ->assertJsonValidationErrors(['password']); // Confirma que a validação aponta o campo password.

        User::create([ // Cria previamente uma conta para testar a regra unique do e-mail.
            'name' => 'Conta Existente', // Define o nome da conta já existente.
            'email' => 'existente@example.com', // Reserva o e-mail que será duplicado.
            'password' => Hash::make('senha-segura-123'), // Salva a senha existente com hash.
        ]); // Finaliza a criação da conta existente.

        $this->postJson('/api/register', [ // Tenta registrar outra conta com o mesmo e-mail.
            'name' => 'Outra Conta', // Envia um nome válido para isolar a falha no e-mail.
            'email' => 'existente@example.com', // Reutiliza o e-mail já cadastrado.
            'password' => 'senha-segura-123', // Envia uma senha válida.
            'password_confirmation' => 'senha-segura-123', // Confirma corretamente a senha.
        ])->assertUnprocessable() // Confirma que a tentativa duplicada respondeu HTTP 422.
            ->assertJsonValidationErrors(['email']); // Confirma que a validação aponta o campo email.
    } // Finaliza o teste das validações do cadastro.
} // Finaliza a classe de testes.
