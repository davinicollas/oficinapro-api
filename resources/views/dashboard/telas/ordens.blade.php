<!-- ============ view: ordens/index ============ -->
      <section data-view="ordens" class="hidden">
        <div class="toolbar">
          <div class="search">
            <svg class="ic" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.8-3.8"/></svg>
            <input class="input" id="busca-os" type="search" placeholder="Buscar por cliente, placa ou nº da OS…" oninput="filtrarTabela(this,'tabela-ordens-servicos')">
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
        <div class="pagination">
            <span class="info">Nenhum veículo encontrado</span>
            <div class="controls"></div>
          </div>
        </div>
      </section>
