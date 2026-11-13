<?php
//esse recurso faz para o API, o papel que o dataview faz para o MVC
namespace Src\Resource\api\Classe;

use Src\Resource\api\Classe\ApiRequest;
use Src\VO\MedicamentoVO;
use Src\VO\MedicamentoComposicaoVO;
use Src\VO\ReceitaMedicaVO;
use Src\VO\AprazamentoVO;
use Src\VO\AprazamentoEstoqueMedicamentoVO;
use Src\VO\EstoqueMedicamentoVO;
use Src\Controller\FarmaceuticoCTRL;
use Src\VO\ReceitaItemVO;
use Src\_Public\Util;
use Src\VO\OutrosMovMedicamentoVO;

//---------------------CONFIGURANDO A CLASSE------------------------//
//herdar a classe criada com a ApiRequest e criar os recursos.
class FarmaceuticoEndPoint extends ApiRequest
{
    private $ctrl_user;

    public function __construct()
    {
        $this->ctrl_user = new FarmaceuticoCTRL;
    }

    //vai guardar o n1, n2, endpoint... todo pacote de informação que o cliente vai passar
    //propriedade que vai receber o 
    private $params;

    //receber os dados vindo do Request
    public function AddParameters($p)
    {
        $this->params = $p;
    }

    //verifica se existe o endpoint dentro daquela classe
    //checar se o endpoint é válido
    public function CheckEndPoint($endpoint)
    {
        //função dentro de uma classe, a nomenclatura é method
        return method_exists($this, $endpoint);
    }


    //--------------------------------------- INICIANDO OBJETOS DE NEGÓCIO


    //#region CADASTRO_MEDICAMENTO

    public function CadastrarMedicamentoAPI()
    {
        $vo = new MedicamentoVO();

        $vo->setCriadoPorUsuarioIdMedicamento(Util::CodigoLogado());
        $vo->setNomeMedicamento($this->params['nome_medicamento']);
        $vo->setValorReferenciaMedicamento($this->params['valor_referencia_medicamento']);
        $vo->setTipoMedicamentoIdMedicamento($this->params['id_tipo_medicamento']);
        $vo->setMedicamentoControlado($this->params['medicamento_controlado']);
        $vo->setNivelControleMedicamentoIdMedicamento($this->params['id_nivel_controle_medicamento']);
        $vo->setUndBaseEstoqueIdMedicamento($this->params['id_und_base_estoque_medicamento']);

        // Monta o array de VOs filhas (Composicao)
        $listaComposicoes = [];

        if (isset($this->params['composicoes']) && is_array($this->params['composicoes'])) {
            foreach ($this->params['composicoes'] as $item) {
                $compVO = new MedicamentoComposicaoVO();
                $compVO->setPrincipioAtivoIdMedicamentoComposicao($item['principio_ativo_id']);
                $compVO->setQtdMedicamentoComposicao($item['qtd']);
                $compVO->setUndMedidaConcentracaoIdMedicamentoComposicao($item['und_medida_id']);

                $listaComposicoes[] = $compVO;
            }
        }
        $vo->setComposicoes($listaComposicoes);

        return $this->ctrl_user->CadastrarMedicamentoCTRL($vo);
    }

    public function ConsultarMedicamentoAPI()
    {
        //Nesse caso, vou usar as VO de conta bancaria para pesquisar na tabela DOminiio Item, e vou manter esse padrão
        $vo = new MedicamentoVO();

        $vo->setTipoMedicamentoIdMedicamento(ID_TIPO_MEDICAMENTO);
        $vo->setNivelControleMedicamentoIdMedicamento(ID_NIVEL_CONTROLE_MEDICAMENTO);

        return $this->ctrl_user->ConsultarMedicamentoCTRL($vo);
    }

