<?php

namespace Src\Model;

use Exception;
use PDO;
use Src\VO\InventarioVO;
use Src\Model\SQL\Conexao;
use Src\Model\SQL\INVENTARIO_SQL;

class InventarioMODEL extends Conexao
{

    private PDO $conexao;

    public function __construct()
    {
        //Retorna as funções PDO
        $this->conexao = parent::retornarConexao();
    }

//#region INVENTARIO

    public function CadastrarInventarioMODEL(InventarioVO $vo)
    {
        $sql = $this->conexao->prepare(INVENTARIO_SQL::INSERIR_ITEM_GERAL());

        $i = 1;
        $sql->bindValue($i++, $vo->getNomeInventario());
        $sql->bindValue($i++, $vo->getUndMedidaIdInventario());
        $sql->bindValue($i++, $vo->getValorReferenciaInventario());
        $sql->bindValue($i++, $vo->getDescricaoInventario());
        $sql->bindValue($i++, $vo->getQtdInventario());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ConsultarInventarioMODEL(InventarioVO $vo)
    {
        $sql = $this->conexao->prepare(INVENTARIO_SQL::CARREGAR_ITEM_GERAL());

        $i = 1;
        $sql->bindValue($i++, $vo->getUndMedidaIdInventario());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function AlterarInventarioMODEL(InventarioVO $vo)
    {
        $sql = $this->conexao->prepare(INVENTARIO_SQL::ALTERAR_ITEM_GERAL());

        $i = 1;
        $sql->bindValue($i++, $vo->getNomeInventario());
        $sql->bindValue($i++, $vo->getUndMedidaIdInventario());
        $sql->bindValue($i++, $vo->getValorReferenciaInventario());
        $sql->bindValue($i++, $vo->getDescricaoInventario());
        $sql->bindValue($i++, $vo->getQtdInventario());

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

    public function ExcluirInventarioMODEL(InventarioVO $vo)
    {
        $sql = $this->conexao->prepare(INVENTARIO_SQL::EXCLUIR_ITEM_GERAL());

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

    public function FitrarInventarioMODEL(InventarioVO $vo)
    {
        $sql = $this->conexao->prepare(INVENTARIO_SQL::FILTRAR_ITEM_GERAL());

        
        $i = 1;
     
        $sql->bindValue($i++, "%" . $vo->getNomeInventario() . "%");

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


    public function DetalharUndMedidaInventarioMODEL(InventarioVO $vo)
    {
        $sql = $this->conexao->prepare(INVENTARIO_SQL::DETALHAR_UND_MEDIDA_ITEM_GERAL());

        $i = 1;

        $sql->bindValue($i++, $vo->getUndMedidaIdInventario());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    
    public function VerificarNomeInventarioMODEL(InventarioVO $vo)
    {
        $sql = $this->conexao->prepare(INVENTARIO_SQL::VERIFICAR_NOME_INVENTARIO());


        $i = 1;

        $sql->bindValue($i++, $vo->getNomeInventario());

        try {
            $sql->execute();
            return $sql->fetch(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }


    //#endregion DOMINIO
    //#endregion GRUPO DOMÍNIO

}
