function MostrarMensagem(ret) {
  if (ret == 2) {
    toastr.info('Usuario não encontrado.');
  }

  else if (ret == 1) {
    toastr.success("Ação realizada com sucesso.");
  }

  else if (ret == 0) {
    toastr.warning("Preencher os campos obrigatórios.");
  }

  else if (ret == -1) {
    toastr.error("Ocorreu um erro na operação.");
  }

  else if (ret == -2) {
    toastr.error('CEP não encontrado.');
  }

  else if (ret == -3) {
    toastr.error('Formato de CEP inválido.');
  }

  else if (ret == -4) {
    toastr.error('CPF inválido.');
  }

  else if (ret == -5) {
    toastr.error('E-mail inválido.');
  }

  else if (ret == -6) {
    toastr.error('E-mail já cadastrado.');
  }

  else if (ret == -7) {
    toastr.error('Usuário não encontrado.');
  }

  else if (ret == -8) {
    toastr.warning('Não é possível excluir este registro pois ele possui itens vinculados.');
  }

  else if (ret == -9) {
    toastr.error('CNPJ inválido.');
  }

  else if (ret == -10) {
    toastr.error('Essa movimentação não pode ser alterada, pois ela faz parte de um plano cancelado ou que foi renegociado.');
  }


}

function MensagemCustomizada(msg) {
  toastr.info(msg);
}


function Mensagem(msg, cor) {
  switch (cor) {
    case COR_MSG_ERRO:
      toastr.error(msg);
      break;
    case COR_MSG_ATENCAO:
      toastr.warning(msg);
      break;
    case COR_MSG_SUCESSO:
      toastr.success(msg);
      break;
    case COR_MSG_INFORMACAO:
      toastr.info(msg);
      break;

    default:
      break;
  }
}


// Recebe a flag de erro do back (qualquer retorno diferente de 1) e mostra a mensagem certa.
function MensagemProntuario(ret) {

  const MENSAGENS = {
    // Triagem
    [TRIAGEM_TIPO_JA_EXISTE]: 'Já existe uma triagem deste tipo para esta internação.',
    [TRIAGEM_COM_MEDICAMENTO]: 'Não é possível desativar "uso de medicamentos" com medicamentos já listados.',
    [TRIAGEM_SEM_USO_MEDICAMENTO]: 'A triagem está como "sem uso de medicamentos". Ative a opção na aba 1 antes de cadastrar medicamentos.',
    [TRIAGEM_NAO_ENCONTRADA]: 'Triagem não encontrada.',
    [TRIAGEM_DADOS_INVALIDOS]: 'Dados da triagem inválidos. Verifique os campos obrigatórios.',

    // Internação
    [PACIENTE_JA_INTERNADO]: 'Este paciente já possui uma internação ativa.',
    [INTERNACAO_NAO_ENCONTRADA]: 'Internação não encontrada.',
    [INTERNACAO_DADOS_INVALIDOS]: 'Dados da internação inválidos. Verifique os campos obrigatórios.',
    [INTERNACAO_PACIENTE_INEXISTENTE]: 'Paciente não encontrado.',
    [INTERNACAO_JA_FINALIZADA]: 'Esta internação já foi finalizada (alta registrada).',
    [INTERNACAO_SEM_TRIAGEM_ENTRADA]: 'Não é possível dar alta sem a triagem de entrada registrada.',
    [INTERNACAO_JA_EM_ANDAMENTO]: 'Não é possível cancelar uma internação já em andamento. Use "Dar Alta".',
    [TRIAGEM_PA_INCOMPLETA]: 'Pressão arterial sistólica e diastólica devem ser informadas juntas.',
    [TRIAGEM_SUBSTANCIA_JA_EXISTE]: 'Já existe um cadastro de substâncias para essa internação. Verifique após o fechamento da triagem a necessidade de alteração.'
  };

  const msg = MENSAGENS[Number(ret)];

  if (msg) Mensagem(msg, COR_MSG_ATENCAO);       // regra de negócio recusada pelo back

  else Mensagem(MSG_ERRO, COR_MSG_ERRO);         // -1 ou qualquer código sem mensagem
}