    public function AlterarMedicamentoAPI()
    {
        $vo = new MedicamentoVO();

        $vo->setId($this->params['id_medicamento']);
        $vo->setAtualizadoPorUsuarioIdMedicamento(Util::CodigoLogado());
        $vo->setNomeMedicamento($this->params['alterar_nome_medicamento']);
        $vo->setValorReferenciaMedicamento($this->params['alterar_valor_referencia_medicamento']);
        $vo->setTipoMedicamentoIdMedicamento($this->params['alterar_id_tipo_medicamento']);
        $vo->setMedicamentoControlado($this->params['alterar_medicamento_controlado']);
        $vo->setNivelControleMedicamentoIdMedicamento($this->params['alterar_id_nivel_controle_medicamento']);
        $vo->setUndBaseEstoqueIdMedicamento($this->params['alterar_id_und_base_estoque_medicamento']);

        $listaComposicoes = [];
        if (isset($this->params['composicoes']) && is_array($this->params['composicoes'])) {

            foreach ($this->params['composicoes'] as $item) {

                $compVO = new MedicamentoComposicaoVO();

                $compVO->setPrincipioAtivoIdMedicamentoComposicao($item['principio_ativo_id']);
                $compVO->setQtdMedicamentoComposicao($item['qtd']);
                $compVO->setUndMedidaConcentracaoIdMedicamentoComposicao($item['und_medida_id']);

                $listaComposicoes[] = $compVO;
            }
        }
        $vo->setComposicoes($listaComposicoes);

        return $this->ctrl_user->AlterarMedicamentoCTRL($vo);
    }


    public function ExcluirMedicamentoAPI()
    {
        $vo = new MedicamentoVO();

        $vo->setId($this->params['id_medicamento']);

        return $this->ctrl_user->ExcluirMedicamentoCTRL($vo);
    }

    public function FiltrarMedicamentoAPI()
    {
        $vo = new MedicamentoVO();

        $vo->setNomeMedicamento($this->params['nome_medicamento']);

        return $this->ctrl_user->FiltrarMedicamentoCTRL($vo);
    }

    //---------- APOIO

    public function DetalharComposicaoMedicamentoAPI()
    {
        $vo = new MedicamentoVO();

        return $this->ctrl_user->DetalharComposicaoMedicamentoCTRL($vo);
    }


    public function DetalharUnidadeMedidaConcentracaoMedicamentoAPI()
    {
        $vo = new MedicamentoVO();

        $vo->setUndMedidaConcentracaoIdMedicamento(GRUPO_UND_MEDIDA_CONCENTRACAO_MEDICAMENTO);

        return $this->ctrl_user->DetalharUnidadeMedidaConcentracaoMedicamentoCTRL($vo);
    }


    public function DetalharUnidadeBaseEstoqueIdMedicamentoAPI()
    {
        $vo = new MedicamentoVO();

        $vo->setUndBaseEstoqueIdMedicamento(GRUPO_UND_BASE_ESTOQUE_MEDICAMENTO);

        return $this->ctrl_user->DetalharUnidadeBaseEstoqueIdMedicamentoCTRL($vo);
    }


    public function DetalharTipoMedicamentoAPI()
    {
        $vo = new MedicamentoVO();

        $vo->setTipoMedicamentoIdMedicamento($this->params['id_tipo_medicamento']);

        return $this->ctrl_user->DetalharTipoMedicamentoCTRL($vo);
    }

    public function DetalharNivelControleMedicamentoAPI()
    {
        $vo = new MedicamentoVO();

        $vo->setNivelControleMedicamentoIdMedicamento($this->params['id_nivel_controle_medicamento']);

        return $this->ctrl_user->DetalharNivelControleMedicamentoCTRL($vo);
    }

    public function VerificarNomeMedicamentoAPI()
    {
        $vo = new MedicamentoVO();

        $vo->setNomeMedicamento($this->params['nome_medicamento']);

        return $this->ctrl_user->VerificarNomeMedicamentoCTRL($vo);
    }

    //#endegion 



    //#region RECEITA MÉDICA

    public function CadastrarReceitaMedicaAPI()
    {
        $vo = new ReceitaMedicaVO();

        $vo->setCriadoPorUsuarioIdReceita(Util::CodigoLogado());
        $vo->setTipoReceitaIdReceita($this->params['tipo_receita_id_receita']);
        $vo->setPacienteIdReceita($this->params['paciente_id_receita']);
        $vo->setPessoaMedicoIdReceita($this->params['pessoa_medico_id_receita']);
        $vo->setDataEmissaoReceita($this->params['data_emissao_receita']);
        $vo->setDataVencimentoReceita($this->params['data_vencimento_receita']);
        $vo->setNumNotificacaoReceita($this->params['num_notificacao_receita']);

        return $this->ctrl_user->CadastrarReceitaMedicaCTRL($vo);
    }

