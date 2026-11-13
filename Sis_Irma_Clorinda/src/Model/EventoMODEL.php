<?php

namespace Src\Model;

use Exception;
use PDO;
use DateTimeImmutable;
use Src\Model\SQL\Conexao;
use Src\VO\EventoVO;
use Src\VO\EventoPacienteVO;
use Src\VO\EventoPessoaVO;
use Src\VO\EventoSerieVO;
use Src\VO\DominioVO;

use Src\Model\SQL\EVENTO_SQL;

class EventoMODEL extends Conexao
{

    private PDO $conexao;

    public function __construct()
    {
        $this->conexao = parent::retornarConexao();
    }

    //#region EVENTO

    public function GerarOcorrenciasEventoMODEL(EventoVO $voEvento)
    {
        $inicio     = new DateTimeImmutable($voEvento->getDataInicioEvento());
        $limiteData = (new DateTimeImmutable($voEvento->getDataFimEventoSerie()))->setTime(23, 59, 59);
        $intervalo  = $voEvento->getIntervaloEventoSerie();
        $datas      = [];

        switch ($voEvento->getFrequenciaIdEventoSerie()) {

            case FREQUENCIA_DIARIA: // suas constantes de domínio
                for ($d = $inicio; $d <= $limiteData; $d = $d->modify("+{$intervalo} days")) {
                    $datas[] = $d;
                    if (count($datas) > LIMITE_OCORRENCIAS_EVENTO) return null;
                }
                break;

            case FREQUENCIA_SEMANAL:
                $diasSemana = $voEvento->getDiasSemanaEventoSerie(); // ?array

                $dias = !empty($diasSemana)
                    ? array_values(array_unique(array_map('intval', $diasSemana)))
                    : [(int) $inicio->format('N')];
                sort($dias);

                // segunda-feira da semana da data início
                $segunda = $inicio->modify('-' . ((int) $inicio->format('N') - 1) . ' days');

                for ($semana = 0;; $semana += $intervalo) {
                    $base = $segunda->modify('+' . ($semana * 7) . ' days');
                    if ($base > $limiteData) break;

                    foreach ($dias as $dia) {
                        $d = $base->modify('+' . ($dia - 1) . ' days');
                        if ($d < $inicio || $d > $limiteData) continue;
                        $datas[] = $d;
                    }
                    if (count($datas) > LIMITE_OCORRENCIAS_EVENTO) return null;
                }
                break;

            case FREQUENCIA_MENSAL:
                $diaAncora   = (int) $inicio->format('j');
                $primeiroMes = $inicio->modify('first day of this month');

                for ($i = 0;; $i += $intervalo) {
                    $mes = $primeiroMes->modify("+{$i} months");
                    $dia = min($diaAncora, (int) $mes->format('t')); // dia 31 cai no último dia
                    $d   = $mes->setDate((int) $mes->format('Y'), (int) $mes->format('n'), $dia);

                    if ($d > $limiteData) break;
                    $datas[] = $d;
                    if (count($datas) > LIMITE_OCORRENCIAS_EVENTO) return null;
                }
                break;
        }

        return $datas;
    }

    public function CadastrarEventoMODEL(EventoVO $voEvento)
    {
        try {
            $this->conexao->beginTransaction();

            $this->GravarEventoMODEL($voEvento);

            $this->conexao->commit();
            return 1;
        } catch (Exception $ex) {
            $this->conexao->rollBack();
            $voEvento->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($voEvento);
            return -1;
        }
    }

    // FEED DO CALENDÁRIO: eventos que encostam no intervalo visível
    public function ListarEventosIntervaloMODEL(string $dataInicio, string $dataFim)
    {
        try {
            $sql = $this->conexao->prepare(EVENTO_SQL::LISTAR_EVENTOS_INTERVALO());

            $i = 1;
            $sql->bindValue($i++, $dataFim);     // início do evento < fim do intervalo
            $sql->bindValue($i++, $dataInicio);  // fim do evento > início do intervalo
            $sql->execute();

            return $sql->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $voErro = new EventoVO();
            $voErro->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($voErro);
            return -1;
        }
    }

