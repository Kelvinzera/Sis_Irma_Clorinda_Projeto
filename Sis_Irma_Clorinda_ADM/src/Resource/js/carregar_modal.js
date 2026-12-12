
//----------------DOMINIO

function ModalAlterarDominio(id, modulo, descricao) {
  // Preenche os inputs do modal usando os IDs que você definiu no HTML
  document.getElementById("id_alterar_dominio").value = id;
  document.getElementById("modulo_dominio_modal").value = modulo;
  document.getElementById("descricao_dominio_modal").value = descricao;
}

function ModalExcluirDominio(id, modulo, descricao) {

  // Preenche os inputs do modal usando os IDs que você definiu no HTML
  document.getElementById("id_excluir_dominio").value = id;
  document.getElementById("nome_excluir_dominio").innerText = `${modulo} - ${descricao}`;

  $("#excluir_dominio").modal("show")
}


//---------------DOMINIO GRUPO

function ModalDominioGrupo(id, modulo, descricao) {
  // Preenche os inputs do modal usando os IDs que você definiu no HTML
  document.getElementById("id_modulo_pai").value = id;
  document.getElementById("nome_modulo_dominio").innerText = `${modulo} - ${descricao}`;

  CarregarDominioGrupo();

  $("#gerenciar_grupo_dominio").modal("show")
}


function ModalAlterarDominioGrupo(id, grupo, descricao) {

  // 1. Esconde a modal que está aberta no momento
  $('#gerenciar_grupo_dominio').modal('hide');

  // 2. Preenche o Título (o span que criamos)
  document.getElementById("nome_grupo_titulo").innerText = grupo;
  document.getElementById("id_alterar_dominio_grupo").value = id;
  document.getElementById("modulo_dominio_grupo_modal").value = grupo;
  document.getElementById("descricao_dominio_grupo_modal").value = descricao;
}


function ModalExcluirDominioGrupo(id, grupo, descricao) {
  // 1. Esconde a modal que está aberta no momento
  $('#gerenciar_grupo_dominio').modal('hide');

  // Preenche os inputs do modal usando os IDs que você definiu no HTML
  document.getElementById("id_excluir_dominio_grupo").value = id;
  document.getElementById("nome_excluir_dominio_grupo").innerText = `${grupo} - ${descricao}`;

  $("#excluir_dominio_grupo").modal("show")
}

// -------------------- DOMINIO GRUPO ITEM

function ModalDominioGrupoItem(id, grupo, descricao) {
  // 1. Esconde a modal que está aberta no momento
  $('#gerenciar_grupo_dominio').modal('hide');

  // Preenche os inputs do modal usando os IDs que você definiu no HTML
  document.getElementById("id_grupo_pai").value = id;
  document.getElementById("nome_dominio_grupo_valor").innerText = `${grupo} - ${descricao}`;

  CarregarDominioGrupoItem();

  $("#gerenciar_grupo_dominio").modal("show")
}


function ModalAlterarDominioGrupoItem(id, item, descricao) {

  // 1. Esconde a modal que está aberta no momento
  $('#gerenciar_grupo_dominio_valor').modal('hide');

  // 1. Preenche o Título (o span que criamos)
  document.getElementById("nome_item_titulo").innerText = item;
  document.getElementById("id_alterar_dominio_grupo_item").value = id;
  document.getElementById("modulo_dominio_grupo_item_modal").value = item;
  document.getElementById("descricao_dominio_grupo_item_modal").value = descricao;
}


function ModalExcluirDominioGrupoItem(id, item, descricao) {
  // 1. Esconde a modal que está aberta no momento
  $('#gerenciar_grupo_dominio_valor').modal('hide');

  // Preenche os inputs do modal usando os IDs que você definiu no HTML
  document.getElementById("id_excluir_dominio_grupo_item").value = id;
  document.getElementById("nome_excluir_dominio_grupo_item").innerText = `${item} - ${descricao}`;
}



// MODAIS PESSOAS

function ModalAlterarPessoa(id, nome, email, data_nascimento, cpf_cnpj, rg, telefone, identificacao, tipo_pessoa, sexo_pessoa, profissao_pessoa, cep, rua, bairro, estado, cidade) {


  console.log(data_nascimento);

  document.getElementById("id_alterar_pessoa").value = id;
  document.getElementById("alterar_nome_pessoa").value = nome;
  document.getElementById("alterar_email_pessoa").value = email;
  document.getElementById("alterar_data_nascimento_pessoa").value = data_nascimento.split(' ')[0];
  document.getElementById("alterar_cpf_cnpj_pessoa").value = cpf_cnpj;
  document.getElementById("alterar_rg_pessoa").value = rg;
  document.getElementById("alterar_telefone_pessoa").value = telefone;
  document.getElementById("alterar_identificacao").value = identificacao;

  CarregarAlterarTipoPessoa(tipo_pessoa);
  CarregarAlterarSexoPessoa(sexo_pessoa);
  CarregarAlterarProfissaoPessoa(profissao_pessoa);

  document.getElementById("cep_modal").value = cep;
  document.getElementById("rua_modal").value = rua;
  document.getElementById("bairro_modal").value = bairro;
  document.getElementById("estado_modal").value = estado;
  document.getElementById("cidade_modal").value = cidade;

}

function ModalExcluirPessoa(id_pessoa, nome_pessoa) {

  // Preenche os inputs do modal usando os IDs que você definiu no HTML
  document.getElementById("id_excluir_pessoa").value = id_pessoa;
  document.getElementById("nome_excluir_pessoa").innerText = `${nome_pessoa}`;

  $("#excluir_pessoa").modal("show")
}



// ------------ ALIMENTO

function ModalAlterarAlimento(id, nome_alimento, valor_referencia_alimento, categoria_alimento, und_medida_alimento) {

  document.getElementById("id_alterar_alimento").value = id;
  document.getElementById("alterar_nome_alimento").value = nome_alimento;
  document.getElementById("alterar_valor_referencia_alimento").value = formatarMoedaDaBase(valor_referencia_alimento);

  CarregarAlterarCategoriaAlimento(categoria_alimento);
  CarregarAlterarUndMedidaAlimento(und_medida_alimento);
}


function ModalExcluirAlimento(id, nome_alimento) {

  // Preenche os inputs do modal usando os IDs que você definiu no HTML
  document.getElementById("id_excluir_alimento").value = id;
  document.getElementById("nome_excluir_alimento").innerText = `${nome_alimento}`;

  $("#excluir_alimento").modal("show")
}

// -------- MEDICAMENTO/FARMACEUTICO
function ModalAlterarMedicamento(id, nome_medicamento, valor_referencia_medicamento, categoria_medicamento, medicamento_controlado, nivel_controle_medicamento, composicao_ids, id_und_base_estoque) {

  document.getElementById("id_alterar_medicamento").value = id;
  document.getElementById("alterar_nome_medicamento").value = nome_medicamento;
  document.getElementById("alterar_valor_referencia_medicamento").value = formatarMoedaDaBase(valor_referencia_medicamento);

  // Preenche o título do modal
  document.getElementById("nome_medicamento_titulo").innerText = nome_medicamento;

  DetalharAlterarUnidadeBaseEstoqueIdMedicamento(id_und_base_estoque)

  CarregarAlterarTipoMedicamento(categoria_medicamento);

  // --- COMPOSIÇÃO ---
  // composicao_ids chega assim: "principio:qtd:unidade|principio:qtd:unidade"
  const container = document.getElementById("containerComposicaoAlterar");
  container.innerHTML = "";

  const composicoes = (composicao_ids || "")
    .split("|")
    .filter(Boolean)
    .map(parte => {
      const [principio_ativo_id, qtd, und_medida_id] = parte.split(":");
      return { principio_ativo_id, qtd, und_medida_id };
    });

  if (composicoes.length > 0) {
    composicoes.forEach(c => AdicionarLinhaComposicao("containerComposicaoAlterar", c));
  } else {
    AdicionarLinhaComposicao("containerComposicaoAlterar"); // uma linha vazia
  }

  // --- LÓGICA DO MEDICAMENTO CONTROLADO ---
  const switchControlado = document.getElementById("alterar_medicamento_controlado");
  const divNivelControle = document.getElementById("div_input_nivel_controle");

  if (medicamento_controlado == MEDICAMENTO_CONTROLADO) {
    switchControlado.checked = true;
    divNivelControle.style.display = "block";
    CarregarAlterarNivelControleMedicamento(nivel_controle_medicamento);
  } else {
    switchControlado.checked = false;
    divNivelControle.style.display = "none";
    document.getElementById("alterar_id_nivel_controle_medicamento").value = "";
  }
}

function ModalExcluirMedicamento(id, nome_medicamento) {

  // Preenche os inputs do modal usando os IDs que você definiu no HTML
  document.getElementById("id_excluir_medicamento").value = id;
  document.getElementById("nome_excluir_medicamento").innerText = `${nome_medicamento}`;

  $("#excluir_medicamento").modal("show")
}

// -------------- RECEITA MÉDICA

function ModalAlterarReceitaMedica(id, paciente_id_receita_medica, medico_id_receita_medica, num_receita, tipo_receita_medica, descricao_receita_medica, data_cadastro, data_vencimento) {

  LimparNotificacoes('id_alterar_receita_medica');

  document.getElementById("id_alterar_receita_medica").value = id;
  document.getElementById("alterar_num_notificacao_receita_medica").value = num_receita;
  document.getElementById("alterar_descricao_tipo_id_receita_medica").value = descricao_receita_medica;

  document.getElementById("alterar_data_emissao_receita_medica").value = data_cadastro.split(' ')[0];
  document.getElementById("alterar_data_vencimento_receita_medica").value = data_vencimento.split(' ')[0];

  CarregarAlterarPacienteReceitaMedica(paciente_id_receita_medica);
  CarregarAlterarMedicoReceitaMedica(medico_id_receita_medica);
  CarregarAlterarTipoReceitaMedica(tipo_receita_medica);

  // Assim que a modal terminar de carregar os dados, ela já valida e pinta de verde/vermelho automaticamente!
  ValidarRangeDatas('alterar_data_emissao_receita_medica', 'alterar_data_vencimento_receita_medica', 'alterar_container_datas_receita');
}


function ModalExcluirReceitaMedica(id_receita_medica, nome_receita_medica) {

  // Preenche os inputs do modal usando os IDs que você definiu no HTML
  document.getElementById("id_excluir_receita_medica").value = id_receita_medica;
  document.getElementById("nome_excluir_receita_medica").innerText = `${nome_receita_medica}`;

  $("#excluir_receita_medica").modal("show")
}

// -------------- ENTRADA_MEDICAMENTO

function PopularSelectsModalMedicamento(lista) {
  const selectTipo = document.getElementById("filtro_tipo_modal");
  const selectNivel = document.getElementById("filtro_nivel_modal");

  if (!selectTipo || !selectNivel || !lista) return;

  // Guarda em dicionários para não duplicar opções e manter ID => Nome
  const tiposMap = {};
  const niveisMap = {};

  lista.forEach(item => {
    if (item.tipo_medicamento_id_medicamento && item.tipo_medicamento) {
      tiposMap[item.tipo_medicamento_id_medicamento] = item.tipo_medicamento;
    }
    if (item.nivel_controle_medicamento_id_medicamento && item.nivel_controle) {
      niveisMap[item.nivel_controle_medicamento_id_medicamento] = item.nivel_controle;
    }
  });

  // Monta Select de Tipos
  let htmlTipo = '<option value="">Todos</option>';
  for (const [id, nome] of Object.entries(tiposMap)) {
    htmlTipo += `<option value="${id}">${nome}</option>`;
  }
  selectTipo.innerHTML = htmlTipo;

  // Monta Select de Níveis
  let htmlNivel = '<option value="">Todos</option>';
  for (const [id, nome] of Object.entries(niveisMap)) {
    htmlNivel += `<option value="${id}">${nome}</option>`;
  }
  selectNivel.innerHTML = htmlNivel;
}

