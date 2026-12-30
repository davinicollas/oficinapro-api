<!-- ============ view: dashboard ============ -->
      <section data-view="dashboard">
        <div class="kpis">
          <div class="card kpi">
            <div class="kpi-top">OS abertas<span class="kpi-ic"><svg class="ic" viewBox="0 0 24 24"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4a3 3 0 0 1 6 0M9 11h6M9 15h4"/></svg></span></div>
            <div class="num" id="dashboard-os-abertas">0</div>
            <div class="delta">Ordens não concluíídas nesta oficina</div>
          </div>
          <div class="card kpi">
            <div class="kpi-top">Serviços<span class="kpi-ic"><svg class="ic" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.8-3.2 3.4-5 6.5-5s5.7 1.8 6.5 5"/></svg></span></div>
            <div class="num" id="dashboard-servicos">0</div>
            <div class="delta">Itens de mão de obra nas ordens</div>
          </div>
          <div class="card kpi">
            <div class="kpi-top">Veículos<span class="kpi-ic"><svg class="ic" viewBox="0 0 24 24"><path d="M4 16 5.6 9.5A2 2 0 0 1 7.5 8h9a2 2 0 0 1 1.9 1.5L20 16M4 16h16M4 16v3M20 16v3"/></svg></span></div>
            <div class="num">X</div>
            <div class="delta"><b>X</b> no pátio agora</div>
          </div>
          <div class="card kpi">
            <div class="kpi-top">Faturamento · dez<span class="kpi-ic"><svg class="ic" viewBox="0 0 24 24"><path d="M12 2v20M17 6.5c-.8-1.2-2.6-2-5-2-3 0-5 1.6-5 3.8 0 5.4 10 2.9 10 7.9 0 2.2-2 3.8-5 3.8-2.6 0-4.5-1-5.3-2.4"/></svg></span></div>
            <div class="num">R$ </div>
            <div class="delta"><b>X</b> vs. novembro</div>
          </div>
        </div>

        <div class="dash-grid">
          <div class="card card-pad">
            <h3>Faturamento da semana</h3>
            <p class="card-sub">Serviços concluídos por dia (R$)</p>
            <div class="bars" aria-hidden="true">
              <div class="bar-col"><span class="val"></span><div class="bar" style="height:52%"></div><small>Seg</small></div>
              <div class="bar-col"><span class="val"></span><div class="bar" style="height:68%"></div><small>Ter</small></div>
              <div class="bar-col"><span class="val"></span><div class="bar" style="height:47%"></div><small>Qua</small></div>
              <div class="bar-col"><span class="val"></span><div class="bar" style="height:83%"></div><small>Qui</small></div>
              <div class="bar-col"><span class="val"></span><div class="bar hot" style="height:100%"></div><small>Sex</small></div>
              <div class="bar-col"><span class="val"></span><div class="bar" style="height:63%"></div><small>Sáb</small></div>
            </div>
          </div>

          <div class="card card-pad">
            <h3>OS por status</h3>
            <p class="card-sub" id="dashboard-total-ordens">0 ordens nesta oficina</p>
            <div class="status-rows">
              <div class="status-row"><div class="sr-top"><span>Abertas</span><b id="dashboard-status-aberta">0</b></div><div class="meter"><i id="dashboard-bar-aberta" style="width:0%;background:var(--blue)"></i></div></div>
              <div class="status-row"><div class="sr-top"><span>Em andamento</span><b id="dashboard-status-andamento">0</b></div><div class="meter"><i id="dashboard-bar-andamento" style="width:0%;background:var(--accent)"></i></div></div>
              <div class="status-row"><div class="sr-top"><span>Aguardando peça</span><b id="dashboard-status-peca">0</b></div><div class="meter"><i id="dashboard-bar-peca" style="width:0%;background:var(--purple)"></i></div></div>
              <div class="status-row"><div class="sr-top"><span>Concluídas</span><b id="dashboard-status-concluida">0</b></div><div class="meter"><i id="dashboard-bar-concluida" style="width:0%;background:var(--green)"></i></div></div>
            </div>
          </div>
        </div>

        <div class="dash-grid">
          <div class="card table-wrap">
            <div class="card-pad" style="padding-bottom:6px;display:flex;align-items:center;gap:12px">
              <div><h3>Ordens recentes</h3><p class="card-sub">Toque numa ordem para abrir o detalhe</p></div>
              <div class="spacer" style="flex:1"></div>
              <button class="btn small" onclick="showView('ordens')">Ver todas</button>
            </div>
            <table class="responsive">
              <thead><tr><th>OS</th><th>Cliente / veículo</th><th>Status</th><th style="text-align:right">Total</th></tr></thead>
              <tbody>
                <tr class="clickable" onclick="abrirOS(1048)"><td><span class="main-cell mono">#1048</span></td><td data-label="Cliente"><span class="main-cell">Maria Aparecida Santos</span><div class="sub-cell">Onix LTZ 2021 · revisão e freios</div></td><td data-label="Status"><span class="pill aberta">Aberta</span></td><td data-label="Total" style="text-align:right" class="mono">R$ 1.240,00</td></tr>
                <tr class="clickable" onclick="abrirOS(1047)"><td><span class="main-cell mono">#1047</span></td><td data-label="Cliente"><span class="main-cell">João Carlos Ferreira</span><div class="sub-cell">Gol 1.6 2019 · troca de embreagem</div></td><td data-label="Status"><span class="pill andamento">Em andamento</span></td><td data-label="Total" style="text-align:right" class="mono">R$ 1.850,00</td></tr>
                <tr class="clickable" onclick="abrirOS(1046)"><td><span class="main-cell mono">#1046</span></td><td data-label="Cliente"><span class="main-cell">Carlos Eduardo Mendes</span><div class="sub-cell">Corolla XEi 2020 · suspensão</div></td><td data-label="Status"><span class="pill peca">Aguardando peça</span></td><td data-label="Total" style="text-align:right" class="mono">R$ 2.360,00</td></tr>
                <tr class="clickable" onclick="abrirOS(1045)"><td><span class="main-cell mono">#1045</span></td><td data-label="Cliente"><span class="main-cell">Ana Paula Rodrigues</span><div class="sub-cell">HB20 Comfort 2022 · ar-condicionado</div></td><td data-label="Status"><span class="pill andamento">Em andamento</span></td><td data-label="Total" style="text-align:right" class="mono">R$ 890,00</td></tr>
              </tbody>
            </table>
          </div>

          <div class="card card-pad">
            <h3>Entregas de hoje</h3>
            <p class="card-sub">Previsão de saída dos veículos</p>
            <ul class="agenda">
              <li><span class="hora">11:30</span><span><b>HB20 · Ana Paula Rodrigues</b><small>OS #1045 · ar-condicionado gelando, testar com cliente</small></span></li>
              <li><span class="hora">15:00</span><span><b>Gol · João Carlos Ferreira</b><small>OS #1047 · embreagem nova, falta teste de rodagem</small></span></li>
              <li><span class="hora">17:30</span><span><b>Onix · Maria Aparecida Santos</b><small>OS #1048 · aguardando aprovação do orçamento</small></span></li>
            </ul>
          </div>
        </div>
      </section>
