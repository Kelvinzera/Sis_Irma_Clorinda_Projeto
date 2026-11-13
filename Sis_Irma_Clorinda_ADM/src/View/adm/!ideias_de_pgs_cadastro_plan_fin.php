<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestão de Planos Financeiros</title>

<!-- Fontes e CSS externos -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/css/select2.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">

<style>
  
</style>
</head>
<body>

<div class="pf-shell">

  <div class="pf-eyebrow">Módulo Financeiro / Gestão Simplificada</div>
  <div class="pf-title">Planos Financeiros e Movimentações</div>

  <!-- ===================== CARD: NOVO PLANO ===================== -->
  <div class="pf-card">
    <div class="pf-section-title">
      <span><i class="fa-solid fa-plus-circle me-1"></i> Cadastrar Novo Plano</span>
    </div>

    <form id="formNovoPlano" onsubmit="event.preventDefault(); CadastrarPlano();">
      <div class="row g-3">
        <div class="col-md-5">
          <label class="pf-label">Paciente *</label>
          <select id="paciente_id" class="form-select" style="width:100%" required></select>
        </div>
        <div class="col-md-4">
          <label class="pf-label">Descrição do Plano</label>
          <input type="text" id="descricao" class="form-control" placeholder="Ex: Tratamento Ortodôntico">
        </div>
        <div class="col-md-3">
          <label class="pf-label">Data de Início *</label>
          <input type="date" id="data_inicio" class="form-control" required>
        </div>

        <div class="col-md-4">
          <label class="pf-label">Valor Total *</label>
          <div class="input-group">
            <span class="input-group-text">R$</span>
            <input type="text" inputmode="decimal" id="valor_total" class="form-control" placeholder="0,00" required>
          </div>
        </div>
        <div class="col-md-4">
          <label class="pf-label">Qtd. de Parcelas (Movs) *</label>
          <input type="number" min="1" max="72" id="qtd_parcelas" class="form-control" placeholder="Ex: 6" required>
        </div>
        <div class="col-md-4 d-flex align-items-end">
          <button type="submit" class="btn btn-pf-primary w-100">
            <i class="fa-solid fa-floppy-disk me-1"></i> Salvar Plano
          </button>
        </div>
      </div>
    </form>
  </div>

  <!-- ===================== CARD: TABELA DE PLANOS (RESUMO + SUBITENS) ===================== -->
  <div class="pf-card">
    <div class="pf-section-title">
      <span><i class="fa-solid fa-list-check me-1"></i> Planos Cadastrados</span>
      <small class="text-muted fw-normal" style="font-size:12px">Clique no botão <i class="fa-solid fa-chevron-right mx-1"></i> para ver as parcelas</small>
    </div>

    <div class="pf-table-wrap">
      <table class="pf-table">
        <thead>
          <tr>
            <th style="width: 44px; text-align: center;">Ver</th>
            <th style="width: 80px;">Cód.</th>
            <th>Paciente</th>
            <th>Descrição</th>
            <th>Data Início</th>
            <th class="text-center">Parcelas</th>
            <th class="text-end">Valor Total</th>
            <th style="width: 100px;" class="text-center">Ações</th>
          </tr>
        </thead>
        <tbody id="tabelaPlanosBody">
          <!-- Linhas geradas via JS -->
        </tbody>
      </table>
    </div>
  </div>

</div>

<div class="pf-toast-region" id="toastRegion"></div>

<!-- JS Externos -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/js/select2.min.js"></script>

<script>
/* ============================================================
   ESTADO EM MEMÓRIA & MOCKS
   ============================================================ */
const MOCK_PACIENTES = [
  { id: 1, nome: "Maria Aparecida Souza" },
  { id: 2, nome: "João Pedro Lima" },
  { id: 3, nome: "Irmã Clorinda Ferreira" },
  { id: 4, nome: "Antônio Carlos Ribeiro" },
];

