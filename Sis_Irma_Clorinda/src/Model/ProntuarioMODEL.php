<?php

namespace Src\Model;

use Exception;
use PDO;
use Src\VO\TriagemRiscoVO;
use Src\VO\TriagemVO;
use Src\Model\SQL\Conexao;
use Src\Model\SQL\INTERNACAO_SQL;
use Src\Model\SQL\PRONTUARIO_SQL;

class ProntuarioMODEL extends Conexao
{

    private PDO $conexao;

    public function __construct()
    {
        $this->conexao = parent::retornarConexao();
    }

    private function atualizarStatusInternacao(int $idInternacao, int $novoStatus): void
    {
        $sql = $this->conexao->prepare(INTERNACAO_SQL::ATUALIZAR_STATUS_INTERNACAO());
        $sql->bindValue(1, $novoStatus);
        $sql->bindValue(2, $idInternacao);
        $sql->execute();
    }


    private function inserirExtensaoTriagem(int $idTriagem, TriagemVO $vo): void
    {
        if ((int) $vo->getTipoTriagemIdTriagem() === ITEM_TRIAGEM_TIPO_DIARA) {
            $sql = $this->conexao->prepare(PRONTUARIO_SQL::INSERIR_TRIAGEM_DIARIA());
            $i = 1;
            $sql->bindValue($i++, $idTriagem);
            $sql->bindValue($i++, $vo->getRotinaDiariaIdTriagemDiaria());
            $sql->bindValue($i++, $vo->getIntensidadeFissuraIdTriagemDiaria());
            $sql->bindValue($i++, $vo->getAdesaoMedicamentosaIdTriagemDiaria());
            $sql->bindValue($i++, $vo->getParticipacaoRotinaIdTriagemDiaria());
            $sql->bindValue($i++, $vo->getIntercorrenciaTriagemDiaria());
            $sql->bindValue($i++, $vo->getDescricaoIntercorrenciaTriagemDiaria());
            $sql->execute();
            return;
        }

        if ((int) $vo->getTipoTriagemIdTriagem() === ITEM_TRIAGEM_TIPO_ENTRADA) {
            $statusInicial = (int) $vo->getStatusTriagemEntrada();
            if ($statusInicial < ABA_STATUS_AVALIACAO_GERAL_CONCLUIDO) {
                $statusInicial = ABA_STATUS_AVALIACAO_GERAL_CONCLUIDO;
            }

            $sql = $this->conexao->prepare(PRONTUARIO_SQL::INSERIR_TRIAGEM_ENTRADA());
            $i = 1;
            $sql->bindValue($i++, $idTriagem);
            $sql->bindValue($i++, $vo->getSinalAlertaAbstinenciaTriagemEntrada());
            $sql->bindValue($i++, $vo->getSinalAlertaPsiquiatricoTriagemEntrada());
            $sql->bindValue($i++, $vo->getSinalAlertaInfecciosoTriagemEntrada());
            $sql->bindValue($i++, $vo->getCondutaAlertaTriagemEntrada());
            $sql->bindValue($i++, $statusInicial);
            $sql->execute();
        }
    }