    public function ConsultarReceitaMedicaAPI()
    {
        //Nesse caso, vou usar as VO de conta bancaria para pesquisar na tabela DOminiio Item, e vou manter esse padrão
        $vo = new ReceitaMedicaVO();

        $vo->setTipoReceitaIdReceita($this->params['tipo_receita_id_receita']);
        //$vo->setPessoaMedicoIdReceita($this->params['pessoa_medico_id_receita']);

        return $this->ctrl_user->ConsultarReceitaMedicaCTRL($vo);
    }

    public function AlterarReceitaMedicaAPI()
    {
        $vo = new ReceitaMedicaVO();

        $vo->setAtualizadoPorUsuarioIdReceita(Util::CodigoLogado());
        $vo->setTipoReceitaIdReceita($this->params['alterar_tipo_receita_id_receita']);
        $vo->setPacienteIdReceita($this->params['alterar_paciente_id_receita']);
        $vo->setPessoaMedicoIdReceita($this->params['alterar_pessoa_medico_id_receita']);
        $vo->setDataEmissaoReceita($this->params['alterar_data_emissao_receita']);
        $vo->setDataVencimentoReceita($this->params['alterar_data_vencimento_receita']);
        $vo->setNumNotificacaoReceita($this->params['alterar_num_notificacao_receita']);

        $vo->setIdReceita($this->params['id_receita_medica']);

        return $this->ctrl_user->AlterarReceitaMedicaCTRL($vo);
    }

    public function ExcluirReceitaMedicaAPI()
    {
        $vo = new ReceitaMedicaVO();

        $vo->setIdReceita($this->params['id_excluir_receita_medica']);

        return $this->ctrl_user->ExcluirReceitaMedicaCTRL($vo);
    }

    public function FiltrarReceitaMedicaAPI()
    {
        $vo = new ReceitaMedicaVO();

        //$vo->setTipoReceitaIdReceita($this->params['tipo_receita_id_receita']);
        //$vo->setPessoaMedicoIdReceita($this->params['pessoa_medico_id_receita']);
        $vo->setNomePaciente($this->params['nome_paciente']);

        return $this->ctrl_user->FiltrarReceitaMedicaCTRL($vo);
    }

    //---------- APOIO

    public function DetalharPacienteReceitaMedicaAPI()
    {
        $vo = new ReceitaMedicaVO();

        $vo->setTipoPessoaIdPessoa(ITEM_PESSOA_TIPO_PACIENTE);

        return $this->ctrl_user->DetalharPacienteReceitaMedicaCTRL($vo);
    }

    public function DetalharMedicoReceitaMedicaAPI()
    {
        $vo = new ReceitaMedicaVO();

        $vo->setPessoaMedicoIdReceita($this->params['pessoa_medico_id_receita']);

        return $this->ctrl_user->DetalharMedicoReceitaMedicaCTRL($vo);
    }

    public function DetalharTipoReceitaMedicaAPI()
    {
        $vo = new ReceitaMedicaVO();

        $vo->setTipoReceitaIdReceita($this->params['tipo_receita_id_receita']);

        return $this->ctrl_user->DetalharTipoReceitaMedicaCTRL($vo);
    }

    //#endegion


    //#region RECEITA MÉDICA ITEM

    private function ParamOuNulo(string $chave)
    {
        if (!isset($this->params[$chave]))
            return null;

        $valor = $this->params[$chave];

        if (is_string($valor))
            $valor = trim($valor);

        return $valor === '' ? null : $valor;
    }

    private function ParamListaOuVazia(string $chave): array
    {
        $lista = $this->params[$chave] ?? [];

        if (!is_array($lista))
            return [];

        return array_values(array_filter(
            array_map(fn($v) => trim((string) $v), $lista),
            fn($v) => $v !== ''
        ));
    }