// Dados Iniciais de Exemplo com Planos e seus Subitens (Movs)
let listaPlanos = [
  {
    id: 101,
    paciente: "Maria Aparecida Souza",
    descricao: "Tratamento Ortodôntico Completo",
    dataInicio: "2026-05-10",
    qtdParcelas: 4,
    valorTotal: 1200.00,
    movs: [
      { num: 1, vencimento: "2026-05-10", valor: 300.00, status: "Pago" },
      { num: 2, vencimento: "2026-06-10", valor: 300.00, status: "Em Aberto" },
      { num: 3, vencimento: "2026-07-10", valor: 300.00, status: "Em Aberto" },
      { num: 4, vencimento: "2026-08-10", valor: 300.00, status: "Em Aberto" }
    ]
  },
  {
    id: 102,
    paciente: "João Pedro Lima",
    descricao: "Implante Dentário - Fase 1",
    dataInicio: "2026-06-01",
    qtdParcelas: 2,
    valorTotal: 2500.00,
    movs: [
      { num: 1, vencimento: "2026-06-01", valor: 1250.00, status: "Em Aberto" },
      { num: 2, vencimento: "2026-07-01", valor: 1250.00, status: "Em Aberto" }
    ]
  }
];

/* ============================================================
   FUNÇÕES UTILITÁRIAS
   ============================================================ */
function FormatarMoeda(val) {
  return val.toLocaleString("pt-BR", { style: "currency", currency: "BRL" });
}

function FormatarData(dataIso) {
  if (!dataIso) return "—";
  const [ano, mes, dia] = dataIso.split("-");
  return `${dia}/${mes}/${ano}`;
}

function ParseValorMoeda(str) {
  if (!str) return 0;
  const limpo = String(str).replace(/[^\d,.-]/g, "").replace(/\./g, "").replace(",", ".");
  return parseFloat(limpo) || 0;
}

function Mensagem(texto, tipo = "sucesso") {
  const cores = { sucesso: "success", erro: "danger", atencao: "warning" };
  const id = "toast" + Date.now();
  const html = `
    <div id="${id}" class="toast align-items-center text-bg-${cores[tipo] || "secondary"} border-0 mb-2" role="alert">
      <div class="d-flex">
        <div class="toast-body">${texto}</div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
      </div>
    </div>`;
  document.getElementById("toastRegion").insertAdjacentHTML("beforeend", html);
  const toastEl = document.getElementById(id);
  const toast = new bootstrap.Toast(toastEl, { delay: 3500 });
  toast.show();
}

/* ============================================================
   INICIALIZAÇÃO & RENDERIZAÇÃO
   ============================================================ */
$(function() {
  // Inicializa Select2
  const $select = $("#paciente_id");
  $select.append('<option value="">Selecione o paciente</option>');
  MOCK_PACIENTES.forEach(p => {
    $select.append(`<option value="${p.nome}">${p.nome}</option>`);
  });
  $select.select2({ placeholder: "Selecione o paciente" });

  // Renderiza tabela principal
  RenderizarTabelaPlanos();
});

