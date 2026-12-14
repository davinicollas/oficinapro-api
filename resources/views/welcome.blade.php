<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OficinaPro | Acesso</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<main class="layout">
    <div id="landing-card" class="landing-card">
        <span class="eyebrow">OficinaPro</span>
        <h1>Gestao simples para sua oficina.</h1>
        <p>Organize clientes, veiculos e ordens de servico em um so lugar.</p>
        <div class="button-row">
            <a class="link-button primary" href="{{ url('/login') }}">Entrar</a>
            <a class="link-button secondary" href="{{ url('/cadastro') }}">Cadastrar</a>
        </div>
    </div>
    <div id="profile-box" class="landing-card hidden">
        <span class="eyebrow">OficinaPro</span>
        <h1>Bem-vindo!</h1>
        <div id="profile" class="profile"></div>
        <div id="message" class="message"></div>
        <div class="actions">
            <button id="orders-button" type="button">Testar ordens</button>
            <button id="logout-button" type="button">Logout</button>
            <button id="cadastrarOficina-button" type="button">Cadastrar Oficina</button>
            <button id="editarOficina-button" type="button">Editar Oficina</button>

        </div>
    </div>
</main>
</body>
</html>
