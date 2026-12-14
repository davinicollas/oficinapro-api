<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OficinaPro | Cadastro Oficina</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<main class="layout">
    <section class="card auth-page">
        <a class="back-link" href="{{ url('/') }}">← Voltar</a>
        <div id="message" class="message"></div>
        <span class="eyebrow">OficinaPro</span>
        <h1>Criar Oficina</h1>
        <p class="form-intro">Cadastre-se para começar a usar a plataforma.</p>
        <form id="oficina-register-panel">
            <label>Nome <input name="name" type="text" required autocomplete="name"></label>
            <label>E-mail <input name="email" type="email" required autocomplete="email"></label>
            <label>Proprietário <input name="proprietario" type="text" autocomplete="name" readonly></label>
            <button class="primary" type="submit">Cadastrar oficina</button>
        </form>
    </section>
</main>
</body>
</html>