// Renderiza a Tabela de Planos (Resumo em 1 linha) + Sub-linhas expansíveis
function RenderizarTabelaPlanos() {
  const tbody = document.getElementById("tabelaPlanosBody");
  tbody.innerHTML = "";

  if (listaPlanos.length === 0) {
    tbody.innerHTML = `<tr><td colspan="8" class="text-center text-muted py-4">Nenhum plano cadastrado.</td></tr>`;
    return;
  }

  listaPlanos.forEach(plano => {
    // 1. Linha Mestre (Resumo em 1 Linha)
    const trMaster = document.createElement("tr");
    trMaster.className = "pf-master-row";
    trMaster.innerHTML = `
      <td class="text-center">
        <button type="button" class="btn-pf-toggle" onclick="ToggleSubitens(${plano.id}, this)">
          <i class="fa-solid fa-chevron-right" style="font-size:11px"></i>
        </button>
      </td>
      <td class="pf-mono text-muted">#${plano.id}</td>
      <td><strong>${plano.paciente}</strong></td>
      <td>${plano.descricao || '<span class="text-muted">—</span>'}</td>
      <td>${FormatarData(plano.dataInicio)}</td>
      <td class="text-center"><span class="badge bg-light text-dark border">${plano.qtdParcelas}x</span></td>
      <td class="text-end pf-mono">${FormatarMoeda(plano.valorTotal)}</td>
      <td class="text-center">
        <!-- Espaço para Ações futuras por linha -->
        <button class="btn btn-sm btn-outline-secondary" title="Editar" onclick="alert('Ação Editar Plano #${plano.id}')">
          <i class="fa-solid fa-pen"></i>
        </button>
      </td>
    `;

    // 2. Linha de Detalhes (Sub-tabela com as movimentações)
    const trDetail = document.createElement("tr");
    trDetail.id = `detail-row-${plano.id}`;
    trDetail.className = "pf-detail-row d-none"; // oculta por padrão
    
    // Gerar HTML dos Subitens (movimentações do plano)
    let movsHtml = plano.movs.map(m => `
      <tr>
        <td class="pf-mono text-center">${String(m.num).padStart(2, '0')}</td>
        <td>${FormatarData(m.vencimento)}</td>
        <td class="pf-mono fw-semibold">${FormatarMoeda(m.valor)}</td>
        <td>
          <span class="pf-badge ${m.status === 'Pago' ? 'pf-badge-paid' : 'pf-badge-open'}">
            ${m.status}
          </span>
        </td>
      </tr>
    `).join("");

    trDetail.innerHTML = `
      <td colspan="8" class="p-0">
        <div class="pf-detail-container">
          <div class="pf-detail-title">
            <i class="fa-solid fa-list-ol"></i> Movimentações / Parcelas Geradas
          </div>
          <table class="pf-subtable">
            <thead>
              <tr>
                <th style="width: 60px;" class="text-center">Parc.</th>
                <th>Vencimento</th>
                <th>Valor da Parcela</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              ${movsHtml}
            </tbody>
          </table>
        </div>
      </td>
    `;

    tbody.appendChild(trMaster);
    tbody.appendChild(trDetail);
  });
}

// Alternar visibilidade das parcelas
function ToggleSubitens(planoId, btn) {
  const detailRow = document.getElementById(`detail-row-${planoId}`);
  const isHidden = detailRow.classList.contains("d-none");

  if (isHidden) {
    detailRow.classList.remove("d-none");
    btn.classList.add("is-active");
  } else {
    detailRow.classList.add("d-none");
    btn.classList.remove("is-active");
  }
}

/* ============================================================
   AÇÃO DE CADASTRO (GERAÇÃO AUTOMÁTICA DOS SUBITENS)
   ============================================================ */
function CadastrarPlano() {
  const paciente = $("#paciente_id").val();
  const descricao = document.getElementById("descricao").value;
  const dataInicio = document.getElementById("data_inicio").value;
  const valorTotal = ParseValorMoeda(document.getElementById("valor_total").value);
  const qtdParcelas = parseInt(document.getElementById("qtd_parcelas").value, 10);

  if (!paciente || !dataInicio || valorTotal <= 0 || !qtdParcelas) {
    Mensagem("Preencha todos os campos obrigatórios corretamente.", "erro");
    return;
  }

  // Gerar subitens (movimentações) automaticamente em memória
  const movs = [];
  const valorParcelaBase = Math.floor((valorTotal / qtdParcelas) * 100) / 100;

  for (let i = 0; i < qtdParcelas; i++) {
    const dt = new Date(dataInicio + "T00:00:00");
    dt.setMonth(dt.getMonth() + i);

    let valor = valorParcelaBase;
    // Ajuste de arredondamento na última parcela
    if (i === qtdParcelas - 1) {
      const somaAnteriores = valorParcelaBase * (qtdParcelas - 1);
      valor = Math.round((valorTotal - somaAnteriores) * 100) / 100;
    }

    movs.push({
      num: i + 1,
      vencimento: dt.toISOString().split("T")[0],
      valor: valor,
      status: "Em Aberto"
    });
  }

  // Novo Objeto do Plano
  const novoPlano = {
    id: Math.floor(100 + Math.random() * 900), // ID aleatório p/ simular
    paciente,
    descricao,
    dataInicio,
    qtdParcelas,
    valorTotal,
    movs
  };

  // Adiciona ao topo da lista
  listaPlanos.unshift(novoPlano);

  // Redesenha a tabela
  RenderizarTabelaPlanos();

  // Limpa Formulário
  document.getElementById("formNovoPlano").reset();
  $("#paciente_id").val("").trigger("change");

  Mensagem(`Plano #${novoPlano.id} cadastrado com ${qtdParcelas} movimentações geradas!`, "sucesso");
}
</script>

</body>
</html>