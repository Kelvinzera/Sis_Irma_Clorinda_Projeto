<?php

namespace Src\Controller;

use datetime;
use Src\_Public\Util;
use DateTimeImmutable;
use Src\Model\EventoMODEL;
use Src\VO\EventoVO;
use Src\VO\EventoPacienteVO;
use Src\VO\EventoPessoaVO;
use Src\VO\EventoSerieVO;
use Src\VO\DominioVO;

class EventoCTRL
{

    private EventoMODEL $model;

    public function __construct()
    {
        $this->model = new EventoMODEL;
    }

    //#region EVENTOS

    public function CadastrarEventoCTRL(EventoVO $voEvento): int
    {
        $model = new EventoModel(); // AJUSTE: como seu Controller instancia a Model

        $retorno = $this->ValidarDadosEventoCTRL($voEvento, $model);
        if ($retorno !== SUCESSO) return $retorno;

        if ($voEvento->getFrequenciaIdEventoSerie() !== null) {
            $retorno = $this->ValidarSerieEventoCTRL($voEvento, $model);
            if ($retorno !== SUCESSO) return $retorno;
        }

        // Validação de conflito (Paciente/Equipe)
        if ($model->ValidarConflitoHorarioMODEL($voEvento)) {
            return CONFLITO_HORARIO;
        }

        return $model->CadastrarEventoMODEL($voEvento) === 1
            ? SUCESSO
            : ERRO_TECNICO;
    }

    private function DataValidaCTRL(string $data, string $formato): bool
    {
        $d = DateTimeImmutable::createFromFormat($formato, $data);
        return $d !== false && $d->format($formato) === $data;
    }

    // ids inteiros positivos e sem repetição
    private function IdsValidosCTRL(array $ids): bool
    {
        foreach ($ids as $id) {
            if (!is_int($id) || $id <= 0) return false;
        }
        return count($ids) === count(array_unique($ids));
    }

    //---apoio a listagem de eventos

    public function ListarEventosIntervaloCTRL(EventoVO $voEvento)
    {
        $model = new EventoModel(); // AJUSTE: como seu Controller instancia a Model

        $inicio = $voEvento->getDataInicioEvento();
        $fim    = $voEvento->getDataFimEvento();

        if (
            !$this->DataValidaCTRL($inicio, 'Y-m-d H:i:s')
            || !$this->DataValidaCTRL($fim, 'Y-m-d H:i:s')
            || $fim <= $inicio
        ) {
            return PERIODO_INVALIDO;
        }

        $dias = (new DateTimeImmutable($inicio))->diff(new DateTimeImmutable($fim))->days;
        if ($dias > INTERVALO_MAXIMO_DIAS) {
            return PERIODO_INVALIDO;
        }

        // array de eventos, ou -1 em erro técnico (já registrado pelo Model)
        return $model->ListarEventosIntervaloMODEL($inicio, $fim);
    }

    public function BuscarEventoPorIdCTRL(EventoVO $voEvento)
    {
        $model = new EventoModel();

        if ($voEvento->getId() <= 0) {
            return EVENTO_NAO_ENCONTRADO;
        }

        $retorno = $model->BuscarEventoPorIdMODEL($voEvento->getId());

        if ($retorno === -1) return ERRO_TECNICO;
        if (empty($retorno)) return EVENTO_NAO_ENCONTRADO;

        return $retorno; // ['evento' => ..., 'pacientes' => ..., 'pessoas' => ...]
    }

    //---cancelamento

    public function CancelarEventoCTRL(EventoVO $voEvento): int
    {
        $model = new EventoModel(); // AJUSTE: como seu Controller instancia a Model

        // 1. ID e ESCOPO
        if ($voEvento->getId() <= 0) {
            return EVENTO_NAO_ENCONTRADO;
        }

        $escopo = $voEvento->getEscopoAlteracaoEvento();
        if ($escopo !== SOMENTE_ESTE && $escopo !== ESTE_E_SEGUINTES) {
            return ESCOPO_INVALIDO;
        }

        // 2. MOTIVO (formato)
        if ($voEvento->getMotivoCancelamentoIdEvento() <= 0) {
            return MOTIVO_CANCELAMENTO_INVALIDO;
        }

        // 3. EVENTO: existe, não está cancelado e ainda não foi realizado
        $evento = $model->BuscarEventoParaCancelamentoMODEL($voEvento->getId());
        if ($evento === -1)   return ERRO_TECNICO;
        if (empty($evento))   return EVENTO_NAO_ENCONTRADO;

        if ($evento['data_cancelamento_evento'] !== null) {
            return EVENTO_JA_CANCELADO;
        }

        // data do cancelamento vem definida pela API (servidor)
        if ($evento['data_fim_evento'] < $voEvento->getDataCancelamentoEvento()) {
            return EVENTO_JA_REALIZADO;
        }

        // 4. ESCOPO x SÉRIE: "esta e as seguintes" só existe para evento de série
        $idSerie = $evento['evento_serie_id_evento'];
        if ($escopo === ESTE_E_SEGUINTES && $idSerie === null) {
            return ESCOPO_INVALIDO;
        }

        // 5. MOTIVO existe no grupo de motivos de cancelamento
        $qtd = $model->ContarItensDominioNoGrupoMODEL(
            [$voEvento->getMotivoCancelamentoIdEvento()],
            GRUPO_MOTIVO_CANCELAMENTO
        );
        if ($qtd === -1) return ERRO_TECNICO;
        if ($qtd !== 1)  return MOTIVO_CANCELAMENTO_INVALIDO;

        // 6. Série e início de referência vêm do banco, nunca do front
        if ($escopo === ESTE_E_SEGUINTES) {
            $voEvento->setEventoSerieIdEvento((int) $idSerie);
            $voEvento->setDataInicioEvento($evento['data_inicio_evento']);
        }

        return $model->CancelarEventoMODEL($voEvento) === 1
            ? SUCESSO
            : ERRO_TECNICO;
    }