    private function salvarOuAtualizarExtensaoTriagem(int $idTriagem, TriagemVO $vo): void
    {
        if ((int) $vo->getTipoTriagemIdTriagem() === ITEM_TRIAGEM_TIPO_DIARA) {
            $sqlUpd = $this->conexao->prepare(PRONTUARIO_SQL::ATUALIZAR_TRIAGEM_DIARIA());
            $i = 1;
            $sqlUpd->bindValue($i++, $vo->getRotinaDiariaIdTriagemDiaria());
            $sqlUpd->bindValue($i++, $vo->getIntensidadeFissuraIdTriagemDiaria());
            $sqlUpd->bindValue($i++, $vo->getAdesaoMedicamentosaIdTriagemDiaria());
            $sqlUpd->bindValue($i++, $vo->getParticipacaoRotinaIdTriagemDiaria());
            $sqlUpd->bindValue($i++, $vo->getIntercorrenciaTriagemDiaria());
            $sqlUpd->bindValue($i++, $vo->getDescricaoIntercorrenciaTriagemDiaria());
            $sqlUpd->bindValue($i++, $idTriagem);
            $sqlUpd->execute();

            if ($sqlUpd->rowCount() === 0) {
                $this->inserirExtensaoTriagem($idTriagem, $vo);
            }
            return;
        }

        if ((int) $vo->getTipoTriagemIdTriagem() === ITEM_TRIAGEM_TIPO_ENTRADA) {
            $sqlUpd = $this->conexao->prepare(PRONTUARIO_SQL::ATUALIZAR_TRIAGEM_ENTRADA());
            $i = 1;
            $sqlUpd->bindValue($i++, $vo->getSinalAlertaAbstinenciaTriagemEntrada());
            $sqlUpd->bindValue($i++, $vo->getSinalAlertaPsiquiatricoTriagemEntrada());
            $sqlUpd->bindValue($i++, $vo->getSinalAlertaInfecciosoTriagemEntrada());
            $sqlUpd->bindValue($i++, $vo->getCondutaAlertaTriagemEntrada());
            $sqlUpd->bindValue($i++, $vo->getStatusTriagemEntrada());
            $sqlUpd->bindValue($i++, $idTriagem);
            $sqlUpd->execute();

            if ($sqlUpd->rowCount() === 0) {
                $this->inserirExtensaoTriagem($idTriagem, $vo);
            }
        }
    }

