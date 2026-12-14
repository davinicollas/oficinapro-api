# OficinaPro API

API REST em Laravel para gerenciamento de oficinas, clientes, veiculos e ordens de servico.

## Stack

- Laravel 9
- PHP 8.1
- Laravel Sanctum
- MySQL 8
- Docker Compose
- Vite
- PHPUnit

## Requisitos

- Docker Desktop e Docker Compose
- PHP 8.1+ e Composer (apenas para executar fora do Docker)
- Node.js e npm (para compilar os assets)

## Configuracao com Docker

1. Copie o arquivo de ambiente, se necessario:

```bash
copy .env.example .env
```

2. Garanta que o `.env` contenha:

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=secret
```

3. Suba os servicos:

```bash
docker compose up -d --build
```

4. Execute as migrations dentro do container PHP:

```bash
docker compose exec app php artisan migrate
```

5. Em outro terminal, inicie o Vite para acompanhar as alteracoes do front-end:

```bash
npm install
npm run dev
```

Mantenha esse comando rodando enquanto desenvolve. O Vite atualiza os arquivos do front-end ao salvar; pressione `Ctrl+C` para parar. A aplicacao fica disponivel em <http://localhost>.

Para gerar os arquivos finais sem o servidor de desenvolvimento, execute `npm run build`.

## Execucao local sem Docker

Para executar o Laravel diretamente no Windows, use no `.env`:

```env
DB_HOST=127.0.0.1
DB_PORT=3306
```

Com o MySQL ativo, execute:

```bash
php artisan optimize:clear
php artisan migrate
php artisan serve
```

## Front-end

- `/`: pagina inicial com botoes Entrar e Cadastrar.
- `/login`: login do usuario.
- `/cadastro`: cadastro de usuario.
- `/cadastrarOficina`: cadastro de oficina autenticada.

Depois do login, a pagina principal mostra o usuario, o e-mail, a oficina cadastrada, o teste de ordens e o logout.

## API

| Metodo | Rota                    | Descricao                                     | Autenticacao                   |
| ------ | ----------------------- | --------------------------------------------- | ------------------------------ |
| POST   | `/api/register`         | Cadastra usuario e retorna token              | Nao                            |
| POST   | `/api/login`            | Autentica usuario e retorna token             | Nao                            |
| POST   | `/api/tokens/create`    | Emite token nomeado com abilities para ordens | Nao (credenciais obrigatorias) |
| POST   | `/api/logout`           | Revoga o token atual                          | Bearer                         |
| GET    | `/api/user`             | Retorna o usuario autenticado                 | Bearer                         |
| POST   | `/api/cadastrarOficina` | Cadastra uma oficina sem senha                | Bearer                         |
| GET    | `/api/orders`           | Testa uma rota protegida por abilities        | Bearer                         |

### Cadastro de usuario

```json
{
    "name": "Davi",
    "email": "davi@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

### Cadastro de oficina

```json
{
    "name": "Oficina Central",
    "email": "contato@oficinacentral.com",
    "proprietario": "Davi"
}
```

Envie o token do usuario no cabecalho:

```text
Authorization: Bearer SEU_TOKEN
```

## Testes e validacao

```bash
php artisan test
php artisan view:cache
npm run build
```

## Status do projeto

- [x] Docker Compose com PHP, Nginx e MySQL
- [x] Cadastro e login de usuarios com Sanctum
- [x] Logout revogando token
- [x] Paginas de welcome, login e cadastro
- [x] Cadastro de oficina sem senha
- [x] Migration da tabela `oficinas`
- [x] Rota protegida por token e abilities
- [x] Build do front-end com Vite
- [x] Testes automatizados basicos
- [ ] Clientes e veiculos vinculados a uma oficina
- [ ] Ordens de servico
- [ ] Itens, pecas e mao de obra
- [ ] Testes completos dos endpoints

## Proximos passos

1. Criar os models e migrations de clientes e veiculos.
2. Vincular clientes e veiculos a uma oficina.
3. Criar ordens de servico e seus status.
4. Adicionar testes de autenticacao e autorizacao.

## artefato

https://muse.ai/library/artifacts/oficinapro-laravel
