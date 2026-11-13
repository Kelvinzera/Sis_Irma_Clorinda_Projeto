<?php

namespace Src\Model;

use Exception;
use PDO;
use Src\VO\PessoaVO;
use Src\VO\EnderecoVO;
use Src\Model\SQL\Conexao;
use Src\Model\SQL\PESSOA_SQL;
use Src\Model\SQL\USUARIO_SQL;


class PessoaMODEL extends Conexao
{
  private PDO $conexao;

  public function __construct()
  {
    //Retorna as funções PDO
    $this->conexao = parent::retornarConexao();
  }

//#region PESSOA

  public function CadastrarPessoaMODEL(PessoaVO $vo)
  {
    // Inicia a transação para garantir a segurança dos dados (Pessoa + Endereço)
    $this->conexao->beginTransaction();

    try {
      // 1° Passo: Prepara e insere a Pessoa
      $sql = $this->conexao->prepare(PESSOA_SQL::INSERIR_PESSOA());

      $i = 1;
      $sql->bindValue($i++, $vo->getNomePessoa());
      $sql->bindValue($i++, $vo->getEmailPessoa());
      $sql->bindValue($i++, $vo->getDataNascimentoPessoa());
      $sql->bindValue($i++, $vo->getCpfCnpjPessoa());
      $sql->bindValue($i++, $vo->getRgPessoa());
      $sql->bindValue($i++, $vo->getTelefonePessoa());
      $sql->bindValue($i++, $vo->getSexoPessoaIdPessoa());
      $sql->bindValue($i++, $vo->getTipoPessoaIdPessoa());
      $sql->bindValue($i++, $vo->getProfissaoIdPessoa());
      $sql->bindValue($i++, $vo->getNumCertificadoProfissionalPessoa());

      $sql->execute();

      // RECUPERAR O ID DA PESSOA/PROJETO RECÉM-CADASTRADO
      $id_pessoa = $this->conexao->lastInsertId();

      // POPULAR O VO COM O ID PARA USAR NO ENDEREÇO
      $vo->setIdPessoaEndereco($id_pessoa);

      // PROCESSO QUE GRAVA O ENDERECO
      // 1° - verifica se a cidade daquele estado existe
      $sql = $this->conexao->prepare(USUARIO_SQL::VERIFICAR_CIDADE_CADASTRADA());
      $sql->bindValue(1, $vo->getCidade());
      $sql->bindValue(2, $vo->getEstado());

      $sql->execute();

      // Tem cidade? essa variavel recupera a cidade se existir
      $tem_cidade = $sql->fetchAll(\PDO::FETCH_ASSOC);

      $idcidade = 0;

      // verifica se encontrou a cidade
      if (count($tem_cidade) > 0) {
        $idcidade = $tem_cidade[0]['id_cidade'];
      } else {
        $id_estado = 0;

        // 2° - VERIFICA SE HÁ O ESTADO
        $sql = $this->conexao->prepare(USUARIO_SQL::VERIFICAR_ESTADO_CADASTRADO());
        $sql->bindValue(1, $vo->getEstado());

        $sql->execute();

        $tem_estado = $sql->fetchAll(\PDO::FETCH_ASSOC);

        // verifica se encontrou o estado
        if (count($tem_estado) > 0) {
          $id_estado = $tem_estado[0]['id_estado'];
        } else {
          // CADASTRA O ESTADO
          $sql = $this->conexao->prepare(USUARIO_SQL::CADASTRAR_ESTADO());
          $sql->bindValue(1, null);
          $sql->bindValue(2, $vo->getEstado());
          $sql->execute();

          $id_estado = $this->conexao->lastInsertId();
        }

        // CADASTRA CIDADE
        $sql = $this->conexao->prepare(USUARIO_SQL::CADASTRAR_CIDADE());
        $sql->bindValue(1, $vo->getCidade());
        $sql->bindValue(2, $id_estado);
        $sql->execute();

        $idcidade = $this->conexao->lastInsertId();
      }

      // Grava o Endereço final atrelando ao ID gerado no começo
      $sql = $this->conexao->prepare(PESSOA_SQL::CADASTRAR_ENDERECO_PESSOA());
      $i = 1;
      $sql->bindValue($i++, $vo->getRua());
      $sql->bindValue($i++, $vo->getBairro());
      $sql->bindValue($i++, $vo->getCEP());
      $sql->bindValue($i++, $idcidade);
      $sql->bindValue($i++, $vo->getIdPessoaEndereco());
      $sql->execute();

      // Se tudo deu certo, confirma no banco de dados
      $this->conexao->commit();
      return 1;
    } catch (Exception $ex) {
      // Se qualquer um dos passos falhar, desfaz tudo o que foi feito na tentativa

      //FOI UTILIZADO O METODO DE CASCATEAMENTO DE HIERARQUIA ENTRE AS CLASS DE VO (lOGErroVO -> EnderecoVO -> PessoaVO)
      //Utilizar em USUARIO
      $this->conexao->rollBack();
      $vo->setErroTecnico($ex->getMessage());
      $vo->setFuncaoErro(__METHOD__);
      parent::GravarErroLog($vo);
      return -1;
    }
  }

