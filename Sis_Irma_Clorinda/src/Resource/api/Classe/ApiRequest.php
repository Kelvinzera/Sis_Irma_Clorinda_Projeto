<?php

namespace Src\Resource\api\Classe;


class ApiRequest
{

    private $method_avaliabe = ['POST'];
    private $data;

    public function __construct()
    {
        $this->data = [];
    }

    // GET e SET do METHOD
    public function SetMethod($m)
    {
        $this->data['method'] = $m;
    }

    public function GetMethod()
    {
        return $this->data['method'];
    }


    // GET e SET do ENDPOINT
    public function SetEndPoint($p)
    {
        $this->data['endpoint'] = $p;
    }

    public function GetEndPoint()
    {
        return $this->data['endpoint'];
    }


    //função que checa o método de envio (POST,GET,DELETE,...)
    public function CheckMethod()
    {
        return in_array($this->GetMethod(), $this->method_avaliabe);
    }


    //as próximas duas funções poderiam estar juntas. Porém fica mais organizado separados
    //FUNÇÃO QUE ENVIA O RESPONSE
    public function SendResponse()
    {
        header('Content-Type: application/json');
        echo json_encode($this->data);

        exit;
    }

    //essa é a ÚNICA função enviada para o cliente
    public function SendData($msg='', $result, $status) 
    {
        $this->data = [
        'status' => $status,
        'message' => $msg,
        'result' => $result,
        ];

        $this->SendResponse();
    }


  

}