    // DETALHE DO EVENTO: cabeçalho + pacientes + demais participantes
    public function BuscarEventoPorIdMODEL(int $idEvento)
    {
        try {
            $sqlEvento = $this->conexao->prepare(EVENTO_SQL::BUSCAR_EVENTO_POR_ID());
            $sqlEvento->bindValue(1, $idEvento);
            $sqlEvento->execute();
            $evento = $sqlEvento->fetch(PDO::FETCH_ASSOC);

            if (!$evento) {
                return [];
            }

            $sqlPacientes = $this->conexao->prepare(EVENTO_SQL::LISTAR_PACIENTES_DO_EVENTO());
            $sqlPacientes->bindValue(1, $idEvento);
            $sqlPacientes->execute();

            $sqlPessoas = $this->conexao->prepare(EVENTO_SQL::LISTAR_PESSOAS_DO_EVENTO());
            $sqlPessoas->bindValue(1, $idEvento);
            $sqlPessoas->execute();

            return [
                'evento'    => $evento,
                'pacientes' => $sqlPacientes->fetchAll(PDO::FETCH_ASSOC),
                'pessoas'   => $sqlPessoas->fetchAll(PDO::FETCH_ASSOC),
            ];
        } catch (Exception $ex) {
            $voErro = new EventoVO();
            $voErro->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($voErro);
            return -1;
        }
    }

    // EVENTOS DO PACIENTE (usado depois no prontuário)
    public function ListarEventosDoPacienteMODEL(int $idPaciente, int $limite, int $offset)
    {
        try {
            $sql = $this->conexao->prepare(EVENTO_SQL::LISTAR_EVENTOS_DO_PACIENTE());

            $i = 1;
            $sql->bindValue($i++, $idPaciente, PDO::PARAM_INT);
            $sql->bindValue($i++, $limite, PDO::PARAM_INT);   // LIMIT/OFFSET exigem tipo inteiro
            $sql->bindValue($i++, $offset, PDO::PARAM_INT);
            $sql->execute();

            return $sql->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $voErro = new EventoVO();
            $voErro->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($voErro);
            return -1;
        }
    }


    //---apoio a ctrl

    public function ContarItensDominioNoGrupoMODEL(array $ids, int $grupo)
    {
        try {
            $sql = $this->conexao->prepare(EVENTO_SQL::CONTAR_ITEM_DOMINIO_NO_GRUPO());

            $total = 0;
            foreach ($ids as $id) {
                $i = 1;
                $sql->bindValue($i++, $grupo);
                $sql->bindValue($i++, $id);
                $sql->execute();
                $total += (int) $sql->fetchColumn();
            }

            return $total;
        } catch (Exception $ex) {
            $voErro = new EventoVO();
            $voErro->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($voErro);
            return -1;
        }
    }

    public function ContarPacientesExistentesMODEL(array $ids)
    {
        try {
            $sql = $this->conexao->prepare(EVENTO_SQL::CONTAR_PACIENTE_EXISTENTE());

            $total = 0;
            foreach ($ids as $id) {
                $sql->bindValue(1, $id);
                $sql->execute();
                $total += (int) $sql->fetchColumn();
            }

            return $total;
        } catch (Exception $ex) {
            $voErro = new EventoVO();
            $voErro->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($voErro);
            return -1;
        }
    }

    public function ContarPessoasExistentesMODEL(array $ids)
    {
        try {
            $sql = $this->conexao->prepare(EVENTO_SQL::CONTAR_PESSOA_EXISTENTE());

            $total = 0;
            foreach ($ids as $id) {
                $sql->bindValue(1, $id);
                $sql->execute();
                $total += (int) $sql->fetchColumn();
            }

            return $total;
        } catch (Exception $ex) {
            $voErro = new EventoVO();
            $voErro->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($voErro);
            return -1;
        }
    }


    public function BuscarGrupoDoTipoEventoMODEL(int $idTipo, int $idDominio)
    {
        try {
            $sql = $this->conexao->prepare(EVENTO_SQL::BUSCAR_GRUPO_DO_TIPO_EVENTO());

            $i = 1;
            $sql->bindValue($i++, $idTipo);
            $sql->bindValue($i++, $idDominio);
            $sql->execute();

            $grupo = $sql->fetchColumn();
            return $grupo === false ? 0 : (int) $grupo;
        } catch (Exception $ex) {
            $voErro = new EventoVO();
            $voErro->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($voErro);
            return -1;
        }
    }

    //---cancelamento

