<!-- ============ view: oficinas/create + edit ============ -->
      <section data-view="oficina" class="hidden">
        <div class="tabs" role="tablist">
          <button id="tab-editar" class="active" onclick="oficinaTab('editar')">Editar oficina</button>
          <button id="tab-cadastrar" onclick="oficinaTab('cadastrar')">Cadastrar nova oficina</button>
        </div>

        <form id="form-oficina" class="card card-pad" style="max-width:820px">
          <h3 id="oficina-titulo">Dados da oficina</h3>
          <p class="card-sub" style="margin-bottom:20px" id="oficina-sub">Essas informações aparecem nas ordens de serviço impressas.</p>

          <label class="f" id="campo-select-oficina"><span>Selecione a oficina</span>
            <select class="input" id="select-oficina" onchange="preencherOficina(this.value); carregarClientes(1); carregarVeiculos(1)">
              <option value="silva">Auto Center Silva — Belo Horizonte/MG</option>
              <option value="centro">Oficina do Centro — Contagem/MG</option>
            </select>
          </label>

          <div class="grid2">
            <label class="f"><span>Nome da oficina</span><input class="input" id="of-nome" required value="Auto Center Silva"></label>
            <label class="f"><span>Proprietário</span><input class="input" id="of-prop" required value="Carlos Silva"></label>
          </div>
          <div class="grid2">
            <label class="f"><span>E-mail</span><input class="input" id="of-email" type="email" required value="contato@autocentersilva.com.br"></label>
            <label class="f"><span>Telefone / WhatsApp</span><input class="input" id="of-tel" type="tel" value="(31) 98877-6655"></label>
          </div>
          <div class="grid2">
            <label class="f"><span>CNPJ <small>(opcional)</small></span><input class="input mono" id="of-cnpj" value="12.345.678/0001-90"></label>
            <label class="f"><span>Horário de funcionamento</span><input class="input" id="of-horario" value="Seg a sex, 8h às 18h · Sáb, 8h às 12h"></label>
          </div>
          <label class="f"><span>Endereço</span><input class="input" id="of-end" value="Av. Cristiano Machado, 4500 — Cidade Nova"></label>
          <div class="grid3">
            <label class="f"><span>Cidade</span><input class="input" id="of-cidade" value="Belo Horizonte"></label>
            <label class="f"><span>UF</span>
              <select class="input" id="of-uf"><option>MG</option><option>SP</option><option>RJ</option><option>ES</option><option>BA</option><option>GO</option><option>PR</option><option>SC</option><option>RS</option></select>
            </label>
            <label class="f"><span>CEP</span><input class="input mono" id="of-cep" value="31170-800"></label>
          </div>
          <div class="form-actions">
            <button type="button" class="btn" onclick="showView('dashboard')">Cancelar</button>
            <button type="submit" class="btn primary" id="oficina-salvar">Salvar alterações</button>
          </div>
        </form>
      </section>