  public function CarregarPessoaMODEL(PessoaVO $vo)
  {
    $sql = $this->conexao->prepare(PESSOA_SQL::CARREGAR_PESSOA());

    $i = 1;
    $sql->bindValue($i++, $vo->getTipoPessoaIdPessoa());
    $sql->bindValue($i++, $vo->getSexoPessoaIdPessoa());
    $sql->bindValue($i++, $vo->getProfissaoIdPessoa());

    try {
      $sql->execute();
      return $sql->fetchAll(\PDO::FETCH_ASSOC);
    } catch (Exception $ex) {
      $vo->setErroTecnico($ex->getMessage());
      parent::gravarErroLog($vo);
      return -1;
    }
  }

  public function AlterarPessoaMODEL(PessoaVO $vo)
  {
    // Inicia a transação para garantir a segurança dos dados (Pessoa + Endereço)
    $this->conexao->beginTransaction();

    try {
      // 1° Passo: Prepara e insere a Pessoa
      $sql = $this->conexao->prepare(PESSOA_SQL::ALTERAR_PESSOA());

      $i = 1;
      $sql->bindValue($i++, $vo->getNomePessoa());
      $sql->bindValue($i++, $vo->getEmailPessoa());
      $sql->bindValue($i++, $vo->getDataNascimentoPessoa());
      $sql->bindValue($i++, $vo->getCpfCnpjPessoa());
      $sql->bindValue($i++, $vo->getRgPessoa());
      $sql->bindValue($i++, $vo->getTelefonePessoa());
      $sql->bindValue($i++, $vo->getSexoPessoaIdPessoa());
      $sql->bindValue($i++, $vo->getTipoPessoaIdPessoa());
      $sql->bindValue($i++, $vo->getProfissaoIdPessoa());
      $sql->bindValue($i++, $vo->getNumCertificadoProfissionalPessoa());

      $sql->bindValue($i++, $vo->getId());

      $sql->execute();

      // RECUPERAR O ID DA PESSOA/PROJETO RECÉM-CADASTRADO
      $id_pessoa = $vo->getId();

      $vo->setIdPessoaEndereco($id_pessoa);

      // PROCESSO QUE GRAVA O ENDERECO
      // 1° - verifica se a cidade daquele estado existe
      $sql = $this->conexao->prepare(USUARIO_SQL::VERIFICAR_CIDADE_CADASTRADA());
      $sql->bindValue(1, $vo->getCidade());
      $sql->bindValue(2, $vo->getEstado());

      $sql->execute();

      // Tem cidade? essa variavel recupera a cidade se existir
      $tem_cidade = $sql->fetchAll(\PDO::FETCH_ASSOC);

      $idcidade = 0;

      // verifica se encontrou a cidade
      if (count($tem_cidade) > 0) {
        $idcidade = $tem_cidade[0]['id_cidade'];
      } else {

        $id_estado = 0;

        $iEstado = 1;

        // 2° - VERIFICA SE HÁ O ESTADO
        $sql = $this->conexao->prepare(USUARIO_SQL::VERIFICAR_ESTADO_CADASTRADO());
        $sql->bindValue($iEstado++, $vo->getEstado());

        $sql->execute();

        $tem_estado = $sql->fetchAll(\PDO::FETCH_ASSOC);

        // verifica se encontrou o estado
        if (count($tem_estado) > 0) {
          $id_estado = $tem_estado[0]['id_estado'];
        } else {

          // CADASTRA O ESTADO
          $sql = $this->conexao->prepare(USUARIO_SQL::CADASTRAR_ESTADO());
          $sql->bindValue(1, null);
          $sql->bindValue(2, $vo->getEstado());
          $sql->execute();

          $id_estado = $this->conexao->lastInsertId();
        }

        // CADASTRA CIDADE
        $sql = $this->conexao->prepare(USUARIO_SQL::CADASTRAR_CIDADE());
        $sql->bindValue(1, $vo->getCidade());
        $sql->bindValue(2, $id_estado);
        $sql->execute();

        $idcidade = $this->conexao->lastInsertId();
      }

      // Grava o Endereço final atrelando ao ID gerado no começo
      $sql = $this->conexao->prepare(PESSOA_SQL::ALTERAR_ENDERECO_PESSOA());
      $i = 1;
      $sql->bindValue($i++, $vo->getRua());
      $sql->bindValue($i++, $vo->getBairro());
      $sql->bindValue($i++, $vo->getCEP());
      $sql->bindValue($i++, $idcidade);
      $sql->bindValue($i++, $vo->getIdPessoaEndereco());
      $sql->execute();

      // Se tudo deu certo, confirma no banco de dados
      $this->conexao->commit();
      return 1;
    } catch (Exception $ex) {
      // Se qualquer um dos passos falhar, desfaz tudo o que foi feito na tentativa

      //FOI UTILIZADO O METODO DE CASCATEAMENTO DE HIERARQUIA ENTRE AS CLASS DE VO (lOGErroVO -> EnderecoVO -> PessoaVO)
      //Utilizar em USUARIO
      $this->conexao->rollBack();
      $vo->setErroTecnico($ex->getMessage());
      $vo->setFuncaoErro(__METHOD__);
      parent::GravarErroLog($vo);
      return -1;
    }
  }

