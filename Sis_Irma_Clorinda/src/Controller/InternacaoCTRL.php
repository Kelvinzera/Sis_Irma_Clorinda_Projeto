<?php

namespace Src\Controller;

use DateTime;
use Src\Model\InternacaoMODEL;
use Src\VO\InternacaoVO;

/**
 * Controller da Internação.
 * Só valida (obrigatórios, formato de data/hora) e repassa ao Model.
 * Regras que dependem do banco (paciente já internado, alta dupla) ficam no Model.
 */

class InternacaoCTRL
{
    private InternacaoMODEL $model;

    public function __construct()
    {
        $this->model = new InternacaoMODEL;
    }

    //#region INTERNAÇÃO

    public function CadastrarInternacaoCTRL(InternacaoVO $vo)
    {
        if (
            $this->idInvalido($vo->getPacienteIdInternacao())
            || $this->idInvalido($vo->getPessoaResponsavelIdInternacao())
            || $this->idInvalido($vo->getModalidadeInternacaoIdInternacao())
            || $this->idInvalido($vo->getMotivoEntradaIdInternacao())
            || $this->idInvalido($vo->getOrigemEncaminhamentoIdInternacao())
            || !$this->dataHoraValida($vo->getDataEntradaPacienteInternacao())
        ) {
            return INTERNACAO_DADOS_INVALIDOS;
        }

        return $this->model->CadastrarInternacaoMODEL($vo);
    }

    // UPDATE de alta: id, data de saída e motivo de saída são obrigatórios
    public function AtualizarInternacaoCTRL(InternacaoVO $vo)
    {
        if (
            $this->idInvalido($vo->getIdInternacao())
            || $this->idInvalido($vo->getMotivoSaidaIdInternacao())
            || !$this->dataHoraValida($vo->getDataSaidaPacienteInternacao())
        ) {
            return INTERNACAO_DADOS_INVALIDOS;
        }

        return $this->model->AtualizarInternacaoMODEL($vo);
    }

    /*
    public function DetalharInternacaoCTRL(InternacaoVO $vo)
    {
        if ($this->idInvalido($vo->getIdInternacao())) {
            return INTERNACAO_DADOS_INVALIDOS;
        }

        $internacao = $this->model->DetalharInternacaoMODEL($vo);

        if (is_array($internacao) && !$internacao) {
            return INTERNACAO_NAO_ENCONTRADA;
        }

        return $internacao;
    }
*/

    // Status 0 = todos os status
    public function ListarInternacoesCTRL(InternacaoVO $vo)
    {
        return $this->model->ListarInternacoesMODEL($vo);
    }


    public function CancelarInternacaoCTRL(InternacaoVO $vo)
    {
        if (
            $this->idInvalido($vo->getIdInternacao())
            || $this->idInvalido($vo->getMotivoSaidaIdInternacao())
            || !$this->dataHoraValida($vo->getDataSaidaPacienteInternacao())
        ) {
            return INTERNACAO_DADOS_INVALIDOS;
        }

        return $this->model->CancelarInternacaoMODEL($vo);
    }

    //#endregion INTERNAÇÃO

    //#region VALIDAÇÕES

    // Id vazio/não informado chega como 0
    private function idInvalido($valor): bool
    {
        return (int) $valor <= 0;
    }

    // Formato esperado: 2024-05-24 10:30:00
    private function dataHoraValida(string $valor): bool
    {
        $data = DateTime::createFromFormat('Y-m-d H:i:s', $valor);

        return $data !== false && $data->format('Y-m-d H:i:s') === $valor;
    }

    //#endregion VALIDAÇÕES


    //APOIO

    
    public function DetalharStatusInternacaoCTRL(InternacaoVO $vo)
    {
        return $this->model->DetalharStatusInternacaoMODEL($vo);
    }
    

    public function DetalharPacienteInternacaoCTRL(InternacaoVO $vo)
    {
        return $this->model->DetalharPacienteInternacaoMODEL($vo);
    }

    
    public function DetalharModalidadeInternacaoCTRL(InternacaoVO $vo)
    {
        return $this->model->DetalharModalidadeInternacaoMODEL($vo);
    }
    
    
    public function DetalharMotivoEntradaGatilhoInternacaoCTRL(InternacaoVO $vo)
    {
        return $this->model->DetalharMotivoEntradaGatilhoInternacaoMODEL($vo);
    }
    

    public function DetalharOrigemEncaminhamentoInternacaoCTRL(InternacaoVO $vo)
    {
        return $this->model->DetalharOrigemEncaminhamentoInternacaoMODEL($vo);
    }


}
