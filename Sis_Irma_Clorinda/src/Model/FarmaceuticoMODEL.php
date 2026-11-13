<?php

namespace Src\Model;

use Exception;
use PDO;
use DateTime;
use DateInterval;
use PDOStatement;
use Src\_Public\Util;
use Src\VO\MedicamentoVO;
use Src\VO\OutrosMovMedicamentoVO;
use Src\VO\MedicamentoComposicaoVO;
use Src\VO\ReceitaMedicaVO;
use Src\VO\ReceitaItemVO;
use Src\VO\AprazamentoVO;
use Src\VO\AprazamentoEstoqueMedicamentoVO;
use Src\VO\EstoqueMedicamentoVO;
use Src\Model\SQL\Conexao;
use Src\Model\SQL\FARMACEUTICO_SQL;

class FarmaceuticoMODEL extends Conexao
{

    private PDO $conexao;

    public function __construct()
    {
        //Retorna as funções PDO
        $this->conexao = parent::retornarConexao();
    }

    //#region CADASTRO_MEDICAMENTO

    public function CadastrarMedicamentoMODEL(MedicamentoVO $vo)
    {
        try {
            $this->conexao->beginTransaction();

            // 1. Grava o medicamento (dados fixos)
            $sql = $this->conexao->prepare(FARMACEUTICO_SQL::INSERIR_MEDICAMENTO());

            $i = 1;
            $sql->bindValue($i++, $vo->getCriadoPorUsuarioIdMedicamento());
            $sql->bindValue($i++, $vo->getNomeMedicamento());
            $sql->bindValue($i++, $vo->getValorReferenciaMedicamento());
            $sql->bindValue($i++, $vo->getTipoMedicamentoIdMedicamento());
            $sql->bindValue($i++, $vo->getMedicamentoControlado());
            $sql->bindValue($i++, $vo->getNivelControleMedicamentoIdMedicamento());
            $sql->bindValue($i++, $vo->getUndBaseEstoqueIdMedicamento());
            $sql->execute();

            $idMedicamento = $this->conexao->lastInsertId();

            // 2. Grava cada princípio ativo da composição
            $sqlComposicao = $this->conexao->prepare(FARMACEUTICO_SQL::INSERIR_MEDICAMENTO_COMPOSICAO());

            foreach ($vo->getComposicoes() as $composicaoVO) {
                $j = 1;
                $sqlComposicao->bindValue($j++, $idMedicamento);
                $sqlComposicao->bindValue($j++, $composicaoVO->getPrincipioAtivoIdMedicamentoComposicao());
                $sqlComposicao->bindValue($j++, $composicaoVO->getQtdMedicamentoComposicao());
                $sqlComposicao->bindValue($j++, $composicaoVO->getUndMedidaConcentracaoIdMedicamentoComposicao());
                $sqlComposicao->execute();
            }

            $this->conexao->commit();
            return 1;
        } catch (Exception $ex) {
            $this->conexao->rollBack();
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }


    public function ConsultarMedicamentoMODEL(MedicamentoVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::CARREGAR_MEDICAMENTO());

        $i = 1;

        $sql->bindValue($i++, $vo->getTipoMedicamentoIdMedicamento());
        $sql->bindValue($i++, $vo->getNivelControleMedicamentoIdMedicamento());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }


    public function AlterarMedicamentoMODEL(MedicamentoVO $vo)
    {
        try {
            $this->conexao->beginTransaction();

            // 1. Atualiza os dados fixos do medicamento
            $sql = $this->conexao->prepare(FARMACEUTICO_SQL::ALTERAR_MEDICAMENTO());

            $i = 1;
            $sql->bindValue($i++, $vo->getAtualizadoPorUsuarioIdMedicamento());
            $sql->bindValue($i++, $vo->getNomeMedicamento());
            $sql->bindValue($i++, $vo->getValorReferenciaMedicamento());
            $sql->bindValue($i++, $vo->getTipoMedicamentoIdMedicamento());
            $sql->bindValue($i++, $vo->getMedicamentoControlado());
            $sql->bindValue($i++, $vo->getNivelControleMedicamentoIdMedicamento());
            $sql->bindValue($i++, $vo->getUndBaseEstoqueIdMedicamento());
            $sql->bindValue($i++, $vo->getId());
            $sql->execute();

            // 2. Apaga a composição antiga
            $sqlExcluir = $this->conexao->prepare(FARMACEUTICO_SQL::EXCLUIR_MEDICAMENTO_COMPOSICAO_POR_MEDICAMENTO());
            $sqlExcluir->bindValue(1, $vo->getId());
            $sqlExcluir->execute();

            // 3. Regrava a composição atual
            $sqlComposicao = $this->conexao->prepare(FARMACEUTICO_SQL::INSERIR_MEDICAMENTO_COMPOSICAO());

            foreach ($vo->getComposicoes() as $composicaoVO) {

                $j = 1;
                $sqlComposicao->bindValue($j++, $vo->getId());
                $sqlComposicao->bindValue($j++, $composicaoVO->getPrincipioAtivoIdMedicamentoComposicao());
                $sqlComposicao->bindValue($j++, $composicaoVO->getQtdMedicamentoComposicao());
                $sqlComposicao->bindValue($j++, $composicaoVO->getUndMedidaConcentracaoIdMedicamentoComposicao());
                $sqlComposicao->execute();
            }

            $this->conexao->commit();
            return 1;
        } catch (Exception $ex) {
            $this->conexao->rollBack();
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }


    public function ExcluirMedicamentoMODEL(MedicamentoVO $vo)
    {
        try {
            $this->conexao->beginTransaction();

            // 1. Exclui as composições vinculadas ao medicamento
            $sqlComposicao = $this->conexao->prepare(FARMACEUTICO_SQL::EXCLUIR_MEDICAMENTO_COMPOSICAO_POR_MEDICAMENTO());

            $sqlComposicao->bindValue(1, $vo->getId());

            $sqlComposicao->execute();

            // 2. Exclui o medicamento
            $sql = $this->conexao->prepare(FARMACEUTICO_SQL::EXCLUIR_MEDICAMENTO());

            $sql->bindValue(1, $vo->getId());

            $sql->execute();

            $this->conexao->commit();

            return 1;
        } catch (Exception $ex) {

            $this->conexao->rollBack();
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);

            // Erro de chave estrangeira / restrição de integridade
            if (strpos($ex->getMessage(), '1451') !== false || strpos($ex->getMessage(), '23000') !== false) {
                return -8;
            }

            return -1;
        }
    }

    public function FitrarMedicamentoMODEL(MedicamentoVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::FILTRAR_MEDICAMENTO());


        $i = 1;

        $sql->bindValue($i++, "%" . $vo->getNomeMedicamento() . "%");

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    ///---------------- apoio ao cadastro_medicamento



    public function DetalharComposicaoMedicamentoMODEL(MedicamentoVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::DETALHAR_COMPOSICAO_MEDICAMENTO());