    public function CadastrarReceitaItemAprazamentoAPI()
    {
        $vo = new AprazamentoVO();

        //receita_item
        $vo->setCriadoPorUsuarioIdReceitaItem(Util::CodigoLogado());
        $vo->setReceitaIdReceitaItem($this->ParamOuNulo('receita_id_receita_item'));
        $vo->setMedicamentoIdReceitaItem($this->ParamOuNulo('medicamento_id_receita_item'));
        $vo->setQtdReceitaItem($this->ParamOuNulo('qtd_receita_item'));
        $vo->setDataInicioTratamentoReceitaItem($this->ParamOuNulo('data_inicio_tratamento_receita_item'));
        $vo->setDataFimTratamentoReceitaItem($this->ParamOuNulo('data_fim_tratamento_receita_item'));
        $vo->setIntervaloMinutoReceitaItem($this->ParamOuNulo('intervalo_minuto_receita_item'));
        $vo->setPrimeiraHoraReceitaItem($this->ParamOuNulo('primeira_hora_receita_item'));

        //SOS/ACM
        $vo->setIntervaloMinimoMinutoReceitaItem($this->ParamOuNulo('intervalo_minimo_minuto_receita_item'));
        $vo->setQtdMaximaReceitaItem($this->ParamOuNulo('qtd_maxima_dia_receita_item'));
        $vo->setCriterioUsoReceitaItem($this->ParamOuNulo('criterio_uso_receita_item'));

        //CONTÍNUO
        $vo->setDuracaoMinutoReceitaItem($this->ParamOuNulo('duracao_minuto_receita_item'));

        //IRREGULAR
        $vo->setDataAdministracaoIrregularAprazamento($this->ParamListaOuVazia('horarios_irregulares_aprazamento'));

        //aprazamento
        $vo->setCriadoPorUsuarioIdAprazamento(Util::CodigoLogado());

        $vo->setTipoAprazamentoIdAprazamento($this->ParamOuNulo('tipo_aprazamento_id_aprazamento'));
        $vo->setDoseAtaqueAprazamento($this->ParamOuNulo('dose_ataque_aprazamento'));
        $vo->setDataAdministracaoRealAprazamento($this->ParamOuNulo('data_adm_real_aprazamento'));
        $vo->setDataRecusaRealAprazamento($this->ParamOuNulo('data_recusa_real_aprazamento'));
        $vo->setDoseRealAprazamento($this->ParamOuNulo('dose_real_aprazamento'));
        $vo->setObsGeralAprazamento($this->ParamOuNulo('obs_geral_aprazamento'));

        return $this->ctrl_user->CadastrarReceitaItemAprazamentoCTRL($vo);
    }

    //CONSULTAR receita_item
    public function ConsultarReceitaItemAPI()
    {
        //Nesse caso, vou usar as VO de conta bancaria para pesquisar na tabela DOminiio Item, e vou manter esse padrão
        $vo = new ReceitaItemVO();
        /*
        $vo->setPacienteIdReceita((int)($this->params['paciente_id'] ?? 0));
        $vo->setIdReceitaItem((int)($this->params['receita_id'] ?? 0));
*/
        return $this->ctrl_user->ConsultarReceitaItemCTRL($vo);
    }

    //CONSULTAR aprazamento
    public function ConsultarAprazamentoAPI()
    {
        //Nesse caso, vou usar as VO de conta bancaria para pesquisar na tabela DOminiio Item, e vou manter esse padrão
        $vo = new AprazamentoVO();

        //$vo->setTipoAprazamentoIdAprazamento($this->params[GRUPO_TIPO_APRAZAMENTO]);
        //$vo->setTipoIntervaloIdAprazamento($this->params[GRUPO_TIPO_INTERVALO]);
        //$vo->setPessoaMedicoIdReceita($this->params['pessoa_medico_id_receita']);

        return $this->ctrl_user->ConsultarAprazamentoCTRL($vo);
    }


    public function ListarGradeAprazamentoAPI()
    {
        $vo = new AprazamentoVO();
        $vo->setReceitaItemIdAprazamento($this->params['id_receita_item']);

        return $this->ctrl_user->ListarGradeAprazamentoCTRL($vo);
    }