    public function BuscarEventoParaCancelamentoMODEL(int $idEvento)
    {
        try {
            $sql = $this->conexao->prepare(EVENTO_SQL::BUSCAR_EVENTO_PARA_CANCELAMENTO());
            $sql->bindValue(1, $idEvento);
            $sql->execute();

            $linha = $sql->fetch(PDO::FETCH_ASSOC);
            return $linha ? $linha : [];
        } catch (Exception $ex) {
            $voErro = new EventoVO();
            $voErro->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($voErro);
            return -1;
        }
    }

    public function CancelarEventoMODEL(EventoVO $voEvento)
    {
        try {
            if ($voEvento->getEscopoAlteracaoEvento() === ESTE_E_SEGUINTES) {
                $sql = $this->conexao->prepare(EVENTO_SQL::CANCELAR_EVENTOS_DA_SERIE_A_PARTIR_DE());

                $i = 1;
                $sql->bindValue($i++, $voEvento->getDataCancelamentoEvento());
                $sql->bindValue($i++, $voEvento->getUsuarioCancelamentoIdEvento());
                $sql->bindValue($i++, $voEvento->getMotivoCancelamentoIdEvento());
                $sql->bindValue($i++, $voEvento->getEventoSerieIdEvento());
                $sql->bindValue($i++, $voEvento->getDataInicioEvento());
            } else {
                $sql = $this->conexao->prepare(EVENTO_SQL::CANCELAR_EVENTO());

                $i = 1;
                $sql->bindValue($i++, $voEvento->getDataCancelamentoEvento());
                $sql->bindValue($i++, $voEvento->getUsuarioCancelamentoIdEvento());
                $sql->bindValue($i++, $voEvento->getMotivoCancelamentoIdEvento());
                $sql->bindValue($i++, $voEvento->getId());
            }

            $sql->execute();

            // Rede de segurança: se ninguém foi cancelado, algo mudou entre a validação e o UPDATE
            if ($sql->rowCount() === 0) {
                throw new Exception('Nenhum evento foi cancelado.');
            }

            return 1;
        } catch (Exception $ex) {
            $voEvento->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($voEvento);
            return -1;
        }
    }


    public function ContarPacientesNoEventoMODEL(int $idEvento, array $idsPacientes)
    {
        try {
            $sql = $this->conexao->prepare(EVENTO_SQL::CONTAR_PACIENTE_NO_EVENTO());

            $total = 0;
            foreach ($idsPacientes as $idPaciente) {
                $i = 1;
                $sql->bindValue($i++, $idEvento);
                $sql->bindValue($i++, $idPaciente);
                $sql->execute();
                $total += (int) $sql->fetchColumn();
            }

            return $total;
        } catch (Exception $ex) {
            $voErro = new EventoVO();
            $voErro->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($voErro);
            return -1;
        }
    }

    public function RegistrarPresencaMODEL(EventoVO $voEvento)
    {
        try {
            $this->conexao->beginTransaction();

            $sql = $this->conexao->prepare(EVENTO_SQL::REGISTRAR_PRESENCA_PACIENTE());

            foreach ($voEvento->getPacienteIdEventoPaciente() as $idPaciente) {
                $i = 1;
                $sql->bindValue($i++, $voEvento->getPresencaIdEventoPaciente());
                $sql->bindValue($i++, $voEvento->getId());
                $sql->bindValue($i++, $idPaciente);
                $sql->execute();
                // sem conferir rowCount: o MySQL devolve 0 quando o valor reenviado é igual ao atual,
                // e isso não é erro. A existência do vínculo já foi validada na Controller.
            }

            $this->conexao->commit();
            return 1;
        } catch (Exception $ex) {
            $this->conexao->rollBack();
            $voEvento->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($voEvento);
            return -1;
        }
    }

    //---alteração



