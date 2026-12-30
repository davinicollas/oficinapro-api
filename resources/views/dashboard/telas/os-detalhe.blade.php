<!-- ============ view: ordens/show + create ============ -->
      <section data-view="os-detalhe" class="hidden">
        <div class="page-head">
          <button class="btn small ghost" onclick="showView('ordens')">← Voltar</button>
          <div>
            <h2 id="os-titulo">Ordem de serviço #1047</h2>
            <p id="os-subtitulo">Aberta em 14/12/2026 por Carlos Silva</p>
          </div>
          <div class="spacer"></div>
          <span class="pill andamento" id="os-pill">Em andamento</span>
          <button class="btn" onclick="window.print();"><svg class="ic" viewBox="0 0 24 24"><path d="M6 9V3h12v6M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2M6 14h12v7H6z"/></svg>Imprimir</button>
        </div>

        <form id="form-os">
          <div class="os-grid">
            <div style="display:grid;gap:16px">
              <div class="card card-pad">
                <h3>Cliente e veículo</h3>
                <p class="card-sub" style="margin-bottom:18px">Quem deixou o carro e qual é o carro</p>
                <div class="grid2">
                  <label class="f"><span>Cliente</span>
                    <select class="input" id="os-cliente" required><option value="">Selecione um cliente</option></select>
                  </label>
                  <label class="f"><span>Veículo</span>
                    <select class="input" id="os-veiculo" required><option value="">Selecione um ve&#237;culo</option></select>
                  </label>
                </div>
                <div class="grid3">
                  <label class="f"><span>Status</span>
                    <select class="input" id="os-status" onchange="statusPill(this.value)">
                      <option value="aberta">Aberta</option>
                      <option value="andamento" selected>Em andamento</option>
                      <option value="peca">Aguardando peça</option>
                      <option value="concluida">Concluída</option>
                    </select>
                  </label>
                  <label class="f"><span>Entrada</span><input class="input" id="os-entrada" type="date" required></label>
                  <label class="f"><span>Previsão de entrega</span><input class="input" id="os-previsao" type="date"></label>
                </div>
                <label class="f" style="margin-bottom:0"><span>Problema relatado pelo cliente</span>
                  <textarea class="input" id="os-descricao" required></textarea>
                </label>
              </div>

              <div class="card table-wrap">
                <div class="card-pad" style="padding-bottom:8px;display:flex;align-items:center;gap:12px">
                  <div><h3>Itens do serviço</h3><p class="card-sub">Peças e mão de obra</p></div>
                  <div class="spacer" style="flex:1"></div>
                  <button type="button" class="btn small" onclick="addItem()"><svg class="ic" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>Adicionar item</button>
                </div>
                <table class="items-table" id="tabela-itens">
                  <thead><tr><th>Descrição</th><th>Tipo</th><th>Qtd.</th><th>Valor unit.</th><th style="text-align:right">Subtotal</th><th></th></tr></thead>
                  <tbody></tbody>
                </table>
              </div>
            </div>

            <div style="display:grid;gap:16px">
              <div class="card card-pad">
                <h3>Resumo</h3>
                <div class="totals">
                  <div class="row"><span>Peças</span><span class="mono" id="tot-pecas">R$ 0,00</span></div>
                  <div class="row"><span>Mão de obra</span><span class="mono" id="tot-mao">R$ 0,00</span></div>
                  <div class="row"><span>Desconto (R$)</span><input class="input mono" id="os-desconto" type="number" min="0" step="0.01" value="0" oninput="calcOS()"></div>
                  <div class="row grand"><span>Total</span><span id="tot-geral">R$ 0,00</span></div>
                </div>
                <label class="f" style="margin-top:18px"><span>Forma de pagamento</span>
                  <select class="input" id="os-pagamento"><option value="">A combinar</option><option>Pix</option><option>Cart&#227;o de cr&#233;dito</option><option>Cart&#227;o de d&#233;bito</option><option>Dinheiro</option></select>
                </label>
                <label class="f"><span>Observações</span>
                  <textarea class="input" id="os-observacao" placeholder="Garantia, pe&#231;as antigas devolvidas, etc."></textarea>
                </label>
                <button class="btn primary" type="submit" style="width:100%">Salvar ordem de serviço</button>
                <button class="btn ghost" type="button" style="width:100%;margin-top:6px" onclick="showView('ordens')">Cancelar</button>
              </div>

              <div class="card card-pad">
                <h3 id="os-status-history"></h3>
                <ul class="timeline">
                  <li class="done"><span class="dot"></span><span id="os-entrada-veiculo"></span></li>
                  <li class="done"><span class="dot"></span><span id="os-entrada-orcamento"></span></li>
                  <li class="now"><span class="dot"></span><span id="os-orcamento-descricao"></span></li>
                  <li><span class="dot"></span><span id="os-orcamento-entrega"></span></li>
                </ul>
              </div>
            </div>
          </div>
        </form>
      </section>
