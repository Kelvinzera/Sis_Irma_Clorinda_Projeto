<?php
include_once(dirname(__DIR__, 3) . '/vendor/autoload.php');
?>

<!DOCTYPE html>
<html>

<head>
  <?php
  include_once PATH . 'Template/_includes/_head.php';
  include_once PATH . 'Template/_includes/_scripts.php';
  ?>

  <script>
    //Verify();
  </script>

</head>


<body class="hold-transition sidebar-mini  sidebar-collapse">
  <!-- Site wrapper -->
  <div class="wrapper">

    <?php
    include_once PATH . 'Template/_includes/_topo.php';
    include_once PATH . 'Template/_includes/_menu.php';
    ?>

    <div class="content-wrapper">
      <section class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1>Cadastro de Pessoas</h1>
            </div>
          </div>
        </div>
      </section>

      <section class="content">
        <div class="container-fluid">

          <form id="formPessoa" action="cadastro_pessoas.php" method="POST">

            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-header-title">Dados Pessoais</h3>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group obg">
                      <label>Nome Completo</label>
                      <input class="form-control obg" onkeyup="VerificarNomePessoa('formPessoa')" type="text" name="nome_pessoa" id="nome_pessoa" class="form-control" placeholder="Digite o nome..." required>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group obg">
                      <label>Email</label>
                      <input class="form-control obg" type="email" name="email_pessoa" id="email_pessoa" onblur="validarEmail(this.value)" class="form-control" placeholder="email@exemplo.com">
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-4">
                    <div class="form-group obg">
                      <label>Data de Nascimento</label>
                      <input class="form-control obg" type="date" name="data_nascimento_pessoa" id="data_nascimento_pessoa" class="form-control">
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group obg">
                      <label>CPF / CNPJ</label>
                      <input class="form-control obg" name="cpf_cnpj_pessoa" id="cpf_cnpj_pessoa" onblur="validarCpf(this)" class="form-control" placeholder="Somente números">
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group obg">
                      <label>RG</label>
                      <input class="form-control obg" type="text" name="rg_pessoa" id="rg_pessoa" class="form-control" placeholder="Digite o RG">
                    </div>
                  </div>

                </div>

                <div class="row">
                  <div class="col-md-4">
                    <div class="form-group obg">
                      <label>Telefone / WhatsApp</label>
                      <input class="form-control obg" type="text" name="telefone_pessoa" id="telefone_pessoa" class="form-control" placeholder="(00) 00000-0000">
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Sexo</label>
                      <select name="sexo_pessoa_id_pessoa" id="sexo_pessoa_id_pessoa" class="form-control">
                        <option value="">Selecione...</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group obg">
                      <label>Tipo de Pessoa</label>
                      <select name="tipo_pessoa_id_pessoa" id="tipo_pessoa_id_pessoa" class="form-control">
                        <option value="">Selecione...</option>
                      </select>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group obg">
                      <label>Profissão</label>
                      <select name="profissao_pessoa_id_pessoa" id="profissao_pessoa_id_pessoa" class="form-control">
                        <option value="">Selecione...</option>
                      </select>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label>Identificação profissional</label>
                    <input class="form-control obg" placeholder="Digite aqui..." name="identificacao" id="identificacao">
                  </div>
                </div>


                <div id="divDadosEndereco">

                  <div class="form-group">
                    <label>CEP</label>
                    <input class="form-control obg" onchange="pesquisaCep(this.value)" placeholder="Digite aqui..." name="cep" id="cep">
                  </div>

                  <div class="row">

                    <div class="form-group col-md-6">
                      <label>Rua</label>
                      <input class="form-control obg" placeholder="Digite aqui..." name="rua" id="rua">
                    </div>

                    <div class="form-group col-md-6">
                      <label>Bairro</label>
                      <input class="form-control obg" placeholder="Digite aqui..." name="bairro" id="bairro">
                    </div>

                  </div>

                  <div class="row">

                    <div class="form-group col-md-6">
                      <label>Estado</label>
                      <input class="form-control obg" placeholder="Digite aqui..." name="estado" id="estado">
                    </div>

                    <div class="form-group col-md-6">
                      <label>Cidade</label>
                      <input class="form-control obg" placeholder="Digite aqui..." name="cidade" id="cidade">
                    </div>

                  </div>
                </div>
              </div>
              <div class="card-footer">
                <div class="row">

                  <div class="col-4 text-left">
                    <button onclick="voltarPg('consultar_pessoa')" class="btn btn-danger">Cancelar cadastro</button>
                  </div>

                  <div class="col-4 text-center">
                    <button type="button" class="btn btn-default">Limpar formulário</button>
                  </div>

                  <div class="col-4 text-right">
                    <button type="button" name="btn_cadastrar"  id="btn_salvar_pessoa" onclick="CadastrarPessoa('formPessoa')" class="btn btn-success">Salvar cadastro</button>
                  </div>

                </div>
              </div>
            </div>
            
          </form>
        </div>
      </section>
    </div>

    <footer>
      <?php include_once PATH . 'template/_includes/_footer.php' ?>
    </footer>


    <?php //include_once 'modais/alterar_alocacao.php' 
    ?>
    <?php //include_once 'modais/excluir_alocacao.php' 
    ?>

    <!--mascaras-->
    <script src="../../resource/js/buscar_cep.js"></script>
    <script src="../../resource/js/mensagem.js"></script>
    <script src="../../template/mask/jquery.mask.min.js"></script>
    <script src="../../template/mask/mask.js"></script>

    <script src="../../Resource/ajax/pessoa_ajax.js"></script>

    <script>
      CarregarSexoPessoa()
      CarregarTipoPessoa()
      CarregarProfissaoPessoa()
    </script>

  </div>

  <script>

  </script>

</body>

</html>