function PopularSelectsModalMedicamentoAprazamento(lista) {
  const $sel = $('#filtro_med_paciente').empty().append('<option value="">Todos</option>');
  const vistos = {};

  lista.forEach(m => {
    if (m.paciente_id && !vistos[m.paciente_id]) {
      vistos[m.paciente_id] = true;
      $sel.append($('<option>').val(m.paciente_id).text(m.paciente_nome));
    }
  });
}


function ModalAlterarEntradaMedicamento(idLote, idMedicamento, nomeComp, tipoEntradaDescricao, composicao, undDesc, origemId, idMovFin, idPaciente, loteIdent, dataFab, dataVenc, valorFin, quantidadeConsumida) {

  LimparNotificacoes('alterar_formEntradaMedicamento');
  $('#alterar_formEntradaMedicamento').find('.campo-invalido').removeClass('campo-invalido');

  // 1. Dados Básicos
  $('#alterar_id_estoque_medicamento').val(idLote);
  $('#alterar_id_medicamento').val(idMedicamento);
  $('#alterar_nome_medicamento_composto').text(nomeComp);
  $('#alterar_composicao_medicamento').text(composicao || '');
  $('#alterar_tipo_entrada_texto').text(tipoEntradaDescricao || '—');

  $('#alterar_lote_identificacao_medicamento').val(loteIdent);
  $('#alterar_data_fabricacao_medicamento').val(dataFab);
  $('#alterar_data_vencimento_medicamento').val(dataVenc);

  // 2. Esconde todos os blocos dinâmicos primeiro
  $('#alterar_box_mov_financeira').hide();
  $('#alterar_box_paciente').hide();
  $('#alterar_box_valor_patrimonial').hide();

  // 3. Converte o ID para número para garantir a comparação
  const tipo = Number(origemId);

  // 4. Mostra o campo certo e chama a sua função AJAX passando o ID que veio do banco
  if (tipo === 148) {
    // COMPRA CLÍNICA
    $('#alterar_box_mov_financeira').show();
    DetalharAlterarMovFinanceiraEntradaMedicamento(idMovFin);
  }
  else if (tipo === 149 || tipo === 150) {
    // DOAÇÃO ou AJUSTE ENTRADA
    $('#alterar_box_valor_patrimonial').show();
    $('#alterar_valor_total_estimado_medicamento').val(valorFin || '');
  }
  else if (tipo === 151) {
    // COMPRA DEDICADA PACIENTE
    $('#alterar_box_paciente').show();
    DetalharAlterarPacienteEntradaMedicamento(idPaciente);
  }

  // 5. Aviso de Consumo
  const temConsumo = parseFloat(quantidadeConsumida) > 0;
  if (temConsumo) {
    $('#alterar_aviso_consumo').show();
    $('#alterar_texto_aviso_consumo').text(`Este lote já teve ${quantidadeConsumida} unidades consumidas. Para corrigir o saldo, utilize a opção "Ajustar" na tabela.`);
  } else {
    $('#alterar_aviso_consumo').hide();
  }

  $('#alterar_entrada_medicamento').modal('show');
}






function ModalExcluirEntradaMedicamento(idEstoque, loteIdentificacao, nomeMedicamento) {

  $('#excluir_id_estoque_medicamento').val(idEstoque);
  $('#excluir_lote_identificacao').text(loteIdentificacao);
  $('#excluir_nome_medicamento').text(nomeMedicamento);

  $('#excluir_lote_entrada_medicamento').modal('show');

}


// Abre a modal com os dados do lote
// 1. Abre a modal preenchendo os dados e aplicando regras de vencimento
function ModalAjustarLote(idLote, idMedicamento, nomeMedicamento, composicao, loteIdent, saldoAtual, dataVencimento, undDescricao) {


  // 1. Limpa tudo
  LimparNotificacoesAsync('formAjusteLote');

  // 2. LIMPEZA LOCAL (Remove a classe customizada 'campo-invalido' e 'is-invalid')
  $('#formAjusteLote').removeClass('was-validated');

  // Remove a classe 'campo-invalido' de qualquer elemento dentro da modal
  $('#formAjusteLote').find('.campo-invalido').removeClass('campo-invalido');

  // Garante que os campos específicos também percam classes de validação padrão
  $('#ajuste_tipo_movimentacao, #ajuste_qtd, #ajuste_justificativa_id').removeClass('is-invalid is-valid');
  $('#ajuste_qtd').closest('.input-group').removeClass('is-invalid is-valid');




  // Popula os campos
  $('#ajuste_id_lote').val(idLote);
  $('#ajuste_id_medicamento').val(idMedicamento);
  $('#ajuste_nome_medicamento').text(nomeMedicamento);
  $('#ajuste_composicao_medicamento').text(composicao || '');
  $('#ajuste_lote_identificacao').text(loteIdent);
  $('#ajuste_saldo_atual').text(formatarQtd(saldoAtual));
  $('#ajuste_und_medida').text(undDescricao);
  $('#ajuste_und_input').text(undDescricao);
  $('#ajuste_data_vencimento').text(formatarData(dataVencimento));

  // Reseta o form

  $('#ajuste_div_justificativa').hide();
  $('#ajuste_div_descricao_justificativa').hide();
  $('#ajuste_justificativa_id').empty().append('<option value="">Selecione o tipo primeiro...</option>');

  // Verifica se está vencido (Regra: vencido não pode entrada)
  const hoje = new Date().setHours(0, 0, 0, 0);
  const vencimento = new Date(dataVencimento + 'T00:00:00').getTime();
  const isVencido = vencimento < hoje;

  if (isVencido) {
    $('#ajuste_badge_status').html('<span class="badge badge-danger">Vencido</span>');
    $('#opt_ajuste_entrada').prop('disabled', true); // Bloqueia entrada
    $('#opt_ajuste_saida').prop('selected', true);  // Força saída
    $('#ajuste_aviso_vencido').show();

    // Já carrega as justificativas de SAÍDA (231) automaticamente
    CarregarJustificativasAjuste(AJUSTE_SAIDA);
  } else {
    $('#ajuste_badge_status').html('<span class="badge badge-success">Válido</span>');
    $('#opt_ajuste_entrada').prop('disabled', false);
    $('#ajuste_aviso_vencido').hide();
  }

  $('#modalAjustarLote').modal('show');
}



// 2. Carrega as justificativas baseado no tipo de ajuste (Entrada 150 / Saída 231)
async function CarregarJustificativasAjuste(tipoMovimentacao) {
  const selectJustificativa = document.getElementById('ajuste_justificativa_id');
  selectJustificativa.innerHTML = '<option value="">Carregando...</option>';
  $('#ajuste_div_justificativa').show();
  $('#ajuste_div_descricao_justificativa').hide();

  if (!tipoMovimentacao) {
    selectJustificativa.innerHTML = '<option value="">Selecione o tipo primeiro...</option>';
    $('#ajuste_div_justificativa').hide();
    return;
  }

  // Define a API com base nas suas constantes
  const endpoint = (tipoMovimentacao == '150')
    ? API_CARREGAR_JUSTIFICATIVA_AJUSTE_ENTRADA
    : API_CARREGAR_JUSTIFICATIVA_AJUSTE_SAIDA;

  const dadosEnviar = { endpoint: endpoint };

  try {
    const response = await fetch(BASE_URL_API_FARMACEUTICO(), {
      method: "post",
      headers: HEADER_COM_AUTENTICACAO(),
      body: JSON.stringify(dadosEnviar)
    });

    if (!response.ok) throw new Error(MSG_ERRO_CALL_API);
    const objDados = await response.json();

    if (objDados == NAO_AUTORIZADO) { Sair(); return; }
    if (objDados.status != 'SUCESSO') throw new Error(objDados.message);

    // Preenche o select usando o data() para guardar a descrição
    selectJustificativa.innerHTML = '<option value="">Selecione...</option>';
    objDados.result.forEach(j => {
      const option = document.createElement('option');
      option.value = j.id_dominio_item;
      option.text = j.valor_dominio_item;
      option.dataset.descricao = j.descricao_dominio_item || ''; // Guarda a descrição
      selectJustificativa.appendChild(option);
    });

  } catch (error) {
    Mensagem(error.message, COR_MSG_ERRO);
    selectJustificativa.innerHTML = '<option value="">Erro ao carregar</option>';
  }
}

// 3. Ao selecionar a justificativa, mostra a descrição do lado
function AoSelecionarJustificativaAjuste() {
  const select = document.getElementById('ajuste_justificativa_id');
  const descricao = select.options[select.selectedIndex].dataset.descricao;

  if (descricao) {
    $('#ajuste_justificativa_descricao').text(descricao);
    $('#ajuste_div_descricao_justificativa').show();
  } else {
    $('#ajuste_div_descricao_justificativa').hide();
  }
}



// ------------ MODAIS APRAZAMENTO

// Cada item: {id, nome, paciente_id, paciente_nome, und_id, und_sigla,
//             saldo, total_lotes, proximo_vencimento (YYYY-MM-DD)}
//var MEDICAMENTOS_MODAL = [];


function RenderizarTabelaMedicamentosAprazamento(lista) {
  const tabela = document.getElementById("tabelaMedicamentosAprazamentoModal");
  if (!tabela) return;

  const cabecalho = `
    <thead class="thead-light">
      <tr>
        <th>Nome</th>
        <th>Paciente</th>
        <th class="text-center">Saldo</th>
        <th class="text-center">Lotes</th>
        <th class="text-center">Próx. vencimento</th>
      </tr>
    </thead>
  `;

  if (!lista || lista.length === 0) {
    tabela.innerHTML = cabecalho + '<tbody id="tbodyMedicamentosAprazamentoModal"><tr><td colspan="5" class="text-center text-muted">Nenhum medicamento encontrado.</td></tr></tbody>';
    return;
  }

  const linhas = lista.map(m => {
    const nome = m.nome_medicamento || '';
    return `
        <tr style="cursor:pointer" onclick="SelecionarMedicamentoAprazamento(this)"
            data-id="${m.id_medicamento ?? ''}"
            data-nome="${EscapeHtml(nome)}"
            data-busca="${EscapeHtml(NormalizarTexto(nome))}"
            data-paciente-id="${m.paciente_id ?? ''}"
            data-saldo="${m.saldo_total ?? ''}"
            data-und="${EscapeHtml(m.und_estoque_descricao ?? '')}"
            data-lotes="${m.total_lotes_ativos ?? ''}"
            data-vencimento="${m.proximo_vencimento ?? ''}">

            <td class="font-weight-bold">${EscapeHtml(nome)}</td>

            <td>${EscapeHtml(m.nome_paciente || '—')}</td>

            <td class="text-right">${formatarQtd(m.saldo_total) ?? '-'} ${EscapeHtml(m.und_estoque_descricao || '')}</td>

            <td class="text-center">${m.total_lotes_ativos ?? '-'}</td>

            <td class="text-center">${FormatarDataBR(m.proximo_vencimento)}</td>
        </tr>`;
  }).join('');

  tabela.innerHTML = cabecalho + `<tbody id="tbodyMedicamentosAprazamentoModal">${linhas}</tbody>`;
}


/*
function FiltrarMedicamentosModal() {
  const texto = NormalizarTexto(document.getElementById("filtro_med_texto").value);
  const paciente = document.getElementById("filtro_med_paciente").value;
  const dias = parseInt(document.getElementById("filtro_med_vencimento").value) || 0;
  const limite = dias ? new Date(Date.now() + dias * 86400000) : null;

  document.querySelectorAll("#tbodyMedicamentosAprazamentoModal tr").forEach(tr => {
    let ok = true;

    if (texto && (tr.dataset.busca || '').indexOf(texto) === -1) ok = false;
    if (ok && paciente && tr.dataset.pacienteId !== paciente) ok = false;
    if (ok && limite) {
      const venc = tr.dataset.vencimento ? new Date(tr.dataset.vencimento) : null;
      if (!venc || venc > limite) ok = false;
    }

    tr.style.display = ok ? '' : 'none';
  });
}*/