    //ALTERAR receita_item + aprazamento
    public function AlterarReceitaItemAprazamentoAPI()
    {
        $vo = new AprazamentoVO();

        // item
        $vo->setIdReceitaItem($this->params['id_receita_item']);
        $vo->setAtualizadoPorUsuarioIdReceitaItem(Util::CodigoLogado());

        $vo->setQtdReceitaItem($this->ParamOuNulo('alterar_qtd_receita_item'));
        $vo->setDataInicioTratamentoReceitaItem($this->ParamOuNulo('alterar_data_inicio_tratamento_receita_item'));
        $vo->setDataFimTratamentoReceitaItem($this->ParamOuNulo('alterar_data_fim_tratamento_receita_item'));
        $vo->setIntervaloMinutoReceitaItem($this->ParamOuNulo('alterar_intervalo_minuto_receita_item'));
        $vo->setIntervaloMinimoMinutoReceitaItem($this->ParamOuNulo('alterar_intervalo_minimo_minuto_receita_item'));
        $vo->setPrimeiraHoraReceitaItem($this->ParamOuNulo('alterar_primeira_hora_receita_item'));
        $vo->setQtdMaximaReceitaItem($this->ParamOuNulo('alterar_qtd_maxima_dia_receita_item'));
        $vo->setCriterioUsoReceitaItem($this->ParamOuNulo('alterar_criterio_uso_receita_item'));
        $vo->setDuracaoMinutoReceitaItem($this->ParamOuNulo('alterar_duracao_minuto_receita_item'));

        $vo->setMedicamentoIdReceitaItem(null);

        // tipo: vem só para a CTRL validar por tipo; o Model usa o do banco
        $vo->setTipoAprazamentoIdAprazamento($this->params['alterar_tipo_aprazamento_id_aprazamento']);

        // doses geradas na regeneração
        $vo->setAtualizadoPorUsuarioIdAprazamento(Util::CodigoLogado());
        $vo->setDoseAtaqueAprazamento($this->ParamOuNulo('alterar_dose_ataque_aprazamento'));
        $vo->setDataAdministracaoIrregularAprazamento($this->ParamOuNulo('alterar_data_adm_irregular_aprazamento')); // copie o nome do campo do cadastro

        // necessário para gerar as doses (a edição recria a grade)
        $vo->setCriadoPorUsuarioIdAprazamento(Util::CodigoLogado());

        // as doses nascem pendentes: sem administração, recusa nem observação
        $vo->setDataAdministracaoRealAprazamento(null);
        $vo->setDataRecusaRealAprazamento(null);
        $vo->setDoseRealAprazamento(null);
        $vo->setObsGeralAprazamento(null);

        return $this->ctrl_user->AlterarReceitaItemAprazamentoCTRL($vo);
    }


    public function AdministrarAprazamentoAPI()
    {
        $vo = new AprazamentoEstoqueMedicamentoVO();
        $usuario = Util::CodigoLogado();

        $vo->setIdAprazamento($this->ParamOuNulo('baixa_id_aprazamento'));
        $vo->setIdReceitaItem($this->ParamOuNulo('baixa_id_receita_item'));

        $dose = $this->ParamOuNulo('baixa_qtd_administrada');
        $vo->setDoseRealAprazamento($dose);
        $vo->setQtdConsumidaAprazamentoEstoqueMedicamento($dose);
        $vo->setObsGeralAprazamento($this->ParamOuNulo('baixa_observacao'));

        // data/hora e responsável definidos pelo servidor
        $vo->setDataAdministracaoRealAprazamento(Util::DataHoraAtualBanco());

        //justificativa de atraso ou adiantamento
        $vo->setJustificativaBaixaForaHorarioIdAprazamento($this->ParamOuNulo('baixa_justificativa_id'));

        $vo->setCriadoPorUsuarioIdAprazamento($usuario);
        $vo->setAtualizadoPorUsuarioIdAprazamento($usuario);
        $vo->setAdministracaoUsuarioIdAprazamento($usuario);

        // a caixa da cascata entra no passo das regras; até lá, vem sempre falso
        $vo->setCascatearProximasDoses(
            filter_var($this->params['baixa_cascatear'] ?? false, FILTER_VALIDATE_BOOLEAN)
        );

        return $this->ctrl_user->AdministrarAprazamentoCTRL($vo);
    }




    //processo de excluir
    public function ExcluirReceitaItemAprazamentoAPI()
    {
        $vo = new ReceitaItemVO();
        $vo->setIdReceitaItem((int)$this->params['id_receita_item']);
        // Opcional: $vo->setAtualizadoPorUsuarioIdReceitaItem(Util::CodigoLogado());

        return $this->ctrl_user->ExcluirReceitaItemCTRL($vo);
    }

