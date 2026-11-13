<?php
include_once(dirname(__DIR__, 3) . '/vendor/autoload.php');
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <?php
  include_once PATH . 'Template/_includes/_head.php';
  include_once PATH . 'Template/_includes/_scripts.php';
  ?>
  <style>
    .tr-detalhe {
      display: none;
      background-color: #f8f9fa;
    }

    .btn-expand {
      cursor: pointer;
      border: none;
      background: transparent;
      color: #007bff;
    }

    .form-group label {
      display: block !important;
      margin-bottom: 8px !important;
    }

    .input-group {
      margin-top: 2px;
    }

    #resumo_plano_container {
      background-color: #eef6fc;
      border: 1px solid #cfe4f2;
      border-radius: 4px;
      padding: 12px 16px;
      font-size: 0.95rem;
    }
  </style>
</head>

<body class="hold-transition sidebar-mini sidebar-collapse">
  <div class="wrapper">

    <?php
    include_once PATH . 'Template/_includes/_topo.php';
    include_once PATH . 'Template/_includes/_menu.php';
    ?>

    <div class="content-wrapper">

      <section class="content-header">
        <div class="container-fluid">
          <h1>Planos Financeiros e Movimentações</h1>
        </div>
      </section>

      <section class="content px-3">
        <div class="container-fluid">

          <!-- CARD FORMULÁRIO -->
          <div class="card card-default mb-4">
            <div class="card-header">
              <h3 class="card-title"><i class="fas fa-plus-circle mr-1"></i> Novo Plano Financeiro</h3>
            </div>
            <div class="card-body">
              <form id="formPlanoFinanceiro">

                <!-- LINHA 1: Paciente + Vincular Pessoa -->
                <div class="row condicional-container">

                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="paciente">Paciente *</label>
                      <select class="form-control" onchange="AtualizarResumoPlano()" name="paciente_id_plano_financeiro" id="paciente_id_plano_financeiro">
                        <option value="">Selecione...</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="switch_pessoa" onchange="toggleSlice('div_input_pessoa', this)">
                        <label class="custom-control-label" for="switch_pessoa">4° Vincular Pessoa/Fornecedor?</label>
                      </div>
                      <div id="div_input_pessoa" class="mt-2" style="display:none;">
                        <select class="form-control" name="pessoa_id_plano_financeiro" id="pessoa_id_plano_financeiro">
                          <option value="">Buscar Pessoa...</option>
                        </select>
                      </div>
                    </div>
                  </div>

                </div>

                <!-- LINHA 2: Conta Bancária + Tipo de Movimento + Data de Início + Qtd. Parcelas -->
                <div class="row condicional-container">

                  <div class="col-md-3">
                    <div class="form-group">
                      <label for="conta_id_plano_financeiro">Conta Bancária (C/C)</label>
                      <select class="form-control obg" name="conta_id_plano_financeiro" id="conta_id_plano_financeiro">
                      </select>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <label for="tipo_id_plano_financeiro">Tipo de Movimento</label>
                      <select class="form-control obg" name="tipo_id_plano_financeiro" id="tipo_id_plano_financeiro" onchange="aplicarRegraAcolhimentoSolidario('tipo_id_plano_financeiro', 'percentual_desconto'); verificarTipoAcolhimento();">
                      </select>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <label for="data_inicio">Data de Início *</label>
                      <input type="date" class="form-control" id="data_inicio_plano_financeiro">
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <label for="qtd_parcelas">Qtd. de Parcelas *</label>
                      <input type="number" class="form-control" id="qtd_parcelas_plano_financeiro" placeholder="Ex: 6" oninput="AtualizarResumoPlano()">
                    </div>
                  </div>

                </div>

                <!-- CONTAINER DO FORMULÁRIO DE DESCONTO -->
                <div class="row calculo-desconto-container condicional-container">

                  <!-- 1. Valor Bruto -->
                  <div class="col-md-3 mb-3">
                    <div class="form-group">
                      <label for="valor_plano_financeiro" class="form-label" id="label_valor_bruto">Valor Bruto (R$)</label>
                      <input type="text" oninput="mascaraDinheiro(this)" onblur="CalcularDescontoPorBruto(this); AtualizarResumoPlano()" min="0" class="form-control campo-bruto obg" placeholder="0,00" name="valor_plano_financeiro" id="valor_plano_financeiro">
                    </div>
                  </div>

                  <!-- 2. Desconto em R$ -->
                  <div class="col-md-3 mb-3" id="div_desconto_valor">
                    <div class="form-group">
                      <label for="valor_desconto_plano_financeiro" class="form-label">Desconto (R$)</label>
                      <input type="text" oninput="mascaraDinheiro(this)" onblur="CalcularDescontoPorValor(this); AtualizarResumoPlano()" min="0" class="form-control campo-desconto-valor" placeholder="0,00" name="valor_desconto_plano_financeiro" id="valor_desconto_plano_financeiro">
                    </div>
                  </div>

                  <!-- 3. Desconto em % -->
                  <div class="col-md-3 mb-3" id="div_desconto_perc">
                    <div class="form-group">
                      <label for="percentual_desconto" class="form-label">Desconto (%)</label>
                      <div class="input-group">
                        <input type="number" step="0.01" min="0" max="100" onblur="CalcularDescontoPorPercentual(this); AtualizarResumoPlano()" class="form-control campo-desconto-porcentagem" id="percentual_desconto" placeholder="0">
                        <div class="input-group-append">
                          <span class="input-group-text">%</span>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- 4. Valor Líquido -->
                  <div class="col-md-3 mb-3" id="div_valor_liquido">
                    <div class="form-group">
                      <label for="valor_liquido_plano_financeiro" class="form-label">Valor Líquido (R$)</label>
                      <input type="text" class="form-control campo-liquido bg-light" readonly placeholder="0,00" name="valor_liquido_plano_financeiro" id="valor_liquido_plano_financeiro">
                    </div>
                  </div>

                </div>

                <!-- LINHA DO RESUMO DINÂMICO -->
                <div class="row">
                  <div class="col-md-12 mb-3">
                    <div id="resumo_plano_container">
                      <i class="fas fa-info-circle mr-1"></i>
                      <span id="resumo_plano_texto">Preencha os campos acima para ver o resumo do plano.</span>
                    </div>
                  </div>
                </div>

                <!-- LINHA DO BOTÃO -->
                <div class="row">
                  <div class="col-md-12 text-right">
                    <button type="button" class="btn btn-primary" onclick="CadastrarPlanoFinanceiro('formPlanoFinanceiro')">
                      <i class="fas fa-save mr-1"></i> Salvar Plano
                    </button>
                  </div>
                </div>

              </form>
            </div>
          </div>

          <!-- CARD TABELA -->
          <div class="card card-default">
            <div class="card-header">
              <h3 class="card-title"><i class="fas fa-list mr-1"></i> Planos e Movimentações</h3>
            </div>
            <div class="card-body p-0">
              <div class="table-responsive">
                <table id="tableResultPlanoFinanceiro" class="table table-hover table-bordered mb-0">

                </table>
              </div>
            </div>
          </div>

        </div>
      </section>

    </div>
    <!-- /.content-wrapper -->

    <?php include_once 'modais/renegociar_plano_financeiro.php'; ?>
    <?php include_once 'modais/visualizar_plano_financeiro.php'; ?>
    <?php include_once 'modais/alterar_plano_financeiro.php'; ?>
    <?php include_once 'modais/alterar_plano_financeiro_restrito.php'; ?>
    <?php include_once 'modais/cancelar_plano_financeiro.php'; ?>
    <?php include_once 'modais/restaurar_plano_financeiro.php'; ?>

    <!--modais mov-->


    <?php include_once 'modais/baixa_mov_financeira.php'; ?>
    <?php include_once 'modais/cancelar_mov_financeira.php'; ?>
    <?php include_once 'modais/restaurar_mov_financeira.php'; ?>
    <?php include_once 'modais/alterar_mov_financeira.php'; ?>
    <?php include_once 'modais/estornar_mov_financeira.php'; ?>
    <?php include_once 'modais/visualizar_mov_financeira.php'; ?>


    <?php include_once PATH . 'Template/_includes/_footer.php'; ?>

  </div>
  <!-- ./wrapper -->

  <script src="../../resource/js/buscar_cep.js"></script>
  <script src="../../resource/js/mensagem.js"></script>
  <script src="../../template/mask/jquery.mask.min.js"></script>
  <script src="../../template/mask/mask.js"></script>

  <script src="../../Resource/ajax/financeiro_ajax.js"></script>

  <script>
    AtualizarResumoPlano()

    CarregarPlanoFinanceiro()

    CarregarContaBancariaPlanoFinanceiro()
    CarregarTipoPlanoFinanceiro()
    CarregarPacientePlanoFinanceiro()
    CarregarPessoaPlanoFinanceiro()
  </script>

</body>

</html>