    public function CadastrarTriagemMODEL(TriagemVO $vo)
    {
        try {
            $this->conexao->beginTransaction();

            if ($this->tipoTriagemUnicoPorInternacao((int) $vo->getTipoTriagemIdTriagem())) {
                $total = $this->contarTriagensTipoInternacao(
                    (int) $vo->getInternacaoIdTriagem(),
                    (int) $vo->getTipoTriagemIdTriagem()
                );

                if ($total > 0) {
                    $this->conexao->rollBack();
                    return TRIAGEM_TIPO_JA_EXISTE;
                }
            }

            $sql = $this->conexao->prepare(PRONTUARIO_SQL::INSERIR_TRIAGEM());

            $i = 1;
            $sql->bindValue($i++, $vo->getUsuarioIdTriagem());
            $sql->bindValue($i++, $vo->getInternacaoIdTriagem());
            $sql->bindValue($i++, $vo->getTipoTriagemIdTriagem());
            $sql->bindValue($i++, $vo->getDataTriagem());
            $sql->bindValue($i++, $vo->getPressaoArterialSistolicaTriagem());
            $sql->bindValue($i++, $vo->getPressaoArterialDiastolicaTriagem());
            $sql->bindValue($i++, $vo->getFrequenciaCardiacaTriagem());
            $sql->bindValue($i++, $vo->getTemperaturaCorporalTriagem());
            $sql->bindValue($i++, $vo->getSaturacaoOxigenioTriagem());
            $sql->bindValue($i++, $vo->getGlicemiaCapilarTriagem());
            $sql->bindValue($i++, $vo->getNivelConscienciaIdTriagem());
            $sql->bindValue($i++, $vo->getCondicaoFisicaIdTriagem());
            $sql->bindValue($i++, $vo->getCondicaoPsicologicaIdTriagem());
            $sql->bindValue($i++, $vo->getComportamentoIdTriagem());
            $sql->bindValue($i++, $vo->getEmocionalIdTriagem());
            $sql->bindValue($i++, $vo->getAlimentacaoIdTriagem());
            $sql->bindValue($i++, $vo->getSonoIdTriagem());
            $sql->bindValue($i++, $vo->getEstadoGeralIdTriagem());
            $sql->bindValue($i++, $vo->getObsGeralTriagem());

            $sql->execute();

            $idTriagem = (int) $this->conexao->lastInsertId();

            $this->inserirExtensaoTriagem($idTriagem, $vo);

            if ((int) $vo->getTipoTriagemIdTriagem() === ITEM_TRIAGEM_TIPO_ENTRADA) {
                $this->atualizarStatusInternacao((int) $vo->getInternacaoIdTriagem(), INTERNACAO_STATUS_EM_ADMISSAO);
            }

            $this->conexao->commit();
            return $idTriagem;
        } catch (Exception $ex) {
            $this->conexao->rollBack();
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function AtualizarTriagemMODEL(TriagemVO $vo)
    {
        try {
            $this->conexao->beginTransaction();

            $idTriagem = (int) $vo->getId();

            $sql = $this->conexao->prepare(PRONTUARIO_SQL::ATUALIZAR_TRIAGEM());

            $i = 1;
            $sql->bindValue($i++, $vo->getDataTriagem());
            $sql->bindValue($i++, $vo->getPressaoArterialSistolicaTriagem());
            $sql->bindValue($i++, $vo->getPressaoArterialDiastolicaTriagem());
            $sql->bindValue($i++, $vo->getFrequenciaCardiacaTriagem());
            $sql->bindValue($i++, $vo->getTemperaturaCorporalTriagem());
            $sql->bindValue($i++, $vo->getSaturacaoOxigenioTriagem());
            $sql->bindValue($i++, $vo->getGlicemiaCapilarTriagem());
            $sql->bindValue($i++, $vo->getNivelConscienciaIdTriagem());
            $sql->bindValue($i++, $vo->getCondicaoFisicaIdTriagem());
            $sql->bindValue($i++, $vo->getCondicaoPsicologicaIdTriagem());
            $sql->bindValue($i++, $vo->getComportamentoIdTriagem());
            $sql->bindValue($i++, $vo->getEmocionalIdTriagem());
            $sql->bindValue($i++, $vo->getAlimentacaoIdTriagem());
            $sql->bindValue($i++, $vo->getSonoIdTriagem());
            $sql->bindValue($i++, $vo->getEstadoGeralIdTriagem());
            $sql->bindValue($i++, $vo->getObsGeralTriagem());
            $sql->bindValue($i++, $idTriagem);

            $sql->execute();

            $this->salvarOuAtualizarExtensaoTriagem($idTriagem, $vo);

            $this->conexao->commit();
            return 1;
        } catch (Exception $ex) {
            $this->conexao->rollBack();
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharTriagemMODEL(TriagemVO $vo)
    {
        try {
            return $this->buscarTriagem((int) $vo->getId());
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    // Tipo 0 = todos. Filtros de data ainda sem campo na VO (vão como NULL).
    public function ListarTriagensInternacaoMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::LISTAR_TRIAGENS_INTERNACAO());

        $i = 1;
        $sql->bindValue($i++, $vo->getInternacaoIdTriagem());
        $sql->bindValue($i++, $vo->getTipoTriagemIdTriagem());
        $sql->bindValue($i++, $vo->getTipoTriagemIdTriagem());
        $sql->bindValue($i++, null);
        $sql->bindValue($i++, null);
        $sql->bindValue($i++, null);
        $sql->bindValue($i++, null);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }


    public function BuscarTriagemEntradaInternacaoMODEL(TriagemVO $vo)
    {
        try {
            $sql = $this->conexao->prepare(PRONTUARIO_SQL::BUSCAR_TRIAGEM_ENTRADA_POR_INTERNACAO());
            $sql->bindValue(1, (int) $vo->getInternacaoIdTriagem(), PDO::PARAM_INT);
            $sql->execute();

            $triagem = $sql->fetch(PDO::FETCH_ASSOC);
            if (!$triagem) {
                return [];
            }

            $idTriagem = (int) $triagem['id_triagem'];

            $voSub = new TriagemVO();
            $voSub->setTriagemIdSubstancia($idTriagem);
            $substancias = $this->ListarTriagemSubstanciaMODEL($voSub);

            $voCond = new TriagemVO();
            $voCond->setTriagemIdCondicaoSaude($idTriagem);
            $condicoesSaude = $this->ListarTriagemCondicaoSaudeMODEL($voCond);

            $voRisco = new TriagemVO();
            $voRisco->setTriagemIdTriagemRisco($idTriagem);
            $riscos = $this->ListarTriagemRiscoMODEL($voRisco);

            $voMed = new TriagemVO();
            $voMed->setTriagemIdTriagemMedicamento($idTriagem);
            $medicamentos = $this->ListarTriagemMedicamentoMODEL($voMed);

            $voAlergia = new TriagemVO();
            $voAlergia->setTriagemIdAlergia($idTriagem);
            $alergias = $this->ListarTriagemAlergiaMODEL($voAlergia);

            return [
                'triagem' => $triagem,
                'status_triagem_entrada' => (int) ($triagem['status_triagem_entrada'] ?? 0),
                'substancias' => is_array($substancias) ? $substancias : [],
                'condicoes_saude' => is_array($condicoesSaude) ? $condicoesSaude : [],
                'alergias' => is_array($alergias) ? $alergias : [],
                'riscos' => is_array($riscos) ? $riscos : [],
                'medicamentos' => is_array($medicamentos) ? $medicamentos : [],
            ];
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    //----apoio ao cadastro triagem

    public function DetalharNivelConscienciaTriagemMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::DETALHAR_ITENS_TRIAGEM());

        $i = 1;
        $sql->bindValue($i++, GRUPO_NIVEL_CONSCIENCIA_TRIAGEM);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharCondicaoFisicaTriagemMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::DETALHAR_ITENS_TRIAGEM());

        $i = 1;
        $sql->bindValue($i++, GRUPO_CONDICAO_FISICA_TRIAGEM);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharCondicaoPsicologicaTriagemMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::DETALHAR_ITENS_TRIAGEM());

        $i = 1;
        $sql->bindValue($i++, GRUPO_CONDICAO_PSICOLOGICA_TRIAGEM);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharComportamentoTriagemMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::DETALHAR_ITENS_TRIAGEM());

        $i = 1;
        $sql->bindValue($i++, GRUPO_COMPORTAMENTO_TRIAGEM);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharEstadoEmocionalTriagemMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::DETALHAR_ITENS_TRIAGEM());

        $i = 1;
        $sql->bindValue($i++, GRUPO_ESTADO_EMOCIONAL_TRIAGEM);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharAlimentacaoTriagemMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::DETALHAR_ITENS_TRIAGEM());