    public function RegistrarPresencaCTRL(EventoVO $voEvento): int
    {
        $model = new EventoModel(); // AJUSTE: como seu Controller instancia a Model

        // 1. FORMATO
        if ($voEvento->getId() <= 0) {
            return EVENTO_NAO_ENCONTRADO;
        }

        $idsPacientes = $voEvento->getPacienteIdEventoPaciente();
        if (empty($idsPacientes) || !$this->IdsValidosCTRL($idsPacientes)) {
            return PACIENTE_INVALIDO;
        }

        $presenca = $voEvento->getPresencaIdEventoPaciente();
        if ($presenca === null || $presenca <= 0) {
            return PRESENCA_INVALIDA;
        }

        // 2. EVENTO: existe, não está cancelado e já começou
        $evento = $model->BuscarEventoParaCancelamentoMODEL($voEvento->getId());
        if ($evento === -1)
            return ERRO_TECNICO;

        if (empty($evento))
            return EVENTO_NAO_ENCONTRADO;

        if ($evento['data_cancelamento_evento'] !== null) {
            return EVENTO_JA_CANCELADO;
        }

        if ($evento['data_inicio_evento'] > Util::DataHoraAtualBanco()) { // mesmo formato 'Y-m-d H:i:s'
            return EVENTO_NAO_INICIADO;
        }

        // 3. PACIENTES participam deste evento
        $qtd = $model->ContarPacientesNoEventoMODEL($voEvento->getId(), $idsPacientes);
        if ($qtd === -1) return ERRO_TECNICO;
        if ($qtd !== count($idsPacientes)) return PACIENTE_NAO_PARTICIPA;

        // 4. PRESENÇA existe no grupo de domínio
        $qtd = $model->ContarItensDominioNoGrupoMODEL([$presenca], GRUPO_PRESENCA);
        if ($qtd === -1) return ERRO_TECNICO;
        if ($qtd !== 1)  return PRESENCA_INVALIDA;

        return $model->RegistrarPresencaMODEL($voEvento) === 1
            ? SUCESSO
            : ERRO_TECNICO;
    }

