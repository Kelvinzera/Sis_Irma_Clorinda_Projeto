<?php

namespace Src\Model;

use Exception;
use PDO;
use Src\VO\PacienteVO;
use Src\VO\PessoaVO;
use Src\Model\SQL\Conexao;
use Src\Model\SQL\PACIENTE_SQL;

class PacienteMODEL extends Conexao
{

    private PDO $conexao;

    public function __construct()
    {
        //Retorna as funções PDO
        $this->conexao = parent::retornarConexao();
    }

//#region PACIENTE

    public function CadastrarPacienteMODEL(PacienteVO $vo)
    {
        $sql = $this->conexao->prepare(PACIENTE_SQL::INSERIR_PACIENTE());

        $i = 1;
        $sql->bindValue($i++, $vo->getPessoaIdPaciente());
        $sql->bindValue($i++, $vo->getDataEntradaPaciente());
        $sql->bindValue($i++, $vo->getDataSaidaPaciente());
        $sql->bindValue($i++, $vo->getStatusIdPaciente());
        $sql->bindValue($i++, $vo->getObsPaciente());
        $sql->bindValue($i++, $vo->getPessoaResponsavelIdPaciente());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ConsultarPacienteMODEL(PacienteVO $vo)
    {
        $sql = $this->conexao->prepare(PACIENTE_SQL::CARREGAR_PACIENTE());

        $i = 1;
        $sql->bindValue($i++, $vo->getStatusIdPaciente());
        //$sql->bindValue($i++, $vo->getPessoaResponsavelIdPaciente());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function AlterarPacienteMODEL(PacienteVO $vo)
    {
        $sql = $this->conexao->prepare(PACIENTE_SQL::ALTERAR_PACIENTE());

        $i = 1;
        $sql->bindValue($i++, $vo->getDataEntradaPaciente());
        $sql->bindValue($i++, $vo->getDataSaidaPaciente());
        $sql->bindValue($i++, $vo->getStatusIdPaciente());
        $sql->bindValue($i++, $vo->getObsPaciente());
        $sql->bindValue($i++, $vo->getPessoaResponsavelIdPaciente());

        $sql->bindValue($i++, $vo->getPessoaIdPaciente());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    
    public function ExcluirPacienteMODEL(PacienteVO $vo)
    {
        $sql = $this->conexao->prepare(PACIENTE_SQL::EXCLUIR_PACIENTE());

        $i = 1;

        $sql->bindValue($i++, $vo->getPessoaIdPaciente());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);

            // Verifica se é erro de chave estrangeira / restrição de integridade
            if (strpos($ex->getMessage(), '1451') !== false || strpos($ex->getMessage(), '23000') !== false) {
                return -8;
            }

            return -1;
        }
    }
        

    public function FitrarPacienteMODEL(PacienteVO $vo)
    {
        $sql = $this->conexao->prepare(PACIENTE_SQL::FILTRAR_PACIENTE());

        
        $i = 1;
     
        $sql->bindValue($i++, $vo->getStatusIdPaciente());
        //$sql->bindValue($i++, $vo->getPessoaResponsavelIdPaciente());
        $sql->bindValue($i++, "%" . $vo->getNomePaciente() . "%");

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    ///---------------- AUXILIARES


    public function DetalharPacienteNaoCadastradoMODEL(PessoaVO $vo)
    {
        $sql = $this->conexao->prepare(PACIENTE_SQL::DETALHAR_PACIENTE_NAO_CADASTRADO());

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
    

    public function DetalharStatusPacienteMODEL(PacienteVO $vo)
    {
        $sql = $this->conexao->prepare(PACIENTE_SQL::DETALHAR_STATUS_PACIENTE());

        $i = 1;
 
        $sql->bindValue($i++, $vo->getStatusIdPaciente());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }
    
    public function DetalharPessoaResponsavelPacienteMODEL(PessoaVO $vo)
    {
        $sql = $this->conexao->prepare(PACIENTE_SQL::DETALHAR_PESSOA_RESPONSAVEL_PACIENTE());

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
    

    //#endregion DOMINIO
    //#endregion GRUPO DOMÍNIO

}
