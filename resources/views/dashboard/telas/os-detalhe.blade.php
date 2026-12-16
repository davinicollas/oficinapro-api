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
          <button class="btn" onclick="toast('Impressão da OS — gerar PDF no Laravel (dompdf)')"><svg class="ic" viewBox="0 0 24 24"><path d="M6 9V3h12v6M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2M6 14h12v7H6z"/></svg>Imprimir</button>
        </div>

        <form id="form-os">
          <div class="os-grid">
            <div style="display:grid;gap:16px">
              <div class="card card-pad">
                <h3>Cliente e veículo</h3>
                <p class="card-sub" style="margin-bottom:18px">Quem deixou o carro e qual é o carro</p>
                <div class="grid2">
                  <label class="f"><span>Cliente</span>
                    <select class="input" id="os-cliente">
                      <option>João Carlos Ferreira</option><option>Maria Aparecida Santos</option>
                      <option>Carlos Eduardo Mendes</option><option>Ana Paula Rodrigues</option>
                      <option>Roberto Almeida Costa</option><option>Fernanda Lima Oliveira</option>
                    </select>
                  </label>
                  <label class="f"><span>Veículo</span>
                    <select class="input" id="os-veiculo">
                      <option>VW Gol 1.6 · 2019 · QPL-4F27</option><option>Chevrolet Onix LTZ · 2021 · RTA-8B13</option>
                      <option>Toyota Corolla XEi · 2020 · QNB-2D90</option><option>Hyundai HB20 Comfort · 2022 · SCK-5E41</option>
                      <option>Renault Sandero Expression · 2018 · PWR-7A08</option><option>Fiat Uno Way · 2017 · PYT-3C65</option>
                    </select>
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
                  <label class="f"><span>Entrada</span><input class="input" type="date" value="2026-12-14"></label>
                  <label class="f"><span>Previsão de entrega</span><input class="input" type="date" value="2026-12-15"></label>
                </div>
                <label class="f" style="margin-bottom:0"><span>Problema relatado pelo cliente</span>
                  <textarea class="input">Pedal da embreagem duro e marcha arranhando para engatar a ré. Carro patinando em subida com o ar ligado.</textarea>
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
                  <select class="input"><option>Pix</option><option>Cartão de crédito</option><option>Cartão de débito</option><option>Dinheiro</option><option>A combinar</option></select>
                </label>
                <label class="f"><span>Observações</span>
                  <textarea class="input" placeholder="Garantia, peças antigas devolvidas, etc.">Garantia de 90 dias na embreagem. Peças antigas no porta-malas.</textarea>
                </label>
                <button class="btn primary" type="submit" style="width:100%">Salvar ordem de serviço</button>
                <button class="btn ghost" type="button" style="width:100%;margin-top:6px" onclick="showView('ordens')">Cancelar</button>
              </div>

              <div class="card card-pad">
                <h3>Andamento</h3>
                <ul class="timeline">
                  <li class="done"><span class="dot"></span><span><b>Veículo recebido</b><small>14/12 · 08:20 · checklist de entrada feito</small></span></li>
                  <li class="done"><span class="dot"></span><span><b>Orçamento aprovado</b><small>14/12 · 10:05 · cliente aprovou pelo WhatsApp</small></span></li>
                  <li class="now"><span class="dot"></span><span><b>Serviço em execução</b><small>Caixa de câmbio fora, trocando o kit</small></span></li>
                  <li><span class="dot"></span><span><b>Teste e entrega</b><small>Previsão hoje, 15:00</small></span></li>
                </ul>
              </div>
            </div>
          </div>
        </form>
      </section>