    // Grava a série (se houver), as ocorrências e os participantes.
    // Não abre transação: quem chama controla commit e rollback.
    // lida com o Cadastro e alteração de eventos
    private function GravarEventoMODEL(EventoVO $voEvento): void
    {
        $idSerie  = null;
        $temSerie = $voEvento->getFrequenciaIdEventoSerie() !== null;

        // SÉRIE (só quando há recorrência)
        if ($temSerie) {
            $diasSemana = $voEvento->getDiasSemanaEventoSerie();
            $diasTexto  = !empty($diasSemana) ? implode(',', $diasSemana) : null;

            $sqlSerie = $this->conexao->prepare(EVENTO_SQL::INSERIR_EVENTO_SERIE());

            $i_serie = 1;
            $sqlSerie->bindValue($i_serie++, $voEvento->getUsuarioIdEventoSerie());
            $sqlSerie->bindValue($i_serie++, $voEvento->getDataCriacaoEventoSerie());
            $sqlSerie->bindValue($i_serie++, $voEvento->getFrequenciaIdEventoSerie());
            $sqlSerie->bindValue($i_serie++, $voEvento->getIntervaloEventoSerie());
            $sqlSerie->bindValue($i_serie++, $diasTexto);
            $sqlSerie->bindValue($i_serie++, $voEvento->getDataInicioEventoSerie());
            $sqlSerie->bindValue($i_serie++, $voEvento->getDataFimEventoSerie());
            $sqlSerie->execute();

            $idSerie = $this->conexao->lastInsertId();

            $ocorrencias = $this->GerarOcorrenciasEventoMODEL($voEvento);
            if ($ocorrencias === null) {
                throw new Exception('Limite de ocorrências excedido.');
            }
            if (empty($ocorrencias)) {
                throw new Exception('Nenhuma ocorrência gerada para a série.');
            }
        } else {
            $ocorrencias = [new DateTimeImmutable($voEvento->getDataInicioEvento())];
        }

        // DURAÇÃO DO EVENTO ORIGINAL (cada ocorrência mantém a mesma duração)
        $inicioOriginal  = new DateTimeImmutable($voEvento->getDataInicioEvento());
        $fimOriginal     = new DateTimeImmutable($voEvento->getDataFimEvento());
        $duracaoSegundos = $fimOriginal->getTimestamp() - $inicioOriginal->getTimestamp();

        $sqlEvento   = $this->conexao->prepare(EVENTO_SQL::INSERIR_EVENTO());
        $sqlPaciente = $this->conexao->prepare(EVENTO_SQL::INSERIR_EVENTO_PACIENTE());
        $sqlPessoa   = $this->conexao->prepare(EVENTO_SQL::INSERIR_EVENTO_PESSOA());

        // UM EVENTO POR OCORRÊNCIA, COM SEUS PARTICIPANTES
        foreach ($ocorrencias as $dataInicioOcorrencia) {

            $dataInicio = $dataInicioOcorrencia->format('Y-m-d H:i:s');
            $dataFim    = $dataInicioOcorrencia->modify("+{$duracaoSegundos} seconds")->format('Y-m-d H:i:s');

            $i_evento = 1;
            $sqlEvento->bindValue($i_evento++, $voEvento->getUsuarioIdEvento());
            $sqlEvento->bindValue($i_evento++, $idSerie);
            $sqlEvento->bindValue($i_evento++, $voEvento->getTituloEvento());
            $sqlEvento->bindValue($i_evento++, $voEvento->getDataCriacaoEvento());
            $sqlEvento->bindValue($i_evento++, $dataInicio);
            $sqlEvento->bindValue($i_evento++, $dataFim);
            $sqlEvento->bindValue($i_evento++, $voEvento->getTipoEventoIdEvento());
            $sqlEvento->bindValue($i_evento++, $voEvento->getLocalEvento());
            $sqlEvento->bindValue($i_evento++, $voEvento->getDiaInteiroEvento());
            $sqlEvento->bindValue($i_evento++, $voEvento->getObsEvento());
            $sqlEvento->execute();

            $this->GravarParticipantesEventoMODEL(
                $voEvento,
                $this->conexao->lastInsertId(),
                $sqlPaciente,
                $sqlPessoa
            );
        }
    }