    // Preparos e validações dos dados do evento (cadastro e edição). Devolve SUCESSO ou o código do erro.
    private function ValidarDadosEventoCTRL(EventoVO $voEvento, EventoModel $model): int
    {
        // Preparos
        $voEvento->setTituloEvento(trim($voEvento->getTituloEvento()));

        if ($voEvento->getDiaInteiroEvento() === 1) {
            $voEvento->setDataInicioEvento(substr($voEvento->getDataInicioEvento(), 0, 10) . ' 00:00:00');
            $voEvento->setDataFimEvento(substr($voEvento->getDataFimEvento(), 0, 10) . ' 23:59:59');
        }

        // 1. TÍTULO
        $titulo = $voEvento->getTituloEvento();
        if ($titulo === '' || mb_strlen($titulo) > 150) {
            return TITULO_INVALIDO;
        }

        // 3. PERÍODO
        $inicio = $voEvento->getDataInicioEvento();
        $fim    = $voEvento->getDataFimEvento();
        if (
            !$this->DataValidaCTRL($inicio, 'Y-m-d H:i:s')
            || !$this->DataValidaCTRL($fim, 'Y-m-d H:i:s')
            || $fim <= $inicio
        ) {
            return PERIODO_INVALIDO;
        }

        // 4. DIA INTEIRO
        if (!in_array($voEvento->getDiaInteiroEvento(), [0, 1], true)) {
            return DIA_INTEIRO_INVALIDO;
        }

        // 5. LOCAL
        $local = $voEvento->getLocalEvento();
        if ($local !== null && mb_strlen($local) > 45) {
            return LOCAL_INVALIDO;
        }

        // 7. PACIENTES (formato)
        $idsPacientes = $voEvento->getPacienteIdEventoPaciente();
        if (!$this->IdsValidosCTRL($idsPacientes)) {
            return PACIENTE_INVALIDO;
        }

        // 8 e 9. PESSOAS E PAPÉIS (formato)
        $idsPessoas = $voEvento->getPessoaIdEventoPessoa();
        $papeis     = $voEvento->getPapelDesignadoIdEventoPessoa();
        if (!$this->IdsValidosCTRL($idsPessoas)) {
            return PESSOA_INVALIDA;
        }
        if (
            count($papeis) !== count($idsPessoas)
            || array_filter($papeis, fn($p) => !is_int($p) || $p <= 0)
        ) {
            return PAPEL_INVALIDO;
        }

        // 2. TIPO (banco): existe no domínio de tipos e devolve o grupo (tipo pai)
        $idGrupoTipo = $model->BuscarGrupoDoTipoEventoMODEL($voEvento->getTipoEventoIdEvento(), DOMINIO_TIPOS_EVENTO);
        if ($idGrupoTipo === -1) return ERRO_TECNICO;
        if ($idGrupoTipo === 0)  return TIPO_INVALIDO;

        // 6. Tipos de grupos clínicos exigem ao menos um paciente
        if (in_array($idGrupoTipo, GRUPOS_EXIGEM_PACIENTE, true) && empty($idsPacientes)) {
            return PACIENTE_OBRIGATORIO;
        }

        // 7. PACIENTES existem
        if (!empty($idsPacientes)) {
            $qtd = $model->ContarPacientesExistentesMODEL($idsPacientes);
            if ($qtd === -1) return ERRO_TECNICO;
            if ($qtd !== count($idsPacientes)) return PACIENTE_INVALIDO;
        }

        if (!empty($idsPessoas)) {
            // 8. PESSOAS existem
            $qtd = $model->ContarPessoasExistentesMODEL($idsPessoas);
            if ($qtd === -1) return ERRO_TECNICO;
            if ($qtd !== count($idsPessoas)) return PESSOA_INVALIDA;

            // 9. PAPÉIS existem no grupo
            $papeisUnicos = array_values(array_unique($papeis));
            $qtd = $model->ContarItensDominioNoGrupoMODEL($papeisUnicos, DOMINIO_GRUPO_PAPEL_DESIGNADO); // AJUSTE: use a constante de grupo que você já definiu para papel
            if ($qtd === -1) return ERRO_TECNICO;
            if ($qtd !== count($papeisUnicos)) return PAPEL_INVALIDO;

            // 10. Paciente não entra como pessoa
            $qtd = $model->ContarPacientesExistentesMODEL($idsPessoas);
            if ($qtd === -1) return ERRO_TECNICO;
            if ($qtd > 0)    return PARTICIPANTE_DUPLICADO;
        }

        return SUCESSO;
    }

    // Validações da série (cadastro e edição "esta e as seguintes"). Também deriva da série os dados do evento.
    private function ValidarSerieEventoCTRL(EventoVO $voEvento, EventoModel $model): int
    {
        // Derivados do evento: a série nunca diverge dele
        $voEvento->setUsuarioIdEventoSerie($voEvento->getUsuarioIdEvento());
        $voEvento->setDataCriacaoEventoSerie($voEvento->getDataCriacaoEvento());
        $voEvento->setDataInicioEventoSerie(substr($voEvento->getDataInicioEvento(), 0, 10));

        // 12. INTERVALO
        if ($voEvento->getIntervaloEventoSerie() < 1) {
            return INTERVALO_INVALIDO;
        }

        // 13. DIAS DA SEMANA (só valem para semanal)
        if ($voEvento->getFrequenciaIdEventoSerie() === FREQUENCIA_SEMANAL) { // AJUSTE: suas constantes
            foreach ((array) $voEvento->getDiasSemanaEventoSerie() as $dia) {
                if (!is_int($dia) || $dia < SEGUNDA || $dia > DOMINGO) {
                    return DIA_SEMANA_INVALIDO;
                }
            }
        } else {
            $voEvento->setDiasSemanaEventoSerie(null);
        }

        // 14. DATA FIM da série
        $dataFimSerie = $voEvento->getDataFimEventoSerie();
        if (
            !$this->DataValidaCTRL($dataFimSerie, 'Y-m-d')
            || $dataFimSerie < $voEvento->getDataInicioEventoSerie()
        ) {
            return DATA_FIM_SERIE_INVALIDA;
        }

        // 11. FREQUÊNCIA existe no grupo
        $qtd = $model->ContarItensDominioNoGrupoMODEL([$voEvento->getFrequenciaIdEventoSerie()], DOMINIO_GRUPO_FREQUENCIA_EVENTO); // AJUSTE: grupo
        if ($qtd === -1) return ERRO_TECNICO;
        if ($qtd !== 1)  return FREQUENCIA_INVALIDA;

        // 15. LIMITE e LISTA VAZIA
        $ocorrencias = $model->GerarOcorrenciasEventoMODEL($voEvento);
        if ($ocorrencias === null) return LIMITE_OCORRENCIAS_EXCEDIDO;
        if (empty($ocorrencias))   return SERIE_SEM_OCORRENCIAS;

        return SUCESSO;
    }

