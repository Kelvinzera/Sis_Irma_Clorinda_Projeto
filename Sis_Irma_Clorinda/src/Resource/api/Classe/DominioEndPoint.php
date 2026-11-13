<?php
//esse recurso faz para o API, o papel que o dataview faz para o MVC
namespace Src\Resource\api\Classe;

use Src\Resource\api\Classe\ApiRequest;
use Src\Controller\DominioCTRL;
use Src\VO\DominioVO;
use Src\VO\DominioGrupoVO;
use Src\VO\DominioItemVO;

//---------------------CONFIGURANDO A CLASSE------------------------//
//herdar a classe criada com a ApiRequest e criar os recursos.
class DominioEndPoint extends ApiRequest
{
    private $ctrl_user;

    public function __construct()
    {
        $this->ctrl_user = new DominioCTRL;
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


//#region DOMÍNIO

    public function CadastrarDominioAPI()
    {
        $vo = new DominioVO();
        $vo->setModuloDominio($this->params['modulo_dominio']);
        $vo->setDescricaoDominio($this->params['descricao_dominio']);

        return $this->ctrl_user->CadastrarDominioCTRL($vo);
    }

    public function ConsultarDominioAPI()
    {
        return $this->ctrl_user->ConsultarDominioCTRL();
    }

    public function AlterarDominioAPI()
    {
        $vo = new DominioVO();
        $vo->setModuloDominio($this->params['modulo_dominio']);
        $vo->setDescricaoDominio($this->params['descricao_dominio']);
        $vo->setId($this->params['id_dominio']);

        return $this->ctrl_user->AlterarDominioCTRL($vo);
    }

    public function ExcluirDominioAPI()
    {
        $vo = new DominioVO();
        $vo->setId($this->params['id_dominio']);

        return $this->ctrl_user->ExcluirDominioCTRL($vo);
    }

    public function FiltrarDominioAPI()
    {
        $vo = new DominioVO();
        $vo->setModuloDominio($this->params['filtro_usuario']);

        return $this->ctrl_user->FiltrarDominioCTRL($vo);
    }

    public function VerificarModuloDominioAPI()
    {
        $vo = new DominioVO();

        $vo->setModuloDominio($this->params['modulo_dominio']);

        return $this->ctrl_user->VerificarModuloDominioCTRL($vo);
    }

//#endregion DOMÍNIO

//#Region DOMÍNIO GRUPO

    public function CadastrarDominioGrupoAPI()
    {
        $vo = new DominioGrupoVO();

        $vo->setDominioIdDominioGrupo($this->params['id_dominio']);
        $vo->setNomeDominioGrupo($this->params['nome_dominio_grupo']);
        $vo->setDescricaoDominioGrupo($this->params['descricao_dominio_grupo']);

        return $this->ctrl_user->CadastrarDominioGrupoCTRL($vo);
    }

    public function ConsultarDominioGrupoAPI()
    {
        $vo = new DominioGrupoVO();

        $vo->setDominioIdDominioGrupo($this->params['id_dominio_grupo']);

        return $this->ctrl_user->ConsultarDominioGrupo($vo);
    }

    public function AlterarDominioGrupoAPI()
    {
        $vo = new DominioGrupoVO();
        $vo->setNomeDominioGrupo($this->params['nome_dominio_grupo']);
        $vo->setDescricaoDominioGrupo($this->params['descricao_dominio_grupo']);
        $vo->setId($this->params['id_dominio_grupo']);

        return $this->ctrl_user->AlterarDominioGrupoCTRL($vo);
    }

    public function ExcluirDominioGrupoAPI()
    {
        $vo = new DominioGrupoVO();
        $vo->setId($this->params['id_dominio_grupo']);

        return $this->ctrl_user->ExcluirDominioGrupoCTRL($vo);
    }

    public function VerificarNomeDominioGrupoAPI()
    {
        $vo = new DominioGrupoVO();

        $vo->setNomeDominioGrupo($this->params['nome_dominio_grupo']);

        return $this->ctrl_user->VerificarNomeDominioGrupoCTRL($vo);
    }

//#Endegion DOMÍNIO GRUPO

//#Region DOMÍNIO GRUPO ITEM

    public function CadastrarDominioGrupoItemAPI()
    {
        $vo = new DominioItemVO();

        $vo->setDominioGrupoIdDominioItem($this->params['id_dominio_valor']);
        $vo->setValorDominioItem($this->params['nome_dominio_grupo_valor']);
        $vo->setDescricaoDominioItem($this->params['descricao_dominio_grupo_valor']);

        return $this->ctrl_user->CadastrarDominioGrupoItemCTRL($vo);
    }

    public function ConsultarDominioGrupoItemAPI()

    {
        $vo = new DominioItemVO();

        $vo->setDominioGrupoIdDominioItem($this->params['id_dominio_item']);

        return $this->ctrl_user->ConsultarDominioGrupoItemCTRL($vo);
    }

    public function AlterarDominioGrupoItemAPI()
    {
        $vo = new DominioItemVO();

        $vo->setValorDominioItem($this->params['nome_dominio_grupo_item']);
        $vo->setDescricaoDominioItem($this->params['descricao_dominio_grupo_item']);
        $vo->setId($this->params['id_dominio_item']);

        return $this->ctrl_user->AlterarDominioGrupoItemCTRL($vo);
    }

    public function ExcluirDominioGrupoItemAPI()
    {
        $vo = new DominioItemVO();

        $vo->setId($this->params['id_dominio_item']);

        return $this->ctrl_user->ExcluirDominioGrupoItemCTRL($vo);
    }


//#Endegion DOMÍNIO GRUPO ITEM

}
