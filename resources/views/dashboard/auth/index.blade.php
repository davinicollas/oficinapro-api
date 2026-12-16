<!-- ===================== AUTH ===================== -->
<div id="auth-wrap">
  <div class="auth">
    <aside class="auth-brand">
      <div class="brand">
        <div class="brand-mark"><svg class="ic" viewBox="0 0 24 24"><path d="M14.7 6.3a4.5 4.5 0 0 0-6 6L3 18l3 3 5.7-5.7a4.5 4.5 0 0 0 6-6L14 13l-3-3 3.7-3.7z"/></svg></div>
        <div><b>Oficina<em>Pro</em></b><small>Gestão para oficinas mecânicas</small></div>
      </div>
      <div class="auth-pitch">
        <h1>Sua oficina organizada, do orçamento à <em>entrega do carro</em>.</h1>
        <p>Ordens de serviço, clientes e veículos em um só lugar — sem caderno, sem planilha perdida.</p>
        <ul class="auth-feats">
          <li><svg class="ic" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg> OS com itens, peças e mão de obra</li>
          <li><svg class="ic" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg> Status em tempo real: aberta, em andamento, aguardando peça</li>
          <li><svg class="ic" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg> Histórico completo de cada veículo</li>
        </ul>
      </div>
      <p class="auth-foot">Template visual · dados fictícios de exemplo</p>
    </aside>

    <main class="auth-main">
      <!-- view: auth/login -->
            @include('dashboard.auth.login')

      <!-- view: auth/register -->
            @include('dashboard.auth.register')
    </main>
  </div>
</div>