    // Grava pacientes e demais participantes de UM evento, com as querys já preparadas
    private function GravarParticipantesEventoMODEL(EventoVO $voEvento, $idEvento, $sqlPaciente, $sqlPessoa): void
    {
        foreach ($voEvento->getPacienteIdEventoPaciente() as $idPaciente) {
            $i_pac = 1;
            $sqlPaciente->bindValue($i_pac++, $idEvento);
            $sqlPaciente->bindValue($i_pac++, $idPaciente);
            $sqlPaciente->bindValue($i_pac++, $voEvento->getPresencaIdEventoPaciente());
            $sqlPaciente->execute();
        }

        // arrays paralelos: id e papel na mesma posição
        $papeis = $voEvento->getPapelDesignadoIdEventoPessoa();
        foreach ($voEvento->getPessoaIdEventoPessoa() as $indice => $idPessoa) {
            $i_pes = 1;
            $sqlPessoa->bindValue($i_pes++, $idEvento);
            $sqlPessoa->bindValue($i_pes++, $idPessoa);
            $sqlPessoa->bindValue($i_pes++, $papeis[$indice]);
            $sqlPessoa->execute();
        }
    }

    // Devolve a data do fim ('' se não há ocorrência anterior) ou -1 em erro técnico
    public function BuscarFimOcorrenciaAnteriorMODEL(int $idSerie, string $inicioReferencia)
    {
        try {
            $sql = $this->conexao->prepare(EVENTO_SQL::BUSCAR_FIM_OCORRENCIA_ANTERIOR_DA_SERIE());

            $i = 1;
            $sql->bindValue($i++, $idSerie);
            $sql->bindValue($i++, $inicioReferencia);
            $sql->execute();

            $fim = $sql->fetchColumn();
            return ($fim === false || $fim === null) ? '' : $fim;
        } catch (Exception $ex) {
            $voErro = new EventoVO();
            $voErro->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($voErro);
            return -1;
        }
    }


    public function EditarEventoMODEL(EventoVO $voEvento)
    {
        try {
            $this->conexao->beginTransaction();

            // 1. Bloqueia e relê o evento de referência (protege contra cancelamento ou início no meio do caminho)
            $sqlRef = $this->conexao->prepare(EVENTO_SQL::BUSCAR_EVENTO_PARA_EDICAO_BLOQUEANDO());
            $sqlRef->bindValue(1, $voEvento->getId());
            $sqlRef->execute();
            $ref = $sqlRef->fetch(PDO::FETCH_ASSOC);

            if (
                !$ref
                || $ref['data_cancelamento_evento'] !== null
                || $ref['data_inicio_evento'] <= $voEvento->getDataAtualizacaoEvento()
            ) {
                throw new Exception('O evento não pode mais ser editado.');
            }

            if ($voEvento->getEscopoAlteracaoEvento() === ESTE_E_SEGUINTES) {

                if ($ref['evento_serie_id_evento'] === null) {
                    throw new Exception('O evento não pertence a uma série.');
                }
                $idSerieAntiga    = (int) $ref['evento_serie_id_evento'];
                $inicioReferencia = $ref['data_inicio_evento'];

                // 2. Descarta participantes e ocorrências da referência em diante
                $sqlExcPac = $this->conexao->prepare(EVENTO_SQL::EXCLUIR_PACIENTES_DA_SERIE_A_PARTIR_DE());
                $sqlExcPac->bindValue(1, $idSerieAntiga);
                $sqlExcPac->bindValue(2, $inicioReferencia);
                $sqlExcPac->execute();

                $sqlExcPes = $this->conexao->prepare(EVENTO_SQL::EXCLUIR_PESSOAS_DA_SERIE_A_PARTIR_DE());
                $sqlExcPes->bindValue(1, $idSerieAntiga);
                $sqlExcPes->bindValue(2, $inicioReferencia);
                $sqlExcPes->execute();

                $sqlExcEvt = $this->conexao->prepare(EVENTO_SQL::EXCLUIR_EVENTOS_DA_SERIE_A_PARTIR_DE());
                $sqlExcEvt->bindValue(1, $idSerieAntiga);
                $sqlExcEvt->bindValue(2, $inicioReferencia);
                $sqlExcEvt->execute();

                // 3. Série antiga: encerra na véspera se sobrou ocorrência anterior; senão, remove
                $sqlConta = $this->conexao->prepare(EVENTO_SQL::CONTAR_EVENTOS_DA_SERIE());
                $sqlConta->bindValue(1, $idSerieAntiga);
                $sqlConta->execute();
                $restantes = (int) $sqlConta->fetchColumn();

                if ($restantes > 0) {
                    $vespera = (new DateTimeImmutable($inicioReferencia))->modify('-1 day')->format('Y-m-d');

                    $sqlEncerra = $this->conexao->prepare(EVENTO_SQL::ENCERRAR_SERIE());
                    $sqlEncerra->bindValue(1, $vespera);
                    $sqlEncerra->bindValue(2, $idSerieAntiga);
                    $sqlEncerra->execute();
                } else {
                    $sqlExcSerie = $this->conexao->prepare(EVENTO_SQL::EXCLUIR_SERIE());
                    $sqlExcSerie->bindValue(1, $idSerieAntiga);
                    $sqlExcSerie->execute();
                }

                // 4. Nova série e ocorrências, com a mesma gravação do cadastro
                $this->GravarEventoMODEL($voEvento);
            } else {
                // SÓ ESTA: atualiza o evento e substitui os participantes
                $sqlEvento = $this->conexao->prepare(EVENTO_SQL::ATUALIZAR_EVENTO());

                $i = 1;
                $sqlEvento->bindValue($i++, $voEvento->getTituloEvento());
                $sqlEvento->bindValue($i++, $voEvento->getTipoEventoIdEvento());
                $sqlEvento->bindValue($i++, $voEvento->getLocalEvento());
                $sqlEvento->bindValue($i++, $voEvento->getDiaInteiroEvento());
                $sqlEvento->bindValue($i++, $voEvento->getDataInicioEvento());
                $sqlEvento->bindValue($i++, $voEvento->getDataFimEvento());
                $sqlEvento->bindValue($i++, $voEvento->getObsEvento());
                $sqlEvento->bindValue($i++, $voEvento->getAtualizadoPorUsuarioIdEvento());
                $sqlEvento->bindValue($i++, $voEvento->getDataAtualizacaoEvento());
                $sqlEvento->bindValue($i++, $voEvento->getId());
                $sqlEvento->execute();
                // sem conferir rowCount: o MySQL devolve 0 quando nada mudou, e isso não é erro

                $sqlExcPac = $this->conexao->prepare(EVENTO_SQL::EXCLUIR_PACIENTES_DO_EVENTO());
                $sqlExcPac->bindValue(1, $voEvento->getId());
                $sqlExcPac->execute();

                $sqlExcPes = $this->conexao->prepare(EVENTO_SQL::EXCLUIR_PESSOAS_DO_EVENTO());
                $sqlExcPes->bindValue(1, $voEvento->getId());
                $sqlExcPes->execute();

                $this->GravarParticipantesEventoMODEL(
                    $voEvento,
                    $voEvento->getId(),
                    $this->conexao->prepare(EVENTO_SQL::INSERIR_EVENTO_PACIENTE()),
                    $this->conexao->prepare(EVENTO_SQL::INSERIR_EVENTO_PESSOA())
                );
            }

            $this->conexao->commit();
            return 1;
        } catch (Exception $ex) {
            $this->conexao->rollBack();
            $voEvento->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($voEvento);
            return -1;
        }
    }

