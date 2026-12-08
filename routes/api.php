<?php

use App\Models\Oficina;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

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

Route::middleware('auth:sanctum')->post('/logout', function (Request $request) {
    $request->user()->currentAccessToken()?->delete();

    return response()->json(['message' => 'Logout realizado com sucesso.']);
});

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



Route::middleware('auth:sanctum')->post('/cadastrarOficina', function (Request $request) {
    $data = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:oficinas,email'],
        'proprietario' => ['nullable', 'string', 'max:255'],
    ]);

    $oficina = Oficina::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'proprietario' => $data['proprietario'] ?? null,
    ]);

    return response()->json([
        'oficina' => $oficina,
    ], 201);
});

Route::get('/orders', function () {
    return response()->json(['message' => 'Acesso autorizado.']);
})->middleware(['auth:sanctum', 'abilities:check-status,place-orders']);