    //RECUSA/ NÃO ADM MEDICAMENTO
    public function ConfirmarNaoAdministrarAprazamentoAPI()
    {
        $vo = new AprazamentoVO();
        $usuario = Util::CodigoLogado();

        $vo->setIdAprazamento($this->ParamOuNulo('recusa_id_aprazamento'));
        $vo->setMotivoNaoAdministracaoIdAprazamento($this->ParamOuNulo('recusa_motivo_id'));
        $vo->setObsGeralAprazamento($this->ParamOuNulo('recusa_observacao'));

        $vo->setDataRecusaRealAprazamento(Util::DataHoraAtualBanco());
        $vo->setAdministracaoUsuarioIdAprazamento($usuario);
        $vo->setAtualizadoPorUsuarioIdAprazamento($usuario);

        return $this->ctrl_user->NaoAdministrarAprazamentoCTRL($vo);
    }

    /*
    public function RecusarAprazamentoAPI()
    {
        $vo = new AprazamentoVO();

        $vo->setIdAprazamento($this->params['id_aprazamento']);
        $vo->setDataRecusaRealAprazamento($this->params['data_recusa_real_aprazamento']);
        $vo->setObsGeralAprazamento($this->params['obs_geral_aprazamento']); // motivo da recusa

        return $this->ctrl_user->RecusarAprazamentoCTRL($vo);
    }*/

    public function SuspenderReceitaItemAPI()
    {
        $vo = new ReceitaItemVO();

        $vo->setIdReceitaItem($this->params['id_receita_item']);
        $vo->setMotivoSuspensaoIdReceitaItem($this->params['motivo_suspensao_id']);
        $vo->setMotivoSuspensaoReceitaItem($this->params['observacao']);


        return $this->ctrl_user->SuspenderReceitaItemCTRL($vo);
    }


    public function EstornarAdministracaoAprazamentoAPI()
    {
        $vo = new AprazamentoVO();

        // Dados da requisição
        $vo->setIdAprazamento($this->params['id_aprazamento']);
        $vo->setMotivoEstornoIdAprazamento($this->params['motivo_estorno_id']); // Novo: ID do domínio (ex: 211)

        // Dados de sistema (Auditoria)
        $vo->setUsuarioEstornoAprazamento(Util::Codigologado());
        $vo->setDataEstornoAprazamento(Util::DataHoraAtualBanco());

        // Mantive a obs caso você queira guardar um texto extra
        if (isset($this->params['obs_geral'])) {
            $vo->setObsGeralAprazamento($this->params['obs_geral']);
        }

        return $this->ctrl_user->EstornarAdministracaoAprazamentoCTRL($vo);
    }


    public function VisualizarReceitaItemAPI()
    {
        $vo = new AprazamentoVO();
        $vo->setIdReceitaItem($this->params['id_receita_item']);
        return $this->ctrl_user->DetalharReceitaItemCTRL($vo);
    }

    public function VisualizarDoseAprazamentoAPI()
    {
        $vo = new AprazamentoVO();
        $vo->setIdAprazamento($this->params['id_aprazamento']);
        return $this->ctrl_user->DetalharDoseAprazamentoCTRL($vo);
    }



    public function DetalharReceitaMedicaAPI()
    {
        $vo = new AprazamentoVO();

        return $this->ctrl_user->DetalharReceitaCTRL($vo);
    }

    public function VerificarNomeMedicamentoAlocadoAPI()
    {
        $vo = new AprazamentoVO();

        $vo->setReceitaIdReceitaItem($this->params['receita_id_receita_item']);
        $vo->setMedicamentoIdReceitaItem($this->params['medicamento_id_receita_item']);

        return $this->ctrl_user->VerificarNomeMedicamentoAlocadoCTRL($vo);
    }

    public function ListarMedicamentoNaoVencidoAPI()
    {
        $vo = new AprazamentoVO();
        /*
        $vo->setReceitaIdReceitaItem($this->params['receita_id_receita_item']);
        $vo->setMedicamentoIdReceitaItem($this->params['medicamento_id_receita_item']);
        */
        return $this->ctrl_user->ListarMedicamentoNaoVencidoCTRL($vo);
    }

