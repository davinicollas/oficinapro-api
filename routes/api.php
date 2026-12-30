<?php

use App\Models\Oficina;
use App\Models\User;
use App\Http\Controllers\OficinaController;
use App\Http\Controllers\ClientesController;
use App\Http\Controllers\VeiculosController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\OrdensController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

// Retorna os dados do usuário autenticado pelo token Sanctum.
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Valida e cria um usuário, devolvendo um token para iniciar a sessão da API.
Route::post('/register', [UserController::class, 'insert']);

// Confere as credenciais e emite um novo token de acesso.
Route::post('/login',[LoginController::class, 'post']);

// Revoga somente o token usado na requisição atual.
Route::middleware('auth:sanctum')->post('/logout', function (Request $request) {
    $request->user()->currentAccessToken()?->delete();

    return response()->json(['message' => 'Logout realizado com sucesso.']);
});

// Emite um token nomeado com as permissões usadas pelo endpoint de ordens.
Route::post('/tokens/create', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
        'token_name' => ['required', 'string', 'max:255'],
    ]);

    $user = User::where('email', $credentials['email'])->first();

    if (!$user || !Hash::check($credentials['password'], $user->password)) {
        return response()->json(['message' => 'Credenciais invalidas.'], 401);
    }

    $token = $user->createToken($credentials['token_name'], [
        'check-status',
        'place-orders',
    ]);

    return response()->json(['token' => $token->plainTextToken]);
});



// Cria uma oficina após validar seus dados e impedir e-mails duplicados.
// Lista as oficinas vinculadas ao usuario autenticado.
Route::middleware('auth:sanctum')->get('/oficinas', [OficinaController::class, 'index']);

// Atualiza somente uma oficina vinculada ao usuario autenticado.
Route::middleware('auth:sanctum')->put('/oficinas/{id}', [OficinaController::class, 'update']);

Route::middleware('auth:sanctum')->post('/cadastrarOficina', [OficinaController::class, 'insert']);

Route::middleware('auth:sanctum')->get('/clientes', [ClientesController::class, 'index']);
Route::middleware('auth:sanctum')->post('/clientes', [ClientesController::class, 'insert']);
Route::middleware('auth:sanctum')->put('/clientes/{id}', [ClientesController::class, 'update']);
Route::middleware('auth:sanctum')->delete('/clientes/{id}', [ClientesController::class, 'destroy']);

Route::middleware('auth:sanctum')->get('/veiculos', [VeiculosController::class, 'index']);
Route::middleware('auth:sanctum')->post('/veiculos', [VeiculosController::class, 'store']);
Route::middleware('auth:sanctum')->put('/veiculos/{id}', [VeiculosController::class, 'update']);
Route::middleware('auth:sanctum')->delete('/veiculos/{id}', [VeiculosController::class, 'destroy']);

Route::middleware('auth:sanctum')->get('/ordens-servico', [OrdensController::class, 'index']);
Route::middleware('auth:sanctum')->get('/ordens-servico/resumo', [OrdensController::class, 'resumo']);
Route::middleware('auth:sanctum')->post('/ordens-servico', [OrdensController::class, 'store']);
Route::middleware('auth:sanctum')->get('/ordens-servico/{id}', [OrdensController::class, 'show']);
Route::middleware('auth:sanctum')->put('/ordens-servico/{id}', [OrdensController::class, 'update']);
Route::middleware('auth:sanctum')->delete('/ordens-servico/{id}', [OrdensController::class, 'destroy']);

// Confirma acesso quando o token possui as duas abilities requeridas.
Route::get('/orders', function () {
    return response()->json(['message' => 'Acesso autorizado.']);
})->middleware(['auth:sanctum', 'abilities:check-status,place-orders']);
