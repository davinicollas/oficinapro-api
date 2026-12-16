<!-- ============ view: clientes/index ============ -->
      <section data-view="clientes" class="hidden">
        <div class="toolbar">
          <div class="search">
            <svg class="ic" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.8-3.8"/></svg>
            <input class="input" type="search" placeholder="Buscar cliente por nome, telefone ou CPF…" oninput="filtrarTabela(this,'tabela-clientes')">
          </div>
          <div class="spacer"></div>
          <button class="btn primary" onclick="abrirModal('modal-cliente')"><svg class="ic" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>Novo cliente</button>
        </div>
        <div class="card table-wrap">
          <table class="responsive" id="tabela-clientes">
            <thead><tr><th>Cliente</th><th>Contato</th><th>Veículos</th><th>Última OS</th><th style="text-align:right">Ações</th></tr></thead>
            <tbody></tbody>
          </table>
          <div class="pagination">
            <span class="info">Mostrando x de xd clientes</span>
            <button aria-label="Página anterior">‹</button><button class="active">1</button>
            <button onclick="toast('Paginação do Laravel: $clientes->links()')">2</button>
            <button onclick="toast('Paginação do Laravel: $clientes->links()')">3</button>
            <button aria-label="Próxima página">›</button>
          </div>
        </div>
      </section>