function FiltrarMedicamentosModal() {
  const texto = NormalizarTexto(document.getElementById("filtro_med_texto").value);
  const paciente = document.getElementById("filtro_med_paciente").value;
  const dias = parseInt(document.getElementById("filtro_med_vencimento").value) || 0;
  const limite = dias ? new Date(Date.now() + dias * 86400000) : null;

  document.querySelectorAll("#tbodyMedicamentosAprazamentoModal tr").forEach(tr => {
    let ok = true;

    if (texto && (tr.dataset.busca || '').indexOf(texto) === -1) ok = false;
    if (ok && paciente && tr.dataset.pacienteId !== paciente) ok = false;
    if (ok && limite) {
      const venc = tr.dataset.vencimento ? new Date(tr.dataset.vencimento) : null;
      if (!venc || venc > limite) ok = false;
    }

    tr.style.display = ok ? '' : 'none';
  });
}


function PreencherFiltroPacienteModal(lista) {
  const $sel = $('#filtro_med_paciente');
  const atual = $sel.val();
  const vistos = {};

  $sel.empty().append('<option value="">Todos</option>');

  (lista || []).forEach(m => {
    if (m.paciente_id && !vistos[m.paciente_id]) {
      vistos[m.paciente_id] = true;
      $sel.append($('<option>').val(m.paciente_id).text(m.nome_paciente));
    }
  });

  $sel.val(atual);
}

function SelecionarMedicamentoAprazamento(linha) {
  document.getElementById("id_medicamento").value = linha.dataset.id;
  document.getElementById("nome_medicamento").value = linha.dataset.nome;

  // unidade nos campos de dose
  document.querySelectorAll(".lbl-und-medicamento")
    .forEach(el => el.textContent = linha.dataset.und || '—');

  // painel de estoque
  document.getElementById("info_saldo_total").textContent =
    (linha.dataset.saldo || '-') + ' ' + (linha.dataset.und || '');
  document.getElementById("info_total_lotes").textContent = linha.dataset.lotes || '-';
  document.getElementById("info_proximo_vencimento").textContent =
    FormatarDataBR(linha.dataset.vencimento);
  document.getElementById("box_info_estoque").style.display = '';

  $('#selecionar_medicamento_aprazamento').modal('hide');

  VerificarAlocacaoMedicamento()
}


function FormatarDataBR(iso) {
  if (!iso) return '—';
  var p = iso.substring(0, 10).split('-');
  return p[2] + '/' + p[1] + '/' + p[0];
}


//----botões de baixa 


