//#region FUNÇÕES API

/*caminho alterado pois chamaremos API*/
//**********É ESSE CAMINHO QUE VAI POR NO POSTMAN PARA TESTE DO API EM QUESTÃO */

//------FUnções diferentes qui


//O ERRO de rederização do ajax estava aqui. Faltava a '/' no final do caminho. 
//A url nos arquivos AJAX estavam com a concatenação errada dessa forma.



// não está funcionando
function CarregarCamposUsuario(tipo, formID = 'formCAD') {

  // Remove a obrigatoriedade
  $("#setor").removeClass("obg");
  $("#nome_empresa").removeClass("obg");

  // Agora ele limpa as notificações do formulário correto (Cadastro ou Modal)
  if (typeof LimparNotificacoes === 'function') {
    LimparNotificacoes(formID);
  }

  // REMOVIDO: $("#tipo").val(tipo); -> O select já tem o valor ao ser clicado, não precisamos forçar.

  switch (tipo) {
    case '124': // ADM
      $("#divDadosUsuario").show();

      break;

    /*
    case '2': // FUNCIONARIO
       ...
    */

    default:
      $("#divDadosUsuario").hide();
      $("#divDadosEndereco").hide();
      $("#btn_cadastrar").hide();

      break;
  }
}


//----

function BASE_PATH_VIEW_ADM() {
  return "http://localhost/Sis_Irma_Clorinda_Projeto/Sis_Irma_Clorinda_ADM/src/View/adm/";
}

function BASE_URL_API_DOMINIO() {
  return "http://localhost/Sis_Irma_Clorinda_Projeto/Sis_Irma_Clorinda/src/Resource/api/dominio_api.php";
}

function BASE_URL_API_EVENTO() {
  return "http://localhost/Sis_Irma_Clorinda_Projeto/Sis_Irma_Clorinda/src/Resource/api/evento_api.php";
}

function BASE_URL_API_FINANCEIRO() {
  return "http://localhost/Sis_Irma_Clorinda_Projeto/Sis_Irma_Clorinda/src/Resource/api/financeiro_api.php";
}

function BASE_URL_API_FINANCEIRO() {
  return "http://localhost/Sis_Irma_Clorinda_Projeto/Sis_Irma_Clorinda/src/Resource/api/financeiro_api.php";
}

function BASE_URL_API_PESSOA() {
  return "http://localhost/Sis_Irma_Clorinda_Projeto/Sis_Irma_Clorinda/src/Resource/api/pessoa_api.php";
}

function BASE_URL_API_SUPRIMENTO() {
  return "http://localhost/Sis_Irma_Clorinda_Projeto/Sis_Irma_Clorinda/src/Resource/api/suprimento_api.php";
}

function BASE_URL_API_FARMACEUTICO() {
  return "http://localhost/Sis_Irma_Clorinda_Projeto/Sis_Irma_Clorinda/src/Resource/api/farmaceutico_api.php";
}

function BASE_URL_API_INVENTARIO() {
  return "http://localhost/Sis_Irma_Clorinda_Projeto/Sis_Irma_Clorinda/src/Resource/api/inventario_api.php";
}

function BASE_URL_API_PACIENTE() {
  return "http://localhost/Sis_Irma_Clorinda_Projeto/Sis_Irma_Clorinda/src/Resource/api/paciente_api.php";
}

function BASE_URL_API_USUARIO() {
  return "http://localhost/Sis_Irma_Clorinda_Projeto/Sis_Irma_Clorinda/src/Resource/api/usuario_api.php";
}

function BASE_URL_API_INTERNACAO() {
  return "http://localhost/Sis_Irma_Clorinda_Projeto/Sis_Irma_Clorinda/src/Resource/api/internacao_api.php";
}

function BASE_URL_API_PRONTUARIO() {
  return "http://localhost/Sis_Irma_Clorinda_Projeto/Sis_Irma_Clorinda/src/Resource/api/prontuario_api.php";
}




function HEADER_SEM_AUTENTICACAO() {
  const header = {
    "Content-Type": "application/json"
  }
  return header;
}

//-------------------------------IMPORTANTE
// FORMA DO PROFESSOR
function HEADER_COM_AUTENTICACAO() {
  const header = {
    "Content-Type": "application/json",
    //jwt
    'Authorization': 'Bearer ' + GetTnk(),
  }
  return header;
}



//-----------------------------JWT----------------------------//
function CodigoLogado() {
  //Recuperar código logado
  //const dados = GetTnkValue();
  // utiliza o cod_user, trazido pela função ValidarLoginApiCtrl do arquivo usuarioCTRL
  //const id_user = dados.NOME DO CLIEN(info disponibilizada no CLIEN);
  //return dados.cod_user
  return 1; //FIXO POR ENQUANTO (NÃO TENHO)
}

/*
function CodigoSetorLogado() {
  //Recuperar código logado
  const dados = GetTnkValue();
  // utiliza o cod_setor, trazido pela função ValidarLoginApiCtrl do arquivo usuarioCTRL
  //const id_user = dados.NOME DO CLIEN(info disponibilizada no CLIEN);
  return dados.cod_setor
  //return 3; //FIXO POR ENQUANTO (NÃO TENHO)
}*/

//acesso JWT do lado do consumidor: Armazenando o TOKEN, em JS, para o CLIENTE no LocalStorage
// relação com o fetch
function AddTnk(t) {
  localStorage.setItem('user_tkn', t);
}

//Para recuperar o valor, através da sua chave dentro do TOKEN, transformando o JSON em Objeto
function GetTnkValue() {
  var token = GetTnk();
  var base64Url = token.split('.')[1];
  var base64 = base64Url.replace(/-/g, '+').replace(/_/g, '/');
  var j = decodeURIComponent(window.atob(base64).split('').map(function (c) {
    return '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2);

  }).join(''));
  return JSON.parse(j);
}

function GetTnk() {
  if (localStorage.getItem('user_tkn') != null)
    return localStorage.getItem('user_tkn');
}

/*Setar e recuperar o nome do logado
Criar no localStorage para ter o nome logado*/
function setNomeLogado(nome) {
  localStorage.setItem("nome_logado", nome);
}

function getNomeLogado() {
  return localStorage.getItem("nome_logado")
}

//mostar o nome
function MostrarNomeLogin() {
  if (localStorage.getItem('nome_logado') != null)
    document.getElementById("nome_logado").innerHTML = getNomeLogado();
}

//para limpar o TOKEN ao sair da aplicação
function ClearTnk() {
  localStorage.clear();
}

//Sair
function Sair() {
  ClearTnk();
  RedirecionarPage('acesso/login');
  //location = "login.php";
}


//Recuperar código logado
const dados_tnk = GetTnkValue();

//const id_user = dados_tnk.NOME DO CLIEN;
const id_user = dados_tnk.id_usuario;

//Verificar se está logado
function Verify() {
  if (localStorage.getItem('user_tkn') === null)
    Sair();
}


//#endregion

//#region FUNÇÕES GENÉRICAS FORMULÁRIO

function estiloCasoErro(nome) {
  nome.classList.remove("is-valid");
  nome.classList.add("border", "border-warning");
}

function estiloCasoAcerto(nome) {
  nome.classList.remove("border", "border-warning");
  nome.classList.add("is-valid")
}

function RedirecionarPage(page) {
  window.location = BASE_URL_INTRANET() + page;
}

function MostrarElemento(id, mostrar) {
  if (mostrar) {
    //Ocultar formulário
    document.getElementById(id).classList.remove("d-none");
  } else {
    //Renderiza formulário
    document.getElementById(id).classList.add("d-none");
  }
}

function LimparCamposFormulario(formID) {
  const form = document.getElementById(formID);
  if (!form) return;

  const inputs = form.querySelectorAll("input, textarea, select");
  inputs.forEach(el => {
    if (el.type === "checkbox" || el.type === "radio") {
      el.checked = false;
    } else {
      el.value = "";
      LimparNotificacoes(formID)
    }
  });
}

function ResetarFormularioAprazamento() {
  LimparCamposFormulario('form_aprazamento');
  LimparHorariosIrregulares();

  // com o tipo vazio, esconde e desabilita todos os campos do tipo,
  // restaura a descrição e o rótulo da dose
  $('#tipo_aprazamento_select').val('');
  AoSelecionarTipoAprazamento();

  // parte do medicamento
  $('.lbl-und-medicamento').text('—');
  $('#box_info_estoque').hide();
}

function LimparNotificacoes(formID) {

  document.querySelectorAll(`#${formID} input, #${formID} textarea, #${formID} select`).forEach((elemento) => {

    elemento.value = "";
    elemento.classList.remove("is-invalid");
    elemento.classList.remove("is-valid")
  });
}

async function LimparNotificacoesAsync(formID) {

  document.querySelectorAll(`#${formID} input, #${formID} textarea, #${formID} select`).forEach((elemento) => {

    elemento.value = "";

    elemento.classList.remove("is-invalid");
    elemento.classList.remove("is-valid")
  });
}

//fecha a modal após o cadastro ou alteração
function FecharModal(nome_modal) {
  $("#" + nome_modal).modal("hide");
}

//função que permite notificar campos quando não houver cadastro, cadastro errado ou cadastro correto
function NotificarCampos(formID) {
  let ret = true;

  //acredito qe não esteja interpolado (variável em string)
  document.querySelectorAll(`#${formID} input, #${formID} textarea, #${formID} select`).forEach((elemento) => {

    if (elemento.classList.contains("obg")) {
      const grupo = elemento.closest(".input-group"); // pode ser null se o campo não estiver dentro de um input-group

      if (elemento.value === "") {
        ret = false;
        elemento.classList.add("is-invalid");
        if (grupo) grupo.classList.add("campo-invalido");
      } else {
        elemento.classList.remove("is-invalid");
        elemento.classList.add("is-valid");
        if (grupo) grupo.classList.remove("campo-invalido");
      }

    }
  });

  if (!ret)
    MostrarMensagem(MSG_CAMPOS_VAZIOS, COR_MSG_ATENCAO);
  return ret;
}

//função que permite notificar campos quando não houver cadastro, cadastro errado ou cadastro correto
async function NotificarCamposAsync(formID) {
  let ret = true;

  //acredito qe não esteja interpolado (variável em string)
  document.querySelectorAll(`#${formID} input, #${formID} textarea, #${formID} select`).forEach((elemento) => {

    if (elemento.classList.contains("obg")) {
      const grupo = elemento.closest(".input-group"); // pode ser null se o campo não estiver dentro de um input-group

      if (elemento.value === "") {
        ret = false;
        elemento.classList.add("is-invalid");
        if (grupo) {
          grupo.classList.add("campo-invalido");
          grupo.classList.remove("campo-valido");
        }
      } else {
        elemento.classList.remove("is-invalid");
        elemento.classList.add("is-valid");
        if (grupo) {
          grupo.classList.remove("campo-invalido");
          grupo.classList.add("campo-valido");
        }
      }

    }
  });

  if (!ret)
    MostrarMensagem(MSG_CAMPOS_VAZIOS, COR_MSG_ATENCAO);
  return ret;
}

function Load() {
  $(".loader").addClass("is-active");
}

function RemoverLoad() {
  $(".loader").removeClass("is-active");
}

function RedirecionarPagina(url) {
  window.location = BASE_PATH() + url;
}

function SetarCampoValor(id, value) {
  document.getElementById(id).value = value;
}

function PegarValor(id) {
  return document.getElementById(id).value;
}

function validarCpf(input) {
  // Remove qualquer caractere que não seja número (trata pontos, traço e barra da máscara)
  let documento = input.value.replace(/\D/g, '');

  // Se o campo estiver vazio, não faz nada
  if (documento === "") return;

  // ----------------------------------------------------
  // VALIDAÇÃO DE CPF (11 dígitos)
  // ----------------------------------------------------
  if (documento.length === 11) {
    // Elimina CPFs com todos os dígitos iguais
    if (/^(\d)\1{10}$/.test(documento)) {
      MostrarMensagem(-4);
      $(input).val('');
      return;
    }

    // Validação do Primeiro Dígito Verificador
    let soma = 0;
    for (let i = 0; i < 9; i++) {
      soma += parseInt(documento.charAt(i)) * (10 - i);
    }
    let resto = soma % 11;
    let digito1 = resto < 2 ? 0 : 11 - resto;

    if (digito1 !== parseInt(documento.charAt(9))) {
      MostrarMensagem(-4);
      $(input).val('');
      return;
    }

    // Validação do Segundo Dígito Verificador
    soma = 0;
    for (let i = 0; i < 10; i++) {
      soma += parseInt(documento.charAt(i)) * (11 - i);
    }
    resto = soma % 11;
    let digito2 = resto < 2 ? 0 : 11 - resto;

    if (digito2 !== parseInt(documento.charAt(10))) {
      MostrarMensagem(-4);
      $(input).val('');
      return;
    }
  }

  // ----------------------------------------------------
  // VALIDAÇÃO DE CNPJ (14 dígitos)
  // ----------------------------------------------------
  else if (documento.length === 14) {
    // Elimina CNPJs com todos os dígitos iguais
    if (/^(\d)\1{13}$/.test(documento)) {
      MostrarMensagem(-4);
      $(input).val('');
      return;
    }

    // Algoritmo do CNPJ
    var tamanho = documento.length - 2;
    var numeros = documento.substring(0, tamanho);
    var digitos = documento.substring(tamanho);
    var soma = 0;
    var pos = tamanho - 7;

    // Valida o primeiro dígito do CNPJ
    for (var i = tamanho; i >= 1; i--) {
      soma += numeros.charAt(tamanho - i) * pos--;
      if (pos < 2) pos = 9;
    }
    var resultado = soma % 11 < 2 ? 0 : 11 - (soma % 11);
    if (resultado != digitos.charAt(0)) {
      MostrarMensagem(-9);
      $(input).val('');
      return;
    }

    // Valida o segundo dígito do CNPJ
    tamanho = tamanho + 1;
    numeros = documento.substring(0, tamanho);
    soma = 0;
    pos = tamanho - 7;
    for (var i = tamanho; i >= 1; i--) {
      soma += numeros.charAt(tamanho - i) * pos--;
      if (pos < 2) pos = 9;
    }
    resultado = soma % 11 < 2 ? 0 : 11 - (soma % 11);
    if (resultado != digitos.charAt(1)) {
      MostrarMensagem(-9);
      $(input).val('');
      return;
    }

  }

  // ----------------------------------------------------
  // CASO NÃO SEJA NEM 11 NEM 14 DÍGITOS
  // ----------------------------------------------------
  else {
    MostrarMensagem(-4);
    $("#cpf_cnpj_pessoa").val('');
  }
}

function validarEmail(email) {
  var re = /\S+@\S+\.\S+/;

  let retorno = true;

  if (!re.test(email)) {
    MostrarMensagem(-5);
    //$("#email").val('');
    retorno = false;
  }

  return retorno
}

function transformarEmInteiro(valor) {
  // 1. Strip all non-digits ("0,00" -> "000")
  return String(valor).replace(/\D/g, "");
}




function mascaraDinheiro(input) {
  let valor = input.value;

  // 1. Remove tudo o que não for número
  valor = valor.replace(/\D/g, "");

  // 2. Transforma em formato decimal (centavos)
  valor = (valor / 100).toFixed(2) + "";

  // 3. Substitui o ponto decimal por vírgula (padrão brasileiro R$)
  valor = valor.replace(".", ",");

  // 4. Adiciona separador de milhar se necessário (ex: 1.000,00)
  valor = valor.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");

  // 5. Devolve o valor formatado para o input
  input.value = valor;
}

function formatarMoedaDaBase(valor) {

  // Divide por 100 para converter o inteiro em decimal
  const valorDecimal = valor / 100;

  return new Intl.NumberFormat('pt-BR', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  }).format(valorDecimal)

}

function ocultarDesocultarSelect(divId, switchElement) {
  var container = document.getElementById(divId);
  if (switchElement.checked) {
    $(container).fadeIn();
  } else {
    $(container).fadeOut();
    $(container).find('select').val('').trigger('change');
  }
}

function gerenciarExibicaoCampos(idSelectPrincipal, idDivAlvo, inverter = false) {
  function checarEAlternar() {
    var valor = $('#' + idSelectPrincipal).val();
    var $camposValidacao = $('#' + idDivAlvo).find('input, select, textarea');

    // Se inverter for falso: valor vazio mostra a div (Caso da Cor)
    // Se inverter for verdadeiro: valor preenchido mostra a div (Caso da Subcategoria)
    var condicaoParaMostrar = inverter ? (valor != "") : (valor == "");

    if (condicaoParaMostrar) {
      $('#' + idDivAlvo).show();
      $camposValidacao.addClass('obg');
    } else {
      $('#' + idDivAlvo).hide();
      $camposValidacao.removeClass('obg');
      $camposValidacao.val(""); // Reseta os campos internos
    }
  }

  // Executa no carregamento do arquivo
  checarEAlternar();

  // Executa sempre que mudar o select
  $('#' + idSelectPrincipal).change(function () {
    checarEAlternar();
  });

}

function gerenciarLabel(idGatilho, labelAlvo) {
  // Captura o select de alocação e a label do nome
  const selectAlocacao = document.getElementById(idGatilho);
  const labelNome = document.getElementById(labelAlvo);

  if (selectAlocacao && labelNome) {
    // Se o valor for vazio, significa que é uma "Nova categoria principal"
    if (selectAlocacao.value === "") {
      labelNome.textContent = "Nome da categoria";
    } else {
      labelNome.textContent = "Nome da subcategoria";
    }
  }

}

function qtdMinima(id, botao) {
  // 1. Pegamos o elemento do input diretamente pelo ID
  let elemento = document.getElementById(id);

  let btnSalvar = document.getElementById(botao);

  // Convertemos o valor digitado para um número inteiro
  let valor = parseInt(elemento.value);

  // 2. Se o valor for menor que 1 ou não for um número válido (campo vazio)
  if (isNaN(valor) || valor < 1) {
    //elemento.value = 1; // Ajusta automaticamente para 1 se ele digitar 0 ou negativo
    elemento.classList.add("is-invalid");
    elemento.classList.remove("is-valid");
    btnSalvar.disabled = true

  } else {
    // Se estiver tudo certo (1 ou mais)
    elemento.classList.remove("is-invalid");
    elemento.classList.add("is-valid");
    btnSalvar.disabled = false
  }
}

function validarNome(flagEncontrado, idNome, idBotao) {

  const inputNome = document.getElementById(idNome);
  const btnInventario = document.getElementById(idBotao);

  if (flagEncontrado >= 1) {
    Mensagem("O nome precisa ser diferente dos já exstentes.", COR_MSG_ERRO);
    inputNome.classList.remove("is-valid");
    inputNome.classList.add("is-invalid");
    btnInventario.setAttribute("disabled", "true");
  } else {
    Mensagem("Nome permitido.", COR_MSG_SUCESSO);
    inputNome.classList.remove("is-invalid");
    inputNome.classList.add("is-valid");
    btnInventario.removeAttribute("disabled");
  }
}

function formatarData(dataDoBanco) {
  // Se vier nulo ou vazio (como no caso da saída), mostra só um tracinho
  if (!dataDoBanco || dataDoBanco === 'null') {
    return '-';
  }

  // 1. Pega só a data e joga a hora fora -> "2026-07-26"
  const apenasData = dataDoBanco.split(' ')[0];

  // 2. Quebra a data nos tracinhos
  const partes = apenasData.split('-');
  const ano = partes[0];
  const mes = partes[1];
  const dia = partes[2];

  // 3. Monta de volta no formato brasileiro
  return `${dia}/${mes}/${ano}`;
}


//----formatar data e data + hora

function converterDataBRParaISO(dataBR) {
  if (!dataBR) return null;
  const [dia, mes, ano] = dataBR.split('/');
  return `${ano}-${mes}-${dia}`;
}

function formatarDataHora(dataStr) {
  if (!dataStr) return '—';
  const d = new Date(dataStr.replace(' ', 'T'));
  return d.toLocaleString('pt-BR', { dateStyle: 'short', timeStyle: 'short' });
}



// --- FUNÇÃO PARA INPUTS (Retorna YYYY-MM-DD) ---
function formatarDataInput(dataDoBanco) {
  if (!dataDoBanco || dataDoBanco === 'null') return '';
  return dataDoBanco.split(' ')[0]; // Pega apenas 'YYYY-MM-DD' e ignora a hora
}

function ValidarRangeDatas(dataEmissao, dataVencimento, divValidacao) {
  const data_emissao = document.getElementById(dataEmissao);
  const data_vencimento = document.getElementById(dataVencimento);
  const div_validar_data = document.getElementById(divValidacao);

  // Se algum campo estiver vazio, limpa tudo e para
  if (!data_emissao.value || !data_vencimento.value) {

    [data_emissao, data_vencimento].forEach(rangeCadastrado =>

      rangeCadastrado.classList.remove("is-valid", "is-invalid"));

    if (div_validar_data) div_validar_data.style.borderColor = "#dee2e6";
    return;
  }

  // Pega a data de hoje local no formato 'AAAA-MM-DD' e valida
  const hoje = new Date().toLocaleDateString('en-CA');
  const valido = data_emissao.value <= data_vencimento.value && hoje >= data_emissao.value && hoje <= data_vencimento.value;

  // Aplica as classes e a borda do container de uma vez só
  [data_emissao, data_vencimento].forEach(rangeCadastrado => {
    rangeCadastrado.classList.toggle("is-valid", valido);
    rangeCadastrado.classList.toggle("is-invalid", !valido);
  });

  if (div_validar_data) {
    div_validar_data.style.setProperty("border-color", valido ? "#28a745" : "#dc3545", "important");
    div_validar_data.style.setProperty("border-width", "2px", "important");
  }
}

// datetime-local ("YYYY-MM-DDTHH:MM") → backend ("YYYY-MM-DD HH:MM:SS")
function converterDataHoraParaBackend(valor) {
  if (!valor) return '';
  const s = String(valor).trim();
  if (s.length === 16 && s[10] === 'T') return s.replace('T', ' ') + ':00';
  if (s.length === 19 && s[10] === 'T') return s.replace('T', ' ');
  return s; // já no formato do back
}

// backend ("YYYY-MM-DD HH:MM:SS") → datetime-local ("YYYY-MM-DDTHH:MM")
function converterDataHoraParaInput(valor) {
  if (!valor) return '';
  const d = new Date(String(valor).replace(' ', 'T'));
  if (isNaN(d.getTime())) return '';
  const p = n => String(n).padStart(2, '0');
  return `${d.getFullYear()}-${p(d.getMonth() + 1)}-${p(d.getDate())}T${p(d.getHours())}:${p(d.getMinutes())}`;
}

// Controla a expansão da linha para exibir a sub-tabela (Grade de Aprazamentos)
function toggleDetalhes(btn) {
  const row = btn.closest('tr');
  const nextRow = row.nextElementSibling;
  const icon = btn.querySelector('i');

  if (nextRow && nextRow.classList.contains('detail-row')) {
    nextRow.classList.toggle('open');

    if (nextRow.classList.contains('open')) {
      icon.classList.remove('fa-chevron-right');
      icon.classList.add('fa-chevron-down');
    } else {
      icon.classList.remove('fa-chevron-down');
      icon.classList.add('fa-chevron-right');
    }
  }
}

// Lógica para os Campos de Tipo movimentação
function AlternarTipo(selectTrigger, div1, div2) {

  var tipo = document.getElementById(selectTrigger).value;
  var divFonte = document.getElementById(div1);
  var divCat = document.getElementById(div2);

  if (tipo === '118' || tipo === '126') { // Entrada (Receita) e Acolhimento Beneficente
    divFonte.style.display = 'block';
    divCat.style.display = 'none';

  } else if (tipo === '119') { // Saída (Despesa)
    divFonte.style.display = 'none';
    divCat.style.display = 'block';

  } else {
    divFonte.style.display = 'none';
    divCat.style.display = 'none';
  }
}

// Lógica para os Botões Slice
function toggleSlice(divId, switchElement) {
  var container = document.getElementById(divId);
  if (switchElement.checked) {
    $(container).fadeIn();
  } else {
    $(container).fadeOut();
    $(container).find('select').val('').trigger('change');
  }
}


// Função para formatar CPF (000.000.000-00)
function formatarCPF(cpf_cnpj) {
  if (!cpf_cnpj) return '';

  // Remove tudo que não é número
  let valor = String(cpf_cnpj).replace(/\D/g, '');

  // Se tiver 11 dígitos ou menos, tratamos como CPF
  if (valor.length <= 11) {
    // Adiciona zeros à esquerda caso falte (ex: 10 dígitos vira 11)
    valor = valor.padStart(11, '0');
    return valor.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, "$1.$2.$3-$4");
  }

  // Se tiver mais de 11 dígitos, tratamos como CNPJ
  else {
    // Adiciona zeros à esquerda para garantir 14 dígitos
    valor = valor.padStart(14, '0');
    return valor.replace(/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/, "$1.$2.$3/$4-$5");
  }
}

