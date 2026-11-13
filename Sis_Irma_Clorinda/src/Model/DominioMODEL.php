<?php

namespace Src\Model;

use Exception;
use PDO;
use Src\VO\DominioVO;
use Src\VO\DominioGrupoVO;
use Src\VO\DominioItemVO;
use Src\Model\SQL\Conexao;
use Src\Model\SQL\DOMINIO_SQL;

class DominioMODEL extends Conexao
{

    private PDO $conexao;

    public function __construct()
    {
        $this->conexao = parent::retornarConexao();
    }

//#region DOMINIO

    public function CadastrarDominoMODEL(DominioVO $vo)
    {
        $sql = $this->conexao->prepare(DOMINIO_SQL::INSERIR_DOMINIO());

        $i = 1;
        $sql->bindValue($i++, $vo->getModuloDominio());
        $sql->bindValue($i++, $vo->getDescricaoDominio());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
        }
    }

    public function ConsultarDominioMODEL()
    {
        $sql = $this->conexao->prepare(DOMINIO_SQL::CARREGAR_DOMINIO());

        $sql->execute();

        return $sql->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function AlterarDominoMODEL(DominioVO $vo)
    {
        $sql = $this->conexao->prepare(DOMINIO_SQL::ALTERAR_DOMINIO());

        $i = 1;
        $sql->bindValue($i++, $vo->getModuloDominio());
        $sql->bindValue($i++, $vo->getDescricaoDominio());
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

    public function ExcluirDominoMODEL(DominioVO $vo)
    {
        $sql = $this->conexao->prepare(DOMINIO_SQL::EXCLUIR_DOMINIO());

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

    public function FiltrarDominoMODEL(DominioVO $vo)
    {
        $sql = $this->conexao->prepare(DOMINIO_SQL::FILTRAR_DOMINIO());

        $filtro = "%" . $vo->getModuloDominio() . "%";
        
        $sql->bindValue(1, $filtro);

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return [];
        }
    }

    public function VerificarModuloDominioMODEL(DominioVO $vo)
    {
        $sql = $this->conexao->prepare(DOMINIO_SQL::VERIFICAR_NOME_DOMINIO());


        $i = 1;

        $sql->bindValue($i++, $vo->getModuloDominio());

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


//#Region GRUPO DOMÍNIO

    public function CadastrarDominoGrupoMODEL(DominioGrupoVO $vo)
    {
        $sql = $this->conexao->prepare(DOMINIO_SQL::INSERIR_DOMINIO_GRUPO());

        $i = 1;
        $sql->bindValue($i++, $vo->getDominioIdDominioGrupo());
        $sql->bindValue($i++, $vo->getNomeDominioGrupo());
        $sql->bindValue($i++, $vo->getDescricaoDominioGrupo());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ConsultarDominioGrupo(DominioGrupoVO $vo)
    {
        $sql = $this->conexao->prepare(DOMINIO_SQL::CARREGAR_DOMINIO_GRUPO());

        $i = 1;
        $sql->bindValue($i++, $vo->getDominioIdDominioGrupo());

        $sql->execute();

        return $sql->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function AlterarDominoGrupoMODEL(DominioGrupoVO $vo)
    {
        $sql = $this->conexao->prepare(DOMINIO_SQL::ALTERAR_DOMINIO_GRUPO());

        $i = 1;
        $sql->bindValue($i++, $vo->getNomeDominioGrupo());
        $sql->bindValue($i++, $vo->getDescricaoDominioGrupo());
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

    public function ExcluirDominoGrupoMODEL(DominioGrupoVO $vo)
    {
        $sql = $this->conexao->prepare(DOMINIO_SQL::EXCLUIR_DOMINIO_GRUPO());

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

    public function VerificarNomeDominioGrupoMODEL(DominioGrupoVO $vo)
    {
        $sql = $this->conexao->prepare(DOMINIO_SQL::VERIFICAR_NOME_DOMINIO_GRUPO());

        $i = 1;

        $sql->bindValue($i++, $vo->getNomeDominioGrupo());

        try {
            $sql->execute();
            return $sql->fetch(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

//#endregion GRUPO DOMÍNIO


//#Region GRUPO DOMÍNIO ITEM

    public function CadastrarDominoGrupoItemMODEL(DominioItemVO $vo)
    {
        $sql = $this->conexao->prepare(DOMINIO_SQL::INSERIR_DOMINIO_GRUPO_VALOR());

        $i = 1;
        $sql->bindValue($i++, $vo->getDominioGrupoIdDominioItem());
        $sql->bindValue($i++, $vo->getValorDominioItem());
        $sql->bindValue($i++, $vo->getDescricaoDominioItem());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function ConsultarDominioGrupoItemMODEL(DominioItemVO $vo)
    {
        $sql = $this->conexao->prepare(DOMINIO_SQL::CARREGAR_DOMINIO_GRUPO_VALOR());

        $i = 1;
        $sql->bindValue($i++, $vo->getDominioGrupoIdDominioItem());

        $sql->execute();

        return $sql->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function AlterarDominoGrupoItemMODEL(DominioItemVO $vo)
    {
        $sql = $this->conexao->prepare(DOMINIO_SQL::ALTERAR_DOMINIO_GRUPO_VALOR());

        $i = 1;
        $sql->bindValue($i++, $vo->getValorDominioItem());
        $sql->bindValue($i++, $vo->getDescricaoDominioItem());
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

    public function ExcluirDominoGrupoItemMODEL(DominioItemVO $vo)
    {
        $sql = $this->conexao->prepare(DOMINIO_SQL::EXCLUIR_DOMINIO_GRUPO_ITEM());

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

//#endregion GRUPO DOMÍNIO

}