function ModalBaixaAprazamento(btn) {

  const d = $(btn).data();

  console.log("Dados do botão:", d);

  const tipo = parseInt(d.tipo);
  const volume = tipo === TIPO_APRAZ_VOLUME_EM_PERIODO;
  const tolerancia = Number.isFinite(+d.tolerancia) ? +d.tolerancia : 60;

  LimparCamposFormulario('baixa_formAprazamento');

  $('#baixa_id_aprazamento').val(d.aprazamento || '');
  $('#baixa_id_receita_item').val(d.item);
  $('#baixa_id_medicamento').val(d.medicamento);
  $('#baixa_paciente_referencia').text(d.paciente);
  $('#baixa_qtd_editavel .lbl-und-baixa').text(d.und);

  // Nome principal em cima
  $('#baixa_nome_medicamento').text(d.nomeMedicamento);
  // Composição embaixo
  $('#baixa_composicao').text(d.composicao);

  $('#baixa_texto_previsto').text(d.previsto || '—');

  $('#baixa_qtd_leitura').toggle(!volume);
  $('#baixa_qtd_editavel').toggle(volume);

  if (volume) {
    $('#baixa_qtd_administrada').val('');
    $('#baixa_qtd_digitada').val('').removeClass('is-invalid').data('restante', d.restante);
    $('#baixa_restante_texto').text(`Restante da prescrição: ${formatarQtd(d.restante)} ${d.und}`);
  } else {
    $('#baixa_qtd_administrada').val(d.dose);
    $('#baixa_qtd_exibicao').text(formatarQtd(d.dose) + ' ' + d.und);
  }

  $('#baixa_data_hora_administracao').text(
    new Date().toLocaleString('pt-BR', { dateStyle: 'short', timeStyle: 'short' })
  );

  AtualizarVisibilidadeCascata(tipo);
  $('#baixa_cascata').prop('checked', false); // sempre desmarcada ao abrir



  // 3. Cálculos
  const calc = d.calc ? new Date(d.calc.replace(' ', 'T')) : null;
  let desvioMin = calc ? Math.abs((new Date() - calc) / 60000) : 0;
  let foraDoHorario = calc ? (desvioMin > tolerancia) : false;

  let volumeForaDoPeriodo = false;
  let detalheVolumeFora = '';
  let prazoFormatado = '';

  // Se for tipo 115 (Volume em Período)
  if (volume && d.inicio && d.primeiraHora && d.duracao) {
    // Pega a data (YYYY-MM-DD) e a hora (HH:MM)
    const dataString = d.inicio.split(' ')[0];
    const horaString = d.primeiraHora.substring(0, 5); // Pega só o "14:00"

    const dtInicio = new Date(dataString + 'T' + horaString + ':00');

    // O console mostrou duracao: 60 (que já está em minutos)
    const duracaoMin = parseFloat(d.duracao);
    const dtFim = new Date(dtInicio.getTime() + (duracaoMin * 60000));

    const agora = new Date();

    // Formata para pt-BR (ex: 27/10/2026 15:00)
    prazoFormatado = dtFim.toLocaleString('pt-BR', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' });

    // Se já passou do prazo
    if (agora > dtFim) {
      volumeForaDoPeriodo = true;
      foraDoHorario = true;
      detalheVolumeFora = `Prazo encerrado em: ${prazoFormatado}`;
    }
  }

  // 4. Monta o painel (card info)
  const $badge = $('#baixa_badge_horario').removeClass('badge-info badge-success badge-warning badge-secondary');

  $('#baixa_card_info').removeClass('card-primary card-info card-warning')
    .addClass(!calc && !volumeForaDoPeriodo ? 'card-info' : (foraDoHorario ? 'card-warning' : 'card-primary'));

  $('#baixa_titulo_painel').text(calc ? 'Horário previsto' : 'Regras da prescrição');

  if (!calc) {
    const inicioStr = d.inicio ? formatarData(d.inicio.substring(0, 10)) : '?';
    const fimStr = d.fim ? formatarData(d.fim.substring(0, 10)) : '?';
    $('#baixa_texto_previsto').text(`${inicioStr} a ${fimStr}`);

    if (tipo === TIPO_APRAZ_SOS) {
      $badge.addClass('badge-info').text('SOS');
      $('#baixa_detalhe_horario').html(`Intervalo mín. ${MinutosParaHora(d.intervaloMin)} · máx. ${d.maxDia || '—'} doses/dia`);

    } else if (tipo === TIPO_APRAZ_ACM) {
      $badge.addClass('badge-info').text('ACM');
      $('#baixa_detalhe_horario').html('A critério médico · sem intervalo fixo');

    } else {
      // VOLUME EM PERÍODO
      if (volumeForaDoPeriodo) {
        $badge.addClass('badge-warning').text('Fora do período');
        $('#baixa_detalhe_horario').html(`<span class="text-danger font-weight-bold">${detalheVolumeFora}</span>`);
      } else {
        $badge.addClass('badge-info').text('Volume em período');

        let htmlDetalhe = `Restante: ${formatarQtd(d.restante)} ${d.und}`;

        // Adiciona o Prazo até na tela
        if (prazoFormatado) {
          htmlDetalhe += `<br><span class="text-primary font-weight-bold" style="font-size:0.85rem;"><i class="fas fa-clock mr-1"></i> Prazo até: ${prazoFormatado}</span>`;
        }

        $('#baixa_detalhe_horario').html(htmlDetalhe);
      }
    }
  } else if (foraDoHorario) {
    const atrasada = new Date() > calc;
    $badge.addClass('badge-warning').text(atrasada ? 'Atrasada' : 'Antecipada');
    $('#baixa_detalhe_horario').html(
      `${FormatarDesvio(Math.round(desvioMin))} ${atrasada ? 'após' : 'antes'} do previsto · tolerância ±${tolerancia} min`
    );
  } else {
    $badge.addClass('badge-success').text('Dentro do horário');
    $('#baixa_detalhe_horario').html(`tolerância ±${tolerancia} min`);
  }

  //bloco da justificativa
  $('#baixa_justificativa_id, #baixa_observacao').removeClass('is-invalid');

  $('#baixa_div_justificativa').toggle(foraDoHorario);
  $('#baixa_justificativa_id').val('').prop('required', foraDoHorario);
  $('#baixa_div_descricao_justificativa').hide();
  $('#baixa_justificativa_descricao').text('');

  // Lote e estoque
  const semEstoque = !d.lote || d.alertaEstoque === 'ESTOQUE INSUFICIENTE';

  $('#baixa_lote_id').val('');
  $('#baixa_lote_exibicao').text(d.lotes || d.lote || 'Sem estoque utilizável');
  $('#baixa_aviso_estoque').toggle(semEstoque);

  // No volume, o Confirmar só habilita ao digitar um valor válido
  $('#baixa_btn_confirmar').prop('disabled', semEstoque || volume);

  $('#baixa_aprazamento').modal('show');
}



function FormatarDesvio(min) {
  const h = Math.floor(min / 60), m = min % 60;
  return h ? `${h}h${m ? ' ' + m + 'min' : ''}` : `${m} min`;
}


function AtualizarVisibilidadeCascata(tipoAprazamento) {
  const tiposComIntervalo = [TIPO_APRAZ_HORARIO_FIXO, TIPO_APRAZ_ATAQUE_MANUTENCAO];

  if (tiposComIntervalo.includes(parseInt(tipoAprazamento))) {
    $('#baixa_div_cascata').show();
  } else {
    $('#baixa_div_cascata').hide();
    $('#baixa_cascata').prop('checked', false); // garante que não vai "fantasma"
  }
}

function ValidarBaixaAprazamento() {
  $('#baixa_justificativa_id, #baixa_observacao').removeClass('is-invalid');

  const exige = $('#baixa_div_justificativa').is(':visible');
  const justificativa = $('#baixa_justificativa_id').val();

  if (exige && !justificativa) {
    $('#baixa_justificativa_id').addClass('is-invalid').focus();
    return false;
  }

  if (exige && justificativa == JUSTIFICATIVA_OUTRO && !$('#baixa_observacao').val().trim()) {
    $('#baixa_observacao').addClass('is-invalid').focus();
    return false;
  }

  return true;
}


//---recusa aprazamento

function ModalNaoAdministrar(btn) {
  const d = $(btn).data();

  $('#recusa_data_acao').text(ObterDataHoraAtual());

  $('#recusa_id_aprazamento').val(d.aprazamento);
  $('#recusa_id_receita_item').val(d.item);
  $('#recusa_paciente').text(d.paciente);
  $('#recusa_medicamento').text(d.nomeMedicamento);
  $('#recusa_previsto').text('Previsto: ' + d.previsto);

  $('#recusa_composicao').text(d.composicao || 'Sem composição cadastrada.');

  $('#recusa_div_descricao_motivo').hide();
  $('#recusa_motivo_descricao').text('');

  $('#recusa_motivo_id').val('').removeClass('is-invalid');
  $('#recusa_observacao').val('').removeClass('is-invalid');

  $('#recusa_obs_obrigatoria').hide();

  $('#recusa_aprazamento').modal('show');
}

//---estorno aprazamento

function ModalEstornoAprazamento(btn) {
  const d = $(btn).data();

  $('#estorno_id_aprazamento').val(d.aprazamento);
  $('#estorno_id_receita_item').val(d.item);

  // Dados para o card de resumo
  $('#estorno_paciente').text(d.paciente);
  $('#estorno_medicamento').text(d.nomeMedicamento);

  $('#estorno_previsto').text('Realizado em: ' + d.previsto); // ou d.data_administracao_real se você passar
  $('#estorno_lotes').text(d.lotes || '-');

  // NOVO: Preenche a composição
  $('#estorno_composicao').text(d.composicao || 'Sem composição cadastrada.');

  // Preenche a data/hora atual na direita
  $('#estorno_data_acao').text(ObterDataHoraAtual());

  // Reseta o formulário
  $('#estorno_div_descricao_motivo').hide();
  $('#estorno_motivo_descricao').text('');
  $('#estorno_motivo_id').val('').removeClass('is-invalid');
  $('#estorno_observacao').val('');

  // Chama a API para carregar os motivos (se já não carregou)
  DetalharMotivoEstornoAprazamento();

  $('#estorno_aprazamento').modal('show');
}

//----modal suspender receita item

function ModalSuspenderReceitaItem(btn) {
  const d = $(btn).data();

  console.log('ID do item:', d.item);

  $('#suspender_data_acao').text(ObterDataHoraAtual());

  $('#suspender_id_receita_item').val(d.item);
  $('#suspender_paciente').text(d.paciente);
  $('#suspender_medicamento').text(d.nomeMedicamento);
  $('#suspender_composicao').text(d.composicao);

  // Preenche a data/hora atual na direita
  $('#suspender_data_acao').text(ObterDataHoraAtual());

  // Reseta o formulário
  $('#suspender_div_descricao_motivo').hide();
  $('#suspender_motivo_descricao').text('');
  $('#suspender_motivo_id').val('').removeClass('is-invalid');
  $('#suspender_observacao').val('');

  // Chama a API para carregar os motivos
  DetalharMotivoSuspensaoAprazamento();

  $('#suspender_receita_item').modal('show');
}


//-----modal visualizar receita item

function ModalVisualizarReceitaItem(d) {
  // --- 1. Dados Básicos do Paciente e Remédio ---
  $('#vr_paciente_receita').text(`${d.nome_paciente} · Receita nº ${d.num_notificacao_receita}`);
  $('#vr_medicamento').text(d.medicamento_nome || '-');
  $('#vr_composicao').text(d.composicao_formatada_medicamento_item || 'Sem composição.');
  $('#vr_tipo_descricao').text(d.tipo_aprazamento_descricao || '-');

  // Status (Badge)
  if (d.suspenso) {
    $('#vr_badge_status').html('<span class="badge badge-secondary">Suspenso</span>');
    $('#vr_alerta_suspensao').show();
    $('#vr_texto_suspensao').text(`Plano suspenso. Motivo: ${d.motivo_suspensao_exibicao || 'Não informado'}`);
  } else {
    $('#vr_badge_status').html('<span class="badge badge-success">Ativo</span>');
    $('#vr_alerta_suspensao').hide();
  }

  // --- 2. Andamento do Tratamento ---
  const and = d.andamento || {};
  $('#vr_and_adm').text(and.administradas || 0);
  $('#vr_and_pend').text(and.pendentes || 0);
  $('#vr_and_atrasadas').text(and.atrasadas || 0);
  $('#vr_and_total').text(and.total_doses || 0);

  // Volume e Próxima Dose (só mostra se existirem)
  // Container dinâmico de quantidade (Grade, Meta ou Livre)
  if (and.modo_quantidade) {
    $('#vr_container_quantidade').html(LinhaQuantidadeVisualizar(d)).show();
  } else {
    $('#vr_container_quantidade').hide();
  }



  if (and.proxima_dose) {
    $('#vr_box_proxima').show();
    $('#vr_proxima_dose').text(formatarDataHora(and.proxima_dose));
  } else {
    $('#vr_box_proxima').hide();
  }

  // --- 3. Regras da Prescrição ---
  $('#vr_dose').text(formatarQtd(d.qtd_receita_item) + ' ' + (d.und_medida || ''));
  $('#vr_data_inicio').text(d.data_inicio_tratamento_receita_item ? formatarData(d.data_inicio_tratamento_receita_item) : '-');
  $('#vr_data_fim').text(d.data_fim_tratamento_receita_item ? formatarData(d.data_fim_tratamento_receita_item) : '-');

  // Esconde todos os campos condicionais primeiro
  $('.vr_campo_grade, .vr_campo_sos, .vr_campo_ataque, .vr_campo_volume, #vr_box_irregulares').hide();

  const tipo = d.tipo_aprazamento_id_receita_item;

  // HORÁRIO FIXO (110) e ATAQUE/MANUTENÇÃO (111)
  if (tipo === 110 || tipo === 111) {
    $('.vr_campo_grade').show();
    if (d.primeira_hora_receita_item) $('#vr_primeira_hora').text(d.primeira_hora_receita_item.substring(0, 5));

    if (d.intervalo_minuto_receita_item > 0) {
      const h = d.intervalo_minuto_receita_item / 60;
      $('#vr_intervalo').text(h >= 1 ? `${h} horas` : `${d.intervalo_minuto_receita_item} min`);
    }

    if (tipo === 111 && d.dose_ataque) {
      $('.vr_campo_ataque').show();
      $('#vr_dose_ataque').text(formatarQtd(d.dose_ataque) + ' ' + (d.und_medida || ''));
    }
  }

  // SOS (112) e ACM (113)
  if (tipo === 112 || tipo === 113) {
    $('.vr_campo_sos').show();

    if (d.intervalo_minimo_minuto_receita_item) {
      $('#vr_intervalo_min').text(d.intervalo_minimo_minuto_receita_item + ' minutos');
    }
    if (d.qtd_maxima_dia_receita_item) {
      $('#vr_max_dia').text(d.qtd_maxima_dia_receita_item + ' doses');
    }
    $('#vr_criterio').text(d.criterio_uso_receita_item || '-');
  }

  // VOLUME EM PERÍODO (115)
  if (tipo === 115) {
    $('.vr_campo_volume').show();
    $('.vr_campo_grade').show(); // Mostra primeira hora para volume também
    $('#vr_primeira_hora').text(d.primeira_hora_receita_item ? d.primeira_hora_receita_item.substring(0, 5) : '-');

    if (d.duracao_minuto_receita_item > 0) {
      const h = d.duracao_minuto_receita_item / 60;
      $('#vr_duracao').text(h >= 1 ? `${h} horas` : `${d.duracao_minuto_receita_item} min`);
    }
  }

  // HORÁRIO IRREGULAR (186)
  if (tipo === 186) {
    if (d.horarios_irregulares && d.horarios_irregulares.length > 0) {
      let htmlHorarios = '';
      d.horarios_irregulares.forEach(h => {
        htmlHorarios += `<span class="badge badge-light border mr-1 mb-1" style="font-size:0.9rem;">${h}</span>`;
      });
      $('#vr_lista_irregulares').html(htmlHorarios);
      $('#vr_box_irregulares').show();
    }
  }

  // --- 4. Auditoria ---
  $('#vr_user_cad').text(d.usuario_cadastro || '-');
  $('#vr_user_alt').text(d.usuario_ultima_alteracao || '-');

  // Abre a modal
  $('#visualizar_receita_item').modal('show');
}




function ModalVisualizarAprazamento(d) {
  // 1. Limpa os campos e esconde os cards que podem não ser usados
  $('#vis_data_calc, #vis_data_real, #vis_dose_real, #vis_usuario_adm, #vis_justificativa, #vis_obs').text('—');
  $('#vis_card_justificativa, #vis_card_obs, #vis_card_estorno, #vis_card_lotes').hide();
  $('#vis_badge_status').removeClass().addClass('badge badge-secondary').text('—');
  $('#vis_lista_lotes').empty();

  // 2. Datas e Status Básico
  if (d.data_administracao_calc_aprazamento) {
    $('#vis_data_calc').text(formatarDataHora(d.data_administracao_calc_aprazamento));
  }

  const cardStatus = $('#vis_card_status');
  const badge = $('#vis_badge_status');

  if (d.data_estorno_aprazamento) {
    cardStatus.removeClass('card-primary card-success card-warning card-info').addClass('card-danger');
    badge.addClass('badge-danger').text('Estornado');
  } else if (d.data_recusa_real_aprazamento || d.motivo_nao_administracao) {
    cardStatus.removeClass('card-primary card-success card-danger card-info').addClass('card-warning');
    badge.addClass('badge-warning').text('Não Administrado');
  } else if (d.data_administracao_real_aprazamento) {
    cardStatus.removeClass('card-primary card-warning card-danger card-info').addClass('card-success');
    badge.addClass('badge-success').text('Administrado');
  } else {
    cardStatus.removeClass('card-success card-warning card-danger card-info').addClass('card-info');
    badge.addClass('badge-info').text('Pendente');
  }

  // 3. Dados da Administração
  if (d.data_administracao_real_aprazamento) {
    $('#vis_data_real').text(formatarDataHora(d.data_administracao_real_aprazamento));
    $('#vis_dose_real').text(formatarQtd(d.dose_real_administrada_aprazamento));
  } else {
    $('#vis_data_real').text('Não administrado');
    $('#vis_dose_real').text('-');
  }
  $('#vis_usuario_adm').text(d.usuario_administracao || '-');

  // 4. Justificativa
  if (d.justificativa_fora_horario) {
    $('#vis_justificativa').text(d.justificativa_fora_horario);
    $('#vis_card_justificativa').show();
  }

  // 5. Observação
  if (d.obs_geral_aprazamento) {
    $('#vis_obs').text(d.obs_geral_aprazamento);
    $('#vis_card_obs').show();
  }

  // 6. Estorno / Não Administração
  if (d.data_estorno_aprazamento || d.motivo_nao_administracao) {
    $('#vis_card_estorno').show();

    if (d.data_estorno_aprazamento) {
      $('#vis_status_especial').text(`Estornado em ${formatarDataHora(d.data_estorno_aprazamento)}`);
      $('#vis_usuario_estorno').text(d.usuario_estorno || '—').parent().show();
      $('#vis_motivo').text(d.motivo_estorno || 'Não informado').parent().show();
    } else if (d.motivo_nao_administracao) {
      $('#vis_status_especial').text('Não Administrado / Recusado');
      $('#vis_usuario_estorno').parent().hide();
      $('#vis_motivo').text(d.motivo_nao_administracao).parent().show();
    }
  }

  // 7. Lotes
  if (d.lotes && d.lotes.length > 0) {
    let htmlLotes = '';
    d.lotes.forEach(l => {
      const venc = formatarData(l.vencimento);
      htmlLotes += `
                <div class="d-flex justify-content-between border-bottom py-1">
                    <div><i class="fas fa-barcode text-muted mr-2"></i><strong>${l.lote}</strong></div>
                    <div class="text-muted small">Vence: ${venc}</div>
                    <div class="text-primary font-weight-bold">${formatarQtd(l.qtd_consumida)} un.</div>
                </div>
            `;
    });
    $('#vis_lista_lotes').html(htmlLotes);
    $('#vis_card_lotes').show();
  }

  // 8. Abre a Modal de Aprazamento
  $('#modal_visualizar_aprazamento').modal('show');
}



//-----modal excluir receita item
function ModalExcluirReceitaItem(btn) {
  const d = $(btn).data();

  $('#excluir_id_receita_item').val(d.item);
  $('#excluir_paciente').text(d.paciente);
  $('#excluir_medicamento').text(d.nomeMedicamento);
  $('#excluir_composicao').text(d.composicao || 'Sem composição cadastrada.');
  $('#excluir_data_acao').text(ObterDataHoraAtual());

  $('#excluir_receita_item').modal('show');


}

//-----modal alterar/editar

//---healpers

const MinParaHoras = m => {
  const v = parseFloat(m);
  return Number.isFinite(v) && v > 0 ? String(parseFloat((v / 60).toFixed(2))) : '';
};
const HorasParaMin = h => Math.round(parseFloat(h) * 60);

//---fim healper

function ModalEditarReceitaItem(btn) {
  const a = n => $(btn).attr('data-' + n) || '';
  const tipo = parseInt(a('tipo'), 10);
  if (!Number.isFinite(tipo)) {
    Mensagem('Tipo de aprazamento inválido para este item.', COR_MSG_ERRO);
    return;
  }

  const livre = [TIPO_APRAZ_SOS, TIPO_APRAZ_ACM, TIPO_APRAZ_VOLUME_EM_PERIODO].includes(tipo);
  const ehIrregular = tipo === TIPO_APRAZ_HORARIO_IRREGULAR;

  // minutos (banco) -> "hh:mm" (tela). Ex.: 18 -> "00:18" | 720 -> "12:00"
  const minParaHHMM = m => {
    const v = Math.round(parseFloat(m));
    if (!Number.isFinite(v) || v <= 0) return '';
    return String(Math.floor(v / 60)).padStart(2, '0') + ':' + String(v % 60).padStart(2, '0');
  };

  // "hh:mm" (tela) -> minutos. Aceita "8" como 08:00. Inválido -> NaN
  const hhmmParaMin = s => {
    const t = String(s || '').trim();
    const r = t.match(/^(\d{1,3}):([0-5]\d)$/);
    if (r) return parseInt(r[1], 10) * 60 + parseInt(r[2], 10);
    if (/^\d{1,2}$/.test(t)) return parseInt(t, 10) * 60;
    return NaN;
  };

  // resumo
  $('#alterar_resumo_paciente').text(a('paciente'));
  $('#alterar_resumo_medicamento').text(a('nome-medicamento'));
  $('#alterar_resumo_composicao').text(a('composicao'));
  $('#alterar_resumo_tipo').text(a('tipo-descricao'));

  // valores
  $('#alterar_id_receita_item').val(a('item'));
  $('#alterar_tipo_aprazamento_id_aprazamento').val(tipo);
  $('#alterar_qtd_receita_item').val(a('dose'));
  $('#alterar_dose_ataque_aprazamento').val(a('dose-ataque'));
  $('#alterar_data_inicio_tratamento_receita_item').val(a('data-inicio').substring(0, 10));
  $('#alterar_data_fim_tratamento_receita_item').val(a('data-fim').substring(0, 10));
  $('#alterar_primeira_hora_receita_item').val(a('primeira-hora').substring(0, 5));
  $('#alterar_qtd_maxima_dia_receita_item').val(a('max-dia'));
  $('#alterar_criterio_uso_receita_item').val(a('criterio'));

  // intervalo, intervalo mínimo e duração: minutos do banco -> hh:mm na tela
  $('#alterar_intervalo_minuto_receita_item').val(minParaHHMM(a('intervalo')));
  $('#alterar_intervalo_minimo_minuto_receita_item').val(minParaHHMM(a('intervalo-min')));
  $('#alterar_duracao_minuto_receita_item').val(minParaHHMM(a('duracao')));

  // máscara hh:mm: digita só números ("830" -> "8:30"); ao sair do campo vira "08:30"
  $('#alterar_receita_item .campo-hhmm')
    .removeClass('is-invalid')
    .off('input.hhmm blur.hhmm')
    .on('input.hhmm', function () {
      const d = $(this).val().replace(/\D/g, '').slice(0, 4);
      $(this).val(d.length > 2 ? d.slice(0, -2) + ':' + d.slice(-2) : d);
    })
    .on('blur.hhmm', function () {
      const txt = $(this).val().trim();
      const m = hhmmParaMin(txt);
      if (txt === '') { $(this).removeClass('is-invalid'); return; }
      if (Number.isFinite(m)) {
        $(this).val(minParaHHMM(m)).removeClass('is-invalid');
      } else {
        $(this).addClass('is-invalid');
      }
    });

  // horários irregulares
  LimparHorariosIrregularesAlterar();
  if (ehIrregular) {
    const horarios = a('horarios-irregulares').split(',').map(s => s.trim()).filter(Boolean);
    if (horarios.length === 0) {
      AdicionarHorarioIrregularAlterar('');
    } else {
      horarios.forEach(h => AdicionarHorarioIrregularAlterar(h));
    }
  }

  // visibilidade por tipo
  const visiveis = CamposVisiveisAlterar(tipo);

  $('#alterar_receita_item .campo-alterar').each(function () {
    const visivel = visiveis.includes($(this).data('campo'));
    $(this).toggle(visivel);
    $(this).find('input').prop('disabled', !visivel);   // ocultos não vão no envio
  });

  // cards sem nenhum campo visível somem
  $('#alterar_receita_item .card').each(function () {
    const $card = $(this);
    if ($card.hasClass('campo-alterar')) return;   // bloco irregular já foi tratado acima

    const $campos = $card.find('.campo-alterar');
    if ($campos.length === 0) { $card.show(); return; }

    let temCampoVisivel = false;
    $campos.each(function () {
      if (visiveis.includes($(this).data('campo'))) { temCampoVisivel = true; return false; }
    });
    $card.toggle(temCampoVisivel);
  });

  // rótulos que mudam por tipo
  $('#alterar_label_dose').text(
    (tipo === TIPO_APRAZ_VOLUME_EM_PERIODO ? 'Volume total' : 'Dose') + (a('und') ? ' (' + a('und') + ')' : '')
  );
  $('#alterar_label_primeira_hora').text(tipo === TIPO_APRAZ_DOSE_UNICA ? 'Horário' : 'Primeiro horário');

  // vazão de referência (volume em período): volume total / horas da duração
  const atualizarVazao = () => {
    const vol = parseFloat($('#alterar_qtd_receita_item').val());
    const min = hhmmParaMin($('#alterar_duracao_minuto_receita_item').val());
    $('#alterar_vazao_referencia').val(
      vol > 0 && min > 0 ? formatarQtd(vol / (min / 60)) + ' ' + a('und') + '/h' : ''
    );
  };
  $('#alterar_qtd_receita_item, #alterar_duracao_minuto_receita_item')
    .off('input.vazao blur.vazao').on('input.vazao blur.vazao', atualizarVazao);
  atualizarVazao();

  // aviso
  const $aviso = $('#alterar_aviso');
  if (!livre) {
    $aviso.html('<i class="fas fa-sync-alt mr-1"></i>Ao salvar, as doses do plano serão geradas novamente com os novos dados.').show();
  } else {
    $aviso.hide();
  }

  $('#alterar_erro').hide();
  $('#alterar_btn_salvar').prop('disabled', false);
  $('#alterar_receita_item').modal('show');
}

// -------------- MODAIS CONTA BANCÁRIA

function ModalAlterarContaBancaria(id, nome_conta, tipo_conta_id, tipo_conta_nome, status_id, status_nome, saldo_conta) {

  document.getElementById("id_alterar_conta_bancaria").value = id;
  document.getElementById("alterar_nome_conta").value = nome_conta;
  document.getElementById("alterar_saldo_inicial_conta").value = formatarMoedaDaBase(saldo_conta);
  document.getElementById("nome_conta_bancaria_titulo").innerText = nome_conta;

  CarregarAlterarTipoContaBancaria(tipo_conta_id);
  CarregarAlterarStatusContaBancaria(status_id);
}


function ModalExcluirContaBancaria(id_conta, nome_conta) {

  // Preenche os inputs do modal usando os IDs que você definiu no HTML
  document.getElementById("id_excluir_conta_bancaria").value = id_conta;
  document.getElementById("nome_excluir_conta_bancaria").innerText = `${nome_conta}`;

  $("#excluir_conta_bancaria").modal("show")
}

// ----------------- CENTRO CUSTOS

function ModalAlterarCentroCustos(id, nome_centro_custos, pessoa_id_centro_custos, tipo_id_centro_custos, status_id_centro_custos) {

  LimparNotificacoes('form_alt_centro_custo');

  document.getElementById("id_alterar_centro_custos").value = id;
  document.getElementById("alterar_nome_centro_custos").value = nome_centro_custos;

  CarregarAlterarPessoaCentroCustos(pessoa_id_centro_custos);
  CarregarAlterarTipoCentroCustos(tipo_id_centro_custos);
  CarregarAlterarStatusCentroCustos(status_id_centro_custos);
}


function ModalExcluirCentroCustos(id_centro_custos, nome_centro_custos) {

  // Preenche os inputs do modal usando os IDs que você definiu no HTML
  document.getElementById("id_excluir_centro_custos").value = id_centro_custos;
  document.getElementById("nome_excluir_centro_custos").innerText = `${nome_centro_custos}`;

  $("#excluir_centro_custos").modal("show")
}


// ------------ CATEGORIA_DESPESA

async function ModalAlterarCategoriaDespesa(id_categoria_despesa, nome_categoria_despesa, descricao_categoria_despesa, superior_categoria_despesa, cor_categoria_despesa, tipo_categoria_despesa, status_categoria_despesa, centro_custos) {

  LimparNotificacoes('formAltCatDesp');

  document.getElementById("id_alterar_categoria_despesa").value = id_categoria_despesa;
  document.getElementById("alterar_nome_categoria_despesa").value = nome_categoria_despesa;
  document.getElementById("alterar_descricao_categoria_despesa").value = descricao_categoria_despesa;

  // Carrega os dados nos selects (remover as chamadas de gerenciarExibicaoCampos de dentro dessas funções!)
  await CarregarAlterarSuperiorCategoriaDespesa(superior_categoria_despesa);
  CarregarAlterarTipoCategoriaDespesa(tipo_categoria_despesa);
  CarregarAlterarStatusCategoriaDespesa(status_categoria_despesa);
  CarregarAlterarCorCategoriaDespesa(cor_categoria_despesa);
  CarregarAlterarCentroCustosCategoriaDespesa(centro_custos);

  // O SEGREDO: Em vez de recriar a função ou fazer IFs manuais, 
  // nós apenas simulamos que o usuário mudou o select. O ouvinte que criamos uma única vez vai ler o valor e ajustar a tela perfeitamente.
  $('#alterar_categoria_despesa_id_categoria_despesa').trigger('change');

  // 1. Executa imediatamente para definir o texto inicial da label ao abrir a modal
  gerenciarLabel('alterar_categoria_despesa_id_categoria_despesa', 'label_nome_categoria');

  // 2. COMPORTAMENTO DA MODAL DE ALTERAÇÃO (Tudo com os IDs da modal)
  gerenciarExibicaoCampos('alterar_categoria_despesa_id_categoria_despesa', 'AltDivCorCategoriaDespesa', false);
  gerenciarExibicaoCampos('alterar_categoria_despesa_id_categoria_despesa', 'div_alt_subcategoria', true);

}

function ModalExcluirCategoriaDespesa(id_categoria_despesa, nome_categoria_despesa) {

  // Preenche os inputs do modal usando os IDs que você definiu no HTML
  document.getElementById("id_excluir_categoria_despesa").value = id_categoria_despesa;
  document.getElementById("excluir_nome_categoria_despesa").innerText = `${nome_categoria_despesa}`;

  VerificarExcluirNomeCategoriaDespesa();

  $("#excluir_categoria_despesa").modal("show")
}


// ------------ CATEGORIA_RECEITA

async function ModalAlterarCategoriaReceita(id_categoria_receita, nome_categoria_receita, descricao_categoria_receita, superior_categoria_receita, cor_categoria_receita, tipo_categoria_receita, status_categoria_receita) {

  LimparNotificacoes('formAltCatDesp');

  document.getElementById("id_alterar_categoria_receita").value = id_categoria_receita;
  document.getElementById("alterar_nome_categoria_receita").value = nome_categoria_receita;
  document.getElementById("alterar_descricao_categoria_receita").value = descricao_categoria_receita;

  // Carrega os dados nos selects (remover as chamadas de gerenciarExibicaoCampos de dentro dessas funções!)
  await CarregarAlterarSuperiorCategoriaReceita(superior_categoria_receita);
  await CarregarAlterarTipoCategoriaReceita(tipo_categoria_receita);
  await CarregarAlterarStatusCategoriaReceita(status_categoria_receita);
  await CarregarAlterarCorCategoriaReceita(cor_categoria_receita);

  // O SEGREDO: Em vez de recriar a função ou fazer IFs manuais, 
  // nós apenas simulamos que o usuário mudou o select. O ouvinte que criamos uma única vez vai ler o valor e ajustar a tela perfeitamente.
  $('#alterar_categoria_receita_id_categoria_receita').trigger('change');

  // 1. Executa imediatamente para definir o texto inicial da label ao abrir a modal
  gerenciarLabel('alterar_categoria_receita_id_categoria_receita', 'label_nome_categoria');

  // 2. COMPORTAMENTO DA MODAL DE ALTERAÇÃO (Tudo com os IDs da modal)
  gerenciarExibicaoCampos('alterar_categoria_receita_id_categoria_receita', 'AltDivCorCategoriaReceita', false);
  gerenciarExibicaoCampos('alterar_categoria_receita_id_categoria_receita', 'div_alt_subcategoria', true);

}

function ModalExcluirCategoriaReceita(id_categoria_receita, nome_categoria_receita) {

  // Preenche os inputs do modal usando os IDs que você definiu no HTML
  document.getElementById("id_excluir_categoria_receita").value = id_categoria_receita;
  document.getElementById("excluir_nome_categoria_receita").innerText = `${nome_categoria_receita}`;

  VerificarExcluirNomeCategoriaReceita();

  $("#excluir_categoria_receita").modal("show")
}


// ------------ MOVIMENTACAO_FINANCEIRA
// ----- modal baixa financeira
function ModalBaixarMovFinanceira(id, forma_pagamento, descricao, valor, tipo, vencimento, status, paciente, pessoa) {

  LimparNotificacoes('formBaixaMovFin');

  // ID no input hidden
  document.getElementById("id_baixa_mov_financeira").value = id;

  CarregarFormaPgMovFin(forma_pagamento);

  // Preenchendo os spans com innerText (com fallback para "-" se vier vazio)
  document.getElementById("baixa_descricao_mov_financeira").innerText = descricao || "-";
  document.getElementById("baixa_valor_mov_financeira").innerText = formatarMoedaDaBase(valor);
  document.getElementById("baixa_tipo_mov_financeira").innerText = tipo || "-";

  // Aplicando a sua função formatarData no vencimento
  document.getElementById("baixa_vencimento_mov_financeira").innerText = formatarData(vencimento);

  document.getElementById("baixa_status_mov_financeira").innerText = status || "-";

  // Pacientes e Pessoas
  document.getElementById("baixa_paciente_mov_financeira").innerText = (!paciente || paciente === 'null') ? "-" : paciente;
  document.getElementById("baixa_pessoa_mov_financeira").innerText = (!pessoa || pessoa === 'null') ? "-" : pessoa;

  // Pega a data de hoje na função (dd-mm-aaaa)
  const hoje = DataAtual();

  // Exibe na tela em formato "DD/MM/AAAA" (span correto da modal de baixa)
  document.getElementById("data_pagamento_exibicao").innerText = hoje.replaceAll('-', '/');

  // Passa no value o valor "dd-mm-aaaa" (input hidden correto)
  document.getElementById("data_pagamento_mov_financeira").value = hoje;

  // Abre a modal
  $("#baixa_mov_financeira").modal("show");
}

///------modal cancelamento mov financeira
function ModalCancelarMovFinanceira(id, descricao, valor, tipo, vencimento, status, paciente, pessoa) {

  LimparNotificacoes('formcancelamentoMovFin');

  // ID no input hidden
  document.getElementById("id_cancelamento_mov_financeira").value = id;

  // Limpa o campo do motivo
  document.getElementById("motivo_cancelamento_mov_financeira").value = "";

  // Dados somente leitura
  document.getElementById("cancelamento_descricao_mov_financeira").innerText = descricao || "-";
  document.getElementById("cancelamento_valor_mov_financeira").innerText = formatarMoedaDaBase(valor);
  document.getElementById("cancelamento_tipo_mov_financeira").innerText = tipo || "-";
  document.getElementById("cancelamento_vencimento_mov_financeira").innerText = formatarData(vencimento);
  document.getElementById("cancelamento_status_mov_financeira").innerText = status || "-";

  document.getElementById("cancelamento_paciente_mov_financeira").innerText = (!paciente || paciente === 'null') ? "-" : paciente;
  document.getElementById("cancelamento_pessoa_mov_financeira").innerText = (!pessoa || pessoa === 'null') ? "-" : pessoa;

  // Pega a data na sua função (dd-mm-aaaa)
  const hoje = DataAtual();

  // Exibe na tela em formato "DD/MM/AAAA"
  document.getElementById("data_cancelamento_exibicao").innerText = hoje.replaceAll('-', '/');

  // Passa no value o valor "dd-mm-aaaa"
  document.getElementById("data_cancelamento_mov_financeira").value = hoje;

  // Abre a modal
  $("#cancelar_mov_financeira").modal("show");
}

///-------modal restaurar movimentação

function ModalRestaurarMovFinanceira(id, descricao, valor, tipo, motivo_cancelamento, data_cancelamento, paciente, pessoa) {

  LimparNotificacoes('formRestaurarMovFin');

  // ID no input hidden
  document.getElementById("id_restaurar_mov_financeira").value = id;

  // Preenchendo os spans com innerText (com fallback para "-" se vier vazio)
  document.getElementById("restaurar_descricao_mov_financeira").innerText = descricao || "-";
  document.getElementById("restaurar_valor_mov_financeira").innerText = formatarMoedaDaBase(valor);


  document.getElementById("restaurar_paciente_mov_financeira").innerText = (!paciente || paciente === 'null') ? "-" : paciente;
  document.getElementById("restaurar_pessoa_mov_financeira").innerText = (!pessoa || pessoa === 'null') ? "-" : pessoa;


  document.getElementById("restaurar_tipo_mov_financeira").innerText = tipo || "-";
  document.getElementById("restaurar_motivo_cancelamento_mov_financeira").innerText = motivo_cancelamento || "-";
  document.getElementById("restaurar_data_cancelamento_mov_financeira").innerText = formatarData(data_cancelamento);

  // Abre a modal
  $("#restaurar_mov_financeira").modal("show");
}




///-------modal alterar movimentação

function ModalAlterarMovFinanceira(id, conta_id, data_vencimento, valor, tipo_id, categoria_receita_id, categoria_despesa_id, paciente_id, paciente_nome, pessoa_id, descricao, id_cobranca_paciente, tipo_texto, nome_categoria_receita, nome_centro_custos) {

  LimparNotificacoes('form_alterar_mov_financeira');

  console.log({ tipo_texto, nome_categoria_receita, nome_centro_custos });

  // Calculado ANTES de qualquer Carregar*, pois CarregarAlterarTipoMovFin depende disso
  const ehParcelaDePlano = id_cobranca_paciente && id_cobranca_paciente !== 'null' && id_cobranca_paciente !== 'undefined';

  // 1. Preenche os inputs ocultos
  document.getElementById("id_alterar_mov_financeira").value = id;
  document.getElementById("alterar_valor_mov_financeira").value = formatarMoedaDaBase(valor);

  const temPaciente = paciente_id && paciente_id !== 'null';
  document.getElementById("alterar_paciente_id_mov_financeira").value = temPaciente ? paciente_id : "";

  // 2. Resumo Visual
  document.getElementById("alterar_lbl_valor_span").innerText = "R$ " + formatarMoedaDaBase(valor);
  document.getElementById("alterar_lbl_paciente_nome").innerText = temPaciente ? paciente_nome : "-";

  // 3. Campos editáveis
  document.getElementById("alterar_data_vencimento_mov_financeira").value = formatarData(data_vencimento);
  document.getElementById("alterar_descricao_mov_financeira").value = descricao || "";

  // 4. Carregamentos dinâmicos
  CarregarAlterarContaBancariaMovFin(conta_id);
  MostrarElemento("alterar_row_tipo_editavel", !ehParcelaDePlano);
  MostrarElemento("alterar_info_plano_container", ehParcelaDePlano);

  if (ehParcelaDePlano) {

    const isAB = parseInt(tipo_id) === ACOLHIMENTO_BENEFICIENTE;
    document.getElementById("alterar_lbl_tipo_span").innerText = tipo_texto || "-";
    document.getElementById("alterar_lbl_categoria_titulo").innerText = isAB ? "Categoria da Despesa" : "Fonte da Receita";
    document.getElementById("alterar_lbl_categoria_span").innerText = isAB ? (nome_centro_custos || "-") : (nome_categoria_receita || "-");
    document.getElementById("alterar_tipo_id_mov_financeira").classList.remove("obg");

    // Mantém os valores reais nos selects ocultos, senão o submit perde o dado e quebra a FK
    document.getElementById("alterar_tipo_id_mov_financeira").innerHTML = `<option value="${tipo_id}" selected></option>`;
    document.getElementById("alterar_categoria_receita_id_mov_financeira").innerHTML = `<option value="${categoria_receita_id && categoria_receita_id !== 'null' ? categoria_receita_id : ''}" selected></option>`;
    document.getElementById("alterar_categoria_despesa_id_mov_financeira").innerHTML = `<option value="${categoria_despesa_id && categoria_despesa_id !== 'null' ? categoria_despesa_id : ''}" selected></option>`;

  } else {
    CarregarAlterarTipoMovFin(tipo_id, ehParcelaDePlano);
    MostrarElemento("alterar_div_fonte", Boolean(categoria_receita_id && categoria_receita_id !== 'null'));
    MostrarElemento("alterar_div_categoria", Boolean(categoria_despesa_id && categoria_despesa_id !== 'null'));
    if (categoria_receita_id) CarregarAlterarCategoriaReceitaMovFin(categoria_receita_id);
    if (categoria_despesa_id) CarregarAlterarCategoriaDespesaMovFin(categoria_despesa_id);
    document.getElementById("alterar_tipo_id_mov_financeira").classList.add("obg");
  }

  document.getElementById("alterar_descricao_mov_financeira").disabled = ehParcelaDePlano;


  // Carrega as opções e seleciona o ID caso exista
  CarregarAlterarPessoaMovFin(pessoa_id);

  $("#alterar_mov_financeira").modal("show");

}


///-------modal estorno movimento financeiro

function ModalEstornarMovFinanceira(id, descricao, valor, tipo, dataPagamento, status, paciente, pessoa) {

  LimparNotificacoes('formEstornoMovFin');

  // ID no input hidden
  document.getElementById("id_estorno_mov_financeira").value = id;

  // Limpa o campo do motivo
  document.getElementById("motivo_estorno_mov_financeira").value = "";

  // Dados somente leitura
  document.getElementById("estorno_descricao_mov_financeira").innerText = descricao || "-";
  document.getElementById("estorno_valor_mov_financeira").innerText = formatarMoedaDaBase(valor);
  document.getElementById("estorno_tipo_mov_financeira").innerText = tipo || "-";
  document.getElementById("estorno_data_pagamento_mov_financeira").innerText = formatarData(dataPagamento);
  document.getElementById("estorno_status_mov_financeira").innerText = status || "-";

  document.getElementById("estorno_paciente_mov_financeira").innerText = (!paciente || paciente === 'null') ? "-" : paciente;
  document.getElementById("estorno_pessoa_mov_financeira").innerText = (!pessoa || pessoa === 'null') ? "-" : pessoa;

  // Pega a data na sua função (dd-mm-aaaa)
  const hoje = DataAtual();

  // Exibe na tela em formato "DD/MM/AAAA"
  document.getElementById("data_estorno_exibicao").innerText = hoje.replaceAll('-', '/');

  // Passa no value o valor "dd-mm-aaaa" (input hidden agora existe de fato no HTML)
  document.getElementById("data_estorno_mov_financeira").value = hoje;

  // Abre a modal (ID batendo com o do HTML, sem o mismatch do cancelamento)
  $("#estornar_mov_financeira").modal("show");
}

//----- modal visualizar status movimentacao financeira

function ModalVisualizarMovFinanceira(
  id_mov_financeira,
  descricao_mov_financeira,
  valor_liquido_mov_financeira,
  tipo_movimentacao,
  nome_categoria,
  forma_pagamento,
  nome_conta,
  nome_centro_custos,
  data_emissao_mov_financeira,
  data_vencimento_mov_financeira,
  data_pagamento_mov_financeira,
  data_estorno_mov_financeira,
  data_cancelamento_mov_financeira,
  status_pagamento_descricao,
  nome_paciente,
  nome_pessoa,
  nome_usuario_lancamento,
  motivo_estorno_mov_financeira,
  motivo_cancelamento_mov_financeira,
  nome_usuario_baixa,
  nome_usuario_cancelamento,
  nome_usuario_estorno
) {

  console.log(nome_usuario_estorno)

  document.getElementById("visualizar_descricao_mov_financeira").innerText = descricao_mov_financeira || "-";
  document.getElementById("visualizar_valor_mov_financeira").innerText = formatarMoedaDaBase(valor_liquido_mov_financeira);
  document.getElementById("visualizar_tipo_movimentacao").innerText = tipo_movimentacao || "-";
  document.getElementById("visualizar_categoria_mov_financeira").innerText = nome_categoria || "-";

  document.getElementById("visualizar_forma_pagamento_mov_financeira").innerText = forma_pagamento || "-";
  document.getElementById("visualizar_conta_mov_financeira").innerText = nome_conta || "-";
  document.getElementById("visualizar_centro_custos_mov_financeira").innerText = nome_centro_custos || "-";

  document.getElementById("visualizar_data_emissao_mov_financeira").innerText = formatarData(data_emissao_mov_financeira) || "-";
  document.getElementById("visualizar_data_vencimento_mov_financeira").innerText = formatarData(data_vencimento_mov_financeira) || "-";
  document.getElementById("visualizar_data_pagamento_mov_financeira").innerText = formatarData(data_pagamento_mov_financeira) || "-";
  document.getElementById("visualizar_data_estorno_mov_financeira").innerText = formatarData(data_estorno_mov_financeira) || "-";

  document.getElementById("visualizar_status_mov_financeira").innerText = status_pagamento_descricao || "-";

  const linhaPaciente = document.getElementById("visualizar_linha_paciente");
  const linhaPessoa = document.getElementById("visualizar_linha_pessoa");

  if (nome_paciente) {
    document.getElementById("visualizar_paciente_mov_financeira").innerText = nome_paciente;
    linhaPaciente.style.display = "block";
  } else {
    linhaPaciente.style.display = "none";
  }

  if (nome_pessoa) {
    document.getElementById("visualizar_pessoa_mov_financeira").innerText = nome_pessoa;
    linhaPessoa.style.display = "block";
  } else {
    linhaPessoa.style.display = "none";
  }

  document.getElementById("visualizar_usuario_lancamento_mov_financeira").innerText = nome_usuario_lancamento || "-";

  const linhaUsuarioBaixa = document.getElementById("visualizar_linha_usuario_baixa");
  if (data_pagamento_mov_financeira && data_pagamento_mov_financeira !== "null") {
    document.getElementById("visualizar_usuario_baixa_mov_financeira").innerText = nome_usuario_baixa || "-";
    linhaUsuarioBaixa.style.display = "block";
  } else {
    linhaUsuarioBaixa.style.display = "none";
  }

  const linhaUsuarioCancelamento = document.getElementById("visualizar_linha_usuario_cancelamento");
  const blocoCancelamento = document.getElementById("visualizar_bloco_cancelamento");
  if (motivo_cancelamento_mov_financeira || (data_cancelamento_mov_financeira && data_cancelamento_mov_financeira !== "null")) {
    document.getElementById("visualizar_data_cancelamento_mov_financeira").innerText = formatarData(data_cancelamento_mov_financeira);
    document.getElementById("visualizar_motivo_cancelamento_mov_financeira").innerText = motivo_cancelamento_mov_financeira || "-";
    document.getElementById("visualizar_usuario_cancelamento_mov_financeira").innerText = nome_usuario_cancelamento || "-";
    blocoCancelamento.style.display = "flex";
    linhaUsuarioCancelamento.style.display = "block";
  } else {
    blocoCancelamento.style.display = "none";
    linhaUsuarioCancelamento.style.display = "none";
  }

  const linhaUsuarioEstorno = document.getElementById("visualizar_linha_usuario_estorno");
  const blocoEstorno = document.getElementById("visualizar_bloco_estorno");
  if (motivo_estorno_mov_financeira) {
    document.getElementById("visualizar_motivo_estorno_mov_financeira").innerText = motivo_estorno_mov_financeira;
    document.getElementById("visualizar_usuario_estorno_mov_financeira").innerText = nome_usuario_estorno || "-";
    blocoEstorno.style.display = "flex";
    linhaUsuarioEstorno.style.display = "block";
  } else {
    blocoEstorno.style.display = "none";
    linhaUsuarioEstorno.style.display = "none";
  }
}



// ------------ PLANO_FINANCEIRO

async function ModalRenegociarPlanoFinanceiro(idPlanoAntigo, idPaciente, nomePaciente, totalPago, saldoDevedor, qtdParcelasAbertas, conta_id, tipo_id, pessoa_id, desconto) {

  LimparNotificacoes('formRenegociarPlano');

  // 1. Preenche os campos ocultos do formulário
  document.getElementById("reneg_id_plano_antigo").value = idPlanoAntigo;
  document.getElementById("reneg_paciente_id_plano_financeiro").value = idPaciente;

  // 2. Preenche os rótulos informativos
  document.getElementById("reneg_lbl_paciente").innerText = nomePaciente;
  document.getElementById("reneg_lbl_total_pago").innerText = formatarMoedaDaBase(totalPago);
  document.getElementById("reneg_lbl_saldo_devedor").innerText = formatarMoedaDaBase(saldoDevedor);
  document.getElementById("reneg_descricao_plano_financeiro").innerText = 'Renegociação referente ao plano de ID: #' + idPlanoAntigo;

  // 3. Preenche os selects chamando as funções da controller/helper
  CarregarAlterarContaBancariaPlanoFinanceiro("formRenegociarPlano", conta_id);
  await CarregarAlterarTipoPlanoFinanceiro("formRenegociarPlano", tipo_id);
  CarregarAlterarPessoaPlanoFinanceiro("formRenegociarPlano", pessoa_id);

  // 4. Preenche os campos editáveis com os valores padrão sugeridos
  document.getElementById("reneg_valor_total_plano_financeiro").value = formatarMoedaDaBase(saldoDevedor);
  document.getElementById("renegociacao_valor_desconto_plano_financeiro").value = "0,00";
  document.getElementById("reneg_qtd_parcelas_plano_financeiro").value = qtdParcelasAbertas || 1;

  // Se existir função para recalcular o desconto / líquido ao abrir:
  if (typeof CalcularDescontoPorValor === 'function') {
    CalcularDescontoPorValor(document.getElementById("renegociacao_valor_desconto_plano_financeiro"));
  }

  // 5. Data atual como padrão
  const hoje = new Date().toISOString().split('T')[0];
  document.getElementById("reneg_data_inicio_plano_financeiro").value = hoje;

  // 6. Aplica regras visuais de acolhimento se existirem
  if (typeof verificarTipoAcolhimentoRenegociar === 'function') {
    verificarTipoAcolhimentoRenegociar(false);
  }

  // 7. Exibe a modal (usando o ID exato da modal no HTML)
  $('#renegociar_plano_financeiro').modal('show');
}


async function ModalAlterarPlanoFinanceiroCompleto(id, paciente, descricao, conta_id, tipo_id, data_inicio, qtd_parcelas, valor, desconto, pessoa_id) {
  // 1. Limpa notificações do formulário

  console.log(conta_id, tipo_id, pessoa_id)

  LimparNotificacoes('form_alterar_plano_financeiro');

  // 2. IDs e Textos do Cabeçalho
  document.getElementById("alterar_id_plano_financeiro").value = id;
  document.getElementById("alterar_id_plano_financeiro_label").innerText = id;
  document.getElementById("alt_plano_paciente_span").innerText = (paciente && paciente !== 'null') ? paciente : "-";
  document.getElementById("alterar_descricao_plano_financeiro").innerText = (descricao && descricao !== 'null') ? descricao : "-";

  // 3. Data de Início e Quantidade de Parcelas
  document.getElementById("alterar_data_inicio_plano_financeiro").value = formatarData(data_inicio);
  document.getElementById("alterar_qtd_parcela_plano_financeiro").value = qtd_parcelas;

  // 4. Preenchimento de Valores do Banco (Formatação de Moeda)
  document.getElementById("alterar_valor_plano_financeiro").value = formatarMoedaDaBase(valor);
  document.getElementById("alterar_desconto_plano_financeiro").value = formatarMoedaDaBase(desconto);

  CalcularDescontoPorValor(document.getElementById("alterar_desconto_plano_financeiro"));

  // 5. Selects Dinâmicos (Conta e Tipo de Movimento)
  CarregarAlterarContaBancariaPlanoFinanceiro("form_alterar_plano_financeiro", conta_id);
  await CarregarAlterarTipoPlanoFinanceiro("form_alterar_plano_financeiro", tipo_id);
  CarregarAlterarPessoaPlanoFinanceiro("form_alterar_plano_financeiro", pessoa_id);

  verificarTipoAcolhimentoAlterar(false)

  // 7. Abre a Modal
  $("#alterar_plano_financeiro").modal("show");
}


// --- FUNÇÃO MODAL RESTRITA ---
async function ModalAlterarPlanoFinanceiroRestrito(idPlano, paciente, descricao, contaId, pessoaId, dataInicio) {

  document.getElementById("alt_rest_plano_id").value = idPlano;
  document.getElementById("alt_rest_plano_id_label").innerText = idPlano;
  document.getElementById("alt_rest_plano_paciente_span").innerText = (paciente && paciente !== 'null') ? paciente : "-";
  document.getElementById("alt_rest_plano_descricao_span").innerText = (descricao && descricao !== 'null') ? descricao : "-";

  document.getElementById("alterar_data_inicio_plano_financeiro_restrito").value = formatarData(dataInicio);

  // Sanitiza os IDs garantindo string vazia caso venha "null" ou "undefined"
  const idContaTratado = (contaId && contaId !== 'null' && contaId !== 'undefined') ? contaId : "";
  const idPessoaTratado = (pessoaId && pessoaId !== 'null' && pessoaId !== 'undefined') ? pessoaId : "";

  // Carrega as listas e seleciona os valores
  await CarregarAlterarContaBancariaPlanoFinanceiro("form_alterar_plano_financeiro_restrito", idContaTratado);
  await CarregarAlterarPessoaPlanoFinanceiro("form_alterar_plano_financeiro_restrito", idPessoaTratado);
}


// Popula e abre a modal de cancelamento
function ModalCancelarPlanoFinanceiro(idPlano, idPaciente, nomePaciente, saldoDevedor, qtdAbertas) {

  document.getElementById("canc_id_plano_financeiro").value = idPlano;
  document.getElementById("canc_paciente_id_plano_financeiro").value = idPaciente;
  document.getElementById("canc_lbl_paciente").innerText = nomePaciente;
  document.getElementById("canc_lbl_saldo_devedor").innerText = formatarMoedaDaBase(saldoDevedor);
  document.getElementById("canc_lbl_qtd_parcelas").innerText = qtdAbertas;
  document.getElementById("canc_motivo_cancelamento").value = "";

  $('#modalCancelarPlano').modal('show');
}


function ModalRestaurarPlanoFinanceiro(idPlano, idPaciente, nomePaciente, descricao) {

  document.getElementById("rest_id_plano_financeiro").value = idPlano;
  document.getElementById("rest_paciente_id_plano_financeiro").value = idPaciente;
  document.getElementById("rest_lbl_paciente").innerText = nomePaciente;
  document.getElementById("rest_lbl_descricao").innerText = `#${idPlano} - ${descricao}`;
  document.getElementById("rest_observacao").value = "";

  $('#modalRestaurarPlano').modal('show');
}

function ModalVisualizarPlanoFinanceiro(idPlano, paciente, descricao, valorTotal, totalPago, saldoDevedor, status, dataInicio, qtdParcelas, qtdPagas, qtdAbertas, renegociadoPara, origemId) {
  // 1. Valores numéricos
  const vTotal = parseFloat(valorTotal || 0);
  const tPago = parseFloat(totalPago || 0);
  const sDevedor = parseFloat(saldoDevedor || 0);

  // 2. Preenche os KPIs
  document.getElementById("vis_plano_id").innerText = idPlano || "-";
  document.getElementById("vis_plano_valor_total").innerText = formatarMoedaDaBase(vTotal);
  document.getElementById("vis_plano_total_pago").innerText = formatarMoedaDaBase(tPago);
  document.getElementById("vis_plano_saldo_devedor").innerText = formatarMoedaDaBase(sDevedor);

  // 3. Preenche os Dados Cadastrais
  document.getElementById("vis_plano_paciente").innerText = (paciente && paciente !== 'null') ? paciente : "-";
  document.getElementById("vis_plano_descricao").innerText = (descricao && descricao !== 'null') ? descricao : "-";
  document.getElementById("vis_plano_data_inicio").innerText = formatarData(dataInicio);
  document.getElementById("vis_plano_resumo_parcelas").innerText = `${qtdParcelas || 0} parcela(s) (${qtdPagas || 0} paga(s), ${qtdAbertas || 0} em aberto)`;

  // 4. Badge de Status
  const badgeStatus = document.getElementById("vis_plano_status_badge");
  const statusUpper = (status || '').toUpperCase();

  if (renegociadoPara && renegociadoPara !== 'null' && renegociadoPara !== 'undefined') {
    badgeStatus.className = "badge badge-secondary px-2 py-1 mt-1";
    badgeStatus.innerText = "Renegociado";

  } else if (statusUpper === 'CANCELADO') {
    badgeStatus.className = "badge badge-danger px-2 py-1 mt-1";
    badgeStatus.innerText = "Cancelado";

  } else {
    badgeStatus.className = "badge badge-success px-2 py-1 mt-1";
    badgeStatus.innerText = status || "Ativo";
  }

  // 5. Histórico de Renegociação
  const alertaHistorico = document.getElementById("vis_plano_alerta_historico");
  const textoHistorico = document.getElementById("vis_plano_texto_historico");

  if (renegociadoPara && renegociadoPara !== 'null' && renegociadoPara !== 'undefined') {
    alertaHistorico.style.display = "block";
    textoHistorico.innerHTML = `Este plano foi <strong>renegociado</strong> e substituído pelo <strong>Plano #${renegociadoPara}</strong>.`;
  } else if (origemId && origemId !== 'null' && origemId !== 'undefined') {
    alertaHistorico.style.display = "block";
    textoHistorico.innerHTML = `Este plano é fruto da renegociação do <strong>Plano #${origemId}</strong>.`;
  } else {
    alertaHistorico.style.display = "none";
  }
}

// ------------ FECHAMENTO_FINANCEIRO


function ModalReabrirFechamentoPeriodo(id, mesId, anoId, periodoLabel) {

  document.getElementById("id_fechamento_financeiro").value = id;

  $('#reabrir_mes_fechamento_financeiro').val(mesId);
  $('#reabrir_ano_fechamento_financeiro').val(anoId);
  $('#periodo_reabertura_titulo').text(periodoLabel);

  $('#motivo_reabertura_fechamento_financeiro').val('');
  $('#senha_reabertura_fechamento_financeiro').val('');

  $('#reabrir_periodo_fechamento_financeiro').modal('show');
}


function AbrirModalConfirmacaoFechamento() {
  const mesId = PegarValor('mes_fechamento_financeiro');
  const anoId = PegarValor('ano_fechamento_financeiro');

  const mesLabel = $('#mes_fechamento_financeiro option:selected').text();
  const anoLabel = $('#ano_fechamento_financeiro option:selected').text();

  $('#fechar_mes_fechamento_financeiro').val(mesId);
  $('#fechar_ano_fechamento_financeiro').val(anoId);
  $('#periodo_fechamento_titulo').text(`${mesLabel}/${anoLabel}`);
  $('#senha_fechamento_financeiro').val('');

  $('#validar_senha_fechamento_financeiro').modal('show');
}

// ------------ ALOXARIFADO/INVENTARIO

function ModalAlterarInventario(id, nome_inventario, qtd, valor_referencia_inventario, und_medida_inventario, descricao) {

  LimparNotificacoes('formAltInventario');

  document.getElementById("id_alterar_item_geral").value = id;
  document.getElementById("alterar_nome_item_geral").value = nome_inventario;
  document.getElementById("alterar_qtd_item_geral").value = qtd;
  document.getElementById("alterar_valor_referencia_item_geral").value = formatarMoedaDaBase(valor_referencia_inventario);
  document.getElementById("alterar_descricao_item_geral").value = descricao;

  CarregarAlterarUndMedidaInventario(und_medida_inventario);
}


function ModalExcluirInventario(id, nome_inventario) {

  // Preenche os inputs do modal usando os IDs que você definiu no HTML
  document.getElementById("id_excluir_item_geral").value = id;
  document.getElementById("nome_excluir_item_geral").innerText = `${nome_inventario}`;

  $("#excluir_inventario").modal("show")
}


// ------------ PACIENTE

function ModalAlterarPaciente(id, nome_paciente, data_entrada, data_saida, status, pessoa_id_responsavel, obs) {
  LimparNotificacoes('formAltPaciente');

  // 1. Setar os IDs ocultos
  document.getElementById("id_alterar_paciente").value = id;

  // 2. Inserir o NOME na tag <p> e no título do Modal usando innerText (NÃO use .value)
  document.getElementById("nome_pessoa_visivel").innerText = nome_paciente;
  document.getElementById("nome_paciente_titulo").innerText = nome_paciente;

  // 3. Setar os demais campos normais (inputs e selects usam .value)
  document.getElementById("alterar_data_entrada_paciente").value = data_entrada.split(' ')[0];
  document.getElementById("alterar_data_saida_paciente").value = data_saida.split(' ')[0];

  DetalharAlterarStatusPaciente(status);
  DetalharAlterarPessoaResponsavelPaciente(pessoa_id_responsavel);

  // Tratativa caso a obs venha nula ou undefined
  document.getElementById("alterar_obs_paciente").value = obs;
}


function ModalExcluirPaciente(id, nome_paciente) {

  // Preenche os inputs do modal usando os IDs que você definiu no HTML
  document.getElementById("id_excluir_paciente").value = id;
  document.getElementById("nome_excluir_paciente").innerText = `${nome_paciente}`;

  $("#excluir_paciente").modal("show")
}


// -------------- USUÁRIO

function ModalAlterarUsuario(id, nome, email, cpf_cnpj, telefone, tipo_usuario, cep, rua, bairro, estado, cidade) {

  LimparNotificacoes('formAltUsuario');

  document.getElementById("id_alterar_usuario").value = id;
  document.getElementById("alterar_nome_usuario").value = nome;
  document.getElementById("alterar_email_usuario").value = email;

  // Chamando as suas novas funções reutilizáveis
  document.getElementById("alterar_cpf_cnpj_usuario").value = formatarCPF(cpf_cnpj);
  document.getElementById("alterar_telefone_usuario").value = formatarTelefone(telefone);

  CarregarAlterarTipoUsuario(tipo_usuario);

  document.getElementById("cep_modal").value = formatarCEP(cep);

  document.getElementById("rua_modal").value = rua;
  document.getElementById("bairro_modal").value = bairro;
  document.getElementById("estado_modal").value = estado;
  document.getElementById("cidade_modal").value = cidade;
}


//-------MODAIS PRONTUÁRIO / TRIAGEM / INTERNAÇÃO

function PreencherFiltroGrupoSubstancia(registros) {
  const $sel = $("#filtro_sub_grupo");
  if (!$sel.length) return;

  const valorAtual = $sel.val();
  const gruposVistos = {};

  $sel.empty().append('<option value="">Todos</option>');

  (registros || []).forEach(item => {
    const idGrupo = item.id_dominio_grupo;
    const nomeGrupo = item.nome_dominio_grupo;

    if (idGrupo && nomeGrupo && !gruposVistos[idGrupo]) {
      gruposVistos[idGrupo] = true;
      $sel.append($("<option>").val(String(idGrupo)).text(nomeGrupo));
    }
  });

  $sel.val(valorAtual);
}

function FiltrarTabelaSubstanciasTriagem() {
  const termo = NormalizarTexto((document.getElementById("filtro_sub_texto")?.value || "").trim());
  const grupoId = (document.getElementById("filtro_sub_grupo")?.value || "").trim();

  const filtrada = cacheSubstanciasTriagem.filter(item => {
    const bateGrupo = !grupoId || String(item.id_dominio_grupo ?? "") === grupoId;
    const nomeItem = item.valor_dominio_item || item.nome_dominio_item || "";
    const textoAlvo = NormalizarTexto(
      `${nomeItem} ${item.nome_dominio_grupo || ""} ${item.descricao_dominio_item || ""}`
    );
    const bateTexto = !termo || textoAlvo.includes(termo);
    return bateGrupo && bateTexto;
  });

  RenderizarTabelaSubstanciasTriagem(filtrada);
}

function RenderizarTabelaSubstanciasTriagem(lista) {
  const tbody = document.getElementById("tbody_modal_substancias");
  if (!tbody) return;

  if (!lista || lista.length === 0) {
    tbody.innerHTML = `
            <tr>
                <td colspan="3" class="text-center text-muted py-3" style="white-space: normal; word-break: break-word;">
                    Nenhuma substância encontrada.
                </td>
            </tr>
        `;
    return;
  }

  tbody.innerHTML = lista.map(item => {
    const idItem = item.id_dominio_item ?? "";
    const nomeItem = item.valor_dominio_item || item.nome_dominio_item || "";
    const descItem = item.descricao_dominio_item || "";
    const idGrupo = item.id_dominio_grupo ?? "";
    const nomeGrupo = item.nome_dominio_grupo || "—";

    return `
    <tr style="cursor: pointer;" onclick="SelecionarSubstanciaTriagem(this)"
        data-id="${EscapeHtml(String(idItem))}"
        data-nome="${EscapeHtml(nomeItem)}"
        data-grupo-id="${EscapeHtml(String(idGrupo))}"
        data-grupo-nome="${EscapeHtml(nomeGrupo)}">
        <td class="font-weight-bold">${EscapeHtml(nomeItem)}</td>
        <td><span class="badge badge-light border">${EscapeHtml(nomeGrupo)}</span></td>
        <td class="small text-muted" style="white-space: normal; word-break: normal;">${EscapeHtml(descItem || "—")}</td>
    </tr>
`;
  }).join("");
}

function SelecionarSubstanciaTriagem(tr) {
  if (!linhaSubstanciaAtiva) return;

  const idSub = tr.getAttribute("data-id") || "";
  const nomeSub = tr.getAttribute("data-nome") || "";

  const inputId = linhaSubstanciaAtiva.querySelector(".sub-id-valor");
  const inputNome = linhaSubstanciaAtiva.querySelector(".sub-nome-display");

  if (inputId) {
    inputId.value = idSub;
    inputId.classList.remove("is-invalid");
  }

  if (inputNome) {
    inputNome.value = nomeSub;
    inputNome.classList.remove("is-invalid");
  }

  $("#triagem_substancia").modal("hide");
}