  public function ExcluirPessoaMODEL(PessoaVO $vo)
  {
    // 1. Inicia a transação para garantir a segurança da exclusão em cascata manual
    $this->conexao->beginTransaction();

    try {
        // 2. Primeiro Passo: Prepara e EXECUTA a exclusão do endereço da pessoa
        $sqlEndereco = $this->conexao->prepare(PESSOA_SQL::EXCLUIR_ENDERECO_PESSOA());
        $sqlEndereco->bindValue(1, $vo->getId());
        $sqlEndereco->execute();

        // 3. Segundo Passo: Prepara e EXECUTA a exclusão do registro da pessoa
        $sqlPessoa = $this->conexao->prepare(PESSOA_SQL::EXCLUIR_PESSOA());
        $sqlPessoa->bindValue(1, $vo->getId());
        $sqlPessoa->execute();

        // 4. Se ambas as exclusões rodaram sem erros, confirma as alterações no banco
        $this->conexao->commit();
        return 1;

    } catch (Exception $ex) {
        // 5. Se qualquer uma das queries falhar, desfaz o que foi feito
        $this->conexao->rollBack();

        $vo->setErroTecnico($ex->getMessage());
        $vo->setFuncaoErro(__METHOD__);
        parent::GravarErroLog($vo);

        // Verifica se é erro de chave estrangeira (Restrição do Banco de Dados)
        if (strpos($ex->getMessage(), '1451') !== false || strpos($ex->getMessage(), '23000') !== false) {
            return -8; 
        }

        return -1;
    }
  }

  public function FiltrarPessoaMODEL(PessoaVO $vo)
  {
    $sql = $this->conexao->prepare(PESSOA_SQL::FILTRAR_PESSOA());

    $i = 1;
    $sql->bindValue($i++, "%" . $vo->getNomePessoa() .  "%");
  
    
    try {
      $sql->execute();
      return $sql->fetchAll(\PDO::FETCH_ASSOC);
    } catch (Exception $ex) {
      $vo->setErroTecnico($ex->getMessage());
      parent::gravarErroLog($vo);
      return -1;
    }
  }

  //-------------------COMPLEMENTARES


  public function VerificarNomePessoaMODEL(PessoaVO $vo)
    {
        $sql = $this->conexao->prepare(PESSOA_SQL::VERIFICAR_NOME_PESSOA());


        $i = 1;

        $sql->bindValue($i++, $vo->getNomePessoa());

        try {
            $sql->execute();
            return $sql->fetch(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

  public function DetalharSexoPessoaMODEL(PessoaVO $vo)
  {
    $sql = $this->conexao->prepare(PESSOA_SQL::DETALHAR_SEXO_PESSOA());

    $i = 1;

    $sql->bindValue($i++, $vo->getSexoPessoaIdPessoa());

    try {
      $sql->execute();
      return $sql->fetchAll(\PDO::FETCH_ASSOC);
    } catch (Exception $ex) {
      $vo->setErroTecnico($ex->getMessage());
      parent::gravarErroLog($vo);
      return -1;
    }
  }


  public function DetalharTipoPessoaMODEL(PessoaVO $vo)
  {
    $sql = $this->conexao->prepare(PESSOA_SQL::DETALHAR_TIPO_PESSOA());

    $i = 1;

    $sql->bindValue($i++, $vo->getTipoPessoaIdPessoa());

    try {
      $sql->execute();
      return $sql->fetchAll(\PDO::FETCH_ASSOC);
    } catch (Exception $ex) {
      $vo->setErroTecnico($ex->getMessage());
      parent::gravarErroLog($vo);
      return -1;
    }
  }


  public function DetalharProfissaoPessoaMODEL(PessoaVO $vo)
  {
    $sql = $this->conexao->prepare(PESSOA_SQL::DETALHAR_PROFISSAO_PESSOA());

    $i = 1;

    $sql->bindValue($i++, $vo->getProfissaoIdPessoa());

    try {
      $sql->execute();
      return $sql->fetchAll(\PDO::FETCH_ASSOC);
    } catch (Exception $ex) {
      $vo->setErroTecnico($ex->getMessage());
      parent::gravarErroLog($vo);
      return -1;
    }
  }
}