        $i = 1;
        $sql->bindValue($i++, GRUPO_ALIMENTACAO_TRIAGEM);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharSonoTriagemMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::DETALHAR_ITENS_TRIAGEM());

        $i = 1;
        $sql->bindValue($i++, GRUPO_SONO_TRIAGEM);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharEstadoGeralTriagemMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::DETALHAR_ITENS_TRIAGEM());

        $i = 1;
        $sql->bindValue($i++, GRUPO_ESTADO_GERAL_TRIAGEM);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }



    //#endregion TRIAGEM

    //#region USO DE SUBSTÂNCIAS

    public function CadastrarTriagemSubstanciaMODEL(int $triagemId, array $listaSubstancias)
    {

        try {
            $this->conexao->beginTransaction();

            $sqlCheck = $this->conexao->prepare(PRONTUARIO_SQL::VERIFICAR_SUBSTANCIA_EXISTENTE_TRIAGEM());
            $sqlInsert = $this->conexao->prepare(PRONTUARIO_SQL::INSERIR_TRIAGEM_SUBSTANCIA());

            foreach ($listaSubstancias as $vo) {

                $substanciaId = (int) $vo->getSubstanciaIdSubstancia();

                $sqlCheck->execute([$triagemId, $substanciaId, $triagemId]);
                if ((int) $sqlCheck->fetchColumn() > 0) {
                    $this->conexao->rollBack();
                    return TRIAGEM_SUBSTANCIA_JA_EXISTE; // defina essa constante no seu padrão de retornos
                }

                $i = 1;
                $sqlInsert->bindValue($i++, $triagemId, PDO::PARAM_INT);
                $sqlInsert->bindValue($i++, $substanciaId, PDO::PARAM_INT);
                $sqlInsert->bindValue($i++, (int) $vo->getViaAdministracaoIdSubstancia(), PDO::PARAM_INT);
                $sqlInsert->bindValue($i++, (int) $vo->getFrequenciaIdSubstancia(), PDO::PARAM_INT);
                $sqlInsert->bindValue($i++, $vo->getUltimoUsoIdSubstancia() ?: null);
                $sqlInsert->bindValue($i++, $vo->getObsTriagemIdSubstancia());
                $sqlInsert->execute();
            }

            $this->conexao->commit();

            $this->avancarStatusTriagemEntrada($triagemId, ABA_STATUS_USO_SUBSTANCIA_CONCLUIDO);

            return 1;
        } catch (Exception $ex) {
            if ($this->conexao->inTransaction()) {
                $this->conexao->rollBack();
            }
            $voErro = $listaSubstancias[0] ?? new TriagemVO();
            $voErro->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($voErro);
            return -1;
        }
    }

    public function AtualizarTriagemSubstanciaMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::ATUALIZAR_TRIAGEM_SUBSTANCIA());

        $i = 1;
        $sql->bindValue($i++, $vo->getSubstanciaIdSubstancia());
        $sql->bindValue($i++, $vo->getViaAdministracaoIdSubstancia());
        $sql->bindValue($i++, $vo->getFrequenciaIdSubstancia());
        $sql->bindValue($i++, $vo->getUltimoUsoIdSubstancia() ?: null);
        $sql->bindValue($i++, $vo->getObsTriagemIdSubstancia());
        $sql->bindValue($i++, $vo->getIdUsoSubstancia());
        $sql->bindValue($i++, $vo->getTriagemIdSubstancia());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ExcluirTriagemSubstanciaMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::EXCLUIR_TRIAGEM_SUBSTANCIA());

        $i = 1;
        $sql->bindValue($i++, $vo->getIdUsoSubstancia());
        $sql->bindValue($i++, $vo->getTriagemIdSubstancia());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ListarTriagemSubstanciaMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::LISTAR_TRIAGEM_SUBSTANCIA());

        $i = 1;
        $sql->bindValue($i++, $vo->getTriagemIdSubstancia());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    //------Apoio ao cadastro uso substancia


    public function DetalharGrupoSubstanciaMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::DETALHAR_GRUPO_CARACTERISTICA_USO_SUBSTANCIA());

        $i = 1;
        $sql->bindValue($i++, DOMINIO_SUBSTANCIA_PSICOATIVA);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }


    public function DetalharViaAdmSubstanciaMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::DETALHAR_ITENS_SUBSTANCIA());

        $i = 1;
        $sql->bindValue($i++, GRUPO_VIA_ADM_SUBSTANCIA);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharFrequenciaUsoSubstanciaMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::DETALHAR_ITENS_SUBSTANCIA());

        $i = 1;
        $sql->bindValue($i++, GRUPO_FREQUENCIA_USO_SUBSTANCIA);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }


    //#endregion USO DE SUBSTÂNCIAS

    //#region CONDIÇÕES DE SAÚDE E ALERGIAS

    public function CadastrarTriagemCondicaoSaudeMODEL(int $triagemId, array $listaCondicoes, array $listaAlergias)
    {
        try {
            $this->conexao->beginTransaction();

            if (!empty($listaCondicoes)) {
                $sqlCond = $this->conexao->prepare(PRONTUARIO_SQL::INSERIR_TRIAGEM_CONDICAO_SAUDE());

                foreach ($listaCondicoes as $vo) {
                    $i = 1;
                    $sqlCond->bindValue($i++, $triagemId, PDO::PARAM_INT);
                    $sqlCond->bindValue($i++, $vo->getTipoCondicaoIdCondicaoSaude(), PDO::PARAM_INT);
                    $sqlCond->bindValue($i++, $vo->getEmTratmentoCondicaoSaude(), PDO::PARAM_INT);
                    $sqlCond->bindValue($i++, $vo->getAlertaCondicaoSaude(), PDO::PARAM_INT);
                    $sqlCond->bindValue($i++, $vo->getObsCondicaoSaude());
                    $sqlCond->execute();
                }
            }

            if (!empty($listaAlergias)) {
                $sqlAlergia = $this->conexao->prepare(PRONTUARIO_SQL::INSERIR_TRIAGEM_ALERGIA());

                foreach ($listaAlergias as $vo) {
                    $i = 1;
                    $sqlAlergia->bindValue($i++, $triagemId, PDO::PARAM_INT);
                    $sqlAlergia->bindValue($i++, $vo->getTipoAlergiaIdAlergia(), PDO::PARAM_INT);
                    $sqlAlergia->bindValue($i++, $vo->getAgenteAlergiaAlergia());
                    $sqlAlergia->bindValue($i++, $vo->getReacaoAlergiaAlergia());
                    $sqlAlergia->bindValue($i++, $vo->getGravidadeAlergiaIdAlergia(), PDO::PARAM_INT);
                    $sqlAlergia->execute();
                }
            }

            $this->avancarStatusTriagemEntrada($triagemId, ABA_STATUS_CONDICAO_SAUDE_CONCLUIDO);

            $this->conexao->commit();
            return 1;
        } catch (Exception $ex) {
            if ($this->conexao->inTransaction()) {
                $this->conexao->rollBack();
            }
            $voErro = $listaCondicoes[0] ?? $listaAlergias[0] ?? new TriagemVO();
            $voErro->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($voErro);
            return -1;
        }
    }

    public function AtualizarTriagemCondicaoSaudeMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::ATUALIZAR_TRIAGEM_CONDICAO_SAUDE());

        $i = 1;
        $sql->bindValue($i++, $vo->getTipoCondicaoIdCondicaoSaude(), PDO::PARAM_INT);
        $sql->bindValue($i++, $vo->getEmTratmentoCondicaoSaude(), PDO::PARAM_INT);
        $sql->bindValue($i++, $vo->getAlertaCondicaoSaude(), PDO::PARAM_INT);
        $sql->bindValue($i++, $vo->getObsCondicaoSaude());
        $sql->bindValue($i++, $vo->getIdCondicaoSaude(), PDO::PARAM_INT);
        $sql->bindValue($i++, $vo->getTriagemIdCondicaoSaude(), PDO::PARAM_INT);

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ExcluirTriagemCondicaoSaudeMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::EXCLUIR_TRIAGEM_CONDICAO_SAUDE());

        $i = 1;
        $sql->bindValue($i++, $vo->getIdCondicaoSaude(), PDO::PARAM_INT);
        $sql->bindValue($i++, $vo->getTriagemIdCondicaoSaude(), PDO::PARAM_INT);

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ListarTriagemCondicaoSaudeMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::LISTAR_TRIAGEM_CONDICAO_SAUDE());

        $i = 1;
        $sql->bindValue($i++, $vo->getTriagemIdCondicaoSaude(), PDO::PARAM_INT);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function AtualizarTriagemAlergiaMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::ATUALIZAR_TRIAGEM_ALERGIA());

        $i = 1;
        $sql->bindValue($i++, $vo->getTipoAlergiaIdAlergia(), PDO::PARAM_INT);
        $sql->bindValue($i++, $vo->getAgenteAlergiaAlergia());
        $sql->bindValue($i++, $vo->getReacaoAlergiaAlergia());
        $sql->bindValue($i++, $vo->getGravidadeAlergiaIdAlergia(), PDO::PARAM_INT);
        $sql->bindValue($i++, $vo->getIdTriagemAlergia(), PDO::PARAM_INT);
        $sql->bindValue($i++, $vo->getTriagemIdAlergia(), PDO::PARAM_INT);

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ExcluirTriagemAlergiaMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::EXCLUIR_TRIAGEM_ALERGIA());

        $i = 1;
        $sql->bindValue($i++, $vo->getIdTriagemAlergia(), PDO::PARAM_INT);
        $sql->bindValue($i++, $vo->getTriagemIdAlergia(), PDO::PARAM_INT);

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ListarTriagemAlergiaMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::LISTAR_TRIAGEM_ALERGIA());

        $i = 1;
        $sql->bindValue($i++, $vo->getTriagemIdAlergia(), PDO::PARAM_INT);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    //#endregion CONDIÇÕES DE SAÚDE E ALERGIAS

    //#region RISCOS

    public function CadastrarTriagemRiscoMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::INSERIR_TRIAGEM_RISCO());

        $i = 1;
        $sql->bindValue($i++, $vo->getTriagemIdTriagemRisco());
        $sql->bindValue($i++, $vo->getTipoRiscoIdTriagemRisco());
        $sql->bindValue($i++, $vo->getGravidadeIdTriagemRisco());
        $sql->bindValue($i++, $vo->getObsIdTriagemRisco());

        try {
            $sql->execute();

            $this->avancarStatusTriagemEntrada((int) $vo->getTriagemIdTriagemRisco(), ABA_STATUS_RISCO_CONCLUIDO);

            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function AtualizarTriagemRiscoMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::ATUALIZAR_TRIAGEM_RISCO());

        $i = 1;
        $sql->bindValue($i++, $vo->getTipoRiscoIdTriagemRisco());
        $sql->bindValue($i++, $vo->getGravidadeIdTriagemRisco());
        $sql->bindValue($i++, $vo->getObsIdTriagemRisco());
        $sql->bindValue($i++, $vo->getIdTriagemRisco());
        $sql->bindValue($i++, $vo->getTriagemIdTriagemRisco());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ExcluirTriagemRiscoMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::EXCLUIR_TRIAGEM_RISCO());

        $i = 1;
        $sql->bindValue($i++, $vo->getIdTriagemRisco());
        $sql->bindValue($i++, $vo->getTriagemIdTriagemRisco());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ListarTriagemRiscoMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::LISTAR_TRIAGEM_RISCO());

        $i = 1;
        $sql->bindValue($i++, $vo->getTriagemIdTriagemRisco());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    //#endregion RISCOS

    //#region MEDICAMENTOS

    public function CadastrarTriagemMedicamentoMODEL(TriagemVO $vo)
    {
        try {
            $this->conexao->beginTransaction();

            $triagem = $this->buscarTriagem($vo->getTriagemIdTriagemMedicamento());

            if (!$triagem) {
                $this->conexao->rollBack();
                return TRIAGEM_NAO_ENCONTRADA;
            }

            if ((int) $triagem['uso_medicamento_triagem'] === 0) {
                $this->conexao->rollBack();
                return TRIAGEM_SEM_USO_MEDICAMENTO;
            }

            $sql = $this->conexao->prepare(PRONTUARIO_SQL::INSERIR_TRIAGEM_MEDICAMENTO());

            $i = 1;
            $sql->bindValue($i++, $vo->getTriagemIdTriagemMedicamento());
            $sql->bindValue($i++, $vo->getMedicamentoIdTriagemMedicamento());
            $sql->bindValue($i++, $vo->getDosagemTriagemMedicamento());
            $sql->bindValue($i++, $vo->getFrequenciaIdTriagemMedicamento());
            $sql->bindValue($i++, $vo->getUsoContinuoTriagemMedicamento());
            $sql->bindValue($i++, $vo->getObservacaoTriagemMedicamento());

            $sql->execute();

            $this->conexao->commit();

            $this->avancarStatusTriagemEntrada((int) $vo->getTriagemIdTriagemMedicamento(), ABA_STATUS_MEDICAMENTO_E_TRIAGEM_ENTRADA_CONCLUIDO);

            return 1;
        } catch (Exception $ex) {
            $this->conexao->rollBack();
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function AtualizarTriagemMedicamentoMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::ATUALIZAR_TRIAGEM_MEDICAMENTO());

        $i = 1;
        $sql->bindValue($i++, $vo->getMedicamentoIdTriagemMedicamento());
        $sql->bindValue($i++, $vo->getDosagemTriagemMedicamento());
        $sql->bindValue($i++, $vo->getFrequenciaIdTriagemMedicamento());
        $sql->bindValue($i++, $vo->getUsoContinuoTriagemMedicamento());
        $sql->bindValue($i++, $vo->getObservacaoTriagemMedicamento());
        $sql->bindValue($i++, $vo->getIdTriagemMedicamento());
        $sql->bindValue($i++, $vo->getTriagemIdTriagemMedicamento());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ExcluirTriagemMedicamentoMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::EXCLUIR_TRIAGEM_MEDICAMENTO());

        $i = 1;
        $sql->bindValue($i++, $vo->getIdTriagemMedicamento());
        $sql->bindValue($i++, $vo->getTriagemIdTriagemMedicamento());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ListarTriagemMedicamentoMODEL(TriagemVO $vo)
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::LISTAR_TRIAGEM_MEDICAMENTO());

        $i = 1;
        $sql->bindValue($i++, $vo->getTriagemIdTriagemMedicamento());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    //#endregion MEDICAMENTOS

    //#region APOIO (usados dentro dos try/catch dos métodos acima)

    private function buscarTriagem(int $idTriagem): array
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::DETALHAR_TRIAGEM());

        $i = 1;
        $sql->bindValue($i++, $idTriagem);

        $sql->execute();

        return $sql->fetch(\PDO::FETCH_ASSOC) ?: [];
    }

    private function tipoTriagemUnicoPorInternacao(int $tipoTriagemId): bool
    {
        return $tipoTriagemId == ITEM_TRIAGEM_TIPO_ENTRADA || $tipoTriagemId == ITEM_TRIAGEM_TIPO_SAIDA;
    }

    private function contarTriagensTipoInternacao(int $internacaoId, int $tipoTriagemId): int
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::CONTAR_TRIAGEM_TIPO_INTERNACAO());

        $i = 1;
        $sql->bindValue($i++, $internacaoId);
        $sql->bindValue($i++, $tipoTriagemId);

        $sql->execute();

        $linha = $sql->fetch(\PDO::FETCH_ASSOC);

        return (int) $linha['total'];
    }

    private function contarMedicamentosTriagem(int $idTriagem): int
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::CONTAR_TRIAGEM_MEDICAMENTO());

        $i = 1;
        $sql->bindValue($i++, $idTriagem);

        $sql->execute();

        $linha = $sql->fetch(\PDO::FETCH_ASSOC);

        return (int) $linha['total'];
    }



    private function atualizarStatusTriagemEntrada(int $triagemId, int $status): void
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::ATUALIZAR_STATUS_TRIAGEM_ENTRADA());
        $sql->bindValue(1, $status, PDO::PARAM_INT);
        $sql->bindValue(2, $triagemId, PDO::PARAM_INT);
        $sql->execute();
    }

    private function avancarStatusTriagemEntrada(int $triagemId, int $statusAba): void
    {
        $sql = $this->conexao->prepare(PRONTUARIO_SQL::AVANCAR_STATUS_TRIAGEM_ENTRADA());
        $sql->bindValue(1, $statusAba, PDO::PARAM_INT);
        $sql->bindValue(2, $triagemId, PDO::PARAM_INT);
        $sql->execute();
    }

    public function ConcluirAbaTriagemEntradaMODEL(int $triagemId, int $statusAba)
    {
        try {
            $this->avancarStatusTriagemEntrada($triagemId, $statusAba);
            return 1;
        } catch (Exception $ex) {
            $vo = new TriagemVO();
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    //#endregion APOIO

}
