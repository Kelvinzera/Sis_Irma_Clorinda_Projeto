<?php

namespace Src\Model;

use Exception;
use PDO;
use Src\_Public\Util;
use Src\VO\ContaBancariaVO;
use Src\VO\CategoriaDespesaVO;
use Src\VO\CategoriaReceitaVO;
use Src\VO\CentroCustosVO;
use Src\VO\MovFinanceiraVO;
use Src\VO\FechamentoFinanceiroVO;
use Src\Model\SQL\Conexao;
use Src\Model\SQL\FINANCEIRO_SQL;
use Src\VO\FechamentoPeriodoVO;
use Src\VO\PlanoFinanceiroVO;
use Src\VO\CobrancaPacienteVO;
use Src\VO\LogErroVO;

class FinanceiroMODEL extends Conexao
{

    private PDO $conexao;

    public function __construct()
    {
        //Retorna as funções PDO
        $this->conexao = parent::retornarConexao();
    }

    //#region CONTA BANCÁRIA

    public function CadastrarContaBancariaMODEL(ContaBancariaVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::INSERIR_CONTA_BANCARIA());

        $i = 1;
        $sql->bindValue($i++, $vo->getTipoContaIdConta());
        $sql->bindValue($i++, $vo->getNomeConta());
        $sql->bindValue($i++, $vo->getSaldoInicialConta());
        $sql->bindValue($i++, $vo->getStatusContaIdConta());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ConsultarContaBancariaMODEL(ContaBancariaVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::CARREGAR_CONTA_BANCARIA());

        $i = 1;
        $sql->bindValue($i++, $vo->getTipoContaIdConta());
        $sql->bindValue($i++, $vo->getStatusContaIdConta());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function AlterarContaBancariaMODEL(ContaBancariaVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::ALTERAR_CONTA_BANCARIA());

        $i = 1;
        $sql->bindValue($i++, $vo->getTipoContaIdConta());
        $sql->bindValue($i++, $vo->getNomeConta());
        $sql->bindValue($i++, $vo->getSaldoInicialConta());
        $sql->bindValue($i++, $vo->getStatusContaIdConta());
        $sql->bindValue($i++, $vo->getId());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ExcluirContaBancariaMODEL(ContaBancariaVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::EXCLUIR_CONTA_BANCARIA());

        $i = 1;

        $sql->bindValue($i++, $vo->getId());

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

    ///---------------- APOIO AO CADASTRO CONTA BANCARIA

    public function VerificarNomeContaBancariaMODEL(ContaBancariaVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::VERIFICAR_NOME_CONTA_BANCARIA());

        $i = 1;

        $sql->bindValue($i++, $vo->getNomeConta());
        $sql->bindValue($i++, $vo->getTipoContaIdConta());

