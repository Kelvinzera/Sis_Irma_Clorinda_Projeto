<div class="modal fade pront" id="triagem_medicamento" tabindex="-1" aria-labelledby="med_titulo" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="med_titulo">Adicionar medicamento</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar"><span aria-hidden="true">&times;</span></button>
      </div>

      <div class="modal-body">
        <div class="mb-3">
          <label for="med_nome">Medicamento <span class="text-danger">*</span></label>
          <input type="hidden" id="med_id">
          <div class="input-group">
            <input type="text" id="med_nome" class="form-control obg" readonly placeholder="Clique em Buscar para escolher o medicamento">
            <div class="input-group-append">
              <button type="button" class="btn btn-outline-primary" onclick="TriagemEntrada.AbrirBuscaMedicamento()">
                <i class="fas fa-search"></i> Buscar
              </button>
            </div>
            <div class="invalid-feedback">Escolha o medicamento.</div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="med_dosagem">Dosagem <span class="text-danger">*</span></label>
            <input type="text" id="med_dosagem" class="form-control obg" maxlength="45" placeholder="Ex.: 1 comprimido de 20 mg">
            <div class="invalid-feedback">Informe a dosagem.</div>
          </div>
          <div class="col-md-6 mb-3">
            <label for="med_frequencia">Frequência <span class="text-danger">*</span></label>
            <select id="med_frequencia" class="form-control obg">
              <option value="">Selecione...</option>
            </select>
            <div class="invalid-feedback">Selecione a frequência.</div>
          </div>
        </div>

        <div class="custom-control custom-switch mb-3">
          <input class="custom-control-input" type="checkbox" id="med_uso_continuo" checked>
          <label class="custom-control-label" for="med_uso_continuo">Uso contínuo</label>
        </div>

        <div class="mb-1">
          <label for="med_obs">Observações</label>
          <textarea id="med_obs" class="form-control" rows="3" placeholder="Horários, motivo do uso, orientações"></textarea>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" id="med_btn_salvar" onclick="TriagemEntrada.Salvar('medicamentos')">Adicionar</button>
      </div>

    </div>
  </div>
</div>