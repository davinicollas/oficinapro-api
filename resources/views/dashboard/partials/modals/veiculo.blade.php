<!-- modal: novo veículo -->
<div class="modal-back hidden" id="modal-veiculo" onclick="if(event.target===this)fecharModal('modal-veiculo')">
  <div class="modal" role="dialog" aria-modal="true" aria-label="Novo veículo">
    <div class="modal-head"><h3>Novo veículo</h3><button class="icon-btn" aria-label="Fechar" onclick="fecharModal('modal-veiculo')"><svg class="ic" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg></button></div>
    <form id="form-veiculo">
      <label class="f"><span>Cliente (dono)</span>
        <select class="input" id="nv-cliente"><option>Maria Aparecida Santos</option><option>João Carlos Ferreira</option><option>Carlos Eduardo Mendes</option><option>Ana Paula Rodrigues</option><option>Roberto Almeida Costa</option><option>Fernanda Lima Oliveira</option></select>
      </label>
      <div class="grid2">
        <label class="f"><span>Marca</span><input class="input" id="nv-marca" required placeholder="Ex.: Chevrolet"></label>
        <label class="f"><span>Modelo</span><input class="input" id="nv-modelo" required placeholder="Ex.: Onix LTZ"></label>
      </div>
      <div class="grid3">
        <label class="f"><span>Ano</span><input class="input" id="nv-ano" type="number" min="1960" max="2027" required placeholder="2021"></label>
        <label class="f"><span>Cor</span><input class="input" id="nv-cor" placeholder="Prata"></label>
        <label class="f"><span>Placa</span><input class="input mono" id="nv-placa" required placeholder="ABC-1D23" style="text-transform:uppercase"></label>
      </div>
      <label class="f"><span>Quilometragem atual</span><input class="input" id="nv-km" type="number" min="0" placeholder="Ex.: 68400"></label>
      <div class="form-actions">
        <button type="button" class="btn" onclick="fecharModal('modal-veiculo')">Cancelar</button>
        <button type="submit" class="btn primary">Cadastrar veículo</button>
      </div>
    </form>
  </div>
</div>
