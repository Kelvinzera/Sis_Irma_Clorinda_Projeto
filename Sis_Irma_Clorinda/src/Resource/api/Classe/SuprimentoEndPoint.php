<?php
//esse recurso faz para o API, o papel que o dataview faz para o MVC
namespace Src\Resource\api\Classe;

use Src\Resource\api\Classe\ApiRequest;
use Src\Controller\SuprimentoCTRL;
use Src\VO\AlimentoVO;


//---------------------CONFIGURANDO A CLASSE------------------------//
//herdar a classe criada com a ApiRequest e criar os recursos.
class SuprimentoEndPoint extends ApiRequest
{
    private $ctrl_user;

    public function __construct()
    {
        $this->ctrl_user = new SuprimentoCTRL;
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


//#region ALIMENTO

    public function CadastrarAlimentoAPI()
    {
        $vo = new AlimentoVO();

        $vo->setNomeAlimento($this->params['nome_alimento']);
        $vo->setValorReferenciaAlimento($this->params['valor_referencia_alimento']);
        $vo->setCategoriaAlimentoIdAlimento($this->params['id_categoria_alimento']);
        $vo->setUndMedidaIdAlimento($this->params['id_und_medida_alimento']);

        return $this->ctrl_user->CadastrarAlimentoCTRL($vo);
    }


    public function ConsultarAlimentoAPI()
    {
        //Nesse caso, vou usar as VO de conta bancaria para pesquisar na tabela DOminiio Item, e vou manter esse padrão
        $vo = new AlimentoVO();

        $vo->setCategoriaAlimentoIdAlimento($this->params['id_categoria_alimento']);
        $vo->setUndMedidaIdAlimento($this->params['id_und_medida_alimento']);

        return $this->ctrl_user->ConsultarAlimentoCTRL($vo);
    }


    public function AlterarAlimentoAPI()
    {
        $vo = new AlimentoVO();

        $vo->setNomeAlimento($this->params['alterar_nome_alimento']);
        $vo->setValorReferenciaAlimento($this->params['alterar_valor_referencia']);
        $vo->setCategoriaAlimentoIdAlimento($this->params['alterar_id_categoria_alimento']);
        $vo->setUndMedidaIdAlimento($this->params['alterar_id_und_medida_alimento']);

        $vo->setId($this->params['id_alimento']);

        return $this->ctrl_user->AlterarAlimentoCTRL($vo);
    }


    public function ExcluirAlimentoAPI()
    {
        $vo = new AlimentoVO();

        $vo->setId($this->params['id_alimento']);

        return $this->ctrl_user->ExcluirAlimentoCTRL($vo);
    }



    public function FiltrarAlimentoAPI()
    {
        $vo = new AlimentoVO();

        $vo->setNomeAlimento($this->params['nome_alimento']);

        return $this->ctrl_user->FiltrarAlimentoCTRL($vo);
    }


    //---------- COMPLEMENTARES

    public function VerificarNomeAlimentoAPI()
    {
        $vo = new AlimentoVO();

        $vo->setNomeAlimento($this->params['nome_alimento']);

        return $this->ctrl_user->VerificarNomeAlimentoCTRL($vo);
    }


    public function DetalharCategoriaAlimentoAPI()
    {
        $vo = new AlimentoVO();

        $vo->setCategoriaAlimentoIdAlimento($this->params['id_categoria_alimento']);

        return $this->ctrl_user->DetalharCategoriaAlimentoCTRL($vo);
    }


    public function DetalharUndMedidaAlimentoAPI()
    {
        $vo = new AlimentoVO();

        $vo->setUndMedidaIdAlimento($this->params['id_und_medida_alimento']);

        return $this->ctrl_user->DetalharUndMedidaAlimentoCTRL($vo);
    }


//#endegion 



//#region 

//#endegion

}