    public function DetalharTipoAprazamentoAPI()
    {
        return $this->ctrl_user->DetalharTipoAprazamentoCTRL(new AprazamentoVO());
    }

    public function DetalharJustificativaBaixaForaHorarioIdAprazamentoAPI()
    {
        return $this->ctrl_user->DetalharJustificativaBaixaForaHorarioIdAprazamentoCTRL(new AprazamentoVO());
    }

    public function DetalharMotivoNaoAdministrarAprazamentoAPI()
    {
        return $this->ctrl_user->DetalharMotivoNaoAdmIdAprazamentoCTRL(new AprazamentoVO());
    }


    public function DetalharMotivoEstornoIdAprazamentoAPI()
    {
        return $this->ctrl_user->DetalharMotivoEstornoIdAprazamentoCTRL(new AprazamentoVO());
    }

    public function DetalharMotivoSuspensaoIdAprazamentoAPI()
    {
        return $this->ctrl_user->DetalharMotivoSuspensaoIdAprazamentoCTRL(new AprazamentoVO());
    }

    //#endegion




    //#region ENTRADA_ESTOQUE_MEDICAMENTO

    public function InserirEntradaMedicamentoAPI()
    {
        $vo = new EstoqueMedicamentoVO();

        $qtdEmbalagem = (int) $this->params['qtd_embalagem_estoque_medicamento'];
        $undPorEmbalagem = (float) $this->params['und_por_embalagem_estoque_medicamento'];

        $vo->setCriadoPorUsuarioIdEstoqueMedicamento(Util::CodigoLogado());

        $vo->setMedicamentoIdEstoqueMedicamento($this->params['medicamento_id_estoque_medicamento']);
        $vo->setLoteEstoqueMedicamento($this->params['lote_identificacao_estoque_medicamento']);
        $vo->setOrigemMovMedicamentoIdEstoqueMedicamento($this->params['origem_mov_medicamento_id_estoque_medicamento']);

        $vo->setQtdEmbalagemEstoqueMedicamento($qtdEmbalagem);
        $vo->setQtdInicialEstoqueMedicamento(round($qtdEmbalagem * $undPorEmbalagem, 2));

        $vo->setDataVencimentoEstoqueMedicamento($this->params['data_vencimento_estoque_medicamento']);
        $vo->SetDataFabricacaoEstoqueMedicamento($this->params['data_fabricacao_estoque_medicamento']);


        //$vo->setDataFabricacaoEstoqueMedicamento(!empty($this->params['data_fabricacao_estoque_medicamento']) ? $this->params['data_fabricacao_estoque_medicamento'] : null);
        $vo->setMovFinanceiraIdEstoqueMedicamento(!empty($this->params['mov_financeira_id_estoque_medicamento']) ? (int) $this->params['mov_financeira_id_estoque_medicamento'] : null);
        $vo->setPacienteIdEstoqueMedicamento(!empty($this->params['paciente_id_estoque_medicamento']) ? (int) $this->params['paciente_id_estoque_medicamento'] : null);
        $vo->setValorFinanceiroTotalEntradaEstoqueMedicamento($this->params['valor_total_estimado_medicamento']);
        //$vo->setValorTotalEntradaEstoqueMedicamento(isset($this->params['valor_total_entrada_estoque_medicamento']) ? (int) $this->params['valor_total_entrada_estoque_medicamento'] : null);

        return $this->ctrl_user->InserirEntradaMedicamentoCTRL($vo);
    }



    public function ListarEstoqueMedicamentoAPI()
    {
        return $this->ctrl_user->ListarEstoqueMedicamentoCTRL();
    }


    public function ListarLotesPorMedicamentoAPI()
    {
        $vo = new EstoqueMedicamentoVO();

        $vo->setMedicamentoIdEstoqueMedicamento($this->params['medicamento_id_estoque_medicamento']);

        return $this->ctrl_user->ListarLotesPorMedicamentoCTRL($vo);
    }


    public function ExcluirEntradaMedicamentoAPI()
    {
        $vo = new EstoqueMedicamentoVO();

        $vo->setIdEstoqueMedicamento($this->params['excluir_id_entrada_medicamento']);

        return $this->ctrl_user->ExcluirEntradaMedicamentoCTRL($vo);
    }


