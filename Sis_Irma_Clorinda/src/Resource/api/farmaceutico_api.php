<?php
// ESSSA CONFIG. da API SEMPRE SERÁ A MESMA
//esse arquivo é o porteiro da API, ele será chamado por fora


include_once dirname(__DIR__, 3) . '/vendor/autoload.php';

use Src\Resource\api\Classe\FarmaceuticoEndPoint;

$obj = new FarmaceuticoEndPoint();

/*SetMethod($_SERVER['REQUEST_METHOD']) é a forma que estou chamando a API, 
e checar se está naquela avaliable, verificando se é POST, GET, DELETE,... */

$obj->SetMethod($_SERVER['REQUEST_METHOD']);



$recebido = getallheaders();
$json = $recebido['Content-Type'] == 'application/json' ? true : false;

if ($json) {
    $dados = file_get_contents("php://input");
    $dados = json_decode($dados, true);
    
} else {
    $dados = $_POST;
}

/*SendData(mensagem, ,), recebe os parametros  
verifica se o VERBO é válido;*/
if (!$obj->CheckMethod($obj->GetMethod())) {
    $obj->SendData('METHOD INVÁLIDO', "-1", "ERRO");
}

$recebido = getallheaders();

//prof
$json = $recebido['Content-Type'] == 'application/json' ? true : false;

//verifica se o pacote de dados do CLIENTE é no formato JSON
if ($json) {
    $dados = file_get_contents("php://input");
    $dados = json_decode($dados, true);

    /*file_get_contents('php:/input') -> é a função que captura todo 
    o pacote enviado, pelo cliente que chega como objeto e o 
    transforma em array com a função abaixo:
    $dados = json_decode($dados, true);*/
    
} else {
    $dados = $_POST;
}

//seta o EndPoint
$obj->SetEndPoint($dados['endpoint']);

//Verifica se o EndPoint é válido   
if (!$obj->CheckEndPoint($obj->GetEndPoint()))
    $obj->SendData('ENDPOINT INVÁLIDO', "-1", "ERRO");

//passa os dados para a função obj
$obj->AddParameters($dados);

//Chama o EndPoint e atribui o retorno em uma variável
/* a natureza de colocar parenteses depois do obj instanciado é dinamica
pois posso chamar dinamicamente a função necessária */
$result = $obj->{$obj->GetEndPoint()}();
$obj->SendData("Resultado", $result, 'SUCESSO');

/*
Utilizado em Consumir.php
if (
    isset($_POST['n1'])
    && isset($_POST['n2'])
    && isset($_POST['n1'])
    && isset($_POST['n2'])
) {

    $n1 = $_POST['n1'];
    $n2 = $_POST['n2'];

    $soma = $n1 + $n2;

    $response = [
        'STATUS' => 'SUCESSO',
        'RESULTADO' => $soma
    ];
} else {
    $response = [
        'STATUS' => 'ERRO',
        'RESULTADO' => 'ERRO NOS PARAMETROS ENVIADOS'
    ];
}

header("Content-Type: application/json");
echo json_encode($response);
 */