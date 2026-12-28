<!-- modal: novo cliente -->
<div class="modal-back hidden" id="modal-cliente" onclick="if(event.target===this)fecharModal('modal-cliente')">
  <div class="modal" role="dialog" aria-modal="true" aria-label="Novo cliente">
    <div class="modal-head"><h3>Novo cliente</h3><button class="icon-btn" aria-label="Fechar" onclick="fecharModal('modal-cliente')"><svg class="ic" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg></button></div>
    <form id="form-cliente">
      <input type="hidden" id="cliente-id">
      <label class="f"><span>Nome completo</span><input class="input" id="nc-nome" required maxlength="255" placeholder="Ex.: Maria Aparecida Santos"></label>
      <div class="grid2">
        <label class="f"><span>Telefone / WhatsApp</span><input class="input" id="nc-tel" type="tel" required maxlength="20" placeholder="(31) 99999-0000"></label>
        <label class="f"><span>CPF <small>(opcional)</small></span><input class="input mono" id="nc-cpf" maxlength="18" placeholder="000.000.000-00"></label>
      </div>
      <label class="f"><span>E-mail <small>(opcional)</small></span><input class="input" id="nc-email" type="email" placeholder="cliente@email.com"></label>
      <div id="cliente-form-error" class="sub-cell" role="alert"></div>
      <div class="form-actions">
        <button type="button" class="btn" onclick="fecharModal('modal-cliente')">Cancelar</button>
        <button type="submit" class="btn primary">Salvar cliente</button>
      </div>
    </form>
  </div>
</div>
