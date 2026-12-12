<?php

namespace Src\Model;

use Exception;
use PDO;
use Src\VO\InternacaoVO;
use Src\Model\SQL\Conexao;
use Src\Model\SQL\INTERNACAO_SQL;

class InternacaoMODEL extends Conexao
{

    private PDO $conexao;

    public function __construct()
    {
        $this->conexao = parent::retornarConexao();
    }

    //#region INTERNAÇÃO

    public function CadastrarInternacaoMODEL(InternacaoVO $vo)
    {
        try {
            $this->conexao->beginTransaction();

            // Regra: um paciente não pode ter duas internações ativas
            $total = $this->contarInternacaoAtivaPaciente($vo->getPacienteIdInternacao());

            if ($total > 0) {
                $this->conexao->rollBack();
                return PACIENTE_JA_INTERNADO;
            }

            $sql = $this->conexao->prepare(INTERNACAO_SQL::INSERIR_INTERNACAO());

            $i = 1;
            $sql->bindValue($i++, $vo->getPacienteIdInternacao());
            $sql->bindValue($i++, $vo->getPessoaResponsavelIdInternacao());
            $sql->bindValue($i++, $vo->getModalidadeInternacaoIdInternacao());
            $sql->bindValue($i++, $vo->getMotivoEntradaIdInternacao());
            $sql->bindValue($i++, $vo->getOrigemEncaminhamentoIdInternacao());
            $sql->bindValue($i++, $vo->getDataEntradaPacienteInternacao());
            // Status sempre "ativo" na entrada — não vem do formulário
            $sql->bindValue($i++, INTERNACAO_STATUS_TRIAGEM_NAO_INICIADA);

            $sql->execute();

            $idInternacao = (int) $this->conexao->lastInsertId();

            $this->conexao->commit();
            return $idInternacao;
        } catch (Exception $ex) {
            $this->conexao->rollBack();
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    // UPDATE de alta: só data de saída, motivo de saída e status mudam
    public function AtualizarInternacaoMODEL(InternacaoVO $vo)
    {
        try {
            $this->conexao->beginTransaction();

            $internacao = $this->buscarInternacao($vo->getIdInternacao());

            if (!$internacao) {
                $this->conexao->rollBack();
                return INTERNACAO_NAO_ENCONTRADA;
            }

            // Regra: não permite "alta" dupla
            $statusAtual = (int) $internacao['status_internacao'];

            if ($statusAtual === INTERNACAO_STATUS_ALTA) {
                $this->conexao->rollBack();
                return INTERNACAO_JA_FINALIZADA;
            }


            if (
                $statusAtual === INTERNACAO_STATUS_TRIAGEM_NAO_INICIADA
                || $statusAtual === INTERNACAO_STATUS_EM_ADMISSAO
            ) {
                $this->conexao->rollBack();
                return INTERNACAO_SEM_TRIAGEM_ENTRADA;
            }



            if ($statusAtual === INTERNACAO_STATUS_CANCELADA) {
                $this->conexao->rollBack();
                return INTERNACAO_JA_FINALIZADA;  // reusa constante — já foi finalizada
            }


            $sql = $this->conexao->prepare(INTERNACAO_SQL::ATUALIZAR_INTERNACAO());

            $i = 1;
            $sql->bindValue($i++, $vo->getDataSaidaPacienteInternacao());
            $sql->bindValue($i++, $vo->getMotivoSaidaIdInternacao());
            $sql->bindValue($i++, INTERNACAO_STATUS_ALTA);
            $sql->bindValue($i++, $vo->getIdInternacao());

            $sql->execute();

            $this->conexao->commit();
            return 1;
        } catch (Exception $ex) {
            $this->conexao->rollBack();
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    /*
    // Versão "ficha" (com nomes e dias) — usado pelo EndPoint
    public function DetalharInternacaoMODEL(InternacaoVO $vo)
    {
        try {
            $sql = $this->conexao->prepare(INTERNACAO_SQL::DETALHAR_INTERNACAO_FICHA());

            $i = 1;
            $sql->bindValue($i++, $vo->getIdInternacao());

            $sql->execute();

            return $sql->fetch(\PDO::FETCH_ASSOC) ?: [];
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }*/

    // paciente_id = 0 traz todas; nome NULL = sem filtro
    public function ListarInternacoesMODEL(InternacaoVO $vo)
    {

        $idInternacao = (int) $vo->getIdInternacao();
        $filtrarPorId = $idInternacao > 0;

        $sql = $this->conexao->prepare(INTERNACAO_SQL::LISTAR_INTERNACOES($filtrarPorId));

        $i = 1;
        $sql->bindValue($i++, GRUPO_MODALIDADE_INTERNACAO);
        $sql->bindValue($i++, GRUPO_MOTIVO_ENTRADA_GATILHO_INTERNACAO);
        $sql->bindValue($i++, GRUPO_ORIGEM_ENCAMINHAMENTO_INTERNACAO);
        $sql->bindValue($i++, GRUPO_STATUS_INTERNACAO);
        $sql->bindValue($i++, GRUPO_MOTIVO_SAIDA_INTERNACAO);

        if ($filtrarPorId) {
            $sql->bindValue($i++, $idInternacao, \PDO::PARAM_INT);
        }


        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function CancelarInternacaoMODEL(InternacaoVO $vo)
    {
        try {
            $this->conexao->beginTransaction();

            $internacao = $this->buscarInternacao($vo->getIdInternacao());

            if (!$internacao) {
                $this->conexao->rollBack();
                return INTERNACAO_NAO_ENCONTRADA;
            }

            $statusAtual = (int) $internacao['status_internacao'];

            // Só cancela em 295 (Em Admissão)
            if ($statusAtual === INTERNACAO_STATUS_ATIVO) {
                $this->conexao->rollBack();
                return INTERNACAO_JA_EM_ANDAMENTO;  // nova constante, ver abaixo
            }

            if (
                $statusAtual === INTERNACAO_STATUS_ALTA
                || $statusAtual === INTERNACAO_STATUS_CANCELADA
            ) {
                $this->conexao->rollBack();
                return INTERNACAO_JA_FINALIZADA;
            }

            $sql = $this->conexao->prepare(INTERNACAO_SQL::CANCELAR_INTERNACAO());

            $i = 1;
            $sql->bindValue($i++, INTERNACAO_STATUS_CANCELADA);
            $sql->bindValue($i++, $vo->getMotivoSaidaIdInternacao());
            $sql->bindValue($i++, $vo->getDataSaidaPacienteInternacao());
            $sql->bindValue($i++, $vo->getIdInternacao());

            $sql->execute();

            $this->conexao->commit();
            return 1;
        } catch (Exception $ex) {
            $this->conexao->rollBack();
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }


    //#endregion INTERNAÇÃO

    //#region APOIO (usados dentro dos try/catch dos métodos acima)



    private function buscarInternacao(int $idInternacao): array
    {
        $sql = $this->conexao->prepare(INTERNACAO_SQL::DETALHAR_INTERNACAO());

        $i = 1;
        $sql->bindValue($i++, $idInternacao);

        $sql->execute();

        return $sql->fetch(\PDO::FETCH_ASSOC) ?: [];
    }


    private function contarInternacaoAtivaPaciente(int $pacienteId): int
    {
        $sql = $this->conexao->prepare(INTERNACAO_SQL::CONTAR_INTERNACAO_STATUS_PACIENTE());

        $i = 1;
        $sql->bindValue($i++, $pacienteId);
        $sql->bindValue($i++, INTERNACAO_STATUS_ATIVO);

        $sql->execute();

        $linha = $sql->fetch(\PDO::FETCH_ASSOC);

        return (int) $linha['total'];
    }


    //----

    public function DetalharStatusInternacaoMODEL(InternacaoVO $vo)
    {
        $sql = $this->conexao->prepare(INTERNACAO_SQL::DETALHAR_CARACTERISTICAS_DE_ADMINSSAO_INTERNAMENTO());

        $i = 1;

        $sql->bindValue($i++, GRUPO_STATUS_INTERNACAO);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }


    public function DetalharPacienteInternacaoMODEL(InternacaoVO $vo)
    {
        $sql = $this->conexao->prepare(INTERNACAO_SQL::CARREGAR_PACIENTE_ADMISSAO());

        $i = 1;

        $sql->bindValue($i++, GRUPO_STATUS_PACIENTE);
        $sql->bindValue($i++, ITEM_PACIENTE_APTO_PARA_INTERNACAO);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }


    public function DetalharModalidadeInternacaoMODEL(InternacaoVO $vo)
    {
        $sql = $this->conexao->prepare(INTERNACAO_SQL::DETALHAR_CARACTERISTICAS_DE_ADMINSSAO_INTERNAMENTO());

        $i = 1;

        $sql->bindValue($i++, GRUPO_MODALIDADE_INTERNACAO);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharMotivoEntradaGatilhoInternacaoMODEL(InternacaoVO $vo)
    {
        $sql = $this->conexao->prepare(INTERNACAO_SQL::DETALHAR_CARACTERISTICAS_DE_ADMINSSAO_INTERNAMENTO());

        $i = 1;

        $sql->bindValue($i++, GRUPO_MOTIVO_ENTRADA_GATILHO_INTERNACAO);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharOrigemEncaminhamentoInternacaoMODEL(InternacaoVO $vo)
    {
        $sql = $this->conexao->prepare(INTERNACAO_SQL::DETALHAR_CARACTERISTICAS_DE_ADMINSSAO_INTERNAMENTO());

        $i = 1;

        $sql->bindValue($i++, GRUPO_ORIGEM_ENCAMINHAMENTO_INTERNACAO);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    //#endregion APOIO

}
