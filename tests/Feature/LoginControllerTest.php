<?php // Abre o arquivo de testes do fluxo de login.

namespace Tests\Feature; // Define o namespace dos testes de funcionalidade.

use App\Models\User; // Importa o model usado para preparar e localizar contas.
use Illuminate\Database\Schema\Blueprint; // Importa a definição de colunas do schema temporário.
use Illuminate\Support\Facades\Hash; // Importa o hash para criar a senha de teste com segurança.
use Illuminate\Support\Facades\Schema; // Importa a API para criar tabelas SQLite em memória.
use Tests\TestCase; // Importa os métodos HTTP e asserções do Laravel.

class LoginControllerTest extends TestCase // Declara os testes do LoginController.
{ // Inicia a classe de testes.
    protected function setUp(): void // Prepara as tabelas usadas pelo login para cada teste.
    { // Inicia a preparação do banco em memória.
        parent::setUp(); // Inicializa a aplicação antes de criar as tabelas.

        Schema::create('users', function (Blueprint $table): void { // Cria a tabela de usuários necessária ao login.
            $table->id(); // Cria a chave primária do usuário.
            $table->string('name'); // Cria o campo de nome do usuário.
            $table->string('email')->unique(); // Cria o e-mail usado para encontrar a conta.
            $table->timestamp('email_verified_at')->nullable(); // Cria o campo opcional de verificação.
            $table->string('password'); // Cria o campo onde fica o hash da senha.
            $table->rememberToken(); // Cria o campo de lembrança de sessão do model.
            $table->timestamps(); // Cria as datas de criação e atualização.
        }); // Finaliza a tabela de usuários.

        Schema::create('personal_access_tokens', function (Blueprint $table): void { // Cria a tabela exigida pelo Sanctum para emitir tokens.
            $table->id(); // Cria a chave primária do token.
            $table->morphs('tokenable'); // Cria a associação polimórfica ao usuário.
            $table->string('name'); // Cria o nome do token.
            $table->string('token', 64)->unique(); // Cria o hash único do token.
            $table->text('abilities')->nullable(); // Cria as permissões opcionais do token.
            $table->timestamp('last_used_at')->nullable(); // Cria a data opcional do último uso.
            $table->timestamp('expires_at')->nullable(); // Cria a data opcional de expiração.
            $table->timestamps(); // Cria as datas de criação e atualização.
        }); // Finaliza a tabela de tokens.
    } // Finaliza a preparação do banco temporário.

    public function test_login_com_credenciais_validas_emite_token_sem_expor_senha(): void // Verifica login válido e resposta segura.
    { // Inicia o teste do login bem-sucedido.
        $usuario = User::create([ // Cria uma conta que poderá autenticar.
            'name' => 'Carla Usuária', // Define o nome da conta.
            'email' => 'carla@example.com', // Define o e-mail que será usado no login.
            'password' => Hash::make('senha-segura-123'), // Salva somente o hash da senha de teste.
        ]); // Finaliza a criação da conta.

        $resposta = $this->postJson('/api/login', [ // Envia as credenciais para a rota pública de login.
            'email' => 'carla@example.com', // Envia o e-mail cadastrado.
            'password' => 'senha-segura-123', // Envia a senha correspondente ao hash.
        ]); // Finaliza a requisição de login.

        $resposta->assertOk() // Confirma a resposta HTTP 200.
            ->assertJsonPath('user.id', $usuario->id) // Confirma que a resposta identifica a conta autenticada.
            ->assertJsonStructure(['token']) // Confirma que a resposta contém o token de acesso.
            ->assertJsonMissingPath('user.password') // Confirma que o hash da senha não é exposto.
            ->assertJsonMissingPath('user.remember_token'); // Confirma que o token de lembrança também não é exposto.

        $this->assertDatabaseHas('personal_access_tokens', ['tokenable_id' => $usuario->id]); // Confirma que o token Sanctum foi salvo para a conta.
    } // Finaliza o teste de login válido.

    public function test_login_rejeita_email_ou_senha_incorretos(): void // Verifica a resposta para credenciais inválidas.
    { // Inicia o teste de credenciais inválidas.
        User::create([ // Cria uma conta para testar senha incorreta e e-mail inexistente.
            'name' => 'Diego Usuário', // Define o nome da conta.
            'email' => 'diego@example.com', // Define o único e-mail que deve autenticar.
            'password' => Hash::make('senha-correta-123'), // Salva o hash da senha correta.
        ]); // Finaliza a criação da conta.

        $this->postJson('/api/login', [ // Tenta entrar com o e-mail existente e a senha errada.
            'email' => 'diego@example.com', // Envia um e-mail cadastrado.
            'password' => 'senha-errada-123', // Envia uma senha que não corresponde ao hash.
        ])->assertUnauthorized(); // Confirma a resposta genérica HTTP 401.

        $this->postJson('/api/login', [ // Tenta entrar com um e-mail inexistente.
            'email' => 'inexistente@example.com', // Envia um e-mail que não pertence a uma conta.
            'password' => 'senha-qualquer-123', // Envia uma senha para completar os campos obrigatórios.
        ])->assertUnauthorized(); // Confirma que o resultado não revela se o e-mail existe.
    } // Finaliza o teste de credenciais inválidas.

    public function test_login_exige_email_e_senha(): void // Verifica a validação dos campos obrigatórios.
    { // Inicia o teste dos campos obrigatórios.
        $this->postJson('/api/login', [ // Envia uma requisição sem e-mail nem senha.
        ])->assertUnprocessable() // Confirma a resposta HTTP 422 de validação.
            ->assertJsonValidationErrors(['email', 'password']); // Confirma que os dois campos são indicados como obrigatórios.
    } // Finaliza o teste de campos obrigatórios.
} // Finaliza a classe de testes.
