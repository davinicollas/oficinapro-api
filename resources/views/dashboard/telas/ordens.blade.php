<!-- ============ view: ordens/index ============ -->
      <section data-view="ordens" class="hidden">
        <div class="toolbar">
          <div class="search">
            <svg class="ic" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.8-3.8"/></svg>
            <input class="input" id="busca-os" type="search" placeholder="Buscar por cliente, placa ou nº da OS…" oninput="filtrarOS()">
          </div>
          <div class="spacer"></div>
          <button class="btn primary" onclick="novaOS()"><svg class="ic" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>Nova ordem</button>
        </div>
        <div class="chips" id="chips-os" style="margin-bottom:16px">
          <button class="chip active" data-status="todas" onclick="chipOS(this)">Todas</button>
          <button class="chip" data-status="aberta" onclick="chipOS(this)">Abertas</button>
          <button class="chip" data-status="andamento" onclick="chipOS(this)">Em andamento</button>
          <button class="chip" data-status="peca" onclick="chipOS(this)">Aguardando peça</button>
          <button class="chip" data-status="concluida" onclick="chipOS(this)">Concluídas</button>
        </div>
        <div class="card table-wrap">
          <table class="responsive" id="tabela-os">
            <thead><tr><th>OS</th><th>Cliente / veículo</th><th>Serviço</th><th>Status</th><th>Entrada</th><th>Previsão</th><th style="text-align:right">Total</th></tr></thead>
            <tbody></tbody>
          </table>
          <div class="empty hidden" id="os-vazia">Nenhuma ordem encontrada com esse filtro.</div>
          <div class="pagination">
            <span class="info" id="os-info"></span>
            <button aria-label="Página anterior">‹</button>
            <button class="active">1</button><button onclick="toast('Página 2 — no Laravel, aqui entra o links() do paginate')">2</button><button onclick="toast('Página 3 — no Laravel, aqui entra o links() do paginate')">3</button>
            <button aria-label="Próxima página">›</button>
          </div>
        </div>
      </section>