function formatarRG(value) {
  // Remove tudo que não for número e limita a 9 dígitos
  value = value.replace(/\D/g, '').slice(0, 9);

  if (!value) return '';

  // Se tiver só 1 dígito, retorna ele mesmo
  if (value.length === 1) return value;

  // Separa o dígito verificador (último dígito)
  const digito = value.slice(-1);
  const numeros = value.slice(0, -1);

  // Formata a parte numérica (da esquerda para a direita)
  let formatado = numeros;

  if (numeros.length > 6) {
    formatado = numeros.replace(/(\d{2})(\d{3})(\d{3})/, '$1.$2.$3');
  } else if (numeros.length > 3) {
    formatado = numeros.replace(/(\d{2})(\d{3})(\d{0,3})/, '$1.$2.$3');
  } else if (numeros.length > 2) {
    formatado = numeros.replace(/(\d{2})(\d{0,3})/, '$1.$2');
  }

  return `${formatado}-${digito}`;
}



// Função para formatar Telefone (Fixo ou Celular)
function formatarTelefone(telefone) {
  if (!telefone) return '';
  // Remove tudo que não é número
  let valor = String(telefone).replace(/\D/g, '');

  // Verifica se é celular (11 dígitos) ou fixo (10 dígitos)
  if (valor.length === 11) {
    return valor.replace(/(\d{2})(\d{5})(\d{4})/, "($1) $2-$3");
  } else if (valor.length === 10) {
    return valor.replace(/(\d{2})(\d{4})(\d{4})/, "($1) $2-$3");
  }

  return valor; // Se não tiver 10 nem 11 dígitos, retorna como está
}


// Função para formatar CEP (00000-000)
function formatarCEP(cep) {
  if (!cep) return '';

  // Remove tudo que não é número
  let valor = String(cep).replace(/\D/g, '');

  // Limita a 8 caracteres (caso venha lixo a mais do banco)
  valor = valor.slice(0, 8);

  // Aplica a máscara XXXXX-XXX
  return valor.replace(/(\d{5})(\d{1,3})/, "$1-$2");
}

//FUnção para ter o "olhinho" nas senhas
function MostrarOcultarSenha(inputId, iconeDiv) {
  const input = document.getElementById(inputId);
  const icone = iconeDiv.querySelector('i');

  if (input.type === 'password') {
    input.type = 'text';
    icone.classList.remove('fa-eye');
    icone.classList.add('fa-eye-slash'); // Muda para o ícone de olho cortado
  } else {
    input.type = 'password';
    icone.classList.remove('fa-eye-slash');
    icone.classList.add('fa-eye'); // Volta para o ícone de olho normal
  }
}

// Retorna a data atual no formato do banco "AAAA-MM-DD" no fuso local, porem reorganizado para BR no final
function DataAtual() {
  const hoje = new Date();
  const ano = hoje.getFullYear();
  const mes = String(hoje.getMonth() + 1).padStart(2, '0');
  const dia = String(hoje.getDate()).padStart(2, '0');

  return `${dia}-${mes}-${ano}`;
}


//Util para colocar em modais ou mostrar para o usuario a data e hora de determinada ação
function ObterDataHoraAtual() {
  const agora = new Date();
  const dia = String(agora.getDate()).padStart(2, '0');
  const mes = String(agora.getMonth() + 1).padStart(2, '0');
  const ano = agora.getFullYear();
  const hora = String(agora.getHours()).padStart(2, '0');
  const minuto = String(agora.getMinutes()).padStart(2, '0');

  return `${dia}/${mes}/${ano} às ${hora}:${minuto}`;
}



/**
 * Localiza os campos irmãos dentro do mesmo container de desconto.
 */
function obterCamposDesconto(campoClicado) {
  const container = campoClicado.closest('.calculo-desconto-container');
  return {
    bruto: container.querySelector('.campo-bruto'),
    valor: container.querySelector('.campo-desconto-valor'),
    percentual: container.querySelector('.campo-desconto-porcentagem'),
    liquido: container.querySelector('.campo-liquido')
  };
}


/** Chamada a partir do campo de Valor Bruto */
function CalcularDescontoPorBruto(campoBrutoEl) {
  const c = obterCamposDesconto(campoBrutoEl);

  // Obtém o valor bruto em centavos (ex: "100,00" vira 10000)
  const bruto = Number(transformarEmInteiro(c.bruto.value)) || 0;

  if (bruto <= 0) {
    c.liquido.value = formatarMoedaDaBase(0);
    return;
  }

  // Recalcula a partir do que já estiver preenchido (prioridade pro % se ambos tiverem valor)
  if (c.percentual.value) {
    const percentual = parseFloat(c.percentual.value) || 0;
    const valorDesconto = Math.round(bruto * (percentual / 100));

    c.valor.value = formatarMoedaDaBase(valorDesconto);
    c.liquido.value = formatarMoedaDaBase(bruto - valorDesconto);
  } else if (c.valor.value) {
    const valorDesconto = Number(transformarEmInteiro(c.valor.value)) || 0;
    const percentual = (valorDesconto / bruto) * 100;

    c.percentual.value = percentual.toFixed(2);
    c.liquido.value = formatarMoedaDaBase(bruto - valorDesconto);
  } else {
    c.liquido.value = formatarMoedaDaBase(bruto);
  }
}

/** Chamada a partir do campo Desconto (R$) */
function CalcularDescontoPorValor(campoValorEl) {
  const c = obterCamposDesconto(campoValorEl);

  const bruto = Number(transformarEmInteiro(c.bruto.value)) || 0;
  const valorDesconto = Number(transformarEmInteiro(c.valor.value)) || 0;

  if (bruto <= 0) return;

  const percentual = (valorDesconto / bruto) * 100;

  c.percentual.value = percentual.toFixed(2);
  c.valor.value = formatarMoedaDaBase(valorDesconto);
  c.liquido.value = formatarMoedaDaBase(bruto - valorDesconto);
}

/** Chamada a partir do campo Desconto (%) */
function CalcularDescontoPorPercentual(campoPercentualEl) {
  const c = obterCamposDesconto(campoPercentualEl);

  const bruto = Number(transformarEmInteiro(c.bruto.value)) || 0;
  const percentual = parseFloat(campoPercentualEl.value) || 0;

  if (bruto <= 0) return;

  const valorDesconto = Math.round(bruto * (percentual / 100));

  c.valor.value = formatarMoedaDaBase(valorDesconto);
  c.liquido.value = formatarMoedaDaBase(bruto - valorDesconto);
}



function AtualizarResumoPlano() {
  const resumoEl = document.getElementById('resumo_plano_texto');

  const pacienteSelect = document.getElementById('paciente');
  const pacienteNome = pacienteSelect && pacienteSelect.selectedIndex > 0
    ? pacienteSelect.options[pacienteSelect.selectedIndex].text
    : null;

  const liquidoEl = document.getElementById('valor_liquido_mov_financeira');
  const qtdParcelasEl = document.getElementById('qtd_parcelas_plano_financeiro');

  const valorLiquido = liquidoEl && liquidoEl.value
    ? parseFloat(liquidoEl.value.replace(/\./g, '').replace(',', '.'))
    : 0;
  const qtdParcelas = parseInt(qtdParcelasEl.value) || 0;

  // Campos mínimos ainda não preenchidos
  if (!pacienteNome || valorLiquido <= 0 || qtdParcelas <= 0) {
    resumoEl.textContent = 'Preencha os campos acima para ver o resumo do plano.';
    return;
  }

  const valorParcela = valorLiquido / qtdParcelas;
  const formatarMoedaDaBase = (n) => n.toFixed(2).replace('.', ',');

  resumoEl.textContent =
    `Serão geradas ${qtdParcelas} parcela(s) de R$ ${formatarMoedaDaBase(valorParcela)} cada, ` +
    `totalizando R$ ${formatarMoedaDaBase(valorLiquido)}, para o paciente ${pacienteNome}.`;
}


function aplicarRegraAcolhimentoSolidario(selectTipo, inputDesconto) {
  const $select = typeof selectTipo === 'string' ? document.getElementById(selectTipo) : selectTipo;
  const $desconto = typeof inputDesconto === 'string' ? document.getElementById(inputDesconto) : inputDesconto;

  if (!$select || !$desconto) return;

  const isSolidario = String($select.value) === String(ACOLHIMENTO_BENEFICIENTE);

  if (isSolidario) {
    $desconto.value = '100';
    $desconto.readOnly = true;
    $desconto.classList.add('bg-light');
  } else {
    $desconto.readOnly = false;
    $desconto.classList.remove('bg-light');
  }
}

function verificarTipoAcolhimento() {
  const tipoId = document.getElementById('tipo_id_plano_financeiro').value;
  const divDescontoValor = document.getElementById('div_desconto_valor');
  const divDescontoPerc = document.getElementById('div_desconto_perc');
  const divValorLiquido = document.getElementById('div_valor_liquido');
  const labelValorBruto = document.getElementById('label_valor_bruto');
  const campoValorBruto = document.getElementById('valor_plano_financeiro');

  // AJUSTE 1: Zera os valores sempre que o tipo de movimento for alterado
  campoValorBruto.value = '';
  document.getElementById('valor_desconto_plano_financeiro').value = '';
  document.getElementById('percentual_desconto').value = '';
  document.getElementById('valor_liquido_plano_financeiro').value = '';

  // Atualiza o resumo dinâmico do formulário para refletir os campos zerados
  if (typeof AtualizarResumoPlano === 'function') {
    AtualizarResumoPlano();
  }

  // TIPO_ENTRADA_ACOLHIMENTO_BENEFICIENTE = 126
  if (tipoId === '126') {
    // Esconde os campos (display: none = sumir)
    divDescontoValor.style.display = 'none';
    divDescontoPerc.style.display = 'none';
    divValorLiquido.style.display = 'none';

    // Altera a label do campo principal
    labelValorBruto.innerText = 'Custo acolhimento (R$)';
  } else {
    // Restaura a visualização padrão (display: block = mostrar como bloco)
    divDescontoValor.style.display = 'block';
    divDescontoPerc.style.display = 'block';
    divValorLiquido.style.display = 'block';

    // Retorna a label original
    labelValorBruto.innerText = 'Valor Bruto (R$)';
  }
}


function verificarTipoAcolhimentoAlterar(resetarCampos = true) {
  const tipoId = document.getElementById('alterar_tipo_id_plano_financeiro').value;
  const divDescontoValor = document.getElementById('alterar_div_desconto_valor');
  const divDescontoPerc = document.getElementById('alterar_div_desconto_perc');
  const divValorLiquido = document.getElementById('alterar_div_valor_liquido');
  const labelValorBruto = document.getElementById('alterar_label_valor_bruto');

  if (resetarCampos) {
    document.getElementById('alterar_valor_plano_financeiro').value = '';
    document.getElementById('alterar_desconto_plano_financeiro').value = '';
    document.getElementById('alterar_percentual_plano_financeiro').value = '';
    document.getElementById('alterar_valor_liq_plano_financeiro').value = '';
    if (typeof AtualizarResumoPlano === 'function') AtualizarResumoPlano();
  }

  if (tipoId === '126') {
    divDescontoValor.style.display = 'none';
    divDescontoPerc.style.display = 'none';
    divValorLiquido.style.display = 'none';
    labelValorBruto.innerText = 'Custo acolhimento (R$)';
  } else {
    divDescontoValor.style.display = 'block';
    divDescontoPerc.style.display = 'block';
    divValorLiquido.style.display = 'block';
    labelValorBruto.innerText = 'Valor Bruto (R$)';
  }
}


// Função auxiliar de checagem exclusiva para a Modal de Renegociação
function verificarTipoAcolhimentoRenegociar(resetarCampos = true) {
  const tipoId = document.getElementById('renegociar_tipo_id_plano_financeiro').value;
  const divDescontoValor = document.getElementById('reneg_div_desconto_valor');
  const divDescontoPerc = document.getElementById('reneg_div_desconto_perc');
  const divValorLiquido = document.getElementById('reneg_div_valor_liquido');
  const labelValorBruto = document.getElementById('reneg_label_valor_bruto');

  if (resetarCampos) {
    document.getElementById('renegociacao_valor_desconto_plano_financeiro').value = '';
    document.getElementById('reneg_percentual_plano_financeiro').value = '';
    document.getElementById('reneg_valor_liq_plano_financeiro').value = '';
  }

  if (tipoId === '126') {
    divDescontoValor.style.display = 'none';
    divDescontoPerc.style.display = 'none';
    divValorLiquido.style.display = 'none';
    labelValorBruto.innerText = 'Custo acolhimento (R$)';
  } else {
    divDescontoValor.style.display = 'block';
    divDescontoPerc.style.display = 'block';
    divValorLiquido.style.display = 'block';
    labelValorBruto.innerText = 'Valor Bruto (R$)';
  }
}


async function adicionarLinha() {
  await Promise.all([
    CarregarComposicaoMedicamento(),
    CarregarUnidadeMedidaConcentracaoMedicamento()
  ]);
  AdicionarLinhaComposicao("containerComposicao");
};



// ===== Helpers =====
function EscapeHtml(valor) {
  return String(valor ?? '').replace(/[&<>"']/g, c => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
  }[c]));
}

