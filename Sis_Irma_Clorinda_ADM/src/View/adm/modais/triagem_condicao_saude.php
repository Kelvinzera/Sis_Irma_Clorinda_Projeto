<div class="modal fade pront" id="triagem_condicao_saude" tabindex="-1" aria-labelledby="cond_titulo" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="cond_titulo">Adicionar condição de saúde</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar"><span aria-hidden="true">&times;</span></button>
      </div>

      <div class="modal-body">
        <div class="mb-3">
          <label for="cond_tipo">Condição <span class="text-danger">*</span></label>
          <select id="cond_tipo" class="form-control obg">
            <option value="">Selecione...</option>
          </select>
          <div class="invalid-feedback">Selecione a condição.</div>
        </div>

        <div class="custom-control custom-switch mb-3">
          <input class="custom-control-input" type="checkbox" id="cond_em_tratamento">
          <label class="custom-control-label" for="cond_em_tratamento">Está em tratamento</label>
        </div>

        <div class="mb-1">
          <label for="cond_obs">Observações</label>
          <textarea id="cond_obs" class="form-control" rows="3" placeholder="Detalhes do tratamento, agente da alergia, etc."></textarea>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" id="cond_btn_salvar" onclick="TriagemEntrada.Salvar('condicoes')">Adicionar</button>
      </div>

    </div>
  </div>
</div>