    //---apoio ao cadastro

    public function DetalharGrupoTipoEventoMODEL(EventoVO $vo)
    {
        $sql = $this->conexao->prepare(EVENTO_SQL::DETALHAR_GRUPOS_TIPOS_EVENTO());
        $sql->bindValue(1, DOMINIO_TIPOS_EVENTO);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharItemTipoEventoMODEL(DominioVO $vo)
    {
        $sql = $this->conexao->prepare(EVENTO_SQL::DETALHAR_ITENS_TIPOS_EVENTO());

        $sql->bindValue(1, $vo->getDominioGrupoIdDominioItem());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharPacienteEventoMODEL(EventoVO $vo)
    {
        $sql = $this->conexao->prepare(EVENTO_SQL::DETALHAR_PACIENTE_EVENTO());

        $i = 1;

        $sql->bindValue($i++, ITEM_PESSOA_TIPO_PACIENTE);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharPessoaEventoMODEL(EventoVO $vo)
    {
        $sql = $this->conexao->prepare(EVENTO_SQL::DETALHAR_PESSOA_EVENTO());

        $i = 1;

        $sql->bindValue($i++, ITEM_PESSOA_TIPO_PACIENTE);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharPapelDesignadoPessoaMODEL(EventoVO $vo)
    {
        $sql = $this->conexao->prepare(EVENTO_SQL::PAPEL_DESIGNADO_PESSOA_EVENTO());

        $sql->bindValue(1, DOMINIO_GRUPO_PAPEL_DESIGNADO);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharTipoFrequenciaMODEL(EventoVO $vo)
    {
        $sql = $this->conexao->prepare(EVENTO_SQL::DETALHAR_TIPO_FREQUENCIA_EVENTO());

        $sql->bindValue(1, DOMINIO_GRUPO_FREQUENCIA_EVENTO);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharMotivoCancelamentoMODEL(EventoVO $vo)
    {
        $sql = $this->conexao->prepare(EVENTO_SQL::DETALHAR_MOTIVO_CANCELAMENTO_EVENTO());

        $sql->bindValue(1, GRUPO_MOTIVO_CANCELAMENTO);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharStatusPresencaEventoMODEL(EventoVO $vo)
    {
        $sql = $this->conexao->prepare(EVENTO_SQL::DETALHAR_STATUS_PRESENCA_EVENTO());

        $sql->bindValue(1, DOMINIO_GRUPO_PRESENCA_EVENTO);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    //--- conflito de horário

    public function ValidarConflitoHorarioMODEL(EventoVO $voEvento, int $idEventoIgnorar = 0)
    {
        $idsPacientes = $voEvento->getPacienteIdEventoPaciente() ?: [];
        $idsPessoas   = $voEvento->getPessoaIdEventoPessoa() ?: [];

        // Se não tem ninguém vinculado, não há o que checar (regra do Local foi ignorada)
        if (empty($idsPacientes) && empty($idsPessoas)) return false;

        // Gera as ocorrências (se for série) ou pega a única data
        if ($voEvento->getFrequenciaIdEventoSerie() !== null) {
            $ocorrencias = $this->GerarOcorrenciasEventoMODEL($voEvento);
            if ($ocorrencias === null || empty($ocorrencias)) return false; // Deixa o ValidarSerie cuidar desse erro
        } else {
            $ocorrencias = [new DateTimeImmutable($voEvento->getDataInicioEvento())];
        }

        // Calcula a duração para manter a mesma em cada ocorrência
        $inicioOriginal = new DateTimeImmutable($voEvento->getDataInicioEvento());
        $fimOriginal    = new DateTimeImmutable($voEvento->getDataFimEvento());
        $duracaoSeg     = $fimOriginal->getTimestamp() - $inicioOriginal->getTimestamp();

        // Monta os filtros IN dinamicamente
        $condicoes = [];
        $binds     = [];

        if (!empty($idsPacientes)) {
            $ph = implode(',', array_fill(0, count($idsPacientes), '?'));
            $condicoes[] = "ep.paciente_id_evento_paciente IN ($ph)";
            foreach ($idsPacientes as $id) $binds[] = $id;
        }

        if (!empty($idsPessoas)) {
            $ph = implode(',', array_fill(0, count($idsPessoas), '?'));
            $condicoes[] = "epe.pessoa_id_evento_pessoa IN ($ph)";
            foreach ($idsPessoas as $id) $binds[] = $id;
        }

        $filtroIds = " AND (" . implode(" OR ", $condicoes) . ") ";

        $sqlBase = EVENTO_SQL::VALIDAR_CONFLITO_HORARIO() . $filtroIds;
        $stmt = $this->conexao->prepare($sqlBase);

        // Roda a query para cada ocorrência (se a série tiver 10 dias, roda 10 vezes)
        foreach ($ocorrencias as $dataInicioOcorrencia) {
            $dataInicioStr = $dataInicioOcorrencia->format('Y-m-d H:i:s');
            $dataFimStr    = $dataInicioOcorrencia->modify("+{$duracaoSeg} seconds")->format('Y-m-d H:i:s');

            $i = 1;
            $stmt->bindValue($i++, $idEventoIgnorar); // Ignora o próprio evento na edição
            $stmt->bindValue($i++, $dataFimStr);      // e.data_inicio < novo_fim
            $stmt->bindValue($i++, $dataInicioStr);   // e.data_fim > novo_inicio

            foreach ($binds as $bind) {
                $stmt->bindValue($i++, $bind);
            }

            $stmt->execute();

            // Se achou pelo menos 1 conflito em qualquer dia da série, já bloqueia tudo
            if ((int) $stmt->fetchColumn() > 0) {
                return true;
            }
        }

        return false;
    }


    //#endregion

}
