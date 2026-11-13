<?php

namespace Src\Model;

use Exception;
use PDO;
use Src\VO\AlimentoVO;
use Src\Model\SQL\Conexao;
use Src\Model\SQL\SUPRIMENTO_SQL;

class SuprimentoMODEL extends Conexao
{

    private PDO $conexao;

    public function __construct()
    {
        //Retorna as funções PDO
        $this->conexao = parent::retornarConexao();
    }

//#region ALIMENTO

    public function CadastrarAlimentoMODEL(AlimentoVO $vo)
    {
        $sql = $this->conexao->prepare(SUPRIMENTO_SQL::INSERIR_ALIMENTO());

        $i = 1;
        $sql->bindValue($i++, $vo->getNomeAlimento());
        $sql->bindValue($i++, $vo->getValorReferenciaAlimento());
        $sql->bindValue($i++, $vo->getCategoriaAlimentoIdAlimento());
        $sql->bindValue($i++, $vo->getUndMedidaIdAlimento());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ConsultarAlimentoMODEL(AlimentoVO $vo)
    {
        $sql = $this->conexao->prepare(SUPRIMENTO_SQL::CARREGAR_ALIMENTO());

        $i = 1;
        $sql->bindValue($i++, $vo->getCategoriaAlimentoIdAlimento());
        $sql->bindValue($i++, $vo->getUndMedidaIdAlimento());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function AlterarAlimentoMODEL(AlimentoVO $vo)
    {
        $sql = $this->conexao->prepare(SUPRIMENTO_SQL::ALTERAR_ALIMENTO());

         $i = 1;
        $sql->bindValue($i++, $vo->getNomeAlimento());
        $sql->bindValue($i++, $vo->getValorReferenciaAlimento());
        $sql->bindValue($i++, $vo->getCategoriaAlimentoIdAlimento());
        $sql->bindValue($i++, $vo->getUndMedidaIdAlimento());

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

    public function ExcluirAlimentoMODEL(AlimentoVO $vo)
    {
        $sql = $this->conexao->prepare(SUPRIMENTO_SQL::EXCLUIR_ALIMENTO());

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

    public function FitrarAlimentoMODEL(AlimentoVO $vo)
    {
        $sql = $this->conexao->prepare(SUPRIMENTO_SQL::FILTRAR_ALIMENTO());

        
        $i = 1;
     
        $sql->bindValue($i++, "%" . $vo->getNomeAlimento() . "%");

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


    public function VerificarNomeAlimentoMODEL(AlimentoVO $vo)
    {
        $sql = $this->conexao->prepare(SUPRIMENTO_SQL::VERIFICAR_NOME_ALIMENTO());


        $i = 1;

        $sql->bindValue($i++, $vo->getNomeAlimento());

        try {
            $sql->execute();
            return $sql->fetch(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharCategoriaAlimentoMODEL(AlimentoVO $vo)
    {
        $sql = $this->conexao->prepare(SUPRIMENTO_SQL::DETALHAR_CATEGORIA_ALIMENTO());

        $i = 1;

        $sql->bindValue($i++, $vo->getCategoriaAlimentoIdAlimento());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function DetalharUndMedidaAlimentoMODEL(AlimentoVO $vo)
    {
        $sql = $this->conexao->prepare(SUPRIMENTO_SQL::DETALHAR_UND_MEDIDA_ALIMENTO());

        $i = 1;

        $sql->bindValue($i++, $vo->getUndMedidaIdAlimento());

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
