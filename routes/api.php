<?php

use App\Models\Oficina;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

// Retorna os dados do usuário autenticado pelo token Sanctum.
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Valida e cria um usuário, devolvendo um token para iniciar a sessão da API.
Route::post('/register', function (Request $request) {
    $data = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    $user = User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => Hash::make($data['password']),
    ]);

    $token = $user->createToken('api-token')->plainTextToken;

    return response()->json([
        'user' => $user,
        'token' => $token,
    ], 201);
});

// Confere as credenciais e emite um novo token de acesso.
Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    $user = User::where('email', $credentials['email'])->first();

    if (!$user || !Hash::check($credentials['password'], $user->password)) {
        return response()->json(['message' => 'Credenciais invalidas.'], 401);
    }

    $token = $user->createToken('api-token')->plainTextToken;

    return response()->json([
        'user' => $user,
        'token' => $token,
    ]);
});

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
Route::middleware('auth:sanctum')->post('/cadastrarOficina', function (Request $request) {
    if (Oficina::where('user_id', $request->user()->id)->exists()) {
        return response()->json(['message' => 'Voce ja possui uma oficina cadastrada.'], 409);
    }

    $data = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:oficinas,email'],
        'proprietario' => ['nullable', 'string', 'max:255'],
    ]);

    $oficina = Oficina::create([
        'user_id' => $request->user()->id,
        'name' => $data['name'],
        'email' => $data['email'],
        'proprietario' => $data['proprietario'] ?? null,
    ]);

    return response()->json([
        'oficina' => $oficina,
    ], 201);
});

// Retorna a oficina vinculada ao usuario autenticado.
Route::middleware('auth:sanctum')->get('/oficina', function (Request $request) {
    $oficina = Oficina::where('user_id', $request->user()->id)->first();

    if (!$oficina) {
        return response()->json(['message' => 'Nenhuma oficina vinculada a este usuario.'], 404);
    }

    return response()->json(['oficina' => $oficina]);
});

// Atualiza somente a oficina do usuario autenticado.
Route::middleware('auth:sanctum')->put('/oficina', function (Request $request) {
    $oficina = Oficina::where('user_id', $request->user()->id)->first();

    if (!$oficina) {
        return response()->json(['message' => 'Nenhuma oficina vinculada a este usuario.'], 404);
    }

    $data = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:oficinas,email,' . $oficina->id],
        'proprietario' => ['nullable', 'string', 'max:255'],
    ]);

    $oficina->update($data);

    return response()->json(['oficina' => $oficina->fresh()]);
});

// Confirma acesso quando o token possui as duas abilities requeridas.
Route::get('/orders', function () {
    return response()->json(['message' => 'Acesso autorizado.']);
})->middleware(['auth:sanctum', 'abilities:check-status,place-orders']);
