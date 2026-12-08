<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OficinaPro | Cadastro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<main class="layout">
    <section class="card auth-page">
        <a class="back-link" href="{{ url('/') }}">← Voltar</a>
        <div id="message" class="message"></div>
        <span class="eyebrow">OficinaPro</span>
        <h1>Criar conta</h1>
        <p class="form-intro">Cadastre-se para começar a usar a plataforma.</p>
        <form id="register-panel">
            <label>Nome <input name="name" type="text" required autocomplete="name"></label>
            <label>E-mail <input name="email" type="email" required autocomplete="email"></label>
            <label>Senha <input name="password" type="password" minlength="8" required autocomplete="new-password"></label>
            <label>Confirme a senha <input name="password_confirmation" type="password" minlength="8" required autocomplete="new-password"></label>
            <button class="primary" type="submit">Criar conta</button>
        </form>
        <p class="switch-link">Ja tem uma conta? <a href="{{ url('/login') }}">Entre aqui</a></p>
    </section>
</main>
</body>
</html>