    public function EditarEventoCTRL(EventoVO $voEvento): int
    {
        $model = new EventoModel();

        // 1. ID e ESCOPO
        if ($voEvento->getId() <= 0) {
            return EVENTO_NAO_ENCONTRADO;
        }

        $escopo = $voEvento->getEscopoAlteracaoEvento();
        if ($escopo !== SOMENTE_ESTE && $escopo !== ESTE_E_SEGUINTES) {
            return ESCOPO_INVALIDO;
        }

        // 2. EVENTO: existe, não está cancelado e ainda não começou
        $evento = $model->BuscarEventoParaCancelamentoMODEL($voEvento->getId());
        if ($evento === -1) return ERRO_TECNICO;
        if (empty($evento)) return EVENTO_NAO_ENCONTRADO;

        if ($evento['data_cancelamento_evento'] !== null) {
            return EVENTO_JA_CANCELADO;
        }

        // data da atualização vem definida pela API (servidor)
        if ($evento['data_inicio_evento'] <= $voEvento->getDataAtualizacaoEvento()) {
            return EVENTO_JA_INICIADO;
        }

        // 3. ESCOPO x SÉRIE
        $idSerie = $evento['evento_serie_id_evento'];
        if ($escopo === ESTE_E_SEGUINTES && $idSerie === null) {
            return ESCOPO_INVALIDO;
        }

        // 4. DADOS DO EVENTO (mesmas regras do cadastro)
        $retorno = $this->ValidarDadosEventoCTRL($voEvento, $model);
        if ($retorno !== SUCESSO) return $retorno;

        // 5. "ESTE E SEGUINTES": a nova série é obrigatória e não pode se sobrepor às anteriores
        if ($escopo === ESTE_E_SEGUINTES) {
            if ($voEvento->getFrequenciaIdEventoSerie() === null) {
                return FREQUENCIA_INVALIDA;
            }

            $retorno = $this->ValidarSerieEventoCTRL($voEvento, $model);
            if ($retorno !== SUCESSO) return $retorno;

            $fimAnterior = $model->BuscarFimOcorrenciaAnteriorMODEL((int) $idSerie, $evento['data_inicio_evento']);
            if ($fimAnterior === -1) return ERRO_TECNICO;
            if ($fimAnterior !== '' && $voEvento->getDataInicioEvento() <= $fimAnterior) {
                return PERIODO_SOBREPOE_SERIE;
            }
        }

        // Validação de conflito (Paciente/Equipe), ignorando o próprio evento
        if ($model->ValidarConflitoHorarioMODEL($voEvento, $voEvento->getId())) {
            return CONFLITO_HORARIO;
        }

        return $model->EditarEventoMODEL($voEvento) === 1
            ? SUCESSO
            : ERRO_TECNICO;
    }

    //---apoio ao cadastro


    public function DetalharGrupoTipoEventoCTRL(EventoVO $vo)
    {

        return $this->model->DetalharGrupoTipoEventoMODEL($vo);
    }

    public function DetalharItemTipoEventoCTRL(DominioVO $vo)
    {

        return $this->model->DetalharItemTipoEventoMODEL($vo);
    }


    public function DetalharPacienteEventoCTRL(EventoVO $vo)
    {

        return $this->model->DetalharPacienteEventoMODEL($vo);
    }

    public function DetalharPessoaEventoCTRL(EventoVO $vo)
    {

        return $this->model->DetalharPessoaEventoMODEL($vo);
    }

    public function DetalharPapelDesignadoPessoaCTRL(EventoVO $vo)
    {

        return $this->model->DetalharPapelDesignadoPessoaMODEL($vo);
    }

    public function DetalharTipoFrequenciaCTRL(EventoVO $vo)
    {

        return $this->model->DetalharTipoFrequenciaMODEL($vo);
    }

    public function DetalharMotivoCancelamentoCTRL(EventoVO $vo)
    {

        return $this->model->DetalharMotivoCancelamentoMODEL($vo);
    }

    public function DetalharStatusPresencaEventoCTRL(EventoVO $vo)
    {

        return $this->model->DetalharStatusPresencaEventoMODEL($vo);
    }



    //#endregion

}
