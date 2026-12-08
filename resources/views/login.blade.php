<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OficinaPro | Entrar</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<main class="layout">
    <section class="card auth-page">
        <a class="back-link" href="{{ url('/') }}">← Voltar</a>
        <div id="message" class="message"></div>
        <span class="eyebrow">OficinaPro</span>
        <h1>Entrar</h1>
        <p class="form-intro">Acesse sua conta para continuar.</p>
        <form id="login-panel">
            <label>E-mail <input name="email" type="email" required autocomplete="email"></label>
            <label>Senha <input name="password" type="password" required autocomplete="current-password"></label>
            <button class="primary" type="submit">Entrar na conta</button>
        </form>
        <p class="switch-link">Ainda nao tem conta? <a href="{{ url('/cadastro') }}">Cadastre-se</a></p>
    </section>
</main>
</body>
</html>
