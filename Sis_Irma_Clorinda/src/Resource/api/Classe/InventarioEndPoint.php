<?php
//esse recurso faz para o API, o papel que o dataview faz para o MVC
namespace Src\Resource\api\Classe;

use Src\Resource\api\Classe\ApiRequest;
use Src\Controller\InventarioCTRL;
use Src\VO\InventarioVO;


//---------------------CONFIGURANDO A CLASSE------------------------//
//herdar a classe criada com a ApiRequest e criar os recursos.
class InventarioEndPoint extends ApiRequest
{
    private $ctrl_user;

    public function __construct()
    {
        $this->ctrl_user = new InventarioCTRL;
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


//#region INVENTARIO/ALMOXARIFADO

    public function CadastrarInventarioAPI()
    {
        $vo = new InventarioVO();

        $vo->setNomeInventario($this->params['nome_inventario']);
        $vo->setUndMedidaIdInventario($this->params['und_medida_id_inventario']);
        $vo->setValorReferenciaInventario($this->params['valor_referencia_inventario']);
        $vo->setDescricaoInventario($this->params['descricao_inventario']);
        $vo->setQtdInventario($this->params['qtd_inventario']);

        return $this->ctrl_user->CadastrarInventarioCTRL($vo);
    }

    public function ConsultarInventarioAPI()
    {
        //Nesse caso, vou usar as VO de conta bancaria para pesquisar na tabela DOminiio Item, e vou manter esse padrão
        $vo = new InventarioVO();

        $vo->setUndMedidaIdInventario($this->params['und_medida_id_inventario']);

        return $this->ctrl_user->ConsultarInventarioCTRL($vo);
    }

    public function AlterarInventarioAPI()
    {
        $vo = new InventarioVO();

        $vo->setNomeInventario($this->params['alterar_nome_inventario']);
        $vo->setUndMedidaIdInventario($this->params['alterar_und_medida_id_inventario']);
        $vo->setValorReferenciaInventario($this->params['alterar_valor_referencia_inventario']);
        $vo->setDescricaoInventario($this->params['alterar_descricao_inventario']);
        $vo->setQtdInventario($this->params['alterar_qtd_inventario']);

        $vo->setId($this->params['id_inventario']);

        return $this->ctrl_user->AlterarInventarioCTRL($vo);
    }

    public function ExcluirInventarioAPI()
    {
        $vo = new InventarioVO();

        $vo->setId($this->params['id_inventario']);

        return $this->ctrl_user->ExcluirInventarioCTRL($vo);
    }

    public function FiltrarInventarioAPI()
    {
        $vo = new InventarioVO();

        $vo->setNomeInventario($this->params['nome_inventario']);

        return $this->ctrl_user->FiltrarInventarioCTRL($vo);
    }

    //---------- COMPLEMENTARES

    public function DetalharUndMedidaInventarioAPI()
    {
        $vo = new InventarioVO();

        $vo->setUndMedidaIdInventario($this->params['und_medida_id_inventario']);

        return $this->ctrl_user->DetalharUndMedidaInventarioCTRL($vo);
    }

    public function VerificarNomeInventarioAPI()
    {
        $vo = new InventarioVO();

        $vo->setNomeInventario($this->params['nome_inventario']);

        return $this->ctrl_user->VerificarNomeInventarioCTRL($vo);
    }


//#endegion 



//#region 

//#endegion

}