        $i = 1;
        $sql->bindValue($i++, GRUPO_LISTA_PRINCIPIO_ATIVO_MEDICAMENTO);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }



    public function DetalharUnidadeMedidaMedicamentoMODEL(MedicamentoVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::DETALHAR_UNIDADE_MEDIDA_CONCENTRACAO_MEDICAMENTO());

        $i = 1;
        $sql->bindValue($i++, $vo->getUndMedidaConcentracaoIdMedicamento());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }


    public function DetalharUnidadeBaseEstoqueIdMedicamentoMODEL(MedicamentoVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::DETALHAR_UNIDADE_BASE_ESTOQUE_MEDICAMENTO());

        $i = 1;
        $sql->bindValue($i++, $vo->getUndBaseEstoqueIdMedicamento());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }




    public function DetalharTipoMedicamentoMODEL(MedicamentoVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::DETALHAR_TIPO_MEDICAMENTO());

        $i = 1;

        $sql->bindValue($i++, $vo->getTipoMedicamentoIdMedicamento());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharNivelControleMedicamentoMODEL(MedicamentoVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::DETALHAR_NIVEL_CONTROLE_MEDICAMENTO());

        $i = 1;

        $sql->bindValue($i++, $vo->getNivelControleMedicamentoIdMedicamento());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function VerificarNomeMedicamentoMODEL(MedicamentoVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::VERIFICAR_NOME_MEDICAMENTO());


        $i = 1;

        $sql->bindValue($i++, $vo->getNomeMedicamento());

        try {
            $sql->execute();
            return $sql->fetch(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }


    //#endregion CADASTRO MEDICAMENTO


    //#region CADASTRO RECEITA MÉDICA

    public function CadastrarReceitaMedicaMODEL(ReceitaMedicaVO $vo)
    {

        // inserir informação
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::INSERIR_RECEITA_MEDICA());

        $i = 1;

        $sql->bindValue($i++, $vo->getCriadoPorUsuarioIdReceita());
        $sql->bindValue($i++, $vo->getTipoReceitaIdReceita());
        $sql->bindValue($i++, $vo->getPacienteIdReceita());
        $sql->bindValue($i++, $vo->getPessoaMedicoIdReceita());

        $sql->bindValue($i++, $vo->getDataEmissaoReceita());
        $sql->bindValue($i++, $vo->getDataVencimentoReceita());

        $sql->bindValue($i++, $vo->getNumNotificacaoReceita());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ConsultarReceitaMedicaMODEL(ReceitaMedicaVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::CARREGAR_RECEITA_MEDICA());

        $i = 1;

        $sql->bindValue($i++, $vo->getTipoReceitaIdReceita());
        //$sql->bindValue($i++, $vo->getPessoaMedicoIdReceita());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function AlterarReceitaMedicaMODEL(ReceitaMedicaVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::ALTERAR_RECEITA_MEDICA());

        $i = 1;

        $sql->bindValue($i++, $vo->getAtualizadoPorUsuarioIdReceita());
        $sql->bindValue($i++, $vo->getTipoReceitaIdReceita());
        $sql->bindValue($i++, $vo->getPacienteIdReceita());
        $sql->bindValue($i++, $vo->getPessoaMedicoIdReceita());
        $sql->bindValue($i++, $vo->getDataEmissaoReceita());
        $sql->bindValue($i++, $vo->getDataVencimentoReceita());
        $sql->bindValue($i++, $vo->getNumNotificacaoReceita());

        $sql->bindValue($i++, $vo->getIdReceita());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ExcluirReceitaMedicaMODEL(ReceitaMedicaVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::EXCLUIR_RECEITA_MEDICA());

        $i = 1;

        $sql->bindValue($i++, $vo->getIdReceita());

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

    public function FitrarReceitaMedicaMODEL(ReceitaMedicaVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::FILTRAR_RECEITA_MEDICA());

        $i = 1;

        $sql->bindValue($i++, GRUPO_RECEITA_MEDICA);
        //$sql->bindValue($i++, $vo->getPessoaMedicoIdReceita());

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

    ///---------------- APOIO

    public function DetalharPacienteReceitaMedicaMODEL(ReceitaMedicaVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::DETALHAR_PACIENTE_RECEITA_MEDICA());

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

    public function DetalharMedicoReceitaMedicaMODEL(ReceitaMedicaVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::DETALHAR_MEDICO_RECEITA_MEDICA());

        $i = 1;

        $sql->bindValue($i++, $vo->getPessoaMedicoIdReceita());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharTipoReceitaMedicaMODEL(ReceitaMedicaVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::DETALHAR_TIPO_RECEITA_MEDICA());

        $i = 1;

        $sql->bindValue($i++, $vo->getTipoReceitaIdReceita());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    //#endregion RECEITA MÉDICA


    //#region CADASTRO RECEITA MÉDICA ITEM + APRAZAMENTO

    private function InserirDoseAprazamentoMODEL(PDOStatement $sql, AprazamentoVO $vo, $receitaItemId, DateTime $dataHora, $doseAtaque = null)
    {
        $i = 1;
        $sql->bindValue($i++, $vo->getCriadoPorUsuarioIdAprazamento());
        $sql->bindValue($i++, $receitaItemId);
        $sql->bindValue($i++, $dataHora->format('Y-m-d H:i:s'));
        $sql->bindValue($i++, $vo->getTipoAprazamentoIdAprazamento());

        $sql->bindValue($i++, $doseAtaque);

        $sql->bindValue($i++, $vo->getDataAdministracaoRealAprazamento());

        //$sql->bindValue($i++, $vo->getJustificativaBaixaForaHorarioIdAprazamento());
        $sql->bindValue($i++, $vo->getDataRecusaRealAprazamento());
        $sql->bindValue($i++, $vo->getDoseRealAprazamento());
        $sql->bindValue($i++, $vo->getObsGeralAprazamento());

        $sql->execute();
    }


    private function GerarGradeAprazamentoMODEL(AprazamentoVO $vo, $receitaItemId, DateTime $horaAtual, $incluirAtaque = true)
    {
        $tipo = (int)$vo->getTipoAprazamentoIdAprazamento();

        // SOS, ACM e CONTÍNUO não geram doses previstas
        if (in_array($tipo, [TIPO_APRAZ_SOS, TIPO_APRAZ_ACM, TIPO_APRAZ_VOLUME_EM_PERIODO], true)) {
            return;
        }

        // Dose única: 1 administração, sem repetição
        $intervaloMinuto = ($tipo === TIPO_APRAZ_DOSE_UNICA) ? 0 : (int)$vo->getIntervaloMinutoReceitaItem();
        $dataFimCompleta = new DateTime($vo->getDataFimTratamentoReceitaItem() . ' 23:59:59');

        $limiteMaximoDoses = 3000;
        $totalGerado = 0;
        $primeiraDose = true;

        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::INSERIR_APRAZAMENTO());

        while ($horaAtual <= $dataFimCompleta) {

            if (++$totalGerado > $limiteMaximoDoses) {
                throw new Exception("Quantidade de doses excede o limite técnico.");
            }

            $doseAtaque = ($tipo === TIPO_APRAZ_ATAQUE_MANUTENCAO && $incluirAtaque && $primeiraDose)
                ? $vo->getDoseAtaqueAprazamento()
                : null;

            $this->InserirDoseAprazamentoMODEL($sql, $vo, $receitaItemId, $horaAtual, $doseAtaque);

            $primeiraDose = false;

            if ($intervaloMinuto <= 0) {
                break;
            }

            $horaAtual->modify("+{$intervaloMinuto} minutes");
        }
    }

    private function GerarGradeIrregularMODEL(AprazamentoVO $vo, $receitaItemId, array $datas)
    {
        if (!$datas) {
            throw new Exception("Nenhuma dose gerada para os horários informados.");
        }

        $limiteMaximoDoses = 3000;
        if (count($datas) > $limiteMaximoDoses) {
            throw new Exception("Quantidade de doses excede o limite técnico.");
        }

        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::INSERIR_APRAZAMENTO());

        foreach ($datas as $dataHora) {
            $this->InserirDoseAprazamentoMODEL($sql, $vo, $receitaItemId, $dataHora);
        }
    }

    public function CadastrarReceitaItemAprazamentoMODEL(AprazamentoVO $vo)
    {
        try {
            $this->conexao->beginTransaction();

            // 1. Insere o item da receita (1 linha)
            $sql = $this->conexao->prepare(FARMACEUTICO_SQL::INSERIR_RECEITA_MEDICA_ITEM());

            $i_item = 1;

            // 1 a 4
            $sql->bindValue($i_item++, $vo->getCriadoPorUsuarioIdReceitaItem());
            $sql->bindValue($i_item++, $vo->getReceitaIdReceitaItem());
            $sql->bindValue($i_item++, $vo->getMedicamentoIdReceitaItem());
            $sql->bindValue($i_item++, $vo->getTipoAprazamentoIdAprazamento());

            // 5
            $sql->bindValue($i_item++, $vo->getQtdReceitaItem());

            // 6 a 7
            $sql->bindValue($i_item++, $vo->getDataInicioTratamentoReceitaItem());
            $sql->bindValue($i_item++, $vo->getDataFimTratamentoReceitaItem());

            // 8 a 9
            $sql->bindValue($i_item++, $vo->getIntervaloMinutoReceitaItem());
            $sql->bindValue($i_item++, $vo->getIntervaloMinimoMinutoReceitaItem());

            // 10
            $sql->bindValue($i_item++, $vo->getPrimeiraHoraReceitaItem());

            // 11 (Status fixo)
            $sql->bindValue($i_item++, TRATAMENTO_ATIVO);

            // 12 a 13
            $sql->bindValue($i_item++, $vo->getQtdMaximaReceitaItem());
            $sql->bindValue($i_item++, $vo->getCriterioUsoReceitaItem());

            // 14
            $sql->bindValue($i_item++, $vo->getDuracaoMinutoReceitaItem());

            $sql->execute();

            $receitaItemId = $this->conexao->lastInsertId();

            // 2. Gera a grade de doses
            if ((int) $vo->getTipoAprazamentoIdAprazamento() === TIPO_APRAZ_HORARIO_IRREGULAR) {

                $datas = Util::CalcularDatasHorarioIrregular(
                    $vo->getDataInicioTratamentoReceitaItem(),
                    $vo->getDataFimTratamentoReceitaItem(),
                    $vo->getDataAdministracaoIrregularAprazamento()
                );
                $this->GerarGradeIrregularMODEL($vo, $receitaItemId, $datas);
            } else {
                $horaInicial = new DateTime($vo->getDataInicioTratamentoReceitaItem() . ' ' . $vo->getPrimeiraHoraReceitaItem());
                $this->GerarGradeAprazamentoMODEL($vo, $receitaItemId, $horaInicial);
            }

            $this->conexao->commit();
            return 1;
        } catch (Exception $ex) {
            $this->conexao->rollBack();
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }


    //CONSULTA receita_item
    public function ConsultarReceitaItemMODEL(ReceitaItemVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::CARREGAR_RECEITA_MEDICA_ITEM());
        $sql->execute();

        try {
            $sql->execute();
            $itens = $sql->fetchAll(PDO::FETCH_ASSOC);

            $tolerancia = $this->ToleranciaBaixaMinutosMODEL();

            foreach ($itens as &$item) {
                $item['tolerancia_baixa_minutos'] = $tolerancia;

                // NOVO: Converte a flag de administração para inteiro (0 ou 1)
                // Isso evita que o JS receba "0" (string) e ache que é verdadeiro
                $item['possui_administracao_receita_item'] = (int) $item['possui_administracao_receita_item'];
                $item['qtd_doses_previstas']  = (int) $item['qtd_doses_previstas'];
                $item['qtd_doses_abertas']    = (int) $item['qtd_doses_abertas'];
                $item['periodo_encerrado']    = (int) $item['periodo_encerrado'];
                $item['volume_administrado']  = (float) $item['volume_administrado'];
                $item['periodo_encerrado_folga'] = (int) $item['periodo_encerrado_folga'];
            }
            unset($item);

            return $itens;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }


    //CONSULTA aprazamento
    public function ConsultarAprazamentoMODEL(AprazamentoVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::CARREGAR_APRAZAMENTO());

        $i = 1;

        $sql->bindValue($i++, GRUPO_TIPO_APRAZAMENTO);
        $sql->bindValue($i++, GRUPO_TIPO_INTERVALO);
        //$sql->bindValue($i++, $vo->getTipoAprazamentoIdAprazamento());
        //$sql->bindValue($i++, $vo->getTipoIntervaloIdAprazamento());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }


    public function ListarGradeAprazamentoMODEL(AprazamentoVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::LISTAR_GRADE_APRAZAMENTO());

        $i = 1;

        $sql->bindValue($i++, $vo->getReceitaItemIdAprazamento());
        $sql->bindValue($i++, TIPO_APRAZ_SOS);
        $sql->bindValue($i++, TIPO_APRAZ_ACM);
        $sql->bindValue($i++, TIPO_APRAZ_VOLUME_EM_PERIODO);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    //---modal visualizar aprazamento
    public function DetalharDoseAprazamentoMODEL(AprazamentoVO $vo)
    {
        try {
            $sql = $this->conexao->prepare(FARMACEUTICO_SQL::DETALHAR_DOSE_APRAZAMENTO());
            $sql->bindValue(1, $vo->getIdAprazamento());
            $sql->execute();
            $dose = $sql->fetch(PDO::FETCH_ASSOC);

            if (!$dose) {
                return DOSE_INESISTENTE_OU_BAIXADA;
            }

            $sql = $this->conexao->prepare(FARMACEUTICO_SQL::DETALHAR_LOTES_DOSE_APRAZAMENTO());
            $sql->bindValue(1, $vo->getIdAprazamento());
            $sql->execute();
            $dose['lotes'] = $sql->fetchAll(PDO::FETCH_ASSOC);

            return $dose;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    // modal visualizar receita item
    public function DetalharReceitaItemMODEL(AprazamentoVO $vo)
    {
        try {
            $idItem = $vo->getIdReceitaItem();

            // 1. Item
            $sql = $this->conexao->prepare(FARMACEUTICO_SQL::DETALHAR_RECEITA_ITEM());
            $sql->bindValue(1, $idItem);
            $sql->execute();
            $item = $sql->fetch(PDO::FETCH_ASSOC);

            if (!$item) {
                return DOSE_INESISTENTE_OU_BAIXADA; // item inexistente (mesmo código usado no alterar)
            }

            $tipo = (int) $item['tipo_aprazamento_id_receita_item'];

            // 2. Andamento
            $sql = $this->conexao->prepare(FARMACEUTICO_SQL::ANDAMENTO_RECEITA_ITEM());
            $sql->bindValue(1, $idItem);
            $sql->bindValue(2, TIPO_APRAZ_SOS);
            $sql->bindValue(3, TIPO_APRAZ_ACM);
            $sql->bindValue(4, TIPO_APRAZ_VOLUME_EM_PERIODO);
            $sql->execute();
            $and = $sql->fetch(PDO::FETCH_ASSOC);

            foreach (['total_doses', 'administradas', 'recusadas', 'atrasadas', 'pendentes', 'estornadas'] as $c) {
                $and[$c] = (int) $and[$c];
            }

            //calculo do restante
            $and['volume_administrado'] = (float) $and['volume_administrado'];
            $and['qtd_a_administrar']   = (float) $and['qtd_a_administrar'];

            // cada família de tipos tem uma leitura de quantidade diferente
            if ($tipo === TIPO_APRAZ_VOLUME_EM_PERIODO) {
                $and['modo_quantidade'] = 'META';
                $and['volume_restante'] = max(0, (float) $item['qtd_receita_item'] - $and['volume_administrado']);
                $and['qtd_a_administrar'] = null;
            } elseif (in_array($tipo, [TIPO_APRAZ_SOS, TIPO_APRAZ_ACM], true)) {
                $and['modo_quantidade'] = 'LIVRE';
                $and['volume_restante'] = null;
                $and['qtd_a_administrar'] = null;
            } else {
                $and['modo_quantidade'] = 'GRADE';
                $and['volume_restante'] = null;
            }
            $item['andamento'] = $and;


            // 3. Horários do dia (só no irregular)
            $item['horarios_irregulares'] = [];
            if ($tipo === TIPO_APRAZ_HORARIO_IRREGULAR) {
                $sql = $this->conexao->prepare(FARMACEUTICO_SQL::HORARIOS_IRREGULARES_RECEITA_ITEM());
                $sql->bindValue(1, $idItem);
                $sql->execute();
                $item['horarios_irregulares'] = $sql->fetchAll(PDO::FETCH_COLUMN);
            }

            // 4. Suspensão: o texto livre (outro motivo) vale quando preenchido
            $item['suspenso'] = !empty($item['data_suspensao_receita_item']);
            $item['motivo_suspensao_exibicao'] = trim((string) $item['texto_motivo_suspensao']) !== ''
                ? $item['texto_motivo_suspensao']
                : $item['motivo_suspensao'];

            return $item;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }


    //ALTERAR CADASTRO RECEITA MÉDICA ITEM + APRAZAMENTo
    public function AlterarReceitaItemAprazamentoMODEL(AprazamentoVO $vo)
    {
        try {
            $this->conexao->beginTransaction();

            $idItem = $vo->getIdReceitaItem();

            // 1. Trava o item e lê o que vale do banco
            $sql = $this->conexao->prepare(FARMACEUTICO_SQL::BUSCAR_RECEITA_ITEM_PARA_EDICAO());
            $sql->bindValue(1, $idItem);
            $sql->execute();
            $atual = $sql->fetch(PDO::FETCH_ASSOC);

            if (!$atual) {
                $this->conexao->rollBack();
                return DOSE_INESISTENTE_OU_BAIXADA; // item inexistente
            }
            if ($atual['data_suspensao_receita_item']) {
                $this->conexao->rollBack();
                return SUSPENSO; // item suspenso
            }

            // 2. Com administração ou recusa (estornadas não contam), não altera
            $sql = $this->conexao->prepare(FARMACEUTICO_SQL::VERIFICAR_ADMINISTRACAO_RECEITA_ITEM());
            $sql->bindValue(1, $idItem);
            $sql->execute();
            if ((int) $sql->fetchColumn() > 0) {
                $this->conexao->rollBack();
                return PLANO_COM_DOSE_ADM; // mesmo código do excluir
            }

            // 3. Tipo nunca muda: vale o do banco
            $tipo = (int) $atual['tipo_aprazamento_id_receita_item'];
            $vo->setTipoAprazamentoIdAprazamento($tipo);

            // 4. Atualiza o item
            $sql = $this->conexao->prepare(FARMACEUTICO_SQL::ATUALIZAR_RECEITA_MEDICA_ITEM_COMPLETO());
            $i = 1;
            $sql->bindValue($i++, $vo->getAtualizadoPorUsuarioIdReceitaItem());
            $sql->bindValue($i++, $vo->getQtdReceitaItem());
            $sql->bindValue($i++, $vo->getDataInicioTratamentoReceitaItem());
            $sql->bindValue($i++, $vo->getDataFimTratamentoReceitaItem());
            $sql->bindValue($i++, $vo->getIntervaloMinutoReceitaItem());
            $sql->bindValue($i++, $vo->getIntervaloMinimoMinutoReceitaItem());
            $sql->bindValue($i++, $vo->getPrimeiraHoraReceitaItem());
            $sql->bindValue($i++, $vo->getQtdMaximaReceitaItem());
            $sql->bindValue($i++, $vo->getCriterioUsoReceitaItem());
            $sql->bindValue($i++, $vo->getDuracaoMinutoReceitaItem());
            $sql->bindValue($i++, $idItem);
            $sql->execute();

            // 5. Apaga as doses (pendentes e estornadas) e gera de novo
            $sql = $this->conexao->prepare(FARMACEUTICO_SQL::EXCLUIR_TODOS_APRAZAMENTOS_RECEITA_ITEM());
            $sql->bindValue(1, $idItem);
            $sql->execute();

            if ($tipo === TIPO_APRAZ_HORARIO_IRREGULAR) {
                $datas = Util::CalcularDatasHorarioIrregular(
                    $vo->getDataInicioTratamentoReceitaItem(),
                    $vo->getDataFimTratamentoReceitaItem(),
                    $vo->getDataAdministracaoIrregularAprazamento()
                );
                $this->GerarGradeIrregularMODEL($vo, $idItem, $datas);
            } else {
                $horaInicial = new DateTime($vo->getDataInicioTratamentoReceitaItem() . ' ' . $vo->getPrimeiraHoraReceitaItem());
                $this->GerarGradeAprazamentoMODEL($vo, $idItem, $horaInicial);
            }

            $this->conexao->commit();
            return 1;
        } catch (Exception $ex) {

            if ($this->conexao->inTransaction()) {
                $this->conexao->rollBack();
            }
            // ADICIONE ISSO TEMPORARIAMENTE:
            die("ERRO REAL: " . $ex->getMessage());
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    /*
    //Este casso compreende 
    public function AlterarReceitaItemAprazamentoMODEL(AprazamentoVO $vo)
    {
        try {
            $this->conexao->beginTransaction();

            $receitaItemId = $vo->getIdReceitaItem(); // ID do item original

            // 0. BUSCA os dados atuais no banco para comparar
            $sql_busca = $this->conexao->prepare(FARMACEUTICO_SQL::BUSCAR_RECEITA_ITEM_POR_ID());
            $sql_busca->bindValue(1, $receitaItemId);
            $sql_busca->execute();
            $itemAtual = $sql_busca->fetch(PDO::FETCH_ASSOC);

            // 0.1 Verifica se algum dos 3 campos (gatilhos do planejamento) de temporização/agenda foi alterado
            // 0.1 Normalização para comparação exata (evita falsos positivos de formatação)
            $dbDataInicio  = date('Y-m-d', strtotime($itemAtual['data_inicio_tratamento_receita_item']));
            $reqDataInicio = date('Y-m-d', strtotime($vo->getDataInicioTratamentoReceitaItem()));

            $dbDataFim     = date('Y-m-d', strtotime($itemAtual['data_fim_tratamento_receita_item']));
            $reqDataFim    = date('Y-m-d', strtotime($vo->getDataFimTratamentoReceitaItem()));

            $dbHora        = date('H:i:s', strtotime($itemAtual['primeira_hora_receita_item']));
            $reqHora       = date('H:i:s', strtotime($vo->getPrimeiraHoraReceitaItem()));

            $dbIntervalo   = (int)$itemAtual['intervalo_minutos_receita_item'];
            $reqIntervalo  = (int)$vo->getIntervaloMinimoMinutoReceitaItem();

            // Verifica se a agenda REALMENTE foi alterada
            $modificouAgenda = (
                $dbDataInicio != $reqDataInicio ||
                $dbDataFim    != $reqDataFim ||
                $dbIntervalo  != $reqIntervalo ||
                $dbHora       != $reqHora ||
                (int)$itemAtual['tipo_aprazamento_id_receita_item'] !== (int)$vo->getTipoAprazamentoIdAprazamento()
            );

            // 1. ATUALIZA o item da receita (Pai)
            $sql_update_item = $this->conexao->prepare(FARMACEUTICO_SQL::ALTERAR_RECEITA_MEDICA_ITEM());

            $i_item = 1;
            $sql_update_item->bindValue($i_item++, $vo->getAtualizadoPorUsuarioIdReceitaItem());

            $sql_update_item->bindValue($i_item++, $vo->getReceitaIdReceitaItem());
            $sql_update_item->bindValue($i_item++, $vo->getMedicamentoIdReceitaItem());
            $sql_update_item->bindValue($i_item++, $vo->getTipoAprazamentoIdAprazamento());

            $sql_update_item->bindValue($i_item++, $vo->getQtdReceitaItem());

            $sql_update_item->bindValue($i_item++, $vo->getDataInicioTratamentoReceitaItem());
            $sql_update_item->bindValue($i_item++, $vo->getDataFimTratamentoReceitaItem());

            $sql_update_item->bindValue($i_item++, $vo->getIntervaloMinutoReceitaItem());
            $sql_update_item->bindValue($i_item++, $vo->getIntervaloMinimoMinutoReceitaItem());

            $sql_update_item->bindValue($i_item++, $vo->getPrimeiraHoraReceitaItem());
            $sql_update_item->bindValue($i_item++, $vo->getDataSuspensaoReceitaitem());
            $sql_update_item->bindValue($i_item++, $vo->getMotivoSuspensaoReceitaitem());
            $sql_update_item->bindValue($i_item++, $vo->getStatusReceitaitem());

            $sql_update_item->bindValue($i_item++, $vo->getQtdMaximaReceitaItem());
            $sql_update_item->bindValue($i_item++, $vo->getCriterioUsoReceitaItem());

            $sql_update_item->bindValue($i_item++, $vo->getDuracaoMinutoReceitaItem());

            $sql_update_item->bindValue($i_item++, $receitaItemId); // O 'WHERE id = ?' da query

            $sql_update_item->execute();

            // SOMENTE se a data de início, data de fim ou o intervalo mudaram, refaz a grade de aprazamentos
            if ($modificouAgenda) {

                // 2. DELETA os aprazamentos PENDENTES (Filhos não administrados)
                $sql_delete = $this->conexao->prepare(FARMACEUTICO_SQL::EXCLUIR_APRAZAMENTO());
                $sql_delete->bindValue(1, $receitaItemId);
                $sql_delete->execute();

                // No AlterarReceitaItemAprazamentoMODEL, logo depois do DELETE das pendentes:
                $sql_conta = $this->conexao->prepare(FARMACEUTICO_SQL::CONTAR_APRAZAMENTOS_DO_ITEM());
                $sql_conta->bindValue(1, $receitaItemId);
                $sql_conta->execute();
                $incluirAtaque = ((int)$sql_conta->fetchColumn() === 0);

                // 3. PREPARA o recalculo para INSERIR os novos aprazamentos
                $intervaloMinuto = $vo->getIntervaloMinimoMinutoReceitaItem();
                $dataInicioStr   = $vo->getDataInicioTratamentoReceitaItem();
                $dataFimStr      = $vo->getDataFimTratamentoReceitaItem();

                $primeiraHora    = $vo->getPrimeiraHoraReceitaItem();

                $horaAtual = new DateTime($dataInicioStr . ' ' . $primeiraHora);
                $dataFimCompleta = new DateTime($dataFimStr . ' 23:59:59');

                $agora           = new DateTime(); // Captura exatamente a DATA/HORA ATUAL (Data 1)

                // =========================================================================
                // AJUSTE DE REPLANEJAMENTO TEMPORAL ($x-1 -> $1)
                // Se o planejamento iniciou no passado e possui intervalo, avança a
                // $horaAtual até o primeiro horário igual ou superior ao momento atual ($1).
                // =========================================================================
                if ($horaAtual < $agora && $intervaloMinuto > 0) {
                    while ($horaAtual < $agora) {
                        $horaAtual->modify("+{$intervaloMinuto} minutes");
                    }
                }
                // =========================================================================

                $this->GerarGradeAprazamentoMODEL($vo, $receitaItemId, $horaAtual, $incluirAtaque);

                $this->conexao->commit();
                return 1;
            }
        } catch (Exception $ex) {
            if ($this->conexao->inTransaction()) {
                $this->conexao->rollBack();
            }
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }
*/

    //RECUSA/NÃO ADM MEDICAMENTO
    public function NaoAdministrarAprazamentoMODEL(AprazamentoVO $vo)
    {
        try {
            $sql = $this->conexao->prepare(FARMACEUTICO_SQL::REGISTRAR_NAO_ADMINISTRACAO_APRAZAMENTO());
            $sql->bindValue(1, $vo->getDataRecusaRealAprazamento());
            $sql->bindValue(2, $vo->getMotivoNaoAdministracaoIdAprazamento());
            $sql->bindValue(3, $vo->getObsGeralAprazamento());
            $sql->bindValue(4, $vo->getAdministracaoUsuarioIdAprazamento());
            $sql->bindValue(5, $vo->getAtualizadoPorUsuarioIdAprazamento());
            $sql->bindValue(6, $vo->getIdAprazamento());
            $sql->execute();

            return $sql->rowCount() === 0 ? DOSE_INESISTENTE_OU_BAIXADA : 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }


    //ADMINISTRAR (BAIXA) aprazamento
    public function AdministrarAprazamentoMODEL(AprazamentoEstoqueMedicamentoVO $vo)
    {
        try {
            $this->conexao->beginTransaction();

            $justificativaId = $vo->getJustificativaBaixaForaHorarioIdAprazamento();

            // 1. Identifica a dose (baixa da grade) ou o item (registro livre)
            $idAprazamento = $vo->getIdAprazamento();

            if ($idAprazamento) {
                $sql_busca = $this->conexao->prepare(FARMACEUTICO_SQL::BUSCAR_APRAZAMENTO_POR_ID());
                $sql_busca->bindValue(1, $idAprazamento);
                $sql_busca->execute();
                $aprazamentoAtual = $sql_busca->fetch(PDO::FETCH_ASSOC);

                if (!$aprazamentoAtual) {
                    $this->conexao->rollBack();
                    return -3;
                }

                $receitaItemId    = $aprazamentoAtual['receita_item_id_aprazamento'];
                $dataCalcOriginal = $aprazamentoAtual['data_administracao_calc_aprazamento'];
                $medicamentoId    = $aprazamentoAtual['medicamento_id_receita_item'];
                $tipo             = (int)$aprazamentoAtual['tipo_aprazamento_id_receita_item'];

                // Regra de sequência: não pular doses pendentes anteriores
                $sql_ant = $this->conexao->prepare(FARMACEUTICO_SQL::EXISTE_DOSE_ANTERIOR_PENDENTE());
                $sql_ant->bindValue(1, $receitaItemId);
                $sql_ant->bindValue(2, $dataCalcOriginal);
                $sql_ant->execute();

                if ((int)$sql_ant->fetch(PDO::FETCH_ASSOC)['qtd'] > 0) {
                    $this->conexao->rollBack();
                    return DOSE_ANTERIOR_PENDENTE;  // const nova, valor único
                }
            } else {

                $sql_item = $this->conexao->prepare(FARMACEUTICO_SQL::BUSCAR_RECEITA_ITEM_POR_ID());

                $sql_item->bindValue(1, $vo->getIdReceitaItem());

                $sql_item->execute();

                $item = $sql_item->fetch(PDO::FETCH_ASSOC);

                $tiposLivres = [TIPO_APRAZ_SOS, TIPO_APRAZ_ACM, TIPO_APRAZ_VOLUME_EM_PERIODO];
                if (!$item || !in_array((int)$item['tipo_aprazamento_id_receita_item'], $tiposLivres, true)) {
                    $this->conexao->rollBack();
                    return -3;
                }

                $receitaItemId    = $item['id_receita_item'];
                $dataCalcOriginal = null;
                $medicamentoId    = $item['medicamento_id_receita_item'];
                $tipo             = (int)$item['tipo_aprazamento_id_receita_item'];
            }


            // Regras de SOS e ACM (registro livre)
            if (!$idAprazamento && in_array($tipo, [TIPO_APRAZ_SOS, TIPO_APRAZ_ACM], true)) {

                $this->TravarReceitaItemMODEL($receitaItemId);

                $agora = new DateTime($vo->getDataAdministracaoRealAprazamento());

                // dentro do período do item (o dia final vale até 23:59)
                $inicio       = new DateTime($item['data_inicio_tratamento_receita_item']);
                $fimExclusivo = (new DateTime($item['data_fim_tratamento_receita_item']))->modify('+1 day');

                if ($agora < $inicio || $agora >= $fimExclusivo) {
                    $this->conexao->rollBack();
                    return ITEM_FORA_DO_PERIODO;
                }

                if ($tipo === TIPO_APRAZ_SOS) {
                    $sql_resumo = $this->conexao->prepare(FARMACEUTICO_SQL::RESUMO_ADMINISTRACOES_RECEITA_ITEM());
                    $sql_resumo->bindValue(1, $vo->getDataAdministracaoRealAprazamento());
                    $sql_resumo->bindValue(2, $receitaItemId);
                    $sql_resumo->execute();
                    $resumo = $sql_resumo->fetch(PDO::FETCH_ASSOC);

                    // intervalo mínimo desde a última dose
                    $minimo = (int)$item['intervalo_minimo_minuto_receita_item'];
                    if ($resumo['ultima_administracao'] && $minimo > 0) {
                        $ultima  = new DateTime($resumo['ultima_administracao']);
                        $minutos = ($agora->getTimestamp() - $ultima->getTimestamp()) / 60;

                        if ($minutos < $minimo) {
                            $this->conexao->rollBack();
                            return SOS_INTERVALO_MINIMO;
                        }
                    }

                    // máximo de doses em 24 h corridas
                    $maxDia = (int)$item['qtd_maxima_dia_receita_item'];
                    if ($maxDia > 0 && (int)$resumo['qtd_24h'] >= $maxDia) {
                        $this->conexao->rollBack();
                        return SOS_LIMITE_24H;
                    }
                }
            }



            // Limite do receituário (volume em período)
            if ($tipo === TIPO_APRAZ_VOLUME_EM_PERIODO) {
                $dose = round((float)$vo->getDoseRealAprazamento(), 3);

                if ($dose <= 0 || $dose > round($this->VolumeRestanteMODEL($receitaItemId), 3)) {
                    $this->conexao->rollBack();
                    return VOLUME_EXCEDE_PRESCRICAO;
                }

                // NOVA REGRA: Verifica se ultrapassou o período previsto
                if (!empty($item['data_inicio_tratamento_receita_item']) && !empty($item['primeira_hora_receita_item'])) {

                    // Correção: Pega apenas os 10 primeiros caracteres (YYYY-MM-DD) da data
                    $dataApenas = substr($item['data_inicio_tratamento_receita_item'], 0, 10);
                    $horaApenas = substr($item['primeira_hora_receita_item'], 0, 8); // Pega o HH:MM:SS

                    $strInicio = $dataApenas . ' ' . $horaApenas;
                    $inicioTratamento = new DateTime($strInicio);

                    // Soma a duração (em minutos)
                    $duracaoMinutos = (int)$item['duracao_minuto_receita_item'];
                    $fimPeriodo = clone $inicioTratamento;

                    if ($duracaoMinutos > 0) {
                        $intervalo = new DateInterval('PT' . $duracaoMinutos . 'M');
                        $fimPeriodo->add($intervalo);
                    }

                    $dataAdministracao = new DateTime($vo->getDataAdministracaoRealAprazamento());

                    // Se o aprazamento ultrapassou o fim do período estipulado
                    if ($dataAdministracao > $fimPeriodo) {
                        // Verifica se enviou justificativa
                        $obs = trim((string)$vo->getObsGeralAprazamento());
                        if (empty($justificativaId) || ($justificativaId == JUSTIFICATIVA_OUTRO && $obs === '')) {
                            $this->conexao->rollBack();
                            return JUSTIFICATIVA_BAIXA_OBRIGATORIA;
                        }
                    }
                }
            }


            // Regra do intervalo ±60min: fora dele, justificativa é obrigatória
            // Tolerância de horário: fora dela, a justificativa é obrigatória


            if ($idAprazamento && $dataCalcOriginal) {   // só baixa de grade tem horário calculado
                $tolerancia = $this->ToleranciaBaixaMinutosMODEL();

                $dtCalc = new DateTime($dataCalcOriginal);
                $dtReal = new DateTime($vo->getDataAdministracaoRealAprazamento());
                $desvioMinutos = abs(($dtReal->getTimestamp() - $dtCalc->getTimestamp()) / 60);

                if ($desvioMinutos > $tolerancia) {
                    $obs = trim((string)$vo->getObsGeralAprazamento());

                    if (
                        empty($justificativaId)
                        || ($justificativaId == JUSTIFICATIVA_OUTRO && $obs === '')
                    ) {
                        $this->conexao->rollBack();
                        return JUSTIFICATIVA_BAIXA_OBRIGATORIA;
                    }
                } else {
                    $justificativaId = null;   // dentro da tolerância não grava justificativa
                }
            }


            // 2. Registra a administração
            if ($idAprazamento) {
                // baixa da dose pendente (como estava)
                $sql_update = $this->conexao->prepare(FARMACEUTICO_SQL::REGISTRAR_ADMINISTRACAO_APRAZAMENTO());

                $sql_update->bindValue(1, $vo->getDataAdministracaoRealAprazamento());
                $sql_update->bindValue(2, $vo->getDoseRealAprazamento());
                $sql_update->bindValue(3, $vo->getObsGeralAprazamento());
                $sql_update->bindValue(4, $vo->getAdministracaoUsuarioIdAprazamento());
                $sql_update->bindValue(5, $vo->getAtualizadoPorUsuarioIdAprazamento());
                $sql_update->bindValue(6, $vo->getJustificativaBaixaForaHorarioIdAprazamento());
                $sql_update->bindValue(7, $idAprazamento); // O WHERE

                $sql_update->execute();

                if ($sql_update->rowCount() === 0) {
                    $this->conexao->rollBack();
                    return -3; // já baixada/recusada
                }
            } else {
                // registro livre: cria a linha já administrada
                $sql_ins = $this->conexao->prepare(FARMACEUTICO_SQL::INSERIR_ADMINISTRACAO_LIVRE_APRAZAMENTO());

                $i_ins = 1;

                $sql_ins->bindValue($i_ins++, $vo->getCriadoPorUsuarioIdAprazamento());
                $sql_ins->bindValue($i_ins++, $receitaItemId);
                $sql_ins->bindValue($i_ins++, $vo->getAdministracaoUsuarioIdAprazamento());
                $sql_ins->bindValue($i_ins++, $tipo);
                $sql_ins->bindValue($i_ins++, $vo->getDataAdministracaoRealAprazamento());
                $sql_ins->bindValue($i_ins++, $vo->getDoseRealAprazamento());
                $sql_ins->bindValue($i_ins++, $vo->getObsGeralAprazamento());
                $sql_ins->execute();

                $idAprazamento = $this->conexao->lastInsertId();
            }

            // 3. Consome o estoque (FEFO), podendo atravessar mais de um lote
            $qtdRestante = round((float)$vo->getQtdConsumidaAprazamentoEstoqueMedicamento(), 3);

            $sql_lotes = $this->conexao->prepare(FARMACEUTICO_SQL::LISTAR_LOTES_FEFO_PARA_CONSUMO());
            $sql_lotes->bindValue(1, $medicamentoId);
            $sql_lotes->execute();
            $lotes = $sql_lotes->fetchAll(PDO::FETCH_ASSOC);

            $sql_baixa   = $this->conexao->prepare(FARMACEUTICO_SQL::BAIXAR_SALDO_LOTE());
            $sql_consumo = $this->conexao->prepare(FARMACEUTICO_SQL::INSERIR_CONSUMO_APRAZAMENTO());

            foreach ($lotes as $lote) {
                if ($qtdRestante <= 0) {
                    break;
                }

                $saldoLote = (float)$lote['qtd_atual_estoque_medicamento'];
                $consumir  = min($saldoLote, $qtdRestante);

                $sql_baixa->bindValue(1, $consumir);
                $sql_baixa->bindValue(2, $lote['id_estoque_medicamento']);
                $sql_baixa->execute();

                $sql_consumo->bindValue(1, $idAprazamento);
                $sql_consumo->bindValue(2, $lote['id_estoque_medicamento']);
                $sql_consumo->bindValue(3, $consumir);
                $sql_consumo->execute();


                $qtdRestante = round($qtdRestante - $consumir, 3);
            }

            if ($qtdRestante > 0) {
                $this->conexao->rollBack(); // desfaz inclusive a baixa do passo 2
                return -2;
            }

            // 4. A cascata — somente tipos com intervalo
            $tiposComIntervalo = [TIPO_APRAZ_HORARIO_FIXO, TIPO_APRAZ_ATAQUE_MANUTENCAO];

            if (
                $vo->getCascatearProximasDoses() == true &&
                $dataCalcOriginal &&
                in_array($tipo, $tiposComIntervalo, true)
            ) {

                $dtCalc = new DateTime($dataCalcOriginal);
                $dtReal = new DateTime($vo->getDataAdministracaoRealAprazamento());

                $diferencaMinutos = round(($dtReal->getTimestamp() - $dtCalc->getTimestamp()) / 60);

                if ($diferencaMinutos != 0) {
                    $sql_cascata = $this->conexao->prepare(FARMACEUTICO_SQL::CASCATEAR_APRAZAMENTOS_PENDENTES());
                    $sql_cascata->bindValue(1, (int)$diferencaMinutos);
                    $sql_cascata->bindValue(2, $receitaItemId);
                    $sql_cascata->bindValue(3, $dataCalcOriginal);
                    $sql_cascata->execute();
                }
            }

            $this->conexao->commit();
            return 1;
        } catch (Exception $ex) {
            if ($this->conexao->inTransaction()) {
                $this->conexao->rollBack();
            }
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }


    //Processo EXCLUIR
    public function ExcluirReceitaItemMODEL(ReceitaItemVO $vo)
    {
        try {
            $this->conexao->beginTransaction();

            // 1. Verifica se tem administração (baixa/recusa)
            $sql_adm = $this->conexao->prepare(FARMACEUTICO_SQL::VERIFICAR_ADMINISTRACAO_RECEITA_ITEM());
            $sql_adm->bindValue(1, $vo->getIdReceitaItem());
            $sql_adm->execute();

            if ((int)$sql_adm->fetch(PDO::FETCH_ASSOC)['qtd'] > 0) {
                $this->conexao->rollBack();
                return -4; // Retorno de erro: ITEM_POSSUI_ADMINISTRACAO
            }

            // 2. Verifica se o item existe
            $sql_item = $this->conexao->prepare(FARMACEUTICO_SQL::CONTAR_APRAZAMENTOS_RECEITA_ITEM());
            $sql_item->bindValue(1, $vo->getIdReceitaItem());
            $sql_item->execute();
            // (Se não existir nem aprazamento nem receita, a exclusão abaixo retorna rowCount 0)

            // 3. Se passou pela verificação, apaga os aprazamentos pendentes primeiro
            $sql_del_apraz = $this->conexao->prepare(FARMACEUTICO_SQL::EXCLUIR_TODOS_APRAZAMENTOS_RECEITA_ITEM());
            $sql_del_apraz->bindValue(1, $vo->getIdReceitaItem());
            $sql_del_apraz->execute();

            // 4. Agora sim, apaga o item da receita
            $sql_del_item = $this->conexao->prepare(FARMACEUTICO_SQL::EXCLUIR_RECEITA_MEDICA_ITEM());
            $sql_del_item->bindValue(1, $vo->getIdReceitaItem());
            $sql_del_item->execute();

            if ($sql_del_item->rowCount() === 0) {
                $this->conexao->rollBack();
                return -3; // ITEM_INEXISTENTE
            }

            $this->conexao->commit();
            return 1;
        } catch (Exception $ex) {
            if ($this->conexao->inTransaction()) {
                $this->conexao->rollBack();
            }
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }


    private function VolumeRestanteMODEL($receitaItemId): float
    {
        $this->TravarReceitaItemMODEL($receitaItemId);

        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::VOLUME_RESTANTE_RECEITA_ITEM());
        $sql->bindValue(1, $receitaItemId);
        $sql->execute();

        return (float) $sql->fetchColumn();
    }


    private function TravarReceitaItemMODEL($receitaItemId): void
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::TRAVAR_RECEITA_ITEM());
        $sql->bindValue(1, $receitaItemId);
        $sql->execute();
    }


    private function ToleranciaBaixaMinutosMODEL(): int
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::BUSCAR_MINUTOS_TOLERANCIA_APRAZAMENTO());
        $sql->bindValue(1, GRUPO_TOLERANCIA_BAIXA_MINUTOS);

        $sql->execute();
        $valor = $sql->fetchColumn();

        // item ausente ou valor inválido não pode impedir uma administração
        return (is_numeric($valor) && (int)$valor >= 0)
            ? (int)$valor
            : TOLERANCIA_BAIXA_PADRAO_MINUTOS;
    }

    //Modais
    public function EstornarAdministracaoAprazamentoMODEL(AprazamentoVO $vo)
    {
        try {
            $this->conexao->beginTransaction();

            // 1. Marca o estorno na tabela de aprazamento (com motivo e usuario)
            $sql = $this->conexao->prepare(FARMACEUTICO_SQL::ESTORNAR_ADMINISTRACAO_APRAZAMENTO());
            $sql->bindValue(1, $vo->getMotivoEstornoIdAprazamento());
            $sql->bindValue(2, $vo->getDataEstornoAprazamento()); // Vem do Util::DataHoraAtualBanco()
            $sql->bindValue(3, $vo->getUsuarioEstornoAprazamento()); // Vem do Util::Codigologado()
            $sql->bindValue(4, $vo->getIdAprazamento());
            $sql->execute();

            if ($sql->rowCount() === 0) {
                $this->conexao->rollBack();
                return -3; // Aprazamento inexistente
            }

            // 2. Busca os lotes que foram consumidos
            $sql_consumo = $this->conexao->prepare(FARMACEUTICO_SQL::LISTAR_CONSUMO_APRAZAMENTO());
            $sql_consumo->bindValue(1, $vo->getIdAprazamento());
            $sql_consumo->execute();
            $consumos = $sql_consumo->fetchAll(PDO::FETCH_ASSOC);

            // 3. Devolve o saldo para os lotes corretos
            if (count($consumos) > 0) {
                $sql_devolve = $this->conexao->prepare(FARMACEUTICO_SQL::DEVOLVER_SALDO_LOTE());
                foreach ($consumos as $c) {
                    $sql_devolve->bindValue(1, $c['qtd_consumida_aprazamento_estoque_medicamento']);
                    $sql_devolve->bindValue(2, $c['estoque_medicamento_id_aprazamento_estoque_medicamento']);
                    $sql_devolve->execute();
                }
            }

            // 4. Remove o registro de consumo (rastro de estoque é apagado, mas o estorno fica no aprazamento)
            $sql_del = $this->conexao->prepare(FARMACEUTICO_SQL::EXCLUIR_CONSUMO_APRAZAMENTO());
            $sql_del->bindValue(1, $vo->getIdAprazamento());
            $sql_del->execute();

            $this->conexao->commit();
            return 1;
        } catch (Exception $ex) {
            if ($this->conexao->inTransaction()) {
                $this->conexao->rollBack();
            }
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }


    public function SuspenderReceitaItemMODEL(ReceitaItemVO $vo)
    {
        try {
            $this->conexao->beginTransaction();

            // 1. Atualiza o item da receita
            $sql = $this->conexao->prepare(FARMACEUTICO_SQL::SUSPENDER_RECEITA_MEDICA_ITEM());

            $i = 1;

            // AQUI: O status muda dependendo do motivo (se for parada definitiva, encerra).
            // Se você ainda não tem isso mapeado, pode deixar fixo como TRATAMENTO_SUSPENSO.
            $status = TRATAMENTO_SUSPENSO; // Ou TRATAMENTO_ENCERRADO se for o caso.

            $sql->bindValue($i++, $status);
            $sql->bindValue($i++, $vo->getMotivoSuspensaoIdReceitaItem());
            $sql->bindValue($i++, $vo->getMotivoSuspensaoReceitaItem());
            $sql->bindValue($i++, Util::DataHoraAtualBanco());
            $sql->bindValue($i++, Util::CodigoLogado());
            $sql->bindValue($i++, $vo->getIdReceitaItem());

            $sql->execute();

            if ($sql->rowCount() === 0) {
                $this->conexao->rollBack();
                return DOSE_INESISTENTE_OU_BAIXADA; // ITEM_INEXISTENTE
            }

            // NOTA: O passo 2 (EXCLUIR_APRAZAMENTOS_PENDENTES) foi removido. 
            // As doses pendentes permanecem no banco para histórico, mas o Front-end
            // vai marcá-las como SUSPENSAS por causa da data_suspensao_receita_item.

            $this->conexao->commit();
            return 1;
        } catch (Exception $ex) {
            if ($this->conexao->inTransaction()) {
                $this->conexao->rollBack();
            }
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }



    //CONSULTA tb_receita
    public function DetalharReceitaMODEL(AprazamentoVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::DETALHAR_RECEITA_MEDICA());


        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    //CONSULTA verificar medicamento já alocado
    public function VerificarNomeMedicamentoAlocadoMODEL(ReceitaitemVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::VERIFICAR_NOME_MEDICAMENTO_ALOCADO());

        $i = 1;

        $sql->bindValue($i++, $vo->getReceitaIdReceitaItem());
        $sql->bindValue($i++, $vo->getMedicamentoIdReceitaItem());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    //CONSULTA verificar nome medicamento já alocado
    public function ListarMedicamentoNaoVencidoMODEL(ReceitaitemVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::LISTA_MEDICAMENTO_NAO_VENCIDO());


        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    //Buscar medicamento pela receita
    public function BuscarReceitaItemPorIdMODEL(int $idReceitaItem)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::BUSCAR_RECEITA_ITEM_POR_ID());

        $sql->bindValue(1, $idReceitaItem);

        try {
            $sql->execute();
            return $sql->fetch(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {

            return -1;
        }
    }

    public function DetalharTipoAprazamentoMODEL(AprazamentoVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::DETALHAR_TIPO_APRAZAMENTO());
        $sql->bindValue(1, GRUPO_TIPO_APRAZAMENTO);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharJustificativaBaixaForaHorarioIdAprazamentoMODEL(AprazamentoVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::DETALHAR_JUSTIFICATIVA_BAIXA_FORA_HORARIO_APRAZAMENTO());
        $sql->bindValue(1, GRUPO_JUSTIFICATIVA_BAIXA_FORA_HORARIO_APRAZAMENTO);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharMotivoNaoAdmIdAprazamentoMODEL(AprazamentoVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::DETALHAR_JUSTIFICATIVA_BAIXA_FORA_HORARIO_APRAZAMENTO());
        $sql->bindValue(1, GRUPO_MOTIVO_NAO_ADMINISTRACAO);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharMotivoEstornoIdAprazamentoMODEL(AprazamentoVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::DETALHAR_MOTIVO_ESTORNO_APRAZAMENTO());
        $sql->bindValue(1, GRUPO_MOTIVO_ESTORNO_ADMINISTRACAO);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharMotivoSuspensaoIdAprazamentoMODEL(AprazamentoVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::DETALHAR_MOTIVO_SUSPENSAO_MEDICA_ITEM());
        $sql->bindValue(1, GRUPO_MOTIVO_SUSPENSAO_ADMINISTRACAO);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function MedicamentoAceitaVolumeMODEL($medicamentoId): bool
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::MEDICAMENTO_ACEITA_VOLUME());
        $sql->bindValue(1, $medicamentoId);
        $sql->bindValue(2, UND_ESTOQUE_ML);
        $sql->execute();

        return (bool) $sql->fetchColumn();
    }


    //#endregion CADASTRO RECEITA MÉDICA ITEM + APRAZAMENTO




    //#region ENTRADA ESTOQUE_MEDICAMENTO

    public function InserirEntradaMedicamentoMODEL(EstoqueMedicamentoVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::INSERIR_ENTRADA_MEDICAMENTO());
        $i = 1;

        $i = 1;
        $sql->bindValue($i++, $vo->getCriadoPorUsuarioIdEstoqueMedicamento());

        $sql->bindValue($i++, $vo->getMedicamentoIdEstoqueMedicamento());
        $sql->bindValue($i++, $vo->getLoteEstoqueMedicamento());
        $sql->bindValue($i++, $vo->getOrigemMovMedicamentoIdEstoqueMedicamento());

        $sql->bindValue($i++, $vo->getQtdEmbalagemEstoqueMedicamento() ?: null);
        $sql->bindValue($i++, $vo->getQtdInicialEstoqueMedicamento());
        $sql->bindValue($i++, $vo->getQtdFinalEstoqueMedicamento());

        $sql->bindValue($i++, $vo->getDataFabricacaoEstoqueMedicamento());
        $sql->bindValue($i++, $vo->getDataEntradaEstoqueMedicamento());
        $sql->bindValue($i++, $vo->getDataVencimentoEstoqueMedicamento());

        $sql->bindValue($i++, $vo->getMovFinanceiraIdEstoqueMedicamento() ?: null);
        $sql->bindValue($i++, $vo->getPacienteIdEstoqueMedicamento() ?: null);
        $sql->bindValue($i++, $vo->getValorFinanceiroTotalEntradaEstoqueMedicamento());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }


    public function AlterarEntradaMedicamentoMODEL(EstoqueMedicamentoVO $vo): int
    {
        try {
            $this->conexao->beginTransaction();

            // 1) Lote existe? Trava a linha
            $sql = $this->conexao->prepare(FARMACEUTICO_SQL::SELECT_ESTOQUE_PARA_ALTERACAO());
            $sql->bindValue(1, $vo->getIdEstoqueMedicamento());
            $sql->execute();
            $atual = $sql->fetch(PDO::FETCH_ASSOC);

            if (!$atual) {
                $this->conexao->rollBack();
                return ENTRADA_NAO_ENCONTRADA;
            }

            /*
            // 2) TRAVA DE VENCIMENTO
            $venceuAntes = $atual['data_vencimento_estoque_medicamento'];
            $venceuAgora = $vo->getDataVencimentoEstoqueMedicamento();
            if ($venceuAgora !== $venceuAntes && $venceuAgora < date('Y-m-d')) {
                $this->conexao->rollBack();
                return ENTRADA_PRODUTO_VENCIDO;
            }*/

            // 3) Pega o tipo de entrada que JÁ ESTÁ NO BANCO (a origem nunca muda)
            $tipo = (int) $atual['origem_mov_medicamento_id_estoque_medicamento'];

            // 4) Validação dos campos dinâmicos baseados no tipo do banco
            $idMovFin = null;
            $idPaciente = null;
            $valorFin = null;

            if ($tipo == COMPRA_CLINICA) {
                $idMovFin = $vo->getMovFinanceiraIdEstoqueMedicamento();
                if (!$idMovFin) {
                    $this->conexao->rollBack();
                    return ENTRADA_DADOS_INVALIDOS;
                }
            } elseif ($tipo == DOACAO || $tipo == AJUSTE_ENTRADA) {
                $valorFin = $vo->getValorFinanceiroTotalEntradaEstoqueMedicamento();
                if (($valorFin ?? 0) <= 0) {
                    $this->conexao->rollBack();
                    return ENTRADA_DADOS_INVALIDOS;
                }
            } elseif ($tipo == COMPRA_DEDICADA_PACIENTE) {
                $idPaciente = $vo->getPacienteIdEstoqueMedicamento();
                if (!$idPaciente) {
                    $this->conexao->rollBack();
                    return ENTRADA_DADOS_INVALIDOS;
                }
            } else {
                $this->conexao->rollBack();
                return ENTRADA_DADOS_INVALIDOS;
            }

            // 5) Atualiza no banco 
            // Mantemos a quantidade e embalagem exatamente como estão no banco (não vêm do front)
            $sql = $this->conexao->prepare(FARMACEUTICO_SQL::ALTERAR_ENTRADA_MEDICAMENTO());

            $i = 1;
            $sql->bindValue($i++, $vo->getAtualizadoPorUsuarioIdEstoqueMedicamento());
            $sql->bindValue($i++, $vo->getLoteEstoqueMedicamento());
            $sql->bindValue($i++, $atual['qtd_embalagem_estoque_medicamento']); // Do banco
            $sql->bindValue($i++, $atual['qtd_inicial_estoque_medicamento']);   // Do banco
            $sql->bindValue($i++, $atual['qtd_atual_estoque_medicamento']);     // Do banco
            $sql->bindValue($i++, $vo->getDataFabricacaoEstoqueMedicamento());
            $sql->bindValue($i++, $vo->getDataVencimentoEstoqueMedicamento());
            $sql->bindValue($i++, $idMovFin);
            $sql->bindValue($i++, $idPaciente);
            $sql->bindValue($i++, $valorFin);
            $sql->bindValue($i++, $vo->getIdEstoqueMedicamento());

            $sql->execute();
            $this->conexao->commit();
            return 1;
        } catch (Exception $ex) {
            if ($this->conexao->inTransaction()) {
                $this->conexao->rollBack();
            }
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }




    //--- modal ajuste de lote

    public function AjustarSaldoLoteMODEL(OutrosMovMedicamentoVO $vo)
    {
        try {
            $tipo = (int) $vo->getTipoMovimentacaoIdOutrosMovMedicamento();
            $qtd  = round($vo->getQtdOutrosMovMedicamento(), 3);
            $motivo = $vo->getMotivoIdOutrosMovMedicamento();
            $idLote = $vo->getEstoqueMedicamentoIdOutrosMovMedicamento();
            $usuarioId = $vo->getUsuarioIdOutrosMovMedicamento();

            // 1. Validações básicas
            if (!in_array($tipo, [AJUSTE_ENTRADA, AJUSTE_SAIDA], true) || $qtd <= 0 || empty($motivo)) {
                return DADOS_INVALIDOS;
            }

            $ehEntrada = ($tipo === AJUSTE_ENTRADA);
            $grupoEsperado = $ehEntrada ? GRUPO_JUSTIFICATIVA_ENTRADA_MEDICAMENTO : GRUPO_JUSTIFICATIVA_SAIDA_MEDICAMENTO;

            $this->conexao->beginTransaction();

            // 2. Valida a justificativa no grupo correto
            $sql = $this->conexao->prepare(FARMACEUTICO_SQL::VERIFICAR_ITEM_NO_GRUPO_DOMINIO());
            $sql->bindValue(1, $motivo);
            $sql->bindValue(2, $grupoEsperado);
            $sql->execute();
            if ((int) $sql->fetchColumn() === 0) {
                $this->conexao->rollBack();
                return DADOS_INVALIDOS; // Ou JUSTIFICATIVA_INVALIDA
            }

            // 3. Busca e trava o lote
            $sql = $this->conexao->prepare("SELECT * FROM tb_estoque_medicamento WHERE id_estoque_medicamento = ? FOR UPDATE");
            $sql->bindValue(1, $idLote);
            $sql->execute();
            $lote = $sql->fetch(PDO::FETCH_ASSOC);

            if (!$lote) {
                $this->conexao->rollBack();
                return -3; // LOTE_INEXISTENTE
            }

            // 4. Regras de vencimento
            $hoje = date('Y-m-d');
            $vencido = ($lote['data_vencimento_estoque_medicamento'] < $hoje);

            if ($ehEntrada && $vencido) {
                $this->conexao->rollBack();
                return -4; // ERRO: LOTE_VENCIDO_SEM_ENTRADA
            }

            // 5. Calcula o novo saldo
            $saldoAtual = (float) $lote['qtd_atual_estoque_medicamento'];
            $novoSaldo = $ehEntrada ? ($saldoAtual + $qtd) : ($saldoAtual - $qtd);

            if ($novoSaldo < 0) {
                $this->conexao->rollBack();
                return ESTOQUE_INSUFICIENTE; // -2
            }

            // 6. Atualiza o saldo do lote
            $sql = $this->conexao->prepare(FARMACEUTICO_SQL::ATUALIZAR_SALDO_LOTE());
            $sql->bindValue(1, $novoSaldo);
            $sql->bindValue(2, $usuarioId);
            $sql->bindValue(3, $idLote);
            $sql->execute();

            // 7. Grava o histórico de movimentação
            $sql = $this->conexao->prepare(FARMACEUTICO_SQL::INSERIR_OUTRO_MOV_MEDICAMENTO());
            $sql->bindValue(1, $lote['medicamento_id_estoque_medicamento']);
            $sql->bindValue(2, $idLote);
            $sql->bindValue(3, $usuarioId);
            $sql->bindValue(4, $tipo);
            $sql->bindValue(5, $qtd);
            $sql->bindValue(6, date('Y-m-d H:i:s'));
            $sql->bindValue(7, $motivo);
            $sql->bindValue(8, $vo->getObsOutrosMovMedicamento());
            $sql->execute();

            $this->conexao->commit();
            return 1;
        } catch (Exception $ex) {
            if ($this->conexao->inTransaction()) $this->conexao->rollBack();
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }




    public function ListarEstoqueMedicamentoMODEL()
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::LISTAGEM_MEDICAMENTO_ESTOQUE_ENTRADA_MEDICAMENTO());

        $sql->execute();

        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }



    public function ListarLotesPorMedicamentoMODEL(EstoqueMedicamentoVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::LISTAR_LOTES_DISPONIVEIS_MEDICAMENTO());

        $sql->bindValue(1, $vo->getMedicamentoIdEstoqueMedicamento());

        $sql->execute();

        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }


    public function ExcluirEntradaMedicamentoMODEL(EstoqueMedicamentoVO $vo)
    {
        try {
            $this->conexao->beginTransaction();

            // 1) Lote existe e pertence à clínica? (trava a linha)
            $stmt = $this->conexao->prepare(FARMACEUTICO_SQL::SELECT_LOTE_PARA_EXCLUSAO());

            $stmt->bindValue(1, $vo->getIdEstoqueMedicamento());

            $stmt->execute();

            if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
                $this->conexao->rollBack();
                return -3; //LOTE_NAO_ENCONTRADO;
            }

            // 2) Bloqueia se houve qualquer consumo
            $stmt = $this->conexao->prepare(FARMACEUTICO_SQL::COUNT_CONSUMO_DO_LOTE());

            $stmt->bindValue(1, $vo->getIdEstoqueMedicamento());

            $stmt->execute();

            if ((int) $stmt->fetchColumn() > 0) {
                $this->conexao->rollBack();
                return  -2; //LOTE_COM_CONSUMO;
            }

            // 3) Exclui
            $stmt = $this->conexao->prepare(FARMACEUTICO_SQL::DELETE_LOTE_ESTOQUE());
            $stmt->bindValue(1, $vo->getIdEstoqueMedicamento());

            $stmt->execute();

            $this->conexao->commit();

            return 1; //LOTE_EXCLUIDO;

        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }


    //---------- apoio ao cadastro

    public function DetalharJustificativaAjusteSaidaMODEL(EstoqueMedicamentoVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::SELECT_JUSTIFICATIVAS_POR_GRUPO());

        $sql->bindValue(1, GRUPO_JUSTIFICATIVA_SAIDA_MEDICAMENTO);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharJustificativaAjusteEntradaMODEL(EstoqueMedicamentoVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::SELECT_JUSTIFICATIVAS_POR_GRUPO());

        $sql->bindValue(1, GRUPO_JUSTIFICATIVA_ENTRADA_MEDICAMENTO);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function CarregarSelectMedicamentosMODEL(EstoqueMedicamentoVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::SELECT_MEDICAMENTOS_ENTRADA_MEDICAMENTO());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function CarregarSelectTiposEntradaMODEL(EstoqueMedicamentoVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::SELECT_TIPOS_ENTRADA_MEDICAMENTO());

        $sql->bindValue(1, $vo->getOrigemMovMedicamentoIdEstoqueMedicamento());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function CarregarSelectMovFinanceiraMODEL(EstoqueMedicamentoVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::SELECT_MOV_FINANCEIRA_ENTRADA_MEDICAMENTO());

        $sql->bindValue(1, TIPO_SAIDA_DESPESA);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharPacienteEntradaMedicamentoMODEL(ReceitaMedicaVO $vo)
    {
        $sql = $this->conexao->prepare(FARMACEUTICO_SQL::DETALHAR_PACIENTE_ENTRADA_MEDICAMENTO());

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


    //#endregion

}