        try {
            $sql->execute();
            return $sql->fetch(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharTipoContaBancariaMODEL(ContaBancariaVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_TIPO_CONTA_BANCARIA());

        $i = 1;

        $sql->bindValue($i++, $vo->getTipoContaIdConta());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharStatusContaBancariaMODEL(ContaBancariaVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_STATUS_CONTA_BANCARIA());

        $i = 1;

        $sql->bindValue($i++, $vo->getStatusContaIdConta());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function FitrarContaBancariaMODEL(ContaBancariaVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::FILTRAR_CONTA_BANCARIA());


        $i = 1;

        $sql->bindValue($i++, "%" . $vo->getNomeConta() . "%");

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    //#endregion CONTA BANCARIA


    //#region CENTRO CUSTOS

    public function CadastrarCentroCustosMODEL(CentroCustosVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::INSERIR_CENTRO_CUSTOS());

        $i = 1;
        $sql->bindValue($i++, $vo->getPessoaIdCentroCustos());
        $sql->bindValue($i++, $vo->getTipoCentroCustosIdCentroCustos());
        $sql->bindValue($i++, $vo->getNomeCentroCustos());
        $sql->bindValue($i++, $vo->getStatusCentroCustosIdCentroCustos());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ConsultarCentroCustosMODEL(CentroCustosVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::CARREGAR_CENTRO_CUSTOS());

        $i = 1;
        //$sql->bindValue($i++, $vo->getPessoaIdCentroCustos());
        $sql->bindValue($i++, $vo->getTipoCentroCustosIdCentroCustos());
        $sql->bindValue($i++, $vo->getStatusCentroCustosIdCentroCustos());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function AlterarCentroCustosMODEL(CentroCustosVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::ALTERAR_CENTRO_CUSTOS());

        $i = 1;
        $sql->bindValue($i++, $vo->getPessoaIdCentroCustos());
        $sql->bindValue($i++, $vo->getTipoCentroCustosIdCentroCustos());
        $sql->bindValue($i++, $vo->getNomeCentroCustos());
        $sql->bindValue($i++, $vo->getStatusCentroCustosIdCentroCustos());

        $sql->bindValue($i++, $vo->getId());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ExcluirCentroCustosMODEL(CentroCustosVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::EXCLUIR_CENTRO_CUSTOS());

        $i = 1;

        $sql->bindValue($i++, $vo->getId());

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

    public function FitrarCentroCustosMODEL(CentroCustosVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::FILTRAR_CENTRO_CUSTOS());


        $i = 1;

        $sql->bindValue($i++, "%" . $vo->getNomeCentroCustos() . "%");

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }


    ///---------------- APOIO AO CADASTRO CONTA BANCARIA


    public function VerificarNomeCentroCustosMODEL(CentroCustosVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::VERIFICAR_NOME_CENTRO_CUSTOS());


        $i = 1;

        $sql->bindValue($i++, $vo->getNomeCentroCustos());

        try {
            $sql->execute();
            return $sql->fetch(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharPessoaCentroCustosMODEL(CentroCustosVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_PESSOA_CENTRO_CUSTOS());

        $i = 1;

        $sql->bindValue($i++, $vo->getPessoaIdCentroCustos());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharTipoCentroCustosMODEL(CentroCustosVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_TIPO_CENTRO_CUSTOS());

        $i = 1;

        $sql->bindValue($i++, $vo->getTipoCentroCustosIdCentroCustos());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharStatusCentroCustosMODEL(CentroCustosVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_STATUS_CENTRO_CUSTOS());

        $i = 1;

        $sql->bindValue($i++, $vo->getStatusCentroCustosIdCentroCustos());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    //#endregion CENTRO CUSTOS


    //#region CATEGORIA_DESPESA

    public function CadastrarCategoriaDespesaMODEL(CategoriaDespesaVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::INSERIR_CATEGORIA_DESPESA());

        $i = 1;
        $sql->bindValue($i++, $vo->getCategoriaDespesaIdCategoriaDespesa());
        $sql->bindValue($i++, $vo->getNomeCategoriaDespesa());
        $sql->bindValue($i++, $vo->getDescricaoCategoriaDespesa());
        $sql->bindValue($i++, $vo->getCorCategoriaIdCategoriaDespesa());
        $sql->bindValue($i++, $vo->getStatusCategoriaIdCategoriaDespesa());
        $sql->bindValue($i++, $vo->getTipoCategoriaIdCategoriaDespesa());
        $sql->bindValue($i++, $vo->getCentroCustosIdCategoriaDespesa());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ConsultarCategoriaDespesaMODEL(CategoriaDespesaVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::CARREGAR_CATEGORIA_DESPESA());

        $i = 1;
        $sql->bindValue($i++, $vo->getTipoCategoriaIdCategoriaDespesa());
        $sql->bindValue($i++, $vo->getStatusCategoriaIdCategoriaDespesa());
        $sql->bindValue($i++, $vo->getCorCategoriaIdCategoriaDespesa());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function AlterarCategoriaDespesaMODEL(CategoriaDespesaVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::ALTERAR_CATEGORIA_DESPESA());

        $i = 1;
        $sql->bindValue($i++, $vo->getCategoriaDespesaIdCategoriaDespesa());
        $sql->bindValue($i++, $vo->getNomeCategoriaDespesa());
        $sql->bindValue($i++, $vo->getDescricaoCategoriaDespesa());
        $sql->bindValue($i++, $vo->getCorCategoriaIdCategoriaDespesa());
        $sql->bindValue($i++, $vo->getStatusCategoriaIdCategoriaDespesa());
        $sql->bindValue($i++, $vo->getTipoCategoriaIdCategoriaDespesa());
        $sql->bindValue($i++, $vo->getCentroCustosIdCategoriaDespesa());

        $sql->bindValue($i++, $vo->getId());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ExcluirCategoriaDespesaMODEL(CategoriaDespesaVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::EXCLUIR_CATEGORIA_DESPESA());

        $i = 1;

        $sql->bindValue($i++, $vo->getId());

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

    public function FitrarCategoriaDespesaMODEL(CategoriaDespesaVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::FILTRAR_CATEGORIA_DESPESA());


        $i = 1;

        $sql->bindValue($i++, "%" . $vo->getNomeCategoriaDespesa() . "%");

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    ///---------------- APOIO AO CADASTRO CONTA BANCARIA

    public function VerificarNomeCategoriaDespesaMODEL(CategoriaDespesaVO $vo)
    {
        // Descobre se é cadastro ou alteração verificando se o ID é nulo ou vazio
        $idAtual = $vo->getId();
        $alteracao = (!empty($idAtual) && $idAtual !== null);

        $sql = $this->conexao->prepare(FINANCEIRO_SQL::VERIFICAR_NOME_CATEGORIA_DESPESA($alteracao));

        $i = 1;

        // Binds padrão para ambas as queries (Os 8 primeiros parâmetros são idênticos)
        $sql->bindValue($i++, $vo->getNomeCategoriaDespesa());
        $sql->bindValue($i++, $vo->getCategoriaDespesaIdCategoriaDespesa());
        $sql->bindValue($i++, $vo->getNomeCategoriaDespesa());
        $sql->bindValue($i++, $vo->getCategoriaDespesaIdCategoriaDespesa());
        $sql->bindValue($i++, $vo->getCategoriaDespesaIdCategoriaDespesa());
        $sql->bindValue($i++, $vo->getNomeCategoriaDespesa());
        $sql->bindValue($i++, $vo->getCategoriaDespesaIdCategoriaDespesa());
        $sql->bindValue($i++, $vo->getNomeCategoriaDespesa());

        // BINDS DA REGRA 5 DINÂMICA
        $sql->bindValue($i++, $alteracao ? $idAtual : null); // ? IS NOT NULL

        // Cenário A: Verifica se o novo pai enviado não é nulo
        $sql->bindValue($i++, $vo->getCategoriaDespesaIdCategoriaDespesa());

        // Cenário B: Verifica se mudou para um pai diferente
        $sql->bindValue($i++, $vo->getCategoriaDespesaIdCategoriaDespesa());
        $sql->bindValue($i++, $vo->getCategoriaDespesaIdCategoriaDespesa());

        // Subquery do COUNT: Passa o ID atual para checar se ele tem filhos
        $sql->bindValue($i++, $alteracao ? $idAtual : null);


        if ($alteracao) {
            $sql->bindValue($i++, $idAtual);
        }

        try {
            $sql->execute();
            return $sql->fetch(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }


    public function VerificarExcluirNomeCategoriaDespesaMODEL(CategoriaDespesaVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::VERIFICAR_EXCLUIR_CATEGORIA_DESPESA());

        $i = 1;

        $sql->bindValue($i++, $vo->getCategoriaDespesaIdCategoriaDespesa());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharCentroCustosCategoriaDespesaMODEL()
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_CENTRO_CUSTOS_CATEGORIA_DESPESAS());

        //$i = 1;

        //$sql->bindValue($i++, $vo->getCentroCustosIdCategoriaDespesa());

        $vo = new LogErroVO;

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharCorCategoriaDespesaMODEL(CategoriaDespesaVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_COR_CATEGORIA_DESPESAS());

        $i = 1;

        $sql->bindValue($i++, $vo->getCorCategoriaIdCategoriaDespesa());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharTipoCategoriaDespesaMODEL(CategoriaDespesaVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_TIPO_CATEGORIA_DESPESAS());

        $i = 1;

        $sql->bindValue($i++, $vo->getTipoCategoriaIdCategoriaDespesa());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharStatusCategoriaDespesaMODEL(CategoriaDespesaVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_STATUS_CATEGORIA_DESPESAS());

        $i = 1;

        $sql->bindValue($i++, $vo->getStatusCategoriaIdCategoriaDespesa());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharSuperiorCategoriaDespesaMODEL(LogErroVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_SUPERIOR_CATEGORIA_DESPESA());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    //#endregion CATEGORIA_DESPESA


    //#region CATEGORIA_RECEITA

    public function CadastrarCategoriaReceitaMODEL(CategoriaReceitaVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::INSERIR_CATEGORIA_RECEITA());

        $i = 1;
        $sql->bindValue($i++, $vo->getCategoriaReceitaIdCategoriaReceita());
        $sql->bindValue($i++, $vo->getNomeCategoriaReceita());
        $sql->bindValue($i++, $vo->getDescricaoCategoriaReceita());
        $sql->bindValue($i++, $vo->getCorCategoriaIdCategoriaReceita());
        $sql->bindValue($i++, $vo->getStatusCategoriaIdCategoriaReceita());
        $sql->bindValue($i++, $vo->getTipoCategoriaIdCategoriaReceita());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ConsultarCategoriaReceitaMODEL(CategoriaReceitaVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::CARREGAR_CATEGORIA_RECEITA());

        $i = 1;
        $sql->bindValue($i++, $vo->getTipoCategoriaIdCategoriaReceita());
        $sql->bindValue($i++, $vo->getStatusCategoriaIdCategoriaReceita());
        $sql->bindValue($i++, $vo->getCorCategoriaIdCategoriaReceita());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function AlterarCategoriaReceitaMODEL(CategoriaReceitaVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::ALTERAR_CATEGORIA_RECEITA());

        $i = 1;
        $sql->bindValue($i++, $vo->getCategoriaReceitaIdCategoriaReceita());
        $sql->bindValue($i++, $vo->getNomeCategoriaReceita());
        $sql->bindValue($i++, $vo->getDescricaoCategoriaReceita());
        $sql->bindValue($i++, $vo->getCorCategoriaIdCategoriaReceita());
        $sql->bindValue($i++, $vo->getStatusCategoriaIdCategoriaReceita());
        $sql->bindValue($i++, $vo->getTipoCategoriaIdCategoriaReceita());

        $sql->bindValue($i++, $vo->getId());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ExcluirCategoriaReceitaMODEL(CategoriaReceitaVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::EXCLUIR_CATEGORIA_RECEITA());

        $i = 1;

        $sql->bindValue($i++, $vo->getId());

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

    public function FitrarCategoriaReceitaMODEL(CategoriaReceitaVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::FILTRAR_CATEGORIA_RECEITA());


        $i = 1;

        $sql->bindValue($i++, "%" . $vo->getNomeCategoriaReceita() . "%");

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    ///---------------- APOIO AO CADASTRO CONTA BANCARIA

    public function VerificarNomeCategoriaReceitaMODEL(CategoriaReceitaVO $vo)
    {
        // Descobre se é cadastro ou alteração verificando se o ID é nulo ou vazio
        $idAtual = $vo->getId();
        $alteracao = (!empty($idAtual) && $idAtual !== null);

        $sql = $this->conexao->prepare(FINANCEIRO_SQL::VERIFICAR_NOME_CATEGORIA_RECEITA($alteracao));

        $i = 1;

        // Binds padrão para ambas as queries (Os 8 primeiros parâmetros são idênticos)
        $sql->bindValue($i++, $vo->getNomeCategoriaReceita());
        $sql->bindValue($i++, $vo->getCategoriaReceitaIdCategoriaReceita());
        $sql->bindValue($i++, $vo->getNomeCategoriaReceita());
        $sql->bindValue($i++, $vo->getCategoriaReceitaIdCategoriaReceita());
        $sql->bindValue($i++, $vo->getCategoriaReceitaIdCategoriaReceita());
        $sql->bindValue($i++, $vo->getNomeCategoriaReceita());
        $sql->bindValue($i++, $vo->getCategoriaReceitaIdCategoriaReceita());
        $sql->bindValue($i++, $vo->getNomeCategoriaReceita());

        // BINDS DA REGRA 5 DINÂMICA
        $sql->bindValue($i++, $alteracao ? $idAtual : null); // ? IS NOT NULL

        // Cenário A: Verifica se o novo pai enviado não é nulo
        $sql->bindValue($i++, $vo->getCategoriaReceitaIdCategoriaReceita());

        // Cenário B: Verifica se mudou para um pai diferente
        $sql->bindValue($i++, $vo->getCategoriaReceitaIdCategoriaReceita());
        $sql->bindValue($i++, $vo->getCategoriaReceitaIdCategoriaReceita());

        // Subquery do COUNT: Passa o ID atual para checar se ele tem filhos
        $sql->bindValue($i++, $alteracao ? $idAtual : null);


        if ($alteracao) {
            $sql->bindValue($i++, $idAtual);
        }

        try {
            $sql->execute();
            return $sql->fetch(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function VerificarExcluirNomeCategoriaReceitaMODEL(CategoriaReceitaVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::VERIFICAR_EXCLUIR_CATEGORIA_RECEITA());

        $i = 1;

        $sql->bindValue($i++, $vo->getCategoriaReceitaIdCategoriaReceita());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharCorCategoriaReceitaMODEL(CategoriaReceitaVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_COR_CATEGORIA_RECEITA());

        $i = 1;

        $sql->bindValue($i++, $vo->getCorCategoriaIdCategoriaReceita());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharTipoCategoriaReceitaMODEL(CategoriaReceitaVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_TIPO_CATEGORIA_RECEITA());

        $i = 1;

        $sql->bindValue($i++, $vo->getTipoCategoriaIdCategoriaReceita());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharStatusCategoriaReceitaMODEL(CategoriaReceitaVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_STATUS_CATEGORIA_RECEITA());

        $i = 1;

        $sql->bindValue($i++, $vo->getStatusCategoriaIdCategoriaReceita());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharSuperiorCategoriaReceitaMODEL(LogErroVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_SUPERIOR_CATEGORIA_RECEITA());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    //#endregion CATEGORIA_RECEITA


    //#region MOVIMENTACAO_FINANCEIRA

    public function CadastrarEmAbertoMovFinanceiraMODEL(MovFinanceiraVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::INSERIR_EM_ABERTO_MOV_FINANCEIRA());

        $i = 1;
        $sql->bindValue($i++, $vo->getUsuarioIdMovFinanceira());           //  1: usuario_id_mov_financeira
        //$sql->bindValue($i++, $vo->getCentroCustosIdMovFinanceira());       //  2: centro_custos_id_mov_financeira
        $sql->bindValue($i++, $vo->getContaIdMovFinanceira());              //  3: conta_id_mov_financeira
        $sql->bindValue($i++, $vo->getTipoMovimentacaoIdMovFinanceira());   //  4: tipo_movimentacao_id_mov_financeiro
        //$sql->bindValue($i++, $vo->getFormaPagamentoIdMovFinanceira());      //  5: forma_pagamento_id_mov_financeira
        $sql->bindValue($i++, $vo->getCategoriaDespesaIdMovFinanceira());   //  6: categoria_despesa_id_mov_financeira
        $sql->bindValue($i++, $vo->getFonteReceitaIdMovFinanceira());      //  7: categoria_receita_id_mov_financeira
        $sql->bindValue($i++, $vo->getPacienteIdMovFinanceira());           //  8: paciente_id_mov_financeira
        $sql->bindValue($i++, $vo->getPessoaIdMovFinanceira());             //  9: pessoa_id_mov_financeira
        $sql->bindValue($i++, $vo->getDescricaoMovFinanceira());            // 10: descricao_mov_financeira
        $sql->bindValue($i++, $vo->getValorMovFinanceira());                // 11: valor_mov_financeira
        $sql->bindValue($i++, $vo->getValorDescontoMovFinanceira());                // 11: valor_mov_financeira
        $sql->bindValue($i++, $vo->getValorLiquidoMovFinanceira());                // 11: valor_mov_financeira
        $sql->bindValue($i++, $vo->getDataEmissaoMovFinanceira());          // 12: data_emissao_mov_financeira
        $sql->bindValue($i++, $vo->getDataVencimentoMovFinanceira());       // 13: data_vencimento_mov_financeira
        //$sql->bindValue($i++, $vo->getDataPagamentoMovFinanceira());        // 14: data_pagamento_mov_financeira
        //$sql->bindValue($i++, $vo->getDataCancelamentoMovFinanceira());     // 15: data_cancelamento_mov_financeira
        $sql->bindValue($i++, $vo->getConciliacaoMovFinanceira());         // 16: conciliacao_mov_financeira

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function AlterarMovFinanceiraMODEL(MovFinanceiraVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::ALTERAR_MOV_FINANCEIRA());

        $i = 1;
        //$sql->bindValue($i++, $vo->getUsuarioIdMovFinanceira());
        //$sql->bindValue($i++, $vo->getCentroCustosIdMovFinanceira());
        $sql->bindValue($i++, $vo->getContaIdMovFinanceira());
        $sql->bindValue($i++, $vo->getTipoMovimentacaoIdMovFinanceira());
        //$sql->bindValue($i++, $vo->getFormaPagamentoIdMovFinanceira());
        $sql->bindValue($i++, $vo->getCategoriaDespesaIdMovFinanceira());
        $sql->bindValue($i++, $vo->getFonteReceitaIdMovFinanceira());
        $sql->bindValue($i++, $vo->getPacienteIdMovFinanceira());
        $sql->bindValue($i++, $vo->getPessoaIdMovFinanceira());
        $sql->bindValue($i++, $vo->getDescricaoMovFinanceira());
        //$sql->bindValue($i++, $vo->getValorMovFinanceira());
        //$sql->bindValue($i++, $vo->getValorDescontoMovFinanceira());
        //$sql->bindValue($i++, $vo->getValorLiquidoMovFinanceira());
        $sql->bindValue($i++, $vo->getDataVencimentoMovFinanceira());
        //$sql->bindValue($i++, $vo->getDataPagamentoMovFinanceira());

        //$sql->bindValue($i++, $vo->getDataCancelamentoMovFinanceira());

        $sql->bindValue($i++, $vo->getIdMovFinanceira());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ConsultarMovFinanceiraMODEL(MovFinanceiraVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::CARREGAR_MOV_FINANCEIRA());


        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ExcluirMovFinanceiraMODEL(MovFinanceiraVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::EXCLUIR_MOV_FINANCEIRA());

        $i = 1;

        $sql->bindValue($i++, $vo->getIdMovFinanceira());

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

    //---conciliação e fechamento de periodo

    public function AlterarStatusConciliacaoMovFinanceiraMODEL(MovFinanceiraVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::ALTERAR_STATUS_CONCILIACAO_MOV_FINANCEIRA());

        $i = 1;
        $sql->bindValue($i++, $vo->getConciliacaoMovFinanceira());
        $sql->bindValue($i++, $vo->getUsuarioConciliacaoIdMovFinanceira());

        $sql->bindValue($i++, $vo->getIdMovFinanceira());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    //---cancelamento

    public function CancelamentoMovFinanceiraMODEL(MovFinanceiraVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::CANCELAMENTO_MOV_FINANCEIRA());

        $i = 1;

        $sql->bindValue($i++, $vo->getDataCancelamentoMovFinanceira());
        $sql->bindValue($i++, $vo->getMotivoCancelamentoMovFinanceira());
        $sql->bindValue($i++, $vo->getUsuarioCancelamentoIdMovFinanceira());

        $sql->bindValue($i++, $vo->getIdMovFinanceira());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    //--- restaurar mov fin

    public function RestaurarMovFinanceiraMODEL(MovFinanceiraVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::RESTAURAR_MOV_FINANCEIRA());

        $i = 1;

        $sql->bindValue($i++, $vo->getDataCancelamentoMovFinanceira());
        $sql->bindValue($i++, $vo->getMotivoCancelamentoMovFinanceira());
        $sql->bindValue($i++, $vo->getUsuarioCancelamentoIdMovFinanceira());

        $sql->bindValue($i++, $vo->getIdMovFinanceira());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    //---baixa

    public function BaixaMovFinanceiraMODEL(MovFinanceiraVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::BAIXA_MOV_FINANCEIRA());

        $i = 1;
        $sql->bindValue($i++, $vo->getUsuarioPagamentoIdMovFinanceira());
        $sql->bindValue($i++, $vo->getDataPagamentoMovFinanceira());
        $sql->bindValue($i++, $vo->getFormaPagamentoIdMovFinanceira());

        $sql->bindValue($i++, $vo->getIdMovFinanceira());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    //---estorno

    public function EstornoMovFinanceiraMODEL(MovFinanceiraVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::CADASTRAR_ESTORNO_MOV_FINANCEIRA());

        $i = 1;

        $sql->bindValue($i++, null);
        $sql->bindValue($i++, null);
        $sql->bindValue($i++, $vo->getMotivoEstornoMovFinanceira());
        $sql->bindValue($i++, $vo->getDataEstornoMovFinanceira());
        $sql->bindValue($i++, $vo->getUsuarioEstornoIdMovFinanceira());

        $sql->bindValue($i++, $vo->getIdMovFinanceira());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }



    //----filtro

    public function FitrarMovFinanceiraMODEL(MovFinanceiraVO $vo, $rangeEmissao, $statusMovFinanceira)
    {

        $sql = $this->conexao->prepare(FINANCEIRO_SQL::FILTRAR_MOV_FINANCEIRA($rangeEmissao, $statusMovFinanceira));

        $i = 1;

        // A MESMA VALIDAÇÃO QUE EXISTE NA SQL DEVE EXISTIR AQUI
        $temStatus = ($statusMovFinanceira !== null && $statusMovFinanceira !== '');

        // 1º CENÁRIO: Tem data E tem status (3 parâmetros)
        if ($rangeEmissao && $temStatus) {
            $sql->bindValue($i++, $vo->getDataEmissaoInicialMovFinanceira());
            $sql->bindValue($i++, $vo->getDataEmissaoFinalMovFinanceira());
            $sql->bindValue($i++, $vo->getStatusPagIdMovFinanceira());

            // 2º CENÁRIO: Tem SÓ data (2 parâmetros)
        } elseif ($rangeEmissao) {
            $sql->bindValue($i++, $vo->getDataEmissaoInicialMovFinanceira());
            $sql->bindValue($i++, $vo->getDataEmissaoFinalMovFinanceira());

            // 3º CENÁRIO: Tem SÓ status (1 parâmetro)
        } elseif ($temStatus) {
            $sql->bindValue($i++, $vo->getStatusPagIdMovFinanceira());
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

    // ---------- APOIO AO CADASTRO 

    /*
    public function DetalharCentroCustosMovFinanceiraMODEL(MovFinanceiraVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_CENTRO_CUSTOS_MOV_FINANCEIRA());
        
        $i = 1;

        $sql->bindValue($i++, $vo->getCentroCustosIdMovFinanceira());
        
        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }
    */

    public function DetalharContaBancariaMovFinanceiraMODEL(MovFinanceiraVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_CONTA_BANCARIA_MOV_FINANCEIRA());

        $i = 1;

        $sql->bindValue($i++, GRUPO_TIPO_CONTA_BACARIA);
        $sql->bindValue($i++, CONTA_BANCARIA_ATIVA);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharTipoMovFinanceiraMODEL(MovFinanceiraVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_TIPO_MOV_FINANCEIRA());

        $i = 1;

        $sql->bindValue($i++, ID_GRUPO_TIPO_MOV_FINANCEIRA);
        $sql->bindValue($i++, TIPO_ENTRADA_RECEITA);
        $sql->bindValue($i++, TIPO_SAIDA_DESPESA);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharDespesaMovFinanceiraMODEL(MovFinanceiraVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_DESPESA_MOV_FINANCEIRA());

        $i = 1;

        $sql->bindValue($i++, ID_GRUPO_TIPO_CATEGORIA_DESPESA);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharReceitaMovFinanceiraMODEL(MovFinanceiraVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_RECEITA_MOV_FINANCEIRA());

        $i = 1;

        $sql->bindValue($i++, ID_GRUPO_TIPO_CATEGORIA_RECEITA);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharFormaPgMovFinanceiraMODEL(MovFinanceiraVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_FORMA_PG_MOV_FINANCEIRA());

        $i = 1;

        $sql->bindValue($i++, ID_GRUPO_FORMA_MOV_FINANCEIRA);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharPacienteMovFinanceiraMODEL(MovFinanceiraVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_PACIENTE_MOV_FINANCEIRA());

        /*
        $i = 1;

        $sql->bindValue($i++, $vo->getPacienteIdMovFinanceira());

        */
        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharFornecedorMovFinanceiraMODEL(MovFinanceiraVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_FORNECEDOR_MOV_FINANCEIRA());

        /*
        $i = 1;
        $sql->bindValue($i++, $vo->getPessoaIdMovFinanceira());
        */

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    //#endregion MOVIMENTAÇÃO_FINANCEIRA


    //#region FECHAMENTO_FINANCEIRO


    public function CadastrarOuAlterarFechamentoFinanceiroMODEL(FechamentoFinanceiroVO $vo)
    {
        // 1. Verifica se já existe registro (fechado ou reaberto) pra esse período
        $sqlBusca = $this->conexao->prepare(FINANCEIRO_SQL::BUSCAR_ID_FECHAMENTO_POR_PERIODO());
        $sqlBusca->bindValue(1, $vo->getMesFechamentoFinanceiro());
        $sqlBusca->bindValue(2, $vo->getAnoFechamentoFinanceiro());
        $sqlBusca->execute();
        $existente = $sqlBusca->fetch(PDO::FETCH_ASSOC);

        // Se existe E está com status fechado, bloqueia (precisa reabrir antes de refechar)
        if ($existente) {
            $sqlCheck = $this->conexao->prepare(FINANCEIRO_SQL::VERIFICAR_MES_FECHADO());
            $sqlCheck->bindValue(1, $vo->getMesFechamentoFinanceiro());
            $sqlCheck->bindValue(2, $vo->getAnoFechamentoFinanceiro());
            $sqlCheck->execute();
            if ($sqlCheck->rowCount() > 0) {
                return -1; // já fechado
            }
        }

        // 2. Fonte única de verdade pro consolidado (mesma query do resumo exibido na tela)
        $sqlResumo = $this->conexao->prepare(FINANCEIRO_SQL::BUSCAR_RESUMO_FECHAMENTO_FINANCEIRO());

        $sqlResumo->bindValue(1, $vo->getMesFechamentoFinanceiro());
        $sqlResumo->bindValue(2, $vo->getAnoFechamentoFinanceiro());
        $sqlResumo->execute();

        $resumo = $sqlResumo->fetch(PDO::FETCH_ASSOC);

        $receita = $resumo['total_receitas'];
        $despesa = $resumo['total_despesas'];
        $saldo   = $receita - $despesa;

        $vo->setReceitaConsolidadoFechamentoFinanceiro($receita);
        $vo->setDespesaConsolidadoFechamentoFinanceiro($despesa);
        $vo->setSaldoConsolidadoFechamentoFinanceiro($saldo);

        try {
            if ($existente) {
                // Refechamento
                $sql = $this->conexao->prepare(FINANCEIRO_SQL::ALTERAR_FECHAMENTO_FINANCEIRO());
                $i = 1;
                $sql->bindValue($i++, $vo->getUsuarioIdFechamentoFinanceiro());
                $sql->bindValue($i++, $vo->getDataFechamentoFinanceiro());
                $sql->bindValue($i++, $receita);
                $sql->bindValue($i++, $despesa);
                $sql->bindValue($i++, $saldo);
                $sql->bindValue($i++, STAUS_PERIODO_FECHADO_FECHAMENTO_FINANCEIRO);
                $sql->bindValue($i++, $existente['id_fechamento_financeiro']);
            } else {
                // Primeiro fechamento
                $sql = $this->conexao->prepare(FINANCEIRO_SQL::INSERIR_FECHAMENTO_FINANCEIRO());
                $i = 1;
                $sql->bindValue($i++, $vo->getUsuarioIdFechamentoFinanceiro());
                $sql->bindValue($i++, $vo->getDataFechamentoFinanceiro());
                $sql->bindValue($i++, $vo->getAnoFechamentoFinanceiro());
                $sql->bindValue($i++, $vo->getMesFechamentoFinanceiro());
                $sql->bindValue($i++, $receita);
                $sql->bindValue($i++, $despesa);
                $sql->bindValue($i++, $saldo);
                $sql->bindValue($i++, STAUS_PERIODO_FECHADO_FECHAMENTO_FINANCEIRO);
            }

            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ReabrirFechamentoFinanceiroMODEL(FechamentoFinanceiroVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::REABRIR_FECHAMENTO_FINANCEIRO());
        $i = 1;
        $sql->bindValue($i++, STAUS_PERIODO_ABERTO_FECHAMENTO_FINANCEIRO);
        $sql->bindValue($i++, $vo->getDataReaberturaFechamentoFinanceiro());
        $sql->bindValue($i++, $vo->getUsuarioReaberturaIdFechamentoFinanceiro());
        $sql->bindValue($i++, $vo->getMotivoReaberturaFechamentoFinanceiro());

        $sql->bindValue($i++, $vo->getId());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function CarregarFechamentoFinanceiroMODEL()
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::CARREGAR_FECHAMENTO_FINANCEIRO());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            return -1; // sem $vo aqui pra chamar gravarErroLog no padrão de sempre — confere se existe uma versão dela sem VO
        }
    }


    public function ConsultarResumoFechamentoFinanceiroMODEL(FechamentoFinanceiroVO $vo)
    {
        // Consulta o resumo real usando os IDs dos domínios diretamente via LEFT JOIN
        $sqlResumo = $this->conexao->prepare(FINANCEIRO_SQL::BUSCAR_RESUMO_FECHAMENTO_FINANCEIRO());
        $sqlResumo->bindValue(1, $vo->getMesFechamentoFinanceiro());
        $sqlResumo->bindValue(2, $vo->getAnoFechamentoFinanceiro());

        // Verifica se já existe fechamento registrado para este período
        $sqlExistente = $this->conexao->prepare(FINANCEIRO_SQL::FILTRAR_FECHAMENTO_FINANCEIRO());
        $sqlExistente->bindValue(1, $vo->getMesFechamentoFinanceiro());
        $sqlExistente->bindValue(2, $vo->getAnoFechamentoFinanceiro());

        try {
            $sqlResumo->execute();
            $resumo = $sqlResumo->fetch(PDO::FETCH_ASSOC);

            $sqlExistente->execute();
            $fechamento = $sqlExistente->fetch(PDO::FETCH_ASSOC);

            return [
                'resumo'               => $resumo,
                'fechamento_existente' => $fechamento ?: null,
            ];
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function FiltrarFechamentoFinanceiroMODEL(FechamentoFinanceiroVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::FILTRAR_FECHAMENTO_FINANCEIRO());
        $sql->bindValue(1, $vo->getMesFechamentoFinanceiro());
        $sql->bindValue(2, $vo->getAnoFechamentoFinanceiro());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    //-------- apoio ao cadastro

    public function DetalharMesFechamentoFinanceiroMODEL(FechamentoFinanceiroVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_MES_FECHAMENTO_FINANCEIRO());


        $i = 1;

        $sql->bindValue($i++, ID_GRUPO_FINANCEIRO_MES_FECHAMENTO);


        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharAnoFechamentoFinanceiroMODEL(FechamentoFinanceiroVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_ANO_FECHAMENTO_FINANCEIRO());

        $i = 1;

        $sql->bindValue($i++, ID_GRUPO_FINANCEIRO_ANO_FECHAMENTO);


        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ListarLancamentosPagosNaoConciliadosMODEL(FechamentoFinanceiroVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::LISTAR_LANCAMENTOS_PAGOS_NAO_CONCILIADOS());
        $sql->bindValue(1, $vo->getMesFechamentoFinanceiro());
        $sql->bindValue(2, $vo->getAnoFechamentoFinanceiro());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ListarTitulosEmAbertoVencidosMODEL(FechamentoFinanceiroVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::LISTAR_TITULOS_EM_ABERTO_VENCIDOS());
        $sql->bindValue(1, $vo->getMesFechamentoFinanceiro());
        $sql->bindValue(2, $vo->getAnoFechamentoFinanceiro());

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



    //#region PLANO E COBRANCA FINANCEIRA PACIENTE

    public function CadastrarPlanoFinanceiroCompletoMODEL(PlanoFinanceiroVO $voPlano, CobrancaPacienteVO $voCobranca, MovFinanceiraVO $voMov)
    {
        try {
            $this->conexao->beginTransaction();

            // 1. Busca o nome real do paciente no banco
            $nomePaciente = $this->BuscarNomePacienteMODEL($voPlano->getPacienteIdPlanoFinanceiro());

            // 2. Define o tipo do plano
            $tipoPlanoTexto = !empty($voPlano->getPlanoFinanceiroIdPlanoFinanceiro())
                ? "Renegociação"
                : "Plano Inicial";

            // 3. Monta a descrição do Plano Pai (Linha 1453)
            if (empty($voPlano->getDescricaoPlanoFinanceiro())) {
                $descricaoPlano = sprintf(
                    "%s - Paciente: %s",
                    $tipoPlanoTexto,
                    $nomePaciente
                );
                $voPlano->setDescricaoPlanoFinanceiro($descricaoPlano);
            }

            // 4. INSERIR O PLANO PAI
            $sqlPlano = $this->conexao->prepare(FINANCEIRO_SQL::INSERIR_PLANO_FINANCEIRO());

            $i_plano = 1;
            $sqlPlano->bindValue($i_plano++, $voPlano->getPacienteIdPlanoFinanceiro());
            $sqlPlano->bindValue($i_plano++, $voPlano->getUsuarioIdPlanoFinanceiro());
            $sqlPlano->bindValue($i_plano++, $voPlano->getPlanoFinanceiroIdPlanoFinanceiro());
            $sqlPlano->bindValue($i_plano++, $voPlano->getDescricaoPlanoFinanceiro());
            $sqlPlano->bindValue($i_plano++, $voPlano->getValorTotalPlanoFinanceiro());
            $sqlPlano->bindValue($i_plano++, $voPlano->getValorDescontoPlanoFinanceiro());
            $sqlPlano->bindValue($i_plano++, $voPlano->getValorLiquidoPlanoFinanceiro());
            $sqlPlano->bindValue($i_plano++, $voPlano->getQtdParcelasPlanoFinanceiro());
            $sqlPlano->bindValue($i_plano++, $voPlano->getDataCriacaoPlanoFinanceiro());
            $sqlPlano->bindValue($i_plano++, $voPlano->getDataInicioPlanoFinanceiro());
            $sqlPlano->bindValue($i_plano++, $voPlano->getDataFimPlanoFinanceiro());
            $sqlPlano->execute();

            $idPlanoInserido = $this->conexao->lastInsertId();

            // PREPARA AS QUERYS FILHAS
            $sqlMov = $this->conexao->prepare(FINANCEIRO_SQL::INSERIR_MOV_FIN_PLANO_FINANCEIRO());
            $sqlCobranca = $this->conexao->prepare(FINANCEIRO_SQL::INSERIR_COBRANCA_PACIENTE_PLANO_FINANCEIRO());

            // DADOS PARA CÁLCULO INTERNO DAS PARCELAS
            $qtdParcelas = $voPlano->getQtdParcelasPlanoFinanceiro();
            $valorBruto = $voPlano->getValorTotalPlanoFinanceiro();
            $valorDesconto = $voPlano->getValorDescontoPlanoFinanceiro();
            $valorLiquido = $voPlano->getValorLiquidoPlanoFinanceiro();
            $dataInicio = $voPlano->getDataInicioPlanoFinanceiro();


            // 1. Divisão base e sobra do VALOR BRUTO (em centavos)
            $valorBrutoCentavos = (int) round($valorBruto);
            $valorBaseParcelaBrutoCentavos = intdiv($valorBrutoCentavos, $qtdParcelas);
            $diferencaBrutoCentavos = $valorBrutoCentavos - ($valorBaseParcelaBrutoCentavos * $qtdParcelas);

            // 2. Divisão base e sobra do DESCONTO (em centavos)
            $valorDescontoCentavos = (int) round($valorDesconto);
            $valorBaseDescontoCentavos = intdiv($valorDescontoCentavos, $qtdParcelas);
            $diferencaDescontoCentavos = $valorDescontoCentavos - ($valorBaseDescontoCentavos * $qtdParcelas);

            // 3. Divisão base e sobra do VALOR LÍQUIDO (em centavos)
            $valorLiquidoCentavos = (int) round($valorLiquido);
            $valorBaseLiquidoCentavos = intdiv($valorLiquidoCentavos, $qtdParcelas);
            $diferencaLiquidoCentavos = $valorLiquidoCentavos - ($valorBaseLiquidoCentavos * $qtdParcelas);

            // 2 e 3. GERAR E INSERIR PARCELAS VIA FOR
            for ($i = 0; $i < $qtdParcelas; $i++) {

                // Cálculo do Valor Bruto da Parcela
                $valorAtualBrutoCentavos = $valorBaseParcelaBrutoCentavos;
                if ($i === ($qtdParcelas - 1)) {
                    $valorAtualBrutoCentavos += $diferencaBrutoCentavos;
                }

                // Cálculo do Desconto da Parcela
                $valorAtualDescontoCentavos = $valorBaseDescontoCentavos;
                if ($i === ($qtdParcelas - 1)) {
                    $valorAtualDescontoCentavos += $diferencaDescontoCentavos;
                }

                // Cálculo do Valor Líquido da Parcela
                $valorAtualLiquidoCentavos = $valorBaseLiquidoCentavos;
                if ($i === ($qtdParcelas - 1)) {
                    $valorAtualLiquidoCentavos += $diferencaLiquidoCentavos;
                }

                // ATRIBUI OS VALORES CALCULADOS NA VO DA MOVIMENTAÇÃO
                $voMov->setValorMovFinanceira($valorAtualBrutoCentavos);
                $voMov->setValorDescontoMovFinanceira($valorAtualDescontoCentavos);

                // Calcula o vencimento (+i meses a partir da data_inicio)
                $dataVencimento = date('Y-m-d', strtotime("+$i month", strtotime($dataInicio)));

                // 5. DESCRIÇÃO DA MOVIMENTAÇÃO FINANCEIRA (NOVO PADRÃO)
                // Exemplo: "Plano #12 (Paciente: João Silva) - Parcela 1/3"
                $descricaoMovimentacao = sprintf(
                    "Plano #%d (Paciente: %s) - Parcela %d/%d",
                    $idPlanoInserido,
                    $nomePaciente,
                    ($i + 1),
                    $qtdParcelas
                );

                // 2. Insere a Movimentação Financeira
                $i_mov = 1;
                $sqlMov->bindValue($i_mov++, $voMov->getUsuarioIdMovFinanceira());
                $sqlMov->bindValue($i_mov++, $voPlano->getPacienteIdPlanoFinanceiro());
                $sqlMov->bindValue($i_mov++, $voMov->getPessoaIdMovFinanceira());
                $sqlMov->bindValue($i_mov++, $voMov->getContaIdMovFinanceira());
                $sqlMov->bindValue($i_mov++, $descricaoMovimentacao);
                $sqlMov->bindValue($i_mov++, $voMov->getValorMovFinanceira());         // Valor Bruto da Parcela
                $sqlMov->bindValue($i_mov++, $voMov->getValorDescontoMovFinanceira()); // Desconto da Parcela
                $sqlMov->bindValue($i_mov++, $valorAtualLiquidoCentavos);             // Valor Líquido da Parcela
                $sqlMov->bindValue($i_mov++, Util::DataAtual());                       // Data de emissão
                $sqlMov->bindValue($i_mov++, $dataVencimento);
                $sqlMov->bindValue($i_mov++, $voMov->getTipoMovimentacaoIdMovFinanceira());
                $sqlMov->bindValue($i_mov++, $voMov->getFonteReceitaIdMovFinanceira());       // categoria_receita (null se AB)
                $sqlMov->bindValue($i_mov++, $voMov->getCategoriaDespesaIdMovFinanceira());   // categoria_despesa (null se ENTRADA)
                $sqlMov->bindValue($i_mov++, $voMov->getConciliacaoMovFinanceira());
                $sqlMov->execute();

                $idMovInserida = $this->conexao->lastInsertId();

                // 3. Insere a Cobrança do Paciente
                $i_cobranca = 1;
                $sqlCobranca->bindValue($i_cobranca++, $idPlanoInserido);
                $sqlCobranca->bindValue($i_cobranca++, $voCobranca->getUsuarioIdCobrancaPaciente());
                $sqlCobranca->bindValue($i_cobranca++, $idMovInserida);
                $sqlCobranca->bindValue($i_cobranca++, $valorAtualLiquidoCentavos);
                $sqlCobranca->execute();
            }

            $this->conexao->commit();
            return 1;
        } catch (Exception $ex) {
            $this->conexao->rollBack();
            $voPlano->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($voPlano);
            return -1;
        }
    }


    public function BuscarNomePacienteMODEL(int $idPaciente): string
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::BUSCAR_NOME_PACIENTE());

        $sql->bindValue(1, $idPaciente);
        $sql->execute();

        $nome = $sql->fetchColumn();

        return $nome;
    }


    public function CarregarAgrupadoPlanoFinanceiroMODEL(PlanoFinanceiroVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::CARREGAR_AGRUPADO_PLANO_FINANCEIRO());
        $sql->bindValue(1, $vo->getPacienteIdPlanoFinanceiro());

        try {
            $sql->execute();
            return $sql->fetch(\PDO::FETCH_ASSOC); // Adicionado return
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function CarregarDetalhadoMovPlanoFinanceiroMODEL(PlanoFinanceiroVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::CARREGAR_DETALHADO_MOV_PLANO_FINANCEIRO());


        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC); // Adicionado return
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }



    public function ListaParcelaPlanoFinanceiroMODEL(PlanoFinanceiroVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::PARCELAS_PLANO_FINANCEIRO());
        $sql->bindValue(1, $vo->getIdPlanoFinanceiro());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC); // Adicionado return
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function SaldoDevedorPlanoFinanceiroMODEL(PlanoFinanceiroVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::SALDO_DEVEDOR_PLANO_FINANCEIRO());
        $sql->bindValue(1, $vo->getIdPlanoFinanceiro());

        try {
            $sql->execute();
            return $sql->fetch(\PDO::FETCH_ASSOC); // Adicionado return
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ListarMovFinanceiraAbertasPlanoFinanceiroMODEL(PlanoFinanceiroVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::MOV_FINACEIRA_EM_ABERTO_PLANO_FINANCEIRO());
        $sql->bindValue(1, $vo->getIdPlanoFinanceiro());

        try {
            $sql->execute();
            return $sql->fetch(\PDO::FETCH_ASSOC); // Adicionado return
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    /*
    public function cancelarMovFinanceiraEmLote(array $idsMovFinanceira, int $usuarioId, string $motivo): int
    {
        if (empty($idsMovFinanceira)) {
            return 0;
        }

        $placeholders = implode(',', array_fill(0, count($idsMovFinanceira), '?'));

        $sql = "UPDATE tb_mov_financeira
                SET usuario_cancelamento_id_mov_financeira = ?,
                    data_cancelamento_mov_financeira = NOW(),
                    motivo_cancelamento_mov_financeira = ?
                WHERE id_mov_financeira IN ($placeholders)
                  AND data_pagamento_mov_financeira IS NULL
                  AND data_cancelamento_mov_financeira IS NULL";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array_merge([$usuarioId, $motivo], $idsMovFinanceira));

        return $stmt->rowCount();
    }
        */

    public function VerificarUltimaMovPendentePlanoFinanceiroMODEL(MovFinanceiraVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::VERIFICAR_ULTIMA_MOV_PENDENTE_PLANO_FINANCEIRO());
        $sql->bindValue(1, $vo->getIdMovFinanceira());
        $sql->execute();

        $resultado = $sql->fetch(PDO::FETCH_ASSOC);

        // Se a quantidade de pendente for exatamente 1, a trava é ativada.
        if (isset($resultado['qtd_pendentes']) && $resultado['qtd_pendentes'] == 1) {
            return true;
        }

        return false;
    }


    public function CancelamentoPlanoFinanceiroMODEL(MovFinanceiraVO $voMov)
    {
        try {
            $this->conexao->beginTransaction();

            $sql = $this->conexao->prepare(FINANCEIRO_SQL::CANCELAR_MOVIMENTACOES_PENDENTES_PLANO_FINANCEIRO());

            $i = 1;
            $sql->bindValue($i++, $voMov->getDataCancelamentoMovFinanceira());
            $sql->bindValue($i++, $voMov->getUsuarioCancelamentoIdMovFinanceira());
            $sql->bindValue($i++, $voMov->getMotivoCancelamentoMovFinanceira());
            $sql->bindValue($i++, $voMov->getIdPlanoFinanceiro());

            $sql->execute();

            $this->conexao->commit();
            return 1;
        } catch (Exception $ex) {
            $this->conexao->rollBack();
            $voMov->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($voMov);
            return -1;
        }
    }


    public function RestaurarPlanoFinanceiroMODEL(PlanoFinanceiroVO $voPlano)
    {
        try {
            $this->conexao->beginTransaction();

            $sql = $this->conexao->prepare(FINANCEIRO_SQL::RESTAURAR_MOVIMENTACOES_PLANO_FINANCEIRO());
            $sql->bindValue(1, $voPlano->getIdPlanoFinanceiro());
            $sql->execute();

            $this->conexao->commit();
            return 1;
        } catch (Exception $ex) {
            $this->conexao->rollBack();
            $voPlano->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($voPlano);
            return -1;
        }
    }

    public function ObterStatusEResumoPlanoFinanceiroMODEL(PlanoFinanceiroVO $voPlano)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::OBTER_STATUS_E_RESUMO_PLANO_FINANCEIRO());
        $sql->bindValue(1, $voPlano->getIdPlanoFinanceiro());
        $sql->execute();

        return $sql->fetch(PDO::FETCH_ASSOC);
    }

    public function AlterarVencimentoCascataPlanoFinanceiroMODEL(PlanoFinanceiroVO $voPlano)
    {
        try {
            $this->conexao->beginTransaction();

            // 1. Busca todas as parcelas pendentes do plano em ordem
            $sqlBusca = $this->conexao->prepare(FINANCEIRO_SQL::BUSCAR_PARCELAS_PENDENTES_PLANO());
            $sqlBusca->bindValue(1, $voPlano->getIdPlanoFinanceiro());
            $sqlBusca->execute();
            $parcelas = $sqlBusca->fetchAll(PDO::FETCH_ASSOC);

            if (!empty($parcelas)) {
                $sqlAtualiza = $this->conexao->prepare(FINANCEIRO_SQL::ATUALIZAR_VENCIMENTO_PARCELA());
                $novaDataPrimeira = $voPlano->getDataInicioPlanoFinanceiro();
                $ultimaDataVencimento = null;

                // 2. Loop para recalcular cada parcela pendente (+i meses)
                foreach ($parcelas as $i => $parcela) {
                    $novoVencimento = date('Y-m-d', strtotime("+$i month", strtotime($novaDataPrimeira)));
                    $ultimaDataVencimento = $novoVencimento;

                    $sqlAtualiza->bindValue(1, $novoVencimento);
                    $sqlAtualiza->bindValue(2, $parcela['mov_financeira_id_cobranca_paciente']);
                    $sqlAtualiza->execute();
                }

                // 3. Atualiza a data_fim do plano pai com o vencimento da última parcela recalculada
                if ($ultimaDataVencimento !== null) {
                    $sqlFimPlano = $this->conexao->prepare(FINANCEIRO_SQL::ATUALIZAR_DATA_FIM_PLANO());
                    $sqlFimPlano->bindValue(1, $ultimaDataVencimento);
                    $sqlFimPlano->bindValue(2, $voPlano->getIdPlanoFinanceiro());
                    $sqlFimPlano->execute();
                }
            }

            $this->conexao->commit();
            return 1;
        } catch (Exception $ex) {
            $this->conexao->rollBack();
            $voPlano->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($voPlano);
            return -1;
        }
    }

    //------ALTERAR PLANO FINANCEIRO

    public function AlterarPlanoFinanceiroRestritoMODEL(MovFinanceiraVO $voPlano)
    {
        try {
            $this->conexao->beginTransaction();

            // 1. Busca todas as parcelas pendentes do plano em ordem
            $sqlBusca = $this->conexao->prepare(FINANCEIRO_SQL::BUSCAR_PARCELAS_PENDENTES_PLANO());
            $sqlBusca->bindValue(1, $voPlano->getIdPlanoFinanceiro());
            $sqlBusca->execute();

            $parcelas = $sqlBusca->fetchAll(PDO::FETCH_ASSOC);

            if (!empty($parcelas)) {
                $sqlAtualiza = $this->conexao->prepare(FINANCEIRO_SQL::ATUALIZAR_PARCELA_PLANO_RESTRITO());

                $novaDataPrimeira = $voPlano->getDataInicioPlanoFinanceiro();

                $ultimaDataVencimento = null;

                // 2. Loop para recalcular vencimento + gravar conta/pessoa em cada parcela em aberto
                foreach ($parcelas as $i => $parcela) {

                    $novoVencimento = date('Y-m-d', strtotime("+$i month", strtotime($novaDataPrimeira)));
                    $ultimaDataVencimento = $novoVencimento;

                    $i_parcela = 1;

                    $sqlAtualiza->bindValue($i_parcela++, $novoVencimento);
                    $sqlAtualiza->bindValue($i_parcela++, $voPlano->getContaIdMovFinanceira());
                    $sqlAtualiza->bindValue($i_parcela++, $voPlano->getPessoaIdMovFinanceira() ?: null);
                    $sqlAtualiza->bindValue($i_parcela++, $parcela['mov_financeira_id_cobranca_paciente']);
                    $sqlAtualiza->execute();
                }

                // 3. Atualiza a data_fim do plano com o vencimento da última parcela recalculada
                if ($ultimaDataVencimento !== null) {

                    $sqlFimPlano = $this->conexao->prepare(FINANCEIRO_SQL::ATUALIZAR_DATA_FIM_PLANO());

                    $i_fim = 1;

                    $sqlFimPlano->bindValue($i_fim++, $ultimaDataVencimento);
                    $sqlFimPlano->bindValue($i_fim++, $voPlano->getIdPlanoFinanceiro());
                    $sqlFimPlano->execute();
                }
            }

            $this->conexao->commit();
            return 1;
        } catch (Exception $ex) {
            $this->conexao->rollBack();
            $voPlano->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($voPlano);
            return -1;
        }
    }



    public function AlterarPlanoFinanceiroCompletoMODEL(MovFinanceiraVO $voPlano)
    {
        try {
            $this->conexao->beginTransaction();

            // 1. Trava de segurança: só roda em plano intocado
            $sqlGuard = $this->conexao->prepare(FINANCEIRO_SQL::CONTAR_PARCELAS_BAIXADAS_CANCELADAS_PLANO());
            $sqlGuard->bindValue(1, $voPlano->getIdPlanoFinanceiro());
            $sqlGuard->execute();


            if ((int) $sqlGuard->fetchColumn() > 0) {
                $this->conexao->rollBack();
                $voPlano->setErroTecnico('Plano possui parcela baixada ou cancelada — use o fluxo restrito.');
                return -2;
            }

            // 2. Dados que o plano já guarda e a modal não reenvia
            $sqlDados = $this->conexao->prepare(FINANCEIRO_SQL::BUSCAR_DADOS_BASICOS_PLANO());
            $sqlDados->bindValue(1, $voPlano->getIdPlanoFinanceiro());
            $sqlDados->execute();
            $dadosPlano = $sqlDados->fetch(PDO::FETCH_ASSOC);

            if (!$dadosPlano) {
                $this->conexao->rollBack();
                $voPlano->setErroTecnico('Plano não encontrado.');
                return -3;
            }

            // 3. Apaga as parcelas atuais (cobranca_paciente primeiro, por causa da FK)
            $sqlIds = $this->conexao->prepare(FINANCEIRO_SQL::BUSCAR_MOV_FINANCEIRA_IDS_PLANO());
            $sqlIds->bindValue(1, $voPlano->getIdPlanoFinanceiro());
            $sqlIds->execute();
            $movIds = $sqlIds->fetchAll(PDO::FETCH_COLUMN);

            $sqlExclCp = $this->conexao->prepare(FINANCEIRO_SQL::EXCLUIR_COBRANCA_PACIENTE_POR_PLANO());
            $sqlExclCp->bindValue(1, $voPlano->getIdPlanoFinanceiro());
            $sqlExclCp->execute();

            $sqlExclMf = $this->conexao->prepare(FINANCEIRO_SQL::EXCLUIR_MOV_FINANCEIRA_POR_ID());
            foreach ($movIds as $movId) {
                $sqlExclMf->bindValue(1, $movId);
                $sqlExclMf->execute();
            }

            // 4. Rateio em centavos (ajuste de arredondamento fica na última parcela)
            $qtdParcelas   = $voPlano->getQtdParcelasPlanoFinanceiro();
            $valorBruto    = $voPlano->getValorTotalPlanoFinanceiro();
            $valorDesconto = $voPlano->getValorDescontoPlanoFinanceiro();
            $valorLiquido  = $valorBruto - $valorDesconto;

            $brutoParcela    = intdiv($valorBruto, $qtdParcelas);
            $descontoParcela = intdiv($valorDesconto, $qtdParcelas);
            $liquidoParcela  = intdiv($valorLiquido, $qtdParcelas);

            $sqlInsereMf = $this->conexao->prepare(FINANCEIRO_SQL::INSERIR_MOV_FINANCEIRA_PARCELA());
            $sqlInsereCp = $this->conexao->prepare(FINANCEIRO_SQL::INSERIR_COBRANCA_PACIENTE_PARCELA());
            $novaDataPrimeira = $voPlano->getDataInicioPlanoFinanceiro();
            $ultimaDataVencimento = null;

            // 5. Gera as parcelas novas
            for ($i = 0; $i < $qtdParcelas; $i++) {
                $ehUltima = ($i === $qtdParcelas - 1);
                $vencimento = date('Y-m-d', strtotime("+$i month", strtotime($novaDataPrimeira)));
                $ultimaDataVencimento = $vencimento;

                $bruto    = $ehUltima ? ($valorBruto - $brutoParcela * ($qtdParcelas - 1)) : $brutoParcela;
                $desconto = $ehUltima ? ($valorDesconto - $descontoParcela * ($qtdParcelas - 1)) : $descontoParcela;
                $liquido  = $ehUltima ? ($valorLiquido - $liquidoParcela * ($qtdParcelas - 1)) : $liquidoParcela;

                $i_parcela = 1;

                $sqlInsereMf->bindValue($i_parcela++, Util::CodigoLogado());
                $sqlInsereMf->bindValue($i_parcela++, $voPlano->getContaIdMovFinanceira());
                $sqlInsereMf->bindValue($i_parcela++, $voPlano->getTipoMovimentacaoIdMovFinanceira());
                $sqlInsereMf->bindValue($i_parcela++, ITEM_RECEITA_MENSALIDADE_GERAL);
                $sqlInsereMf->bindValue($i_parcela++, $dadosPlano['paciente_id_plano_financeiro']);
                $sqlInsereMf->bindValue($i_parcela++, $voPlano->getPessoaIdMovFinanceira() ?: null, PDO::PARAM_INT);
                $sqlInsereMf->bindValue($i_parcela++, $dadosPlano['descricao_plano_financeiro']);
                $sqlInsereMf->bindValue($i_parcela++, $bruto);
                $sqlInsereMf->bindValue($i_parcela++, $desconto);
                $sqlInsereMf->bindValue($i_parcela++, $liquido);
                $sqlInsereMf->bindValue($i_parcela++, date('Y-m-d'));
                $sqlInsereMf->bindValue($i_parcela++, $vencimento);
                $sqlInsereMf->bindValue($i_parcela++, MOV_FINANCEIRA_NAO_CONCILIADA);
                $sqlInsereMf->execute();

                $novoMovId = $this->conexao->lastInsertId();

                $sqlInsereCp->bindValue(1, Util::CodigoLogado());
                $sqlInsereCp->bindValue(2, $voPlano->getIdPlanoFinanceiro());
                $sqlInsereCp->bindValue(3, $novoMovId);
                $sqlInsereCp->bindValue(4, $liquido);
                $sqlInsereCp->execute();
            }

            // 6. Atualiza o cabeçalho do plano (UPDATE, mesma linha)

            $i_cabecalho = 1;

            $sqlPlano = $this->conexao->prepare(FINANCEIRO_SQL::ATUALIZAR_DADOS_PLANO_FINANCEIRO());
            $sqlPlano->bindValue($i_cabecalho++, $valorBruto);
            $sqlPlano->bindValue($i_cabecalho++, $valorDesconto);
            $sqlPlano->bindValue($i_cabecalho++, $valorLiquido);
            $sqlPlano->bindValue($i_cabecalho++, $qtdParcelas);
            $sqlPlano->bindValue($i_cabecalho++, $novaDataPrimeira);
            $sqlPlano->bindValue($i_cabecalho++, $ultimaDataVencimento);
            $sqlPlano->bindValue($i_cabecalho++, $voPlano->getIdPlanoFinanceiro());
            $sqlPlano->execute();

            $this->conexao->commit();
            return 1;
        } catch (Exception $ex) {
            $this->conexao->rollBack();
            $voPlano->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($voPlano);
            return -1;
        }
    }

    //------renegociacao


    public function RenegociarPlanoFinanceiroMODEL(PlanoFinanceiroVO $voPlanoNovo, MovFinanceiraVO $voMovCancelamento, $idPlanoAntigo)
    {
        try {
            $this->conexao->beginTransaction();

            $i_cancel = 1;

            $nomePaciente = $this->BuscarNomePacienteMODEL($voPlanoNovo->getPacienteIdPlanoFinanceiro());


            $descricaoAutomatica = sprintf("Renegociação referente ao Plano#%s - Paciente: %s", $idPlanoAntigo, $nomePaciente);

            $voPlanoNovo->setDescricaoPlanoFinanceiro($descricaoAutomatica);

            // ---------------------------------------------------------

            // PASSO 1: Cancelar as parcelas pendentes do plano antigo (4 Binds - OK)
            $sqlCancel = $this->conexao->prepare(FINANCEIRO_SQL::CANCELAR_PARCELAS_RENEGOCIADAS_PLANO());

            $sqlCancel->bindValue($i_cancel++, $voMovCancelamento->getDataCancelamentoMovFinanceira());
            $sqlCancel->bindValue($i_cancel++, $voMovCancelamento->getUsuarioCancelamentoIdMovFinanceira());
            $sqlCancel->bindValue($i_cancel++, 'Cancelado por Renegociação (Origem do Plano)');
            $sqlCancel->bindValue($i_cancel++, $idPlanoAntigo);
            $sqlCancel->execute();

            $i_plan_novo = 1;

            // PASSO 2: Criar o Novo Plano Financeiro vinculado ao antigo (9 Binds - OK)
            $sqlPlano = $this->conexao->prepare(FINANCEIRO_SQL::INSERIR_PLANO_RENEGOCIADO());

            $sqlPlano->bindValue($i_plan_novo++, $voPlanoNovo->getPacienteIdPlanoFinanceiro());
            $sqlPlano->bindValue($i_plan_novo++, $voPlanoNovo->getUsuarioIdPlanoFinanceiro());
            $sqlPlano->bindValue($i_plan_novo++, $idPlanoAntigo);
            // Agora o getDescricaoPlanoFinanceiro já terá a string correta!
            $sqlPlano->bindValue($i_plan_novo++, $voPlanoNovo->getDescricaoPlanoFinanceiro());
            $sqlPlano->bindValue($i_plan_novo++, $voPlanoNovo->getValorTotalPlanoFinanceiro());
            $sqlPlano->bindValue($i_plan_novo++, $voPlanoNovo->getValorDescontoPlanoFinanceiro());
            $sqlPlano->bindValue($i_plan_novo++, $voPlanoNovo->getValorLiquidoPlanoFinanceiro());
            $sqlPlano->bindValue($i_plan_novo++, $voPlanoNovo->getQtdParcelasPlanoFinanceiro());
            $sqlPlano->bindValue($i_plan_novo++, $voPlanoNovo->getDataCriacaoPlanoFinanceiro());
            $sqlPlano->bindValue($i_plan_novo++, $voPlanoNovo->getDataInicioPlanoFinanceiro());
            $sqlPlano->bindValue($i_plan_novo++, $voPlanoNovo->getDataFimPlanoFinanceiro());
            $sqlPlano->execute();

            $idPlanoNovo = $this->conexao->lastInsertId();

            // PASSO 3: Cálculo do valor e geração das novas parcelas
            $qtdParcelas = $voPlanoNovo->getQtdParcelasPlanoFinanceiro();
            $valorLiquido = $voPlanoNovo->getValorLiquidoPlanoFinanceiro();

            $valorBruto = $voPlanoNovo->getValorTotalPlanoFinanceiro();
            $valorDesconto = $voPlanoNovo->getValorDescontoPlanoFinanceiro();

            $valorBrutoCentavos = (int) round($valorBruto);
            $baseBrutoCentavos = intdiv($valorBrutoCentavos, $qtdParcelas);
            $diferencaBrutoCentavos = $valorBrutoCentavos - ($baseBrutoCentavos * $qtdParcelas);

            $valorDescontoCentavos = (int) round($valorDesconto);
            $baseDescontoCentavos = intdiv($valorDescontoCentavos, $qtdParcelas);
            $diferencaDescontoCentavos = $valorDescontoCentavos - ($baseDescontoCentavos * $qtdParcelas);

            $valorLiquidoCentavos = (int) round($valorLiquido);
            $baseLiquidoCentavos = intdiv($valorLiquidoCentavos, $qtdParcelas);
            $diferencaLiquidoCentavos = $valorLiquidoCentavos - ($baseLiquidoCentavos * $qtdParcelas);

            $sqlMov = $this->conexao->prepare(FINANCEIRO_SQL::INSERIR_MOV_FINANCEIRA_RENEGOCIADA());
            $sqlCob = $this->conexao->prepare(FINANCEIRO_SQL::INSERIR_COBRANCA_RENEGOCIADA());

            $dataInicial = $voPlanoNovo->getDataInicioPlanoFinanceiro();

            // --- NOVO: Simplificamos aqui porque a VO já tem a descrição tratada ---
            $descBase = $voPlanoNovo->getDescricaoPlanoFinanceiro();

            for ($i = 0; $i < $qtdParcelas; $i++) {
                $numParcela = $i + 1;
                $valorAtualBruto = $baseBrutoCentavos + ($i === ($qtdParcelas - 1) ? $diferencaBrutoCentavos : 0);
                $valorAtualDesconto = $baseDescontoCentavos + ($i === ($qtdParcelas - 1) ? $diferencaDescontoCentavos : 0);
                $valorAtualLiquido = $baseLiquidoCentavos + ($i === ($qtdParcelas - 1) ? $diferencaLiquidoCentavos : 0);
                $vencimentoParcela = date('Y-m-d', strtotime("+$i month", strtotime($dataInicial)));

                // Formata a descrição da parcela (Ex: "Renegociação - Paciente: João - Parcela 1/6")
                $descricaoParcela = "{$descBase} - Parcela {$numParcela}/{$qtdParcelas}";

                $i_mov = 1;
                $sqlMov->bindValue($i_mov++, $voMovCancelamento->getTipoMovimentacaoIdMovFinanceira());
                $sqlMov->bindValue($i_mov++, $voMovCancelamento->getContaIdMovFinanceira());
                $sqlMov->bindValue($i_mov++, $voPlanoNovo->getPacienteIdPlanoFinanceiro());
                $sqlMov->bindValue($i_mov++, $voMovCancelamento->getPessoaIdMovFinanceira());
                $sqlMov->bindValue($i_mov++, $descricaoParcela);
                $sqlMov->bindValue($i_mov++, $valorAtualBruto);
                $sqlMov->bindValue($i_mov++, $valorAtualDesconto);
                $sqlMov->bindValue($i_mov++, $valorAtualLiquido);
                $sqlMov->bindValue($i_mov++, $voMovCancelamento->getCategoriaDespesaIdMovFinanceira());
                $sqlMov->bindValue($i_mov++, $vencimentoParcela);
                $sqlMov->bindValue($i_mov++, $voPlanoNovo->getDataCriacaoPlanoFinanceiro());
                $sqlMov->bindValue($i_mov++, $voPlanoNovo->getUsuarioIdPlanoFinanceiro());
                $sqlMov->bindValue($i_mov++, $voMovCancelamento->getConciliacaoMovFinanceira());
                $sqlMov->execute();

                $idMovNova = $this->conexao->lastInsertId();

                $i_cob = 1;
                // 3.2 Insere na Cobrança do Paciente 
                $sqlCob->bindValue($i_cob++, Util::CodigoLogado());
                $sqlCob->bindValue($i_cob++, $idPlanoNovo);
                $sqlCob->bindValue($i_cob++, $idMovNova);
                $sqlCob->bindValue($i_cob++, $valorAtualLiquido);
                $sqlCob->execute();
            }

            $this->conexao->commit();
            return 1;
        } catch (Exception $ex) {
            $this->conexao->rollBack();
            $voPlanoNovo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($voPlanoNovo);
            return -1;
        }
    }


    public function VerificarEdicaoMovFinanceira(MovFinanceiraVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::VERIFICAR_EDICAO_MOV_FINANCEIRA());

        $sql->bindValue(1, $vo->getIdMovFinanceira());

        try {
            $sql->execute();
            return $sql->fetch(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }


    // ---------- APOIO AO CADASTRO PLANO_FINANCEIRO


    public function DetalharContaBancariaPlanoFinanceiroMODEL(MovFinanceiraVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_CONTA_BANCARIA_MOV_FINANCEIRA());

        $i = 1;

        $sql->bindValue($i++, GRUPO_TIPO_CONTA_BACARIA);
        $sql->bindValue($i++, CONTA_BANCARIA_ATIVA);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharTipoPlanoFinanceiroMODEL(MovFinanceiraVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_TIPO_MOV_FINANCEIRA_PLANO());

        $i = 1;

        $sql->bindValue($i++, ID_GRUPO_TIPO_MOV_FINANCEIRA);
        $sql->bindValue($i++, TIPO_ENTRADA_RECEITA);
        $sql->bindValue($i++, TIPO_SAIDA_ACOLHIMENTO_BENEFICIENTE);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }


    public function DetalharPacientePlanoFinanceiroMODEL(MovFinanceiraVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_PACIENTE_MOV_FINANCEIRA());

        /*
        $i = 1;

        $sql->bindValue($i++, $vo->getPacienteIdMovFinanceira());

        */
        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharFornecedorPlanoFinanceiroMODEL(MovFinanceiraVO $vo)
    {
        $sql = $this->conexao->prepare(FINANCEIRO_SQL::DETALHAR_FORNECEDOR_MOV_FINANCEIRA());

        /*
        $i = 1;
        $sql->bindValue($i++, $vo->getPessoaIdMovFinanceira());
        */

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
