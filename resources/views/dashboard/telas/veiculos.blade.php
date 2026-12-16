<!-- ============ view: veiculos/index ============ -->
      <section data-view="veiculos" class="hidden">
        <div class="toolbar">
          <div class="search">
            <svg class="ic" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.8-3.8"/></svg>
            <input class="input" type="search" placeholder="Buscar por placa, modelo ou dono…" oninput="filtrarTabela(this,'tabela-veiculos')">
          </div>
          <div class="spacer"></div>
          <button class="btn primary" onclick="abrirModal('modal-veiculo')"><svg class="ic" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>Novo veículo</button>
        </div>
        <div class="card table-wrap">
          <table class="responsive" id="tabela-veiculos">
            <thead><tr><th>Veículo</th><th>Placa</th><th>Cliente</th><th>Ano / cor</th><th>Km</th><th style="text-align:right">Ações</th></tr></thead>
            <tbody></tbody>
          </table>
          <div class="pagination">
            <span class="info">Mostrando x de xd veículos</span>
            <button aria-label="Página anterior">‹</button><button class="active">1</button>
            <button onclick="toast('Paginação do Laravel: $veiculos->links()')">2</button>
            <button onclick="toast('Paginação do Laravel: $veiculos->links()')">3</button>
            <button aria-label="Próxima página">›</button>
          </div>
        </div>
      </section>
