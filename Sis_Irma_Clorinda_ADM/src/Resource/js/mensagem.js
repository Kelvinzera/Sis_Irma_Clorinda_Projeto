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