// Remove acentos e caixa para o filtro de nome (ex.: "dipirona" acha "Dipirôna")
function NormalizarTexto(texto) {
  return String(texto ?? '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
}


//------voltar páginas


function voltarPg(pg) {
  window.location.href = pg + ".php";
}

function VoltarParaModalGrupo() {
  $("#gerenciar_grupo_dominio_valor").modal("hide")
  $("#gerenciar_grupo_dominio").modal("show")
}

function VoltarModalAlterarGrupo() {
  $("#alterar_dominio_grupo").modal("hide")
  $("#gerenciar_grupo_dominio").modal("show")
}

function VoltarModalExcluirGrupo() {
  $("#excluir_dominio_grupo").modal("hide")
  $("#gerenciar_grupo_dominio").modal("show")
}

function VoltarModalAlterarGrupoItem() {
  $("#alterar_dominio_grupo_item").modal("hide")
  $("#gerenciar_grupo_dominio_valor").modal("show")
}

function VoltarModalExcluirGrupoItem() {
  $("#excluir_dominio_grupo_item").modal("hide")
  $("#gerenciar_grupo_dominio_valor").modal("show")
}


//#endregion

//#region Tabelas DOMINIO/GRUPO/ITEM

function RenderizarTabelaDominio(lista) {
  const tabela = document.getElementById("tableResult");

  let html = `
            <thead class="thead-light">
                <tr>
                    <th style="width: 80px">ID</th>
                    <th>Módulo cadastrado</th>
                    <th>Descrição do módulo</th>
                    <th class="text-right" style="width: 200px">Ações</th>
                </tr>
            </thead>
            <tbody>
    `;

  // Verifica se a lista está vazia
  if (!lista || lista.length === 0) {
    html += `
            <tr>
                <td colspan="4" class="text-center text-muted">Nenhum registro encontrado.</td>
            </tr>
        `;
  } else {
    lista.forEach(item => {
      html += `
            <tr>
                    <td>${item.id_dominio}</td>
                    <td><b>${item.modulo_dominio}</b></td>
                    <td>${item.descricao_dominio || '<span class="text-muted">Sem descrição</span>'}</td>
                    <td class="text-right">
                        <button onclick="ModalDominioGrupo(${item.id_dominio}, '${item.modulo_dominio}', '${item.descricao_dominio || ''}')" class="btn btn-info btn-sm" title="Gerenciar Grupos" data-toggle="modal" data-target="#gerenciar_grupo_dominio">
                            <i class="fas fa-layer-group"></i>
                        </button>
                        <button onclick="ModalAlterarDominio(${item.id_dominio}, '${item.modulo_dominio}', '${item.descricao_dominio || ''}')" class="btn btn-warning btn-sm" title="Editar" data-toggle="modal" data-target="#alterar_dominio">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="ModalExcluirDominio(${item.id_dominio}, '${item.modulo_dominio}', '${item.descricao_dominio || ''}')" class="btn btn-danger btn-sm" title="Excluir" data-toggle="modal" data-target="#excluir_dominio">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
        `;
    });
  }

  html += `</tbody>`;
  tabela.innerHTML = html;
}


function RenderizarTabelaDominioGrupo(lista) {
  const tabela = document.getElementById("tableResultGrupos");

  let html = `
            <thead class="thead-light">
                <tr>
                    <th style="width: 50px">ID</th>
                    <th>Grupo</th>
                    <th>Descrição</th>
                    <th class="text-right" style="width: 150px">Ações</th>
                </tr>
            </thead>
            <tbody>
    `;

  // 1. Verifica se a lista está vazia ou nula
  if (!lista || lista.length === 0) {
    html += `
            <tr>
                <td colspan="4" class="text-center text-muted">Nenhum grupo cadastrado para este módulo.</td>
            </tr>
        `;
  } else {
    lista.forEach(item => {

      html += `
                <tr>
                    <td>${item.id_dominio_grupo}</td>
                    <td><b>${item.nome_dominio_grupo}</b></td>
                    <td>${item.descricao_dominio_grupo || ''}</td>
                    <td class="text-right">
                      
                        <button onclick="ModalDominioGrupoItem(${item.id_dominio_grupo}, '${item.modulo_dominio_grupo}', '${item.descricao_dominio_grupo || ''}')" class="btn btn-info btn-sm" title="Gerenciar Grupos" data-toggle="modal" data-target="#gerenciar_grupo_dominio_valor">
                            <i class="fas fa-layer-group"></i>
                        </button>
                        <button onclick="ModalAlterarDominioGrupo(${item.id_dominio_grupo}, '${item.nome_dominio_grupo}', '${item.descricao_dominio_grupo || ''}')" class="btn btn-warning btn-sm" title="Editar" data-toggle="modal" data-target="#alterar_dominio_grupo">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="ModalExcluirDominioGrupo(${item.id_dominio_grupo}, '${item.nome_dominio_grupo}', '${item.descricao_dominio_grupo || ''}')" class="btn btn-danger btn-sm" title="Excluir" data-toggle="modal" data-target="#excluir_dominio_grupo">
                            <i class="fas fa-trash"></i>
                        </button>
                  
                    </td>
                </tr>
            `;
    });
  }

  html += `</tbody>`;
  tabela.innerHTML = html;
}


function RenderizarTabelaDominioGrupoItem(lista) {
  const tabela = document.getElementById("tableResultItem");

  let html = `
            <thead class="thead-light">
                <tr>
                    <th style="width: 50px">ID</th>
                    <th>Item</th>
                    <th>Descrição</th>
                    <th class="text-right" style="width: 150px">Ações</th>
                </tr>
            </thead>
            <tbody>
    `;

  // 1. Verifica se a lista está vazia ou nula
  if (!lista || lista.length === 0) {
    html += `
            <tr>
                <td colspan="4" class="text-center text-muted">Nenhum item cadastrado para este grupo.</td>
            </tr>
        `;
  } else {
    lista.forEach(item => {

      html += `
                <tr>
                    <td>${item.id_dominio_item}</td>
                    <td><b>${item.valor_dominio_item}</b></td>
                    <td>${item.descricao_dominio_item || ''}</td>
                    <td class="text-right">
                      
                        <button onclick="ModalAlterarDominioGrupoItem(${item.id_dominio_item}, '${item.valor_dominio_item}', '${item.descricao_dominio_item || ''}')" class="btn btn-warning btn-sm" title="Editar" data-toggle="modal" data-target="#alterar_dominio_grupo_item">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="ModalExcluirDominioGrupoItem(${item.id_dominio_item}, '${item.valor_dominio_item}', '${item.descricao_dominio_item || ''}')" class="btn btn-danger btn-sm" title="Excluir" data-toggle="modal" data-target="#excluir_dominio_grupo_item">
                            <i class="fas fa-trash"></i>
                        </button>
                  
                    </td>
                </tr>
            `;
    });
  }

  html += `</tbody>`;
  tabela.innerHTML = html;
}

//#endregion


//#region Tabela CONTA BANCARIA 

function RenderizarTabelaContaBancaria(lista) {
  listaContas = lista
  const tabela = document.getElementById("tableResultContaBancaria");

  let html = `
            <thead class="thead-light">
               <tr>
                  <th>ID</th>
                  <th>Nome da Conta</th>
                  <th>Tipo</th>
                  <th class="text-center">Status</th>
                  <th class="text-right">Saldo Inicial</th>
                  <th class="text-center">Ações</th>
              </tr>
            </thead>
            <tbody>
    `;

  // 1. Verifica se a lista está vazia ou nula
  if (!lista || lista.length === 0) {
    html += `
            <tr>
                <td colspan="4" class="text-center text-muted">Nenhuma conta cadastrada.</td>
            </tr>
        `;
  } else {
    lista.forEach(item => {

      saldo_inicial_conta = formatarMoedaDaBase(item.saldo_inicial_conta)

      html += `
                <tr>
                    <td>${item.id_conta}</td>
                    <td>${item.nome_conta}</td>
                    <td>${item.tipo_conta}</td>
                    
                    <td class="text-center">${item.status_conta}</td>
                    
                    <td class="text-right">${saldo_inicial_conta}</td>

                    <td class="text-center">
                      
                        <button onclick="ModalAlterarContaBancaria('${item.id_conta}','${item.nome_conta}',${item.tipo_conta_id_conta},'${item.tipo_conta}','${item.status_conta_id_conta}','${item.status_conta}','${item.saldo_inicial_conta}')" class="btn btn-warning btn-sm" title="Editar" data-toggle="modal" data-target="#alterar_conta_bancaria">
                          <i class="fas fa-edit"></i>
                        </button>

                        <button onclick="ModalExcluirContaBancaria('${item.id_conta}','${item.nome_conta}')" class="btn btn-danger btn-sm" title="Excluir" data-toggle="modal" data-target="#excluir_conta_bancaria">
                          <i class="fas fa-trash"></i>
                        </button>
                  
                    </td>
                </tr>
            `;
    });
  }

  html += `</tbody>`;
  tabela.innerHTML = html;
}
//#endregion CONTA BANCARIA 


//#region Tabela CENTRO_CUSTOS

function RenderizarTabelaCentroCustos(lista) {
  //listaCentroCustos = lista
  const tabela = document.getElementById("tableResultCentroCustos");

  let html = `
            <thead class="thead-light">
               <tr>
                  <th>ID</th>
                  <th>Nome do Centro de Custos</th>
                  <th>Responsável</th>
                  <th>Classificação</th>
                  <th>Status</th>
                  <th>Ações</th>
              </tr>
            </thead>
            <tbody>
    `;

  // 1. Verifica se a lista está vazia ou nula
  if (!lista || lista.length === 0) {
    html += `
            <tr>
                <td colspan="6" class="text-center text-muted">Nenhum centro de custos cadastrado.</td>
            </tr>
        `;
  } else {
    lista.forEach(item => {



      html += `
                <tr>
                    <td>${item.id_centro_custos}</td>
                    <td>${item.nome_centro_custos}</td>
                    <td>${item.pessoa}</td>
                    
                    <td >${item.tipo_centro_custos}</td>
                    <td >${item.status_centro_custos}</td>

                    <td class="text-center">
                      
                        <button onclick="ModalAlterarCentroCustos('${item.id_centro_custos}','${item.nome_centro_custos}','${item.pessoa_id_centro_custos}','${item.tipo_centro_custos_id_dominio_financeira}','${item.status_centro_custos_id_centro_custos}')" class="btn btn-warning btn-sm" title="Editar" data-toggle="modal" data-target="#alterar_centro_custos">
                          <i class="fas fa-edit"></i>
                        </button>

                        <button onclick="ModalExcluirCentroCustos('${item.id_centro_custos}','${item.nome_centro_custos}')" class="btn btn-danger btn-sm" title="Excluir" data-toggle="modal" data-target="#excluir_centro_custos">
                          <i class="fas fa-trash"></i>
                        </button>
                  
                    </td>
                </tr>
            `;
    });
  }

  html += `</tbody>`;
  tabela.innerHTML = html;
}

//#endregion


//#region Tabela CATEGORIA_DESPESA

function RenderizarTabelaCategoriaDespesa(lista) {

  const tabela = document.getElementById("tableResultCategoriaDespesa");

  // 1. Agrupa a lista plana (que já vem pai-antes-dos-filhos, graças ao ORDER BY do SQL) em pai + filhos
  const grupos = {};
  const ordemPais = [];

  (lista || []).forEach(item => {
    if (item.categoria_despesa_id_categoria_despesa === null) {
      // é uma categoria principal
      if (!grupos[item.id_categoria_despesa]) {
        grupos[item.id_categoria_despesa] = { pai: item, filhos: [] };
        ordemPais.push(item.id_categoria_despesa);
      } else {
        grupos[item.id_categoria_despesa].pai = item;
      }
    } else {
      // é uma subcategoria
      const idPai = item.categoria_despesa_id_categoria_despesa;
      if (!grupos[idPai]) {
        grupos[idPai] = { pai: null, filhos: [] };
        ordemPais.push(idPai);
      }
      grupos[idPai].filhos.push(item);
    }
  });

  let html = `
        <thead class="thead-light">
           <tr>
              <th style="width: 40px;"></th>
              <th>ID</th>
              <th>Cor</th>
              <th>Nome da categoria</th>
              <th class="text-center">Ações</th>
          </tr>
        </thead>
        <tbody>
    `;

  if (ordemPais.length === 0) {
    html += `
            <tr>
                <td colspan="5" class="text-center text-muted">Nenhuma categoria de despesa cadastrada.</td>
            </tr>
        `;
  } else {
    ordemPais.forEach(idPai => {
      const grupo = grupos[idPai];
      const pai = grupo.pai;

      if (!pai) return; // segurança: filho sem pai resolvido ainda

      const idCollapse = `filhos_categoria_despesa_${pai.id_categoria_despesa}`;

      // Linha da categoria principal
      html += `
                <tr>
                    <td class="text-center">
                        ${grupo.filhos.length > 0
          ? `<i class="fas fa-chevron-right toggle-icon" style="cursor:pointer;" onclick="ToggleFilhosCategoriaDespesa('${idCollapse}', this)"></i>`
          : ''}
                    </td>
                    <td>${pai.id_categoria_despesa}</td>
                    <td><i class="fas fa-square" style="color: ${pai.cor_categoria};"></i></td>
                    <td><strong>${pai.nome_categoria_despesa}</strong></td>
                    <td class="text-center">
                        <button onclick="ModalAlterarCategoriaDespesa('${pai.id_categoria_despesa}', '${pai.nome_categoria_despesa}', '${pai.descricao_categoria_despesa}', ${pai.categoria_despesa_id_categoria_despesa}, '${pai.cor_categoria_despesa_id_categoria_despesa}', '${pai.tipo_categoria_id_categoria_despesa}', '${pai.status_categoria_id_categoria_despesa}', '${pai.centro_custos_id_categoria_despesa}')" class="btn btn-warning btn-sm" title="Editar" data-toggle="modal" data-target="#alterar_categoria_despesa">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="ModalExcluirCategoriaDespesa('${pai.id_categoria_despesa}', '${pai.nome_categoria_despesa}')" class="btn btn-danger btn-sm" title="Excluir" data-toggle="modal" data-target="#excluir_categoria_despesa">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;

      // Linha cascateada com as subcategorias (escondida por padrão)
      if (grupo.filhos.length > 0) {
        html += `
                <tr id="${idCollapse}" style="display: none;">
                    <td></td>
                    <td colspan="4" class="p-0">
                        <table class="table table-sm mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Nome da subcategoria</th>
                                    <th>Natureza (Tipo)</th>
                                    <th>Centro de custos</th>
                                    <th>Status</th>
                                    <th class="text-center">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                `;

        grupo.filhos.forEach(sub => {
          html += `
                                <tr>
                                    <td>${sub.id_categoria_despesa}</td>
                                    <td><i class="fas fa-level-up-alt fa-rotate-90 text-muted mr-2"></i>${sub.nome_categoria_despesa}</td>
                                    <td class="text-muted">${sub.tipo_categoria == null ? "—" : sub.tipo_categoria}</td>
                                    <td class="text-muted">${sub.nome_centro_custos == null ? "—" : sub.nome_centro_custos}</td>
                                    <td class="text-muted">${sub.status_categoria == null ? "—" : sub.status_categoria}</td>
                                    <td class="text-center">
                                        <button onclick="ModalAlterarCategoriaDespesa('${sub.id_categoria_despesa}', '${sub.nome_categoria_despesa}', '${sub.descricao_categoria_despesa}', ${sub.categoria_despesa_id_categoria_despesa}, '${sub.cor_categoria_despesa_id_categoria_despesa}', '${sub.tipo_categoria_id_categoria_despesa}', '${sub.status_categoria_id_categoria_despesa}', '${sub.centro_custos_id_categoria_despesa}')" class="btn btn-warning btn-sm" title="Editar" data-toggle="modal" data-target="#alterar_categoria_despesa">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button onclick="ModalExcluirCategoriaDespesa('${sub.id_categoria_despesa}', '${sub.nome_categoria_despesa}')" class="btn btn-danger btn-sm" title="Excluir" data-toggle="modal" data-target="#excluir_categoria_despesa">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                    `;
        });

        html += `
                            </tbody>
                        </table>
                    </td>
                </tr>
            `;
      }
    });
  }

  html += `</tbody>`;
  tabela.innerHTML = html;
}

function ToggleFilhosCategoriaDespesa(idLinha, icone) {
  const linha = document.getElementById(idLinha);
  if (!linha) return;

  const aberta = linha.style.display !== "none";
  linha.style.display = aberta ? "none" : "table-row";

  icone.classList.toggle("fa-chevron-right", aberta);
  icone.classList.toggle("fa-chevron-down", !aberta);
}

//#endregion


//#region Tabela CATEGORIA_RECEITA

function RenderizarTabelaCategoriaReceita(lista) {

  const tabela = document.getElementById("tableResultCategoriaReceita");

  // 1. Agrupa a lista plana (pai-antes-dos-filhos, graças ao ORDER BY do SQL) em pai + filhos
  const grupos = {};
  const ordemPais = [];

  (lista || []).forEach(item => {
    if (item.categoria_receita_id_categoria_receita === null) {
      // é uma categoria principal
      if (!grupos[item.id_categoria_receita]) {
        grupos[item.id_categoria_receita] = { pai: item, filhos: [] };
        ordemPais.push(item.id_categoria_receita);
      } else {
        grupos[item.id_categoria_receita].pai = item;
      }
    } else {
      // é uma subcategoria
      const idPai = item.categoria_receita_id_categoria_receita;
      if (!grupos[idPai]) {
        grupos[idPai] = { pai: null, filhos: [] };
        ordemPais.push(idPai);
      }
      grupos[idPai].filhos.push(item);
    }
  });

  let html = `
        <thead class="thead-light">
           <tr>
              <th style="width: 40px;"></th>
              <th>ID</th>
              <th>Cor</th>
              <th>Nome da categoria</th>
              <th class="text-center">Ações</th>
          </tr>
        </thead>
        <tbody>
    `;

  if (ordemPais.length === 0) {
    html += `
            <tr>
                <td colspan="5" class="text-center text-muted">Nenhuma categoria de receita cadastrada.</td>
            </tr>
        `;
  } else {
    ordemPais.forEach(idPai => {
      const grupo = grupos[idPai];
      const pai = grupo.pai;

      if (!pai) return; // segurança: filho sem pai resolvido ainda

      const idCollapse = `filhos_categoria_receita_${pai.id_categoria_receita}`;

      // Linha da categoria principal
      html += `
                <tr>
                    <td class="text-center">
                        ${grupo.filhos.length > 0
          ? `<i class="fas fa-chevron-right toggle-icon" style="cursor:pointer;" onclick="ToggleFilhosCategoriaReceita('${idCollapse}', this)"></i>`
          : ''}
                    </td>
                    <td>${pai.id_categoria_receita}</td>
                    <td><i class="fas fa-square" style="color: ${pai.cor_categoria};"></i></td>
                    <td><strong>${pai.nome_categoria_receita}</strong></td>
                    <td class="text-center">
                        <button onclick="ModalAlterarCategoriaReceita('${pai.id_categoria_receita}', '${pai.nome_categoria_receita}', '${pai.descricao_categoria_receita}', ${pai.categoria_receita_id_categoria_receita}, '${pai.cor_categoria_receita_id_categoria_receita}', '${pai.tipo_categoria_id_categoria_receita}', '${pai.status_categoria_id_categoria_receita}')" class="btn btn-warning btn-sm" title="Editar" data-toggle="modal" data-target="#alterar_categoria_receita">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="ModalExcluirCategoriaReceita('${pai.id_categoria_receita}', '${pai.nome_categoria_receita}')" class="btn btn-danger btn-sm" title="Excluir" data-toggle="modal" data-target="#excluir_categoria_receita">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;

      // Linha cascateada com as subcategorias (escondida por padrão)
      if (grupo.filhos.length > 0) {
        html += `
                <tr id="${idCollapse}" style="display: none;">
                    <td></td>
                    <td colspan="4" class="p-0">
                        <table class="table table-sm mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Nome da subcategoria</th>
                                    <th>Natureza (Tipo)</th>
                                    <th>Status</th>
                                    <th class="text-center">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                `;

        grupo.filhos.forEach(sub => {
          html += `
                                <tr>
                                    <td>${sub.id_categoria_receita}</td>
                                    <td><i class="fas fa-level-up-alt fa-rotate-90 text-muted mr-2"></i>${sub.nome_categoria_receita}</td>
                                    <td class="text-muted">${sub.tipo_categoria == null ? "—" : sub.tipo_categoria}</td>
                                    <td class="text-muted">${sub.status_categoria == null ? "—" : sub.status_categoria}</td>
                                    <td class="text-center">
                                        <button onclick="ModalAlterarCategoriaReceita('${sub.id_categoria_receita}', '${sub.nome_categoria_receita}', '${sub.descricao_categoria_receita}', ${sub.categoria_receita_id_categoria_receita}, '${sub.cor_categoria_receita_id_categoria_receita}', '${sub.tipo_categoria_id_categoria_receita}', '${sub.status_categoria_id_categoria_receita}')" class="btn btn-warning btn-sm" title="Editar" data-toggle="modal" data-target="#alterar_categoria_receita">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button onclick="ModalExcluirCategoriaReceita('${sub.id_categoria_receita}', '${sub.nome_categoria_receita}')" class="btn btn-danger btn-sm" title="Excluir" data-toggle="modal" data-target="#excluir_categoria_receita">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                    `;
        });

        html += `
                            </tbody>
                        </table>
                    </td>
                </tr>
            `;
      }
    });
  }

  html += `</tbody>`;
  tabela.innerHTML = html;
}

function ToggleFilhosCategoriaReceita(idLinha, icone) {
  const linha = document.getElementById(idLinha);
  if (!linha) return;

  const aberta = linha.style.display !== "none";
  linha.style.display = aberta ? "none" : "table-row";

  icone.classList.toggle("fa-chevron-right", aberta);
  icone.classList.toggle("fa-chevron-down", !aberta);
}

//#endregion


//#region Tabela MOVIMENTACAO_FINANCEIRA

function RenderizarTabelaMovFinanceira(lista) {
  const tabela = document.getElementById("tableResultMovFinanceira");
  if (!tabela) return;

  const cabecalhoHtml = `
    <thead class="thead-light" style="table-layout: fixed; width: 100%;">
      <tr>
        <th class="text-center" style="width: 10%;">ID</th>
        <th class="text-center" style="width: 10%;">Descrição</th>
        <th class="text-center" style="width: 10%;">Pessoas</th>
        <th class="text-center" style="width: 10%;">Tipo</th>
        <th class="text-center" style="width: 10%;">Categoria</th>
        <th class="text-center" style="width: 10%;">Data Venc.</th>
        <th class="text-center" style="width: 10%;">Status</th>
        <th class="text-center" style="width: 10%;">Valor</th>
        <th class="text-center" style="width: 10%;">Conciliação</th>
        <th class="text-center" style="width: 10%;">Ações</th>
      </tr>
    </thead>`;

  if (!lista || lista.length === 0) {
    tabela.innerHTML = `
      ${cabecalhoHtml}
      <tbody>
        <tr>
          <td colspan="10" class="text-center text-muted">Nenhuma movimentação financeira encontrada.</td>
        </tr>
      </tbody>`;
    return;
  }

  const linhasHtml = lista.map(item => {
    const statusId = parseInt(item.status_pagamento);

    // 1. Formatações e Elementos Visuais
    const categoriaHtml = obterHtmlCategoria(item);
    const pessoaHtml = obterHtmlPessoa(item);
    const tipoMov = obterConfigTipoMovimentacao(item.tipo_movimentacao_id_mov_financeiro);
    const statusBadgeHtml = obterBadgeStatus(statusId, item.status_pagamento_descricao);
    const conciliacaoHtml = obterHtmlConciliacao(item, statusId);
    const acoesHtml = obterHtmlAcoes(item, statusId);

    const valorFormatado = formatarMoedaDaBase(item.valor_liquido_mov_financeira);
    const spanTipoMov = `<span class="badge ${tipoMov.classeBadge} border px-2 py-1">${tipoMov.texto}</span>`;

    // 2. Montagem da Linha da Tabela
    return `
      <tr>
        <td class="align-middle text-center text-truncate">${item.id_mov_financeira}</td>
        <td class="align-middle text-center text-truncate">${item.descricao_mov_financeira}</td>
        <td class="align-middle text-center">${pessoaHtml}</td>
        <td class="align-middle text-center">${spanTipoMov}</td>
        <td class="align-middle text-center">${categoriaHtml}</td>
        <td class="align-middle text-center text-nowrap">${formatarData(item.data_vencimento_mov_financeira)}</td>
        <td class="align-middle text-center">${statusBadgeHtml}</td>
        <td class="align-middle text-center text-nowrap ${tipoMov.classeTextoValor}">
          ${tipoMov.sinalMoeda} ${valorFormatado}
        </td>
        <td class="align-middle text-center">${conciliacaoHtml}</td>
        <td class="align-middle text-center">${acoesHtml}</td>
      </tr>`;
  }).join('');

  tabela.innerHTML = `${cabecalhoHtml}<tbody>${linhasHtml}</tbody>`;
}

// ==========================================
// FUNÇÕES AUXILIARES DE SUPORTE
// ==========================================

function obterHtmlCategoria(item) {
  // Se possui dados de categoria de receita (vale para 118, 126 - Acolhimento, etc.)
  if (item.categoria_receita_id_mov_financeira) {
    const pai = item.nome_categoria_receita_pai || "Sem Pai";
    const filho = item.nome_categoria_receita || "Sem Filho";
    return `
      <div class="d-flex flex-column" style="line-height: 1.2;">
        <span class="text-muted" style="font-size: 0.75rem;">Pai: <strong>${pai}</strong></span>
        <span style="font-size: 0.85rem;">Filho: <strong>${filho}</strong></span>
        <span style="font-size: 0.85rem;">-</span>
      </div>`;
  }

  // Se possui dados de categoria de despesa
  if (item.categoria_despesa_id_mov_financeira) {
    const pai = item.nome_categoria_despesa_pai || "Sem Pai";
    const filho = item.nome_categoria_despesa || "Sem Filho";
    const centroCustos = item.nome_centro_custos || "Sem Centro de Custos";
    return `
      <div class="d-flex flex-column" style="line-height: 1.3;">
        <span class="text-muted" style="font-size: 0.75rem;">Pai: <strong>${pai}</strong></span>
        <span style="font-size: 0.85rem;">Filho: <strong>${filho}</strong></span>
        <span class="text-primary" style="font-size: 0.75rem;"><i class="bi bi-tag"></i> Centro: <strong>${centroCustos}</strong></span>
      </div>`;
  }

  return "-";
}

function obterHtmlPessoa(item) {
  const paciente = item.nome_paciente || "-";
  const pessoa = item.nome_pessoa || "-";

  // Se ambos forem vazios, exibe apenas um hífen centralizado
  if (paciente === "-" && pessoa === "-") {
    return "-";
  }

  return `
    <div class="d-flex flex-column" style="line-height: 1.2;">
      <span style="font-size: 0.80rem;">
        <i class="fas fa-user-injured text-muted"></i> Paciente: <strong>${paciente}</strong>
      </span>
      <span style="font-size: 0.80rem;">
        <i class="fas fa-user-tie text-muted"></i> Pessoa: <strong>${pessoa}</strong>
      </span>
    </div>`;
}

function obterConfigTipoMovimentacao(tipoId) {
  if (tipoId === 118) {
    return {
      classeBadge: "bg-success-subtle text-success border-success-subtle",
      classeTextoValor: "text-success font-weight-bold",
      texto: "Receita",
      sinalMoeda: "R$"
    };
  }

  // 2. Despesa (ID 119)
  if (tipoId === 119) {
    return {
      classeBadge: "bg-danger-subtle text-danger border-danger-subtle",
      classeTextoValor: "text-danger font-weight-bold",
      texto: "Despesa",
      sinalMoeda: "- R$"
    };
  }

  // 3. Acolhimento Beneficiente (ID 126 ou se o texto contiver ACOLHIMENTO)
  if (tipoId === 126) {
    return {
      classeBadge: "bg-info-subtle text-info border-info-subtle",
      classeTextoValor: "text-info font-weight-bold",
      texto: "Acolhimento Beneficiente",
      sinalMoeda: "R$"
    };
  }

  // 4. Qualquer outro tipo: usa o nome real retornado pelo banco
  return {
    classeBadge: "bg-dark-subtle text-dark border-dark-subtle",
    classeTextoValor: "text-dark font-weight-bold",
    texto: "Outro",
    sinalMoeda: "R$"
  };
}

function obterBadgeStatus(statusId, descricao) {
  const mapaClasses = {
    [MOV_FINANCEIRA_EM_ABERTO]: "bg-primary-subtle text-primary border-primary-subtle",
    [MOV_FINANCEIRA_PAGO]: "bg-success-subtle text-success border-success-subtle",
    [MOV_FINANCEIRA_VENCIDO]: "bg-danger-subtle text-danger border-danger-subtle",
    [MOV_FINANCEIRA_RECUSADO]: "bg-secondary-subtle text-secondary border-secondary-subtle"
  };

  const classe = mapaClasses[statusId] || "bg-dark-subtle text-dark border-dark-subtle";
  return `<span class="badge ${classe} border px-2 py-1">${descricao}</span>`;
}

function obterHtmlConciliacao(item, statusId) {
  if (statusId !== MOV_FINANCEIRA_PAGO) {
    return `<span class="text-muted">-</span>`;
  }

  const situacaoTexto = MostrarSituacao(item.conciliacao_mov_financeira);
  const isChecked = item.conciliacao_mov_financeira === MOV_FINANCEIRA_CONCILIADA ? 'checked' : '';

  return `
    <div class="custom-control custom-switch">
      <input onclick="AlterarStatusConciliacaoMovFinanceira(${item.id_mov_financeira}, ${item.conciliacao_mov_financeira})" 
        onchange="document.getElementById('labelSwitch${item.id_mov_financeira}').innerText = this.checked ? 'Conciliado' : 'Não conciliado'"
        type="checkbox" class="custom-control-input" 
        id="customSwitch${item.id_mov_financeira}" 
        data-current-status="${item.conciliacao_mov_financeira}" 
        ${isChecked}>
      <label class="custom-control-label" id="labelSwitch${item.id_mov_financeira}" for="customSwitch${item.id_mov_financeira}">${situacaoTexto}</label>
    </div>`;
}

function obterHtmlAcoes(item, statusId) {


  let botoes = [];

  if (statusId === MOV_FINANCEIRA_EM_ABERTO || statusId === MOV_FINANCEIRA_VENCIDO) {
    botoes.push(`
      <button onclick="ModalBaixarMovFinanceira(
      '${item.id_mov_financeira}', 
      '${item.forma_pagamento_id_mov_financeira}', 
      '${item.descricao_mov_financeira}', 
      '${item.valor_liquido_mov_financeira}', 
      '${item.tipo_movimentacao}', 
      '${item.data_vencimento_mov_financeira}', 
      '${item.status_pagamento_descricao}', 
      '${item.nome_paciente}', 
      '${item.nome_pessoa}')"
              class="btn bg-success-subtle text-success border-success-subtle btn-sm" title="Confirmar Pagamento" data-toggle="modal" data-target="#baixa_mov_financeira">
        <i class="fas fa-check"></i>
      </button>`);

    botoes.push(`
      <button onclick="ModalCancelarMovFinanceira(
      '${item.id_mov_financeira}', 
      '${item.descricao_mov_financeira}', 
      '${item.valor_liquido_mov_financeira}', 
      '${item.tipo_movimentacao}', 
      '${item.data_vencimento_mov_financeira}', 
      '${item.status_pagamento_descricao}', 
      '${item.nome_paciente}', 
      '${item.nome_pessoa}')" 
              class="btn bg-danger-subtle text-danger border-danger-subtle btn-sm" title="Recusar Movimentação" data-toggle="modal" data-target="#cancelar_mov_financeira">
        <i class="fas fa-ban"></i>
      </button>`);

    botoes.push(`
      <button onclick="ModalAlterarMovFinanceira(
      '${item.id_mov_financeira}', 
      '${item.conta_id_mov_financeira}', 
      '${item.data_vencimento_mov_financeira}', 
      '${item.valor_liquido_mov_financeira}', 
      '${item.tipo_movimentacao_id_mov_financeiro}', 
      '${item.categoria_receita_id_mov_financeira}', 
      '${item.categoria_despesa_id_mov_financeira}', 
      '${item.paciente_id_mov_financeira}', 
      '${item.nome_paciente}',
      '${item.pessoa_id_mov_financeira}', 
      '${item.descricao_mov_financeira}',
      '${item.id_cobranca_paciente || ''}',
      '${item.tipo_movimentacao || ''}',
      '${item.nome_categoria_receita || ''}',
      '${item.nome_centro_custos || ''}'
      )" 
              class="btn bg-warning-subtle text-warning border-warning-subtle btn-sm" title="Editar" data-toggle="modal" data-target="#alterar_mov_financeira">
        <i class="fas fa-edit"></i>
      </button>`);

  } else if (statusId === MOV_FINANCEIRA_RECUSADO) {
    botoes.push(`
      <button onclick="ModalRestaurarMovFinanceira(
      '${item.id_mov_financeira}', 
      '${item.descricao_mov_financeira}', 
      '${item.valor_liquido_mov_financeira}', 
      '${item.tipo_movimentacao}', 
      '${item.motivo_cancelamento_mov_financeira}', 
      '${item.data_cancelamento_mov_financeira}', 
      '${item.nome_paciente}', 
      '${item.nome_pessoa}')"
              class="btn bg-info-subtle text-info border-info-subtle btn-sm" title="Restaurar Movimentação" data-toggle="modal" data-target="#restaurar_mov_financeira">
        <i class="fas fa-undo"></i>
      </button>`);

  } else if (statusId === MOV_FINANCEIRA_PAGO) {
    botoes.push(`
      <button onclick="ModalEstornarMovFinanceira(
      '${item.id_mov_financeira}', 
      '${item.descricao_mov_financeira}', 
      '${item.valor_liquido_mov_financeira}', 
      '${item.tipo_movimentacao}', 
      '${item.data_pagamento_mov_financeira}', 
      '${item.status_pagamento_descricao}', 
      '${item.nome_paciente}', 
      '${item.nome_pessoa}')" 
              class="btn bg-secondary-subtle text-secondary border-secondary-subtle btn-sm" title="Estornar Pagamento" data-toggle="modal" data-target="#estornar_mov_financeira">
        <i class="fas fa-history"></i>
      </button>`);
  }

  // BOTÃO DE VISUALIZAÇÃO — sempre presente, independe do status
  botoes.push(`
    <button onclick="ModalVisualizarMovFinanceira(
                      '${item.id_mov_financeira || ''}', 
                      '${item.descricao_mov_financeira || ''}', 
                      '${item.valor_liquido_mov_financeira || 0}', 
                      '${item.tipo_movimentacao || ''}', 
                      '${item.nome_categoria_receita || ''}', 
                      '${item.forma_pg_movimentacao || ''}', 
                      '${item.nome_conta || ''}', 
                      '${item.nome_centro_custos || ''}', 
                      '${item.data_emissao_mov_financeira || ''}', 
                      '${item.data_vencimento_mov_financeira || ''}', 
                      '${item.data_pagamento_mov_financeira || ''}', 
                      '${item.data_estorno_mov_financeira || ''}', 
                      '${item.data_cancelamento_mov_financeira || ''}', 
                      '${item.status_pagamento_descricao || ''}', 
                      '${item.nome_paciente || ''}', 
                      '${item.nome_pessoa || ''}', 
                      '${item.nome_usuario || ''}', 
                      '${item.motivo_estorno_mov_financeira || ''}', 
                      '${item.motivo_cancelamento_mov_financeira || ''}',
                      '${item.nome_usuario_baixa || ''}',
                      '${item.nome_usuario_cancelamento || ''}',
                      '${item.nome_usuario_estorno || ''}')" 
            class="btn bg-primary-subtle text-primary border-primary-subtle btn-sm" title="Visualizar Detalhes" data-toggle="modal" data-target="#visualizar_mov_financeira">
      <i class="fas fa-eye"></i>
    </button>`);

  return botoes.join(' ');
}

function MostrarSituacao(sit) {
  var situacoTexto = "";

  switch (sit) {
    case MOV_FINANCEIRA_CONCILIADA:
      situacoTexto = "Conciliado";
      break;

    case MOV_FINANCEIRA_NAO_CONCILIADA:
      situacoTexto = "Não conciliado";
      break;
  }
  return situacoTexto;
}


//#endregion

// --- FUNÇÕES AUXILIARES SIMPLES ---
//const formatarMoeda = (val) => parseFloat(val || 0).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
//const formatarData = (dt) => dt ? dt.split('-').reverse().join('/') : '-';


// --- RENDERIZAR TABELA DE PLANOS (PAI) ---
function RenderizarTabelaPlanoFinanceiro(listaPlanos) {
  const tbody = document.getElementById("tableResultPlanoFinanceiro");
  if (!tbody) return;

  if (!listaPlanos || listaPlanos.length === 0) {
    tbody.innerHTML = `<tr><td colspan="8" class="text-center text-muted py-3">Nenhum plano cadastrado.</td></tr>`;
    return;
  }

  let html = '';

  listaPlanos.forEach(plano => {
    // 1. Extrai o array de parcelas e a primeira parcela
    const parcelas = plano.parcelas || [];
    const p0 = parcelas[0] || {};

    // 2. Métricas e contadores das parcelas
    const isAB = parseInt(p0.tipo_movimentacao_id_mov_financeiro) === ACOLHIMENTO_BENEFICIENTE;
    const rotuloSaldo = isAB ? 'A pagar' : 'A receber';
    const saldoDevedor = parseInt(p0.saldo_devedor_plano ?? plano.saldo_em_aberto ?? 0, 10);
    const totalPago = parseInt(p0.total_pago_plano ?? 0, 10);
    const qtdAbertas = parseInt(p0.qtd_parcelas_abertas ?? 0, 10);
    const qtdPagas = parseInt(p0.qtd_parcelas_pagas ?? 0, 10);
    const qtdCanceladas = parseInt(p0.qtd_parcelas_canceladas ?? 0, 10);

    // 3. Cálculo do valor total vigente (soma das parcelas não canceladas) e desconto
    const valorDesconto = parseInt(p0.valor_desconto_plano_financeiro || 0, 10);

    const valorSomaParcelas = parcelas.reduce((soma, mov) => {
      const status = (mov.status_mov_financeira || '').toUpperCase();
      if (status === 'CANCELADO') return soma;
      return soma + (parseInt(mov.valor_liquido_mov_financeira, 10) || 0);
    }, 0);

    // 4. Validação dos estados do plano
    const statusUpper = (plano.status_plano || '').toUpperCase();
    const isCancelado = statusUpper === 'CANCELADO';
    const isQuitado = statusUpper === 'QUITADO';
    const jaRenegociado = plano.plano_renegociado_para !== null && plano.plano_renegociado_para !== undefined;

    const temPaga = qtdPagas > 0;
    const temCancelada = qtdCanceladas > 0;
    const temAberto = qtdAbertas > 0;

    // 5. Regras de permissão dos botões
    const podeAlterarCompleto = !isCancelado && !jaRenegociado && !isQuitado && !temPaga && !temCancelada;
    const podeAlterarRestrito = !isCancelado && !jaRenegociado && !isQuitado && (temPaga || temCancelada);
    const podeRenegociar = !isCancelado && !jaRenegociado && temAberto;
    const podeCancelar = !isCancelado && !jaRenegociado && temAberto;
    const podeRestaurar = isCancelado;

    // 6. Montagem dos botões de ação
    let acoesHtml = '';

    if (podeAlterarCompleto) {
      acoesHtml += `
        <button type="button" 
                onclick="ModalAlterarPlanoFinanceiroCompleto(
                  '${plano.id_plano_financeiro}', 
                  '${plano.nome_paciente}', 
                  '${plano.descricao_plano_financeiro}', 
                   ${p0.conta_id_mov_financeira}, 
                   ${p0.tipo_movimentacao_id_mov_financeiro}, 
                  '${plano.data_inicio_plano_financeiro}', 
                  '${p0.qtd_parcelas_plano_financeiro}', 
                  '${plano.valor_total_plano_financeiro}', 
                   ${p0.valor_desconto_plano_financeiro},
                   ${p0.pessoa_id_mov_financeira}
                )"
                class="btn btn-outline-primary btn-xs mr-1" 
                data-toggle="modal" 
                data-target="#alterar_plano_financeiro"
                title="Alterar Plano Completo">
          <i class="fas fa-edit"></i>
        </button>`;
    }

    if (podeAlterarRestrito) {
      acoesHtml += `
        <button type="button" 
                onclick="ModalAlterarPlanoFinanceiroRestrito(
                  '${plano.id_plano_financeiro}', 
                  '${plano.nome_paciente}', 
                  '${plano.descricao_plano_financeiro}', 
                   ${p0.conta_id_proximo_aberto}, 
                   ${p0.pessoa_id_proximo_aberto}, 
                  '${p0.proxima_data_vencimento_aberto}'
                )" 
                class="btn btn-outline-warning btn-xs mr-1" 
                data-toggle="modal" 
                data-target="#alterar_plano_financeiro_restrito" 
                title="Editar Plano Parcial (Possui baixas/cancelamentos)">
          <i class="fas fa-edit"></i>
        </button>`;
    }

    if (podeRenegociar) {
      acoesHtml += `
        <button type="button" 
                onclick="ModalRenegociarPlanoFinanceiro(
                    ${plano.id_plano_financeiro}, 
                    ${plano.id_paciente}, 
                    '${plano.nome_paciente}', 
                    ${p0.total_pago_plano}, 
                    ${p0.saldo_devedor_plano}, 
                    ${p0.qtd_parcelas_abertas},
                    ${p0.conta_id_mov_financeira},
                    ${p0.tipo_movimentacao_id_mov_financeiro},
                    ${p0.pessoa_id_mov_financeira},
                    ${p0.valor_desconto_plano_financeiro})" 
                class="btn btn-outline-warning btn-xs mr-1" 
                title="Renegociar">
          <i class="fas fa-handshake"></i>
        </button>`;
    }

    if (podeCancelar) {
      acoesHtml += `
        <button type="button" 
                onclick="ModalCancelarPlanoFinanceiro(
                ${plano.id_plano_financeiro}, 
                ${plano.id_paciente}, 
                '${plano.nome_paciente}', 
                ${saldoDevedor}, 
                ${qtdAbertas})" 
                class="btn btn-outline-danger btn-xs mr-1" 
                data-toggle="modal"
                data-target="#cancelar_plano_financeiro" 
                title="Cancelar">
          <i class="fas fa-ban"></i>
        </button>`;
    }

    if (podeRestaurar) {
      acoesHtml += `
        <button type="button" 
                onclick="ModalRestaurarPlanoFinanceiro(
                ${plano.id_plano_financeiro}, 
                ${plano.id_paciente}, 
                '${plano.nome_paciente}', 
                '${plano.descricao_plano_financeiro}')" 
                class="btn btn-outline-success btn-xs mr-1" data-toggle="modal" data-target="#restaurar_plano_financeiro" title="Restaurar Plano">
          <i class="fas fa-undo"></i>
        </button>`;
    }

    acoesHtml += `
        <button type="button"
                onclick="ModalVisualizarPlanoFinanceiro(
                '${plano.id_plano_financeiro}', 
                '${plano.nome_paciente}', 
                '${plano.descricao_plano_financeiro}', 
                '${plano.valor_total_plano_financeiro}', 
                '${p0.total_pago_plano || 0}', 
                '${p0.saldo_devedor_plano || 0}', 
                '${plano.status_plano}', 
                '${plano.data_inicio_plano_financeiro}',
                '${p0.qtd_parcelas_plano_financeiro}', 
                '${qtdPagas}', 
                '${qtdAbertas}', 
                '${plano.plano_renegociado_para}', 
                '${plano.plano_origem_id}')" 
                class="btn btn-outline-info btn-xs mr-1" data-toggle="modal" data-target="#visualizar_plano_financeiro" title="Visualizar Detalhes e Indicadores">
          <i class="fas fa-eye"></i>
        </button>`;

    // 7. Renderização da linha do plano na tabela
    html += `
        <tr>
          <td class="text-center">
            <button type="button" class="btn-expand" onclick="toggleDetalhes(this, ${plano.id_plano_financeiro})">
              <i class="fas fa-chevron-right"></i>
            </button>
          </td>
          <td><strong>#${plano.id_plano_financeiro}</strong></td>
          <td>${plano.nome_paciente}</td>
          <td>${plano.descricao_plano_financeiro || 'Sem descrição'}</td>
          <td>${formatarData(plano.data_inicio_plano_financeiro)}</td>

          <td class="text-center">
            <span class="badge ${isCancelado ? 'badge-danger' : (jaRenegociado ? 'badge-secondary' : (isQuitado ? 'badge-success' : 'badge-info'))}">
              ${plano.status_plano}
            </span>
          </td>

          <td class="text-right">
            <strong class="d-block ${isAB ? 'text-danger' : 'text-success'}" style="font-size: 1.05rem;">
            R$ ${formatarMoedaDaBase(valorSomaParcelas)}
            </strong>
            <small class="text-muted d-block">
              ${valorDesconto > 0 ? `(Desc. ${formatarMoedaDaBase(valorDesconto)}) ` : ''} |
              Pago: ${formatarMoedaDaBase(totalPago)} |
              ${rotuloSaldo}: ${formatarMoedaDaBase(saldoDevedor)}
            </small>
          </td>

          <td class="text-center">${acoesHtml}</td>
        </tr>
        <tr class="tr-detalhe" id="detalhe-${plano.id_plano_financeiro}" style="display:none;">
          <td colspan="8" class="p-3">
            <div class="card card-body bg-white mb-0 p-2 border">
              <h6 class="font-weight-bold text-secondary mb-2">
                <i class="fas fa-list-ol mr-1"></i> Parcelas do Plano #${plano.id_plano_financeiro}
              </h6>

              <table class="table table-sm table-striped border mb-0">
                <thead>
                  <tr class="bg-light">
                    <th style="width: 60px;">Nº</th>
                    <th>Vencimento</th>
                    <th>Valor</th>
                    <th class="text-center">Conta bancária</th>
                    <th class="text-center">Pessoa</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Conciliação</th>
                    <th style="width: 100px;" class="text-center">Ações</th>
                  </tr>
                </thead>
                <tbody id="tbodyParcelas-${plano.id_plano_financeiro}"></tbody>
              </table>

            </div>
          </td>
        </tr>`;
  });

  tbody.innerHTML = html;

  // 8. Renderiza as sub-tabelas de parcelas
  listaPlanos.forEach(plano => {
    if (typeof RenderizarParcelas === 'function') {
      RenderizarParcelas(plano.id_plano_financeiro, plano.parcelas);
    }
  });
}

// --- MOSTRAR / ESCONDER (sem buscar dado nenhum) ---
function toggleDetalhes(btn, idPlano) {
  const tr = document.getElementById(`detalhe-${idPlano}`);
  const icon = btn.querySelector('i');
  const vaiAbrir = tr.style.display !== 'table-row';

  tr.style.display = vaiAbrir ? 'table-row' : 'none';
  icon.classList.toggle('fa-chevron-right', !vaiAbrir);
  icon.classList.toggle('fa-chevron-down', vaiAbrir);
}

// --- RENDERIZAR SUBITENS (PARCELAS) ---
function RenderizarParcelas(idPlano, parcelas) {

  console.log(parcelas[0])

  const tbody = document.getElementById(`tbodyParcelas-${idPlano}`);
  if (!tbody) return;

  if (!parcelas || parcelas.length === 0) {
    tbody.innerHTML = `<tr><td colspan="7" class="text-center text-muted">Nenhuma parcela encontrada.</td></tr>`;
    return;
  }

  let html = '';

  const STATUS_TEXTO_PARA_ID = {
    'Em Aberto': MOV_FINANCEIRA_EM_ABERTO,
    'Pago': MOV_FINANCEIRA_PAGO,
    'Vencido': MOV_FINANCEIRA_VENCIDO,
    'Cancelado': MOV_FINANCEIRA_RECUSADO
  };

  parcelas.forEach((mov, index) => {
    const status = mov.status_parcela;

    const badgeClass = {
      'Pago': 'badge-success',
      'Em Aberto': 'badge-warning',
      'Vencido': 'badge-danger',
      'Cancelado': 'badge-secondary',
      'Estornado': 'badge-dark'
    }[status] || 'badge-secondary';

    const statusId = mov.status_pagamento ?? STATUS_TEXTO_PARA_ID[status];

    const pessoaTexto = mov.nome_pessoa || "-";

    const isAB = parseInt(mov.tipo_movimentacao_id_mov_financeiro) === ACOLHIMENTO_BENEFICIENTE;
    const marcadorAB = isAB
      ? `<i class="fas fa-hand-holding-heart text-info ml-1" title="Despesa — Acolhimento Beneficente"></i>`
      : '';

    html += `
        <tr>
          <td><strong>${index + 1}ª</strong></td>
          <td>${formatarData(mov.data_vencimento_mov_financeira)}</td>
          <td>R$ ${formatarMoedaDaBase(mov.valor_liquido_mov_financeira)}</td>
          <td class="text-center">${mov.nome_conta}</td>
          <td class="text-center">${pessoaTexto}</td>
          <td class="text-center">
            <span class="badge ${badgeClass}">${status}</span>${marcadorAB}
          </td>
          <td class="text-center">
            ${obterHtmlConciliacao(mov, statusId)}
          </td>
          <td class="text-center">
            ${obterHtmlAcoes(mov, statusId)}
          </td>
        </tr>`;
  });

  tbody.innerHTML = html;
}


// FECHAMENTO_FINANCEIRO

function RenderizarTabelaResumoFechamentoFinanceiro(dadosEntrada) {
  const tbody = $('#tabelaHistorico');

  // Se vier o objeto completo da API, extrai a lista interna
  const dadosFechamento = Array.isArray(dadosEntrada)
    ? dadosEntrada
    : (dadosEntrada.dados || dadosEntrada.result || []);

  if (!dadosFechamento || !dadosFechamento.length) {
    tbody.html('<tr><td colspan="6" class="text-center text-muted">Nenhum registro encontrado.</td></tr>');
    return;
  }

  tbody.html(dadosFechamento.map(item => {
    const isFechado = Number(item.status_fechamento_financeiro) === 1;
    const badgeClass = isFechado ? 'badge-success' : 'badge-warning text-dark';
    const periodo = `${item.nome_mes}/${item.valor_ano}`;

    let botoes = '';

    if (isFechado) {
      botoes += `<button class="btn btn-sm btn-outline-danger" title="Reabrir Período"
                      onclick="ModalReabrirFechamentoPeriodo(${item.id_fechamento_financeiro}, ${item.mes_fechamento_financeiro}, ${item.ano_fechamento_financeiro}, '${periodo}')">
                  <i class="fas fa-unlock"></i> Reabrir
                 </button>`;
    }

    const temReaberturaAnterior = !!item.data_reabertura_fechamento_financeiro;
    const alertaAuditoria = temReaberturaAnterior
      ? `<i class="fas fa-info-circle text-info ml-1" title="Este período possui histórico de reabertura"></i>`
      : '';

    return `<tr>
            <td class="font-weight-bold text-dark">${periodo} ${alertaAuditoria}</td>
            <td>${item.data_fechamento_financeiro}</td>
            <td><i class="far fa-user text-muted mr-1"></i>${item.nome_usuario}</td>
            <td class="font-weight-bold text-primary">${formatarMoedaDaBase(item.saldo_consolidado_fechamento_financeiro)}</td>
            <td class="text-center"><span class="badge ${badgeClass} px-2 py-1">${isFechado ? 'Fechado' : 'Reaberto'}</span></td>
            <td class="text-right">${botoes}</td>
        </tr>`;
  }).join(''));
}

function PreencherIndicadoresFechamentoFinanceiro(objDados) {
  // 1. Extrai dados do retorno da API
  const dados = objDados.result || objDados;
  const resumo = dados.resumo || {};
  const fechamento = dados.fechamento_existente || null;

  // 2. Converte valores monetários (divide por 100 conforme sua regra)
  const receita = (Number(resumo.total_receitas) || 0);
  const despesa = (Number(resumo.total_despesas) || 0);
  const saldo = receita - despesa;

  // 3. Preenche os indicadores do Passo 2 (Checklist)
  if (document.getElementById('qtdNaoConciliados')) {
    document.getElementById('qtdNaoConciliados').innerText = resumo.qtd_pagos_nao_conciliados || 0;
  }
  if (document.getElementById('qtdEmAberto')) {
    document.getElementById('qtdEmAberto').innerText = resumo.qtd_em_aberto || 0;
  }

  // 4. Preenche os valores do Passo 3 (Resumo Consolidado)
  if (document.getElementById('valorRecebido')) {
    document.getElementById('valorRecebido').innerText = formatarMoedaDaBase(receita);
  }
  if (document.getElementById('valorPago')) {
    document.getElementById('valorPago').innerText = formatarMoedaDaBase(despesa);
  }
  if (document.getElementById('valorSaldo')) {
    document.getElementById('valorSaldo').innerText = formatarMoedaDaBase(saldo);
  }

  // 5. Desbloqueia visualmente os quadros dos passos 2 e 3
  document.getElementById('passo2')?.classList.remove('locked');
  document.getElementById('passo3')?.classList.remove('locked');

  // 6. Define se o período está EFETIVAMENTE fechado (status 1)
  const jaFechado = fechamento !== null && Number(fechamento.status_fechamento_financeiro) === 1;

  const btnFechamento = document.getElementById('btnEfetuarFechamento');
  if (btnFechamento) {
    if (jaFechado) {
      btnFechamento.disabled = true;
      btnFechamento.style.display = 'none';
      Mensagem(`Atenção: Este período já foi fechado por ${fechamento.nome_usuario}.`, COR_MSG_ATENCAO);
    } else {
      // Libera o botão se não houver registro ou se o status for 0 (reaberto)
      btnFechamento.disabled = false;
      btnFechamento.style.display = 'inline-block';
    }
  }
}

function RenderizarListaNaoConciliadosFechamentoFinanceiro(lista) {
  const tbody = $('#tabelaNaoConciliados');
  if (!lista.length) {
    tbody.html('<tr><td colspan="7" class="text-center text-muted">Nenhum lançamento encontrado.</td></tr>');
    return;
  }
  tbody.html(lista.map(item => {
    const tipo = Number(item.tipo_movimentacao_id_mov_financeiro) === TIPO_ENTRADA_RECEITA ? 'Entrada' : 'Saída';
    return `<tr>
            <td>${tipo}</td>
            <td>${item.descricao_mov_financeira || '-'}</td>
            <td>${item.nome_pessoa || '-'}</td>
            <td>${item.nome_paciente || '-'}</td>
            <td>${formatarMoedaDaBase(item.valor_liquido_mov_financeira)}</td>
            <td>${item.data_vencimento_mov_financeira}</td>
            <td>${item.data_pagamento_mov_financeira}</td>
        </tr>`;
  }).join(''));
}

function RenderizarListaEmAbertoFechamentoFinanceiro(lista) {
  const tbody = $('#tabelaEmAberto');
  if (!lista.length) {
    tbody.html('<tr><td colspan="6" class="text-center text-muted">Nenhum título encontrado.</td></tr>');
    return;
  }
  tbody.html(lista.map(item => {
    const tipo = Number(item.tipo_movimentacao_id_mov_financeiro) === TIPO_ENTRADA_RECEITA ? 'Entrada' : 'Saída';
    return `<tr>
            <td>${tipo}</td>
            <td>${item.descricao_mov_financeira || '-'}</td>
            <td>${item.nome_pessoa || '-'}</td>
            <td>${item.nome_paciente || '-'}</td>
            <td>${formatarMoedaDaBase(item.valor_liquido_mov_financeira)}</td>
            <td>${item.data_vencimento_mov_financeira}</td>
        </tr>`;
  }).join(''));
}



//#endregion fechamento_financeiro

// --- EXPANDIR / RECOLHER SUBITENS ---
function toggleDetalhes(btn, idPlano) {
  const trDetalhe = document.getElementById(`detalhe-${idPlano}`);
  const icone = btn.querySelector('i');

  const estaVisivel = trDetalhe.style.display === 'table-row';

  trDetalhe.style.display = estaVisivel ? 'none' : 'table-row';
  icone.className = estaVisivel ? 'fas fa-chevron-right' : 'fas fa-chevron-down';

  // Carrega as parcelas apenas na primeira vez que expande
  if (!estaVisivel && !trDetalhe.dataset.carregado) {
    trDetalhe.dataset.carregado = "1";
    // Exemplo de chamada da API para carregar as parcelas:
    // CarregarParcelasAPI(idPlano).then(parcelas => RenderizarParcelas(idPlano, parcelas));
  }
}


//#region Tabela PESSOAS

function RenderizarTabelaPessoa(lista) {
  //listaContas = lista
  const tabela = document.getElementById("tabela_pessoa");

  let html = `
    < thead class= "thead-light" >
    <tr>
      <th>ID</th>
      <th>Nome</th>
      <th>Tipo</th>
      <th>cpf ou cnpj</th>
      <th>Endereço</th>
      <th>Profissão</th>
      <th class="text-center">Ações</th>
    </tr>
            </thead >
      <tbody>
        `;

  // 1. Verifica se a lista está vazia ou nula
  if (!lista || lista.length === 0) {
    html += `
            <tr>
                <td colspan="4" class="text-center text-muted">Nenhuma conta cadastrada.</td>
            </tr>
        `;
  } else {
    lista.forEach(item => {



      html += `
                <tr>
                    <td>${item.id_pessoa}</td>
                    <td>${item.nome_pessoa}</td>
                    <td>${item.item_tipo_pessoa}</td>
                    
                    <td >${item.cpf_cnpj_pessoa}</td>
                    
                    <td >${item.rua_endereco}</td>
                    <td >${item.item_profissao_pessoa}</td>

                    <td class="text-center">
                      
                        <button onclick="ModalAlterarPessoa(${item.id_pessoa},'${item.nome_pessoa}','${item.email_pessoa}','${item.data_nascimento_pessoa}','${item.cpf_cnpj_pessoa}','${item.rg_pessoa}','${item.telefone_pessoa}','${item.num_certificado_profissional_pessoa}',${item.tipo_pessoa_id_pessoa},${item.sexo_pessoa_id_pessoa},${item.profissao_id_pessoa},'${item.cep_endereco}','${item.rua_endereco}','${item.bairro_endereco}','${item.sigla_estado}','${item.cidade}')" class="btn btn-warning btn-sm" title="Editar" data-toggle="modal" data-target="#alterar_pessoa">
                          <i class="fas fa-edit"></i>
                        </button>

                        <button onclick="ModalExcluirPessoa(${item.id_pessoa},'${item.nome_pessoa}')" class="btn btn-danger btn-sm" title="Excluir" data-toggle="modal" data-target="#excluir_pessoa">
                          <i class="fas fa-trash"></i>
                        </button>
                  
                    </td>
                </tr>
            `;
    });
  }

  html += `</tbody>`;
  tabela.innerHTML = html;
}
//#endregion


//#region Tabela ALIMENTO

function RenderizarTabelaAlimento(lista) {
  listaAlimento = lista
  const tabela = document.getElementById("tableResultAlimento");

  let html = `
    < thead class= "thead-light" >
    <tr>
      <th>ID</th>
      <th>Nome do alimento</th>
      <th>Categoria</th>
      <th class="text-center">Und. de medida</th>
      <th class="text-right">Valor de referência</th>
      <th class="text-center">Ações</th>
    </tr>
            </thead >
      <tbody>
        `;

  // 1. Verifica se a lista está vazia ou nula
  if (!listaAlimento || listaAlimento.length === 0) {
    html += `
            <tr>
                <td colspan="12" class="text-center text-muted">Nenhum alimento cadastrado.</td>
            </tr>
        `;
  } else {
    listaAlimento.forEach(item => {

      valor_referencia = formatarMoedaDaBase(item.valor_referencia_alimento)

      html += `
                <tr>
                    <td>${item.id_alimento}</td>
                    <td>${item.nome_alimento}</td>
                    <td>${item.categoria_alimento}</td>
                    
                    <td class="text-center">${item.und_medida}</td>
                    
                    <td class="text-right">${valor_referencia}</td>

                    <td class="text-center">
                      
                        <button onclick="ModalAlterarAlimento(${item.id_alimento},'${item.nome_alimento}',${item.valor_referencia_alimento},${item.categoria_alimento_id_alimento},${item.und_medida_id_alimento})" class="btn btn-warning btn-sm" title="Editar" data-toggle="modal" data-target="#alterar_alimento">
                          <i class="fas fa-edit"></i>
                        </button>

                        <button onclick="ModalExcluirAlimento(${item.id_alimento},'${item.nome_alimento}')" class="btn btn-danger btn-sm" title="Excluir" data-toggle="modal" data-target="#excluir_alimento">
                          <i class="fas fa-trash"></i>
                        </button>
                  
                    </td>
                </tr>
            `;
    });
  }

  html += `</tbody>`;
  tabela.innerHTML = html;
}
//#endregion


//#region CADASTRO_MEDICAMENTO
// Monta as <option> a partir de uma lista de tb_dominio_item
function montarOptionsDominio(lista) {
  let options = '<option value="">Selecione...</option>';
  for (const item of lista) {
    options += `<option value="${item.id_dominio_item}">${EscapeHtml(item.valor_dominio_item)}</option>`;
  }
  return options;
}


function AdicionarLinhaComposicao(containerId = 'containerComposicao', dados = null) {
  const container = document.getElementById(containerId);
  if (!container) {
    console.error(`Container "${containerId}" não encontrado`);
    return;
  }

  const linha = document.createElement('div');
  linha.className = 'row linha-composicao align-items-center mb-2 p-2 bg-white rounded border shadow-sm';

  let optionsUnidade = "<option value=''>Medida</option>";
  LISTA_UNIDADE_CONCENTRACAO.forEach(item => {
    optionsUnidade += `<option value="${item.id_dominio_item}">${item.valor_dominio_item}</option>`;
  });

  let optionsSubstancia = "<option value=''>Selecione a substância...</option>";
  LISTA_PRINCIPIO_ATIVO.forEach(item => {
    optionsSubstancia += `<option value="${item.id_dominio_item}">${item.valor_dominio_item}</option>`;
  });

  linha.innerHTML = `
    <div class="col-md-6 col-12 mb-2 mb-md-0">
      <select class="form-control obg form-control-sm sel-principio-ativo">
        ${optionsSubstancia}
      </select>
    </div>

    <div class="col-md-5 col-10 mb-2 mb-md-0">
      <div class="input-group input-group-sm">
        <input type="number" step="any" class="form-control obg txt-qtd-composicao" placeholder="Qtd (ex: 500)">
        <div class="input-group-append">
          <select class="form-control obg form-control-sm sel-und-composicao border-left-0 rounded-right bg-light text-secondary font-weight-bold style-select-medida">
            ${optionsUnidade}
          </select>
        </div>
      </div>
    </div>

    <div class="col-md-1 col-2 text-center">
      <button type="button" class="btn btn-sm btn-outline-danger btn-block" onclick="RemoverLinhaComposicao(this)" title="Remover componente">
        <i class="fas fa-trash-alt"></i>
      </button>
    </div>
  `;

  container.appendChild(linha);

  if (dados) {
    linha.querySelector('.sel-principio-ativo').value = String(dados.principio_ativo_id ?? '');
    linha.querySelector('.txt-qtd-composicao').value = dados.qtd ?? '';
    linha.querySelector('.sel-und-composicao').value = String(dados.und_medida_id ?? '');
  }
}


// 3. Remove a linha selecionada
function RemoverLinhaComposicao(botao) {
  const linha = botao.closest('.linha-composicao');
  if (linha) linha.remove();
}

// 4. Limpa todas as linhas de composição
function LimparComposicao() {
  const container = document.getElementById('containerComposicao');
  if (container) container.innerHTML = '';
}

function RenderizarTabelaMedicamento(lista) {

  const listaMedicamento = lista;

  const tabela = document.getElementById("tableResultMedicamento");

  let html = `
    <thead class="thead-light">
      <tr>
        <th>ID</th>
        <th>Medicamento / Composição</th> <!-- Cabeçalho alterado -->
        <th>Unidade base de estoque</th>
        <th>Tipo/Categoria</th>
        <th class="text-center">Controlado?</th>
        <th class="text-right">Valor de Referência</th>
        <th class="text-center">Ações</th>
      </tr>
    </thead>
    <tbody>
  `;

  if (!listaMedicamento || listaMedicamento.length === 0) {
    html += `
      <tr>
          <td colspan="6" class="text-center text-muted">Nenhum medicamento encontrado.</td>
      </tr>
    `;
  } else {
    listaMedicamento.forEach(item => {
      const valor_referencia = formatarMoedaDaBase(item.valor_referencia_medicamento);

      // Tratamento para exibir a composição elegantemente
      let stringComposicao = "";
      if (item.composicao_formatada) {
        // Ex: <small class="text-muted d-block">Paracetamol 500 mg, Cafeína 50 mg</small>
        stringComposicao = `<small class="text-muted d-block" style="line-height: 1.2; margin-top: 2px;">
                                <i class="fas fa-flask mr-1"></i>${item.composicao_formatada}
                              </small>`;
      } else {
        stringComposicao = `<small class="text-muted d-block" style="line-height: 1.2; margin-top: 2px;">
                                <i class="fas fa-flask mr-1"></i>Sem composição cadastrada
                              </small>`;
      }

      html += `
        <tr>
            <td class="align-middle">${item.id_medicamento}</td>
            
            <!-- Coluna Nome + Composição -->
            <td class="align-middle">
                <strong>${item.nome_medicamento}</strong>
                ${stringComposicao}
            </td>
            
            <td class="align-middle">${item.item_und_base_estoque}</td>

            <td class="align-middle">${item.tipo_medicamento}</td>
            
            <td class="text-center align-middle">
              ${item.medicamento_controlado === 1 ? '<span class="badge badge-danger">SIM</span>' : '<span class="badge badge-success">NÃO</span>'}
            </td>

            <td class="text-right align-middle">${valor_referencia}</td>

            <td class="text-center align-middle">
                <button onclick="ModalAlterarMedicamento(${item.id_medicamento}, '${item.nome_medicamento}', ${item.valor_referencia_medicamento}, ${item.tipo_medicamento_id_medicamento}, ${item.medicamento_controlado}, ${item.nivel_controle_medicamento_id_medicamento}, '${item.composicao_ids || ''}',  ${item.und_base_estoque_id_medicamento})" class="btn btn-warning btn-sm" title="Editar" data-toggle="modal" data-target="#alterar_medicamento">
                  <i class="fas fa-edit"></i>
                </button>

                <button onclick="ModalExcluirMedicamento(${item.id_medicamento},'${item.nome_medicamento}')" class="btn btn-danger btn-sm" title="Excluir" data-toggle="modal" data-target="#excluir_medicamento">
                  <i class="fas fa-trash"></i>
                </button>
            </td>
        </tr>
      `;
    });
  }

  html += `</tbody>`;
  tabela.innerHTML = html;
}


//#endregion


//#region Tabela RECEITA_MEDICA

function RenderizarTabelaReceitaMedica(lista) {

  const listaReceitaMedica = lista

  const tabela = document.getElementById("tableResultReceitaMedica");

  console.log("lista" + listaReceitaMedica)

  let html = `
    < thead class= "thead-light" >
    <tr>
      <th>ID</th>
      <th>Nome do paciente</th>
      <th>Médico</th>
      <th>Tipo receituário</th>
      <th>Status</th>
      <th class="text-center">Ações</th>
    </tr>
            </thead >
      <tbody>
        `;

  // 1. Verifica se a lista está vazia ou nula
  if (!listaReceitaMedica || listaReceitaMedica.length === 0) {
    html += `
            <tr>
                <td colspan="6" class="text-center text-muted">Nenhum medicamento cadastrado com esse nome.</td>
            </tr>
        `;
  } else {
    listaReceitaMedica.forEach(item => {

      html += `
                <tr>
                    <td>${item.id_receita}</td>
                    <td>${item.nome_paciente}</td>
                    <td>${item.nome_medico + " " + item.certificado_medico}</td>
                    <td>${item.tipo_receita}</td>
                    
                    <td class="text-center">
                      ${item.status_receita_atual === RECEITA_ATIVA
          ? '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Receita ativa</span>'
          : '<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">Receita vencida</span>'}
                    </td>

                    <td class="text-center">
                      
                        <button onclick="ModalAlterarReceitaMedica('${item.id_receita}', ${item.paciente_id_receita}, ${item.pessoa_medico_id_receita}, '${item.num_notificacao_receita}', '${item.tipo_receita_id_receita}', '${item.descricao_tipo_receita}', '${item.data_emissao_receita}', '${item.data_vencimento_receita}')" class="btn btn-warning btn-sm" title="Editar" data-toggle="modal" data-target="#alterar_receita_medica">
                          <i class="fas fa-edit"></i>
                        </button>

                        <button onclick="ModalExcluirReceitaMedica(${item.id_receita},'${item.nome_paciente}')" class="btn btn-danger btn-sm" title="Excluir" data-toggle="modal" data-target="#excluir_receita_medica">
                          <i class="fas fa-trash"></i>
                        </button>
                  
                    </td>
                </tr>
            `;
    });
  }

  html += `</tbody>`;
  tabela.innerHTML = html;
}
//#endregion


//#region ENTRADA_MEDICAMENTO
// Trata os campos exibidos no formulário conforme o tipo de movimentação escolhido
// ===== Monta as options dos selects a partir da própria lista =====
// (igual ao que você já tem, sem alterações)
// Use tratarTipoEntrada(false) na tela principal e tratarTipoEntrada(true) na modal de alterar
function tratarTipoEntrada(isAlterar = false) {
  const pfx = isAlterar ? 'alterar_' : '';
  const tipo = $(`#${pfx}tipo_movimentacao_id_medicamento`).val();

  // Se nada foi selecionado, esconde o painel de novo lote (se for o form principal)
  if (!tipo) {
    if (!isAlterar) $('#painel_novo_lote').hide();
    return;
  }

  // Regras de exibição baseadas no ID do domínio
  const ehCompra = (tipo == COMPRA_CLINICA);
  const ehDoacao = (tipo == DOACAO);
  const ehAjusteEntrada = (tipo == AJUSTE_ENTRADA);
  const ehPaciente = (tipo == COMPRA_DEDICADA_PACIENTE);
  const ehSaida = (tipo == AJUSTE_SAIDA);

  function configurarCampo(boxId, campoId, visivel) {
    $(`#${pfx}${boxId}`).toggle(visivel);
    $(`#${pfx}${campoId}`).toggleClass('obg', visivel);
    if (!visivel) $(`#${pfx}${campoId}`).val('');
  }

  // Aplica as regras:
  // 1. Compra Clínica -> Mostra Mov. Financeira
  configurarCampo('box_mov_financeira', 'id_movimentacao_financeira_medicamento', ehCompra);

  // 2. Doação OU Ajuste(Entrada) -> Mostra Valor Patrimonial
  configurarCampo('box_valor_patrimonial', 'valor_total_estimado_medicamento', (ehDoacao || ehAjusteEntrada));

  // 3. Compra Dedicada -> Mostra Paciente
  configurarCampo('box_paciente', 'id_paciente_medicamento', ehPaciente);

  // =========================================================================
  // NOVA REGRA: Mostrar o painel de cadastro do lote.
  // Só esconde se o usuário selecionar "Ajuste de Saída" (pois saída não cria lote).
  // =========================================================================
  if (!isAlterar) {
    if (ehSaida) {
      $('#painel_novo_lote').hide();
    } else {
      $('#painel_novo_lote').show();
    }
  }

  // Carregamento dinâmico dos selects (Mantido do seu código original)
  if (ehPaciente && $(`#${pfx}id_paciente_medicamento option`).length <= 1) {
    if (isAlterar && typeof DetalharAlterarPacienteEntradaMedicamento === 'function') {
      DetalharAlterarPacienteEntradaMedicamento();
    } else if (typeof DetalharPacienteEntradaMedicamento === 'function') {
      DetalharPacienteEntradaMedicamento();
    }
  }

  if (ehCompra && $(`#${pfx}id_movimentacao_financeira_medicamento option`).length <= 1) {
    if (isAlterar && typeof DetalharAlterarMovFinanceiraEntradaMedicamento === 'function') {
      DetalharAlterarMovFinanceiraEntradaMedicamento();
    } else if (typeof DetalharMovFinanceiraEntradaMedicamento === 'function') {
      DetalharMovFinanceiraEntradaMedicamento();
    }
  }
}




// Alterna a orientação do ícone da seta ao expandir/recolher a linha em cascata
$(document).ready(function () {
  $('.collapse').on('show.bs.collapse', function () {
    $(this).closest('tr').prev('.linha-pai').find('.icone-expansao').removeClass('fa-chevron-right').addClass('fa-chevron-down');
  }).on('hide.bs.collapse', function () {
    $(this).closest('tr').prev('.linha-pai').find('.icone-expansao').removeClass('fa-chevron-down').addClass('fa-chevron-right');
  });
});



// ===== Renderiza a tabela da modal para a SELEÇÃO de medicamento para da a ENTRADA de medicamento =====
function RenderizarTabelaModalMedicamento(lista) {
  // Seleciona o elemento <table> do modal (ou ajuste o ID para o seu elemento table)
  const tabela = document.getElementById("tabela_medicamentos_modal");
  if (!tabela) return;

  // Cabeçalho corrigido com as 5 colunas (incluindo Unidade)
  const cabecalho = `
    <thead class="thead-light">
      <tr>
        <th>Medicamento</th>
        <th>Composição</th>
        <th>Unidade</th>
        <th>Classe</th>
        <th>Controle Especial</th>
      </tr>
    </thead>`;

  // Tratamento para lista vazia
  if (!lista || lista.length === 0) {
    tabela.innerHTML = `
      ${cabecalho}
      <tbody>
        <tr><td colspan="5" class="text-center">Nenhum medicamento encontrado.</td></tr>
      </tbody>`;
    return;
  }

  // Montagem das linhas dos medicamentos
  const linhas = lista.map(item => {

    const nome = item.nome_medicamento || '';
    const composicao = item.composicao_formatada || '';
    const und_base_estoque = item.und_base_estoque || '';

    const nomeCompleto = composicao ? `${nome} (${composicao}) - ${und_base_estoque}` : nome;
    const textoBusca = NormalizarTexto(`${nome} ${composicao}`);

    return `
      <tr style="cursor: pointer;" onclick="SelecionarMedicamento(this)"
          data-id="${EscapeHtml(item.id_medicamento || '')}"
          data-nome="${EscapeHtml(nomeCompleto)}"
          data-busca="${EscapeHtml(textoBusca)}"
          data-tipo="${EscapeHtml(item.tipo_medicamento_id_medicamento || '')}"
          data-nivel="${EscapeHtml(item.nivel_controle_medicamento_id_medicamento || '')}"
          data-und="${EscapeHtml(und_base_estoque)}">
        <td class="font-weight-bold">${EscapeHtml(nome || '-')}</td>
        <td><small class="text-muted">${EscapeHtml(composicao || '-')}</small></td>
        <td>${EscapeHtml(item.und_base_estoque || '-')}</td>
        <td>${EscapeHtml(item.tipo_medicamento || '-')}</td>
        <td>${EscapeHtml(item.nivel_controle || '-')}</td>
      </tr>`;
  }).join('');

  // Retorna/insere a tabela completa (cabeçalho + corpo)
  tabela.innerHTML = `${cabecalho}<tbody>${linhas}</tbody>`;
}

// ===== Filtra (nome + tipo + nível) =====
// (igual ao que você já tem, sem alterações)
function FiltrarMedicamentoModal() {
  const termoNome = NormalizarTexto(document.getElementById("filtro_nome_modal").value);
  const termoTipo = document.getElementById("filtro_tipo_modal").value;
  const termoNivel = document.getElementById("filtro_nivel_modal").value;

  document.querySelectorAll("#tabela_medicamentos_modal tr").forEach(linha => {
    // Linha de "Nenhum medicamento encontrado" não tem data-busca
    if (linha.dataset.busca === undefined) return;

    const matchNome = linha.dataset.busca.includes(termoNome);
    const matchTipo = termoTipo === "" || linha.dataset.tipo === termoTipo;
    const matchNivel = termoNivel === "" || linha.dataset.nivel === termoNivel;

    linha.style.display = (matchNome && matchTipo && matchNivel) ? "" : "none";
  });
}

// ===== Seleciona a linha clicada, preenche o formulário e fecha a modal =====
function SelecionarMedicamento(linha) {

  document.getElementById("id_medicamento").value = linha.dataset.id;
  document.getElementById("nome_medicamento_selecionado").value = linha.dataset.nome;
  AtualizarUnidadeEntrada(linha.dataset.und);

  $('#pesquisa_medicamento').modal('hide');
}

// Use CalcularTotalEntradaMedicamento(false) na tela principal e (true) na modal de alterar
function CalcularTotalEntradaMedicamento(isAlterar = false) {
  const pfx = isAlterar ? 'alterar_' : '';

  const elemQtd = document.getElementById(`${pfx}qtd_embalagem_medicamento`);
  const elemUnd = document.getElementById(`${pfx}und_por_embalagem_medicamento`);
  const campoTotal = document.getElementById(`${pfx}quantidade_inicial_medicamento`);

  // Evita erro fatal se o campo de total não existir no DOM
  if (!campoTotal) return;

  const qtdEmbalagem = elemQtd ? parseFloat(elemQtd.value) : NaN;
  const undPorEmbalagem = elemUnd ? parseFloat(elemUnd.value) : NaN;

  if (isNaN(qtdEmbalagem) || isNaN(undPorEmbalagem) || qtdEmbalagem <= 0 || undPorEmbalagem <= 0) {
    campoTotal.value = "";
    return;
  }

  const total = Math.round(qtdEmbalagem * undPorEmbalagem * 1000) / 1000;
  campoTotal.value = total;
}

function AtualizarUnidadeEntrada(und) {
  document.querySelectorAll(".lbl-und-estoque")
    .forEach(el => el.textContent = und || "un.");
}

//----parte da renderização da tabela_entrada_medicamento. 2 níveis
function formatarQtd(v) {
  return Number(v).toLocaleString('pt-BR', {
    minimumFractionDigits: 1,
    maximumFractionDigits: 1
  });
}
//----nivel 1 
function badgeVencimento(valor) {
  if (!valor) return '';

  const [a, m, d] = String(valor).substring(0, 10).split('-').map(Number);
  const hoje = new Date();

  hoje.setHours(0, 0, 0, 0);
  const dias = Math.round((new Date(a, m - 1, d) - hoje) / 86400000);

  if (dias < 0) return ' <span class="badge badge-danger">Vencido</span>';
  if (dias === 0) return ' <span class="badge badge-warning">Vence hoje</span>';
  if (dias <= 30) return ` <span class="badge badge-warning">Vence em ${dias} dia(s)</span>`;
  return '';
}

function RenderizarMedicamentos(lista) {
  const tbody = document.getElementById("tbodyEstoqueMedicamento");

  if (!lista.length) {
    tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted p-3">Nenhum medicamento com estoque ativo.</td></tr>';
    return;
  }

  tbody.innerHTML = lista.map(m => {
    const idCollapse = `est_med_${m.id_medicamento}`;
    const und = m.und_medida || 'un.';

    // Convertendo para float para garantir
    const saldoDisp = parseFloat(m.saldo_disponivel) || 0;
    const saldoVenc = parseFloat(m.saldo_vencido) || 0;
    const lotesDisp = parseInt(m.lotes_disponiveis) || 0;
    const lotesVenc = parseInt(m.lotes_vencidos) || 0;

    // Monta o visual dos lotes
    let htmlLotes = `<span class="badge badge-success">${lotesDisp} válidos</span>`;
    if (lotesVenc > 0) {
      htmlLotes += ` <span class="badge badge-danger ml-1">${lotesVenc} vencidos</span>`;
    }

    // Monta o visual do saldo
    let htmlSaldo = `<strong class="text-success">${formatarQtd(saldoDisp)}</strong> <small class="text-muted">${und} disp.</small>`;
    if (saldoVenc > 0) {
      htmlSaldo += `<br><strong class="text-danger">${formatarQtd(saldoVenc)}</strong> <small class="text-muted">${und} vencidos</small>`;
    }

    return `
            <tr class="linha-pai" data-toggle="collapse" data-target="#${idCollapse}" style="cursor:pointer;">
                <td class="text-center" style="width:40px;"><i class="fas fa-chevron-right text-primary icone-expansao"></i></td>
                <td>
                    <div class="font-weight-bold text-dark">${m.nome_medicamento}</div>
                    ${m.composicao_formatada ? `<small class="text-muted">${m.composicao_formatada}</small>` : ''}
                </td>
                <td class="text-center">
                    ${htmlLotes}
                </td>
                <td>
                    ${htmlSaldo}
                </td>
            </tr>
            <tr>
                <td colspan="4" class="p-0 border-0">
                    <div id="${idCollapse}" class="collapse collapse-lotes bg-light p-3 border-bottom"
                         data-id-medicamento="${m.id_medicamento}" data-und="${und}"></div>
                </td>
            </tr>`;
  }).join('');
}


//----nivel 2
function RenderizarLoteMedicamento(lotes, und) {
  if (!lotes.length)
    return '<div class="text-muted">Nenhum lote ativo.</div>';

  const linhas = lotes.map(l => {
    // Tratamento de aspas em strings para evitar erro no evento onclick
    const nomeComp = (l.nome_medicamento || '');
    const undDesc = (l.und_estoque_descricao || und || '');
    const loteIdent = (l.lote_identificacao_estoque_medicamento || '');

    // IDs opcionais que podem ser nulos no banco
    const idMovFin = l.mov_financeira_id_estoque_medicamento ?? null;
    const idPaciente = l.paciente_id_estoque_medicamento ?? null;

    // Regra de consumo: lote que já teve consumo não pode ser excluído
    const jaConsumiu = (parseFloat(l.quantidade_consumida) || 0) > 0;


    return `
        <tr>
            <td><span class="badge badge-light border">${l.lote_identificacao_estoque_medicamento}</span></td>
            <td>
                <span class="badge badge-info">${l.tipo_entrada_descricao || '-'}</span>
                ${idMovFin ? `<small class="text-muted"> Mov. #${idMovFin}</small>` : ''}
            </td>
            <td>${formatarData(l.data_vencimento_estoque_medicamento)}${badgeVencimento(l.data_vencimento_estoque_medicamento)}</td>
            <td>
                <strong>${formatarQtd(l.qtd_atual_estoque_medicamento)}</strong>
                <small class="text-muted">${und} (de ${formatarQtd(l.qtd_inicial_estoque_medicamento)})</small>
            </td>
            <td class="text-nowrap">

                <button type="button" 
                        onclick="ModalAjustarLote(
                        ${l.id_estoque_medicamento}, 
                        ${l.medicamento_id_estoque_medicamento}, 
                        '${nomeComp}', 
                        '${l.composicao_formatada || ''}', 
                        '${loteIdent}', 
                        ${l.qtd_atual_estoque_medicamento}, 
                        '${l.data_vencimento_estoque_medicamento}', 
                        '${undDesc}')"

                        class="btn btn-outline-success btn-xs mr-1" 
                        title="Ajustar Saldo do Lote">
                    <i class="fas fa-balance-scale"></i>
                </button>

                <button type="button" 
                        onclick="ModalAlterarEntradaMedicamento(${l.id_estoque_medicamento}, ${l.medicamento_id_estoque_medicamento}, '${nomeComp}', '${l.tipo_entrada_descricao}', '${l.composicao_formatada || ''}', '${undDesc}', ${l.origem_mov_medicamento_id_estoque_medicamento}, ${idMovFin}, ${idPaciente}, '${loteIdent}', '${l.data_fabricacao_estoque_medicamento}', '${l.data_vencimento_estoque_medicamento}', ${l.valor_financeiro_total_entrada_estoque_medicamento || 0}, ${l.quantidade_consumida || 0})"
                       
                        class="btn btn-outline-warning btn-xs mr-1" 
                        title="Alterar lote de medicamento">
                    <i class="fas fa-edit"></i>
                </button>
                ${jaConsumiu
        ? `<button type="button"
                            class="btn btn-outline-danger btn-xs disabled"
                            style="pointer-events: auto; cursor: not-allowed;"
                            disabled
                            title="Lote com consumo não pode ser excluído">
                        <i class="fas fa-trash"></i>
                     </button>`
        : `<button type="button"
                            onclick="ModalExcluirEntradaMedicamento(
                              ${l.id_estoque_medicamento}, 
                              '${loteIdent}', 
                              '${nomeComp}')"
                            class="btn btn-outline-danger btn-xs"
                            title="Excluir lote de medicamento">
                        <i class="fas fa-trash"></i>
                     </button>`}
            </td>
        </tr>`;
  }).join('');

  return `
    <table class="table table-sm table-hover mb-0">
        <thead class="thead-light">
            <tr>
                <th>Lote</th>
                <th>Tipo de entrada</th>
                <th>Vencimento</th>
                <th>Saldo atual</th>
                <th style="width: 80px;">Ações</th>
            </tr>
        </thead>
        <tbody>${linhas}</tbody>
    </table>`;
}


function PreencherJustificativasAjuste(lista) {
  const $sel = $('#ajuste_justificativa_id').empty()
    .append('<option value="">Selecione...</option>');

  lista.forEach(j => {
    // Cria a option e usa .attr() em vez de .data()
    const $opt = $('<option>').val(j.id_dominio_item).text(j.valor_dominio_item);
    $opt.attr('data-descricao', j.descricao_dominio_item || 'Sem descrição.');
    $sel.append($opt);
  });

  $('#ajuste_div_justificativa').show();
}


function AoSelecionarJustificativaAjuste() {
  const select = document.getElementById('ajuste_justificativa_id');

  // Pega a opção selecionada e lê o atributo nativo
  const selectedOption = select.options[select.selectedIndex];
  const descricao = selectedOption.getAttribute('data-descricao');

  $('#ajuste_justificativa_descricao').text(descricao || 'Selecione a justificativa...');
  $('#ajuste_div_descricao_justificativa').show();
}



//---------- Expansão (um único listener para os níveis 2 e 3)

function ExpansaoNiveis() {
  // Delegação: funciona para linhas criadas dinamicamente
  $(document).on('show.bs.collapse', '.collapse-lotes', function (e) {
    if (e.target !== this) return;               // ignora eventos vindos de filhos
    if (this.dataset.carregado === "true") return; // já carregou, só abre
    CarregarLoteMedicamento(this);
  });

  // Gira o chevron da linha que disparou o collapse
  $(document).on('show.bs.collapse hide.bs.collapse', '.collapse', function (e) {
    if (e.target !== this) return;
    $(`[data-target="#${this.id}"] .icone-expansao`)
      .toggleClass('aberto', e.type === 'show');
  });
}


/*
function tratarTipoEntrada() {
  const tipo = parseInt(document.getElementById('tipo_movimentacao_id_medicamento').value);

  const painelNovoLote = document.getElementById('painel_novo_lote');
  const painelAjuste = document.getElementById('painel_ajuste_saldo');

  if (tipo === AJUSTE_ENTRADA || tipo === AJUSTE_SAIDA) {
    // MODO AJUSTE
    painelNovoLote.style.display = 'none';
    painelAjuste.style.display = 'block';

    // Define qual grupo de justificativa carregar
    const grupoJustificativa = (tipo === AJUSTE_ENTRADA) ? 82 : 83;
    CarregarJustificativasAjuste(grupoJustificativa);

    // Se for Saída, a dica do campo quantidade muda
    if (tipo === AJUSTE_SAIDA) {
      document.getElementById('qtd_ajuste').placeholder = "Qtd a dar baixa (ex: vencimento)";
    } else {
      document.getElementById('qtd_ajuste').placeholder = "Qtd a adicionar ao lote";
    }

  } else if (tipo > 0) {
    // MODO NOVO LOTE (Compra, Doação, etc)
    painelAjuste.style.display = 'none';
    painelNovoLote.style.display = 'block';

    // Lógica que você já tem hoje para mostrar campos de Nota Fiscal, Paciente, etc.
    tratarCamposEspecificosEntrada(tipo);
  } else {
    // Nada selecionado
    painelNovoLote.style.display = 'none';
    painelAjuste.style.display = 'none';
  }
}
*/

//#endregion


//#endregion APRAZAMENTO

// ============================================================
// GRADE
// ============================================================
function RenderizarGradeAprazamento(item, doses) {
  const tipo = parseInt(item.tipo_aprazamento_id_receita_item);
  const livre = [TIPO_APRAZ_SOS, TIPO_APRAZ_ACM, TIPO_APRAZ_VOLUME_EM_PERIODO].includes(tipo);
  const und = item.und_medida || '';

  const administrado = doses.reduce((s, d) => {
    if (d.data_estorno_aprazamento) return s;   // dose estornada não conta como administrada
    return s + (parseFloat(d.dose_real_administrada_aprazamento) || 0);
  }, 0);

  const restante = Math.max(0, Math.round((parseFloat(item.qtd_receita_item) - administrado) * 1000) / 1000);
  const metaConcluida = tipo === TIPO_APRAZ_VOLUME_EM_PERIODO && restante <= 0;

  const attrItem = `data-item="${item.id_receita_item}" 
                    data-tipo="${tipo}" 
                    data-restante="${restante}" 
                    data-lote="${item.lote_fefo_descricao}" 
                    data-medicamento="${item.medicamento_id_receita_item}" 
                    data-nome-medicamento="${item.medicamento_nome}" 
                    data-composicao="${item.composicao_formatada_medicamento_item}" 
                    data-paciente="${item.nome_paciente}" 
                    data-und="${und}" 
                    data-dose="${item.qtd_receita_item}" 
                    data-tolerancia="${item.tolerancia_baixa_minutos}" 
                    data-inicio="${item.data_inicio_tratamento_receita_item}" 
                    data-fim="${item.data_fim_tratamento_receita_item}" 
                    data-intervalo-min="${item.intervalo_minimo_minuto_receita_item}" 
                    data-max-dia="${item.qtd_maxima_dia_receita_item}"
                    data-composicao="${item.composicao_formatada_medicamento_item}"
                    data-primeira-hora="${item.primeira_hora_receita_item}" 
                    data-duracao="${item.duracao_minuto_receita_item}"
                    `;

  const dataHora = s => s ? `${formatarData(s.substring(0, 10))} ${s.substring(11, 16)}` : '-';

  const concluido = SituacaoTratamento(item) === 'CONCLUIDO';

  const btnRegistrar = metaConcluida
    ? '<div class="text-success mb-2"><i class="fas fa-check-circle mr-1"></i>Meta de volume concluída</div>'
    : concluido
      ? ''
      : livre
        ? `<button type="button" class="btn btn-sm btn-success mb-2" ${attrItem} onclick="ModalBaixaAprazamento(this)"><i class="fas fa-plus mr-1"></i> Registrar administração</button>`
        : '';

  const linhas = doses.length ? doses.map(d => {
    const dose = d.data_administracao_real_aprazamento ? d.dose_real_administrada_aprazamento : (d.dose_ataque_aprazamento || item.qtd_receita_item);

    const data = d.data_administracao_calc_aprazamento ||
      d.data_administracao_real_aprazamento ||
      d.data_nao_administracao_real_aprazamento ||
      d.data_recusa_real_aprazamento;

    const loteExibido = d.data_administracao_real_aprazamento && !d.data_estorno_aprazamento
      ? (d.lotes_descricao || '-') // Se foi administrada de verdade, mostra o lote real da baixa
      : (d.lote_sugerido_descricao || '-'); // Se for pendente ou estornada, mostra o FEFO sugerido


    const attrDose = `data-aprazamento="${d.id_aprazamento}" 
                      data-dose="${dose}" 
                      data-previsto="${dataHora(data)}" 
                      data-lotes="${d.lote_sugerido_descricao || ''}" 
                      data-alerta-estoque="${d.alerta_estoque || ''}" 
                      data-calc="${d.data_administracao_calc_aprazamento}"`;

    return `
      <tr id="dose_aprazamento_${d.id_aprazamento}">
          <td>${d.id_aprazamento}</td>
          <td class="text-nowrap">${dataHora(data)}</td>
          <td>
              <!-- QUANTIDADE EM CIMA, UNIDADE EMBAIXO EM CINZA -->
              <div class="font-weight-bold">${formatarQtd(dose)}</div>
              <div class="text-muted" style="font-size: 0.75rem;">${und}${d.dose_ataque_aprazamento && !d.data_administracao_real_aprazamento ? ' (ataque)' : ''}</div>
          </td>
          <td>${CelulaSituacaoDose(d, item, dataHora)}</td>
          <td>${loteExibido}</td>
          <td class="text-center text-nowrap">${AcoesDose(d, item, attrItem, attrDose, dataHora, data)}</td>
      </tr>`;
  }).join('')
    : `<tr><td colspan="6" class="text-center text-muted">${livre ? 'Nenhuma administração registrada ainda.' : 'Nenhum aprazamento gerado ainda.'}</td></tr>`;

  return `
    <div style="font-weight: 600; margin-bottom: 10px; color: #495057;">
        ${livre ? 'Administrações Registradas' : 'Aprazamentos Gerados (Grade)'}
    </div>
    ${btnRegistrar}
    <table class="table table-sm table-bordered">
        <thead>
            <tr class="table-secondary">
                <th>ID</th>
                <th>Data/Hora</th>
                <th>Quantidade</th>
                <th>Situação</th>
                <th>Lote(s)</th>
                <th class="text-center">Ações</th>
            </tr>
        </thead>
        <tbody>${linhas}</tbody>
    </table>`;
}


function BadgeStatusDoseAprazamento(d) {
  const atrasada = d.data_administracao_calc_aprazamento &&
    new Date(d.data_administracao_calc_aprazamento.replace(' ', 'T')) < new Date();

  const ATRASADO = '<span class="badge badge-vazado badge-vazado-danger">Atrasado</span>';
  const PENDENTE = '<span class="badge badge-vazado badge-vazado-info">Pendente</span>';

  if (d.data_administracao_real_aprazamento)
    return '<span class="badge badge-vazado badge-vazado-success">Administrado</span>';

  if (d.data_recusa_real_aprazamento)
    return '<span class="badge badge-vazado badge-vazado-warning">Não administrado</span>';

  return atrasada ? ATRASADO : PENDENTE;
}



function ValidarSaldoBaixaAprazamento() {
  const saldo = $('#baixa_lote_id').data('saldo') || 0;
  const qtd = parseFloat(PegarValor('baixa_qtd_administrada')) || 0;
  const insuficiente = qtd > saldo;

  $('#baixa_aviso_estoque').toggle(insuficiente);
  $('#baixa_btn_confirmar').prop('disabled', insuficiente);
}

async function ToggleGradeAprazamento(btn, idReceitaItem) {
  const $linha = $('#detalhe_item_aprazamento_' + idReceitaItem);
  $(btn).find('i').toggleClass('fa-chevron-right fa-chevron-down');

  if ($linha.is(':visible')) {
    $linha.hide();
    return;
  }
  $linha.show();
  await CarregarGradeAprazamento(idReceitaItem);
}


function RenderizarPlanosAprazamento(itens) {
  if (!itens.length)
    return '<tr><td colspan="6" class="text-center text-muted">Nenhum plano de medicação encontrado.</td></tr>';

  const iconeItem = (item, fa, title, cls, fn) =>
    `<button type="button" class="btn btn-sm ${cls}" style="padding:2px 7px;"
            title="${title}"
            data-item="${item.id_receita_item}"
            data-paciente="${item.nome_paciente || ''}"
            data-nome-medicamento="${item.medicamento_nome || ''}"
            data-composicao="${item.composicao_formatada_medicamento_item || ''}"
            data-tipo="${item.tipo_aprazamento_id_receita_item || ''}"
            data-tipo-descricao="${item.tipo_aprazamento_descricao || ''}"
            data-possui-adm="${parseInt(item.possui_administracao_receita_item) === 1 ? 1 : 0}"
            data-dose="${item.qtd_receita_item || ''}"
            data-und="${item.und_medida || ''}"
            data-dose-ataque="${item.dose_ataque_receita_item || ''}"
            data-data-inicio="${item.data_inicio_tratamento_receita_item || ''}"
            data-data-fim="${item.data_fim_tratamento_receita_item || ''}"
            data-primeira-hora="${item.primeira_hora_receita_item || ''}"
            data-intervalo="${item.intervalo_minuto_receita_item || ''}"
            data-duracao="${item.duracao_minuto_receita_item || ''}"
            data-intervalo-min="${item.intervalo_minimo_minuto_receita_item || ''}"
            data-max-dia="${item.qtd_maxima_dia_receita_item || ''}"
            data-criterio="${item.criterio_uso_receita_item || ''}"
            data-suspenso="${item.data_suspensao_receita_item ? 1 : 0}"
            data-encerrado="${item.data_encerramento_receita_item ? 1 : 0}"
            data-motivo-suspensao="${item.motivo_suspensao_receita_item || ''}"
            data-horarios-irregulares="${item.horarios_irregulares || ''}"
            onclick="${fn}(this)"><i class="fas ${fa}"></i>
      </button>`;

  return itens.map(i => {
    const suspenso = !!i.data_suspensao_receita_item;
    const possuiAdm = parseInt(i.possui_administracao_receita_item) === 1;

    const situacao = SituacaoTratamento(i);

    const BADGES = {
      ATIVO: '<span class="badge badge-vazado badge-vazado-primary">Ativo</span>',
      CONCLUIDO: '<span class="badge badge-vazado badge-vazado-success">Concluído</span>',
      ENCERRADO_INCOMPLETO: '<span class="badge badge-vazado badge-vazado-warning">Encerrado (incompleto)</span>',
      SUSPENSO: '<span class="badge badge-vazado badge-vazado-secondary">Suspenso</span>'
    };
    const badgeStatus = BADGES[situacao];

    // Somente leitura: suspenso, concluído ou encerrado (com ou sem aprazamento)
    const somenteLeitura = suspenso
      || situacao === 'CONCLUIDO'
      || situacao === 'ENCERRADO_INCOMPLETO';

    const acoes = [];

    if (somenteLeitura) {
      acoes.push(iconeItem(i, 'fa-eye', 'Visualizar Plano', 'btn-outline-info', 'CarregarVisualizarReceitaItem'));
    } else if (!possuiAdm) {
      acoes.push(iconeItem(i, 'fa-edit', 'Editar', 'btn-outline-primary', 'ModalEditarReceitaItem'));
      acoes.push(iconeItem(i, 'fa-trash', 'Excluir', 'btn-outline-danger', 'ModalExcluirReceitaItem'));
    } else {
      acoes.push(iconeItem(i, 'fa-pause', 'Suspender', 'btn-outline-warning', 'ModalSuspenderReceitaItem'));
      acoes.push(iconeItem(i, 'fa-eye', 'Visualizar Plano', 'btn-outline-info', 'CarregarVisualizarReceitaItem'));
    }

    return `
        <tr class="master-row" id="item_aprazamento_${i.id_receita_item}">
            <td style="text-align: center;">
                <button type="button" class="btn-expand" onclick="ToggleGradeAprazamento(this, ${i.id_receita_item})"><i class="fas fa-chevron-right"></i></button>
            </td>
            <td>
                <strong>${i.nome_paciente || '-'}</strong><br><span class="text-muted small">Receita #${i.num_notificacao_receita || '-'}</span>
            </td>
            <td style="width: 40%;">
                <div class="font-weight-bold">${i.medicamento_nome || '-'}</div>
                <small class="text-muted">${i.composicao_formatada_medicamento_item || ''}</small>
            </td>
            <td>
                <div class="font-weight-bold">${formatarQtd(i.qtd_receita_item) || '-'}</div>
                <small class="text-muted">${i.und_medida || ''}</small>
            </td>
            <td>
                <span class="badge badge-vazado badge-vazado-tipo">${i.tipo_aprazamento_descricao || '-'}</span>
            </td>
            <td>
                ${badgeStatus}
            </td>
            <td class="text-center text-nowrap">${acoes.join(' ')}</td>
        </tr>
        <tr class="detail-row" id="detalhe_item_aprazamento_${i.id_receita_item}" style="display: none;">
            <td colspan="7" style="padding: 15px;">
                <div id="grade_item_aprazamento_${i.id_receita_item}"></div>
            </td>
        </tr>`;
  }).join('');
}


// Situação do tratamento, derivada dos dados. Fonte única, como o EstadoDose.
function SituacaoTratamento(item) {
  if (item.data_suspensao_receita_item) return 'SUSPENSO';

  const tipo = parseInt(item.tipo_aprazamento_id_receita_item);
  const encerradoHoje = item.periodo_encerrado === 1;          // SOS e ACM: sem folga
  const encerradoFolga = item.periodo_encerrado_folga === 1;    // volume e grade: 1 dia de folga

  if (tipo === TIPO_APRAZ_VOLUME_EM_PERIODO) {
    if (item.volume_administrado >= parseFloat(item.qtd_receita_item)) return 'CONCLUIDO';
    return encerradoFolga ? 'ENCERRADO_INCOMPLETO' : 'ATIVO';
  }

  if (tipo === TIPO_APRAZ_SOS || tipo === TIPO_APRAZ_ACM) {
    return encerradoHoje ? 'CONCLUIDO' : 'ATIVO';
  }

  // tipos com grade
  if (item.qtd_doses_previstas > 0 && item.qtd_doses_abertas === 0) return 'CONCLUIDO';
  return encerradoFolga ? 'ENCERRADO_INCOMPLETO' : 'ATIVO';
}


//para a modal visualizar item
function LinhaQuantidadeVisualizar(it) {
  const a = it.andamento;
  const fmt = v => formatarQtd(v) + ' ' + (it.und_medida || '');

  switch (a.modo_quantidade) {
    case 'META':
      return `
        <div class="d-flex justify-content-between align-items-center py-1">
            <div class="text-muted">Volume administrado: <strong class="text-dark">${fmt(a.volume_administrado)}</strong></div>
            <div class="text-muted">Volume restante: <strong class="text-dark">${fmt(a.volume_restante)}</strong> <small>(meta: ${fmt(it.qtd_receita_item)})</small></div>
        </div>`;

    case 'GRADE': {
      const abertas = a.pendentes + a.atrasadas;
      const txtAtraso = a.atrasadas > 0 ? `, ${a.atrasadas} atrasada(s)` : '';

      return `
        <div class="d-flex justify-content-between align-items-center py-1">
            <div class="text-muted">Administrado: <strong class="text-dark">${fmt(a.volume_administrado)}</strong></div>
            <div class="text-muted text-right">
                A administrar: <strong class="text-dark">${fmt(a.qtd_a_administrar)}</strong> 
                <small>(${abertas} dose(s) em aberto${txtAtraso})</small>
            </div>
        </div>`;
    }

    default: // LIVRE (SOS e ACM)
      return `
        <div class="d-flex justify-content-between align-items-center py-1">
            <div class="text-muted">Administrado: <strong class="text-dark">${fmt(a.volume_administrado)}</strong></div>
        </div>`;
  }
}


// Quais campos cada tipo usa (espelha o que o Model de cadastro grava)
function CamposVisiveisAlterar(tipo) {
  const DOSE = 'alterar_qtd_receita_item';
  const INICIO = 'alterar_data_inicio_tratamento_receita_item';
  const FIM = 'alterar_data_fim_tratamento_receita_item';
  const HORA = 'alterar_primeira_hora_receita_item';
  const INTERVALO = 'alterar_intervalo_minuto_receita_item';
  const INTERVALO_MIN = 'alterar_intervalo_minimo_minuto_receita_item';
  const QTD_MAX_DIA = 'alterar_qtd_maxima_dia_receita_item';
  const DURACAO = 'alterar_duracao_minuto_receita_item';
  const VAZAO = 'alterar_vazao_referencia';
  const CRITERIO = 'alterar_criterio_uso_receita_item';
  const ATAQUE = 'alterar_dose_ataque_aprazamento';
  const IRREGULAR = 'alterar_bloco_irregular';   // use o data-campo real do seu bloco

  switch (tipo) {
    case TIPO_APRAZ_VOLUME_EM_PERIODO:
      return [DOSE, INICIO, HORA, DURACAO, VAZAO];

    case TIPO_APRAZ_ACM:
      return [DOSE, INICIO, FIM, CRITERIO];

    case TIPO_APRAZ_SOS:
      return [DOSE, INICIO, FIM, INTERVALO_MIN, QTD_MAX_DIA, CRITERIO];

    case TIPO_APRAZ_ATAQUE_MANUTENCAO:
      return [DOSE, INICIO, FIM, HORA, INTERVALO, ATAQUE];

    case TIPO_APRAZ_DOSE_UNICA:
      return [DOSE, INICIO, HORA];

    case TIPO_APRAZ_HORARIO_IRREGULAR:
      return [DOSE, INICIO, FIM, IRREGULAR];

    default:
      return [DOSE, INICIO, FIM, HORA, INTERVALO];  // horário fixo
  }
}


// ============================================================
// MÁQUINA DE ESTADOS — fonte única de verdade (usada também
// para validar as ações no backend no passo 2)
// ============================================================
function EstadoDose(d, item) {
  if (item && item.data_suspensao_receita_item)
    return 'SUSPENSA';

  // Baixa e não administração prevalecem sobre o estorno
  if (d.data_administracao_real_aprazamento)
    return 'ADMINISTRADA';

  if (d.data_recusa_real_aprazamento)
    return 'NAO_ADMINISTRADA';

  // Sem baixa/não administração: estorno é só rastro; estado é pendente/atrasada
  const previsto = d.data_administracao_calc_aprazamento;
  if (previsto && new Date(previsto.replace(' ', 'T')) < new Date())
    return 'ATRASADA';

  return 'PENDENTE';
}




// ============================================================
// CÉLULA "SITUAÇÃO" — badge + registro da ação da enfermagem
// ============================================================
function CelulaSituacaoDose(d, item, dataHoraFn) {
  const estado = EstadoDose(d, item);
  let info = '';
  let alertaEstorno = '';

  if (d.data_estorno_aprazamento && !d.data_administracao_real_aprazamento && !d.data_recusa_real_aprazamento) {
    alertaEstorno = `<div class="text-warning small mb-1" style="font-size: 0.75rem;"><i class="fas fa-undo"></i> Estornada em ${dataHoraFn(d.data_estorno_aprazamento)}</div>`;
  }

  if (estado === 'ADMINISTRADA') {
    const real = d.data_administracao_real_aprazamento;
    const calc = d.data_administracao_calc_aprazamento;
    const mesmoDia = !calc || real.substring(0, 10) === calc.substring(0, 10);
    const quando = mesmoDia ? `às ${real.substring(11, 16)}` : `em ${formatarData(real.substring(0, 10))} às ${real.substring(11, 16)}`;
    const desvio = calc ? Math.round((new Date(real.replace(' ', 'T')) - new Date(calc.replace(' ', 'T'))) / 60000) : 0;
    const tol = Number.isFinite(+item.tolerancia_baixa_minutos) ? +item.tolerancia_baixa_minutos : 60;
    const txtDesvio = Math.abs(desvio) > tol ? ` (${desvio > 0 ? '+' : '−'}${FormatarDesvio(Math.abs(desvio))})` : '';
    info = `Baixa ${quando}${txtDesvio}`;
  } else if (estado === 'NAO_ADMINISTRADA') {
    const motivo = d.motivo_nao_administracao_aprazamento ? ` · ${d.motivo_nao_administracao_aprazamento}` : '';
    info = `Não administrada${motivo} · ${dataHoraFn(d.data_recusa_real_aprazamento)}`;
  } else if (estado === 'SUSPENSA') {
    info = `Suspensa em ${dataHoraFn(item.data_suspensao_receita_item)}`;
  }

  return `
    <div class="d-flex flex-wrap align-items-center">
        <div class="mr-2 text-nowrap">
            ${BadgeStatusDoseAprazamento(d)}
        </div>
        <div class="text-muted small" style="line-height: 1.2;">
            ${alertaEstorno}
            ${info ? `<div>${info}</div>` : ''}
        </div>
    </div>`;
}




// ============================================================
// COLUNA "AÇÕES" — ícones inline, somente ações válidas do estado
// ============================================================
function AcoesDose(d, item, attrItem, attrDose, dataHoraFn, data) {
  const estado = EstadoDose(d, item);

  const icone = (fa, title, cls, extraAttrs, fn) =>
    `<button type="button" class="btn btn-sm ${cls}" style="padding:2px 7px;"
        title="${title}" ${attrItem} ${extraAttrs}
        onclick="${fn}(this)"><i class="fas ${fa}"></i></button>`;

  const acoes = [];
  const concluido = SituacaoTratamento(item) === 'CONCLUIDO';

  if (!concluido) {
    // Dar baixa / Não administrar — só quando a dose está em aberto
    if (estado === 'PENDENTE' || estado === 'ATRASADA') {
      acoes.push(icone('fa-check', 'Dar baixa', 'btn-outline-success',
        attrDose, 'ModalBaixaAprazamento'));

      acoes.push(icone('fa-ban', 'Não administrar', 'btn-outline-secondary',
        `data-aprazamento="${d.id_aprazamento}"
         data-previsto="${dataHoraFn(data)}"`,
        'ModalNaoAdministrar'));
    }

    // Estornar — só quando administrada e ainda não estornada
    if (estado === 'ADMINISTRADA' && !d.data_estorno_aprazamento) {
      acoes.push(icone('fa-undo', 'Estornar administração', 'btn-outline-warning',
        `data-aprazamento="${d.id_aprazamento}"
         data-lotes="${d.lotes_descricao || ''}"
         data-previsto="${dataHoraFn(d.data_administracao_real_aprazamento)}"`,
        'ModalEstornoAprazamento'));
    }
  }

  // Detalhar — sempre
  acoes.push(icone('fa-eye', 'Detalhar', 'btn-outline-info',
    `data-aprazamento="${d.id_aprazamento}"`, 'CarregarVisualizarAprazamento'));

  return `<div class="text-nowrap">${acoes.join(' ')}</div>`;
}


//----- uteis ao cadastro/requisições aprazamento
function AtualizarDataDosItens(itens) {
  if (!itens) return;

  itens.forEach(i => {
    $('#item_aprazamento_' + i.id_receita_item).data('item', i);
  });
}


function PreencherTiposAprazamento(dados) {
  var $sel = $('#tipo_aprazamento_select').empty()
    .append('<option value="">Selecione...</option>');

  dados.forEach(function (t) {

    $sel.append(
      $('<option>').val(t.id_dominio_item)
        .text(t.valor_dominio_item)
        .data('descricao', t.descricao_dominio_item)
    );
  });

  AoSelecionarTipoAprazamento();
}


function AoSelecionarTipoAprazamento() {
  var tipo = $('#tipo_aprazamento_select').val();
  var descricao = $('#tipo_aprazamento_select option:selected').data('descricao');

  $('#descricao_tipo_texto').text(descricao || 'Selecione o tipo de aprazamento...');

  $('.campo-tipo').each(function () {
    var tipos = String($(this).data('tipos')).split(',');
    var ativo = tipo !== '' && tipos.indexOf(tipo) !== -1;

    $(this).toggle(ativo);
    $(this).find('input, select').prop('disabled', !ativo);
    if (!ativo) $(this).find('input').val('');
  });

  $('#lbl_primeira_hora').text(
    parseInt(tipo) === TIPO_APRAZ_DOSE_UNICA ? 'Horário da aplicação' : 'Primeiro horário'
  );

  $('#criterio_uso').prop('required', parseInt(tipo) === TIPO_APRAZ_SOS);
  $('#lbl_criterio').text(parseInt(tipo) === TIPO_APRAZ_SOS ? 'Critério / indicação de uso' : 'Critério / indicação (opcional)');

  if (parseInt(tipo) === TIPO_APRAZ_HORARIO_IRREGULAR) {
    if (!$('#irregular_lista_horarios').children().length) AdicionarHorarioIrregular();
  } else {
    LimparHorariosIrregulares();
  }

  $('#lbl_dose').text(parseInt(tipo) === TIPO_APRAZ_VOLUME_EM_PERIODO ? 'Volume total' : 'Dose');
  AtualizarVazaoReferencia();
}

//select + descrição dinâmica: baixa fora do permitido
function PreencherJustificativasBaixa(lista) {
  const $sel = $('#baixa_justificativa_id').empty()
    .append('<option value="">Selecione...</option>');

  lista.forEach(j => {
    $sel.append(
      $('<option>').val(j.id_dominio_item)
        .text(j.valor_dominio_item)
        .data('descricao', j.descricao_dominio_item)
    );
  });
}

function AoSelecionarJustificativaBaixa() {
  $('#baixa_justificativa_id').removeClass('is-invalid');

  const descricao = $('#baixa_justificativa_id option:selected').data('descricao');

  $('#baixa_justificativa_descricao').text(descricao || 'Selecione a justificativa...');
  $('#baixa_div_descricao_justificativa').show();
}

//select + descrição dinâmica:  Não administrado/recusa
function PreencherMotivosNaoAdministracao(itens) {
  const $sel = $('#recusa_motivo_id').empty().append('<option value="">Selecione...</option>');

  (itens || []).forEach(i => {
    $('<option>')
      .val(i.id_dominio_item)
      .text(i.valor_dominio_item)
      .attr('data-descricao', i.descricao_dominio_item || '')
      .appendTo($sel);
  });
}

function AoSelecionarMotivoNaoAdministrar() {
  const $sel = $('#recusa_motivo_id');
  $sel.removeClass('is-invalid');

  const valor = $sel.val();
  const descricao = $sel.find('option:selected').data('descricao');

  $('#recusa_motivo_descricao').text(descricao || 'Sem descrição cadastrada.');
  $('#recusa_div_descricao_motivo').toggle(!!valor);

  $('#recusa_obs_obrigatoria').toggle(valor == OUTRO_MOTIVO_NAO_ADMINISTRACAO);
}

//select + descrição dinâmica: estorno
function PreencherMotivosEstorno(itens) {
  const $sel = $('#estorno_motivo_id').empty().append('<option value="">Selecione...</option>');

  (itens || []).forEach(i => {
    $('<option>')
      .val(i.id_dominio_item)
      .text(i.valor_dominio_item)
      .attr('data-descricao', i.descricao_dominio_item || '')
      .appendTo($sel);
  });
}

function AoSelecionarMotivoEstorno() {
  const $sel = $('#estorno_motivo_id');
  $sel.removeClass('is-invalid');

  const valor = $sel.val();
  const descricao = $sel.find('option:selected').data('descricao');

  $('#estorno_motivo_descricao').text(descricao || 'Sem descrição cadastrada.');
  $('#estorno_div_descricao_motivo').toggle(!!valor);
}


//select + descrição dinâmica: suspensão
function PreencherMotivosSuspensao(itens) {
  const $sel = $('#suspender_motivo_id').empty().append('<option value="">Selecione...</option>');

  (itens || []).forEach(i => {
    $('<option>')
      .val(i.id_dominio_item)
      .text(i.valor_dominio_item)
      .attr('data-descricao', i.descricao_dominio_item || '')
      .appendTo($sel);
  });
}

function AoSelecionarMotivoSuspensao() {
  const $sel = $('#suspender_motivo_id');
  $sel.removeClass('is-invalid');

  const valor = $sel.val();
  const descricao = $sel.find('option:selected').data('descricao');

  $('#suspender_motivo_descricao').text(descricao || 'Sem descrição cadastrada.');
  $('#suspender_div_descricao_motivo').toggle(!!valor);
}



function ValidarFormularioAprazamento() {
  if (!$('#id_receita').val()) {
    Mensagem('Selecione a receita.', COR_MSG_ERRO);
    return false;
  }
  if (!$('#id_medicamento').val()) {
    Mensagem('Selecione o medicamento.', COR_MSG_ERRO);
    return false;
  }

  let falta = null;
  $('#form_aprazamento :input:enabled[required]').each(function () {
    if (!$(this).val()) {
      falta = $(this).closest('.form-group').find('label').first().text();
      $(this).focus();
      return false;
    }
  });
  if (falta) {
    Mensagem('Preencha: ' + falta, COR_MSG_ERRO);
    return false;
  }

  const ini = $('#data_inicio_tratamento').val();
  const fim = $('#data_fim_tratamento').val();
  if (fim && fim < ini) {
    Mensagem('A data de fim não pode ser anterior ao início.', COR_MSG_ERRO);
    return false;
  }

  if (parseInt($('#tipo_aprazamento_select').val()) === TIPO_APRAZ_HORARIO_IRREGULAR) {
    const erro = ValidarHorariosIrregulares();
    if (erro) {
      Mensagem(erro, COR_MSG_ERRO);
      return false;
    }
  }

  return true;
}

//---horarário irregulares

function AdicionarHorarioIrregular(valor = '') {
  $('#irregular_lista_horarios').append(`
        <div class="input-group mb-2" style="max-width: 200px;">
            <input type="time" class="form-control irregular-horario" value="${valor}">
            <div class="input-group-append">
                <button type="button" class="btn btn-outline-danger"
                        onclick="$(this).closest('.input-group').remove()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>`);
}

function LimparHorariosIrregulares() {
  $('#irregular_lista_horarios').empty();
}

function ColetarHorariosIrregulares() {
  return $('.irregular-horario')
    .map(function () { return this.value; })
    .get()
    .filter(v => v)
    .sort();
}

function ValidarHorariosIrregulares() {
  const todos = $('.irregular-horario').map(function () { return this.value; }).get();

  if (!todos.length) return 'Informe ao menos um horário.';
  if (todos.some(v => !v)) return 'Preencha ou remova os horários em branco.';
  if (new Set(todos).size !== todos.length) return 'Existem horários repetidos.';
  return null;
}


function emMinutos(seletor) {
  const horas = parseFloat($(seletor).val());
  return isNaN(horas) ? '' : Math.round(horas * 60);
};


function HoraParaMinutos(seletor) {
  const v = $(seletor).val();
  if (!v) return '';
  const [h, m] = v.split(':').map(Number);
  return h * 60 + m;
}

//Usado para adaptar a informação que vem do banco para o front
function MinutosParaHora(min) {
  const m = parseInt(min) || 0;
  return String(Math.floor(m / 60)).padStart(2, '0') + ':' + String(m % 60).padStart(2, '0');
}

// ---------- HORÁRIOS IRREGULARES (modal) ----------
function AdicionarHorarioIrregularAlterar(valor) {
  const $lista = $('#alterar_lista_horarios');

  const $row = $(`
    <div class="input-group input-group-sm mb-2 horario-irregular-alterar" style="max-width: 250px;">
      <input type="time" class="form-control" 
             name="alterar_data_adm_irregular_aprazamento[]" 
             value="${valor || ''}" required>
      <div class="input-group-append">
        <button type="button" class="btn btn-outline-danger px-3" 
                onclick="RemoverHorarioIrregularAlterar(this)" title="Remover horário">
          <i class="fas fa-times"></i>
        </button>
      </div>
    </div>
  `);

  $lista.append($row);
}


function RemoverHorarioIrregularAlterar(btn) {
  $(btn).closest('.horario-irregular-alterar').remove();
  // mantém pelo menos 1
  if ($('#alterar_lista_horarios .horario-irregular-alterar').length === 0) {
    AdicionarHorarioIrregularAlterar('');
  }
}

function LimparHorariosIrregularesAlterar() {
  $('#alterar_lista_horarios').empty();
}

function ColetarHorariosIrregularesAlterar() {
  return $('#alterar_lista_horarios .horario-irregular-alterar input[type="time"]')
    .map(function () { return $(this).val(); })
    .get()
    .filter(Boolean); // remove vazios
}


//---- volume em periodo (vazão por hora) 

function AtualizarVazaoReferencia() {
  const volume = parseFloat($('#dose_item').val());
  const horas = parseFloat($('#duracao_horas').val());
  let und = $('.lbl-und-medicamento').first().text().trim();
  if (und === '—') und = '';

  if (!(volume > 0) || !(horas > 0)) {
    $('#vazao_referencia').val('');
    return;
  }

  const vazao = (volume / horas).toLocaleString('pt-BR', { maximumFractionDigits: 1 });
  $('#vazao_referencia').val(`${vazao} ${und}/h`.trim());
}


function AoDigitarVolumeBaixa() {
  const $campo = $('#baixa_qtd_digitada');
  const valor = parseFloat($campo.val());
  const restante = parseFloat($campo.data('restante'));
  const valido = valor > 0 && valor <= restante;

  $('#baixa_qtd_administrada').val(valido ? valor : '');
  $campo.toggleClass('is-invalid', !!valor && !valido);
  $('#baixa_btn_confirmar').prop('disabled', !valido || $('#baixa_aviso_estoque').is(':visible'));
}

//----- mostrar data e hora (não usei o DataAtual pois elel mostra só a data)
/*
function AgoraParaInputLocal() {
  const d = new Date();
  d.setMinutes(d.getMinutes() - d.getTimezoneOffset());
  return d.toISOString().slice(0, 16);
}
*/

//#region


//#region Tabela ALMOXARIFADO/INVENTARIO DA INSTITUIÇÃO

function RenderizarTabelaInventario(lista) {
  listaInventario = lista
  const tabela = document.getElementById("tableResultInventario");

  let html = `
    < thead class= "thead-light" >
    <tr>
      <th>ID</th>
      <th>Nome do inventario</th>
      <th>Quantidade do item</th>
      <th class="text-center">Und. de medida</th>
      <th class="text-right">Valor de referência</th>
      <th class="text-center">Ações</th>
    </tr>
            </thead >
      <tbody>
        `;

  // 1. Verifica se a lista está vazia ou nula
  if (!listaInventario || listaInventario.length === 0) {
    html += `
            <tr>
                <td colspan="6" class="text-center text-muted">Nenhum inventario cadastrado.</td>
            </tr>
        `;
  } else {
    listaInventario.forEach(item => {

      const valor_referencia = formatarMoedaDaBase(item.valor_referencia_item_geral)

      html += `
                <tr>
                    <td>${item.id_item_geral}</td>
                    <td>${item.nome_item_geral}</td>
                    <td>${item.qtd_item_geral}</td>
                    
                    <td class="text-center">${item.und_medida}</td>
                    
                    <td class="text-right">${valor_referencia}</td>

                    <td class="text-center">
                      
                        <button onclick="ModalAlterarInventario(${item.id_item_geral},'${item.nome_item_geral}',${item.qtd_item_geral},${item.valor_referencia_item_geral}, ${item.und_medida_id_item_geral}, '${item.descricao_item_geral}')" class="btn btn-warning btn-sm" title="Editar" data-toggle="modal" data-target="#alterar_inventario">
                          <i class="fas fa-edit"></i>
                        </button>

                        <button onclick="ModalExcluirInventario(${item.id_item_geral},'${item.nome_item_geral}')" class="btn btn-danger btn-sm" title="Excluir" data-toggle="modal" data-target="#excluir_inventario">
                          <i class="fas fa-trash"></i>
                        </button>
                  
                    </td>
                </tr>
            `;
    });
  }

  html += `</tbody>`;
  tabela.innerHTML = html;
}

//#endregion


//#region Tabela PACIENTE

function RenderizarTabelaPaciente(lista) {
  listaPaciente = lista
  const tabela = document.getElementById("tableResultPaciente");

  let html = `
    < thead class= "thead-light" >
    <tr>
      <th>ID</th>
      <th>Nome do paciente</th>
      <th>Data de entrada</th>
      <th>Data de saída</th>
      <th>Status</th>
      <th>Pessoa responsável</th>
      <th class="text-center">Ações</th>
    </tr>
            </thead >
      <tbody>
        `;

  // 1. Verifica se a lista está vazia ou nula
  if (!listaPaciente || listaPaciente.length === 0) {
    html += `
            <tr>
                <td colspan="6" class="text-center text-muted">Nenhum paciente cadastrado.</td>
            </tr>
        `;
  } else {
    listaPaciente.forEach(item => {


      html += `
                <tr>
                    <td>${item.pessoa_id_paciente}</td>
                    <td>${item.nome_paciente}</td>
                    <td>${formatarData(item.data_entrada_paciente)}</td>
                    <td>${item.data_saida_paciente ? formatarData(item.data_saida_paciente) : "Em tratamento"}</td>
                    <td>${item.nome_status_paciente}</td>
                    <td>${item.pessoa_responsavel}</td>

                    <td class="text-center">
                          <button onclick="ModalAlterarPaciente('${item.pessoa_id_paciente}', '${item.nome_paciente}', '${item.data_entrada_paciente}', '${item.data_saida_paciente}', '${item.status_id_paciente}', '${item.pessoa_responsavel_id_paciente}','${item.obs_paciente}')" 
                                  class="btn btn-warning btn-sm" 
                                  title="Editar" 
                                  data-toggle="modal" 
                                  data-target="#alterar_paciente">
                              <i class="fas fa-edit"></i>
                          </button>

                          <button onclick="ModalExcluirPaciente('${item.pessoa_id_paciente}', '${item.nome_paciente}')" 
                                  class="btn btn-danger btn-sm" 
                                  title="Excluir" 
                                  data-toggle="modal" 
                                  data-target="#excluir_paciente">
                              <i class="fas fa-trash"></i>
                          </button>
                      </td>
                </tr>
            `;
    });
  }

  html += `</tbody>`;
  tabela.innerHTML = html;
}

//#endregion


//#region USUARIO

function RenderizarTabelaUsuario(lista) {

  const tabela = document.getElementById("tableResultUsuario");
  const divResult = document.getElementById("divResultUsuario");

  let html = `
                <thead> 
                  <tr>
                    <th>Situação</th>
                    <th>Nome</th>
                    <th>Tipo de usuário</th>
                    <th>Ações</th>
                  </tr>
                </thead>
                <tbody>
              `;

  lista.forEach((item) => {
    const situacao = item.status_usuario;
    const situacaoUsuarioTexto = MostrarSituacaoUsuario(situacao);


    html += `
        <tr>
       

          <td>
            <div class="custom-control custom-switch">
              <input onclick="AlterarStatusUsuario(${item.id_usuario}, ${item.status_usuario})" type="checkbox" class="custom-control-input" id="customSwitch${item.id_usuario}" data-current-status="${item.status_usuario}" ${item.status_usuario === SITUACAO_ATIVO ? 'checked' : ''}>
              <label class="custom-control-label" for="customSwitch${item.id_usuario}">${situacaoUsuarioTexto}</label>
            </div>
          </td>
          
          <td>${item.nome_usuario}</td>
          <td>${item.nome_tipo_usuario}</td>
          <td class="text-center">
            <button onclick="ModalAlterarUsuario(${item.id_usuario}, '${item.nome_usuario}', '${item.email_usuario}', '${item.cpf_cnpj_usuario}', '${item.telefone_usuario}', ${item.tipo_usuario_id_usuario},'${item.cep_endereco}','${item.rua_endereco}','${item.bairro_endereco}','${item.sigla_estado}','${item.nome_cidade}')" 
                    class="btn btn-warning btn-sm" 
                    title="Editar" 
                    data-toggle="modal" 
                    data-target="#alterar_usuario">
                <i class="fas fa-edit"></i>
            </button>

        </td>
        </tr>
      `;
  });

  html += `</tbody>`;
  tabela.innerHTML = html;
  divResult.style.display = 'block';
}

/*
function MostrarTipoUsuario(tipo) {
  nomeTipo = '';
 
  switch (tipo) {
    case USUARIO_ADM:
      nomeTipo = "ADMINISTRADOR";
      break;
 
  }
  return nomeTipo;
}
  */

function MostrarSituacaoUsuario(sit) {
  var situacoUsuarioTexto = "";

  switch (sit) {
    case SITUACAO_ATIVO:
      situacoUsuarioTexto = "ATIVO";
      break;

    case SITUACAO_INATIVO:
      situacoUsuarioTexto = "INATIVO";
      break;

  }
  return situacoUsuarioTexto;
}


//#endregion


//#region EVENTO

//Resolve  allDay, end exclusivo, cor por tipo+status, e extendedProps.
function EventoDeFeedParaFullCalendar(row) {
  const allDay = Number(row.dia_inteiro_evento) === 1;
  const inicioRaw = row.data_inicio_evento;          // 'YYYY-MM-DD HH:mm:ss'
  const fimRaw = row.data_fim_evento;

  let start, end;

  if (allDay) {
    // FullCalendar: start/end só data; end é EXCLUSIVO → somar 1 dia
    start = inicioRaw.split(' ')[0];
    const d = new Date(fimRaw.split(' ')[0] + 'T00:00:00');
    d.setDate(d.getDate() + 1);
    end = d.toISOString().split('T')[0];
  } else {
    start = inicioRaw.replace(' ', 'T');
    end = fimRaw.replace(' ', 'T');
  }

  const status = Number(row.status_evento);
  const tipoPai = Number(row.tipo_pai_id_evento);
  const visual = TIPO_EVENTO_VISUAL[tipoPai] || TIPO_EVENTO_VISUAL_PADRAO;

  // status sobrepõe a cor do tipo para dar leitura imediata no calendário
  const cor = status === CANCELADO
    ? STATUS_EVENTO_COR[CANCELADO]
    : (status === REALIZADO ? '#adb5bd' : visual.cor);

  return {
    id: String(row.id_evento),
    title: row.titulo_evento,
    start, end, allDay,
    backgroundColor: cor,
    borderColor: cor,
    classNames: status === CANCELADO ? ['evento-cancelado'] : [],
    extendedProps: {
      status,
      tipoId: Number(row.tipo_evento_id_evento),
      tipoPaiId: tipoPai,
      tipoNome: row.tipo_evento,
      icone: visual.icone,
      local: row.local_evento || '',
      pacientes: row.pacientes || '',
      serieId: row.evento_serie_id_evento,
      diaInteiro: allDay,
      statusLabel: STATUS_EVENTO_LABEL[status] || '',
      corBase: visual.cor,
    }
  };
}

function EventosDeFeedParaFullCalendar(linhas) {
  return (linhas || []).map(EventoDeFeedParaFullCalendar);
}

//Formatação condicional de data para campos <input>

// date-only para allDay; datetime-local quando tem hora
function ValorParaInputDate(raw) {
  if (!raw) return '';
  const d = raw.split(' ')[0];
  return /^\d{4}-\d{2}-\d{2}$/.test(d) ? d : '';
}
function ValorParaInputDatetimeLocal(raw) {
  if (!raw) return '';
  return raw.replace(' ', 'T').substring(0, 16); // 'YYYY-MM-DDTHH:mm'
}


// Calcula status a partir das datas — usado no detalhe (o SELECT do detalhe não tem CASE)
function CalcularStatusEvento(ev) {
  if (!ev) return null;
  if (ev.data_cancelamento_evento) return CANCELADO;

  const agora = new Date();
  const ini = new Date(String(ev.data_inicio_evento).replace(' ', 'T'));
  const fim = new Date(String(ev.data_fim_evento).replace(' ', 'T'));

  if (fim < agora) return REALIZADO;
  if (ini <= agora) return EM_ANDAMENTO;
  return AGENDADO;
}

// Só para o detalhe exibir bonito
function RotuloStatusEvento(status) {
  return STATUS_EVENTO_LABEL[Number(status)] || '—';
}

function CorStatusEvento(status) {
  return STATUS_EVENTO_COR[Number(status)] || '#6c757d';
}

//#endregion





//#region PRONTUÁRIO ELETRONICO / INTERNAÇÃO / TRIAGEM


// =====================================================================
// CONTROLE DE TELA: TRIAGEM DE ENTRADA  (prontuario_triagem_entrada.php)
// Requer: fixos.js, funcoes.js (datas), mensagem.js, prontuario_triagem.js
// =====================================================================

// =====================================================================
// VARIÁVEIS DE ESTADO DA TELA (Controle da Interface)
// =====================================================================
function TriagemEntrada_ConcluirAba(chave) {
  if (chave === 'geral') {
    CadastrarTriagem();
    return;
  }
  TriagemEntrada_El('tri_aba_' + chave).classList.add('aba-concluida');
  if (chave === 'medicamentos') TriagemEntrada_AbrirFinalizar();
}


const TriagemEntrada_ABAS = ['geral', 'substancias', 'condicoes', 'riscos', 'medicamentos'];
const TriagemEntrada_ROTULOS = {
  geral: 'Avaliação geral',
  substancias: 'Uso de substâncias',
  condicoes: 'Condições de saúde',
  riscos: 'Riscos',
  medicamentos: 'Medicamentos'
};
const TriagemEntrada_CLASSES_BADGE = {
  secondary: 'bg-secondary', success: 'bg-success',
  warning: 'bg-warning text-dark', danger: 'bg-danger',
  info: 'bg-info text-dark', light: 'bg-light text-dark border'
};
const TriagemEntrada_CORES_ITEM = ['success', 'warning', 'danger'];



// --- Utilidades locais (prefixadas para não colidir) ---
function TriagemEntrada_El(id) {
  return document.getElementById(id);
}

function TriagemEntrada_Modal(id) {
  return $('#' + id);
} // BS4 via jQuery

function TriagemEntrada_Escapar(texto) {
  const div = document.createElement('div');
  div.textContent = texto == null ? '' : String(texto);
  return div.innerHTML;
}

function TriagemEntrada_Badge(texto, cor) {
  return '<span class="badge ' + (TriagemEntrada_CLASSES_BADGE[cor] || TriagemEntrada_CLASSES_BADGE.secondary) + '">' +
    TriagemEntrada_Escapar(texto) + '</span>';
}
function TriagemEntrada_ObsHtml(obs) {
  return obs ? '<div class="item-triagem__obs">' + TriagemEntrada_Escapar(obs) + '</div>' : '';
}


// --- Abas (CORRIGIDO: jQuery/BS4) ---


function TriagemEntrada_AbaConcluida(chave) {
  return TriagemEntrada_El('tri_aba_' + chave).classList.contains('aba-concluida');
}

function TriagemEntrada_TotalItens(chave) {
  const el = TriagemEntrada_El('tri_contador_' + chave);
  return el ? (parseInt(el.textContent, 10) || 0) : 0;
}


//--------controle de ABAS
// Navegação de abas sem depender do Bootstrap .tab().
// containerId = id do <ul> das abas. A ordem das abas é a ordem dos botões no HTML.
// Cada botão precisa de id e data-target="#idDoPainel".

function Abas_Botoes(containerId) {
  const container = document.getElementById(containerId);
  return container ? Array.from(container.querySelectorAll('.nav-link')) : [];
}

function Abas_Liberar(containerId) {
  Abas_Botoes(containerId).forEach(b => b.classList.remove('disabled'));
}

function Abas_Mostrar(containerId, abaId) {
  const botoes = Abas_Botoes(containerId);
  const alvo = botoes.find(b => b.id === abaId);
  if (!alvo || alvo.classList.contains('disabled')) return false;

  botoes.forEach(b => {
    const ativa = b === alvo;
    b.classList.toggle('active', ativa);
    b.setAttribute('aria-selected', ativa ? 'true' : 'false');

    const painel = document.querySelector(b.dataset.target);
    if (!painel) return;

    if (ativa) {
      painel.classList.add('active');
      void painel.offsetWidth;          // reflow p/ manter o efeito fade
      painel.classList.add('show');
    } else {
      painel.classList.remove('active', 'show');
    }
  });

  window.scrollTo({ top: 0, behavior: 'smooth' });
  return true;
}

function Abas_Proxima(containerId, abaIdAtual) {
  const botoes = Abas_Botoes(containerId);
  const proxima = botoes[botoes.findIndex(b => b.id === abaIdAtual) + 1];
  return proxima ? Abas_Mostrar(containerId, proxima.id) : false;
}

function TriagemEntrada_MostrarAba(chave) {
  Abas_Mostrar('tri_abas', 'tri_aba_' + chave);
}

function TriagemEntrada_LiberarAbas() {
  Abas_Liberar('tri_abas');
}

function TriagemEntrada_AplicarEstadoAbas(statusAba) {
  const mapaAbas = [
    { status: 1, idBotao: "tri_aba_geral" },
    { status: 2, idBotao: "tri_aba_substancias" },
    { status: 3, idBotao: "tri_aba_condicoes" },
    { status: 4, idBotao: "tri_aba_riscos" },
    { status: 5, idBotao: "tri_aba_medicamentos" }
  ];

  if (statusAba >= 1 && typeof Abas_Liberar === "function") {
    Abas_Liberar("tri_abas");
  }

  mapaAbas.forEach(item => {
    const btn = document.getElementById(item.idBotao);
    if (btn && statusAba >= item.status) {
      btn.classList.add("aba-concluida");
    }
  });
}

function TriagemEntrada_IrParaProximaAba(statusAba) {
  const proximaPorStatus = {
    1: "substancias",
    2: "condicoes",
    3: "riscos",
    4: "medicamentos",
    5: "medicamentos"
  };

  const proximaChave = proximaPorStatus[statusAba];
  if (proximaChave && typeof TriagemEntrada_MostrarAba === "function") {
    TriagemEntrada_MostrarAba(proximaChave);
  }
}




// --- Alerta do topo ---
function TriagemEntrada_AvisarTopo(texto) {
  TriagemEntrada_El('tri_alerta_texto').textContent = texto;
  TriagemEntrada_El('tri_alerta').classList.remove('d-none');
  window.scrollTo({ top: 0, behavior: 'smooth' });
}



function TriagemEntrada_FecharAlerta() {
  TriagemEntrada_El('tri_alerta').classList.add('d-none');
}



// --- Finalização ---
function TriagemEntrada_DescreverAba(chave) {
  if (chave === 'geral')
    return TriagemEntrada_AbaConcluida('geral') ? 'Salva' : 'Pendente';

  const total = TriagemEntrada_TotalItens(chave);
  if (total === 0) return 'Nenhum registro';
  return total + (total === 1 ? ' registro' : ' registros');
}

function TriagemEntrada_MontarResumoFinalizacao() {

  TriagemEntrada_El('fin_resumo').innerHTML = TriagemEntrada_ABAS.map(function (chave) {

    return '<li class="list-group-item d-flex justify-content-between align-items-center">' +
      '<span>' + TriagemEntrada_Escapar(TriagemEntrada_ROTULOS[chave]) + '</span>' +
      '<span class="text-muted">' + TriagemEntrada_Escapar(TriagemEntrada_DescreverAba(chave)) + '</span></li>';

  }).join('');

  const avisos = [];
  const semRegistro = ['substancias', 'condicoes', 'riscos'].filter(c => TriagemEntrada_estado.itens[c].length === 0);
  if (semRegistro.length)
    avisos.push('Sem registros em: ' + semRegistro.map(c => TriagemEntrada_ROTULOS[c]).join(', ') + '.');

  if (TriagemEntrada_El('tri_uso_medicamento').checked && TriagemEntrada_estado.itens.medicamentos.length === 0) {
    avisos.push('O paciente está marcado como usuário de medicamentos, mas nenhum foi listado.');
  }

  const naoRevisadas = TriagemEntrada_ABAS.filter(c => !TriagemEntrada_estado.abasConcluidas.has(c));
  if (naoRevisadas.length)
    avisos.push('Abas ainda não revisadas: ' + naoRevisadas.map(c => TriagemEntrada_ROTULOS[c]).join(', ') + '.');

  const caixa = TriagemEntrada_El('fin_avisos');
  caixa.innerHTML = avisos.map(TriagemEntrada_Escapar).join('<br>');
  caixa.classList.toggle('d-none', avisos.length === 0);
}



function TriagemEntrada_AbrirFinalizar() {
  if (!TriagemEntrada_AbaConcluida('geral')) {
    TriagemEntrada_MostrarAba('geral');
    TriagemEntrada_AvisarTopo('Salve a avaliação geral (aba 1) antes de finalizar a triagem.');
    return;
  }
  TriagemEntrada_FecharAlerta();
  TriagemEntrada_MontarResumoFinalizacao();
  TriagemEntrada_Modal('fin_modal').modal('show');
}


function TriagemEntrada_ConfirmarFinalizacao() {
  TriagemEntrada_Modal('fin_modal').modal('hide');
  TriagemEntrada_El('tri_banner_finalizada').classList.remove('d-none');
  TriagemEntrada_El('tri_btn_finalizar').disabled = true;
  window.scrollTo({ top: 0, behavior: 'smooth' });
}


// --- Inicialização ---
async function TriagemEntrada_Iniciar() {
  IniciarDinamicaLinhasTriagem();

  const ficha_ok = await TriagemEntrada_CarregarFicha();

  TriagemEntrada_CarregarProgressoEntrada();

  if (!ficha_ok) return;

  //const elDataHidden = document.getElementById("tri_data");
  const elDataExibicao = document.getElementById("tri_data_exibicao");

  //if (elDataHidden) elDataHidden.value = ObterDataHoraAtual();
  if (elDataExibicao) elDataExibicao.textContent = ObterDataHoraAtual();



  document.addEventListener('input', function (e) {
    if (e.target.classList && e.target.classList.contains('obg')) e.target.classList.remove('is-invalid');
  });

  document.addEventListener('change', function (e) {
    if (e.target.classList && e.target.classList.contains('obg')) e.target.classList.remove('is-invalid');
  });

  // PROTEÇÃO CONTRA ERROS:
  const tabelaMed = TriagemEntrada_El('pmed_tabela');
  if (tabelaMed) {
    tabelaMed.addEventListener('click', function (e) {
      const linha = e.target.closest('tr');
      if (linha) TriagemEntrada_SelecionarMedicamento(linha);
    });
  }

  const modalMed = TriagemEntrada_El('pmed_modal');
  if (modalMed) {
    modalMed.addEventListener('hidden.bs.modal', function () {
      if (!TriagemEntrada_estado.retornarParaModalMedicamento) return;
      TriagemEntrada_estado.retornarParaModalMedicamento = false;
      TriagemEntrada_Modal('med_modal').modal('show');
    });
  }
}

/**
 * Helper reutilizável para exibir/ocultar a descrição do option selecionado
 * Funciona tanto com select nativo quanto com Select2 (via jQuery)
 */
function VincularDescricaoSelect(idSelect, idContainerDescricao) {
  const $select = $(`#${idSelect}`);
  const $boxDesc = $(`#${idContainerDescricao}`);

  const atualizarDescricao = () => {
    const descricao = ($select.find(":selected").data("descricao") || "").trim();

    if (descricao !== "") {
      $boxDesc.find(".texto-desc").text(descricao);
      $boxDesc.removeClass("d-none");
    } else {
      $boxDesc.find(".texto-desc").text("");
      $boxDesc.addClass("d-none");
    }
  };

  $select.off("change.descricao").on("change.descricao", atualizarDescricao);
  atualizarDescricao();
}

// =====================================================================
// CONTROLE DE TELA: ADMISSÃO  (prontuario_admissao.php)
// =====================================================================

function Admissao_AgoraLocal() {
  const agora = new Date();
  const p = n => String(n).padStart(2, '0');
  return `${agora.getFullYear()}-${p(agora.getMonth() + 1)}-${p(agora.getDate())}T${p(agora.getHours())}:${p(agora.getMinutes())}`;
}



function Admissao_ValidarObrigatorios(idContainer) {
  let primeiroInvalido = null;
  document.getElementById(idContainer).querySelectorAll('.obg').forEach(function (campo) {
    const vazio = campo.value.trim() === '';
    campo.classList.toggle('is-invalid', vazio);
    if (vazio && !primeiroInvalido) primeiroInvalido = campo;
  });
  if (primeiroInvalido) {
    primeiroInvalido.scrollIntoView({ behavior: 'smooth', block: 'center' });
    primeiroInvalido.focus();
  }
  return !primeiroInvalido;
}


function Admissao_PacienteJaInternado() {
  const opcao = document.getElementById('paciente_internacao').selectedOptions[0];
  return Boolean(opcao) && opcao.dataset.internado === '1';
}

function Admissao_AoSelecionarPaciente() {
  const select = document.getElementById('paciente_internacao');
  const opcao = select.selectedOptions[0];
  const selecionado = Boolean(opcao) && opcao.value !== '';

  document.getElementById('adm_resumo_paciente').classList.toggle('d-none', !selecionado);
  document.getElementById('adm_alerta_internado').classList.toggle('d-none', !Admissao_PacienteJaInternado());

  if (!selecionado) return;

  const d = opcao.dataset;
  document.getElementById('adm_resumo_nome').textContent = d.nome || opcao.textContent;
  document.getElementById('adm_resumo_cpf').textContent = d.cpf ? formatarCPF(d.cpf) : '-';
  document.getElementById('adm_resumo_rg').textContent = formatarRG(d.rg) || '-';
  document.getElementById('adm_resumo_nascimento').textContent = formatarData(d.nascimento);
  document.getElementById('adm_resumo_status').textContent = d.status || '-';

  const obsContainer = document.getElementById('adm_resumo_obs_container');
  if (d.obs && d.obs.trim() !== '') {
    document.getElementById('adm_resumo_obs').textContent = d.obs;
    obsContainer.style.display = 'block';
  } else {
    obsContainer.style.display = 'none';
  }
}

function Admissao_AoSelecionarResponsavel() {
  const select = document.getElementById('responsavel_internacao');
  const opcao = select.selectedOptions[0];
  const selecionado = Boolean(opcao) && opcao.value !== '';

  document.getElementById('adm_resumo_responsavel').classList.toggle('d-none', !selecionado);

  if (!selecionado) return;

  const d = opcao.dataset;

  document.getElementById('adm_res_resp_nome').textContent = d.nome || opcao.textContent;
  document.getElementById('adm_res_resp_cpf').textContent = d.cpfCnpj ? formatarCPF(d.cpfCnpj) : '-';
  document.getElementById('adm_res_resp_rg').textContent = formatarRG(d.rg) || '-';
  document.getElementById('adm_res_resp_nascimento').textContent = formatarData(d.nascimento);
  document.getElementById('adm_res_resp_telefone').textContent = d.telefone ? formatarTelefone(d.telefone) : '-';
  document.getElementById('adm_res_resp_parentesco').textContent = d.parentesco && d.parentesco.trim() !== '' ? d.parentesco : 'Não informado';
}


function Admissao_Confirmar() {
  if (!Admissao_ValidarObrigatorios('adm_formulario')) return;

  if (Admissao_PacienteJaInternado()) {
    document.getElementById('adm_alerta_internado').scrollIntoView({ behavior: 'smooth', block: 'center' });
    return;
  }

  // Apenas chama o Ajax. Ele mesmo faz a requisição, mensagem e redireciona.
  CadastrarInternacao();
}


function Admissao_Iniciar() {
  document.getElementById('adm_data_entrada').value = Admissao_AgoraLocal();
  const form = document.getElementById('adm_formulario');

  form.addEventListener('input', e => e.target.classList.remove('is-invalid'));
  form.addEventListener('change', e => e.target.classList.remove('is-invalid'));
}


// =====================================================================
// CONTROLE DE TELA: LISTA DE INTERNAÇÕES  (internacoes.php)
// =====================================================================

function TriagemEntrada_IdInternacao() {
  return Number(document.getElementById("tri_id_internacao")?.value || 0);
}


function RenderizarTabelaInternacoes(lista) {
  const tbody = document.getElementById("lst_tabela_internacoes");
  if (!tbody) return;

  if (!Array.isArray(lista) || lista.length === 0) {
    tbody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center text-muted py-4">
                    Nenhuma internação encontrada.
                </td>
            </tr>`;
    return;
  }

  let html = "";

  lista.forEach((item) => {
    const idInternacao = item.id_internacao;
    const pacienteNome = item.paciente_nome ?? "";
    const pacienteCpf = item.paciente_cpf ? ` <small class="text-muted d-block">CPF: ${item.paciente_cpf}</small>` : "";
    const responsavelNome = item.responsavel_nome ?? "-";
    const dataEntrada = item.data_entrada ?? "-";
    const dias = item.dias_internacao ?? 0;
    const statusId = Number(item.status_internacao);
    const statusNome = item.status_nome ?? "-";

    // Badge de status: 396 = Triagem não iniciada, 295 = Em Admissão, 293 = Internado, 294 = Em Alta
    let badgeClass = "badge-secondary";

    if (statusId === 396)
      badgeClass = "badge-secondary";

    else if (statusId === 295)
      badgeClass = "badge-warning";

    else if (statusId === 293)
      badgeClass = "badge-primary";

    else if (statusId === 294)
      badgeClass = "badge-success";

    // Ação principal: 396 inicia a triagem; 295 continua a triagem em andamento; demais abrem detalhes
    let acoesHtml = "";
    if (statusId === 396) {
      acoesHtml += `
                <a href="prontuario_triagem_entrada.php?id_internacao=${idInternacao}"
                   class="btn btn-sm btn-warning"
                   title="Iniciar Triagem">
                    <i class="fas fa-notes-medical"></i> Iniciar triagem
                </a>
                <button type="button"
                        class="btn btn-sm btn-danger"
                        onclick="ExcluirInternacao(${idInternacao})"
                        title="Excluir internação (triagem não iniciada)">
                    <i class="fas fa-trash-alt"></i>
                </button>`;
    } else if (statusId === 295) {
      acoesHtml += `
                <a href="prontuario_triagem_entrada.php?id_internacao=${idInternacao}"
                   class="btn btn-sm btn-warning"
                   title="Continuar Triagem">
                    <i class="fas fa-notes-medical"></i> Continuar triagem
                </a>`;
    } else {
      acoesHtml += `
                <button type="button"
                        class="btn btn-sm btn-info"
                        onclick="DetalharInternacao(${idInternacao})"
                        title="Detalhes da Internação">
                    <i class="fas fa-eye"></i>
                </button>`;
    }

    html += `
            <tr>
                <td>#${idInternacao}</td>
                <td><strong>${pacienteNome}</strong>${pacienteCpf}</td>
                <td>${responsavelNome}</td>
                <td>${dataEntrada}</td>
                <td>${dias} ${dias === 1 ? "dia" : "dias"}</td>
                <td><span class="badge ${badgeClass}">${statusNome}</span></td>
                <td class="text-right">${acoesHtml}</td>
            </tr>`;
  });

  tbody.innerHTML = html;
}


function Internacoes_Filtrar() {
  const termoNome = (document.getElementById("lst_nome_filtro")?.value || "").trim().toLowerCase();
  const statusFiltro = Number(document.getElementById("status_internacao")?.value || 0);

  const filtrada = listaInternacoesCache.filter((item) => {
    const nomeMatch = !termoNome || (item.paciente_nome || "").toLowerCase().includes(termoNome);
    const statusMatch = statusFiltro === 0 || Number(item.status_internacao) === statusFiltro;
    return nomeMatch && statusMatch;
  });

  RenderizarTabelaInternacoes(filtrada);
}

//------controle de linhas da aba "Uso Substancia"

/*
function AdicionarLinhaSubstancia() {
  const container = document.getElementById("lista_linhas_substancias");
  const primeiraLinha = container.querySelector(".linha-substancia");
  const novaLinha = primeiraLinha.cloneNode(true);

  // Limpa os valores da linha clonada
  novaLinha.querySelector(".sub-id-valor").value = "";
  novaLinha.querySelector(".sub-nome-display").value = "";
  novaLinha.querySelector(".sub-via").value = "";
  novaLinha.querySelector(".sub-frequencia").value = "";
  novaLinha.querySelector(".sub-ultimo-uso").value = "";

  // Remove classes de validação antigas, se houver
  novaLinha.querySelectorAll(".is-invalid, .is-valid").forEach(el => {
    el.classList.remove("is-invalid", "is-valid");
  });

  // Habilita o botão de remover na nova linha
  const btnRemover = novaLinha.querySelector(".btn-remover-linha");
  if (btnRemover) btnRemover.disabled = false;

  // Limpa e esconde o box de descrição (via / frequência) na linha clonada
  const boxDesc = novaLinha.querySelector(".box-desc-substancia");
  const itemVia = novaLinha.querySelector(".item-desc-via");
  const itemFreq = novaLinha.querySelector(".item-desc-freq");

  if (itemVia) {
    itemVia.querySelector(".titulo-desc-via").textContent = "";
    itemVia.querySelector(".texto-desc-via").textContent = "";
    itemVia.classList.add("d-none");
  }
  if (itemFreq) {
    itemFreq.querySelector(".titulo-desc-freq").textContent = "";
    itemFreq.querySelector(".texto-desc-freq").textContent = "";
    itemFreq.classList.remove("mt-1");
    itemFreq.classList.add("d-none");
  }
  if (boxDesc) {
    boxDesc.classList.add("d-none");
  }

  container.appendChild(novaLinha);

  novaLinha.querySelector(".sub-obs").value = "";
  novaLinha.querySelector(".box-obs").style.display = "none";
  const btnObs = novaLinha.querySelector(".btn-toggle-obs");
  btnObs.classList.remove("btn-outline-info");
  btnObs.classList.add("btn-outline-secondary");
}

function RemoverLinhaSubstancia(btn) {
  const container = document.getElementById("lista_linhas_substancias");
  if (container.querySelectorAll(".linha-substancia").length > 1) {
    btn.closest(".linha-substancia").remove();
  }
}


function VincularDescricaoLinhaSubstancia() {
  const $container = $("#lista_linhas_substancias");

  $container
    .off("change.descSubstancia", ".sub-via, .sub-frequencia")
    .on("change.descSubstancia", ".sub-via, .sub-frequencia", function () {
      AtualizarDescricaoLinhaSubstancia(this.closest(".linha-substancia"));
    });
}

function AtualizarDescricaoLinhaSubstancia(linhaEl) {
  if (!linhaEl) return;

  const selVia = linhaEl.querySelector(".sub-via");
  const selFreq = linhaEl.querySelector(".sub-frequencia");

  const optVia = selVia && selVia.selectedIndex > 0 ? selVia.options[selVia.selectedIndex] : null;
  const optFreq = selFreq && selFreq.selectedIndex > 0 ? selFreq.options[selFreq.selectedIndex] : null;

  const descVia = optVia ? (optVia.dataset.descricao || "").trim() : "";
  const descFreq = optFreq ? (optFreq.dataset.descricao || "").trim() : "";

  const boxGeral = linhaEl.querySelector(".box-desc-substancia");
  const itemVia = linhaEl.querySelector(".item-desc-via");
  const itemFreq = linhaEl.querySelector(".item-desc-freq");

  if (!boxGeral || !itemVia || !itemFreq) return;

  if (descVia) {
    itemVia.querySelector(".titulo-desc-via").textContent = `Via (${optVia.text})`;
    itemVia.querySelector(".texto-desc-via").textContent = descVia;
    itemVia.classList.remove("d-none");
  } else {
    itemVia.classList.add("d-none");
  }

  if (descFreq) {
    itemFreq.querySelector(".titulo-desc-freq").textContent = `Frequência (${optFreq.text})`;
    itemFreq.querySelector(".texto-desc-freq").textContent = descFreq;
    itemFreq.classList.remove("d-none");
  } else {
    itemFreq.classList.add("d-none");
  }

  // Adiciona um pequeno espaçamento se os dois estiverem visíveis ao mesmo tempo
  itemFreq.classList.toggle("mt-1", Boolean(descVia && descFreq));

  // Mostra ou esconde o box principal da linha
  boxGeral.classList.toggle("d-none", !descVia && !descFreq);
}
*/

function AbrirModalSubstancia(btn) {
  linhaSubstanciaAtiva = btn.closest(".linha-substancia");
  $("#triagem_substancia").modal("show");
}

function AdicionarLinhaSubstancia() {
  ClonarLinha("#lista_linhas_substancias", ".linha-substancia", novaLinha => {
    novaLinha.querySelector(".sub-id-valor").value = "";
    novaLinha.querySelector(".sub-nome-display").value = "";
  });
}

function AdicionarLinhaCondicao() {
  ClonarLinha("#lista_linhas_condicoes", ".linha-condicao");
}

function AdicionarLinhaAlergia() {
  ClonarLinha("#lista_linhas_alergias", ".linha-alergia");
}

function ToggleObsSubstancia(btn) {
  const linha = btn.closest(".linha-substancia");
  const boxObs = $(linha).find(".box-obs");
  boxObs.slideToggle(180, function () {
    if (boxObs.is(":visible")) {
      boxObs.find(".sub-obs").focus();
    }
  });
}

function AtualizarStatusObs(textarea) {
  const linha = textarea.closest(".linha-substancia");
  const btnObs = linha.querySelector(".btn-toggle-obs");
  const temTexto = textarea.value.trim().length > 0;

  btnObs.classList.toggle("btn-info", temTexto);
  btnObs.classList.toggle("text-white", temTexto);
  btnObs.classList.toggle("btn-light", !temTexto);
}


//-----cadastro substância

function ObterSubstanciasDasLinhas() {
  const listaSubstancias = [];

  document.querySelectorAll("#lista_linhas_substancias .linha-substancia").forEach((linha) => {
    listaSubstancias.push({
      id_triagem_substancia: transformarEmInteiro(linha.dataset.idSalvo || 0),
      substancia_id_triagem_substancia: transformarEmInteiro(linha.querySelector(".sub-id-valor")?.value || 0),
      via_administracao_id_triagem_substancia: transformarEmInteiro(linha.querySelector(".sub-via")?.value || 0),
      frequencia_id_triagem_substancia: transformarEmInteiro(linha.querySelector(".sub-frequencia")?.value || 0),
      ultimo_uso_triagem_substancia: (linha.querySelector(".sub-ultimo-uso")?.value || "").trim(),
      obs_triagem_substancia: (linha.querySelector(".sub-obs")?.value || "").trim()
    });
  });

  return listaSubstancias;
}

/*
function TemSubstanciaDuplicada(listaSubstancias) {
  const vistos = new Set();

  for (const item of listaSubstancias) {
    const idSub = item.substancia_id_triagem_substancia;
    if (!idSub) continue;

    if (vistos.has(idSub)) return true;
    vistos.add(idSub);
  }

  return false;
}
*/

// Retorna true se houver duplicadas e destaca as linhas repetidas
function MarcarSubstanciasDuplicadas() {
  const linhas = document.querySelectorAll("#lista_linhas_substancias .linha-substancia");
  const contagem = new Map();

  linhas.forEach((linha) => {
    linha.classList.remove("border-danger");
    const idSub = transformarEmInteiro(linha.querySelector(".sub-id-valor")?.value || 0);
    if (!idSub) return;
    contagem.set(idSub, (contagem.get(idSub) || 0) + 1);
  });

  let temDuplicada = false;
  linhas.forEach((linha) => {
    const idSub = transformarEmInteiro(linha.querySelector(".sub-id-valor")?.value || 0);
    if (idSub && contagem.get(idSub) > 1) {
      linha.classList.add("border-danger");
      temDuplicada = true;
    }
  });

  return temDuplicada;
}

//#endregion