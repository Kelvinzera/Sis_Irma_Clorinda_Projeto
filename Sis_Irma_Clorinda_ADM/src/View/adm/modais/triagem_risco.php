<div class="modal fade pront" id="triagem_risco" tabindex="-1" aria-labelledby="risco_titulo" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="risco_titulo">Adicionar risco</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar"><span aria-hidden="true">&times;</span></button>
      </div>

      <div class="modal-body">
        <div class="row">
          <div class="col-md-7 mb-3">
            <label for="risco_tipo">Tipo de risco <span class="text-danger">*</span></label>
            <select id="risco_tipo" class="form-control obg">
              <option value="">Selecione...</option>
            </select>
            <div class="invalid-feedback">Selecione o tipo de risco.</div>
          </div>
          <div class="col-md-5 mb-3">
            <label for="risco_gravidade">Gravidade <span class="text-danger">*</span></label>
            <!-- data-cor (success, warning, danger) define a cor do selo na lista; virá junto com o domínio -->
            <select id="risco_gravidade" class="form-control obg">
              <option value="">Selecione...</option>
            </select>
            <div class="invalid-feedback">Selecione a gravidade.</div>
          </div>
        </div>

        <div class="mb-1">
          <label for="risco_obs">Observações</label>
          <textarea id="risco_obs" class="form-control" rows="3" placeholder="Fatores que levaram a esta avaliação"></textarea>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" id="risco_btn_salvar" onclick="TriagemEntrada.Salvar('riscos')">Adicionar</button>
      </div>

    </div>
  </div>
</div>