    public function AlterarEntradaMedicamentoAPI()
    {
        $vo = new EstoqueMedicamentoVO();
        $vo->setAtualizadoPorUsuarioIdEstoqueMedicamento(Util::CodigoLogado());

        // Lendo os nomes exatos que o seu JS envia
        $vo->setIdEstoqueMedicamento((int) ($this->params['id_estoque_medicamento'] ?? 0));
        $vo->setLoteEstoqueMedicamento(($this->params['lote_identificacao_medicamento'] ?? ''));

        $vo->setDataFabricacaoEstoqueMedicamento(($this->params['data_fabricacao_medicamento'] ?? ''));
        $vo->setDataVencimentoEstoqueMedicamento(($this->params['data_vencimento_medicamento'] ?? ''));

        // Campos dinâmicos
        $vo->setMovFinanceiraIdEstoqueMedicamento(($this->params['id_movimentacao_financeira_medicamento'] ?? 0) ?: null);
        $vo->setPacienteIdEstoqueMedicamento(($this->params['id_paciente_medicamento'] ?? 0) ?: null);
        $vo->setValorFinanceiroTotalEntradaEstoqueMedicamento($this->params['valor_total_estimado_medicamento'] ?? null);

        return $this->ctrl_user->AlterarEntradaMedicamentoCTRL($vo);
    }



    public function AjustarSaldoLoteAPI()
    {

        $vo = new OutrosMovMedicamentoVO();

        $qtdAjsute = (float) $this->params['qtd_ajuste'];

        $vo->setTipoMovimentacaoIdOutrosMovMedicamento($this->params['tipo_movimentacao']);
        $vo->setQtdOutrosMovMedicamento($qtdAjsute);
        $vo->setMotivoIdOutrosMovMedicamento($this->params['justificativa_ajuste']);

        $vo->setEstoqueMedicamentoIdOutrosMovMedicamento($this->params['id_estoque_medicamento']);

        $vo->setUsuarioIdOutrosMovMedicamento(Util::CodigoLogado());

        $vo->setObsOutrosMovMedicamento($this->params['obs_ajuste']);

        return $this->ctrl_user->AjustarSaldoLoteCTRL($vo);
    }


    //--------apoio ao cadastro

    //---apoio a modal ajuste lotes

    public function DetalharJustificativaAjusteSaidaAPI()
    {
        $vo = new EstoqueMedicamentoVO();

        return $this->ctrl_user->DetalharJustificativaAjusteSaidaCTRL($vo);
    }

    public function DetalharJustificativaAjusteEntradaAPI()
    {
        $vo = new EstoqueMedicamentoVO();

        return $this->ctrl_user->DetalharJustificativaAjusteEntradaCTRL($vo);
    }



    // Endpoint: Carregar medicamentos no Select
    public function CarregarSelectMedicamentosAPI()
    {
        $vo = new EstoqueMedicamentoVO();

        return $this->ctrl_user->CarregarSelectMedicamentosCTRL($vo);
    }

    // Endpoint: Carregar os tipos de entrada da tb_dominio_item
    // Passe no Postman params: 'grupo_dominio_id' (ID do grupo ref. à Entrada de Medicamentos)
    public function CarregarSelectTipoEntradaMedicamentoAPI()
    {
        $vo = new EstoqueMedicamentoVO();

        $vo->setOrigemMovMedicamentoIdEstoqueMedicamento(GRUPO_TIPO_MOVIMENTACAO_MEDICAMENTO);

        return $this->ctrl_user->CarregarSelectTiposEntradaCTRL($vo);
    }

    // Endpoint: Carregar movimentações financeiras para compras
    public function CarregarSelectMovFinanceiraAPI()
    {
        $vo = new EstoqueMedicamentoVO();

        return $this->ctrl_user->CarregarSelectMovFinanceiraCTRL($vo);
    }

    public function DetalharPacienteEntradaMedicamentoAPI()
    {
        $vo = new ReceitaMedicaVO();

        $vo->setTipoPessoaIdPessoa(ITEM_PESSOA_TIPO_PACIENTE);

        return $this->ctrl_user->DetalharPacienteReceitaMedicaCTRL($vo);
    }

    //#endregion ENTRADA_ESTOQUE_MEDICAMENTO

}
