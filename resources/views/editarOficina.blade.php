<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OficinaPro | Editar Oficina</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<main class="layout">
    <section class="card auth-page">
        <a class="back-link" href="{{ url('/') }}">← Voltar</a>
        <div id="message" class="message"></div>
        <span class="eyebrow">OficinaPro</span>
        <h1>Editar Oficina</h1>
        <p class="form-intro">Atualize os dados da sua oficina.</p>
        <form id="oficina-edit-panel">
            <label>Oficina
                <select name="oficina_id" required>
                    <option value="">Carregando oficinas...</option>
                </select>
            </label>
                <label>Nome <input name="name" type="text" required maxlength="255"></label>
                <label>E-mail <input name="email" type="email" required maxlength="255"></label>
                <label>Proprietário <input name="proprietario" type="text" maxlength="255"></label>
                <button class="primary" type="submit">Salvar alterações</button>
        </form>
    </section>
</main>
</body>
</html>
