<!doctype html>
<html lang="pt-BR" data-theme="light">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
<meta name="color-scheme" content="light dark" />
<link rel="icon" href="data:," />
<title>Template OficinaPro</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@600;700;800&family=IBM+Plex+Mono:wght@500;600&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>


    @include('dashboard.auth.index')
<!-- ===================== APP ===================== -->
<div class="shell hidden" id="app-shell">
  
    @include('dashboard.partials.sidebar')


  <div class="main">
    
    @include('dashboard.partials.topbar')


    <main class="content">

            @include('dashboard.telas.dashboard')

      @include('dashboard.telas.ordens')

      @include('dashboard.telas.os-detalhe')

      @include('dashboard.telas.clientes')

      @include('dashboard.telas.veiculos')

      @include('dashboard.telas.oficina')

</main>
  </div>
</div>


    @include('dashboard.partials.bottom-nav')

    @include('dashboard.partials.modals.cliente')

    @include('dashboard.partials.modals.veiculo')
<div class="toast" id="toast" role="status"><svg class="ic" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg><span id="toast-msg"></span></div>

<script>window.INITIAL_VIEW = @json($telaInicial ?? 'dashboard');</script>
<script src="{{ asset('js/dashboard.js') }}"></script>
<script src="{{ asset('js/dashboard-ordens.js') }}"></script>
<script src="{{ asset('js/dashboard-clientes.js') }}"></script>
<script src="{{ asset('js/dashboard-modais.js') }}"></script>
<script src="{{ asset('js/dashboard-oficina.js') }}"></script>
</body>
</html>


